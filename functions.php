<?php
if (!defined('ABSPATH')) {
    exit;
}

define('AP100_VERSION', '1.4.0');

$ap100_includes = [
    '/inc/helpers.php',
    '/inc/setup.php',
    '/inc/post-types.php',
    '/inc/locations.php',
    '/inc/meta-fields.php',
    '/inc/settings.php',
    '/inc/template-tags.php',
    '/inc/forms.php',
    '/inc/ajax.php',
    '/inc/rest.php',
    '/inc/seo.php',
    '/inc/extras.php',
    '/inc/vk.php',
    '/inc/seed-services.php',
];

foreach ($ap100_includes as $ap100_file) {
    require_once get_template_directory() . $ap100_file;
}