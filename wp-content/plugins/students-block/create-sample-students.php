<?php
/**
 * Create Sample Students for Custom Post Type
 * 
 * This script creates sample student posts with all required fields:
 * - Title (Student Name)
 * - Thumbnail (Student Photo)
 * - Excerpt (Short Bio)
 * - Content (Student Description)
 * - Categories (Enrolled Subjects)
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

echo "<h1>Creating Sample Students</h1>";

// Sample student data
$students = array(
    array(
        'title' => 'John Doe',
        'excerpt' => 'A dedicated Computer Science major with a passion for artificial intelligence and machine learning. John is known for his analytical thinking and collaborative approach to problem-solving.',
        'content' => 'John Doe is a third-year Computer Science student who has demonstrated exceptional academic performance throughout his studies. He maintains a 3.8 GPA and has been actively involved in various campus organizations including the Computer Science Club and the Robotics Team. John has completed internships at two major tech companies and is currently working on a research project focused on natural language processing. His goal is to pursue a career in AI research and development.',
        'student_id' => 'STU001',
        'email' => 'john.doe@university.edu',
        'phone' => '(555) 123-4567',
        'dob' => '2002-03-15',
        'address' => '123 University Ave, Campus Town, CA 90210',
        'gpa' => 3.8,
        'enrolled_subjects' => array('Computer Science', 'Mathematics', 'Physics'),
        'status' => 'Active',
        'thumbnail_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop&crop=face'
    ),
    array(
        'title' => 'Sarah Johnson',
        'excerpt' => 'An enthusiastic Biology student with a keen interest in environmental science and conservation. Sarah is passionate about making a positive impact on the environment through scientific research.',
        'content' => 'Sarah Johnson is a second-year Biology major specializing in Environmental Science. She has maintained a 3.9 GPA and is actively involved in environmental conservation efforts on campus. Sarah volunteers at the local wildlife rehabilitation center and has participated in several research expeditions studying local ecosystems. She is a member of the Environmental Science Club and serves as the treasurer for the Biology Students Association. Sarah plans to pursue a career in environmental research and conservation.',
        'student_id' => 'STU002',
        'email' => 'sarah.johnson@university.edu',
        'phone' => '(555) 234-5678',
        'dob' => '2003-07-22',
        'address' => '456 College Blvd, Campus Town, CA 90210',
        'gpa' => 3.9,
        'enrolled_subjects' => array('Biology', 'Environmental Science', 'Chemistry'),
        'status' => 'Active',
        'thumbnail_url' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=400&h=400&fit=crop&crop=face'
    ),
    array(
        'title' => 'Michael Chen',
        'excerpt' => 'A talented Engineering student with expertise in mechanical design and robotics. Michael is known for his innovative projects and leadership in technical organizations.',
        'content' => 'Michael Chen is a fourth-year Mechanical Engineering student with a minor in Robotics. He has maintained a 3.7 GPA and has been recognized for his outstanding academic achievements. Michael has won several engineering competitions and has filed two provisional patents for his innovative designs. He serves as the president of the Engineering Students Society and mentors junior students in the robotics lab. Michael has completed internships at major automotive and aerospace companies and plans to pursue a career in advanced manufacturing and automation.',
        'student_id' => 'STU003',
        'email' => 'michael.chen@university.edu',
        'phone' => '(555) 345-6789',
        'dob' => '2001-11-08',
        'address' => '789 Campus Dr, Campus Town, CA 90210',
        'gpa' => 3.7,
        'enrolled_subjects' => array('Mechanical Engineering', 'Robotics', 'Physics'),
        'status' => 'Active',
        'thumbnail_url' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=400&fit=crop&crop=face'
    ),
    array(
        'title' => 'Emily Rodriguez',
        'excerpt' => 'A creative Psychology major with a focus on cognitive development and child psychology. Emily is passionate about understanding human behavior and helping others through psychological research.',
        'content' => 'Emily Rodriguez is a third-year Psychology major with a concentration in Developmental Psychology. She maintains a 3.6 GPA and has been actively involved in research projects studying child cognitive development. Emily volunteers at the campus counseling center and has completed internships at local schools and mental health facilities. She is a member of the Psychology Honor Society and serves as a peer mentor for incoming psychology students. Emily plans to pursue a graduate degree in Clinical Psychology with a focus on child and adolescent therapy.',
        'student_id' => 'STU004',
        'email' => 'emily.rodriguez@university.edu',
        'phone' => '(555) 456-7890',
        'dob' => '2002-01-30',
        'address' => '321 Student St, Campus Town, CA 90210',
        'gpa' => 3.6,
        'enrolled_subjects' => array('Psychology', 'Sociology', 'Statistics'),
        'status' => 'Active',
        'thumbnail_url' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&h=400&fit=crop&crop=face'
    ),
    array(
        'title' => 'David Thompson',
        'excerpt' => 'A dedicated Business Administration student with a focus on entrepreneurship and marketing. David is known for his leadership skills and innovative business ideas.',
        'content' => 'David Thompson is a fourth-year Business Administration major with a concentration in Entrepreneurship. He has maintained a 3.5 GPA and has been actively involved in various business competitions and startup initiatives. David has launched two successful small businesses during his time at university and has won several entrepreneurship awards. He serves as the president of the Business Students Association and mentors other students interested in starting their own businesses. David has completed internships at major consulting firms and plans to pursue a career in business consulting and entrepreneurship.',
        'student_id' => 'STU005',
        'email' => 'david.thompson@university.edu',
        'phone' => '(555) 567-8901',
        'dob' => '2001-09-12',
        'address' => '654 Business Ave, Campus Town, CA 90210',
        'gpa' => 3.5,
        'enrolled_subjects' => array('Business Administration', 'Marketing', 'Economics'),
        'status' => 'Active',
        'thumbnail_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=400&fit=crop&crop=face'
    )
);

// Function to download and attach image
function download_and_attach_image($image_url, $post_id, $title) {
    // Get the upload directory
    $upload_dir = wp_upload_dir();
    
    // Generate a unique filename
    $filename = sanitize_title($title) . '-' . time() . '.jpg';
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
        'post_title' => $title . ' Photo',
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

// Create students
$created_count = 0;
foreach ($students as $student_data) {
    // Check if student already exists
    $existing_post = get_page_by_title($student_data['title'], OBJECT, 'student');
    if ($existing_post) {
        echo "<p style='color: orange;'>Student '{$student_data['title']}' already exists. Skipping...</p>";
        continue;
    }
    
    // Create the post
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
        echo "<p style='color: red;'>Error creating student '{$student_data['title']}': " . $post_id->get_error_message() . "</p>";
        continue;
    }
    
    // Add custom meta fields
    update_post_meta($post_id, '_student_id', $student_data['student_id']);
    update_post_meta($post_id, '_student_email', $student_data['email']);
    update_post_meta($post_id, '_student_phone', $student_data['phone']);
    update_post_meta($post_id, '_student_dob', $student_data['dob']);
    update_post_meta($post_id, '_student_address', $student_data['address']);
    update_post_meta($post_id, '_student_gpa', $student_data['gpa']);
    
    // Add enrolled subjects
    if (!empty($student_data['enrolled_subjects'])) {
        wp_set_object_terms($post_id, $student_data['enrolled_subjects'], 'enrolled_subject');
    }
    
    // Add student status
    if (!empty($student_data['status'])) {
        wp_set_object_terms($post_id, $student_data['status'], 'student_status');
    }
    
    // Download and attach thumbnail
    if (!empty($student_data['thumbnail_url'])) {
        $image_result = download_and_attach_image($student_data['thumbnail_url'], $post_id, $student_data['title']);
        if ($image_result) {
            echo "<p style='color: green;'>✓ Created student '{$student_data['title']}' with photo</p>";
        } else {
            echo "<p style='color: orange;'>Created student '{$student_data['title']}' but failed to attach photo</p>";
        }
    } else {
        echo "<p style='color: green;'>✓ Created student '{$student_data['title']}'</p>";
    }
    
    $created_count++;
}

echo "<h2>Summary</h2>";
echo "<p>Successfully created $created_count new students.</p>";

// Display created students
echo "<h2>Created Students:</h2>";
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
    echo "<p>No students found.</p>";
}

echo "<h2>Next Steps</h2>";
echo "<p>1. Go to <a href='" . admin_url('edit.php?post_type=student') . "'>Students admin page</a> to view all students</p>";
echo "<p>2. Visit <a href='" . home_url('/student/') . "'>Students archive page</a> to see the public view</p>";
echo "<p>3. Use the Students Display block in your posts/pages to showcase students</p>";
?>
