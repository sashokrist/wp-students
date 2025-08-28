<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package Students_Theme
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function students_theme_body_classes($classes) {
    // Adds a class of hfeed to non-singular pages.
    if (!is_singular()) {
        $classes[] = 'hfeed';
    }

    // Adds a class of no-sidebar when there is no sidebar present.
    if (!is_active_sidebar('sidebar-1')) {
        $classes[] = 'no-sidebar';
    }

    return $classes;
}
add_filter('body_class', 'students_theme_body_classes');

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function students_theme_pingback_header() {
    if (is_singular() && pings_open()) {
        printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
    }
}
add_action('wp_head', 'students_theme_pingback_header');

/**
 * Custom excerpt length
 */
function students_theme_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'students_theme_excerpt_length');

/**
 * Custom excerpt more
 */
function students_theme_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'students_theme_excerpt_more');

/**
 * Add custom image sizes
 */
function students_theme_image_sizes() {
    add_image_size('student-thumbnail', 300, 300, true);
    add_image_size('course-thumbnail', 400, 250, true);
}
add_action('after_setup_theme', 'students_theme_image_sizes');

/**
 * Customize the main query for students and courses
 */
function students_theme_custom_query($query) {
    if (!is_admin() && $query->is_main_query()) {
        if (is_post_type_archive('students')) {
            $query->set('posts_per_page', 12);
            $query->set('orderby', 'title');
            $query->set('order', 'ASC');
        }
        
        if (is_post_type_archive('courses')) {
            $query->set('posts_per_page', 9);
            $query->set('orderby', 'title');
            $query->set('order', 'ASC');
        }
    }
}
add_action('pre_get_posts', 'students_theme_custom_query');

/**
 * Add custom meta to student posts
 */
function students_theme_student_meta() {
    if (is_singular('students')) {
        $student_id = get_post_meta(get_the_ID(), '_student_id', true);
        $email = get_post_meta(get_the_ID(), '_student_email', true);
        $phone = get_post_meta(get_the_ID(), '_student_phone', true);
        $status = get_post_meta(get_the_ID(), '_student_status', true);
        
        if ($student_id || $email || $phone || $status) {
            echo '<div class="student-meta">';
            echo '<h3>' . __('Student Information', 'students-theme') . '</h3>';
            echo '<ul>';
            if ($student_id) {
                echo '<li><strong>' . __('Student ID:', 'students-theme') . '</strong> ' . esc_html($student_id) . '</li>';
            }
            if ($email) {
                echo '<li><strong>' . __('Email:', 'students-theme') . '</strong> <a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a></li>';
            }
            if ($phone) {
                echo '<li><strong>' . __('Phone:', 'students-theme') . '</strong> <a href="tel:' . esc_attr($phone) . '">' . esc_html($phone) . '</a></li>';
            }
            if ($status) {
                echo '<li><strong>' . __('Status:', 'students-theme') . '</strong> <span class="status-' . esc_attr($status) . '">' . esc_html(ucfirst($status)) . '</span></li>';
            }
            echo '</ul>';
            echo '</div>';
        }
    }
}
add_action('wp_footer', 'students_theme_student_meta');

/**
 * Add custom CSS for student meta
 */
function students_theme_student_meta_css() {
    if (is_singular('students')) {
        echo '<style>
        .student-meta {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 2rem 0;
            border-left: 4px solid #667eea;
        }
        .student-meta h3 {
            margin-bottom: 1rem;
            color: #333;
        }
        .student-meta ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .student-meta li {
            margin-bottom: 0.5rem;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e9ecef;
        }
        .student-meta li:last-child {
            border-bottom: none;
        }
        .student-meta strong {
            color: #667eea;
            margin-right: 0.5rem;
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
        </style>';
    }
}
add_action('wp_head', 'students_theme_student_meta_css');
