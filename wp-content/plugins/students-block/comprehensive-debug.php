<?php
/**
 * Comprehensive Debug Script for ACF Fields
 * 
 * This script provides detailed debugging information for ACF fields
 * and helps track what's happening when pages are saved and loaded
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Comprehensive ACF Debug</h1>";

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

// Check page template
$page_template = get_post_meta($students_page->ID, '_wp_page_template', true);
echo "<h2>Page Template</h2>";
echo "<p><strong>Current Template:</strong> " . ($page_template ? $page_template : 'default') . "</p>";

// Check ACF field values
$show_header = get_field('show_header', $students_page->ID);
$show_footer = get_field('show_footer', $students_page->ID);

echo "<h2>ACF Field Values</h2>";
echo "<p><strong>Show Header:</strong> " . ($show_header ? $show_header : 'not set') . "</p>";
echo "<p><strong>Show Footer:</strong> " . ($show_footer ? $show_footer : 'not set') . "</p>";

// Check raw meta values
$raw_header = get_post_meta($students_page->ID, 'show_header', true);
$raw_footer = get_post_meta($students_page->ID, 'show_footer', true);

echo "<h2>Raw Meta Values</h2>";
echo "<p><strong>Raw Header:</strong> " . ($raw_header ? $raw_header : 'not set') . "</p>";
echo "<p><strong>Raw Footer:</strong> " . ($raw_footer ? $raw_footer : 'not set') . "</p>";

// Check all meta fields
echo "<h2>All Meta Fields</h2>";
$all_meta = get_post_meta($students_page->ID);
echo "<pre>";
foreach ($all_meta as $key => $values) {
    echo "Key: $key\n";
    foreach ($values as $value) {
        echo "  Value: " . $value . "\n";
    }
}
echo "</pre>";

// Check ACF field groups
echo "<h2>ACF Field Groups</h2>";
$field_groups = acf_get_field_groups(array('post_id' => $students_page->ID));
foreach ($field_groups as $field_group) {
    echo "<p><strong>Field Group:</strong> " . $field_group['title'] . " (Key: " . $field_group['key'] . ")</p>";
    if (isset($field_group['fields'])) {
        foreach ($field_group['fields'] as $field) {
            echo "<p>  - Field: " . $field['name'] . " (Key: " . $field['key'] . ", Type: " . $field['type'] . ")</p>";
        }
    }
}

// Test template logic
echo "<h2>Template Logic Test</h2>";
$header_should_show = ($show_header !== 'hide');
$footer_should_show = ($show_footer !== 'hide');

echo "<p><strong>Header should show:</strong> " . ($header_should_show ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Footer should show:</strong> " . ($footer_should_show ? 'YES' : 'NO') . "</p>";

// Check if page template file exists
echo "<h2>Template File Check</h2>";
$template_file = get_template_directory() . '/page-students.php';
if (file_exists($template_file)) {
    echo "<p style='color: green;'>✅ Template file exists: page-students.php</p>";
    
    // Check if template has ACF logic
    $template_content = file_get_contents($template_file);
    if (strpos($template_content, 'get_field') !== false) {
        echo "<p style='color: green;'>✅ Template contains ACF field logic</p>";
    } else {
        echo "<p style='color: red;'>❌ Template does not contain ACF field logic</p>";
    }
    
    if (strpos($template_content, 'get_header') !== false) {
        echo "<p style='color: green;'>✅ Template contains get_header() call</p>";
    } else {
        echo "<p style='color: red;'>❌ Template does not contain get_header() call</p>";
    }
    
    if (strpos($template_content, 'get_footer') !== false) {
        echo "<p style='color: green;'>✅ Template contains get_footer() call</p>";
    } else {
        echo "<p style='color: red;'>❌ Template does not contain get_footer() call</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Template file missing: page-students.php</p>";
}

// Check error log
echo "<h2>Error Log Check</h2>";
$error_log_file = WP_CONTENT_DIR . '/debug.log';
if (file_exists($error_log_file)) {
    echo "<p style='color: green;'>✅ Error log file exists</p>";
    
    // Get last few lines of error log
    $log_lines = file($error_log_file);
    $recent_lines = array_slice($log_lines, -10);
    
    echo "<h3>Recent Error Log Entries</h3>";
    echo "<pre>";
    foreach ($recent_lines as $line) {
        if (strpos($line, 'ACF') !== false) {
            echo htmlspecialchars($line);
        }
    }
    echo "</pre>";
} else {
    echo "<p style='color: orange;'>⚠ Error log file not found</p>";
}

// Test setting fields
echo "<h2>Testing Field Updates</h2>";
echo "<p><strong>Setting Header to 'show':</strong></p>";
$header_result = update_field('show_header', 'show', $students_page->ID);
echo "<p>Result: " . ($header_result ? 'success' : 'failed') . "</p>";

echo "<p><strong>Setting Footer to 'show':</strong></p>";
$footer_result = update_field('show_footer', 'show', $students_page->ID);
echo "<p>Result: " . ($footer_result ? 'success' : 'failed') . "</p>";

// Check values again
$new_show_header = get_field('show_header', $students_page->ID);
$new_show_footer = get_field('show_footer', $students_page->ID);

echo "<h2>Updated ACF Field Values</h2>";
echo "<p><strong>Show Header:</strong> " . ($new_show_header ? $new_show_header : 'not set') . "</p>";
echo "<p><strong>Show Footer:</strong> " . ($new_show_footer ? $new_show_footer : 'not set') . "</p>";

// Test template logic again
$new_header_should_show = ($new_show_header !== 'hide');
$new_footer_should_show = ($new_show_footer !== 'hide');

echo "<h2>Updated Template Logic Test</h2>";
echo "<p><strong>Header should show:</strong> " . ($new_header_should_show ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Footer should show:</strong> " . ($new_footer_should_show ? 'YES' : 'NO') . "</p>";

echo "<h2>Debug Instructions</h2>";
echo "<p><strong>To debug the issue:</strong></p>";
echo "<ol>";
echo "<li>Visit the Students page: <a href='" . home_url('/students/') . "' target='_blank'>" . home_url('/students/') . "</a></li>";
echo "<li>View page source and look for the debug comment: <!-- ACF Debug: ... --></li>";
echo "<li>Check the error log for ACF debug messages</li>";
echo "<li>Edit the Students page and change header/footer settings</li>";
echo "<li>Use browser developer tools to monitor network requests</li>";
echo "<li>Check the 'Payload' tab in Network tab when saving</li>";
echo "</ol>";

echo "<h2>Expected Behavior</h2>";
echo "<p>When you visit the Students page, you should see:</p>";
echo "<ul>";
if ($new_header_should_show) {
    echo "<li>✅ <strong>Header should be visible</strong> (WordPress admin bar, navigation menu)</li>";
} else {
    echo "<li>❌ <strong>Header should be hidden</strong></li>";
}
if ($new_footer_should_show) {
    echo "<li>✅ <strong>Footer should be visible</strong> (footer content)</li>";
} else {
    echo "<li>❌ <strong>Footer should be hidden</strong></li>";
}
echo "<li>✅ <strong>Students Quick Stats</strong> (purple gradient cards)</li>";
echo "<li>✅ <strong>Plugin Template Notice</strong> (green banner)</li>";
echo "<li>✅ <strong>Student Cards</strong> (with images and details)</li>";
echo "</ul>";

echo "<h2>Links</h2>";
echo "<p><a href='" . admin_url('post.php?post=' . $students_page->ID . '&action=edit') . "' target='_blank'>Edit Students Page</a></p>";
echo "<p><a href='" . home_url('/students/') . "' target='_blank'>View Students Page</a></p>";
echo "<p><a href='" . admin_url('edit.php?post_type=acf-field-group') . "' target='_blank'>ACF Field Groups</a></p>";
?>
