<?php

class coffinComment
{
    private $friend_hosts = null;

    public function __construct()
    {
        global $coffinSetting;
        add_action('rest_api_init', [$this, 'register_routes']);

        if ($coffinSetting->get_setting('show_parent')) {
            add_filter('get_comment_text', [$this, 'hack_get_comment_text'], 10, 2);
        }
        if ($coffinSetting->get_setting('disable_comment_link')) {
            add_filter('get_comment_author_link', [$this, 'get_comment_author_link_hack'], 10, 3);
        }
    }

    private function normalize_host($url)
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }
        $host = parse_url($url, PHP_URL_HOST);
        if (!is_string($host) || $host === '') {
            return '';
        }
        return strtolower(preg_replace('/^www\./i', '', $host));
    }

    public function is_friend($url = '')
    {
        $host = $this->normalize_host($url);
        if ($host === '') {
            return false;
        }

        if ($this->friend_hosts === null) {
            $this->friend_hosts = [];
            $bookmarks = get_bookmarks();
            foreach ($bookmarks as $bookmark) {
                $bm_host = $this->normalize_host($bookmark->link_url);
                if ($bm_host !== '') {
                    $this->friend_hosts[$bm_host] = true;
                }
            }
        }

        return isset($this->friend_hosts[$host]);
    }

    public function render_author_badges($comment)
    {
        global $coffinSetting;
        $output = '';

        if ($coffinSetting->get_setting('show_author')) {
            $post = get_post($comment->comment_post_ID);
            if ($post && (int) $comment->user_id > 0 && (int) $comment->user_id === (int) $post->post_author) {
                $output .= '<span class="comment--author__tip">' . esc_html__('Author', 'Coffin') . '</span>';
            }
        }

        if ($coffinSetting->get_setting('friend_icon') && $this->is_friend($comment->comment_author_url)) {
            $output .= '<span class="friend--badge" title="' . esc_attr__('Friend of author', 'Coffin') . '" aria-label="' . esc_attr__('Friend of author', 'Coffin') . '"><svg viewBox="0 0 64 64" fill="none" role="presentation" aria-hidden="true" focusable="false" class="friend--icon"><path fill-rule="evenodd" clip-rule="evenodd" d="M56.48 38.3C58.13 36.58 60 34.6 60 32c0-2.6-1.88-4.57-3.52-6.3-.95-.97-1.98-2.05-2.3-2.88-.33-.82-.35-2.17-.38-3.49-.02-2.43-.07-5.2-2-7.13-1.92-1.92-4.7-1.97-7.13-2h-.43c-1.17-.02-2.29-.04-3.07-.38-.87-.37-1.9-1.35-2.87-2.3C36.58 5.89 34.6 4 32 4c-2.6 0-4.57 1.88-6.3 3.53-.97.94-2.05 1.97-2.88 2.3-.82.32-2.17.34-3.49.37-2.43.03-5.2.08-7.13 2-1.92 1.93-1.97 4.7-2 7.13v.43c-.02 1.17-.04 2.29-.38 3.06-.37.88-1.35 1.9-2.3 2.88C5.89 27.43 4 29.4 4 32c0 2.6 1.88 4.58 3.53 6.3.94.98 1.97 2.05 2.3 2.88.32.82.34 2.17.37 3.49.03 2.43.08 5.2 2 7.13 1.93 1.93 4.7 1.98 7.13 2h.43c1.17.02 2.29.04 3.06.38.88.37 1.9 1.34 2.88 2.3C27.43 58.13 29.4 60 32 60c2.6 0 4.58-1.88 6.3-3.52.98-.95 2.05-1.98 2.88-2.3.82-.33 2.17-.35 3.49-.38 2.43-.02 5.2-.07 7.13-2 1.93-1.92 1.98-4.7 2-7.13v-.43c.02-1.17.04-2.29.38-3.07.37-.87 1.34-1.9 2.3-2.87zM33.1 45.15c-.66.47-1.55.47-2.22 0C27.57 42.8 18 35.76 18 28.9c0-6.85 6.5-10.25 13.26-4.45.43.37 1.05.37 1.48 0 6.76-5.8 13.27-2.4 13.26 4.45 0 6.56-9.57 13.9-12.89 16.24z" fill="#FFC017"></path></svg></span>';
        }

        return $output;
    }

    public function get_comment_author_link_hack($comment_author_link, $comment_author, $comment_id)
    {
        return esc_html($comment_author);
    }

    public function register_routes()
    {
        register_rest_route('coffin/v1', '/comment', [
            'methods'             => 'POST',
            'callback'            => [$this, 'handle_comment_post'],
            'permission_callback' => '__return_true',
        ]);

        register_rest_route('coffin/v1', '/view', [
            'methods'             => 'POST',
            'callback'            => [$this, 'handle_post_view'],
            'permission_callback' => '__return_true',
            'args'                => [
                'id' => [
                    'required'          => true,
                    'sanitize_callback' => 'absint',
                ],
            ],
        ]);

        register_rest_route('coffin/v1', '/like', [
            'methods'             => 'POST',
            'callback'            => [$this, 'handle_post_like'],
            'permission_callback' => '__return_true',
            'args'                => [
                'id' => [
                    'required'          => true,
                    'sanitize_callback' => 'absint',
                ],
            ],
        ]);

        register_rest_route('coffin/v1', '/archive/(?P<id>\d+)', [
            'methods'             => 'POST',
            'callback'            => [$this, 'handle_archive_view'],
            'permission_callback' => '__return_true',
            'args'                => [
                'id' => [
                    'required'          => true,
                    'sanitize_callback' => 'absint',
                ],
            ],
        ]);

        register_rest_route('coffin/v1', '/posts', [
            'methods'             => 'GET',
            'callback'            => [$this, 'handle_posts_request'],
            'permission_callback' => '__return_true',
            'args'                => [
                'page' => [
                    'default'           => 1,
                    'sanitize_callback' => 'absint',
                ],
            ],
        ]);
    }

    private function is_rate_limited($action, $target_id, $window_seconds = 30)
    {
        $ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : 'unknown';
        $key = 'coffin_rl_' . md5($action . '|' . $target_id . '|' . $ip);
        if (get_transient($key)) {
            return true;
        }
        set_transient($key, 1, $window_seconds);
        return false;
    }

    public function handle_posts_request($request)
    {
        $page = max(1, absint($request->get_param('page')));
        $query_args = [
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
            'paged'          => $page,
            'posts_per_page' => (int) get_option('posts_per_page'),
            'no_found_rows'  => true,
        ];

        $category = $request->get_param('category');
        if (!empty($category)) {
            $query_args['category__in'] = array_filter(array_map('absint', is_array($category) ? $category : explode(',', (string) $category)));
        }

        $tag = $request->get_param('tag');
        if (!empty($tag)) {
            $query_args['tag__in'] = array_filter(array_map('absint', is_array($tag) ? $tag : explode(',', (string) $tag)));
        }

        $author = absint($request->get_param('author'));
        if ($author > 0) {
            $query_args['author'] = $author;
        }

        $the_query = new WP_Query($query_args);
        $data = [];

        while ($the_query->have_posts()) {
            $the_query->the_post();
            $post_id = get_the_ID();
            $raw_content = (string) get_post_field('post_content', $post_id);
            $data[] = [
                'id'                 => $post_id,
                'post_title'         => get_the_title(),
                'date'               => get_the_date(),
                'excerpt'            => mb_strimwidth(wp_strip_all_tags(strip_shortcodes($raw_content)), 0, 150, '...'),
                'author'             => get_the_author(),
                'author_avatar_urls' => get_avatar_url(get_the_author_meta('ID'), ['size' => 64]),
                'author_posts_url'   => get_author_posts_url(get_the_author_meta('ID')),
                'comment_count'      => (int) get_comments_number(),
                'view_count'         => (int) get_post_meta($post_id, COFFIN_POST_VIEW_KEY, true),
                'like_count'         => (int) get_post_meta($post_id, COFFIN_POST_LIKE_KEY, true),
                'permalink'          => get_permalink(),
                'categories'         => get_the_category(),
                'tags'               => get_the_tags(),
                'day'                => get_the_date('d'),
                'post_format'        => get_post_format(),
            ];
        }
        wp_reset_postdata();

        return [
            'code'    => 200,
            'message' => __('Success', 'Coffin'),
            'data'    => $data,
        ];
    }

    public function handle_archive_view($request)
    {
        $term_id = absint($request['id']);
        $term    = $term_id ? get_term($term_id) : null;

        if (!$term || is_wp_error($term)) {
            return new WP_REST_Response([
                'code'    => 404,
                'message' => is_wp_error($term) ? $term->get_error_message() : __('Term not found.', 'Coffin'),
            ], 404);
        }

        $views = (int) get_term_meta($term_id, COFFIN_ARCHIVE_VIEW_KEY, true);
        if (!$this->is_rate_limited('archive_view', $term_id, 60)) {
            $views++;
            update_term_meta($term_id, COFFIN_ARCHIVE_VIEW_KEY, $views);
        }

        return [
            'code'    => 200,
            'message' => __('Success', 'Coffin'),
            'data'    => $views,
        ];
    }

    public function hack_get_comment_text($comment_text, $comment)
    {
        if (!is_comment_feed() && $comment && $comment->comment_parent) {
            $parent = get_comment($comment->comment_parent);
            if ($parent) {
                $parent_link = esc_url(get_comment_link($parent));
                $name        = esc_html($parent->comment_author);
                $comment_text = '<a href="' . $parent_link . '" class="cComment--parent">@' . $name . '</a> ' . $comment_text;
            }
        }
        return $comment_text;
    }

    public function handle_post_view($request)
    {
        $post_id = absint($request->get_param('id'));
        $post    = $post_id ? get_post($post_id) : null;

        if (!$post || $post->post_status !== 'publish') {
            return new WP_REST_Response([
                'code'    => 404,
                'message' => __('Post not found.', 'Coffin'),
            ], 404);
        }

        $post_views = (int) get_post_meta($post_id, COFFIN_POST_VIEW_KEY, true);
        if (!$this->is_rate_limited('post_view', $post_id, 60)) {
            $post_views++;
            update_post_meta($post_id, COFFIN_POST_VIEW_KEY, $post_views);
        }

        return [
            'code'    => 200,
            'message' => __('Success', 'Coffin'),
            'data'    => $post_views,
        ];
    }

    public function handle_post_like($request)
    {
        $post_id = absint($request->get_param('id'));
        $post    = $post_id ? get_post($post_id) : null;

        if (!$post || $post->post_status !== 'publish') {
            return new WP_REST_Response([
                'code'    => 404,
                'message' => __('Post not found.', 'Coffin'),
            ], 404);
        }

        $post_likes = (int) get_post_meta($post_id, COFFIN_POST_LIKE_KEY, true);
        if ($this->is_rate_limited('post_like', $post_id, DAY_IN_SECONDS)) {
            return [
                'code'    => 200,
                'message' => __('You have already liked this post.', 'Coffin'),
                'data'    => $post_likes,
            ];
        }

        $post_likes++;
        update_post_meta($post_id, COFFIN_POST_LIKE_KEY, $post_likes);

        return [
            'code'    => 200,
            'message' => __('Success', 'Coffin'),
            'data'    => $post_likes,
        ];
    }

    public function handle_comment_post($request)
    {
        $params  = $request->get_params();
        $comment = wp_handle_comment_submission($params);

        if (is_wp_error($comment)) {
            $message = $comment->get_error_message();
            if ($message === '') {
                $message = __('Failed to submit comment.', 'Coffin');
            }
            return new WP_REST_Response([
                'code'    => 400,
                'message' => wp_strip_all_tags($message),
            ], 400);
        }

        $user = wp_get_current_user();
        do_action('set_comment_cookies', $comment, $user);
        $GLOBALS['comment'] = $comment;

        return [
            'code'    => 200,
            'message' => __('Success', 'Coffin'),
            'data'    => [
                'author_avatar_urls' => esc_url(get_avatar_url($comment->comment_author_email, ['size' => 84])),
                'comment_author'     => esc_html($comment->comment_author),
                'author_badges'      => $this->render_author_badges($comment),
                'comment_content'    => apply_filters('comment_text', get_comment_text($comment), $comment, []),
                'comment_date'       => get_comment_date('Y-m-d', $comment),
                'comment_date_gmt'   => $comment->comment_date_gmt,
                'comment_ID'         => (int) $comment->comment_ID,
                'comment_approved'   => $comment->comment_approved,
            ],
        ];
    }
}

