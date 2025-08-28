<?php
/**
 * The template for displaying search results pages
 *
 * @package Students_Theme
 */

get_header();
?>

<div class="content-wrapper">
    <div class="container">
        <div class="content-area">
            <main id="primary" class="site-main">
                <?php if (have_posts()) : ?>
                    <header class="page-header">
                        <h1 class="page-title">
                            <?php
                            /* translators: %s: search query. */
                            printf(esc_html__('Search Results for: %s', 'students-theme'), '<span>' . get_search_query() . '</span>');
                            ?>
                        </h1>
                    </header><!-- .page-header -->

                    <?php
                    /* Start the Loop */
                    while (have_posts()) :
                        the_post();

                        /*
                         * Include the Post-Type-specific template for the content.
                         * If you want to override this in a child theme, then include a file
                         * called content-___.php (where ___ is the Post Type name) and that will be used instead.
                         */
                        get_template_part('content', get_post_type());

                    endwhile;

                    the_posts_navigation();

                else :

                    get_template_part('content', 'none');

                endif;
                ?>
            </main><!-- #main -->
        </div><!-- .content-area -->
        
        <?php get_sidebar(); ?>
    </div><!-- .container -->
</div><!-- .content-wrapper -->

<style>
.page-header {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.page-title {
    color: #333;
    margin-bottom: 1rem;
}

.page-title span {
    color: #667eea;
    font-style: italic;
}
</style>

<?php
get_footer();
?>
