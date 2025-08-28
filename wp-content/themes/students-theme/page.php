<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @package Students_Theme
 */

get_header();
?>

<div class="content-wrapper">
    <div class="container">
        <div class="content-area">
            <main id="primary" class="site-main">
                <?php
                while (have_posts()) :
                    the_post();

                    get_template_part('content', 'page');

                    // If comments are open or we have at least one comment, load up the comment template.
                    if (comments_open() || get_comments_number()) :
                        comments_template();
                    endif;

                endwhile; // End of the loop.
                ?>
            </main><!-- #main -->
        </div><!-- .content-area -->
        
        <?php get_sidebar(); ?>
    </div><!-- .container -->
</div><!-- .content-wrapper -->

<?php
get_footer();
