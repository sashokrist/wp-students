<?php
/**
 * Force Update Student Images Script
 * 
 * This script forces updates all student featured images with luxury car images
 * to match the design shown in the reference image, even if they already have images.
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';
require_once '../../../wp-admin/includes/image.php';
require_once '../../../wp-admin/includes/file.php';
require_once '../../../wp-admin/includes/media.php';

echo "<h1>Force Updating Student Images with Luxury Cars</h1>";

global $wpdb;

// Luxury car images from Unsplash
$luxury_cars = array(
    'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=400&h=300&fit=crop', // BMW X5
    'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=400&h=300&fit=crop', // Mercedes-Benz
    'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?w=400&h=300&fit=crop', // Mercedes-AMG GT
    'https://images.unsplash.com/photo-1618843479618-39b4f0a1130a?w=400&h=300&fit=crop', // Another Mercedes-AMG GT
    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=400&h=300&fit=crop', // Chevrolet Corvette
    'https://images.unsplash.com/photo-1614200187524-dc4b892acf16?w=400&h=300&fit=crop', // Porsche 911
    'https://images.unsplash.com/photo-1614200187524-dc4b892acf16?w=400&h=300&fit=crop', // Another Porsche
    'https://images.unsplash.com/photo-1618843479618-39b4f0a1130a?w=400&h=300&fit=crop', // Another luxury car
    'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=400&h=300&fit=crop', // Another BMW
    'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?w=400&h=300&fit=crop'  // Another Mercedes
);

// Get all student posts
$students = get_posts(array(
    'post_type' => 'student',
    'numberposts' => -1,
    'post_status' => 'publish'
));

echo "<p>Found " . count($students) . " student posts to update.</p>";

$updated_count = 0;
$car_index = 0;

foreach ($students as $student) {
    echo "<h3>Processing: {$student->post_title}</h3>";
    
    // Check if student already has a featured image and remove it
    $current_thumbnail_id = get_post_thumbnail_id($student->ID);
    
    if ($current_thumbnail_id) {
        echo "<p style='color: orange;'>⚠ Removing existing featured image...</p>";
        delete_post_thumbnail($student->ID);
        
        // Optionally delete the attachment file
        wp_delete_attachment($current_thumbnail_id, true);
    }
    
    // Get car image URL
    $car_url = $luxury_cars[$car_index % count($luxury_cars)];
    
    echo "<p>Downloading car image: {$car_url}</p>";
    
    // Download and attach the image
    $attachment_id = download_and_attach_student_image($car_url, $student->ID, $student->post_title);
    
    if ($attachment_id) {
        // Set as featured image
        $result = set_post_thumbnail($student->ID, $attachment_id);
        
        if ($result) {
            echo "<p style='color: green;'>✓ Successfully updated {$student->post_title} with luxury car image</p>";
            $updated_count++;
        } else {
            echo "<p style='color: red;'>✗ Failed to set featured image for {$student->post_title}</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Failed to download image for {$student->post_title}</p>";
    }
    
    $car_index++;
    
    // Add a small delay to be respectful to the image server
    sleep(1);
}

echo "<h2>Summary</h2>";
echo "<p style='color: green;'><strong>Successfully updated $updated_count students with luxury car images!</strong></p>";

if ($updated_count > 0) {
    echo "<p><a href='" . home_url('/student/') . "' target='_blank'>View Updated Students Page</a></p>";
}

/**
 * Download and attach an image to a student post
 */
function download_and_attach_student_image($image_url, $post_id, $student_name) {
    // Download the image
    $tmp = download_url($image_url);
    
    if (is_wp_error($tmp)) {
        echo "<p style='color: red;'>Failed to download image: " . $tmp->get_error_message() . "</p>";
        return false;
    }
    
    // Prepare file array for wp_handle_sideload
    $file_array = array(
        'name' => 'luxury-car-' . sanitize_title($student_name) . '.jpg',
        'tmp_name' => $tmp
    );
    
    // Move the temporary file into the uploads directory
    $file = wp_handle_sideload($file_array, array('test_form' => false));
    
    if (isset($file['error'])) {
        echo "<p style='color: red;'>Error uploading file: " . $file['error'] . "</p>";
        @unlink($tmp);
        return false;
    }
    
    // Prepare the attachment data
    $attachment = array(
        'post_mime_type' => $file['type'],
        'post_title' => 'Luxury Car for ' . $student_name,
        'post_content' => 'Luxury car image for student ' . $student_name,
        'post_status' => 'inherit'
    );
    
    // Insert the attachment
    $attachment_id = wp_insert_attachment($attachment, $file['file'], $post_id);
    
    if (is_wp_error($attachment_id)) {
        echo "<p style='color: red;'>Failed to create attachment: " . $attachment_id->get_error_message() . "</p>";
        return false;
    }
    
    // Generate attachment metadata
    $attachment_data = wp_generate_attachment_metadata($attachment_id, $file['file']);
    wp_update_attachment_metadata($attachment_id, $attachment_data);
    
    return $attachment_id;
}

echo "<h2>Next Steps</h2>";
echo "<p>1. <a href='" . home_url('/student/') . "' target='_blank'>Visit Students Page</a></p>";
echo "<p>2. <a href='" . admin_url('edit.php?post_type=student') . "' target='_blank'>Check Students Admin</a></p>";
echo "<p>3. <a href='" . admin_url() . "' target='_blank'>Go to WordPress Admin</a></p>";
?>
