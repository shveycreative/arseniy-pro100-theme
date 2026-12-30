<?php
if (!defined('ABSPATH')) {
    exit;
}

$contacts = ap100_contact_data();
$privacy_url = ap100_option('privacy_url');
$whatsapp_number = preg_replace('/[^0-9]/', '', $contacts['whatsapp']);
$whatsapp_url = $whatsapp_number ? 'https://wa.me/' . $whatsapp_number : '';
?>
<footer class="site-footer">
    <div class="container site-footer__grid">
        <div class="site-footer__brand">
            <a class="brand brand--footer" href="<?php echo esc_url(home_url('/')); ?>">
                <span class="brand__mark">AP</span>
                <span class="brand__text">
                    <strong>ARSENIY PRO100</strong>
                    <small>Недвижимость</small>
                </span>
            </a>
            <p>Персональный подход к выбору, продаже и сопровождению недвижимости.</p>
        </div>

        <div class="site-footer__column">
            <h2>Навигация</h2>
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container' => false,
                'fallback_cb' => 'ap100_default_menu',
                'depth' => 1,
            ]);
            ?>
        </div>

        <div class="site-footer__column">
            <h2>Контакты</h2>
            <ul class="footer-contacts">
                <li><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $contacts['phone'])); ?>"><?php echo esc_html($contacts['phone']); ?></a></li>
                <li><a href="mailto:<?php echo esc_attr($contacts['email']); ?>"><?php echo esc_html($contacts['email']); ?></a></li>
                <?php if ($whatsapp_url) : ?>
                    <li><a href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo ap100_icon('whatsapp'); ?>WhatsApp</a></li>
                <?php endif; ?>
                <li><a href="<?php echo esc_url($contacts['telegram']); ?>" target="_blank" rel="noopener noreferrer"><?php echo ap100_icon('telegram'); ?>Telegram</a></li>
                <li><a href="<?php echo esc_url($contacts['vk']); ?>" target="_blank" rel="noopener noreferrer"><?php echo ap100_icon('vk'); ?>VK</a></li>
                <li><a href="<?php echo esc_url($contacts['max_personal']); ?>" target="_blank" rel="noopener noreferrer"><?php echo ap100_icon('max'); ?>Личный MAX</a></li>
                <li><a href="<?php echo esc_url($contacts['max_channel']); ?>" target="_blank" rel="noopener noreferrer"><?php echo ap100_icon('max'); ?>MAX-канал</a></li>
            </ul>
        </div>
    </div>

    <div class="container site-footer__bottom">
        <p>© <?php echo esc_html(wp_date('Y')); ?> «Недвижимость с Арсением PRO100»</p>
        <?php if ($privacy_url) : ?>
            <p><a href="<?php echo esc_url($privacy_url); ?>">Политика конфиденциальности</a></p>
        <?php endif; ?>
        <p><strong>SHVĒY Creative Studio © 2026</strong></p>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>