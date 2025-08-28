<?php
/**
 * Fix Page Template Script
 * 
 * This script ensures the Students page is using the correct template
 * and ACF fields are working properly
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Fixing Page Template and ACF Fields</h1>";

// Get the Students page
$students_page = get_page_by_path('students');

if (!$students_page) {
    echo "<p style='color: red;'>❌ Students page not found</p>";
    exit;
}

echo "<p style='color: blue;'>ℹ Students page found (ID: {$students_page->ID})</p>";

// Check current page template
$current_template = get_post_meta($students_page->ID, '_wp_page_template', true);
echo "<p><strong>Current Template:</strong> " . ($current_template ? $current_template : 'default') . "</p>";

// Force set the template to page-students.php
update_post_meta($students_page->ID, '_wp_page_template', 'page-students.php');
echo "<p style='color: green;'>✅ Set page template to page-students.php</p>";

// Set ACF fields to hide
update_field('show_header', 'hide', $students_page->ID);
update_field('show_footer', 'hide', $students_page->ID);
echo "<p style='color: green;'>✅ Set ACF fields to hide</p>";

// Verify the changes
$new_template = get_post_meta($students_page->ID, '_wp_page_template', true);
$new_header = get_field('show_header', $students_page->ID);
$new_footer = get_field('show_footer', $students_page->ID);

echo "<h2>Verification</h2>";
echo "<p><strong>Template:</strong> " . $new_template . "</p>";
echo "<p><strong>Header:</strong> " . $new_header . "</p>";
echo "<p><strong>Footer:</strong> " . $new_footer . "</p>";

// Test the template logic
$header_should_show = ($new_header !== 'hide');
$footer_should_show = ($new_footer !== 'hide');

echo "<h2>Template Logic Test</h2>";
echo "<p><strong>Header should show:</strong> " . ($header_should_show ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Footer should show:</strong> " . ($footer_should_show ? 'YES' : 'NO') . "</p>";

// Check if the template file exists
$template_file = get_template_directory() . '/page-students.php';
if (file_exists($template_file)) {
    echo "<p style='color: green;'>✅ Template file exists: page-students.php</p>";
} else {
    echo "<p style='color: red;'>❌ Template file missing: page-students.php</p>";
}

// Clear any caches
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
    echo "<p style='color: green;'>✅ Cleared WordPress cache</p>";
}

// Note: ACF cache clearing removed to avoid function conflicts

echo "<h2>Next Steps</h2>";
echo "<p>1. <a href='" . admin_url('post.php?post=' . $students_page->ID . '&action=edit') . "' target='_blank'>Edit Students Page</a></p>";
echo "<p>2. <a href='" . home_url('/students/') . "' target='_blank'>View Students Page</a></p>";
echo "<p>3. <a href='" . home_url('/students/') . "' target='_blank'>View Students Page (direct)</a></p>";

echo "<h2>Expected Result</h2>";
echo "<p>When you visit the Students page, you should see:</p>";
echo "<ul>";
echo "<li>❌ <strong>No Header</strong> (WordPress admin bar and navigation should be hidden)</li>";
echo "<li>❌ <strong>No Footer</strong> (footer content should be hidden)</li>";
echo "<li>✅ <strong>Students Quick Stats</strong> (purple gradient cards)</li>";
echo "<li>✅ <strong>Plugin Template Notice</strong> (green banner)</li>";
echo "<li>✅ <strong>Student Cards</strong> (with luxury car images)</li>";
echo "</ul>";

echo "<h2>If Still Not Working</h2>";
echo "<p>If the header and footer are still showing:</p>";
echo "<ol>";
echo "<li>Check if you're viewing the correct page (/students/)</li>";
echo "<li>Try refreshing the page with Ctrl+F5 (hard refresh)</li>";
echo "<li>Check if any caching plugins are active</li>";
echo "<li>Verify the page template is set correctly in the page editor</li>";
echo "</ol>";
?>
