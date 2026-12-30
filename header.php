<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main">Перейти к содержимому</a>

<header class="site-header">
    <div class="container site-header__inner">
        <div class="site-header__brand">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
                    <span class="brand__mark">AP</span>
                    <span class="brand__text">
                        <strong>ARSENIY PRO100</strong>
                        <small>Недвижимость</small>
                    </span>
                </a>
            <?php endif; ?>
        </div>

        <nav class="site-header__nav desktop-nav" aria-label="Основная навигация">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'fallback_cb' => 'ap100_default_menu',
                'depth' => 1,
            ]);
            ?>
        </nav>

        <div class="site-header__actions">
            <a class="header-phone" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', ap100_option('phone', '+7 963 575-62-97'))); ?>">
                <?php echo esc_html(ap100_option('phone', '+7 963 575-62-97')); ?>
            </a>
            <a class="button button--primary button--small header-cta" href="<?php echo esc_url(ap100_contact_url()); ?>">
                Обсудить задачу
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu">
                <span class="screen-reader-text">Открыть меню</span>
                <span class="menu-toggle__lines" aria-hidden="true"></span>
            </button>
        </div>
    </div>

    <nav id="mobile-menu" class="mobile-nav" aria-label="Мобильная навигация">
        <div class="container">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'fallback_cb' => 'ap100_default_menu',
                'depth' => 1,
            ]);
            ?>
            <a class="button button--primary" href="<?php echo esc_url(ap100_contact_url()); ?>">Обсудить задачу</a>
            <a class="mobile-nav__phone" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', ap100_option('phone', '+7 963 575-62-97'))); ?>">
                <?php echo esc_html(ap100_option('phone', '+7 963 575-62-97')); ?>
            </a>
        </div>
    </nav>
</header>

<main id="main" class="site-main">