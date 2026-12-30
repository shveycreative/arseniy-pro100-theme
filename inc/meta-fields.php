<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('add_meta_boxes', function () {
    add_meta_box(
        'ap100_property_details',
        'Параметры объекта',
        'ap100_property_details_box',
        'property',
        'normal',
        'high'
    );
});

function ap100_property_details_box($post)
{
    wp_nonce_field('ap100_save_property', 'ap100_property_nonce');

    $price = ap100_meta($post->ID, '_ap_price');
    $address = ap100_meta($post->ID, '_ap_address');
    $rooms = ap100_meta($post->ID, '_ap_rooms');
    $area = ap100_meta($post->ID, '_ap_area');
    $floor = ap100_meta($post->ID, '_ap_floor');
    $floors = ap100_meta($post->ID, '_ap_floors');
    $features = ap100_meta($post->ID, '_ap_features');
    $video = ap100_meta($post->ID, '_ap_video_url');
    $gallery = ap100_meta($post->ID, '_ap_gallery');
    $featured = ap100_meta($post->ID, '_ap_featured');
    ?>
    <div class="ap100-meta-grid">
        <p>
            <label for="ap100_price"><strong>Цена, ₽</strong></label><br>
            <input type="number" min="0" step="1" id="ap100_price" name="ap100_price" value="<?php echo esc_attr($price); ?>" class="widefat">
        </p>
        <p>
            <label for="ap100_address"><strong>Адрес / местоположение</strong></label><br>
            <input type="text" id="ap100_address" name="ap100_address" value="<?php echo esc_attr($address); ?>" class="widefat">
        </p>
        <p>
            <label for="ap100_rooms"><strong>Комнат</strong></label><br>
            <input type="number" min="0" step="1" id="ap100_rooms" name="ap100_rooms" value="<?php echo esc_attr($rooms); ?>" class="small-text">
        </p>
        <p>
            <label for="ap100_area"><strong>Площадь, м²</strong></label><br>
            <input type="number" min="0" step="0.1" id="ap100_area" name="ap100_area" value="<?php echo esc_attr($area); ?>" class="small-text">
        </p>
        <p>
            <label for="ap100_floor"><strong>Этаж</strong></label><br>
            <input type="number" min="0" step="1" id="ap100_floor" name="ap100_floor" value="<?php echo esc_attr($floor); ?>" class="small-text">
        </p>
        <p>
            <label for="ap100_floors"><strong>Этажность</strong></label><br>
            <input type="number" min="0" step="1" id="ap100_floors" name="ap100_floors" value="<?php echo esc_attr($floors); ?>" class="small-text">
        </p>
    </div>

    <p>
        <label for="ap100_features"><strong>Преимущества и дополнительные характеристики</strong><br>
        <span class="description">Каждый пункт с новой строки.</span></label>
        <textarea id="ap100_features" name="ap100_features" rows="6" class="widefat"><?php echo esc_textarea($features); ?></textarea>
    </p>

    <p>
        <label for="ap100_video_url"><strong>Ссылка на видео VK или Rutube</strong></label><br>
        <input type="url" id="ap100_video_url" name="ap100_video_url" value="<?php echo esc_attr($video); ?>" class="widefat" placeholder="https://rutube.ru/video/...">
    </p>

    <p>
        <label><strong>Галерея изображений</strong></label><br>
        <input type="hidden" id="ap100-gallery" name="ap100_gallery" value="<?php echo esc_attr($gallery); ?>">
        <div id="ap100-gallery-preview" class="ap100-media-preview">
            <?php foreach (ap100_gallery_ids($post->ID) as $attachment_id) : ?>
                <?php echo wp_get_attachment_image($attachment_id, 'thumbnail', false, ['style' => 'width:90px;height:70px;object-fit:cover;margin:0 6px 6px 0;']); ?>
            <?php endforeach; ?>
        </div>
        <button type="button" class="button ap100-media-upload" data-target="#ap100-gallery" data-preview="#ap100-gallery-preview" data-multiple="1">Добавить изображения</button>
        <button type="button" class="button ap100-media-clear" data-target="#ap100-gallery" data-preview="#ap100-gallery-preview">Очистить</button>
    </p>

    <p>
        <label>
            <input type="checkbox" name="ap100_featured" value="1" <?php checked((bool) $featured, true); ?>>
            <strong>Показывать на главной</strong>
        </label>
    </p>
    <?php
}

