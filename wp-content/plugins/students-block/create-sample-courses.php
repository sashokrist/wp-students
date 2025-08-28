<?php
/**
 * Create Sample Courses for Custom Post Type
 * 
 * This script creates sample course posts with all required fields:
 * - Title (Course Name)
 * - Thumbnail (Course Image)
 * - Excerpt (Short Description)
 * - Content (Course Description)
 * - Categories (Course Categories)
 * - Custom Meta Fields
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';
require_once '../../../wp-admin/includes/image.php';
require_once '../../../wp-admin/includes/file.php';
require_once '../../../wp-admin/includes/media.php';

// Ensure we're running this in the right context
if (!defined('ABSPATH')) {
    define('ABSPATH', dirname(__FILE__) . '/../../../');
}

echo "<h1>Creating Sample Courses</h1>";

// Sample course data
$courses = array(
    array(
        'title' => 'Introduction to Computer Science',
        'excerpt' => 'A comprehensive introduction to computer science fundamentals, programming concepts, and problem-solving techniques.',
        'content' => 'This course provides students with a solid foundation in computer science principles. Students will learn about algorithms, data structures, programming paradigms, and software development methodologies. The course includes hands-on programming exercises and projects to reinforce theoretical concepts.',
        'course_code' => 'CS101',
        'credits' => 3,
        'instructor' => 'Dr. Sarah Johnson',
        'duration' => 16,
        'prerequisites' => 'None',
        'max_students' => 30,
        'category' => 'Computer Science',
        'level' => 'Beginner',
        'thumbnail_url' => 'https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?w=400&h=300&fit=crop'
    ),
    array(
        'title' => 'Advanced Mathematics',
        'excerpt' => 'Advanced mathematical concepts including calculus, linear algebra, and mathematical analysis.',
        'content' => 'This advanced mathematics course covers complex mathematical concepts essential for engineering and scientific applications. Topics include multivariable calculus, linear algebra, differential equations, and mathematical analysis. Students will develop strong analytical and problem-solving skills.',
        'course_code' => 'MATH201',
        'credits' => 4,
        'instructor' => 'Prof. Michael Chen',
        'duration' => 16,
        'prerequisites' => 'Calculus I, Linear Algebra',
        'max_students' => 25,
        'category' => 'Mathematics',
        'level' => 'Advanced',
        'thumbnail_url' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=400&h=300&fit=crop'
    ),
    array(
        'title' => 'Business Management Principles',
        'excerpt' => 'Core business management concepts, organizational behavior, and strategic planning.',
        'content' => 'This course introduces students to fundamental business management principles and practices. Students will learn about organizational behavior, strategic planning, leadership, and business operations. The course includes case studies and real-world business scenarios.',
        'course_code' => 'BUS101',
        'credits' => 3,
        'instructor' => 'Dr. Emily Rodriguez',
        'duration' => 14,
        'prerequisites' => 'None',
        'max_students' => 35,
        'category' => 'Business Administration',
        'level' => 'Beginner',
        'thumbnail_url' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=400&h=300&fit=crop'
    ),
    array(
        'title' => 'Environmental Science',
        'excerpt' => 'Study of environmental systems, sustainability, and human impact on the environment.',
        'content' => 'This course explores environmental science principles and their applications to real-world environmental challenges. Students will study ecosystems, climate change, sustainability, and environmental policy. The course includes field trips and laboratory work.',
        'course_code' => 'ENV101',
        'credits' => 4,
        'instructor' => 'Prof. David Thompson',
        'duration' => 16,
        'prerequisites' => 'Biology I',
        'max_students' => 28,
        'category' => 'Environmental Science',
        'level' => 'Intermediate',
        'thumbnail_url' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=400&h=300&fit=crop'
    ),
    array(
        'title' => 'Psychology Fundamentals',
        'excerpt' => 'Introduction to psychological principles, human behavior, and mental processes.',
        'content' => 'This course provides a comprehensive introduction to psychology, covering major theoretical perspectives and research methods. Students will explore cognitive psychology, developmental psychology, social psychology, and abnormal psychology.',
        'course_code' => 'PSY101',
        'credits' => 3,
        'instructor' => 'Dr. Lisa Wang',
        'duration' => 15,
        'prerequisites' => 'None',
        'max_students' => 40,
        'category' => 'Psychology',
        'level' => 'Beginner',
        'thumbnail_url' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=300&fit=crop'
    ),
    array(
        'title' => 'Mechanical Engineering Design',
        'excerpt' => 'Principles of mechanical design, CAD modeling, and engineering analysis.',
        'content' => 'This course covers mechanical engineering design principles and practices. Students will learn CAD modeling, engineering analysis, material selection, and design optimization. The course includes hands-on design projects and laboratory work.',
        'course_code' => 'MECH301',
        'credits' => 4,
        'instructor' => 'Prof. Robert Kim',
        'duration' => 16,
        'prerequisites' => 'Engineering Mechanics, Materials Science',
        'max_students' => 22,
        'category' => 'Mechanical Engineering',
        'level' => 'Advanced',
        'thumbnail_url' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=400&h=300&fit=crop'
    )
);

// Function to download and attach image
function download_and_attach_course_image($image_url, $post_id, $title) {
    // Get the upload directory
    $upload_dir = wp_upload_dir();
    
    // Generate a unique filename
    $filename = sanitize_title($title) . '-course-' . time() . '.jpg';
    $file_path = $upload_dir['path'] . '/' . $filename;
    
    // Download the image
    $image_data = file_get_contents($image_url);
    if ($image_data === false) {
        echo "<p style='color: red;'>Failed to download image for $title</p>";
        return false;
    }
    
    // Save the image
    file_put_contents($file_path, $image_data);
    
    // Prepare file array for WordPress
    $file = array(
        'name' => $filename,
        'type' => 'image/jpeg',
        'tmp_name' => $file_path,
        'error' => 0,
        'size' => filesize($file_path)
    );
    
    // Move the file to the uploads directory
    $overrides = array('test_form' => false);
    $file_data = wp_handle_sideload($file, $overrides);
    
    if (isset($file_data['error'])) {
        echo "<p style='color: red;'>Error uploading image for $title: " . $file_data['error'] . "</p>";
        return false;
    }
    
    // Attach the image to the post
    $attachment = array(
        'post_mime_type' => $file_data['type'],
        'post_title' => $title . ' Course Image',
        'post_content' => '',
        'post_status' => 'inherit'
    );
    
    $attach_id = wp_insert_attachment($attachment, $file_data['file'], $post_id);
    
    // Generate attachment metadata
    require_once(ABSPATH . 'wp-admin/includes/image.php');
    $attach_data = wp_generate_attachment_metadata($attach_id, $file_data['file']);
    wp_update_attachment_metadata($attach_id, $attach_data);
    
    // Set as featured image
    set_post_thumbnail($post_id, $attach_id);
    
    return true;
}

// Create courses
$created_count = 0;
foreach ($courses as $course_data) {
    // Check if course already exists
    $existing_post = get_page_by_title($course_data['title'], OBJECT, 'course');
    if ($existing_post) {
        echo "<p style='color: orange;'>Course '{$course_data['title']}' already exists. Skipping...</p>";
        continue;
    }
    
    // Create the post
    $post_data = array(
        'post_title' => $course_data['title'],
        'post_content' => $course_data['content'],
        'post_excerpt' => $course_data['excerpt'],
        'post_status' => 'publish',
        'post_type' => 'course',
        'post_author' => 1
    );
    
    $post_id = wp_insert_post($post_data);
    
    if (is_wp_error($post_id)) {
        echo "<p style='color: red;'>Error creating course '{$course_data['title']}': " . $post_id->get_error_message() . "</p>";
        continue;
    }
    
    // Add custom meta fields
    update_post_meta($post_id, '_course_code', $course_data['course_code']);
    update_post_meta($post_id, '_course_credits', $course_data['credits']);
    update_post_meta($post_id, '_course_instructor', $course_data['instructor']);
    update_post_meta($post_id, '_course_duration', $course_data['duration']);
    update_post_meta($post_id, '_course_prerequisites', $course_data['prerequisites']);
    update_post_meta($post_id, '_course_max_students', $course_data['max_students']);
    
    // Add course category
    if (!empty($course_data['category'])) {
        wp_set_object_terms($post_id, $course_data['category'], 'course_category');
    }
    
    // Add course level
    if (!empty($course_data['level'])) {
        wp_set_object_terms($post_id, $course_data['level'], 'course_level');
    }
    
    // Download and attach thumbnail
    if (!empty($course_data['thumbnail_url'])) {
        $image_result = download_and_attach_course_image($course_data['thumbnail_url'], $post_id, $course_data['title']);
        if ($image_result) {
            echo "<p style='color: green;'>✓ Created course '{$course_data['title']}' with image</p>";
        } else {
            echo "<p style='color: orange;'>Created course '{$course_data['title']}' but failed to attach image</p>";
        }
    } else {
        echo "<p style='color: green;'>✓ Created course '{$course_data['title']}'</p>";
    }
    
    $created_count++;
}

echo "<h2>Summary</h2>";
echo "<p>Successfully created $created_count new courses.</p>";

// Display created courses
echo "<h2>Created Courses:</h2>";
$args = array(
    'post_type' => 'course',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => 'title',
    'order' => 'ASC'
);

$courses_query = new WP_Query($args);

if ($courses_query->have_posts()) {
    echo "<ul>";
    while ($courses_query->have_posts()) {
        $courses_query->the_post();
        $course_code = get_post_meta(get_the_ID(), '_course_code', true);
        $credits = get_post_meta(get_the_ID(), '_course_credits', true);
        $instructor = get_post_meta(get_the_ID(), '_course_instructor', true);
        $categories = wp_get_post_terms(get_the_ID(), 'course_category', array('fields' => 'names'));
        $levels = wp_get_post_terms(get_the_ID(), 'course_level', array('fields' => 'names'));
        
        echo "<li><strong>" . get_the_title() . "</strong> (Code: $course_code, Credits: $credits)";
        if (!empty($instructor)) {
            echo " - Instructor: $instructor";
        }
        if (!empty($categories)) {
            echo " - Category: " . implode(', ', $categories);
        }
        if (!empty($levels)) {
            echo " - Level: " . implode(', ', $levels);
        }
        echo "</li>";
    }
    echo "</ul>";
    wp_reset_postdata();
} else {
    echo "<p>No courses found.</p>";
}

echo "<h2>Next Steps</h2>";
echo "<p>1. Go to <a href='" . admin_url('edit.php?post_type=course') . "'>Courses admin page</a> to view all courses</p>";
echo "<p>2. Visit <a href='" . home_url('/course/') . "'>Courses archive page</a> to see the public view</p>";
echo "<p>3. You can now manage courses through the WordPress admin interface</p>";
?>
