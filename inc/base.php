<?php

class coffinBase
{
    public function __construct()
    {
        global $coffinSetting;

        add_action('after_setup_theme', [$this, 'setup_theme']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_styles']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('admin_enqueue_scripts', [$this, 'admin_enqueue_scripts']);
        add_action('wp_head', [$this, 'head_output'], 11);
        add_action('edit_category_form_fields', [$this, 'add_category_cover_form_item']);
        add_action('edited_terms', [$this, 'update_my_category_fields']);

        add_filter('excerpt_length', [$this, 'excerpt_length']);
        add_filter('excerpt_more', [$this, 'excerpt_more']);
        add_filter('the_excerpt', [$this, 'custom_excerpt_length'], 999);
        add_filter('pre_option_link_manager_enabled', '__return_true');
        add_filter('document_title_separator', [$this, 'document_title_separator']);

        if ($coffinSetting->get_setting('toc')) {
            add_filter('the_content', [$this, 'coffin_toc']);
        }
        if ($coffinSetting->get_setting('gravatar_proxy')) {
            add_filter('get_avatar_url', [$this, 'gravatar_proxy'], 10, 3);
        }
        if ($coffinSetting->get_setting('exclude_status')) {
            add_action('pre_get_posts', [$this, 'exclude_post_format']);
        }
        if ($coffinSetting->get_setting('rss_tag')) {
            add_action('rss2_head', [$this, 'add_rss_tag']);
        }
    }

    public function setup_theme()
    {
        add_theme_support('html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ]);
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('post-formats', ['status']);
        register_nav_menu('coffin', __('Primary Menu', 'Coffin'));
    }

    public function document_title_separator($sep)
    {
        global $coffinSetting;
        $custom = trim((string) $coffinSetting->get_setting('title_sep'));
        return $custom !== '' ? $custom : '-';
    }

    public function add_rss_tag()
    {
        global $coffinSetting;
        echo $coffinSetting->get_setting('rss_tag');
    }

    public function exclude_post_format($query)
    {
        if ($query->is_home() && $query->is_main_query() && !is_admin()) {
            $tax_query = $query->get('tax_query');
            if (!is_array($tax_query)) {
                $tax_query = [];
            }
            $tax_query[] = [
                'taxonomy' => 'post_format',
                'field'    => 'slug',
                'terms'    => ['post-format-status'],
                'operator' => 'NOT IN',
            ];
            $query->set('tax_query', $tax_query);
        }
    }

    public function update_my_category_fields($term_id)
    {
        if (!current_user_can('manage_categories')) {
            return;
        }
        if (!isset($_POST['taxonomy']) || $_POST['taxonomy'] !== 'category') {
            return;
        }
        if (!isset($_POST['coffin_category_cover_nonce']) || !wp_verify_nonce(wp_unslash($_POST['coffin_category_cover_nonce']), 'coffin_category_cover')) {
            return;
        }
        if (!isset($_POST['_category_cover'])) {
            return;
        }

        $cover = esc_url_raw(trim((string) wp_unslash($_POST['_category_cover'])));
        if ($cover !== '') {
            update_term_meta($term_id, '_thumb', $cover);
        } else {
            delete_term_meta($term_id, '_thumb');
        }
    }

    public function add_category_cover_form_item($category)
    {
        $cover = (string) get_term_meta($category->term_id, '_thumb', true);
        wp_nonce_field('coffin_category_cover', 'coffin_category_cover_nonce');
?>
        <tr class="form-field">
            <th scope="row" valign="top"><label for="_category_cover"><?php esc_html_e('Cover', 'Coffin'); ?></label></th>
            <td>
                <input name="_category_cover" id="_category_cover" type="url" size="40" aria-required="false" value="<?php echo esc_attr($cover); ?>" class="regular-text ltr" />
                <p class="description">
                    <button type="button" id="upload-categoryCover" class="button"><?php esc_html_e('Upload', 'Coffin'); ?></button>
                </p>
                <p class="description"><?php esc_html_e('Category cover url.', 'Coffin'); ?></p>
            </td>
        </tr>
<?php
    }

    public function gravatar_proxy($url, $id_or_email, $args)
    {
        global $coffinSetting;
        $proxy = trim((string) $coffinSetting->get_setting('gravatar_proxy'));
        $proxy = preg_replace('#^https?://#i', '', $proxy);
        $proxy = rtrim($proxy, '/');
        if ($proxy === '') {
            return $url;
        }

        return str_replace(
            ['www.gravatar.com', 'cn.gravatar.com', '0.gravatar.com', '1.gravatar.com', '2.gravatar.com', 'secure.gravatar.com', 'gravatar.com'],
            $proxy,
            $url
        );
    }

    public function coffin_toc($content)
    {
        if (!is_singular() || !in_the_loop() || !is_main_query()) {
            return $content;
        }

        global $coffinSetting;
        $raw_start = (string) $coffinSetting->get_setting('toc_start');
        $digit     = preg_replace('/[^1-6]/', '', $raw_start);
        $toc_start = ($digit !== '') ? (int) $digit[0] : 3;

        $headings = [];
        $count    = 0;
        $pattern  = '/<h([' . $toc_start . '-6])([^>]*)>(.*?)<\/h\1>/is';

        $updated_content = preg_replace_callback($pattern, function ($matches) use (&$headings, &$count) {
            $count++;
            $level = (int) $matches[1];
            $attrs = $matches[2];
            $inner = $matches[3];
            $label = trim(wp_strip_all_tags($inner));

            if ($label === '') {
                return $matches[0];
            }

            if (preg_match('/\bid=[\'"]([^\'"]+)[\'"]/i', $attrs, $id_match)) {
                $id = $id_match[1];
                $new_heading = $matches[0];
            } else {
                $id = 'toc-' . $count;
                $new_heading = sprintf('<h%d id="%s"%s>%s</h%d>', $level, esc_attr($id), $attrs, $inner, $level);
            }

            $headings[] = [
                'level' => $level,
                'id'    => $id,
                'label' => $label,
            ];

            return $new_heading;
        }, $content);

        if (empty($headings)) {
            return $content;
        }

        $toc      = '<ul class="cArticle--tocList">';
        $stack    = [$headings[0]['level']];
        $is_first = true;

        foreach ($headings as $item) {
            $level = $item['level'];
            $top   = end($stack);

            if ($is_first) {
                $is_first = false;
            } elseif ($level > $top) {
                $toc .= '<ul>';
                $stack[] = $level;
            } elseif ($level < $top) {
                $toc .= '</li>';
                while (count($stack) > 1 && end($stack) > $level) {
                    array_pop($stack);
                    $toc .= '</ul></li>';
                }
            } else {
                $toc .= '</li>';
            }

            $toc .= sprintf(
                '<li><a href="#%s">%s</a>',
                esc_attr($item['id']),
                esc_html($item['label'])
            );
        }

        $toc .= '</li>';
        while (count($stack) > 1) {
            array_pop($stack);
            $toc .= '</ul></li>';
        }
        $toc .= '</ul>';

        $toc_html = '<details class="cArticle--toc" open><summary>' . esc_html__('Table of content', 'Coffin') . '</summary>' . $toc . '</details>';

        return $toc_html . $updated_content;
    }

    public function head_output()
    {
        global $wp, $post, $coffinSetting;
        $current_url = home_url(add_query_arg([], $wp->request));
        $description = '';
        $ogmeta      = '<meta property="og:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
        $ogmeta     .= '<meta property="og:url" content="' . esc_url($current_url) . '">' . "\n";

        if (is_singular() && $post instanceof WP_Post) {
            $ID          = $post->ID;
            $author      = $post->post_author;
            $custom_desc = get_post_meta($ID, '_description', true);
            if ($custom_desc === '') {
                $custom_desc = get_post_meta($ID, '_desription', true);
            }

            if ($custom_desc !== '') {
                $description = $custom_desc;
            } else {
                $description = sprintf(
                    '%s — %s: %s, %s %s',
                    get_the_title($ID),
                    __('author', 'Coffin'),
                    get_the_author_meta('nickname', $author),
                    __('published on', 'Coffin'),
                    get_the_date('Y-m-d', $ID)
                );
            }

            $description = mb_substr(trim(wp_strip_all_tags((string) $description)), 0, 220, 'utf-8');
            $image       = coffin_get_background_image($ID);

            echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
            $ogmeta .= '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
            $ogmeta .= '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
            $ogmeta .= '<meta property="og:type" content="article">' . "\n";

            $twitter_meta  = '<meta name="twitter:card" content="summary_large_image">' . "\n";
            $twitter_meta .= '<meta name="twitter:image" content="' . esc_url($image) . '">' . "\n";
            $twitter_site  = trim((string) $coffinSetting->get_setting('twitter_site'));
            if ($twitter_site !== '') {
                if ($twitter_site[0] !== '@') {
                    $twitter_site = '@' . $twitter_site;
                }
                $twitter_meta .= '<meta name="twitter:site" content="' . esc_attr($twitter_site) . '">' . "\n";
            }
            $twitter_meta .= '<meta name="twitter:title" content="' . esc_attr(get_the_title($ID)) . '">' . "\n";
            $twitter_meta .= '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
            echo $twitter_meta;
        } else {
            if (is_home()) {
                $description = (string) $coffinSetting->get_setting('description');
            } elseif (is_category()) {
                $cat_desc    = trim(wp_strip_all_tags((string) category_description()));
                $description = single_cat_title('', false) . ($cat_desc !== '' ? ' - ' . $cat_desc : '');
            } elseif (is_tag()) {
                $description = trim(wp_strip_all_tags((string) tag_description()));
            } else {
                $description = (string) $coffinSetting->get_setting('description');
            }

            $description = mb_substr(trim($description), 0, 220, 'utf-8');
            $og_thumb    = $coffinSetting->get_setting('og_default_thumb');

            if ($og_thumb) {
                $ogmeta .= '<meta property="og:image" content="' . esc_url($og_thumb) . '">' . "\n";
            }
            if ($description !== '') {
                $ogmeta .= '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
                echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
            }
            $ogmeta .= '<meta property="og:type" content="website">' . "\n";
        }

        echo $ogmeta;

        $headcode = $coffinSetting->get_setting('headcode');
        if (!empty($headcode)) {
            echo $headcode . "\n";
        }
    }

    public function custom_excerpt_length($excerpt)
    {
        if (has_excerpt()) {
            $trimmed = wp_trim_words(wp_strip_all_tags($excerpt), apply_filters('excerpt_length', 80));
            return wpautop($trimmed);
        }
        return $excerpt;
    }

    public function excerpt_more($more)
    {
        return '...';
    }

    public function excerpt_length($length)
    {
        return 80;
    }

    public function admin_enqueue_scripts()
    {
        if (isset($_GET['taxonomy']) && $_GET['taxonomy'] === 'category') {
            wp_enqueue_media();
            wp_enqueue_script('coffin-setting', get_template_directory_uri() . '/build/js/setting.min.js', [], COFFIN_VERSION, true);
            wp_localize_script(
                'coffin-setting',
                'obvInit',
                [
                    'nonce'           => wp_create_nonce('coffin_setting_nonce'),
                    'ajaxurl'         => admin_url('admin-ajax.php'),
                    'success_message' => __('Setting saved success!', 'Coffin'),
                    'error_message'   => __('Failed to save settings. Please try again.', 'Coffin'),
                    'upload_title'    => __('Upload Image', 'Coffin'),
                    'upload_button'   => __('Set Category Image', 'Coffin'),
                ]
            );
        }
    }

    public function enqueue_styles()
    {
        global $coffinSetting;

        wp_enqueue_style('coffin-style', get_template_directory_uri() . '/build/css/app.min.css', [], COFFIN_VERSION, 'all');

        if ($coffinSetting->get_setting('css')) {
            wp_add_inline_style('coffin-style', $coffinSetting->get_setting('css'));
        }

        if ($coffinSetting->get_setting('disable_block_css')) {
            wp_dequeue_style('global-styles');
            wp_dequeue_style('wp-block-library');
            wp_dequeue_style('wp-block-library-theme');
            wp_dequeue_style('wc-blocks-style');
        }
    }

    public function enqueue_scripts()
    {
        global $coffinSetting;

        wp_enqueue_script('coffin-script', get_template_directory_uri() . '/build/js/app.min.js', [], COFFIN_VERSION, true);
        wp_localize_script(
            'coffin-script',
            'obvInit',
            [
                'is_single'            => is_singular(),
                'post_id'              => is_singular() ? get_the_ID() : 0,
                'restfulBase'          => esc_url_raw(rest_url()),
                'nonce'                => wp_create_nonce('wp_rest'),
                'darkmode'             => (bool) $coffinSetting->get_setting('darkmode'),
                'version'              => COFFIN_VERSION,
                'is_archive'           => is_category() || is_tag() || is_tax(),
                'archive_id'           => (is_category() || is_tag() || is_tax()) ? get_queried_object_id() : 0,
                'comment_success_text' => __('Comment submitted successfully!', 'Coffin'),
                'now_text'             => __('Just now', 'Coffin'),
                'copy_success_text'    => __('Link copied to clipboard!', 'Coffin'),
                'copy_fail_text'       => __('Failed to copy link.', 'Coffin'),
                'like_success_text'    => __('Thanks for your like!', 'Coffin'),
                'like_already_text'    => __('You have already liked this post.', 'Coffin'),
                'error_text'           => __('Request failed, please try again.', 'Coffin'),
                'theme_dark_label'     => __('Dark theme', 'Coffin'),
                'theme_light_label'    => __('Light theme', 'Coffin'),
                'theme_auto_label'     => __('System theme', 'Coffin'),
            ]
        );

        if ($coffinSetting->get_setting('javascript')) {
            wp_add_inline_script('coffin-script', $coffinSetting->get_setting('javascript'));
        }

        if (is_singular() && comments_open() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }
    }
}

global $coffinBase;
$coffinBase = new coffinBase();
