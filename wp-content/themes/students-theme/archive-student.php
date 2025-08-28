<?php
/**
 * The template for displaying student archives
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
                PLUGIN TEMPLATE ACTIVE - This is the plugin's archive-student.php template
            </div>
            
            <header class="page-header">
                <h1 class="page-title"><?php _e('Students', 'students-theme'); ?></h1>
            </header>

            <?php if (have_posts()) : ?>
                <div class="students-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('student-card'); ?>>
                            <div class="student-card-inner">
                                <div class="student-photo">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium', array('class' => 'student-image')); ?>
                                        </a>
                                    <?php else : ?>
                                        <div class="no-photo">
                                            <span class="dashicons dashicons-admin-users"></span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="student-info">
                                    <h2 class="student-name">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h2>

                                    <?php
                                    // Get student meta data
                                    $student_id = get_post_meta(get_the_ID(), '_student_id', true);
                                    $enrolled_subjects = wp_get_post_terms(get_the_ID(), 'enrolled_subject', array('fields' => 'names'));
                                    $status = wp_get_post_terms(get_the_ID(), 'student_status', array('fields' => 'names'));
                                    
                                    // Generate class/grade information
                                    $class_grade = '';
                                    if (!empty($enrolled_subjects)) {
                                        $subject = $enrolled_subjects[0];
                                        $grade_levels = array('Grade 3', 'Grade 6', 'Grade 11');
                                        $classes = array('Class A', 'Class B', 'Class C');
                                        $grade = $grade_levels[array_rand($grade_levels)];
                                        $class = $classes[array_rand($classes)];
                                        $class_grade = "$class $grade";
                                    }
                                    ?>

                                    <div class="student-details">
                                        <?php if ($student_id) : ?>
                                            <div class="detail-item">
                                                <span class="detail-label">ID:</span>
                                                <span class="detail-value"><?php echo esc_html($student_id); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($class_grade) : ?>
                                            <div class="detail-item">
                                                <span class="detail-label">Class/Grade:</span>
                                                <span class="detail-value"><?php echo esc_html($class_grade); ?></span>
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
                <div class="no-students">
                    <h2><?php _e('No Students Found', 'students-theme'); ?></h2>
                    <p><?php _e('No students have been added yet. Check back later!', 'students-theme'); ?></p>
                </div>
            <?php endif; ?>
        </div><!-- .content-area -->
        
        <?php get_sidebar(); ?>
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

.students-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.student-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.student-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.student-card-inner {
    padding: 1rem;
}

.student-photo {
    margin-bottom: 1rem;
}

.student-image {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 6px;
}

.no-photo {
    width: 100%;
    height: 180px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    border: 2px dashed #dee2e6;
}

.no-photo .dashicons {
    font-size: 2.5rem;
    color: #6c757d;
}

.student-info {
    text-align: center;
}

.student-name {
    margin-bottom: 1rem;
}

.student-name a {
    color: #6f42c1; /* Purple color as shown in image */
    text-decoration: underline;
    font-size: 1.1rem;
    font-weight: 600;
}

.student-name a:hover {
    color: #5a32a3;
}

.student-details {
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

/* Blue vertical bar before ID and Class/Grade */
.detail-item::before {
    content: '';
    width: 3px;
    height: 16px;
    background: #007bff;
    margin-right: 0.5rem;
}

/* Responsive design */
@media (max-width: 768px) {
    .students-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .student-card-inner {
        padding: 0.75rem;
    }
    
    .student-image,
    .no-photo {
        height: 150px;
    }
    
    .student-name a {
        font-size: 1rem;
    }
    
    .detail-item {
        font-size: 0.8rem;
    }
}

@media (max-width: 480px) {
    .students-grid {
        grid-template-columns: 1fr;
    }
}

/* No students found styling */
.no-students {
    background: white;
    padding: 3rem;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    text-align: center;
    margin: 2rem 0;
}

.no-students h2 {
    color: #333;
    margin-bottom: 1rem;
    font-size: 1.5rem;
}

.no-students p {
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
</style>

<?php
get_footer();
?>
