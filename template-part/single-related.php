<?php

/**
 * The template for displaying posts related to the current post.
 *
 * @package Bigfa
 * @subpackage Coffin
 * @since Coffin 2.0.0
 */

$current_id     = get_the_ID();
$current_format = get_post_format($current_id);

$query_args = [
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'post__not_in'        => [$current_id],
    'posts_per_page'      => 6,
    'category__in'        => wp_get_post_categories($current_id),
    'ignore_sticky_posts' => 1,
    'no_found_rows'       => true,
];

if ($current_format) {
    $query_args['tax_query'] = [
        [
            'taxonomy' => 'post_format',
            'field'    => 'slug',
            'terms'    => ['post-format-' . $current_format],
            'operator' => 'IN',
        ],
    ];
}

$the_query = new WP_Query($query_args);
if (!$the_query->have_posts()) {
    return;
}
?>
<section class="cRelated--area">
    <h3 class="cRelated--heroTitle"><?php esc_html_e('Related Posts', 'Coffin'); ?></h3>
    <div class="cRelated--list">
        <?php while ($the_query->have_posts()) : $the_query->the_post();
            $rel_id    = get_the_ID();
            $rel_title = the_title_attribute(['echo' => false]);
        ?>
            <article class="cRelated--item">
                <a href="<?php echo esc_url(get_permalink()); ?>" class="cRelated--link" aria-label="<?php echo esc_attr($rel_title); ?>">
                    <?php if (coffin_is_has_image($rel_id)) : ?>
                        <div class="cRelated--image">
                            <img src="<?php echo esc_url(coffin_get_background_image($rel_id, 400, 200)); ?>" class="cover" alt="<?php echo esc_attr($rel_title); ?>" loading="lazy" decoding="async" />
                        </div>
                    <?php endif; ?>
                    <h4 class="cRelated--title"><?php the_title(); ?></h4>
                </a>
                <div class="cRelated--meta">
                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                        <?php echo esc_html(human_time_diff(get_the_time('U'), current_time('U')) . __(' ago', 'Coffin')); ?>
                    </time>
                    <span class="middotDivider"></span>
                    <span class="cMeta--cats"><?php the_category(', '); ?></span>
                    <span class="middotDivider"></span>
                    <span><?php echo esc_html(coffin_get_post_read_time_text($rel_id)); ?></span>
                </div>
            </article>
        <?php endwhile;
        wp_reset_postdata(); ?>
    </div>
</section>
