<?php
define('COFFIN_VERSION', wp_get_theme()->get('Version'));
define('COFFIN_SETTING_KEY', 'coffin_setting');
define('COFFIN_ARCHIVE_VIEW_KEY', 'coffin_post_view');
define('COFFIN_POST_VIEW_KEY', 'coffin_post_view');
define('COFFIN_POST_LIKE_KEY', 'coffin_post_like');

add_action('after_setup_theme', 'coffin_load_textdomain');
function coffin_load_textdomain()
{
    load_theme_textdomain('Coffin', get_template_directory() . '/languages');
}

require_once get_template_directory() . '/inc/setting.php';
require_once get_template_directory() . '/inc/base.php';
require_once get_template_directory() . '/inc/comment.php';
require_once get_template_directory() . '/inc/update.php';

function coffin_get_background_image($post_id, $width = null, $height = null)
{
    global $coffinSetting;
    $post_id = absint($post_id);
    $output  = '';
    $is_default_fallback = false;

    if (has_post_thumbnail($post_id)) {
        $thumb_src = wp_get_attachment_image_src(get_post_thumbnail_id($post_id), 'full');
        if (is_array($thumb_src) && !empty($thumb_src[0])) {
            $output = $thumb_src[0];
        }
    }

    if (!$output) {
        $banner = get_post_meta($post_id, '_banner', true);
        if (!empty($banner)) {
            $output = $banner;
        }
    }

    if (!$output) {
        $content = (string) get_post_field('post_content', $post_id);
        if (preg_match('/<img[^>]+src=[\'"]([^\'"]+)[\'"]/i', $content, $match)) {
            $output = $match[1];
        } else {
            $custom_default = $coffinSetting->get_setting('default_thumbnail');
            if ($custom_default) {
                $output = $custom_default;
            } else {
                $output = get_template_directory_uri() . '/build/images/default.jpeg';
                $is_default_fallback = true;
            }
        }
    }

    $width  = absint($width);
    $height = absint($height);

    if ($output && !$is_default_fallback && $height && $width) {
        $separator = strpos($output, '?') === false ? '?' : '&';
        if ($coffinSetting->get_setting('upyun')) {
            $output .= "!/both/{$width}x{$height}";
        } elseif ($coffinSetting->get_setting('oss')) {
            $output .= "{$separator}x-oss-process=image/crop,w_{$width},h_{$height}";
        } elseif ($coffinSetting->get_setting('qiniu')) {
            $output .= "{$separator}imageView2/1/w/{$width}/h/{$height}";
        }
    }

    return $output;
}

function coffin_is_has_image($post_id)
{
    static $cache = [];
    $post_id = absint($post_id);

    if (array_key_exists($post_id, $cache)) {
        return $cache[$post_id];
    }

    if (has_post_thumbnail($post_id)) {
        $thumb_src = wp_get_attachment_image_src(get_post_thumbnail_id($post_id), 'full');
        $has_image = is_array($thumb_src) && !empty($thumb_src[0]);
    } elseif (get_post_meta($post_id, '_banner', true)) {
        $has_image = true;
    } else {
        $content   = (string) get_post_field('post_content', $post_id);
        $has_image = (bool) preg_match('/<img[^>]+src=[\'"]([^\'"]+)[\'"]/i', $content);
    }

    $cache[$post_id] = $has_image;
    return $has_image;
}

/**
 * Get link items by category id.
 *
 * @since Coffin 2.1.0
 *
 * @param int|null $id Term id.
 * @return string Link item list HTML.
 */
function coffin_get_the_link_items($id = null)
{
    $args = [
        'orderby' => 'date',
    ];
    if ($id !== null && $id !== '') {
        $args['category'] = absint($id);
    }

    $bookmarks = get_bookmarks($args);
    $output    = '';

    if (!empty($bookmarks)) {
        $output .= '<div class="link-items">';
        foreach ($bookmarks as $bookmark) {
            $name = esc_html($bookmark->link_name);
            $desc = esc_html($bookmark->link_description);
            $url  = esc_url($bookmark->link_url);

            if (!empty($bookmark->link_image)) {
                $image = '<img src="' . esc_url($bookmark->link_image) . '" alt="' . esc_attr($bookmark->link_name) . '" class="avatar" width="40" height="40" loading="lazy" decoding="async">';
            } else {
                $image = get_avatar($bookmark->link_notes, 64, '', $bookmark->link_name, ['class' => 'avatar']);
            }

            $output .= '<a class="link-item" href="' . $url . '" title="' . esc_attr($bookmark->link_description) . '" target="_blank" rel="noopener noreferrer">'
                . $image
                . '<div class="link-item--meta"><strong>' . $name . '</strong>'
                . ($desc !== '' ? '<span class="sitename">' . $desc . '</span>' : '')
                . '</div></a>';
        }
        $output .= '</div>';
    } else {
        $output = '<div class="link-placeholder">' . esc_html__('No links yet', 'Coffin') . '</div>';
    }

    return $output;
}

