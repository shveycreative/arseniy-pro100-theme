<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $post_id = get_the_ID();
    ?>
    <div class="page-head">
        <div class="container">
            <?php ap100_breadcrumbs(); ?>
            <p class="eyebrow">Услуга</p>
            <h1><?php the_title(); ?></h1>
            <?php if (has_excerpt()) : ?>
                <p class="page-head__lead"><?php echo esc_html(get_the_excerpt()); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <section class="section">
        <div class="container service-single">
            <div class="prose service-single__content">
                <?php if (has_post_thumbnail()) : ?>
                    <div class="service-single__image"><?php the_post_thumbnail('large', ['loading' => 'eager', 'decoding' => 'async']); ?></div>
                <?php endif; ?>
                <?php the_content(); ?>
            </div>
            <aside class="service-single__aside">
                <div class="contact-card">
                    <p class="eyebrow">Заказать услугу</p>
                    <h2>Обсудим детали</h2>
                    <p>Оставьте заявку, и я свяжусь с вами, чтобы уточнить задачу и следующий шаг.</p>
                    <?php echo do_shortcode('[ap100_form type="service" id="' . $post_id . '"]'); ?>
                </div>
            </aside>
        </div>
    </section>
    <?php
endwhile;

get_footer();