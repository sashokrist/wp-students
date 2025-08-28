<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @package Students_Theme
 */

?>

<section class="no-results not-found">
    <header class="page-header">
        <h1 class="page-title"><?php esc_html_e('Nothing Found', 'students-theme'); ?></h1>
    </header><!-- .page-header -->

    <div class="page-content">
        <?php
        if (is_home() && current_user_can('publish_posts')) :

            printf(
                '<p>' . wp_kses(
                    /* translators: 1: link to WP admin new post page. */
                    __('Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'students-theme'),
                    array(
                        'a' => array(
                            'href' => array(),
                        ),
                    )
                ) . '</p>',
                esc_url(admin_url('post-new.php'))
            );

        elseif (is_search()) :

            ?>

            <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'students-theme'); ?></p>
            <?php
            get_search_form();

        else :

            ?>

            <p><?php esc_html_e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'students-theme'); ?></p>
            <?php
            get_search_form();

        endif;
        ?>
    </div><!-- .page-content -->
</section><!-- .no-results -->

<style>
.no-results {
    background: white;
    padding: 3rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.no-results .page-title {
    color: #333;
    font-size: 2rem;
    margin-bottom: 1rem;
}

.no-results .page-content {
    color: #666;
    line-height: 1.6;
    margin-bottom: 2rem;
}

.no-results a {
    color: #667eea;
    text-decoration: none;
}

.no-results a:hover {
    text-decoration: underline;
}
</style>
