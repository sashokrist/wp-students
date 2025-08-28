<?php
/**
 * The template for displaying single course pages
 *
 * @package Students_Theme
 */

get_header();
?>

<div class="content-wrapper">
    <div class="container">
        <div class="content-area">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('course-single'); ?>>
                    <header class="course-header">
                        <div class="course-header-content">
                            <h1 class="course-title"><?php the_title(); ?></h1>
                            
                            <?php
                            // Get course meta data
                            $course_code = get_post_meta(get_the_ID(), '_course_code', true);
                            $credits = get_post_meta(get_the_ID(), '_course_credits', true);
                            $instructor = get_post_meta(get_the_ID(), '_course_instructor', true);
                            $duration = get_post_meta(get_the_ID(), '_course_duration', true);
                            $prerequisites = get_post_meta(get_the_ID(), '_course_prerequisites', true);
                            $max_students = get_post_meta(get_the_ID(), '_course_max_students', true);
                            $categories = wp_get_post_terms(get_the_ID(), 'course_category', array('fields' => 'names'));
                            $levels = wp_get_post_terms(get_the_ID(), 'course_level', array('fields' => 'names'));
                            ?>

                            <div class="course-meta-header">
                                <?php if ($course_code) : ?>
                                    <span class="course-code"><?php echo esc_html($course_code); ?></span>
                                <?php endif; ?>
                                
                                <?php if ($credits) : ?>
                                    <span class="course-credits"><?php echo esc_html($credits); ?> Credits</span>
                                <?php endif; ?>
                                
                                <?php if (!empty($levels)) : ?>
                                    <span class="course-level level-<?php echo esc_attr(strtolower($levels[0])); ?>">
                                        <?php echo esc_html($levels[0]); ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($categories)) : ?>
                                <div class="course-categories-header">
                                    <?php foreach ($categories as $category) : ?>
                                        <span class="category-tag"><?php echo esc_html($category); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="course-image-header">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', array('class' => 'course-featured-image')); ?>
                            <?php else : ?>
                                <div class="no-image-large">
                                    <span class="dashicons dashicons-book-alt"></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </header>

                    <div class="course-content-wrapper">
                        <div class="course-main-content">
                            <div class="course-description">
                                <h2><?php _e('Course Description', 'students-theme'); ?></h2>
                                <div class="course-content">
                                    <?php the_content(); ?>
                                </div>
                            </div>

                            <?php if ($prerequisites) : ?>
                                <div class="course-prerequisites">
                                    <h2><?php _e('Prerequisites', 'students-theme'); ?></h2>
                                    <p><?php echo esc_html($prerequisites); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="course-sidebar">
                            <div class="course-info-card">
                                <h3><?php _e('Course Information', 'students-theme'); ?></h3>
                                
                                <div class="info-item">
                                    <strong><?php _e('Course Code:', 'students-theme'); ?></strong>
                                    <span><?php echo $course_code ? esc_html($course_code) : __('Not specified', 'students-theme'); ?></span>
                                </div>

                                <div class="info-item">
                                    <strong><?php _e('Credits:', 'students-theme'); ?></strong>
                                    <span><?php echo $credits ? esc_html($credits) : __('Not specified', 'students-theme'); ?></span>
                                </div>

                                <div class="info-item">
                                    <strong><?php _e('Duration:', 'students-theme'); ?></strong>
                                    <span><?php echo $duration ? esc_html($duration) . ' weeks' : __('Not specified', 'students-theme'); ?></span>
                                </div>

                                <div class="info-item">
                                    <strong><?php _e('Instructor:', 'students-theme'); ?></strong>
                                    <span><?php echo $instructor ? esc_html($instructor) : __('Not specified', 'students-theme'); ?></span>
                                </div>

                                <div class="info-item">
                                    <strong><?php _e('Capacity:', 'students-theme'); ?></strong>
                                    <span><?php echo $max_students ? esc_html($max_students) . ' students' : __('Not specified', 'students-theme'); ?></span>
                                </div>

                                <?php if (!empty($levels)) : ?>
                                    <div class="info-item">
                                        <strong><?php _e('Level:', 'students-theme'); ?></strong>
                                        <span class="level-badge level-<?php echo esc_attr(strtolower($levels[0])); ?>">
                                            <?php echo esc_html($levels[0]); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($categories)) : ?>
                                    <div class="info-item">
                                        <strong><?php _e('Category:', 'students-theme'); ?></strong>
                                        <div class="category-list">
                                            <?php foreach ($categories as $category) : ?>
                                                <span class="category-badge"><?php echo esc_html($category); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="course-actions-card">
                                <h3><?php _e('Course Actions', 'students-theme'); ?></h3>
                                
                                <div class="action-buttons">
                                    <a href="<?php echo home_url('/course/'); ?>" class="btn btn-secondary">
                                        <?php _e('← Back to Courses', 'students-theme'); ?>
                                    </a>
                                    
                                    <?php if ($max_students) : ?>
                                        <button class="btn btn-primary enroll-btn" disabled>
                                            <?php _e('Enrollment Full', 'students-theme'); ?>
                                        </button>
                                    <?php else : ?>
                                        <button class="btn btn-primary enroll-btn">
                                            <?php _e('Enroll Now', 'students-theme'); ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <nav class="course-navigation">
                        <div class="nav-links">
                            <div class="nav-previous">
                                <?php
                                $prev_post = get_previous_post();
                                if ($prev_post) :
                                    $prev_title = strip_tags(str_replace('"', '', $prev_post->post_title));
                                ?>
                                    <a href="<?php echo get_permalink($prev_post->ID); ?>" rel="prev">
                                        <span class="nav-subtitle"><?php _e('← Previous Course', 'students-theme'); ?></span>
                                        <span class="nav-title"><?php echo esc_html($prev_title); ?></span>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <div class="nav-next">
                                <?php
                                $next_post = get_next_post();
                                if ($next_post) :
                                    $next_title = strip_tags(str_replace('"', '', $next_post->post_title));
                                ?>
                                    <a href="<?php echo get_permalink($next_post->ID); ?>" rel="next">
                                        <span class="nav-subtitle"><?php _e('Next Course →', 'students-theme'); ?></span>
                                        <span class="nav-title"><?php echo esc_html($next_title); ?></span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </nav>
                </article>
            <?php endwhile; ?>
        </div><!-- .content-area -->
        
        <?php get_sidebar(); ?>
    </div><!-- .container -->