add_action('save_post_property', function ($post_id) {
    if (
        !isset($_POST['ap100_property_nonce'])
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ap100_property_nonce'])), 'ap100_save_property')
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $number_fields = [
        'ap100_price' => '_ap_price',
        'ap100_rooms' => '_ap_rooms',
        'ap100_floor' => '_ap_floor',
        'ap100_floors' => '_ap_floors',
        'ap100_area' => '_ap_area',
    ];

    foreach ($number_fields as $field => $meta_key) {
        $raw = isset($_POST[$field]) && !is_array($_POST[$field])
            ? sanitize_text_field(wp_unslash($_POST[$field]))
            : '';

        $value = $raw !== '' && is_numeric($raw) ? $raw + 0 : '';

        update_post_meta($post_id, $meta_key, $value);
    }

    $text_fields = [
        'ap100_address' => '_ap_address',
        'ap100_features' => '_ap_features',
        'ap100_video_url' => '_ap_video_url',
    ];

    foreach ($text_fields as $field => $meta_key) {
        $value = isset($_POST[$field]) && !is_array($_POST[$field])
            ? wp_unslash($_POST[$field])
            : '';

        if ($field === 'ap100_features') {
            $value = sanitize_textarea_field($value);
        } elseif ($field === 'ap100_video_url') {
            $value = esc_url_raw($value);
        } else {
            $value = sanitize_text_field($value);
        }

        update_post_meta($post_id, $meta_key, $value);
    }

    $gallery_raw = isset($_POST['ap100_gallery']) && !is_array($_POST['ap100_gallery'])
        ? sanitize_text_field(wp_unslash($_POST['ap100_gallery']))
        : '';

    $gallery_ids = $gallery_raw
        ? array_map('absint', preg_split('/\s*,\s*/', $gallery_raw))
        : [];

    $gallery_ids = array_values(array_filter(array_unique($gallery_ids)));

    update_post_meta($post_id, '_ap_gallery', implode(',', $gallery_ids));

    update_post_meta(
        $post_id,
        '_ap_featured',
        !empty($_POST['ap100_featured']) ? 1 : 0
    );
});

add_filter('manage_property_posts_columns', function ($columns) {
    $new_columns = [];

    foreach ($columns as $key => $label) {
        $new_columns[$key] = $label;

        if ($key === 'title') {
            $new_columns['ap100_price'] = 'Цена';
            $new_columns['ap100_city'] = 'Город';
            $new_columns['ap100_region'] = 'Регион';
            $new_columns['ap100_featured'] = 'На главной';
        }
    }

    return $new_columns;
});

add_action('manage_property_posts_custom_column', function ($column, $post_id) {
    if ($column === 'ap100_price') {
        echo esc_html(ap100_money(ap100_meta($post_id, '_ap_price')));
    }

    if ($column === 'ap100_city') {
        $terms = get_the_terms($post_id, 'city');
        echo esc_html($terms && !is_wp_error($terms) ? implode(', ', wp_list_pluck($terms, 'name')) : '—');
    }

    if ($column === 'ap100_region') {
        $terms = get_the_terms($post_id, 'region');
        echo esc_html($terms && !is_wp_error($terms) ? implode(', ', wp_list_pluck($terms, 'name')) : '—');
    }

    if ($column === 'ap100_featured') {
        echo ap100_meta($post_id, '_ap_featured') ? 'Да' : 'Нет';
    }
}, 10, 2);