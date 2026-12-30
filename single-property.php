<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
while (have_posts()) : the_post();
    $id = get_the_ID();
    $price = ap100_money(ap100_meta($id, '_ap_price'));
    ?>
    <article class="section">
        <div class="container">
            <?php ap100_breadcrumbs(); ?>
            <h1><?php the_title(); ?></h1>
            <?php if ($price) : ?><p><strong><?php echo esc_html($price); ?></strong></p><?php endif; ?>
            <ul>
                <?php foreach (['_ap_rooms' => 'Комнат', '_ap_area' => 'Площадь, м²', '_ap_floor' => 'Этаж', '_ap_floors' => 'Этажей'] as $key => $label) : ?>
                    <?php if ($value = ap100_meta($id, $key)) : ?>
                        <li><?php echo esc_html($label . ': ' . $value); ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
            <?php the_post_thumbnail('large'); ?>
            <?php the_content(); ?>
            <p><a class="button button--primary" href="<?php echo esc_url(home_url('/#contacts')); ?>">Обсудить объект</a></p>
        </div>
    </article>
<?php endwhile;
get_footer();
