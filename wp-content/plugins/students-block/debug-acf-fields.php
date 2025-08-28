<?php
/**
 * Debug ACF Fields Script
 * 
 * This script checks the ACF field values and fixes the header/footer visibility issue
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Debugging ACF Fields</h1>";

// Check if ACF is active
if (!function_exists('acf_get_field_groups')) {
    echo "<p style='color: red;'>❌ ACF Pro is not active.</p>";
    exit;
}

echo "<p style='color: green;'>✅ ACF Pro is active</p>";

// Get the Students page
$students_page = get_page_by_path('students');

if (!$students_page) {
    echo "<p style='color: red;'>❌ Students page not found</p>";
    exit;
}

echo "<p style='color: blue;'>ℹ Students page found (ID: {$students_page->ID})</p>";

// Check current ACF field values
$show_header = get_field('show_header', $students_page->ID);
$show_footer = get_field('show_footer', $students_page->ID);

echo "<h2>Current ACF Field Values</h2>";
echo "<p><strong>Show Header:</strong> " . ($show_header ? $show_header : 'not set') . "</p>";
echo "<p><strong>Show Footer:</strong> " . ($show_footer ? $show_footer : 'not set') . "</p>";

// Check raw meta values
$raw_header = get_post_meta($students_page->ID, 'show_header', true);
$raw_footer = get_post_meta($students_page->ID, 'show_footer', true);

echo "<h2>Raw Meta Values</h2>";
echo "<p><strong>Raw Header:</strong> " . ($raw_header ? $raw_header : 'not set') . "</p>";
echo "<p><strong>Raw Footer:</strong> " . ($raw_footer ? $raw_footer : 'not set') . "</p>";

// Set the fields to hide
echo "<h2>Setting Fields to Hide</h2>";

$header_result = update_field('show_header', 'hide', $students_page->ID);
$footer_result = update_field('show_footer', 'hide', $students_page->ID);

echo "<p>Header update result: " . ($header_result ? 'success' : 'failed') . "</p>";
echo "<p>Footer update result: " . ($footer_result ? 'success' : 'failed') . "</p>";

// Check values again
$new_show_header = get_field('show_header', $students_page->ID);
$new_show_footer = get_field('show_footer', $students_page->ID);

echo "<h2>Updated ACF Field Values</h2>";
echo "<p><strong>Show Header:</strong> " . ($new_show_header ? $new_show_header : 'not set') . "</p>";
echo "<p><strong>Show Footer:</strong> " . ($new_show_footer ? $new_show_footer : 'not set') . "</p>";

// Check raw meta values again
$new_raw_header = get_post_meta($students_page->ID, 'show_header', true);
$new_raw_footer = get_post_meta($students_page->ID, 'show_footer', true);

echo "<h2>Updated Raw Meta Values</h2>";
echo "<p><strong>Raw Header:</strong> " . ($new_raw_header ? $new_raw_header : 'not set') . "</p>";
echo "<p><strong>Raw Footer:</strong> " . ($new_raw_footer ? $new_raw_footer : 'not set') . "</p>";

// Test the logic that should be used in the template
echo "<h2>Testing Template Logic</h2>";

$test_header_logic = ($new_show_header !== 'hide');
$test_footer_logic = ($new_show_footer !== 'hide');

echo "<p><strong>Header should show:</strong> " . ($test_header_logic ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Footer should show:</strong> " . ($test_footer_logic ? 'YES' : 'NO') . "</p>";

// Check if the page template is set correctly
$page_template = get_post_meta($students_page->ID, '_wp_page_template', true);
echo "<h2>Page Template</h2>";
echo "<p><strong>Current Template:</strong> " . ($page_template ? $page_template : 'default') . "</p>";

if ($page_template !== 'page-students.php') {
    echo "<p style='color: orange;'>⚠ Page template is not set to page-students.php</p>";
    update_post_meta($students_page->ID, '_wp_page_template', 'page-students.php');
    echo "<p style='color: green;'>✅ Updated page template to page-students.php</p>";
}

echo "<h2>Next Steps</h2>";
echo "<p>1. <a href='" . admin_url('post.php?post=' . $students_page->ID . '&action=edit') . "' target='_blank'>Edit Students Page</a></p>";
echo "<p>2. <a href='" . home_url('/students/') . "' target='_blank'>View Students Page</a></p>";
echo "<p>3. <a href='" . admin_url('edit.php?post_type=acf-field-group') . "' target='_blank'>Check ACF Field Groups</a></p>";
?>
