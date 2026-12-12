<?php
if (post_password_required()) {
    return;
}
global $coffinSetting;
$comment_count = (int) get_comments_number();
?>
<section id="comments" class="cComment--area">
    <div class="cComment--header">
        <h3 class="cComment--heroTitle">
            <span><?php esc_html_e('Comments', 'Coffin'); ?></span>
            <?php if ($comment_count > 0) : ?>
                <span class="cComment--count"><?php echo esc_html(number_format_i18n($comment_count)); ?></span>
            <?php endif; ?>
        </h3>
    </div>
    <ol class="cComment--list">
        <?php
        if (have_comments()) {
            wp_list_comments([
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 76,
                'format'      => 'html5',
                'callback'    => 'coffin_comment',
            ]);
        } else {
        ?>
            <li class="no--comment">
                <?php
                if ($coffinSetting->get_setting('no_reply_text')) {
                    echo esc_html($coffinSetting->get_setting('no_reply_text'));
                } else {
                    esc_html_e('This post has no comment yet', 'Coffin');
                }
                ?>
            </li>
        <?php } ?>
    </ol>
    <?php the_comments_pagination([
        'prev_next' => false,
    ]); ?>
    <?php comment_form(); ?>
</section>