</div><!-- .content-wrapper -->

<style>
.course-single {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.course-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem 2rem;
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    align-items: center;
}

.course-title {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.course-meta-header {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.course-code, .course-credits {
    background: rgba(255,255,255,0.2);
    padding: 0.5rem 1rem;
    border-radius: 5px;
    font-size: 0.9rem;
}

.course-level {
    padding: 0.5rem 1rem;
    border-radius: 5px;
    font-size: 0.8rem;
    font-weight: 500;
}

.level-beginner {
    background: #28a745;
}

.level-intermediate {
    background: #ffc107;
    color: #333;
}

.level-advanced {
    background: #dc3545;
}

.course-categories-header {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.category-tag {
    background: rgba(255,255,255,0.2);
    padding: 0.25rem 0.5rem;
    border-radius: 3px;
    font-size: 0.8rem;
}

.course-image-header {
    text-align: center;
}

.course-featured-image {
    width: 100%;
    max-width: 300px;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.no-image-large {
    width: 100%;
    max-width: 300px;
    height: 200px;
    background: rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    margin: 0 auto;
    border: 2px dashed rgba(255,255,255,0.3);
}

.no-image-large .dashicons {
    font-size: 4rem;
    color: rgba(255,255,255,0.7);
}

.course-content-wrapper {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    padding: 2rem;
}

.course-main-content h2 {
    color: #333;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #667eea;
}

.course-content {
    line-height: 1.7;
    color: #666;
    margin-bottom: 2rem;
}

.course-prerequisites {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    border-left: 4px solid #667eea;
}

.course-prerequisites h2 {
    border-bottom: none;
    margin-bottom: 0.5rem;
}

.course-sidebar {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.course-info-card, .course-actions-card {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.course-info-card h3, .course-actions-card h3 {
    color: #333;
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #e9ecef;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item strong {
    color: #667eea;
    font-weight: 600;
}

.level-badge {
    padding: 0.25rem 0.5rem;
    border-radius: 3px;
    font-size: 0.8rem;
    font-weight: 500;
}

.category-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.25rem;
}

.category-badge {
    background: #667eea;
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 3px;
    font-size: 0.8rem;
}

.action-buttons {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.btn {
    display: inline-block;
    padding: 0.75rem 1.5rem;
    text-decoration: none;
    border-radius: 5px;
    text-align: center;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.btn:disabled {
    background: #6c757d;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.course-navigation {
    background: #f8f9fa;
    padding: 2rem;
    border-top: 1px solid #e9ecef;
}

.nav-links {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.nav-previous, .nav-next {
    text-align: center;
}

.nav-next {
    text-align: right;
}

.nav-previous a, .nav-next a {
    display: block;
    padding: 1rem;
    background: white;
    border-radius: 8px;
    text-decoration: none;
    color: #333;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.nav-previous a:hover, .nav-next a:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
}

.nav-subtitle {
    display: block;
    font-size: 0.8rem;
    color: #667eea;
    margin-bottom: 0.5rem;
}

.nav-title {
    display: block;
    font-weight: 600;
    color: #333;
}

@media (max-width: 768px) {
    .course-header {
        grid-template-columns: 1fr;
        text-align: center;
        padding: 2rem 1rem;
    }
    
    .course-title {
        font-size: 2rem;
    }
    
    .course-content-wrapper {
        grid-template-columns: 1fr;
        padding: 1rem;
    }
    
    .nav-links {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .nav-next {
        text-align: center;
    }
}
</style>

<?php
get_footer();
?>
