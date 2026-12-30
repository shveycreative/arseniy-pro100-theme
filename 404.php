<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="page-head page-head--center">
    <div class="container">
        <p class="eyebrow">Ошибка 404</p>
        <h1>Страница не найдена</h1>
        <p class="page-head__lead">Возможно, объект снят с публикации или ссылка устарела.</p>
        <div class="hero__actions">
            <a class="button button--primary" href="<?php echo esc_url(get_post_type_archive_link('property')); ?>">Смотреть объекты</a>
            <a class="button button--ghost" href="<?php echo esc_url(home_url('/')); ?>">На главную</a>
        </div>
    </div>
</div>
<?php get_footer(); ?>