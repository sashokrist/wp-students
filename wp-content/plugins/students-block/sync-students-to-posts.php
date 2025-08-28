<?php
/**
 * Sync Students from Custom Database Table to Custom Post Type
 * 
 * This script syncs students from the wp_students table to the 'student' custom post type
 * so they appear in the WordPress admin under Students.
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

echo "<h1>Syncing Students from Database to Custom Post Type</h1>";

global $wpdb;

// Get all students from the custom database table
$students = $wpdb->get_results("
    SELECT * FROM {$wpdb->prefix}students 
    ORDER BY first_name, last_name
");

if (empty($students)) {
    echo "<p style='color: red;'>No students found in the custom database table.</p>";
    exit;
}

echo "<p>Found " . count($students) . " students in the database.</p>";

$synced_count = 0;
$updated_count = 0;
$errors = array();

foreach ($students as $student) {
    $full_name = trim($student->first_name . ' ' . $student->last_name);
    
    // Check if a student post already exists with this name
    $existing_post = get_page_by_title($full_name, OBJECT, 'student');
    
    // Create student data for the post
    $student_data = array(
        'title' => $full_name,
        'excerpt' => $student->bio ?: "Student ID: {$student->student_id}",
        'content' => $student->bio ?: "This is {$full_name}, a student with ID {$student->student_id}.",
        'student_id' => $student->student_id,
        'email' => $student->email,
        'phone' => $student->phone,
        'dob' => $student->date_of_birth,
        'address' => $student->address,
        'gpa' => $student->gpa ?: 0.0,
        'status' => $student->status ?: 'Active'
    );
    
    if ($existing_post) {
        // Update existing post
        $post_data = array(
            'ID' => $existing_post->ID,
            'post_title' => $student_data['title'],
            'post_content' => $student_data['content'],
            'post_excerpt' => $student_data['excerpt'],
            'post_status' => 'publish',
            'post_type' => 'student'
        );
        
        $post_id = wp_update_post($post_data);
        
        if (is_wp_error($post_id)) {
            $errors[] = "Error updating student '{$full_name}': " . $post_id->get_error_message();
            continue;
        }
        
        $updated_count++;
        echo "<p style='color: blue;'>✓ Updated student '{$full_name}'</p>";
    } else {
        // Create new post
        $post_data = array(
            'post_title' => $student_data['title'],
            'post_content' => $student_data['content'],
            'post_excerpt' => $student_data['excerpt'],
            'post_status' => 'publish',
            'post_type' => 'student',
            'post_author' => 1
        );
        
        $post_id = wp_insert_post($post_data);
        
        if (is_wp_error($post_id)) {
            $errors[] = "Error creating student '{$full_name}': " . $post_id->get_error_message();
            continue;
        }
        
        $synced_count++;
        echo "<p style='color: green;'>✓ Created student '{$full_name}'</p>";
    }
    
    // Add custom meta fields
    update_post_meta($post_id, '_student_id', $student_data['student_id']);
    update_post_meta($post_id, '_student_email', $student_data['email']);
    update_post_meta($post_id, '_student_phone', $student_data['phone']);
    update_post_meta($post_id, '_student_dob', $student_data['dob']);
    update_post_meta($post_id, '_student_address', $student_data['address']);
    update_post_meta($post_id, '_student_gpa', $student_data['gpa']);
    
    // Add student status
    wp_set_object_terms($post_id, $student_data['status'], 'student_status');
    
    // Get enrolled courses for this student
    $enrolled_courses = $wpdb->get_results($wpdb->prepare("
        SELECT c.course_name 
        FROM {$wpdb->prefix}enrollments e
        JOIN {$wpdb->prefix}courses c ON e.course_id = c.id
        WHERE e.student_id = %d
    ", $student->id));
    
    if (!empty($enrolled_courses)) {
        $course_names = array();
        foreach ($enrolled_courses as $course) {
            $course_names[] = $course->course_name;
        }
        
        // Add enrolled subjects
        wp_set_object_terms($post_id, $course_names, 'enrolled_subject');
        
        echo "<p style='color: gray;'>  - Enrolled in: " . implode(', ', $course_names) . "</p>";
    }
}

echo "<h2>Sync Summary</h2>";
echo "<p><strong>New students created:</strong> $synced_count</p>";
echo "<p><strong>Existing students updated:</strong> $updated_count</p>";

if (!empty($errors)) {
    echo "<h3>Errors:</h3>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li style='color: red;'>$error</li>";
    }
    echo "</ul>";
}

// Display all students in the custom post type
echo "<h2>All Students in Custom Post Type:</h2>";
$args = array(
    'post_type' => 'student',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => 'title',
    'order' => 'ASC'
);

$students_query = new WP_Query($args);

if ($students_query->have_posts()) {
    echo "<ul>";
    while ($students_query->have_posts()) {
        $students_query->the_post();
        $student_id = get_post_meta(get_the_ID(), '_student_id', true);
        $gpa = get_post_meta(get_the_ID(), '_student_gpa', true);
        $enrolled_subjects = wp_get_post_terms(get_the_ID(), 'enrolled_subject', array('fields' => 'names'));
        $status = wp_get_post_terms(get_the_ID(), 'student_status', array('fields' => 'names'));
        
        echo "<li><strong>" . get_the_title() . "</strong> (ID: $student_id, GPA: $gpa)";
        if (!empty($enrolled_subjects)) {
            echo " - Subjects: " . implode(', ', $enrolled_subjects);
        }
        if (!empty($status)) {
            echo " - Status: " . implode(', ', $status);
        }
        echo "</li>";
    }
    echo "</ul>";
    wp_reset_postdata();
} else {
    echo "<p>No students found in custom post type.</p>";
}

echo "<h2>Next Steps</h2>";
echo "<p>1. Go to <a href='" . admin_url('edit.php?post_type=student') . "'>Students admin page</a> to view all students</p>";
echo "<p>2. Visit <a href='" . home_url('/student/') . "'>Students archive page</a> to see the public view</p>";
echo "<p>3. The students should now appear in both the Gutenberg block and the WordPress admin</p>";
?>
