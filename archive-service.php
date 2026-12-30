<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="page-head">
    <div class="container">
        <?php ap100_breadcrumbs(); ?>
        <p class="eyebrow">Услуги</p>
        <h1>Сопровождение и решения под вашу задачу</h1>
        <p class="page-head__lead">Покупка, продажа, ипотека, инвестиции и переезд — с личным участием Арсения.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="service-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <?php ap100_service_card(get_the_ID()); ?>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination(['mid_size' => 1]); ?>
        <?php else : ?>
            <?php ap100_empty_state('Услуги скоро появятся', 'Разделы услуг ещё не опубликованы.', ap100_contact_url(), 'Обсудить задачу'); ?>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>