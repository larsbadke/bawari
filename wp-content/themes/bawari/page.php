<?php

get_header(); ?>

<?php get_template_part('template-parts/content', 'header'); ?>

<section>
    <div class="container">
        <?php the_content(); ?>
        <?php get_template_part('template-parts/content', 'page_layout'); ?>
    </div>
</section>

<?php get_footer(); ?>