/**
 * Get all link items grouped by link category.
 *
 * @since Coffin 2.1.0
 *
 * @return string Link items HTML.
 */
function coffin_get_link_items()
{
    $linkcats = get_terms([
        'taxonomy'   => 'link_category',
        'hide_empty' => true,
    ]);
    $result = '';

    if (!is_wp_error($linkcats) && !empty($linkcats)) {
        foreach ($linkcats as $linkcat) {
            $result .= '<section class="link-group">';
            $result .= '<h2 class="link-title">' . esc_html($linkcat->name) . '</h2>';
            if (!empty($linkcat->description)) {
                $result .= '<div class="link-description">' . esc_html($linkcat->description) . '</div>';
            }
            $result .= coffin_get_the_link_items($linkcat->term_id);
            $result .= '</section>';
        }
    } else {
        $result = coffin_get_the_link_items();
    }

    return $result;
}

if (!function_exists('get_the_link_items')) {
    function get_the_link_items($id = null)
    {
        return coffin_get_the_link_items($id);
    }
}

if (!function_exists('get_link_items')) {
    function get_link_items()
    {
        return coffin_get_link_items();
    }
}

function coffin_get_post_views($post_id = 0)
{
    $post_id = $post_id ? absint($post_id) : get_the_ID();
    $views_number = (int) get_post_meta($post_id, COFFIN_POST_VIEW_KEY, true);

    /**
     * Filters the returned views for a post.
     *
     * @since Coffin 2.1.0
     */
    return apply_filters('coffin_get_post_views', $views_number, $post_id);
}

/**
 * Get post views text.
 *
 * @since Coffin 2.1.0
 *
 * @param string|false $zero Text for zero views.
 * @param string|false $one  Text for one view.
 * @param string|false $more Text for multiple views.
 * @param int          $post Post ID.
 * @return string
 */
function coffin_get_post_views_text($zero = false, $one = false, $more = false, $post = 0)
{
    $views = coffin_get_post_views($post);
    if ($views === 0) {
        return $zero ? $zero : __('No views yet', 'Coffin');
    } elseif ($views === 1) {
        return $one ? $one : __('1 view', 'Coffin');
    } else {
        return $more ? str_replace('%d', (string) $views, $more) : sprintf(__('%d views', 'Coffin'), $views);
    }
}

function coffin_get_post_image_count($post_id)
{
    static $cache = [];
    $post_id = absint($post_id);

    if (array_key_exists($post_id, $cache)) {
        return $cache[$post_id];
    }

    $content = (string) get_post_field('post_content', $post_id);
    $count   = preg_match_all('/<img[^>]+src=[\'"]([^\'"]+)[\'"]/i', $content);

    $cache[$post_id] = $count ? (int) $count : 0;
    return $cache[$post_id];
}

function coffin_get_post_read_time($post_id)
{
    static $cache = [];
    $post_id = absint($post_id);

    if (array_key_exists($post_id, $cache)) {
        return $cache[$post_id];
    }

    $content = (string) get_post_field('post_content', $post_id);
    $plain   = wp_strip_all_tags(strip_shortcodes($content));

    // Count CJK characters (Chinese, Japanese Hiragana/Katakana, Korean Hangul) at ~300 chars/min
    $cjk_count = preg_match_all('/[\x{4e00}-\x{9fff}\x{3400}-\x{4dbf}\x{3040}-\x{30ff}\x{ac00}-\x{d7af}]/u', $plain);
    $cjk_count = $cjk_count ? (int) $cjk_count : 0;

    // Count Latin/alphanumeric words at ~200 words/min (avoiding str_word_count UTF-8 punctuation miscounts)
    $non_cjk     = (string) preg_replace('/[\x{4e00}-\x{9fff}\x{3400}-\x{4dbf}\x{3040}-\x{30ff}\x{ac00}-\x{d7af}]/u', ' ', $plain);
    $latin_words = preg_match_all('/[A-Za-z0-9]+(?:[\'-][A-Za-z0-9]+)*/', $non_cjk);
    $latin_words = $latin_words ? (int) $latin_words : 0;

    $minutes = ($cjk_count / 300) + ($latin_words / 200);

    $image_count = coffin_get_post_image_count($post_id);
    if ($image_count > 0) {
        $minutes += $image_count / 10;
    }

    $reading_time = max(1, (int) ceil($minutes));
    $cache[$post_id] = $reading_time;

    return $reading_time;
}

function coffin_get_post_read_time_text($post_id)
{
    $reading_time = coffin_get_post_read_time($post_id);
    if ($reading_time <= 1) {
        return __('1 min read', 'Coffin');
    } else {
        return sprintf(__('%d min read', 'Coffin'), $reading_time);
    }
}
