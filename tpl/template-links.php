<?php
/*
Template Name: Links
Template Post Type: page
*/
get_header();
?>
<main class="layoutSingleColumn layoutSingleColumn--wide min-height-100">
    <article class="cArticle" itemscope="itemscope" itemtype="https://schema.org/Article">
        <?php while (have_posts()) : the_post(); ?>
            <header class="cArticle--header">
                <h1 class="cArticle--title" itemprop="headline"><?php the_title(); ?></h1>
            </header>
            <div class="cLinks--wrap">
                <?php echo coffin_get_link_items(); ?>
            </div>
        <?php endwhile; ?>
    </article>
</main>
<?php get_footer(); ?>
