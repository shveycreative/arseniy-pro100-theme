<?php
if (!defined('ABSPATH')) {
    exit;
}

function ap100_option($key, $default = '')
{
    $options = get_option('ap100_options', []);
    if (is_array($options) && isset($options[$key]) && $options[$key] !== '') {
        return $options[$key];
    }
    return $default;
}

function ap100_get_param($key, $default = '')
{
    return isset($_GET[$key]) && !is_array($_GET[$key])
        ? sanitize_text_field(wp_unslash($_GET[$key]))
        : $default;
}

function ap100_filter_args()
{
    $args = [];
    $keys = [
        'region',
        'city',
        'property_type',
        'price_min',
        'price_max',
        'rooms',
        'area_min',
        'area_max',
        'floor',
        'floors',
        'market',
        'condition',
        'feature',
        'orderby',
        'q',
    ];

    foreach ($keys as $key) {
        $value = ap100_get_param($key);
        if ($value !== '') {
            $args[$key] = $value;
        }
    }

    return $args;
}

function ap100_money($price)
{
    if ($price === '' || !is_numeric($price)) {
        return '';
    }
    return number_format_i18n((float) $price, 0) . ' ₽';
}

function ap100_meta($post_id, $key, $default = '')
{
    $value = get_post_meta($post_id, $key, true);
    return $value !== '' ? $value : $default;
}

function ap100_placeholder($text = 'Фото скоро появится')
{
    return '<div class="placeholder"><span>' . esc_html($text) . '</span></div>';
}

function ap100_gallery_ids($post_id)
{
    $raw = ap100_meta($post_id, '_ap_gallery', '');
    if (!$raw) {
        return [];
    }
    $ids = array_map('absint', preg_split('/\s*,\s*/', $raw));
    return array_values(array_filter(array_unique($ids)));
}

function ap100_term_has_properties($term, $taxonomy = 'property')
{
    if (is_object($term)) {
        $term_id = (int) $term->term_id;
    } else {
        $term = get_term((int) $term, $taxonomy);
        if (!$term || is_wp_error($term)) {
            return false;
        }
        $term_id = (int) $term->term_id;
    }

    $posts = get_posts([
        'post_type'      => 'property',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'no_found_rows'  => true,
        'tax_query'      => [
            [
                'taxonomy' => $taxonomy,
                'field'    => 'term_id',
                'terms'    => [$term_id],
            ],
        ],
    ]);

    return !empty($posts);
}

// ИСПРАВЛЕНО: оптимизация запроса (один запрос вместо N+1)
function ap100_get_property_terms($taxonomy)
{
    $terms = get_terms([
        'taxonomy'   => $taxonomy,
        'hide_empty' => true, // WordPress сам отфильтрует термины без объектов
    ]);

    if (is_wp_error($terms) || empty($terms)) {
        return [];
    }

    usort($terms, function ($a, $b) {
        return strnatcasecmp($a->name, $b->name);
    });

    return $terms;
}

function ap100_get_video_embed($url)
{
    $url = $url ? esc_url_raw($url) : '';
    if (!$url) {
        return '';
    }

    if (preg_match('#rutube\.ru/video/([A-Za-z0-9_-]+)#', $url, $matches)) {
        return '<iframe class="video-frame" src="https://rutube.ru/play/embed/' . rawurlencode($matches[1]) . '/" title="Видеообзор" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
    }

    if (preg_match('#(?:vk\.com|vkvideo\.ru)/video(-?\d+)_(\d+)#', $url, $matches)) {
        return '<iframe class="video-frame" src="https://vk.com/video_ext.php?oid=' . rawurlencode($matches[1]) . '&amp;id=' . rawurlencode($matches[2]) . '&amp;hd=2" title="Видеообзор" loading="lazy" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>';
    }

    if (preg_match('#vk\.com/video_ext\.php\?(.+)#', $url, $matches)) {
        parse_str($matches[1], $query);
        if (isset($query['oid'], $query['id'])) {
            return '<iframe class="video-frame" src="https://vk.com/video_ext.php?oid=' . rawurlencode($query['oid']) . '&amp;id=' . rawurlencode($query['id']) . '&amp;hd=2" title="Видеообзор" loading="lazy" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>';
        }
    }

    return '<a class="button button--ghost" href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer">Смотреть видео</a>';
}

function ap100_contact_data()
{
    return [
        'phone'        => ap100_option('phone', '+7 963 575-62-97'),
        'whatsapp'     => ap100_option('whatsapp', '+7 963 575-62-97'),
        'max_personal' => ap100_option('max_personal', 'https://web.max.ru/-78157310684521'),
        'telegram'     => ap100_option('telegram', 'https://t.me/NedvijkaPRO100'),
        'vk'           => ap100_option('vk', 'https://vk.ru/nedvigkapro100'),
        'email'        => ap100_option('email', 'nedvizka99@gmail.com'),
        'max_channel'  => ap100_option('max_channel', 'https://max.ru/join/p2lw9dO2dcs64R8pBhxzQHfd0jtedjeTXUqPPopUYGc'),
    ];
}

// ИСПРАВЛЕНО: get_page_by_path удалена в WP 6.2+, заменена на get_posts
function ap100_contact_url()
{
    $page = get_posts([
        'post_type'      => 'page',
        'name'           => 'contacts',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
    ]);
    return $page ? get_permalink($page[0]) : home_url('/#contacts');
}

function ap100_default_menu()
{
    $items = [
        ['label' => 'Главная', 'url' => home_url('/')],
        ['label' => 'Объекты', 'url' => get_post_type_archive_link('property')],
        ['label' => 'Услуги', 'url' => get_post_type_archive_link('service')],
        ['label' => 'Контакты', 'url' => ap100_contact_url()],
    ];

    echo '<ul class="menu">';
    foreach ($items as $item) {
        echo '<li class="menu-item"><a href="' . esc_url($item['url']) . '">' . esc_html($item['label']) . '</a></li>';
    }
    echo '</ul>';
}