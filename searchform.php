<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="site-search">Поиск по сайту</label>
    <input id="site-search" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Поиск по сайту">
    <button class="button button--primary" type="submit">Найти</button>
</form>