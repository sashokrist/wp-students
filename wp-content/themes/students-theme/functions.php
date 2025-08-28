<?php
/**
 * Students Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Students_Theme
 */

if (!defined('_S_VERSION')) {
    // Replace the version number of the theme on each release.
    define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function students_theme_setup() {
    /*
     * Make theme available for translation.
     * Translations can be filed in the /languages/ directory.
     */
    load_theme_textdomain('students-theme', get_template_directory() . '/languages');

    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    /*
     * Let WordPress manage the document title.
     * By adding theme support, we declare that this theme does not use a
     * hard-coded <title> tag in the document head, and expect WordPress to
     * provide it for us.
     */
    add_theme_support('title-tag');

    /*
     * Enable support for Post Thumbnails on posts and pages.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');

    // This theme uses wp_nav_menu() in two locations.
    register_nav_menus(
        array(
            'menu-1' => esc_html__('Primary', 'students-theme'),
            'footer-menu' => esc_html__('Footer Menu', 'students-theme'),
        )
    );

    /*
     * Switch default core markup for search form, comment form, and comments
     * to output valid HTML5.
     */
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // Set up the WordPress core custom background feature.
    add_theme_support(
        'custom-background',
        apply_filters(
            'students_theme_custom_background_args',
            array(
                'default-color' => 'ffffff',
                'default-image' => '',
            )
        )
    );

    // Add theme support for selective refresh for widgets.
    add_theme_support('customize-selective-refresh-widgets');

    /**
     * Add support for core custom logo.
     *
     * @link https://codex.wordpress.org/Theme_Logo
     */
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 250,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        )
    );
}
add_action('after_setup_theme', 'students_theme_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function students_theme_content_width() {
    $GLOBALS['content_width'] = apply_filters('students_theme_content_width', 640);
}
add_action('after_setup_theme', 'students_theme_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function students_theme_widgets_init() {
    // Sidebar registration removed - no longer needed
}
add_action('widgets_init', 'students_theme_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function students_theme_scripts() {
    wp_enqueue_style('students-theme-style', get_stylesheet_uri(), array(), _S_VERSION);
    wp_style_add_data('students-theme-style', 'rtl', 'replace');

    wp_enqueue_script('students-theme-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'students_theme_scripts');

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Fallback menu function
 */
function students_theme_fallback_menu() {
    $current_url = $_SERVER['REQUEST_URI'];
    $student_url = home_url('/student/');
    $course_url = home_url('/course/');
    $contact_url = home_url('/contact/');
    
    echo '<ul class="nav-menu">';
    
    // Students link (now the home page)
    $student_class = ($current_url == '/' || strpos($current_url, '/student') !== false) ? ' class="current_page_item"' : '';
    echo '<li' . $student_class . '><a href="' . esc_url($student_url) . '">' . esc_html__('Students', 'students-theme') . '</a></li>';
    
    // Courses link
    $course_class = (strpos($current_url, '/course') !== false) ? ' class="current_page_item"' : '';
    echo '<li' . $course_class . '><a href="' . esc_url($course_url) . '">' . esc_html__('Courses', 'students-theme') . '</a></li>';
    
    // Contact link
    $contact_class = (strpos($current_url, '/contact') !== false) ? ' class="current_page_item"' : '';
    echo '<li' . $contact_class . '><a href="' . esc_url($contact_url) . '">' . esc_html__('Contact', 'students-theme') . '</a></li>';
    
    echo '</ul>';
}

/**
 * Note: Custom post types for students and courses are now handled by the Students Block plugin
 * This prevents duplicate menu items in the WordPress admin.
 * 
 * The plugin registers:
 * - 'student' post type (singular)
 * - 'course' post type (singular)
 * 
 * These provide all the functionality needed for managing students and courses.
 */

/**
 * Note: Student meta boxes and functionality are now handled by the Students Block plugin
 * This prevents duplicate functionality and ensures consistency.
 * 
 * The plugin provides:
 * - Student meta boxes with all necessary fields
 * - Course meta boxes with course-specific information
 * - Proper data validation and sanitization
 * - Integration with the Gutenberg block system
 */

/**
 * Get the current template file name
 */
function students_theme_get_template_file() {
    global $template;
    
    if (is_404()) {
        return '404.php';
    } elseif (is_search()) {
        return 'search.php';
    } elseif (is_home()) {
        return 'home.php';
    } elseif (is_front_page()) {
        return 'front-page.php';
    } elseif (is_page()) {
        return 'page.php';
               } elseif (is_single()) {
               if (get_post_type() === 'student') {
                   return 'single-student.php';
               } elseif (get_post_type() === 'course') {
                   return 'single-course.php';
               } elseif (get_post_type() === 'courses') {
                   return 'single-courses.php';
               } else {
                   return 'single.php';
               }
               } elseif (is_archive()) {
               if (get_post_type() === 'student') {
                   return 'archive-student.php';
               } elseif (get_post_type() === 'course') {
                   return 'archive-course.php';
               } elseif (get_post_type() === 'courses') {
                   return 'archive-courses.php';
               } else {
                   return 'archive.php';
               }
    } elseif (is_category()) {
        return 'category.php';
    } elseif (is_tag()) {
        return 'tag.php';
    } elseif (is_author()) {
        return 'author.php';
    } elseif (is_date()) {
        return 'date.php';
    } elseif (is_tax()) {
        return 'taxonomy.php';
    } else {
        return 'index.php';
    }
}

/**
 * Redirect home page to students page
 */
function students_theme_redirect_home_to_students() {
    if (is_home() || is_front_page()) {
        wp_redirect(home_url('/student/'));
        exit;
    }
}
add_action('template_redirect', 'students_theme_redirect_home_to_students');

/**
 * Debug ACF fields on page load
 */
function students_theme_debug_acf_fields() {
    if (is_page('students')) {
        $page_id = get_the_ID();
        $show_header = get_field('show_header', $page_id);
        $show_footer = get_field('show_footer', $page_id);
        
        // Log to error log
        error_log("ACF Debug - Page ID: $page_id, Header: " . ($show_header ? $show_header : 'not set') . ", Footer: " . ($show_footer ? $show_footer : 'not set'));
        
        // Add debug comment to page
        echo "<!-- ACF Debug: Page ID=$page_id, Header=" . ($show_header ? $show_header : 'not set') . ", Footer=" . ($show_footer ? $show_footer : 'not set') . " -->";
    }
}
add_action('wp_head', 'students_theme_debug_acf_fields');

/**
 * Debug ACF field saving
 */
function students_theme_debug_acf_save($post_id) {
    if (get_post_type($post_id) === 'page' && get_post_field('post_name', $post_id) === 'students') {
        $show_header = get_field('show_header', $post_id);
        $show_footer = get_field('show_footer', $post_id);
        
        error_log("ACF Save Debug - Page ID: $post_id, Header: " . ($show_header ? $show_header : 'not set') . ", Footer: " . ($show_footer ? $show_footer : 'not set'));
        
        // Also log raw meta values
        $raw_header = get_post_meta($post_id, 'show_header', true);
        $raw_footer = get_post_meta($post_id, 'show_footer', true);
        error_log("ACF Save Debug - Raw Meta - Header: " . ($raw_header ? $raw_header : 'not set') . ", Footer: " . ($raw_footer ? $raw_footer : 'not set'));
    }
}
add_action('acf/save_post', 'students_theme_debug_acf_save', 20);
