<?php
/**
 * The template for displaying single student posts
 *
 * @package Students_Theme
 */

get_header();
?>

<div class="content-wrapper">
    <div class="container">
        <div class="content-area">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('student-single'); ?>>
                    <header class="entry-header">
                        <h1 class="entry-title"><?php the_title(); ?></h1>
                        
                        <?php
                        // Get student meta data
                        $student_id = get_post_meta(get_the_ID(), '_student_id', true);
                        $email = get_post_meta(get_the_ID(), '_student_email', true);
                        $phone = get_post_meta(get_the_ID(), '_student_phone', true);
                        $dob = get_post_meta(get_the_ID(), '_student_dob', true);
                        $address = get_post_meta(get_the_ID(), '_student_address', true);
                        $gpa = get_post_meta(get_the_ID(), '_student_gpa', true);
                        $enrolled_subjects = wp_get_post_terms(get_the_ID(), 'enrolled_subject', array('fields' => 'names'));
                        $status = wp_get_post_terms(get_the_ID(), 'student_status', array('fields' => 'names'));
                        ?>
                        
                        <div class="student-meta">
                            <?php if ($student_id) : ?>
                                <div class="meta-item">
                                    <strong><?php _e('Student ID:', 'students-theme'); ?></strong> <?php echo esc_html($student_id); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($gpa) : ?>
                                <div class="meta-item">
                                    <strong><?php _e('GPA:', 'students-theme'); ?></strong> <?php echo esc_html($gpa); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($status)) : ?>
                                <div class="meta-item">
                                    <strong><?php _e('Status:', 'students-theme'); ?></strong> 
                                    <span class="status-<?php echo esc_attr(strtolower($status[0])); ?>"><?php echo esc_html($status[0]); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </header>

                    <div class="student-content">
                        <div class="student-photo">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', array('class' => 'student-image')); ?>
                            <?php else : ?>
                                <div class="no-photo">
                                    <span class="dashicons dashicons-admin-users"></span>
                                    <p><?php _e('No photo available', 'students-theme'); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="student-info">
                            <div class="student-excerpt">
                                <h3><?php _e('Student Bio', 'students-theme'); ?></h3>
                                <?php the_excerpt(); ?>
                            </div>

                            <div class="student-description">
                                <h3><?php _e('Student Description', 'students-theme'); ?></h3>
                                <?php the_content(); ?>
                            </div>

                            <?php if (!empty($enrolled_subjects)) : ?>
                                <div class="enrolled-subjects">
                                    <h3><?php _e('Enrolled Subjects', 'students-theme'); ?></h3>
                                    <ul class="subjects-list">
                                        <?php foreach ($enrolled_subjects as $subject) : ?>
                                            <li><?php echo esc_html($subject); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <div class="contact-info">
                                <h3><?php _e('Contact Information', 'students-theme'); ?></h3>
                                <ul class="contact-list">
                                    <?php if ($email) : ?>
                                        <li>
                                            <strong><?php _e('Email:', 'students-theme'); ?></strong>
                                            <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                                        </li>
                                    <?php endif; ?>
                                    
                                    <?php if ($phone) : ?>
                                        <li>
                                            <strong><?php _e('Phone:', 'students-theme'); ?></strong>
                                            <a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a>
                                        </li>
                                    <?php endif; ?>
                                    
                                    <?php if ($dob) : ?>
                                        <li>
                                            <strong><?php _e('Date of Birth:', 'students-theme'); ?></strong>
                                            <?php echo esc_html(date('F j, Y', strtotime($dob))); ?>
                                        </li>
                                    <?php endif; ?>
                                    
                                    <?php if ($address) : ?>
                                        <li>
                                            <strong><?php _e('Address:', 'students-theme'); ?></strong>
                                            <?php echo esc_html($address); ?>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <footer class="entry-footer">
                        <div class="student-navigation">
                            <?php
                            $prev_post = get_previous_post(true, '', 'enrolled_subject');
                            $next_post = get_next_post(true, '', 'enrolled_subject');
                            ?>
                            
                            <?php if ($prev_post) : ?>
                                <div class="nav-previous">
                                    <a href="<?php echo get_permalink($prev_post); ?>">
                                        <span class="nav-subtitle"><?php _e('Previous Student', 'students-theme'); ?></span>
                                        <span class="nav-title"><?php echo get_the_title($prev_post); ?></span>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($next_post) : ?>
                                <div class="nav-next">
                                    <a href="<?php echo get_permalink($next_post); ?>">
                                        <span class="nav-subtitle"><?php _e('Next Student', 'students-theme'); ?></span>
                                        <span class="nav-title"><?php echo get_the_title($next_post); ?></span>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="back-to-students">
                            <a href="<?php echo get_post_type_archive_link('student'); ?>" class="button">
                                <?php _e('← Back to All Students', 'students-theme'); ?>
                            </a>
                        </div>
                    </footer>
                </article>
            <?php endwhile; ?>
        </div><!-- .content-area -->
        
        <?php get_sidebar(); ?>
    </div><!-- .container -->
