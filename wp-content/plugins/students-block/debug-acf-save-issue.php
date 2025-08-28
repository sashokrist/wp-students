<?php
/**
 * Debug ACF Save Issue Script
 * 
 * This script debugs why ACF field values are not being saved
 * when changed in the WordPress admin
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Debugging ACF Save Issue</h1>";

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

// Get current ACF field values
$show_header = get_field('show_header', $students_page->ID);
$show_footer = get_field('show_footer', $students_page->ID);

echo "<h2>Current ACF Field Values</h2>";
echo "<p><strong>show_header:</strong> " . ($show_header ? $show_header : 'not set') . "</p>";
echo "<p><strong>show_footer:</strong> " . ($show_footer ? $show_footer : 'not set') . "</p>";

// Check if the page is using the correct template
$page_template = get_post_meta($students_page->ID, '_wp_page_template', true);
echo "<p><strong>Page Template:</strong> " . ($page_template ? $page_template : 'default') . "</p>";

// Get ACF field groups for this page
echo "<h2>ACF Field Groups for Students Page</h2>";
$field_groups = acf_get_field_groups(array('post_id' => $students_page->ID));

if (empty($field_groups)) {
    echo "<p style='color: red;'>❌ No ACF field groups found for this page!</p>";
    echo "<p>This is the problem - the page doesn't have the ACF field group assigned.</p>";
} else {
    foreach ($field_groups as $field_group) {
        echo "<p><strong>Field Group:</strong> " . $field_group['title'] . " (Key: " . $field_group['key'] . ")</p>";
        echo "<p><strong>Active:</strong> " . ($field_group['active'] ? 'Yes' : 'No') . "</p>";
        
        if (isset($field_group['location'])) {
            echo "<p><strong>Location Rules:</strong></p>";
            foreach ($field_group['location'] as $location_group) {
                foreach ($location_group as $rule) {
                    echo "<ul>";
                    echo "<li>Param: " . $rule['param'] . "</li>";
                    echo "<li>Operator: " . $rule['operator'] . "</li>";
                    echo "<li>Value: " . $rule['value'] . "</li>";
                    echo "</ul>";
                }
            }
        }
        
        if (isset($field_group['fields'])) {
            echo "<p><strong>Fields:</strong></p>";
            foreach ($field_group['fields'] as $field) {
                echo "<ul>";
                echo "<li>Name: " . $field['name'] . "</li>";
                echo "<li>Key: " . $field['key'] . "</li>";
                echo "<li>Type: " . $field['type'] . "</li>";
                echo "<li>Label: " . $field['label'] . "</li>";
                
                if (isset($field['choices'])) {
                    echo "<li>Choices:</li>";
                    echo "<ul>";
                    foreach ($field['choices'] as $choice_key => $choice_value) {
                        echo "<li>$choice_key => $choice_value</li>";
                    }
                    echo "</ul>";
                }
                echo "</ul>";
            }
        }
    }
}

// Check if there are any conflicting field groups
echo "<h2>All ACF Field Groups</h2>";
$all_field_groups = acf_get_field_groups();

echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color: #f0f0f0;'>";
echo "<th>Title</th>";
echo "<th>Key</th>";
echo "<th>Active</th>";
echo "<th>Location</th>";
echo "</tr>";

foreach ($all_field_groups as $field_group) {
    $location_text = '';
    if (isset($field_group['location'])) {
        foreach ($field_group['location'] as $location_group) {
            foreach ($location_group as $rule) {
                $location_text .= $rule['param'] . ' ' . $rule['operator'] . ' ' . $rule['value'] . '; ';
            }
        }
    }
    
    echo "<tr>";
    echo "<td>" . esc_html($field_group['title']) . "</td>";
    echo "<td><code>" . esc_html($field_group['key']) . "</code></td>";
    echo "<td>" . ($field_group['active'] ? 'Yes' : 'No') . "</td>";
    echo "<td><code>" . esc_html($location_text) . "</code></td>";
    echo "</tr>";
}

echo "</table>";

// Test manual field update
echo "<h2>Testing Manual Field Update</h2>";

// Try to set footer to '0' (hide)
$update_result = update_field('show_footer', '0', $students_page->ID);
echo "<p>Setting show_footer to '0': " . ($update_result ? 'success' : 'failed') . "</p>";

// Check if it was saved
$new_footer_value = get_field('show_footer', $students_page->ID);
echo "<p>New show_footer value: " . ($new_footer_value ? $new_footer_value : 'not set') . "</p>";

// Reset to '1'
update_field('show_footer', '1', $students_page->ID);

// Check database directly
echo "<h2>Direct Database Check</h2>";
global $wpdb;

$acf_fields = $wpdb->get_results($wpdb->prepare(
    "SELECT meta_key, meta_value FROM {$wpdb->postmeta} 
     WHERE post_id = %d AND meta_key IN ('show_header', 'show_footer')",
    $students_page->ID
));

echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color: #f0f0f0;'>";
echo "<th>Meta Key</th>";
echo "<th>Meta Value</th>";
echo "</tr>";

foreach ($acf_fields as $field) {
    echo "<tr>";
    echo "<td><code>" . esc_html($field->meta_key) . "</code></td>";
    echo "<td><code>" . esc_html($field->meta_value) . "</code></td>";
    echo "</tr>";
}

echo "</table>";

// Check for potential issues
echo "<h2>Potential Issues</h2>";

// Check if page template is correct
if ($page_template !== 'page-students.php') {
    echo "<p style='color: red;'>❌ Page template is not 'page-students.php' - this could cause ACF fields not to load</p>";
    echo "<p>Current template: " . esc_html($page_template) . "</p>";
} else {
    echo "<p style='color: green;'>✅ Page template is correct</p>";
}

// Check if template file exists
$template_file = get_template_directory() . '/page-students.php';
if (!file_exists($template_file)) {
    echo "<p style='color: red;'>❌ Template file 'page-students.php' does not exist</p>";
} else {
    echo "<p style='color: green;'>✅ Template file 'page-students.php' exists</p>";
}

// Check if there are multiple field groups that might conflict
$students_field_groups = array_filter($all_field_groups, function($group) {
    return strpos(strtolower($group['title']), 'students') !== false;
});

if (count($students_field_groups) > 1) {
    echo "<p style='color: orange;'>⚠ Multiple field groups found for Students page - this could cause conflicts</p>";
    foreach ($students_field_groups as $group) {
        echo "<p>- " . esc_html($group['title']) . " (Key: " . esc_html($group['key']) . ")</p>";
    }
} else {
    echo "<p style='color: green;'>✅ No conflicting field groups found</p>";
}

// Provide solution
echo "<h2>Solution</h2>";

if (empty($field_groups)) {
    echo "<p style='color: red; font-weight: bold;'>The issue is that no ACF field group is assigned to the Students page.</p>";
    echo "<p>This happens when:</p>";
    echo "<ul>";
    echo "<li>The page template is not set correctly</li>";
    echo "<li>The field group location rules don't match</li>";
    echo "<li>The field group was deleted or deactivated</li>";
    echo "</ul>";
    
    echo "<p><strong>To fix this:</strong></p>";
    echo "<ol>";
    echo "<li>Go to ACF Field Groups in WordPress admin</li>";
    echo "<li>Check if 'Students Page Settings' field group exists and is active</li>";
    echo "<li>Edit the field group and verify location rules include 'page-students.php'</li>";
    echo "<li>Save the field group</li>";
    echo "<li>Edit the Students page and verify ACF fields appear</li>";
    echo "</ol>";
} else {
    echo "<p style='color: green;'>✅ ACF field group is assigned to the page</p>";
    echo "<p>The issue might be with the field configuration or saving process.</p>";
}

echo "<h2>Next Steps</h2>";
echo "<p>1. <a href='" . admin_url('edit.php?post_type=acf-field-group') . "' target='_blank'>Check ACF Field Groups</a></p>";
echo "<p>2. <a href='" . admin_url('post.php?post=' . $students_page->ID . '&action=edit') . "' target='_blank'>Edit Students Page</a></p>";
echo "<p>3. <a href='" . home_url('/students/') . "' target='_blank'>View Students Page</a></p>";
?>
