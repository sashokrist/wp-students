<?php
/**
 * Debug ACF Save Process Script
 * 
 * This script adds debug logging to track ACF field saving and database values
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Debug ACF Save Process</h1>";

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

// Check all ACF meta fields
echo "<h2>All ACF Meta Fields</h2>";
$all_meta = get_post_meta($students_page->ID);
echo "<pre>";
foreach ($all_meta as $key => $values) {
    if (strpos($key, 'show_') !== false || strpos($key, 'acf_') !== false) {
        echo "Key: $key\n";
        foreach ($values as $value) {
            echo "  Value: " . $value . "\n";
        }
    }
}
echo "</pre>";

// Check ACF field keys
echo "<h2>ACF Field Keys</h2>";
$field_groups = acf_get_field_groups(array('post_id' => $students_page->ID));
foreach ($field_groups as $field_group) {
    echo "<p><strong>Field Group:</strong> " . $field_group['title'] . "</p>";
    if (isset($field_group['fields'])) {
        foreach ($field_group['fields'] as $field) {
            echo "<p>  - Field: " . $field['name'] . " (Key: " . $field['key'] . ")</p>";
        }
    }
}

// Set fields to show and test
echo "<h2>Setting Fields to Show</h2>";
$header_result = update_field('show_header', 'show', $students_page->ID);
$footer_result = update_field('show_footer', 'show', $students_page->ID);

echo "<p>Header update result: " . ($header_result ? 'success' : 'failed') . "</p>";
echo "<p>Footer update result: " . ($footer_result ? 'success' : 'failed') . "</p>";

// Check values again
$new_show_header = get_field('show_header', $students_page->ID);
$new_show_footer = get_field('show_footer', $students_page->ID);

echo "<h2>Updated ACF Field Values</h2>";
echo "<p><strong>Show Header:</strong> " . ($new_show_header ? $new_show_header : 'not set') . "</p>";
echo "<p><strong>Show Footer:</strong> " . ($new_show_footer ? $new_show_footer : 'not set') . "</p>";

// Test the template logic
echo "<h2>Template Logic Test</h2>";
$header_should_show = ($new_show_header !== 'hide');
$footer_should_show = ($new_show_footer !== 'hide');

echo "<p><strong>Header should show:</strong> " . ($header_should_show ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Footer should show:</strong> " . ($footer_should_show ? 'YES' : 'NO') . "</p>";

echo "<h2>Next Steps</h2>";
echo "<p>1. <a href='" . admin_url('post.php?post=' . $students_page->ID . '&action=edit') . "' target='_blank'>Edit Students Page</a></p>";
echo "<p>2. <a href='" . home_url('/students/') . "' target='_blank'>View Students Page</a></p>";
echo "<p>3. Check the browser console for any JavaScript errors</p>";
echo "<p>4. Check the page source for the debug comment</p>";

echo "<h2>Debug Instructions</h2>";
echo "<p><strong>To debug the save process:</strong></p>";
echo "<ol>";
echo "<li>Open browser developer tools (F12)</li>";
echo "<li>Go to Network tab</li>";
echo "<li>Edit the Students page and change header/footer settings</li>";
echo "<li>Click 'Update' or 'Publish'</li>";
echo "<li>Look for the POST request to post.php</li>";
echo "<li>Check the 'Payload' tab to see what data is being sent</li>";
echo "<li>Check the 'Response' tab to see the server response</li>";
echo "</ol>";

echo "<h2>Expected Payload Data</h2>";
echo "<p>When you save the page, you should see in the payload:</p>";
echo "<ul>";
echo "<li><code>acf[field_show_header][]: show</code> or <code>acf[field_show_header][]: hide</code></li>";
echo "<li><code>acf[field_show_footer][]: show</code> or <code>acf[field_show_footer][]: hide</code></li>";
echo "<li><code>_acf_nonce: [some_value]</code></li>";
echo "<li><code>_acf_post_id: 6</code></li>";
echo "</ul>";
?>
