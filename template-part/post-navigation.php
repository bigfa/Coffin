<?php

/**
 * The template for displaying previous and next post navigation.
 *
 * @package Bigfa
 * @subpackage Coffin
 * @since Coffin 2.0.0
 */

$previous_post = get_previous_post();
$next_post     = get_next_post();

if (!$previous_post && !$next_post) {
    return;
}
?>
<nav class="navigation post-navigation" aria-label="<?php esc_attr_e('Post', 'Coffin'); ?>">
    <?php if ($previous_post) :
        $prev_title = get_the_title($previous_post->ID);
        $prev_url   = get_permalink($previous_post->ID);
    ?>
        <div class="nav-previous">
            <a href="<?php echo esc_url($prev_url); ?>" rel="prev" class="nav-card">
                <span class="meta-nav"><?php esc_html_e('Previous', 'Coffin'); ?></span>
                <span class="post-title"><?php echo esc_html($prev_title); ?></span>
                <?php if (coffin_is_has_image($previous_post->ID)) : ?>
                    <span class="cover--link">
                        <img alt="<?php echo esc_attr($prev_title); ?>" src="<?php echo esc_url(coffin_get_background_image($previous_post->ID, 400, 120)); ?>" class="cover" loading="lazy" decoding="async" />
                    </span>
                <?php endif; ?>
            </a>
        </div>
    <?php endif; ?>
    <?php if ($next_post) :
        $next_title = get_the_title($next_post->ID);
        $next_url   = get_permalink($next_post->ID);
    ?>
        <div class="nav-next">
            <a href="<?php echo esc_url($next_url); ?>" rel="next" class="nav-card">
                <span class="meta-nav"><?php esc_html_e('Next', 'Coffin'); ?></span>
                <span class="post-title"><?php echo esc_html($next_title); ?></span>
                <?php if (coffin_is_has_image($next_post->ID)) : ?>
                    <span class="cover--link">
                        <img src="<?php echo esc_url(coffin_get_background_image($next_post->ID, 400, 120)); ?>" class="cover" alt="<?php echo esc_attr($next_title); ?>" loading="lazy" decoding="async" />
                    </span>
                <?php endif; ?>
            </a>
        </div>
    <?php endif; ?>
</nav>
