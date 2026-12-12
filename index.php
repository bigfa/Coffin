<?php get_header(); ?>
<main class="layoutSingleColumn--wide min-height-100">
    <?php if (have_posts()) : ?>
        <div class="cCard--list">
            <?php while (have_posts()) : the_post(); ?>
                <?php get_template_part('template-part/post/content'); ?>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination([
            'prev_next'          => false,
            'before_page_number' => '',
        ]); ?>
    <?php else : ?>
        <div class="cEmptyState">
            <p><?php esc_html_e('No posts found.', 'Coffin'); ?></p>
        </div>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
