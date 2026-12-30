<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_ajax_ap100_submit_form', 'ap100_handle_form');
add_action('wp_ajax_nopriv_ap100_submit_form', 'ap100_handle_form');

function ap100_handle_form()
{
    if (!check_ajax_referer('ap100_public', 'ap100_nonce', false)) {
        wp_send_json_error([
            'message' => 'Сессия истекла. Обновите страницу и попробуйте снова.',
        ], 400);
    }

    if (!empty($_POST['website'])) {
        wp_send_json_error([
            'message' => 'Не удалось отправить заявку.',
        ], 400);
    }

    $name = isset($_POST['name']) && !is_array($_POST['name'])
        ? sanitize_text_field(wp_unslash($_POST['name']))
        : '';

    $phone = isset($_POST['phone']) && !is_array($_POST['phone'])
        ? sanitize_text_field(wp_unslash($_POST['phone']))
        : '';

    $comment = isset($_POST['comment']) && !is_array($_POST['comment'])
        ? sanitize_textarea_field(wp_unslash($_POST['comment']))
        : '';

    $consent = !empty($_POST['consent']);

    $type = isset($_POST['form_type']) && !is_array($_POST['form_type'])
        ? sanitize_key(wp_unslash($_POST['form_type']))
        : 'general';

    if (!in_array($type, ['general', 'property', 'service'], true)) {
        $type = 'general';
    }

    if (!$name || !$phone || !$consent) {
        wp_send_json_error([
            'message' => 'Заполните имя, телефон и подтвердите согласие на обработку данных.',
        ], 400);
    }

    if (strlen($phone) < 5) {
        wp_send_json_error([
            'message' => 'Укажите корректный номер телефона.',
        ], 400);
    }

    $object_id = 0;
    $service_id = 0;

    if ($type === 'property') {
        $object_id = isset($_POST['object_id']) && !is_array($_POST['object_id'])
            ? absint(wp_unslash($_POST['object_id']))
            : 0;

        $object = get_post($object_id);

        if (!$object || $object->post_type !== 'property' || $object->post_status !== 'publish') {
            wp_send_json_error([
                'message' => 'Объект недоступен для запроса.',
            ], 400);
        }
    }

    if ($type === 'service') {
        $service_id = isset($_POST['service_id']) && !is_array($_POST['service_id'])
            ? absint(wp_unslash($_POST['service_id']))
            : 0;

        $service = get_post($service_id);

        if (!$service || $service->post_type !== 'service' || $service->post_status !== 'publish') {
            wp_send_json_error([
                'message' => 'Услуга недоступна для запроса.',
            ], 400);
        }
    }

    $ip = isset($_SERVER['REMOTE_ADDR'])
        ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR']))
        : 'unknown';

    $rate_key = 'ap100_rl_' . md5($ip);

    if (get_transient($rate_key)) {
        wp_send_json_error([
            'message' => 'Слишком много попыток. Попробуйте через минуту.',
        ], 429);
    }

    set_transient($rate_key, 1, MINUTE_IN_SECONDS);

    $recipient = ap100_option(
        'recipient_email',
        ap100_option('email', 'nedvizka99@gmail.com')
    );

    if (!is_email($recipient)) {
        $recipient = 'nedvizka99@gmail.com';
    }

    $subject = 'Заявка с сайта Арсения PRO100';

    if ($object_id) {
        $subject .= ' — ' . get_the_title($object_id);
    } elseif ($service_id) {
        $subject .= ' — ' . get_the_title($service_id);
    }

    $message = "Имя: {$name}\n";
    $message .= "Телефон: {$phone}\n";
    $message .= "Тип заявки: {$type}\n";

    if ($object_id) {
        $message .= 'Объект: ' . get_the_title($object_id) . "\n";
        $message .= 'Ссылка: ' . get_permalink($object_id) . "\n";
    }

    if ($service_id) {
        $message .= 'Услуга: ' . get_the_title($service_id) . "\n";
        $message .= 'Ссылка: ' . get_permalink($service_id) . "\n";
    }

    $message .= "Комментарий:\n{$comment}\n";
    $message .= "\nДата: " . wp_date('Y-m-d H:i:s') . "\n";

    $headers = ['Content-Type: text/plain; charset=UTF-8'];

    $sent = wp_mail($recipient, $subject, $message, $headers);

    if (!$sent) {
        wp_send_json_error([
            'message' => 'Письмо не отправлено. Позвоните, пожалуйста, или напишите в мессенджер.',
        ], 500);
    }

    wp_send_json_success([
        'message' => 'Спасибо! Заявка отправлена. Арсений свяжется с вами.',
    ]);
}