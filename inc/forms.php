<?php
if (!defined('ABSPATH')) {
    exit;
}

add_shortcode('ap100_form', function ($atts) {
    $atts = shortcode_atts([
        'type' => 'general',
        'id' => 0,
    ], $atts, 'ap100_form');

    $type = sanitize_key($atts['type']);
    $id = absint($atts['id']);

    if (!in_array($type, ['general', 'property', 'service'], true)) {
        $type = 'general';
    }

    $privacy_url = ap100_option('privacy_url');

    if (!$privacy_url) {
        return '<div class="empty-state"><h3>Форма временно недоступна</h3><p>Владелец сайта ещё не указал ссылку на политику конфиденциальности.</p></div>';
    }

    $titles = [
        'general' => 'Обсудить задачу',
        'property' => 'Запрос по объекту',
        'service' => 'Заказать услугу',
    ];

    $form_id = wp_unique_id('ap100-form-');

    ob_start();
    ?>
    <form id="<?php echo esc_attr($form_id); ?>" class="ap100-form" data-ap100-form method="post" novalidate>
        <h3 class="ap100-form__title"><?php echo esc_html($titles[$type]); ?></h3>

        <input type="hidden" name="action" value="ap100_submit_form">
        <input type="hidden" name="form_type" value="<?php echo esc_attr($type); ?>">
        <input type="hidden" name="object_id" value="<?php echo esc_attr($type === 'property' ? $id : 0); ?>">
        <input type="hidden" name="service_id" value="<?php echo esc_attr($type === 'service' ? $id : 0); ?>">
        <?php wp_nonce_field('ap100_public', 'ap100_nonce', false, false); ?>

        <div class="ap100-hp" aria-hidden="true">
            <label>Не заполняйте это поле
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </label>
        </div>

        <p class="form-field">
            <label for="<?php echo esc_attr($form_id); ?>-name">Имя <span aria-hidden="true">*</span></label>
            <input id="<?php echo esc_attr($form_id); ?>-name" type="text" name="name" autocomplete="name" required maxlength="100">
        </p>

        <p class="form-field">
            <label for="<?php echo esc_attr($form_id); ?>-phone">Телефон <span aria-hidden="true">*</span></label>
            <input id="<?php echo esc_attr($form_id); ?>-phone" type="tel" name="phone" autocomplete="tel" required maxlength="40" placeholder="+7">
        </p>

        <p class="form-field">
            <label for="<?php echo esc_attr($form_id); ?>-comment">Комментарий</label>
            <textarea id="<?php echo esc_attr($form_id); ?>-comment" name="comment" rows="4" maxlength="2000"></textarea>
        </p>

        <p class="form-consent">
            <label>
                <input type="checkbox" name="consent" value="1" required>
                <span>Я согласен на обработку персональных данных в соответствии с <a href="<?php echo esc_url($privacy_url); ?>" target="_blank" rel="noopener noreferrer">политикой конфиденциальности</a>.</span>
            </label>
        </p>

        <button class="button button--primary" type="submit">Отправить заявку</button>
        <p class="form-message" data-ap100-message role="status" aria-live="polite"></p>
    </form>
    <?php
    return ob_get_clean();
});