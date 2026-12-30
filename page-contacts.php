<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$contacts = ap100_contact_data();
$whatsapp_number = preg_replace('/[^0-9]/', '', $contacts['whatsapp']);
$whatsapp_url = $whatsapp_number ? 'https://wa.me/' . $whatsapp_number : '';
?>

<div class="page-head">
    <div class="container">
        <?php ap100_breadcrumbs(); ?>
        <p class="eyebrow">Контакты</p>
        <h1>Связаться со мной</h1>
        <p class="page-head__lead">Выберите удобный способ связи или оставьте заявку в форме.</p>
    </div>
</div>

<section class="section">
    <div class="container contacts-grid">
        <div class="contacts-list">
            <a class="contact-tile" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $contacts['phone'])); ?>">
                <span>Телефон</span>
                <strong><?php echo esc_html($contacts['phone']); ?></strong>
            </a>
            <a class="contact-tile" href="mailto:<?php echo esc_attr($contacts['email']); ?>">
                <span>Email</span>
                <strong><?php echo esc_html($contacts['email']); ?></strong>
            </a>
            <?php if ($whatsapp_url) : ?>
                <a class="contact-tile" href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" rel="noopener noreferrer">
                    <span>WhatsApp</span>
                    <strong>Написать в WhatsApp</strong>
                </a>
            <?php endif; ?>
            <a class="contact-tile" href="<?php echo esc_url($contacts['telegram']); ?>" target="_blank" rel="noopener noreferrer">
                <span>Telegram</span>
                <strong>@NedvijkaPRO100</strong>
            </a>
            <a class="contact-tile" href="<?php echo esc_url($contacts['max_personal']); ?>" target="_blank" rel="noopener noreferrer">
                <span>Личный MAX</span>
                <strong>Написать в MAX</strong>
            </a>
            <a class="contact-tile" href="<?php echo esc_url($contacts['vk']); ?>" target="_blank" rel="noopener noreferrer">
                <span>VK</span>
                <strong>Сообщество VK</strong>
            </a>
            <a class="contact-tile" href="<?php echo esc_url($contacts['max_channel']); ?>" target="_blank" rel="noopener noreferrer">
                <span>MAX-канал</span>
                <strong>Перейти в канал</strong>
            </a>
        </div>

        <div class="contacts-form">
            <?php echo do_shortcode('[ap100_form type="general"]'); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>