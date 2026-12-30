<?php
if (!defined('ABSPATH')) {
    exit;
}

function ap100_has_seo_plugin()
{
    return defined('WPSEO_VERSION')
        || defined('AIOSEO_VERSION')
        || class_exists('RankMath');
}

function ap100_meta_description()
{
    if (is_singular()) {
        $text = get_the_excerpt();
        if (!$text) {
            $text = wp_trim_words(wp_strip_all_tags(get_the_content()), 24);
        }
        return $text;
    }

    // ИСПРАВЛЕНО: is_tax вместо is_taxonomy
    if (is_tax()) {
        $term = get_queried_object();
        if ($term && !empty($term->description)) {
            return wp_trim_words(wp_strip_all_tags($term->description), 24);
        }
        return single_term_title('', false) . ' — объекты недвижимости';
    }

    if (is_post_type_archive('property')) {
        return 'Каталог объектов недвижимости: квартиры, дома и загородная недвижимость.';
    }

    if (is_post_type_archive('service')) {
        return 'Услуги по покупке, продаже и сопровождению сделок с недвижимостью.';
    }

    return get_bloginfo('description');
}

function ap100_canonical_url()
{
    $url = home_url('/');

    if (is_singular()) {
        $url = get_permalink();
    // ИСПРАВЛЕНО: is_tax вместо is_taxonomy
    } elseif (is_tax()) {
        $term = get_queried_object();
        if ($term && !is_wp_error($term)) {
            $link = get_term_link($term);
            if (!is_wp_error($link)) {
                $url = $link;
            }
        }
    } elseif (is_post_type_archive()) {
        $link = get_post_type_archive_link(get_post_type());
        if ($link) {
            $url = $link;
        }
    } elseif (is_search()) {
        $url = get_search_link();
    } elseif (!is_front_page()) {
        global $wp;
        $url = home_url($wp->request ?? '');
    }

    $paged = get_query_var('paged');
    if ($paged > 1) {
        $url = add_query_arg('paged', $paged, $url);
    }

    return $url;
}

add_action('wp_head', function () {
    if (ap100_has_seo_plugin()) {
        return;
    }

    $description = ap100_meta_description();
    $url = ap100_canonical_url();
    $title = wp_get_document_title();
    $image = '';

    if (is_singular() && has_post_thumbnail()) {
        $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
    }

    if ($description) {
        echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    }

    echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";

    echo '<meta property="og:locale" content="ru_RU">' . "\n";
    echo '<meta property="og:type" content="' . (is_singular('property') ? 'product' : 'website') . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";

    if ($image) {
        echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
    }

    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}, 2);

add_filter('wp_robots', function ($robots) {
    if (is_search() || is_404()) {
        $robots['noindex'] = true;
        $robots['follow'] = true;
    }
    return $robots;
});

add_action('wp_head', function () {
    $schema = [];

    if (is_front_page()) {
        $contacts = ap100_contact_data();
        $schema[] = [
            '@type' => 'Person',
            'name' => 'Арсений Акрамов',
            'jobTitle' => 'Специалист по недвижимости',
            'telephone' => $contacts['phone'],
            'email' => $contacts['email'],
            'sameAs' => array_values(array_filter([
                $contacts['telegram'],
                $contacts['vk'],
                $contacts['max_personal'],
            ])),
        ];

        $schema[] = [
            '@type' => 'WebSite',
            'name' => get_bloginfo('name'),
            'url' => home_url('/'),
        ];
    } elseif (is_singular('property')) {
        $post_id = get_the_ID();
        $price = ap100_meta($post_id, '_ap_price');
        $area = ap100_meta($post_id, '_ap_area');
        $rooms = ap100_meta($post_id, '_ap_rooms');
        $address = ap100_meta($post_id, '_ap_address');

        $cities = get_the_terms($post_id, 'city');
        $regions = get_the_terms($post_id, 'region');
        $types = get_the_terms($post_id, 'property_type');

        $city = $cities && !is_wp_error($cities) ? $cities[0]->name : '';
        $region = $regions && !is_wp_error($regions) ? $regions[0]->name : '';
        $type = $types && !is_wp_error($types) ? strtolower($types[0]->name) : '';

        $residence_type = strpos($type, 'дом') !== false || strpos($type, 'коттедж') !== false
            ? 'House'
            : 'Apartment';

        $residence = [
            '@type' => $residence_type,
            'name' => get_the_title(),
            'description' => wp_trim_words(wp_strip_all_tags(get_the_content()), 30),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $address,
                'addressLocality' => $city,
                'addressRegion' => $region,
                'addressCountry' => 'RU',
            ],
        ];

        if ($rooms !== '') {
            $residence['numberOfRooms'] = (int) $rooms;
        }

        if ($area !== '') {
            $residence['floorSize'] = [
                '@type' => 'QuantitativeValue',
                'value' => (float) $area,
                'unitCode' => 'MTK',
            ];
        }

        if (has_post_thumbnail()) {
            $residence['image'] = get_the_post_thumbnail_url($post_id, 'large');
        }

        if ($price !== '') {
            $residence['offers'] = [
                '@type' => 'Offer',
                'price' => (float) $price,
                'priceCurrency' => 'RUB',
                'availability' => 'https://schema.org/InStock',
                'url' => get_permalink($post_id),
            ];
        }

        $schema[] = [
            '@type' => 'RealEstateListing',
            'name' => get_the_title(),
            'url' => get_permalink($post_id),
            'mainEntity' => $residence,
        ];
    } elseif (is_singular('service')) {
        $schema[] = [
            '@type' => 'Service',
            'name' => get_the_title(),
            'description' => wp_trim_words(wp_strip_all_tags(get_the_content()), 30),
            'url' => get_permalink(),
            'provider' => [
                '@type' => 'Person',
                'name' => 'Арсений Акрамов',
            ],
        ];
    }

    if (!$schema) {
        return;
    }

    $json = wp_json_encode([
        '@context' => 'https://schema.org',
        '@graph' => $schema,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    if ($json) {
        echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
    }
}, 20);