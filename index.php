<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="page-head">
    <div class="container">
        <?php ap100_breadcrumbs(); ?>

        <p class="eyebrow">Материалы</p>
        <h1>
            <?php
            if (is_search()) {
                echo 'Результаты поиска';
            } else {
                echo esc_html(get_the_archive_title());
            }
            ?>
        </h1>

        <?php if (is_search()) : ?>
            <p class="page-head__lead">
                По запросу: «<?php echo esc_html(get_search_query()); ?>»
            </p>
        <?php endif; ?>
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
                        <article <?php post_class('service-card'); ?>>
                            <h2>
                                <a href="<?php echo esc_url(get_permalink()); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <?php if (has_excerpt()) : ?>
                                <p><?php echo esc_html(get_the_excerpt()); ?></p>
                            <?php endif; ?>

                            <a class="text-link" href="<?php echo esc_url(get_permalink()); ?>">
                                Подробнее <span aria-hidden="true">→</span>
                            </a>
                        </article>
                    <?php endif; ?>
                <?php endwhile; ?>
            </div>

            <?php
            the_posts_pagination([
                'mid_size' => 1,
            ]);
            ?>
        <?php else : ?>
            <?php
            ap100_empty_state(
                'Материалы пока не опубликованы',
                'Попробуйте вернуться позже или перейти в каталог недвижимости.',
                get_post_type_archive_link('property'),
                'Смотреть объекты'
            );
            ?>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>