<?php get_header(); ?>
<main class="layoutSingleColumn min-height-100">
    <article class="cArticle" itemscope="itemscope" itemtype="https://schema.org/Article">
        <?php while (have_posts()) : the_post(); ?>
            <header class="cArticle--header">
                <?php the_title('<h1 class="cArticle--title" itemprop="headline">', '</h1>'); ?>
            </header>
            <div class="cGraph cArticle--content" itemprop="articleBody">
                <?php the_content(); ?>
            </div>
            <?php wp_link_pages([
                'before'    => '<nav class="navigation post-pages-nav" aria-label="' . esc_attr__('Post', 'Coffin') . '"><div class="nav-links nav-links__comment">',
                'after'     => '</div></nav>',
                'pagelink'  => '%',
                'separator' => '<span class="screen-reader-text">, </span>',
            ]); ?>
            <?php
            if (comments_open() || get_comments_number()) {
                comments_template();
            }
            ?>
        <?php endwhile; ?>
    </article>
</main>
<?php get_footer(); ?>
