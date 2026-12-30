<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', function () {
    add_menu_page(
        'ARSENIY PRO100',
        'ARSENIY PRO100',
        'manage_options',
        'ap100-settings',
        'ap100_render_settings_page',
        'dashicons-admin-generic',
        61
    );
});

add_action('admin_init', function () {
    register_setting('ap100_options_group', 'ap100_options', [
        'type' => 'array',
        'sanitize_callback' => 'ap100_sanitize_options',
    ]);
});

function ap100_sanitize_options($input)
{
    $input = is_array($input) ? $input : [];
    $output = [];

    $text_fields = [
        'hero_title',
        'hero_text',
        'hero_button_primary',
        'hero_button_secondary',
        'phone',
        'whatsapp',
    ];

    foreach ($text_fields as $field) {
        $output[$field] = sanitize_text_field($input[$field] ?? '');
    }

    $output['about_text'] = sanitize_textarea_field($input['about_text'] ?? '');

    $url_fields = [
        'max_personal',
        'telegram',
        'vk',
        'max_channel',
        'privacy_url',
    ];

    foreach ($url_fields as $field) {
        $output[$field] = esc_url_raw($input[$field] ?? '');
    }

    $output['photo_id'] = absint($input['photo_id'] ?? 0);
    $output['email'] = sanitize_email($input['email'] ?? '');
    $output['recipient_email'] = sanitize_email($input['recipient_email'] ?? '');

    if (!$output['recipient_email']) {
        $output['recipient_email'] = $output['email'] ?: 'nedvizka99@gmail.com';
    }

    return $output;
}

function ap100_render_settings_page()
{
    $options = get_option('ap100_options', []);
    $photo_id = absint($options['photo_id'] ?? 0);
    ?>
    <div class="wrap">
        <h1>ARSENIY PRO100 — настройки темы</h1>
        <form method="post" action="options.php">
            <?php settings_fields('ap100_options_group'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="ap100_photo_id">Фото Арсения</label></th>
                    <td>
                        <input type="hidden" id="ap100_photo_id" name="ap100_options[photo_id]" value="<?php echo esc_attr($photo_id); ?>">
                        <div id="ap100-photo-preview" class="ap100-media-preview">
                            <?php if ($photo_id) : ?>
                                <?php echo wp_get_attachment_image($photo_id, 'medium', false, ['style' => 'max-width:240px;height:auto;']); ?>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="button ap100-media-upload" data-target="#ap100_photo_id" data-preview="#ap100-photo-preview" data-multiple="0">Выбрать фото</button>
                        <button type="button" class="button ap100-media-clear" data-target="#ap100_photo_id" data-preview="#ap100-photo-preview">Очистить</button>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_hero_title">Hero: заголовок</label></th>
                    <td><input class="large-text" type="text" id="ap100_hero_title" name="ap100_options[hero_title]" value="<?php echo esc_attr($options['hero_title'] ?? 'Недвижимость с Арсением PRO100'); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_hero_text">Hero: текст</label></th>
                    <td><textarea class="large-text" rows="3" id="ap100_hero_text" name="ap100_options[hero_text]"><?php echo esc_textarea($options['hero_text'] ?? 'Персональный подход к выбору, продаже и сопровождению недвижимости.'); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_hero_button_primary">Hero: основная кнопка</label></th>
                    <td><input class="regular-text" type="text" id="ap100_hero_button_primary" name="ap100_options[hero_button_primary]" value="<?php echo esc_attr($options['hero_button_primary'] ?? 'Обсудить задачу'); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_hero_button_secondary">Hero: дополнительная кнопка</label></th>
                    <td><input class="regular-text" type="text" id="ap100_hero_button_secondary" name="ap100_options[hero_button_secondary]" value="<?php echo esc_attr($options['hero_button_secondary'] ?? 'Смотреть объекты'); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_about_text">Обо мне</label></th>
                    <td><textarea class="large-text" rows="8" id="ap100_about_text" name="ap100_options[about_text]"><?php echo esc_textarea($options['about_text'] ?? ''); ?></textarea><p class="description">Текст от первого лица. Не указывайте неподтверждённые достижения и цифры.</p></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_phone">Телефон</label></th>
                    <td><input class="regular-text" type="text" id="ap100_phone" name="ap100_options[phone]" value="<?php echo esc_attr($options['phone'] ?? '+7 963 575-62-97'); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_whatsapp">WhatsApp</label></th>
                    <td><input class="regular-text" type="text" id="ap100_whatsapp" name="ap100_options[whatsapp]" value="<?php echo esc_attr($options['whatsapp'] ?? '+7 963 575-62-97'); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_max_personal">Личный MAX</label></th>
                    <td><input class="large-text" type="url" id="ap100_max_personal" name="ap100_options[max_personal]" value="<?php echo esc_attr($options['max_personal'] ?? 'https://web.max.ru/-78157310684521'); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_telegram">Telegram</label></th>
                    <td><input class="large-text" type="url" id="ap100_telegram" name="ap100_options[telegram]" value="<?php echo esc_attr($options['telegram'] ?? 'https://t.me/NedvijkaPRO100'); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_vk">VK</label></th>
                    <td><input class="large-text" type="url" id="ap100_vk" name="ap100_options[vk]" value="<?php echo esc_attr($options['vk'] ?? 'https://vk.ru/nedvigkapro100'); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_email">Контактный email</label></th>
                    <td><input class="regular-text" type="email" id="ap100_email" name="ap100_options[email]" value="<?php echo esc_attr($options['email'] ?? 'nedvizka99@gmail.com'); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_recipient_email">Email получателя заявок</label></th>
                    <td><input class="regular-text" type="email" id="ap100_recipient_email" name="ap100_options[recipient_email]" value="<?php echo esc_attr($options['recipient_email'] ?? 'nedvizka99@gmail.com'); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_max_channel">MAX-канал</label></th>
                    <td><input class="large-text" type="url" id="ap100_max_channel" name="ap100_options[max_channel]" value="<?php echo esc_attr($options['max_channel'] ?? 'https://max.ru/join/p2lw9dO2dcs64R8pBhxzQHfd0jtedjeTXUqPPopUYGc'); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ap100_privacy_url">Политика конфиденциальности</label></th>
                    <td><input class="large-text" type="url" id="ap100_privacy_url" name="ap100_options[privacy_url]" value="<?php echo esc_attr($options['privacy_url'] ?? ''); ?>" placeholder="https://example.ru/privacy/"><p class="description">Обязательно укажите ссылку на согласованную политику обработки персональных данных. Без неё формы не выводятся.</p></td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}