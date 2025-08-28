<?php
/**
 * Cleanup Old Post Types Script
 * 
 * This script checks for and cleans up any references to the old post types
 * that were removed from the theme to fix the "Invalid post type" error.
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Cleaning Up Old Post Types</h1>";

global $wpdb;

// Check for posts with old post types
$old_post_types = array('students', 'courses');

foreach ($old_post_types as $post_type) {
    echo "<h2>Checking for '$post_type' post type</h2>";
    
    // Check if post type exists
    if (post_type_exists($post_type)) {
        echo "<p style='color: red;'>✗ Post type '$post_type' still exists!</p>";
    } else {
        echo "<p style='color: green;'>✓ Post type '$post_type' does not exist (good)</p>";
    }
    
    // Check for posts with this post type
    $posts = $wpdb->get_results($wpdb->prepare("
        SELECT ID, post_title, post_type, post_status 
        FROM {$wpdb->posts} 
        WHERE post_type = %s
    ", $post_type));
    
    if (!empty($posts)) {
        echo "<p style='color: orange;'>Found " . count($posts) . " posts with post type '$post_type':</p>";
        echo "<ul>";
        foreach ($posts as $post) {
            echo "<li><strong>{$post->post_title}</strong> (ID: {$post->ID}, Status: {$post->post_status})</li>";
        }
        echo "</ul>";
        
        // Ask if user wants to convert these posts
        echo "<p style='color: blue;'>These posts need to be converted to the new post types.</p>";
        
        // Convert posts to new post types
        $new_post_type = rtrim($post_type, 's'); // Remove 's' to get singular form
        
        if (post_type_exists($new_post_type)) {
            echo "<p>Converting posts from '$post_type' to '$new_post_type'...</p>";
            
            $converted_count = 0;
            foreach ($posts as $post) {
                $result = $wpdb->update(
                    $wpdb->posts,
                    array('post_type' => $new_post_type),
                    array('ID' => $post->ID),
                    array('%s'),
                    array('%d')
                );
                
                if ($result !== false) {
                    $converted_count++;
                    echo "<p style='color: green;'>✓ Converted: {$post->post_title}</p>";
                } else {
                    echo "<p style='color: red;'>✗ Failed to convert: {$post->post_title}</p>";
                }
            }
            
            echo "<p style='color: green;'><strong>Successfully converted $converted_count posts from '$post_type' to '$new_post_type'</strong></p>";
        } else {
            echo "<p style='color: red;'>✗ New post type '$new_post_type' does not exist!</p>";
        }
    } else {
        echo "<p style='color: green;'>✓ No posts found with post type '$post_type'</p>";
    }
}

// Check for any orphaned meta data
echo "<h2>Checking for Orphaned Meta Data</h2>";

$orphaned_meta = $wpdb->get_results("
    SELECT pm.meta_id, pm.post_id, pm.meta_key, pm.meta_value
    FROM {$wpdb->postmeta} pm
    LEFT JOIN {$wpdb->posts} p ON pm.post_id = p.ID
    WHERE p.ID IS NULL
");

if (!empty($orphaned_meta)) {
    echo "<p style='color: orange;'>Found " . count($orphaned_meta) . " orphaned meta records:</p>";
    echo "<ul>";
    foreach ($orphaned_meta as $meta) {
        echo "<li>Meta ID: {$meta->meta_id}, Post ID: {$meta->post_id}, Key: {$meta->meta_key}</li>";
    }
    echo "</ul>";
    
    // Clean up orphaned meta
    $deleted_count = $wpdb->query("
        DELETE pm FROM {$wpdb->postmeta} pm
        LEFT JOIN {$wpdb->posts} p ON pm.post_id = p.ID
        WHERE p.ID IS NULL
    ");
    
    echo "<p style='color: green;'><strong>Cleaned up $deleted_count orphaned meta records</strong></p>";
} else {
    echo "<p style='color: green;'>✓ No orphaned meta data found</p>";
}

// Check current post types
echo "<h2>Current Post Types</h2>";
$post_types = get_post_types(array(), 'names');
echo "<ul>";
foreach ($post_types as $post_type) {
    $count = $wpdb->get_var($wpdb->prepare("
        SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = %s
    ", $post_type));
    echo "<li><strong>$post_type</strong>: $count posts</li>";
}
echo "</ul>";

// Test admin URLs
echo "<h2>Testing Admin URLs</h2>";
$test_urls = array(
    'student' => admin_url('edit.php?post_type=student'),
    'course' => admin_url('edit.php?post_type=course'),
    'students' => admin_url('edit.php?post_type=students'),
    'courses' => admin_url('edit.php?post_type=courses')
);

foreach ($test_urls as $post_type => $url) {
    echo "<p><strong>$post_type:</strong> <a href='$url' target='_blank'>$url</a></p>";
}

echo "<h2>Summary</h2>";
echo "<p>The cleanup process has completed. Any old post type references should now be resolved.</p>";
echo "<p>If you're still seeing 'Invalid post type' errors, try:</p>";
echo "<ul>";
echo "<li>Refreshing the WordPress admin page</li>";
echo "<li>Clearing any caching plugins</li>";
echo "<li>Checking if there are any bookmarks or saved URLs pointing to old post types</li>";
echo "</ul>";

echo "<h2>Next Steps</h2>";
echo "<p>1. <a href='" . admin_url() . "'>Go to WordPress Admin</a></p>";
echo "<p>2. <a href='" . admin_url('edit.php?post_type=student') . "'>Check Students Admin</a></p>";
echo "<p>3. <a href='" . admin_url('edit.php?post_type=course') . "'>Check Courses Admin</a></p>";
?>
