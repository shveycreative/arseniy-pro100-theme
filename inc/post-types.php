<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('init', function () {
    register_post_type('property', [
        'labels' => [
            'name' => 'Недвижимость',
            'singular_name' => 'Объект',
            'add_new' => 'Добавить объект',
            'add_new_item' => 'Новый объект',
            'edit_item' => 'Редактировать объект',
            'all_items' => 'Все объекты',
            'search_items' => 'Поиск объектов',
            'not_found' => 'Объекты не найдены',
        ],
        'public' => true,
        'has_archive' => true,
        'rewrite' => ['slug' => 'objects', 'with_front' => false],
        'menu_icon' => 'dashicons-building',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions'],
        'show_in_rest' => true,
    ]);

    register_post_type('service', [
        'labels' => [
            'name' => 'Услуги',
            'singular_name' => 'Услуга',
            'add_new' => 'Добавить услугу',
            'add_new_item' => 'Новая услуга',
            'edit_item' => 'Редактировать услугу',
            'all_items' => 'Все услуги',
            'search_items' => 'Поиск услуг',
            'not_found' => 'Услуги не найдены',
        ],
        'public' => true,
        'has_archive' => true,
        'rewrite' => ['slug' => 'services', 'with_front' => false],
        'menu_icon' => 'dashicons-portfolio',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions'],
        'show_in_rest' => true,
    ]);

    register_post_type('review', [
        'labels' => [
            'name' => 'Отзывы',
            'singular_name' => 'Отзыв',
            'add_new' => 'Добавить отзыв',
            'add_new_item' => 'Новый отзыв',
            'edit_item' => 'Редактировать отзыв',
            'all_items' => 'Все отзывы',
            'search_items' => 'Поиск отзывов',
            'not_found' => 'Отзывы не найдены',
        ],
        'public' => true,
        'has_archive' => false,
        'show_ui' => true,
        'show_in_rest' => true,
        'supports' => ['title', 'editor', 'thumbnail'],
        'rewrite' => ['slug' => 'reviews', 'with_front' => false],
        'menu_icon' => 'dashicons-format-quote',
    ]);

    register_taxonomy('region', 'property', [
        'labels' => [
            'name' => 'Регионы',
            'singular_name' => 'Регион',
            'add_new_item' => 'Добавить регион',
            'edit_item' => 'Редактировать регион',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'region', 'with_front' => false],
    ]);

    register_taxonomy('city', 'property', [
        'labels' => [
            'name' => 'Города',
            'singular_name' => 'Город',
            'add_new_item' => 'Добавить город',
            'edit_item' => 'Редактировать город',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'city', 'with_front' => false],
    ]);

    register_taxonomy('property_type', 'property', [
        'labels' => [
            'name' => 'Типы недвижимости',
            'singular_name' => 'Тип недвижимости',
            'add_new_item' => 'Добавить тип',
            'edit_item' => 'Редактировать тип',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'property-type', 'with_front' => false],
    ]);

    register_taxonomy('property_market', 'property', [
        'labels' => [
            'name' => 'Тип рынка',
            'singular_name' => 'Тип рынка',
            'add_new_item' => 'Добавить тип рынка',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'market', 'with_front' => false],
    ]);

    register_taxonomy('property_condition', 'property', [
        'labels' => [
            'name' => 'Состояние объекта',
            'singular_name' => 'Состояние',
            'add_new_item' => 'Добавить состояние',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'condition', 'with_front' => false],
    ]);

    // ИСПРАВЛЕНО: register_post_status вызывается для каждого статуса отдельно
    register_post_status('ap_sold', [
        'label'                     => 'Продан',
        'public'                    => false,
        'internal'                  => true,
        'exclude_from_search'       => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop('Продан <span class="count">(%s)</span>', 'Продано <span class="count">(%s)</span>'),
    ]);

    register_post_status('ap_archived', [
        'label'                     => 'Снят с публикации',
        'public'                    => false,
        'internal'                  => true,
        'exclude_from_search'       => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop('Снят с публикации <span class="count">(%s)</span>', 'Снято с публикации <span class="count">(%s)</span>'),
    ]);
});

