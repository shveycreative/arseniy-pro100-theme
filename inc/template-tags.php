<?php
if (!defined('ABSPATH')) {
    exit;
}

function ap100_property_card($post_id)
{
    $post = get_post($post_id);
    if (!$post) {
        return;
    }

    $price = ap100_money(ap100_meta($post_id, '_ap_price'));
    $rooms = ap100_meta($post_id, '_ap_rooms');
    $area = ap100_meta($post_id, '_ap_area');
    $floor = ap100_meta($post_id, '_ap_floor');
    $floors = ap100_meta($post_id, '_ap_floors');

    $cities = get_the_terms($post_id, 'city');
    $regions = get_the_terms($post_id, 'region');
    $types = get_the_terms($post_id, 'property_type');

    $city = $cities && !is_wp_error($cities) ? $cities[0]->name : '';
    $region = $regions && !is_wp_error($regions) ? $regions[0]->name : '';
    $type = $types && !is_wp_error($types) ? $types[0]->name : '';
    ?>
    <article class="property-card">
        <a class="property-card__media" href="<?php echo esc_url(get_permalink($post_id)); ?>" aria-label="<?php echo esc_attr(get_the_title($post_id)); ?>">
            <?php if (has_post_thumbnail($post_id)) : ?>
                <?php echo get_the_post_thumbnail($post_id, 'ap100-card', ['loading' => 'lazy', 'decoding' => 'async']); ?>
            <?php else : ?>
                <?php $vk = ap100_vk_album($post_id); ?>
                <?php if (!empty($vk['photos'])) : ?>
                    <img src="<?php echo esc_url($vk['photos'][0]['thumb']); ?>" alt="" loading="lazy">
                <?php else : ?>
                    <?php echo ap100_placeholder(); ?>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($type) : ?>
                <span class="property-card__badge"><?php echo esc_html($type); ?></span>
            <?php endif; ?>
        </a>

        <div class="property-card__body">
            <p class="property-card__location"><?php echo esc_html(trim($city . ($city && $region ? ', ' : '') . $region)); ?></p>

            <h3 class="property-card__title">
                <a href="<?php echo esc_url(get_permalink($post_id)); ?>"><?php echo esc_html(get_the_title($post_id)); ?></a>
            </h3>

            <?php if ($price) : ?>
                <p class="property-card__price"><?php echo esc_html($price); ?></p>
            <?php endif; ?>

            <ul class="property-card__specs">
                <?php if ($rooms !== '') : ?>
                    <li><?php echo esc_html($rooms); ?> комн.</li>
                <?php endif; ?>
                <?php if ($area !== '') : ?>
                    <li><?php echo esc_html($area); ?> м²</li>
                <?php endif; ?>
                <?php if ($floor !== '' && $floors !== '') : ?>
                    <li><?php echo esc_html($floor); ?>/<?php echo esc_html($floors); ?> эт.</li>
                <?php endif; ?>
            </ul>

            <a class="text-link" href="<?php echo esc_url(get_permalink($post_id)); ?>">Подробнее <span aria-hidden="true">→</span></a>
        </div>
    </article>
    <?php
}

function ap100_service_card($post_id)
{
    $post = get_post($post_id);
    if (!$post) {
        return;
    }
    ?>
    <article class="service-card">
        <span class="service-card__index"><?php echo esc_html(str_pad((string) $post->menu_order, 2, '0', STR_PAD_LEFT)); ?></span>

        <h3 class="service-card__title">
            <a href="<?php echo esc_url(get_permalink($post_id)); ?>"><?php echo esc_html(get_the_title($post_id)); ?></a>
        </h3>

        <p class="service-card__text"><?php echo esc_html(wp_trim_words(get_the_excerpt($post), 18)); ?></p>

        <a class="text-link" href="<?php echo esc_url(get_permalink($post_id)); ?>">Подробнее <span aria-hidden="true">→</span></a>
    </article>
    <?php
}

function ap100_review_card($post_id)
{
    $post = get_post($post_id);
    if (!$post) {
        return;
    }
    ?>
    <figure class="review-card">
        <blockquote><?php echo esc_html(wp_trim_words(get_the_excerpt($post), 32)); ?></blockquote>
        <figcaption><?php echo esc_html(get_the_title($post_id)); ?></figcaption>
    </figure>
    <?php
}

function ap100_breadcrumbs()
{
    if (is_front_page()) {
        return;
    }
    ?>
    <nav class="breadcrumbs" aria-label="Хлебные крошки">
        <ol>
            <li><a href="<?php echo esc_url(home_url('/')); ?>">Главная</a></li>

            <?php if (is_singular('property')) : ?>
                <li><a href="<?php echo esc_url(get_post_type_archive_link('property')); ?>">Объекты</a></li>
                <li aria-current="page"><?php echo esc_html(get_the_title()); ?></li>

            <?php elseif (is_singular('service')) : ?>
                <li><a href="<?php echo esc_url(get_post_type_archive_link('service')); ?>">Услуги</a></li>
                <li aria-current="page"><?php echo esc_html(get_the_title()); ?></li>

            <?php elseif (is_tax(['region', 'city', 'property_type', 'property_market', 'property_condition'])) : ?>
                <li><a href="<?php echo esc_url(get_post_type_archive_link('property')); ?>">Объекты</a></li>
                <li aria-current="page"><?php echo esc_html(single_term_title('', false)); ?></li>

            <?php elseif (is_post_type_archive()) : ?>
                <li aria-current="page"><?php echo esc_html(post_type_archive_title('', false)); ?></li>

            <?php elseif (is_page()) : ?>
                <li aria-current="page"><?php echo esc_html(get_the_title()); ?></li>

            <?php elseif (is_search()) : ?>
                <li aria-current="page">Поиск</li>

            <?php elseif (is_404()) : ?>
                <li aria-current="page">Страница не найдена</li>

            <?php else : ?>
                <li aria-current="page"><?php echo esc_html(get_the_archive_title()); ?></li>
            <?php endif; ?>
        </ol>
    </nav>
    <?php
}

function ap100_section_header($eyebrow, $title, $text = '')
{
    ?>
    <header class="section-header">
        <?php if ($eyebrow) : ?>
            <p class="eyebrow"><?php echo esc_html($eyebrow); ?></p>
        <?php endif; ?>
        <h2><?php echo esc_html($title); ?></h2>
        <?php if ($text) : ?>
            <p class="section-header__text"><?php echo esc_html($text); ?></p>
        <?php endif; ?>
    </header>
    <?php
}

function ap100_empty_state($title, $text = '', $url = '', $link_text = '')
{
    ?>
    <div class="empty-state">
        <h3><?php echo esc_html($title); ?></h3>
        <?php if ($text) : ?>
            <p><?php echo esc_html($text); ?></p>
        <?php endif; ?>
        <?php if ($url && $link_text) : ?>
            <a class="button button--ghost" href="<?php echo esc_url($url); ?>"><?php echo esc_html($link_text); ?></a>
        <?php endif; ?>
    </div>
    <?php
}