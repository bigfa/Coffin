<?php get_header(); ?>
<main class="layoutSingleColumn--wide min-height-100">
    <section class="error-404 not-found">
        <div class="error-404--code">404</div>
        <p class="error-404--desc"><?php esc_html_e('The page you are looking for could not be found.', 'Coffin'); ?></p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="error-404--btn"><?php esc_html_e('Back to Home', 'Coffin'); ?></a>
    </section>
</main>
<?php get_footer(); ?>
