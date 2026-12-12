<?php get_header(); ?>

<main class="layoutSingleColumn--wide min-height-100">
    <header class="cTerm--header">
        <?php
        $cover = get_term_meta(get_queried_object_id(), '_thumb', true);
        if (!empty($cover)) :
        ?>
            <img src="<?php echo esc_url($cover); ?>" alt="<?php echo esc_attr(single_term_title('', false)); ?>" class="cTerm--image" width="78" height="78">
        <?php endif; ?>
        <div class="cTerm--content">
            <h1 class="cTerm--name"><?php single_term_title('', true); ?></h1>
            <?php the_archive_description('<div class="cTerm--description">', '</div>'); ?>
        </div>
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
