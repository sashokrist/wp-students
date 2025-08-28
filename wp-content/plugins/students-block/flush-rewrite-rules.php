<?php
/**
 * Flush WordPress Rewrite Rules
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Flushing WordPress Rewrite Rules</h1>";

// Flush rewrite rules
flush_rewrite_rules();

echo "<p style='color: green;'>✓ Rewrite rules flushed successfully!</p>";

// Check if course post type is registered
$post_types = get_post_types(array(), 'names');
echo "<h2>Registered Post Types:</h2>";
echo "<ul>";
foreach ($post_types as $post_type) {
    echo "<li>$post_type</li>";
}
echo "</ul>";

// Check course post type specifically
if (post_type_exists('course')) {
    echo "<p style='color: green;'>✓ Course post type is registered</p>";
    
    $course_post_type = get_post_type_object('course');
    echo "<h3>Course Post Type Details:</h3>";
    echo "<ul>";
    echo "<li><strong>Name:</strong> " . $course_post_type->name . "</li>";
    echo "<li><strong>Label:</strong> " . $course_post_type->label . "</li>";
    echo "<li><strong>Public:</strong> " . ($course_post_type->public ? 'Yes' : 'No') . "</li>";
    echo "<li><strong>Has Archive:</strong> " . ($course_post_type->has_archive ? 'Yes' : 'No') . "</li>";
    echo "<li><strong>Rewrite Slug:</strong> " . $course_post_type->rewrite['slug'] . "</li>";
    echo "</ul>";
} else {
    echo "<p style='color: red;'>✗ Course post type is NOT registered</p>";
}

echo "<h2>Next Steps:</h2>";
echo "<p>1. <a href='" . home_url('/course/') . "'>Visit Course Archive</a></p>";
echo "<p>2. <a href='" . admin_url('edit.php?post_type=course') . "'>Visit Course Admin</a></p>";
echo "<p>3. <a href='" . home_url('/') . "'>Visit Homepage</a></p>";
?>
