<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    ?>
    <div class="page-head">
        <div class="container">
            <?php ap100_breadcrumbs(); ?>
            <h1><?php the_title(); ?></h1>
        </div>
    </div>
    <section class="section">
        <div class="container container--narrow prose">
            <?php the_content(); ?>
        </div>
    </section>
    <?php
endwhile;

get_footer();