<?php
/**
 * Fix ACF Field Names Script
 * 
 * This script identifies the correct ACF field names and fixes the template
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Fixing ACF Field Names</h1>";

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

// Check all meta fields to identify ACF fields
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

// Check ACF field groups and their fields
echo "<h2>ACF Field Groups and Fields</h2>";
$field_groups = acf_get_field_groups(array('post_id' => $students_page->ID));
foreach ($field_groups as $field_group) {
    echo "<p><strong>Field Group:</strong> " . $field_group['title'] . " (Key: " . $field_group['key'] . ")</p>";
    if (isset($field_group['fields'])) {
        foreach ($field_group['fields'] as $field) {
            echo "<p>  - Field: " . $field['name'] . " (Key: " . $field['key'] . ", Type: " . $field['type'] . ")</p>";
            
            // Test getting the field value
            $field_value = get_field($field['name'], $students_page->ID);
            echo "<p>    Value: " . ($field_value ? $field_value : 'not set') . "</p>";
        }
    }
}

// Test different field names
echo "<h2>Testing Different Field Names</h2>";

$field_names_to_test = array(
    'show_header',
    'show_footer',
    'header',
    'footer',
    'field_68b057bda782f',
    'field_68b05823a7830'
);

foreach ($field_names_to_test as $field_name) {
    $value = get_field($field_name, $students_page->ID);
    echo "<p><strong>$field_name:</strong> " . ($value ? $value : 'not set') . "</p>";
}

// Check raw meta for these fields
echo "<h2>Raw Meta Values</h2>";
foreach ($field_names_to_test as $field_name) {
    $value = get_post_meta($students_page->ID, $field_name, true);
    echo "<p><strong>$field_name (raw):</strong> " . ($value ? $value : 'not set') . "</p>";
}

// Based on the debug output, it looks like the correct field names are 'header' and 'footer'
echo "<h2>Fixing Template</h2>";

// Test the correct field names
$header_value = get_field('header', $students_page->ID);
$footer_value = get_field('footer', $students_page->ID);

echo "<p><strong>Header field value:</strong> " . ($header_value ? $header_value : 'not set') . "</p>";
echo "<p><strong>Footer field value:</strong> " . ($footer_value ? $footer_value : 'not set') . "</p>";

// Test template logic with correct field names
$header_should_show = ($header_value !== 'hide');
$footer_should_show = ($footer_value !== 'hide');

echo "<h2>Template Logic with Correct Field Names</h2>";
echo "<p><strong>Header should show:</strong> " . ($header_should_show ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Footer should show:</strong> " . ($footer_should_show ? 'YES' : 'NO') . "</p>";

echo "<h2>Template Fix Required</h2>";
echo "<p>The template is using the wrong field names. It should use:</p>";
echo "<ul>";
echo "<li><code>get_field('header', get_the_ID())</code> instead of <code>get_field('show_header', get_the_ID())</code></li>";
echo "<li><code>get_field('footer', get_the_ID())</code> instead of <code>get_field('show_footer', get_the_ID())</code></li>";
echo "</ul>";

echo "<h2>Next Steps</h2>";
echo "<p>1. Update the template to use the correct field names</p>";
echo "<p>2. Test the page again</p>";
echo "<p>3. Check if header and footer are now showing correctly</p>";

echo "<h2>Links</h2>";
echo "<p><a href='" . admin_url('post.php?post=' . $students_page->ID . '&action=edit') . "' target='_blank'>Edit Students Page</a></p>";
echo "<p><a href='" . home_url('/students/') . "' target='_blank'>View Students Page</a></p>";
?>
