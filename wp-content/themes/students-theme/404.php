<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Students_Theme
 */

get_header();
?>

<div class="content-wrapper">
    <div class="container">
        <div class="content-area">
            <main id="primary" class="site-main">
                <section class="error-404 not-found">
                    <header class="page-header">
                        <h1 class="page-title"><?php esc_html_e('Oops! That page can&rsquo;t be found.', 'students-theme'); ?></h1>
                    </header><!-- .page-header -->

                    <div class="page-content">
                        <p><?php esc_html_e('It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'students-theme'); ?></p>

                        <?php
                        get_search_form();

                        the_widget('WP_Widget_Recent_Posts');
                        ?>

                        <div class="widget widget_categories">
                            <h2 class="widget-title"><?php esc_html_e('Most Used Categories', 'students-theme'); ?></h2>
                            <ul>
                                <?php
                                wp_list_categories(array(
                                    'orderby'    => 'count',
                                    'order'      => 'DESC',
                                    'show_count' => 1,
                                    'title_li'   => '',
                                    'number'     => 10,
                                ));
                                ?>
                            </ul>
                        </div><!-- .widget -->

                        <?php
                        /* translators: %1$s: smiley */
                        $students_theme_archive_content = '<p>' . sprintf(esc_html__('Try looking in the monthly archives. %1$s', 'students-theme'), convert_smilies(':)')) . '</p>';
                        the_widget('WP_Widget_Archives', 'dropdown=1', "after_title=</h2>$students_theme_archive_content");

                        the_widget('WP_Widget_Tag_Cloud');
                        ?>

                    </div><!-- .page-content -->
                </section><!-- .error-404 -->
            </main><!-- #main -->
        </div><!-- .content-area -->
        
        <?php get_sidebar(); ?>
    </div><!-- .container -->
</div><!-- .content-wrapper -->

<style>
.error-404 {
    background: white;
    padding: 3rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.error-404 .page-title {
    color: #333;
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.error-404 .page-content {
    color: #666;
    line-height: 1.6;
    margin-bottom: 2rem;
}

.error-404 .widget {
    margin: 2rem 0;
    text-align: left;
}

.error-404 .widget-title {
    color: #333;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #667eea;
}

.error-404 ul {
    list-style: none;
    padding: 0;
}

.error-404 li {
    padding: 0.5rem 0;
    border-bottom: 1px solid #f0f0f0;
}

.error-404 li:last-child {
    border-bottom: none;
}

.error-404 a {
    color: #667eea;
    text-decoration: none;
}

.error-404 a:hover {
    text-decoration: underline;
}
</style>

<?php
get_footer();
?>