global $coffinComment;
$coffinComment = new coffinComment();

// Comment template callback
function coffin_comment($comment, $args, $depth)
{
    global $coffinComment;
    $GLOBALS['comment'] = $comment;
    switch ($comment->comment_type) :
        case 'pingback':
        case 'trackback':
?>
            <li <?php comment_class('cComment--item cComment--pingback'); ?> id="comment-<?php comment_ID(); ?>">
                <div class="cComment--block pingback-content">
                    <span class="cComment--pingLabel">Pingback</span>
                    <?php comment_author_link(); ?>
                </div>
            <?php
            break;
        default:
            ?>
            <li <?php comment_class('cComment--item'); ?> itemtype="https://schema.org/Comment" data-id="<?php echo esc_attr($comment->comment_ID); ?>" itemscope itemprop="comment" id="comment-<?php comment_ID(); ?>">
                <div class="cComment--block" id="div-comment-<?php comment_ID(); ?>">
                    <div class="cComment--info">
                        <div class="cComment--avatar">
                            <?php echo get_avatar($comment, 76); ?>
                        </div>
                        <div class="cComment--meta">
                            <div class="cComment--authorRow">
                                <div class="cComment--author" itemprop="author">
                                    <span class="cComment--authorName"><?php echo get_comment_author_link($comment); ?></span>
                                    <?php echo $coffinComment ? $coffinComment->render_author_badges($comment) : ''; ?>
                                </div>
                                <time class="cComment--time" itemprop="datePublished" datetime="<?php echo esc_attr(get_comment_date('c', $comment)); ?>">
                                    <?php echo esc_html(human_time_diff(get_comment_time('U'), current_time('U')) . __(' ago', 'Coffin')); ?>
                                </time>
                            </div>
                        </div>
                        <div class="cComment--actions">
                            <?php
                            comment_reply_link(
                                array_merge($args, [
                                    'depth'      => $depth,
                                    'max_depth'  => $args['max_depth'],
                                    'reply_text' => __('Reply', 'Coffin'),
                                    'add_below'  => 'div-comment',
                                ]),
                                $comment,
                                $comment->comment_post_ID
                            );
                            ?>
                        </div>
                    </div>
                    <div class="cComment--content" itemprop="description">
                        <?php if ($comment->comment_approved === '0') : ?>
                            <p class="cComment--awaiting"><?php esc_html_e('Your comment is awaiting moderation.', 'Coffin'); ?></p>
                        <?php endif; ?>
                        <?php comment_text(); ?>
                    </div>
                </div>
    <?php
            break;
    endswitch;
}
