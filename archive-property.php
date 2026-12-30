<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$is_taxonomy = is_taxonomy(['region', 'city', 'property_type', 'property_market', 'property_condition']);
$archive_title = $is_taxonomy ? single_term_title('', false) : 'Объекты недвижимости';
$archive_description = $is_taxonomy ? term_description() : 'Квартиры, дома и загородная недвижимость с личным сопровождением.';

if ($is_taxonomy) {
    $term_link = get_term_link(get_queried_object());
    $archive_url = !is_wp_error($term_link) ? $term_link : get_post_type_archive_link('property');
} else {
    $archive_url = get_post_type_archive_link('property');
}
?>

<div class="page-head">
    <div class="container">
        <?php ap100_breadcrumbs(); ?>
        <p class="eyebrow">Каталог</p>
        <h1><?php echo esc_html($archive_title); ?></h1>
        <?php if ($archive_description) : ?>
            <div class="page-head__description"><?php echo wpautop(wp_kses_post($archive_description)); ?></div>
        <?php endif; ?>
    </div>
</div>

<section class="section section--catalog">
    <div class="container">
        <form class="filters" method="get" action="<?php echo esc_url($archive_url); ?>">
            <div class="filters__grid">
                <p class="form-field">
                    <label for="filter-region">Регион</label>
                    <input id="filter-region" type="text" name="region" value="<?php echo esc_attr(ap100_get_param('region')); ?>" list="ap100-region-list" data-ap100-locations="region" autocomplete="off" placeholder="Начните вводить">
                    <datalist id="ap100-region-list"></datalist>
                </p>

                <p class="form-field">
                    <label for="filter-city">Город</label>
                    <input id="filter-city" type="text" name="city" value="<?php echo esc_attr(ap100_get_param('city')); ?>" list="ap100-city-list" data-ap100-locations="city" autocomplete="off" placeholder="Начните вводить">
                    <datalist id="ap100-city-list"></datalist>
                </p>

                <p class="form-field">
                    <label for="filter-type">Тип недвижимости</label>
                    <select id="filter-type" name="property_type">
                        <option value="">Все типы</option>
                        <?php foreach (ap100_get_property_terms('property_type') as $term) : ?>
                            <option value="<?php echo esc_attr($term->slug); ?>" <?php selected(ap100_get_param('property_type'), $term->slug); ?>><?php echo esc_html($term->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p class="form-field">
                    <label for="filter-rooms">Комнат</label>
                    <select id="filter-rooms" name="rooms">
                        <option value="">Любое</option>
                        <?php foreach (['1', '2', '3', '4', '5', '6+'] as $rooms) : ?>
                            <option value="<?php echo esc_attr($rooms); ?>" <?php selected(ap100_get_param('rooms'), $rooms); ?>><?php echo esc_html($rooms); ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p class="form-field">
                    <label for="filter-market">Тип рынка</label>
                    <select id="filter-market" name="market">
                        <option value="">Любой</option>
                        <?php foreach (ap100_get_property_terms('property_market') as $term) : ?>
                            <option value="<?php echo esc_attr($term->slug); ?>" <?php selected(ap100_get_param('market'), $term->slug); ?>><?php echo esc_html($term->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p class="form-field">
                    <label for="filter-condition">Состояние</label>
                    <select id="filter-condition" name="condition">
                        <option value="">Любое</option>
                        <?php foreach (ap100_get_property_terms('property_condition') as $term) : ?>
                            <option value="<?php echo esc_attr($term->slug); ?>" <?php selected(ap100_get_param('condition'), $term->slug); ?>><?php echo esc_html($term->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p class="form-field">
                    <label for="filter-price-min">Цена от, ₽</label>
                    <input id="filter-price-min" type="number" min="0" step="100000" name="price_min" value="<?php echo esc_attr(ap100_get_param('price_min')); ?>">
                </p>

                <p class="form-field">
                    <label for="filter-price-max">Цена до, ₽</label>
                    <input id="filter-price-max" type="number" min="0" step="100000" name="price_max" value="<?php echo esc_attr(ap100_get_param('price_max')); ?>">
                </p>

                <p class="form-field">
                    <label for="filter-area-min">Площадь от, м²</label>
                    <input id="filter-area-min" type="number" min="0" step="1" name="area_min" value="<?php echo esc_attr(ap100_get_param('area_min')); ?>">
                </p>

                <p class="form-field">
                    <label for="filter-area-max">Площадь до, м²</label>
                    <input id="filter-area-max" type="number" min="0" step="1" name="area_max" value="<?php echo esc_attr(ap100_get_param('area_max')); ?>">
                </p>

                <p class="form-field">
                    <label for="filter-floor">Этаж</label>
                    <input id="filter-floor" type="number" min="0" step="1" name="floor" value="<?php echo esc_attr(ap100_get_param('floor')); ?>">
                </p>

                <p class="form-field">
                    <label for="filter-floors">Этажность</label>
                    <input id="filter-floors" type="number" min="0" step="1" name="floors" value="<?php echo esc_attr(ap100_get_param('floors')); ?>">
                </p>

                <p class="form-field form-field--wide">
                    <label for="filter-feature">Дополнительная характеристика</label>
                    <input id="filter-feature" type="text" name="feature" value="<?php echo esc_attr(ap100_get_param('feature')); ?>" placeholder="Например: парковка, балкон">
                </p>

                <p class="form-field">
                    <label for="filter-sort">Сортировка</label>
                    <select id="filter-sort" name="orderby">
                        <option value="">Сначала новые</option>
                        <option value="price_asc" <?php selected(ap100_get_param('orderby'), 'price_asc'); ?>>Сначала дешевле</option>
                        <option value="price_desc" <?php selected(ap100_get_param('orderby'), 'price_desc'); ?>>Сначала дороже</option>
                    </select>
                </p>
            </div>

            <div class="filters__actions">
                <button class="button button--primary" type="submit">Показать объекты</button>
                <a class="button button--ghost" href="<?php echo esc_url($archive_url); ?>">Сбросить</a>
            </div>
        </form>

        <?php global $wp_query; ?>
        <div class="catalog-toolbar">
            <p>Найдено объектов: <strong><?php echo esc_html($wp_query->found_posts); ?></strong></p>
        </div>

        <?php if ($wp_query->have_posts()) : ?>
            <div class="property-grid">
                <?php while ($wp_query->have_posts()) : $wp_query->the_post(); ?>
                    <?php ap100_property_card(get_the_ID()); ?>
                <?php endwhile; ?>
            </div>
            <?php
            the_posts_pagination([
                'mid_size' => 1,
                'add_args' => ap100_filter_args(),
            ]);
            ?>
        <?php else : ?>
            <?php ap100_empty_state('По выбранным параметрам объектов нет', 'Попробуйте изменить фильтры или сбросить их.', $archive_url, 'Сбросить фильтры'); ?>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>