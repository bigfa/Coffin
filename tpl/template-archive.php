<?php
/*
Template Name: Archive
Template Post Type: page
*/
get_header();
?>
<main class="layoutSingleColumn layoutSingleColumn--wide min-height-100">
    <div class="cArticle">
        <?php while (have_posts()) : the_post(); ?>
            <header class="cArticle--header">
                <h1 class="cArticle--title"><?php the_title(); ?></h1>
            </header>
        <?php endwhile; ?>
        <div class="list-archive-wrapper">
            <?php
            $archive_query = new WP_Query([
                'posts_per_page'         => -1,
                'post_type'              => ['post'],
                'post_status'            => 'publish',
                'ignore_sticky_posts'    => 1,
                'no_found_rows'          => true,
                'update_post_term_cache' => false,
            ]);

            $grouped = [];
            while ($archive_query->have_posts()) : $archive_query->the_post();
                $item_id   = get_the_ID();
                $year      = get_the_time('Y');
                $month_num = (int) get_the_time('n');
                $grouped[$year][$month_num][] = [
                    'title'     => get_the_title(),
                    'permalink' => get_permalink(),
                    'time'      => get_the_time('Y-m-d'),
                    'readtime'  => coffin_get_post_read_time_text($item_id),
                ];
            endwhile;
            wp_reset_postdata();

            if (!empty($grouped)) {
                foreach ($grouped as $year => $months) {
                    echo '<section class="year-wrapper" id="year-' . esc_attr($year) . '">';
                    echo '<h2 class="year-title">' . esc_html($year) . '</h2>';
                    foreach ($months as $month_num => $month_posts) {
                        $month_label = date_i18n('F', mktime(0, 0, 0, $month_num, 1));
                        echo '<h3 class="month-title">' . esc_html($month_label) . '</h3>';
                        echo '<ul class="month-posts">';
                        foreach ($month_posts as $archive_item) {
                            echo '<li class="month-post">'
                                . '<a href="' . esc_url($archive_item['permalink']) . '" class="post-title">' . esc_html($archive_item['title']) . '</a>'
                                . '<span class="post-time">' . esc_html($archive_item['time']) . '<span class="middotDivider"></span>' . esc_html($archive_item['readtime']) . '</span>'
                                . '</li>';
                        }
                        echo '</ul>';
                    }
                    echo '</section>';
                }
            } else {
                echo '<div class="cEmptyState"><p>' . esc_html__('No posts found.', 'Coffin') . '</p></div>';
            }
            ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>
