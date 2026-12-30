<?php
if (!defined('ABSPATH')) {
    exit;
}

// Настройки → ВКонтакте: ключ доступа.
add_action('admin_menu', function () {
    add_options_page('ВКонтакте', 'ВКонтакте', 'manage_options', 'ap100-vk', function () {
        echo '<div class="wrap"><h1>ВКонтакте</h1><form method="post" action="options.php">';
        settings_fields('ap100_vk');
        echo '<p>Сервисный ключ приложения ВК:</p><input type="password" class="regular-text" name="ap100_vk_token" value="' . esc_attr(get_option('ap100_vk_token')) . '">';
        submit_button();
        echo '</form>';
        echo '<h2>Проверка стены</h2><p>Ссылка на любой пост сообщества (https://vk.com/wall-123_456):</p><form method="post">';
        wp_nonce_field('ap100_wall');
        echo '<input type="url" class="regular-text" name="ap100_wall_url" required> <button class="button">Проверить стену</button></form>';
        if (isset($_POST['ap100_wall_url']) && check_admin_referer('ap100_wall')) {
            if (preg_match('~wall(-\d+)_\d+~', wp_unslash($_POST['ap100_wall_url']), $m)) {
                $r = ap100_vk_request('wall.get', ['owner_id' => $m[1], 'count' => 5]);
                if (isset($r['error'])) {
                    echo '<p><strong>Ошибка ВК: ' . esc_html($r['error']) . '</strong></p>';
                } else {
                    $photos = 0;
                    foreach ($r['items'] as $post) {
                        foreach ($post['attachments'] ?? [] as $att) {
                            $photos += $att['type'] === 'photo' ? 1 : 0;
                        }
                    }
                    echo '<p><strong>Стена читается. Постов получено: ' . count($r['items']) . ', фото в них: ' . (int) $photos . '</strong></p>';
                }
            } else {
                echo '<p>Нужна ссылка вида wall-123_456.</p>';
            }
        }
        echo '</div>';
    });
});
add_action('admin_init', function () {
    register_setting('ap100_vk', 'ap100_vk_token', ['sanitize_callback' => 'sanitize_text_field']);
});

// Поля в объекте.
add_action('add_meta_boxes', function () {
    add_meta_box('ap100_vk_box', 'Фото и видео из ВКонтакте', function ($post) {
        wp_nonce_field('ap100_vk_save', 'ap100_vk_nonce');
        echo '<p>Ссылка на пост сообщества с фото (https://vk.com/wall-123_456):</p><input type="url" class="widefat" name="ap100_vk_album" value="' . esc_attr(get_post_meta($post->ID, '_ap_vk_album', true)) . '">';
        echo '<p>Код видео (iframe) из ВК:</p><textarea class="widefat" rows="3" name="ap100_vk_video">' . esc_textarea(get_post_meta($post->ID, '_ap_vk_video', true)) . '</textarea>';
        $data = ap100_vk_album($post->ID);
        if ($data) {
            echo '<p><strong>' . esc_html(isset($data['error']) ? 'Ошибка ВК: ' . $data['error'] : 'Загружено фото: ' . count($data['photos'])) . '</strong></p>';
        }
    }, 'property', 'normal', 'high');
});

add_action('save_post_property', function ($id) {
    if (!isset($_POST['ap100_vk_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ap100_vk_nonce'])), 'ap100_vk_save') || !current_user_can('edit_post', $id)) {
        return;
    }
    update_post_meta($id, '_ap_vk_album', esc_url_raw(wp_unslash($_POST['ap100_vk_album'] ?? '')));
    // Из кода берём только адрес плеера ВК.
    $code = trim(wp_unslash($_POST['ap100_vk_video'] ?? ''));
    if (preg_match('~src=["\']([^"\']+)~i', $code, $m)) {
        $code = html_entity_decode($m[1]);
    }
    if (strpos($code, '//') === 0) {
        $code = 'https:' . $code;
    }
    $ok = preg_match('~^https://(vk\.com|vk\.ru|vkvideo\.ru)/video_ext\.php\?~', $code);
    update_post_meta($id, '_ap_vk_video', $ok ? esc_url_raw($code) : '');
});

