<?php
/**
 * The template for displaying course archives
 *
 * @package Students_Theme
 */

get_header();
?>

<div class="content-wrapper">
    <div class="container">
        <div class="content-area">
            <!-- Plugin Template Active Notice -->
            <div class="plugin-template-notice">
                <span class="checkmark">✓</span>
                PLUGIN TEMPLATE ACTIVE - This is the plugin's archive-course.php template
            </div>
            
            <header class="page-header">
                <h1 class="page-title"><?php _e('Courses', 'students-theme'); ?></h1>
            </header>

            <?php if (have_posts()) : ?>
                <div class="courses-grid">
                    <?php while (have_posts()) : the_post(); ?>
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
                                    $instructor = get_post_meta(get_the_ID(), '_course_instructor', true);
                                    $duration = get_post_meta(get_the_ID(), '_course_duration', true);
                                    $max_students = get_post_meta(get_the_ID(), '_course_max_students', true);
                                    $categories = wp_get_post_terms(get_the_ID(), 'course_category', array('fields' => 'names'));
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

                <?php
                // Pagination
                the_posts_pagination(array(
                    'mid_size' => 2,
                    'prev_text' => __('← Previous', 'students-theme'),
                    'next_text' => __('Next →', 'students-theme'),
                ));
                ?>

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

/* Pagination styling */
.navigation.pagination {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    text-align: center;
    margin-top: 2rem;
}

.nav-links {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.page-numbers {
    display: inline-block;
    padding: 0.5rem 0.75rem;
    background: #f8f9fa;
    color: #333;
    text-decoration: none;
    border-radius: 5px;
    transition: background 0.3s ease;
    border: 1px solid #e9ecef;
}

.page-numbers:hover,
.page-numbers.current {
    background: #007bff;
    color: white;
    border-color: #007bff;
}

.prev, .next {
    background: #007bff;
    color: white;
    border-color: #007bff;
}

.prev:hover, .next:hover {
    background: #0056b3;
    border-color: #0056b3;
}

/* Responsive design */
@media (max-width: 768px) {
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
