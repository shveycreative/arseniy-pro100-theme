<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="page-head">
    <div class="container">
        <?php ap100_breadcrumbs(); ?>
        <h1><?php echo esc_html(get_the_archive_title()); ?></h1>
        <?php if (get_the_archive_description()) : ?>
            <div class="page-head__description"><?php the_archive_description(); ?></div>
        <?php endif; ?>
    </div>
</div>
<section class="section">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="property-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="service-card">
                        <h3><a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
                        <a class="text-link" href="<?php echo esc_url(get_permalink()); ?>">Подробнее</a>
                    </article>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination(['mid_size' => 1]); ?>
        <?php else : ?>
            <?php ap100_empty_state('Материалы пока не опубликованы'); ?>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>