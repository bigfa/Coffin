<?php
get_header();
$author_id = absint(get_query_var('author'));
?>

<main class="layoutSingleColumn--wide min-height-100">
    <header class="author-header u-textAlignCenter">
        <?php echo get_avatar($author_id, 86); ?>
        <h1 class="title"><?php echo esc_html(get_the_author_meta('display_name', $author_id)); ?></h1>
        <?php
        $author_bio = get_the_author_meta('description', $author_id);
        if (!empty($author_bio)) :
        ?>
            <p><?php echo esc_html($author_bio); ?></p>
        <?php endif; ?>
    </header>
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