function ap100_vk_request($method, $args)
{
    $args['access_token'] = get_option('ap100_vk_token');
    $args['v'] = '5.199';
    $res = wp_remote_post('https://api.vk.com/method/' . $method, ['body' => $args, 'timeout' => 8]);
    if (is_wp_error($res)) {
        return ['error' => $res->get_error_message()];
    }
    $json = json_decode(wp_remote_retrieve_body($res), true);
    if (!isset($json['response'])) {
        return ['error' => $json['error']['error_msg'] ?? 'нет ответа'];
    }
    return $json['response'];
}

// Один пост стены: сначала по номеру, иначе ищем среди последних 300.
function ap100_vk_post($owner, $id)
{
    $r = ap100_vk_request('wall.getById', ['posts' => $owner . '_' . $id]);
    if (!isset($r['error'])) {
        $items = $r['items'] ?? $r;
        if (!empty($items[0])) {
            return $items[0];
        }
    }
    for ($offset = 0; $offset < 300; $offset += 100) {
        $r = ap100_vk_request('wall.get', ['owner_id' => $owner, 'count' => 100, 'offset' => $offset]);
        if (isset($r['error'])) {
            return $r;
        }
        foreach ($r['items'] as $post) {
            if ((int) $post['id'] === (int) $id) {
                return $post;
            }
        }
        if (count($r['items']) < 100) {
            break;
        }
    }
    return ['error' => 'пост не найден'];
}

// Фото и текст поста, кэш 6 часов.
function ap100_vk_album($post_id)
{
    $url = (string) get_post_meta($post_id, '_ap_vk_album', true);
    if (!preg_match('~wall(-?\d+)_(\d+)~', $url, $m) || !get_option('ap100_vk_token')) {
        return null;
    }
    // Ключ кэша зависит от ссылки, чтобы не показать старый ответ.
    $key = 'ap100_vk_' . $post_id . '_' . md5($url);
    $cached = get_transient($key);
    if (is_array($cached) && !is_admin()) {
        return $cached;
    }
    $post = ap100_vk_post($m[1], $m[2]);
    if (isset($post['error'])) {
        set_transient($key, $post, 10 * MINUTE_IN_SECONDS);
        return $post;
    }
    $data = ['photos' => [], 'description' => $post['text'] ?? ''];
    foreach ($post['attachments'] ?? [] as $att) {
        if ($att['type'] !== 'photo') {
            continue;
        }
        $sizes = $att['photo']['sizes'];
        usort($sizes, function ($a, $b) { return $a['width'] <=> $b['width']; });
        $big = end($sizes);
        $mid = $big;
        foreach ($sizes as $size) {
            if ($size['width'] >= 600) { $mid = $size; break; }
        }
        $data['photos'][] = ['thumb' => $mid['url'], 'full' => $big['url']];
    }
    set_transient($key, $data, 6 * HOUR_IN_SECONDS);
    return $data;
}

add_filter('the_content', function ($content) {
    if (!is_singular('property') || !in_the_loop() || !is_main_query()) {
        return $content;
    }
    $data = ap100_vk_album(get_the_ID());
    if (!$data || isset($data['error'])) {
        return $content;
    }
    $html = '<div class="vk-gallery">';
    foreach ($data['photos'] as $p) {
        $html .= '<a href="' . esc_url($p['full']) . '" target="_blank" rel="noopener"><img src="' . esc_url($p['thumb']) . '" alt="Фото объекта" loading="lazy"></a>';
    }
    $html .= '</div>';
    return $html . wpautop(esc_html($data['description'])) . $content;
}, 9);
