<?php
/**
 * Check ACF Field Configuration Script
 * 
 * This script checks the ACF field configuration and determines
 * if we should use 0/1 instead of show/hide
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Checking ACF Field Configuration</h1>";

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

// Check ACF field groups and their field configurations
echo "<h2>ACF Field Group Configuration</h2>";
$field_groups = acf_get_field_groups(array('post_id' => $students_page->ID));
foreach ($field_groups as $field_group) {
    echo "<p><strong>Field Group:</strong> " . $field_group['title'] . " (Key: " . $field_group['key'] . ")</p>";
    if (isset($field_group['fields'])) {
        foreach ($field_group['fields'] as $field) {
            echo "<p><strong>Field:</strong> " . $field['name'] . "</p>";
            echo "<ul>";
            echo "<li><strong>Key:</strong> " . $field['key'] . "</li>";
            echo "<li><strong>Type:</strong> " . $field['type'] . "</li>";
            echo "<li><strong>Label:</strong> " . $field['label'] . "</li>";
            
            if (isset($field['choices'])) {
                echo "<li><strong>Choices:</strong></li>";
                echo "<ul>";
                foreach ($field['choices'] as $choice_key => $choice_value) {
                    echo "<li>$choice_key => $choice_value</li>";
                }
                echo "</ul>";
            }
            
            if (isset($field['default_value'])) {
                echo "<li><strong>Default Value:</strong> " . $field['default_value'] . "</li>";
            }
            
            if (isset($field['return_format'])) {
                echo "<li><strong>Return Format:</strong> " . $field['return_format'] . "</li>";
            }
            echo "</ul>";
            
            // Test getting the field value
            $field_value = get_field($field['name'], $students_page->ID);
            echo "<p><strong>Current Value:</strong> " . ($field_value ? $field_value : 'not set') . "</p>";
        }
    }
}

// Test different value formats
echo "<h2>Testing Different Value Formats</h2>";

// Test with show/hide
echo "<h3>Testing show/hide values</h3>";
$show_result = update_field('show_header', 'show', $students_page->ID);
$hide_result = update_field('show_footer', 'hide', $students_page->ID);
echo "<p>Setting header to 'show': " . ($show_result ? 'success' : 'failed') . "</p>";
echo "<p>Setting footer to 'hide': " . ($hide_result ? 'success' : 'failed') . "</p>";

$show_value = get_field('show_header', $students_page->ID);
$hide_value = get_field('show_footer', $students_page->ID);
echo "<p>Header value: " . ($show_value ? $show_value : 'not set') . "</p>";
echo "<p>Footer value: " . ($hide_value ? $hide_value : 'not set') . "</p>";

// Test with 1/0
echo "<h3>Testing 1/0 values</h3>";
$one_result = update_field('show_header', '1', $students_page->ID);
$zero_result = update_field('show_footer', '0', $students_page->ID);
echo "<p>Setting header to '1': " . ($one_result ? 'success' : 'failed') . "</p>";
echo "<p>Setting footer to '0': " . ($zero_result ? 'success' : 'failed') . "</p>";

$one_value = get_field('show_header', $students_page->ID);
$zero_value = get_field('show_footer', $students_page->ID);
echo "<p>Header value: " . ($one_value ? $one_value : 'not set') . "</p>";
echo "<p>Footer value: " . ($zero_value ? $zero_value : 'not set') . "</p>";

// Test with true/false
echo "<h3>Testing true/false values</h3>";
$true_result = update_field('show_header', true, $students_page->ID);
$false_result = update_field('show_footer', false, $students_page->ID);
echo "<p>Setting header to true: " . ($true_result ? 'success' : 'failed') . "</p>";
echo "<p>Setting footer to false: " . ($false_result ? 'success' : 'failed') . "</p>";

$true_value = get_field('show_header', $students_page->ID);
$false_value = get_field('show_footer', $students_page->ID);
echo "<p>Header value: " . ($true_value ? $true_value : 'not set') . "</p>";
echo "<p>Footer value: " . ($false_value ? $false_value : 'not set') . "</p>";

// Reset to show/show
echo "<h3>Resetting to show/show</h3>";
update_field('show_header', 'show', $students_page->ID);
update_field('show_footer', 'show', $students_page->ID);

$final_header = get_field('show_header', $students_page->ID);
$final_footer = get_field('show_footer', $students_page->ID);
echo "<p>Final Header value: " . ($final_header ? $final_header : 'not set') . "</p>";
echo "<p>Final Footer value: " . ($final_footer ? $final_footer : 'not set') . "</p>";

// Check what the browser should send
echo "<h2>Browser Developer Tools Expected Values</h2>";
echo "<p><strong>For Radio Button Fields:</strong></p>";
echo "<ul>";
echo "<li>When 'Show' is selected: <code>acf[field_name][]: show</code></li>";
echo "<li>When 'Hide' is selected: <code>acf[field_name][]: hide</code></li>";
echo "</ul>";

echo "<p><strong>For True/False Fields:</strong></p>";
echo "<ul>";
echo "<li>When checked: <code>acf[field_name]: 1</code></li>";
echo "<li>When unchecked: <code>acf[field_name]: 0</code> (or not sent)</li>";
echo "</ul>";

echo "<h2>Recommendation</h2>";
echo "<p>Based on the field configuration, the current setup with 'show'/'hide' values is correct for radio button fields.</p>";
echo "<p>If you want to use 0/1 instead, you would need to:</p>";
echo "<ol>";
echo "<li>Change the field type from 'Radio' to 'True/False'</li>";
echo "<li>Update the template logic to check for 1/0 instead of 'show'/'hide'</li>";
echo "<li>Update the field choices in ACF</li>";
echo "</ol>";

echo "<h2>Current Template Logic</h2>";
echo "<p>The current template uses:</p>";
echo "<pre>";
echo "if (\$show_header !== 'hide') {\n";
echo "    get_header();\n";
echo "}\n";
echo "</pre>";

echo "<p>If you change to 0/1, it would be:</p>";
echo "<pre>";
echo "if (\$show_header == '1') {\n";
echo "    get_header();\n";
echo "}\n";
echo "</pre>";

echo "<h2>Links</h2>";
echo "<p><a href='" . admin_url('post.php?post=' . $students_page->ID . '&action=edit') . "' target='_blank'>Edit Students Page</a></p>";
echo "<p><a href='" . home_url('/students/') . "' target='_blank'>View Students Page</a></p>";
echo "<p><a href='" . admin_url('edit.php?post_type=acf-field-group') . "' target='_blank'>ACF Field Groups</a></p>";
?>
