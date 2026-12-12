<?php
/*
Template Name: Map
Template Post Type: page
*/
get_header();
?>
<main class="layoutSingleColumn layoutSingleColumn--wide min-height-100">
    <?php while (have_posts()) : the_post(); ?>
        <article class="cArticle">
            <header class="cArticle--header">
                <h1 class="cArticle--title"><?php the_title(); ?></h1>
            </header>
            <div class="cMap--wrap">
                <?php if (function_exists('marker_pro_init')) {
                    marker_pro_init();
                } else {
                    echo '<div class="cEmptyState"><p>' . esc_html__('Please install Marker Pro plugin.', 'Coffin') . '</p></div>';
                } ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
