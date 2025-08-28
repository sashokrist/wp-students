<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Students_Theme
 */

get_header();
?>

<div class="content-wrapper">
    <div class="container">
        <!-- Students Quick Stats Section -->
        <div class="students-quick-stats">
            <h2 class="stats-title"><?php esc_html_e('Students Quick Stats', 'students-theme'); ?></h2>
            <div class="stats-separator"></div>
            <div class="stats-grid">
                <?php
                // Get students count
                global $wpdb;
                $total_students = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}students WHERE status = 'active'");
                $total_courses = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}courses");
                ?>
                <div class="stat-card">
                    <span class="stat-number"><?php echo esc_html($total_students); ?></span>
                    <span class="stat-label"><?php esc_html_e('Active Students', 'students-theme'); ?></span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo esc_html($total_courses); ?></span>
                    <span class="stat-label"><?php esc_html_e('Available Courses', 'students-theme'); ?></span>
                </div>
            </div>
        </div>
        
        <div class="content-area">
            <?php get_template_part('content'); ?>
        </div><!-- .content-area -->
    </div><!-- .container -->
</div><!-- .content-wrapper -->

<style>
/* Students Quick Stats Styling */
.students-quick-stats {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.stats-title {
    color: #333;
    font-size: 1.5rem;
    font-weight: bold;
    margin: 0 0 1rem 0;
}

.stats-separator {
    height: 2px;
    background: #007bff;
    margin-bottom: 1.5rem;
    width: 100%;
}

.stats-grid {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.stat-card {
    background: linear-gradient(135deg, #6f42c1 0%, #007bff 100%);
    color: white;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    flex: 1;
    min-width: 200px;
    box-shadow: 0 4px 15px rgba(111, 66, 193, 0.3);
}

.stat-number {
    display: block;
    font-size: 3rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.stat-label {
    display: block;
    font-size: 1rem;
    opacity: 0.9;
}

/* Responsive design */
@media (max-width: 768px) {
    .stats-grid {
        flex-direction: column;
    }
    
    .stat-card {
        min-width: auto;
    }
}
</style>

<?php
get_footer();