</div><!-- .content-wrapper -->

<style>
.student-single {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.student-meta {
    display: flex;
    gap: 2rem;
    margin: 1rem 0;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
    flex-wrap: wrap;
}

.meta-item {
    font-size: 0.9rem;
}

.student-content {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 2rem;
    margin: 2rem 0;
}

.student-photo {
    text-align: center;
}

.student-image {
    width: 100%;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.no-photo {
    background: #f8f9fa;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    color: #666;
}

.no-photo .dashicons {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.student-info h3 {
    color: #333;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #667eea;
}

.student-excerpt {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #667eea;
}

.subjects-list {
    list-style: none;
    padding: 0;
}

.subjects-list li {
    padding: 0.5rem 1rem;
    margin-bottom: 0.5rem;
    background: #667eea;
    color: white;
    border-radius: 5px;
    display: inline-block;
    margin-right: 0.5rem;
}

.contact-list {
    list-style: none;
    padding: 0;
}

.contact-list li {
    padding: 0.75rem 0;
    border-bottom: 1px solid #e9ecef;
}

.contact-list li:last-child {
    border-bottom: none;
}

.contact-list strong {
    color: #667eea;
    margin-right: 0.5rem;
}

.contact-list a {
    color: #333;
    text-decoration: none;
}

.contact-list a:hover {
    color: #667eea;
}

.student-navigation {
    display: flex;
    justify-content: space-between;
    margin: 2rem 0;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
}

.nav-previous, .nav-next {
    flex: 1;
}

.nav-next {
    text-align: right;
}

.nav-subtitle {
    display: block;
    font-size: 0.8rem;
    color: #666;
    margin-bottom: 0.25rem;
}

.nav-title {
    font-weight: 500;
    color: #333;
}

.back-to-students {
    text-align: center;
    margin-top: 2rem;
}

.button {
    display: inline-block;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 0.75rem 1.5rem;
    text-decoration: none;
    border-radius: 5px;
    transition: transform 0.3s ease;
}

.button:hover {
    transform: translateY(-2px);
    color: white;
}

.status-active {
    background: #d4edda;
    color: #155724;
    padding: 0.25rem 0.5rem;
    border-radius: 3px;
    font-size: 0.8rem;
}

.status-inactive {
    background: #f8d7da;
    color: #721c24;
    padding: 0.25rem 0.5rem;
    border-radius: 3px;
    font-size: 0.8rem;
}

@media (max-width: 768px) {
    .student-content {
        grid-template-columns: 1fr;
    }
    
    .student-meta {
        flex-direction: column;
        gap: 1rem;
    }
    
    .student-navigation {
        flex-direction: column;
        gap: 1rem;
    }
    
    .nav-next {
        text-align: left;
    }
}
</style>

<?php
get_footer();
?>
