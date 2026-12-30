<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('rest_api_init', function () {
    register_rest_route('ap100/v1', '/locations', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => [
            'type' => [
                'type' => 'string',
                'default' => 'city',
                'sanitize_callback' => 'sanitize_key',
            ],
            'q' => [
                'type' => 'string',
                'default' => '',
                'sanitize_callback' => 'sanitize_text_field',
            ],
        ],
        'callback' => function ($request) {
            $taxonomy = $request->get_param('type') === 'region' ? 'region' : 'city';
            $query = (string) $request->get_param('q');

            $terms = get_terms([
                'taxonomy' => $taxonomy,
                'hide_empty' => false,
                'orderby' => 'name',
                'order' => 'ASC',
            ]);

            if (is_wp_error($terms)) {
                return rest_ensure_response([]);
            }

            $items = [];

            foreach ($terms as $term) {
                if ($query !== '' && stripos($term->name, $query) === false) {
                    continue;
                }

                $items[] = [
                    'id' => $term->term_id,
                    'name' => $term->name,
                    'slug' => $term->slug,
                ];

                if (count($items) >= 10) {
                    break;
                }
            }

            return rest_ensure_response($items);
        },
    ]);
});