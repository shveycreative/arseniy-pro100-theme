<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="page-head">
    <div class="container">
        <?php ap100_breadcrumbs(); ?>
        <p class="eyebrow">Поиск</p>
        <h1>Результаты поиска</h1>
        <p class="page-head__lead">По запросу: «<?php echo esc_html(get_search_query()); ?>»</p>
    </div>
</div>
<section class="section">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="property-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <?php if (get_post_type() === 'property') : ?>
                        <?php ap100_property_card(get_the_ID()); ?>
                    <?php elseif (get_post_type() === 'service') : ?>
                        <?php ap100_service_card(get_the_ID()); ?>
                    <?php else : ?>
                        <article class="service-card">
                            <h3><a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a></h3>
                            <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
                            <a class="text-link" href="<?php echo esc_url(get_permalink()); ?>">Подробнее</a>
                        </article>
                    <?php endif; ?>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination(['mid_size' => 1]); ?>
        <?php else : ?>
            <?php ap100_empty_state('Ничего не найдено', 'Попробуйте изменить запрос.', get_post_type_archive_link('property'), 'Перейти в каталог'); ?>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>