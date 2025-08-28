<?php
/**
 * Test template to verify template file indicator
 *
 * @package Students_Theme
 */

get_header();
?>

<div class="content-wrapper">
    <div class="container">
        <div class="content-area">
            <main id="primary" class="site-main">
                <article class="test-article">
                    <header class="entry-header">
                        <h1 class="entry-title">Template File Indicator Test</h1>
                    </header>
                    
                    <div class="entry-content">
                        <p>This is a test page to verify that the template file indicator is working correctly.</p>
                        <p>You should see "Template: test-template.php" at the top of this page.</p>
                        
                        <h2>Current Template Information:</h2>
                        <ul>
                            <li><strong>Template File:</strong> <?php echo students_theme_get_template_file(); ?></li>
                            <li><strong>Post Type:</strong> <?php echo get_post_type(); ?></li>
                            <li><strong>Is Single:</strong> <?php echo is_single() ? 'Yes' : 'No'; ?></li>
                            <li><strong>Is Archive:</strong> <?php echo is_archive() ? 'Yes' : 'No'; ?></li>
                            <li><strong>Is Page:</strong> <?php echo is_page() ? 'Yes' : 'No'; ?></li>
                            <li><strong>Is Home:</strong> <?php echo is_home() ? 'Yes' : 'No'; ?></li>
                        </ul>
                    </div>
                </article>
            </main>
        </div>
        
        <?php get_sidebar(); ?>
    </div>
</div>

<style>
.test-article {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.test-article .entry-title {
    color: #333;
    margin-bottom: 1rem;
}

.test-article .entry-content {
    color: #666;
    line-height: 1.6;
}

.test-article ul {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 5px;
    margin-top: 1rem;
}

.test-article li {
    margin-bottom: 0.5rem;
}

.test-article strong {
    color: #667eea;
}
</style>

<?php
get_footer();
?>
