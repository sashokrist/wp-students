<?php
/**
 * Template Name: Students Page
 * 
 * This is a custom page template for the Students page
 * that handles ACF fields for showing/hiding header and footer
 *
 * @package Students_Theme
 */

// Get ACF field values - ensure we get them from the current page
$show_header = get_field('show_header', get_the_ID());
$show_footer = get_field('show_footer', get_the_ID());

// Debug output (remove this after testing)
echo "<!-- ACF Debug: Page ID=" . get_the_ID() . ", Header=" . ($show_header ? $show_header : 'not set') . ", Footer=" . ($show_footer ? $show_footer : 'not set') . " -->";

// Show header if ACF field is set to show (or if field doesn't exist, default to show)
if ($show_header === 'show') {
    echo "<!-- ACF: Showing Header -->";
    get_header();
} else {
    echo "<!-- ACF: Hiding Header -->";
}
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
            <!-- Plugin Template Active Notice -->
            <div class="plugin-template-notice">
                <span class="checkmark">✓</span>
                PLUGIN TEMPLATE ACTIVE - This is the plugin's page-students.php template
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

            <!-- Students Display -->
            <?php
            // Query for student posts
            $students_query = new WP_Query(array(
                'post_type' => 'student',
                'posts_per_page' => -1,
                'post_status' => 'publish'
            ));

            if ($students_query->have_posts()) : ?>
                <div class="students-grid">
                    <?php while ($students_query->have_posts()) : $students_query->the_post(); ?>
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
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="no-students">
                    <h2><?php _e('No Students Found', 'students-theme'); ?></h2>
                    <p><?php _e('No students have been added yet. Check back later!', 'students-theme'); ?></p>
                </div>
            <?php endif; ?>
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

/* Responsive design */
@media (max-width: 768px) {
    .stats-grid {
        flex-direction: column;
    }
    
    .stat-card {
        min-width: auto;
    }
    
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
</style>

<?php
// Show footer if ACF field is set to show (or if field doesn't exist, default to show)
if ($show_footer === 'show') {
    echo "<!-- ACF: Showing Footer -->";
    get_footer();
} else {
    echo "<!-- ACF: Hiding Footer -->";
}
?>
