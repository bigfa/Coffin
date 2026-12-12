<?php
global $coffinSetting;
$post_id    = get_the_ID();
$title_attr = the_title_attribute(['echo' => false]);
$cover_url  = coffin_get_background_image($post_id, 800, 480);
?>
<article class="cCard--item" itemscope="itemscope" itemtype="https://schema.org/Article">
    <div class="cCard--image">
        <a href="<?php echo esc_url(get_permalink()); ?>" title="<?php echo esc_attr($title_attr); ?>" aria-label="<?php echo esc_attr($title_attr); ?>">
            <img src="<?php echo esc_url($cover_url); ?>" alt="<?php echo esc_attr($title_attr); ?>" loading="lazy" decoding="async" />
        </a>
    </div>
    <div class="cCard--content">
        <div class="cCard--meta">
            <h2 class="cCard--title" itemprop="headline">
                <a href="<?php echo esc_url(get_permalink()); ?>" aria-label="<?php echo esc_attr($title_attr); ?>" title="<?php echo esc_attr($title_attr); ?>"><?php the_title(); ?></a>
            </h2>
        </div>
        <div class="cCard--info">
            <time itemprop="datePublished" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                <?php echo esc_html(human_time_diff(get_the_time('U'), current_time('U')) . __(' ago', 'Coffin')); ?>
            </time>
            <?php if ($coffinSetting->get_setting('home_cat')) : ?>
                <span class="middotDivider"></span>
                <span class="cMeta--cats"><?php the_category(', '); ?></span>
            <?php endif; ?>
            <?php if ($coffinSetting->get_setting('home_views')) : ?>
                <span class="middotDivider"></span>
                <span><?php echo esc_html(coffin_get_post_views_text(false, false, false, $post_id)); ?></span>
            <?php endif; ?>
            <?php if ($coffinSetting->get_setting('home_readtime')) : ?>
                <span class="middotDivider"></span>
                <span><?php echo esc_html(coffin_get_post_read_time_text($post_id)); ?></span>
            <?php endif; ?>
        </div>
        <?php do_action('marker_pro_flag', $post_id); ?>
    </div>
</article>
