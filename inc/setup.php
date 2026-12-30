<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', [
        'search-form',
        'gallery',
        'caption',
        'style',
        'script',
        'navigation-widgets',
    ]);
    add_theme_support('custom-logo', [
        'height' => 80,
        'flex-width' => true,
        'flex-height' => true,
    ]);
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');

    register_nav_menus([
        'primary' => 'Основное меню',
        'footer' => 'Меню в подвале',
    ]);

    add_image_size('ap100-card', 800, 600, true);
    add_image_size('ap100-hero', 1000, 1200, true);
});

add_action('after_switch_theme', function () {
    flush_rewrite_rules();
});

add_action('widgets_init', function () {
    register_sidebar([
        'name' => 'Боковая колонка',
        'id' => 'sidebar-1',
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget__title">',
        'after_title' => '</h2>',
    ]);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'ap100-style',
        get_stylesheet_uri(),
        [],
        AP100_VERSION
    );

    wp_enqueue_style(
        'ap100-main',
        get_template_directory_uri() . '/assets/css/main.css',
        ['ap100-style'],
        AP100_VERSION
    );

    wp_enqueue_script(
        'ap100-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        AP100_VERSION,
        true
    );

    wp_localize_script('ap100-main', 'AP100', [
        'ajaxUrl' => esc_url_raw(admin_url('admin-ajax.php')),
        'nonce' => wp_create_nonce('ap100_public'),
        'restUrl' => esc_url_raw(rest_url('ap100/v1')),
    ]);
});

add_action('admin_enqueue_scripts', function ($hook) {
    $allowed = [
        'toplevel_page_ap100-settings',
        'post.php',
        'post-new.php',
    ];

    if (!in_array($hook, $allowed, true)) {
        return;
    }

    wp_enqueue_media();

    wp_enqueue_script(
        'ap100-admin',
        get_template_directory_uri() . '/assets/js/admin.js',
        ['jquery'],
        AP100_VERSION,
        true
    );
});

add_filter('body_class', function ($classes) {
    $classes[] = 'ap100';

    return $classes;
});

add_filter('excerpt_more', function ($more) {
    return '…';
});

add_filter('excerpt_length', function () {
    return 24;
});