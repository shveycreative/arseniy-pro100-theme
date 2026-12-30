<?php
if (!defined('ABSPATH')) {
    exit;
}

// Иконка: если есть assets/icons/{name}.svg, берём её, иначе нейтральную.
function ap100_icon($name)
{
    $file = get_template_directory() . '/assets/icons/' . $name . '.svg';
    if (is_readable($file)) {
        return '<span class="icon" aria-hidden="true">' . file_get_contents($file) . '</span>';
    }
    $path = $name === 'vk'
        ? '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-4 3-6 6-6s6 2 6 6M16 5a3 3 0 010 6M18 14c2 1 3 3 3 6"/>'
        : ($name === 'telegram'
            ? '<path d="M21 4L3 11l6 2 2 6 3-4 5 4z"/>'
            : '<path d="M4 5h16v11H9l-5 4z"/>');
    return '<span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round">' . $path . '</svg></span>';
}

add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('ap100_certs', ['title' => 'Главная: фото и сертификаты']);
    foreach (['ap100_hero_bg' => 'Фон первого экрана', 'ap100_cta_bg' => 'Фон блока с формой'] as $id => $label) {
        $wp_customize->add_setting($id, ['sanitize_callback' => 'absint']);
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, $id, ['label' => $label, 'section' => 'ap100_certs', 'mime_type' => 'image']));
    }
    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting("ap100_cert_$i", ['sanitize_callback' => 'absint']);
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, "ap100_cert_$i", [
            'label' => "Сертификат $i",
            'section' => 'ap100_certs',
            'mime_type' => 'image',
        ]));
    }
});

// Видео VK / Rutube на странице объекта.
add_filter('the_content', function ($content) {
    if (!is_singular('property') || !in_the_loop() || !is_main_query()) {
        return $content;
    }
    $url = (string) get_post_meta(get_the_ID(), '_ap_video_url', true);
    $src = '';
    $code = (string) get_post_meta(get_the_ID(), '_ap_vk_video', true);
    if ($code) {
        $url = '';
        $src = $code;
    }
    if (preg_match('~(?:vk\.com|vkvideo\.ru)/.*video(-?\d+)_(\d+)~', $url, $m)) {
        $src = 'https://vk.com/video_ext.php?oid=' . $m[1] . '&id=' . $m[2];
    } elseif (preg_match('~rutube\.ru/video/([a-z0-9]+)~i', $url, $m)) {
        $src = 'https://rutube.ru/play/embed/' . $m[1];
    }
    if ($src) {
        $content .= '<div class="video-box"><iframe src="' . esc_url($src) . '" title="Видео объекта" allow="fullscreen; encrypted-media; picture-in-picture" allowfullscreen loading="lazy"></iframe></div>';
    }
    return $content;
});
