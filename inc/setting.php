<?php

class coffinSetting
{
    private $config = null;

    public function __construct()
    {
        add_action('admin_menu', [$this, 'setting_menu']);
        add_action('admin_enqueue_scripts', [$this, 'setting_scripts']);
        add_action('wp_ajax_coffin_setting', [$this, 'setting_callback']);
    }

    /**
     * Lazily build settings schema after init to comply with WP 6.7+ i18n loading rules.
     */
    public function get_config()
    {
        if ($this->config !== null) {
            return $this->config;
        }

        $this->config = [
            'header' => [
                [
                    'id'    => 'basic',
                    'title' => __('Basic Setting', 'Coffin'),
                    'icon'  => 'basic',
                ],
                [
                    'id'    => 'feature',
                    'title' => __('Feature Setting', 'Coffin'),
                    'icon'  => 'slider',
                ],
                [
                    'id'    => 'singular',
                    'title' => __('Singular Setting', 'Coffin'),
                    'icon'  => 'feature',
                ],
                [
                    'id'    => 'meta',
                    'title' => __('SNS Setting', 'Coffin'),
                    'icon'  => 'social-contact',
                ],
                [
                    'id'    => 'custom',
                    'title' => __('Custom Setting', 'Coffin'),
                    'icon'  => 'interface',
                ],
            ],
            'body' => [
                [
                    'id'      => 'basic',
                    'content' => [
                        [
                            'type'        => 'textarea',
                            'name'        => 'description',
                            'label'       => __('Description', 'Coffin'),
                            'description' => __('Site description', 'Coffin'),
                            'sanitize'    => 'textarea',
                        ],
                        [
                            'type'        => 'textarea',
                            'name'        => 'headcode',
                            'label'       => __('Headcode', 'Coffin'),
                            'description' => __('You can add content to the head tag, such as site verification tags, and so on.', 'Coffin'),
                            'sanitize'    => 'raw_html',
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'logo',
                            'label'       => __('Logo', 'Coffin'),
                            'description' => __('Logo address.', 'Coffin'),
                            'sanitize'    => 'url',
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'og_default_thumb',
                            'label'       => __('Og default thumb', 'Coffin'),
                            'description' => __('Og meta default thumb address.', 'Coffin'),
                            'sanitize'    => 'url',
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'favicon',
                            'label'       => __('Favicon', 'Coffin'),
                            'description' => __('Favicon address', 'Coffin'),
                            'sanitize'    => 'url',
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'title_sep',
                            'label'       => __('Title sep', 'Coffin'),
                            'description' => __('Default is', 'Coffin') . ' <code>-</code>',
                            'sanitize'    => 'text',
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'disable_block_css',
                            'label'       => __('Disable block css', 'Coffin'),
                            'description' => __('Do not load block-style files.', 'Coffin'),
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'gravatar_proxy',
                            'label'       => __('Gravatar proxy', 'Coffin'),
                            'description' => __('Gravatar proxy domain, like <code>cravatar.cn</code>', 'Coffin'),
                            'sanitize'    => 'text',
                        ],
                        [
                            'type'        => 'textarea',
                            'name'        => 'rss_tag',
                            'label'       => __('RSS Tag', 'Coffin'),
                            'description' => __('You can add tag in rss to verify follow.', 'Coffin'),
                            'sanitize'    => 'raw_html',
                        ],
                    ],
                ],
                [
                    'id'      => 'feature',
                    'docs'    => 'https://docs.wpista.com/config/feature.html',
                    'content' => [
                        [
                            'type'        => 'switch',
                            'name'        => 'auto_update',
                            'label'       => __('Update notice', 'Coffin'),
                            'description' => __('Get theme update notice.', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'upyun',
                            'label'       => __('Upyun CDN', 'Coffin'),
                            'description' => __('Make sure all images are uploaded to Upyun, otherwise thumbnails may not display properly.', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'oss',
                            'label'       => __('Aliyun OSS CDN', 'Coffin'),
                            'description' => __('Make sure all images are uploaded to Aliyun OSS, otherwise thumbnails may not display properly.', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'qiniu',
                            'label'       => __('Qiniu OSS CDN', 'Coffin'),
                            'description' => __('Make sure all images are uploaded to Qiniu OSS, otherwise thumbnails may not display properly.', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'darkmode',
                            'label'       => __('Dark Mode', 'Coffin'),
                            'description' => __('Enable dark mode', 'Coffin'),
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'default_thumbnail',
                            'label'       => __('Default thumbnail', 'Coffin'),
                            'description' => __('Default thumbnail address', 'Coffin'),
                            'sanitize'    => 'url',
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'back2top',
                            'label'       => __('Back to top', 'Coffin'),
                            'description' => __('Enable back to top', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'home_cat',
                            'label'       => __('Category info', 'Coffin'),
                            'description' => __('Enable category info in homepage', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'home_views',
                            'label'       => __('Views info', 'Coffin'),
                            'description' => __('Enable views info in homepage', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'home_readtime',
                            'label'       => __('Reading time', 'Coffin'),
                            'description' => __('Show reading time of the post', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'exclude_status',
                            'label'       => __('Exclude status posts', 'Coffin'),
                            'description' => __('Exclude status post format from homepage.', 'Coffin'),
                        ],
                    ],
                ],
                [
                    'id'      => 'singular',
                    'content' => [
                        [
                            'type'        => 'switch',
                            'name'        => 'related',
                            'label'       => __('Related posts', 'Coffin'),
                            'description' => __('Enable related posts', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'postlike',
                            'label'       => __('Post like', 'Coffin'),
                            'description' => __('Enable post like', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'post_navigation',
                            'label'       => __('Post navigation', 'Coffin'),
                            'description' => __('Enable post navigation', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'show_copylink',
                            'label'       => __('Copy link', 'Coffin'),
                            'description' => __('Enable copy link', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'show_parent',
                            'label'       => __('Show parent comment', 'Coffin'),
                            'description' => __('Enable show parent comment', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'show_author',
                            'label'       => __('Comment author badge', 'Coffin'),
                            'description' => __('Show author badge on post author comments.', 'Coffin'),
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'toc',
                            'label'       => __('Table of content', 'Coffin'),
                            'description' => __('Enable table of content', 'Coffin'),
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'toc_start',
                            'label'       => __('Start heading', 'Coffin'),
                            'description' => __('Start heading level (1-6), default is 3 (h3).', 'Coffin'),
                            'sanitize'    => 'heading_level',
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'disable_comment_link',
                            'label'       => __('Disable comment link', 'Coffin'),
                            'description' => __('Disable comment author url', 'Coffin'),
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'no_reply_text',
                            'label'       => __('No reply text', 'Coffin'),
                            'description' => __('Text display when no comment in current post.', 'Coffin'),
                            'sanitize'    => 'text',
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'friend_icon',
                            'label'       => __('Friend icon', 'Coffin'),
                            'description' => __('Show icon when comment author url is in blogroll.', 'Coffin'),
                        ],
                    ],
                ],
                [
                    'id'      => 'meta',
                    'docs'    => 'https://docs.wpista.com/config/sns.html',
                    'content' => [
                        [
                            'type'        => 'switch',
                            'name'        => 'footer_sns',
                            'label'       => __('SNS Icons', 'Coffin'),
                            'description' => __('Show SNS icons in the post author card.', 'Coffin'),
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'telegram',
                            'label'       => __('Telegram', 'Coffin'),
                            'description' => __('Telegram link', 'Coffin'),
                            'sanitize'    => 'url',
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'email',
                            'label'       => __('Email', 'Coffin'),
                            'description' => __('Your email address', 'Coffin'),
                            'sanitize'    => 'email',
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'instagram',
                            'label'       => __('Instagram', 'Coffin'),
                            'description' => __('Instagram link', 'Coffin'),
                            'sanitize'    => 'url',
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'twitter',
                            'label'       => __('Twitter', 'Coffin'),
                            'description' => __('Twitter link', 'Coffin'),
                            'sanitize'    => 'url',
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'twitter_site',
                            'label'       => __('Twitter Username', 'Coffin'),
                            'description' => __('Twitter handle for cards, like <code>@username</code>.', 'Coffin'),
                            'sanitize'    => 'text',
                        ],
                        [
                            'type'        => 'switch',
                            'name'        => 'rss',
                            'label'       => __('RSS', 'Coffin'),
                            'description' => __('RSS link', 'Coffin'),
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'github',
                            'label'       => __('Github', 'Coffin'),
                            'description' => __('Github link', 'Coffin'),
                            'sanitize'    => 'url',
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'discord',
                            'label'       => __('Discord', 'Coffin'),
                            'description' => __('Discord link', 'Coffin'),
                            'sanitize'    => 'url',
                        ],
                        [
                            'type'        => 'input',
                            'name'        => 'mastodon',
                            'label'       => __('Mastodon', 'Coffin'),
                            'description' => __('Mastodon link', 'Coffin'),
                            'sanitize'    => 'url',
                        ],
                        [
                            'type'        => 'textarea',
                            'name'        => 'custom_sns',
                            'label'       => __('Custom', 'Coffin'),
                            'description' => __('Custom sns link, use html.', 'Coffin'),
                            'sanitize'    => 'raw_html',
                        ],
                    ],
                ],
                [
                    'id'      => 'custom',
                    'content' => [
                        [
                            'type'        => 'textarea',
                            'name'        => 'css',
                            'label'       => __('CSS', 'Coffin'),
                            'description' => __('Custom CSS', 'Coffin'),
                            'sanitize'    => 'raw_code',
                        ],
                        [
                            'type'        => 'textarea',
                            'name'        => 'javascript',
                            'label'       => __('Javascript', 'Coffin'),
                            'description' => __('Custom Javascript', 'Coffin'),
                            'sanitize'    => 'raw_code',
                        ],
                        [
                            'type'        => 'textarea',
                            'name'        => 'copyright',
                            'label'       => __('Copyright', 'Coffin'),
                            'description' => __('Custom footer content', 'Coffin'),
                            'sanitize'    => 'raw_html',
                        ],
                    ],
                ],
            ],
        ];

        return $this->config;
    }

    private function sanitize_settings($raw)
    {
        $config    = $this->get_config();
        $sanitized = [];

        foreach ($config['body'] as $tab) {
            foreach ($tab['content'] as $field) {
                $name = $field['name'];
                $val  = isset($raw[$name]) ? wp_unslash($raw[$name]) : '';

                if (is_array($val)) {
                    $val = '';
                }
                $val = (string) $val;

                if ($field['type'] === 'switch') {
                    $sanitized[$name] = !empty($val) && $val !== '0' ? 1 : 0;
                    continue;
                }

                $mode = isset($field['sanitize']) ? $field['sanitize'] : 'text';
                switch ($mode) {
                    case 'url':
                        $sanitized[$name] = $val !== '' ? esc_url_raw(trim($val)) : '';
                        break;
                    case 'email':
                        $sanitized[$name] = $val !== '' ? sanitize_email(trim($val)) : '';
                        break;
                    case 'heading_level':
                        $digit = preg_replace('/[^1-6]/', '', $val);
                        $sanitized[$name] = $digit !== '' ? (string) max(1, min(6, (int) $digit[0])) : '';
                        break;
                    case 'textarea':
                        $sanitized[$name] = sanitize_textarea_field($val);
                        break;
                    case 'raw_html':
                        $sanitized[$name] = current_user_can('unfiltered_html') ? $val : wp_kses_post($val);
                        break;
                    case 'raw_code':
                        $sanitized[$name] = current_user_can('unfiltered_html') ? $val : wp_strip_all_tags($val);
                        break;
                    default:
                        $sanitized[$name] = sanitize_text_field($val);
                        break;
                }
            }
        }

        return $sanitized;
    }

    public function setting_callback()
    {
        if (!current_user_can('manage_options')) {
            wp_send_json([
                'code'    => 403,
                'message' => __('Permission denied.', 'Coffin'),
            ], 403);
        }

        if (!check_ajax_referer('coffin_setting_nonce', '_wpnonce', false)) {
            wp_send_json([
                'code'    => 403,
                'message' => __('Security check failed. Please refresh and try again.', 'Coffin'),
            ], 403);
        }

        if (!isset($_POST[COFFIN_SETTING_KEY]) || !is_array($_POST[COFFIN_SETTING_KEY])) {
            wp_send_json([
                'code'    => 400,
                'message' => __('Invalid settings payload.', 'Coffin'),
            ], 400);
        }

        $clean = $this->sanitize_settings($_POST[COFFIN_SETTING_KEY]);
        $this->update_setting($clean);

        wp_send_json([
            'code'    => 200,
            'message' => __('Setting saved success!', 'Coffin'),
            'data'    => $this->get_setting(),
        ]);
    }

    public function setting_scripts($hook = '')
    {
        if (isset($_GET['page']) && $_GET['page'] === 'coffin') {
            wp_enqueue_style('coffin-setting', get_template_directory_uri() . '/build/css/setting.min.css', [], COFFIN_VERSION, 'all');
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
                    'upload_button'   => __('Set Image', 'Coffin'),
                ]
            );
        }
    }

    public function setting_menu()
    {
        add_menu_page(
            __('Theme Setting', 'Coffin'),
            __('Theme Setting', 'Coffin'),
            'manage_options',
            'coffin',
            [$this, 'setting_page'],
            'dashicons-admin-appearance',
            59
        );
    }

    public function setting_page()
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        $config = $this->get_config();
?>
        <div class="wrap">
            <h2><?php esc_html_e('Theme Setting', 'Coffin'); ?>
                <a href="https://docs.wpista.com/" target="_blank" rel="noopener noreferrer" class="page-title-action"><?php esc_html_e('Documentation', 'Coffin'); ?></a>
            </h2>
            <div class="pure-wrap">
                <div class="leftpanel">
                    <ul class="nav" role="tablist">
                        <?php foreach ($config['header'] as $val) :
                            $id    = esc_attr($val['id']);
                            $title = esc_html($val['title']);
                            $icon  = esc_attr($val['icon']);
                            $class = ($val['id'] === 'basic') ? 'active' : '';
                        ?>
                            <li class="<?php echo $class; ?>">
                                <button type="button" id="tab-title-<?php echo $id; ?>" class="tab-trigger" role="tab" aria-selected="<?php echo $val['id'] === 'basic' ? 'true' : 'false'; ?>">
                                    <i class="dashicons-before dashicons-<?php echo $icon; ?>" aria-hidden="true"></i><?php echo $title; ?>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <form id="pure-form" method="post" action="">
                    <?php wp_nonce_field('coffin_setting_nonce', '_wpnonce'); ?>
                    <?php
                    foreach ($config['body'] as $val) :
                        $id    = esc_attr($val['id']);
                        $class = ($val['id'] === 'basic') ? 'div-tab' : 'div-tab hidden';
                    ?>
                        <div id="tab-<?php echo $id; ?>" class="<?php echo $class; ?>" role="tabpanel">
                            <?php if (!empty($val['docs'])) : ?>
                                <div class="pure-docs">
                                    <a href="<?php echo esc_url($val['docs']); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Documentation', 'Coffin'); ?></a>
                                </div>
                            <?php endif; ?>
                            <table class="form-table">
                                <tbody>
                                    <?php
                                    foreach ($val['content'] as $row) {
                                        switch ($row['type']) {
                                            case 'textarea':
                                                $this->setting_textarea($row);
                                                break;
                                            case 'switch':
                                                $this->setting_switch($row);
                                                break;
                                            case 'input':
                                                $this->setting_input($row);
                                                break;
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endforeach; ?>
                    <div class="pure-save">
                        <button type="submit" id="pure-save" class="button--save"><?php esc_html_e('Save', 'Coffin'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    <?php
    }

    public function get_setting($key = null)
    {
        $setting = get_option(COFFIN_SETTING_KEY);

        if (!$setting || !is_array($setting)) {
            return false;
        }

        if ($key) {
            if (array_key_exists($key, $setting)) {
                return $setting[$key];
            } else {
                return false;
            }
        } else {
            return $setting;
        }
    }

    public function update_setting($setting)
    {
        update_option(COFFIN_SETTING_KEY, $setting);
    }

    public function empty_setting()
    {
        delete_option(COFFIN_SETTING_KEY);
    }

    public function setting_input($params)
    {
        $name    = esc_attr($params['name']);
        $default = (string) $this->get_setting($params['name']);
    ?>
        <tr>
            <th scope="row">
                <label for="pure-setting-<?php echo $name; ?>"><?php echo esc_html($params['label']); ?></label>
            </th>
            <td>
                <input type="text" id="pure-setting-<?php echo $name; ?>" name="<?php echo esc_attr(sprintf('%s[%s]', COFFIN_SETTING_KEY, $params['name'])); ?>" value="<?php echo esc_attr($default); ?>" class="regular-text">
                <p class="description"><?php echo wp_kses($params['description'], ['code' => []]); ?></p>
            </td>
        </tr>
    <?php
    }

    public function setting_textarea($params)
    {
        $name = esc_attr($params['name']);
        $val  = (string) $this->get_setting($params['name']);
    ?>
        <tr>
            <th scope="row">
                <label for="pure-setting-<?php echo $name; ?>"><?php echo esc_html($params['label']); ?></label>
            </th>
            <td>
                <textarea name="<?php echo esc_attr(sprintf('%s[%s]', COFFIN_SETTING_KEY, $params['name'])); ?>" id="pure-setting-<?php echo $name; ?>" class="large-text code" rows="5" cols="50"><?php echo esc_textarea($val); ?></textarea>
                <p class="description"><?php echo wp_kses($params['description'], ['code' => []]); ?></p>
            </td>
        </tr>
    <?php
    }

    public function setting_switch($params)
    {
        $name = esc_attr($params['name']);
        $val  = $this->get_setting($params['name']) ? 1 : 0;
    ?>
        <tr>
            <th scope="row">
                <label for="pure-setting-<?php echo $name; ?>"><?php echo esc_html($params['label']); ?></label>
            </th>
            <td>
                <button type="button" role="switch" aria-checked="<?php echo $val ? 'true' : 'false'; ?>" class="pure-setting-switch<?php if ($val) echo ' active'; ?>" data-id="pure-setting-<?php echo $name; ?>">
                    <i></i>
                </button>
                <input type="hidden" id="pure-setting-<?php echo $name; ?>" name="<?php echo esc_attr(sprintf('%s[%s]', COFFIN_SETTING_KEY, $params['name'])); ?>" value="<?php echo $val; ?>">
                <p class="description"><?php echo wp_kses($params['description'], ['code' => []]); ?></p>
            </td>
        </tr>
<?php
    }
}

global $coffinSetting;
$coffinSetting = new coffinSetting();