add_action('pre_get_posts', function ($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    $property_taxonomies = [
        'region',
        'city',
        'property_type',
        'property_market',
        'property_condition',
    ];

    // ИСПРАВЛЕНО: is_tax вместо is_taxonomy
    $is_property_archive = $query->is_post_type_archive('property')
        || $query->is_tax($property_taxonomies);

    if (!$is_property_archive) {
        return;
    }

    $query->set('post_type', 'property');
    $query->set('post_status', 'publish');
    $query->set('posts_per_page', 9);

    $meta_query = $query->get('meta_query') ?: [];
    $tax_query = $query->get('tax_query') ?: [];

    $resolve_term = function ($value, $taxonomy) {
        if ($value === '') {
            return 0;
        }
        $term = get_term_by('slug', sanitize_title($value), $taxonomy);
        if (!$term) {
            $term = get_term_by('name', $value, $taxonomy);
        }
        return $term && !is_wp_error($term) ? (int) $term->term_id : 0;
    };

    $tax_filters = [
        'region' => 'region',
        'city' => 'city',
        'property_type' => 'property_type',
        'market' => 'property_market',
        'condition' => 'property_condition',
    ];

    foreach ($tax_filters as $param => $taxonomy) {
        $value = ap100_get_param($param);
        if ($value === '') {
            continue;
        }
        $term_id = $resolve_term($value, $taxonomy);
        $tax_query[] = [
            'taxonomy' => $taxonomy,
            'field'    => 'term_id',
            'terms'    => $term_id ?: [-1],
            'operator' => 'IN',
        ];
    }

    $price_min = ap100_get_param('price_min');
    $price_max = ap100_get_param('price_max');

    if ($price_min !== '' && is_numeric($price_min)) {
        $meta_query[] = [
            'key'     => '_ap_price',
            'value'   => (float) $price_min,
            'compare' => '>=',
            'type'    => 'DECIMAL(12,2)',
        ];
    }

    if ($price_max !== '' && is_numeric($price_max)) {
        $meta_query[] = [
            'key'     => '_ap_price',
            'value'   => (float) $price_max,
            'compare' => '<=',
            'type'    => 'DECIMAL(12,2)',
        ];
    }

    $rooms = ap100_get_param('rooms');
    if ($rooms !== '') {
        if ($rooms === '6+') {
            $meta_query[] = [
                'key'     => '_ap_rooms',
                'value'   => 6,
                'compare' => '>=',
                'type'    => 'NUMERIC',
            ];
        } elseif (is_numeric($rooms)) {
            $meta_query[] = [
                'key'     => '_ap_rooms',
                'value'   => (int) $rooms,
                'compare' => '=',
                'type'    => 'NUMERIC',
            ];
        }
    }

    $area_min = ap100_get_param('area_min');
    $area_max = ap100_get_param('area_max');

    if ($area_min !== '' && is_numeric($area_min)) {
        $meta_query[] = [
            'key'     => '_ap_area',
            'value'   => (float) $area_min,
            'compare' => '>=',
            'type'    => 'DECIMAL(10,2)',
        ];
    }

    if ($area_max !== '' && is_numeric($area_max)) {
        $meta_query[] = [
            'key'     => '_ap_area',
            'value'   => (float) $area_max,
            'compare' => '<=',
            'type'    => 'DECIMAL(10,2)',
        ];
    }

    foreach (['floor' => '_ap_floor', 'floors' => '_ap_floors'] as $param => $meta_key) {
        $value = ap100_get_param($param);
        if ($value !== '' && is_numeric($value)) {
            $meta_query[] = [
                'key'     => $meta_key,
                'value'   => (int) $value,
                'compare' => '=',
                'type'    => 'NUMERIC',
            ];
        }
    }

    $feature = ap100_get_param('feature');
    if ($feature !== '') {
        $meta_query[] = [
            'key'     => '_ap_features',
            'value'   => $feature,
            'compare' => 'LIKE',
        ];
    }

    $search = ap100_get_param('q');
    if ($search !== '') {
        $query->set('s', $search);
    }

    $orderby = ap100_get_param('orderby');
    if ($orderby === 'price_asc') {
        $query->set('meta_key', '_ap_price');
        $query->set('orderby', 'meta_value_num');
        $query->set('order', 'ASC');
    } elseif ($orderby === 'price_desc') {
        $query->set('meta_key', '_ap_price');
        $query->set('orderby', 'meta_value_num');
        $query->set('order', 'DESC');
    } else {
        $query->set('orderby', 'date');
        $query->set('order', 'DESC');
    }

    if ($meta_query) {
        $query->set('meta_query', $meta_query);
    }

    if ($tax_query) {
        $query->set('tax_query', $tax_query);
    }
});

add_action('template_redirect', function () {
    // ИСПРАВЛЕНО: is_tax вместо is_taxonomy
    if (is_tax(['region', 'city', 'property_type', 'property_market', 'property_condition'])) {
        $term = get_queried_object();
        if ($term && !ap100_term_has_properties($term, $term->taxonomy)) {
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
        }
    }

    if (is_singular('property')) {
        $post = get_queried_object();
        if (
            $post
            && $post->post_status !== 'publish'
            && !current_user_can('edit_post', $post->ID)
        ) {
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
        }
    }
});