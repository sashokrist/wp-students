<?php
/**
 * Template Name: Courses Page
 * 
 * This is a custom page template for the Courses page
 * that matches the students page design
 *
 * @package Students_Theme
 */

get_header();
?>

<div class="content-wrapper">
    <div class="container">
        <!-- Courses Quick Stats Section -->
        <div class="courses-quick-stats">
            <h2 class="stats-title"><?php esc_html_e('Courses Quick Stats', 'students-theme'); ?></h2>
            <div class="stats-separator"></div>
            <div class="stats-grid">
                <?php
                // Get courses count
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
            <!-- Plugin Template Active Notice -->
            <div class="plugin-template-notice">
                <span class="checkmark">✓</span>
                PLUGIN TEMPLATE ACTIVE - This is the plugin's page-courses.php template
            </div>
            
            <header class="page-header">
                <h1 class="page-title"><?php the_title(); ?></h1>
            </header>

            <!-- Page Content -->
            <div class="page-content">
                <?php while (have_posts()) : the_post(); ?>
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Courses Display -->
            <?php
            // Query for course posts
            $courses_query = new WP_Query(array(
                'post_type' => 'course',
                'posts_per_page' => -1,
                'post_status' => 'publish'
            ));

            if ($courses_query->have_posts()) : ?>
                <div class="courses-grid">
                    <?php while ($courses_query->have_posts()) : $courses_query->the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('course-card'); ?>>
                            <div class="course-card-inner">
                                <div class="course-image">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium', array('class' => 'course-thumbnail')); ?>
                                        </a>
                                    <?php else : ?>
                                        <div class="no-image">
                                            <span class="dashicons dashicons-book-alt"></span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="course-info">
                                    <h2 class="course-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h2>

                                    <?php
                                    // Get course meta data
                                    $course_code = get_post_meta(get_the_ID(), '_course_code', true);
                                    $credits = get_post_meta(get_the_ID(), '_course_credits', true);
                                    $levels = wp_get_post_terms(get_the_ID(), 'course_level', array('fields' => 'names'));
                                    ?>

                                    <div class="course-details">
                                        <?php if ($course_code) : ?>
                                            <div class="detail-item">
                                                <span class="detail-label">Code:</span>
                                                <span class="detail-value"><?php echo esc_html($course_code); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($credits) : ?>
                                            <div class="detail-item">
                                                <span class="detail-label">Credits:</span>
                                                <span class="detail-value"><?php echo esc_html($credits); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($levels)) : ?>
                                            <div class="detail-item">
                                                <span class="detail-label">Level:</span>
                                                <span class="detail-value"><?php echo esc_html($levels[0]); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="no-courses">
                    <h2><?php _e('No Courses Found', 'students-theme'); ?></h2>
                    <p><?php _e('No courses have been added yet. Check back later!', 'students-theme'); ?></p>
                </div>
            <?php endif; ?>
        </div><!-- .content-area -->
    </div><!-- .container -->
</div><!-- .content-wrapper -->

<style>
/* Courses Quick Stats Styling */
.courses-quick-stats {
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

/* Plugin Template Notice */
.plugin-template-notice {
    background: #d4edda;
    color: #155724;
    padding: 0.75rem 1rem;
    border-radius: 5px;
    margin-bottom: 1rem;
    font-size: 0.9rem;
    font-weight: 500;
    border-left: 4px solid #28a745;
}

.plugin-template-notice .checkmark {
    color: #28a745;
    font-weight: bold;
    margin-right: 0.5rem;
}

/* Blue separator line */
.plugin-template-notice::after {
    content: '';
    display: block;
    height: 2px;
    background: #007bff;
    margin-top: 1rem;
    width: 100%;
}

.page-header {
    text-align: center;
    margin-bottom: 2rem;
}

.page-title {
    color: #333;
    font-size: 2rem;
    font-weight: 600;
    margin: 0;
}

.page-content {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.entry-content {
    color: #333;
    line-height: 1.6;
}

.courses-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.course-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.course-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.course-card-inner {
    padding: 1rem;
}

.course-image {
    margin-bottom: 1rem;
}

.course-thumbnail {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 6px;
}

.no-image {
    width: 100%;
    height: 180px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    border: 2px dashed #dee2e6;
}

.no-image .dashicons {
    font-size: 2.5rem;
    color: #6c757d;
}

.course-info {
    text-align: center;
}

.course-title {
    margin-bottom: 1rem;
}

.course-title a {
    color: #6f42c1; /* Purple color as shown in image */
    text-decoration: underline;
    font-size: 1.1rem;
    font-weight: 600;
}

.course-title a:hover {
    color: #5a32a3;
}

.course-details {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    align-items: center;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    color: #333;
}

.detail-label {
    font-weight: 500;
    color: #666;
}

.detail-value {
    font-weight: 600;
    color: #333;
}

/* Blue vertical bar before details */
.detail-item::before {
    content: '';
    width: 3px;
    height: 16px;
    background: #007bff;
    margin-right: 0.5rem;
}

/* No courses found styling */
.no-courses {
    background: white;
    padding: 3rem;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    text-align: center;
    margin: 2rem 0;
}

.no-courses h2 {
    color: #333;
    margin-bottom: 1rem;
    font-size: 1.5rem;
}

.no-courses p {
    color: #666;
    font-size: 1rem;
}

/* Responsive design */
@media (max-width: 768px) {
    .stats-grid {
        flex-direction: column;
    }
    
    .stat-card {
        min-width: auto;
    }
    
    .courses-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .course-card-inner {
        padding: 0.75rem;
    }
    
    .course-thumbnail,
    .no-image {
        height: 150px;
    }
    
    .course-title a {
        font-size: 1rem;
    }
    
    .detail-item {
        font-size: 0.8rem;
    }
}

@media (max-width: 480px) {
    .courses-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
get_footer();
?>
