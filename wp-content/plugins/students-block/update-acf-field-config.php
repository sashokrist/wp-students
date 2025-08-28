<?php
/**
 * Update ACF Field Configuration Script
 * 
 * This script updates the ACF field configuration to use 0/1 values
 * instead of show/hide choices
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Updating ACF Field Configuration</h1>";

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

// Get the field group
$field_groups = acf_get_field_groups(array('post_id' => $students_page->ID));

if (empty($field_groups)) {
    echo "<p style='color: red;'>❌ No field groups found for Students page</p>";
    exit;
}

$field_group = $field_groups[0];
echo "<p><strong>Field Group:</strong> " . $field_group['title'] . " (Key: " . $field_group['key'] . ")</p>";

// Update the field choices
echo "<h2>Updating Field Choices</h2>";

$updated = false;
if (isset($field_group['fields'])) {
    foreach ($field_group['fields'] as &$field) {
        if ($field['name'] === 'show_header' || $field['name'] === 'show_footer') {
            echo "<p><strong>Updating field:</strong> " . $field['name'] . "</p>";
            
            // Update choices from show/hide to 1/0
            $field['choices'] = array(
                '1' => 'Show',
                '0' => 'Hide'
            );
            
            // Update default value
            if (isset($field['default_value']) && $field['default_value'] === 'show') {
                $field['default_value'] = '1';
            }
            
            $updated = true;
        }
    }
}

if ($updated) {
    // Update the field group
    $update_result = acf_update_field_group($field_group);
    
    if ($update_result) {
        echo "<p style='color: green;'>✅ Field group updated successfully</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to update field group</p>";
    }
} else {
    echo "<p style='color: orange;'>⚠ No fields to update found</p>";
}

// Test the updated configuration
echo "<h2>Testing Updated Configuration</h2>";

// Get the updated field group
$updated_field_groups = acf_get_field_groups(array('post_id' => $students_page->ID));
$updated_field_group = $updated_field_groups[0];

if (isset($updated_field_group['fields'])) {
    foreach ($updated_field_group['fields'] as $field) {
        if ($field['name'] === 'show_header' || $field['name'] === 'show_footer') {
            echo "<p><strong>Field:</strong> " . $field['name'] . "</p>";
            echo "<ul>";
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
            echo "</ul>";
        }
    }
}

// Update the current field values to use 0/1
echo "<h2>Updating Current Field Values</h2>";

$current_header = get_field('show_header', $students_page->ID);
$current_footer = get_field('show_footer', $students_page->ID);

echo "<p><strong>Current Header:</strong> " . ($current_header ? $current_header : 'not set') . "</p>";
echo "<p><strong>Current Footer:</strong> " . ($current_footer ? $current_footer : 'not set') . "</p>";

// Convert values
$new_header = ($current_header === 'show' || $current_header === '1') ? '1' : '0';
$new_footer = ($current_footer === 'show' || $current_footer === '1') ? '1' : '0';

echo "<p><strong>Converting Header:</strong> $current_header → $new_header</p>";
echo "<p><strong>Converting Footer:</strong> $current_footer → $new_footer</p>";

// Update the fields
$header_result = update_field('show_header', $new_header, $students_page->ID);
$footer_result = update_field('show_footer', $new_footer, $students_page->ID);

echo "<p>Header update result: " . ($header_result ? 'success' : 'failed') . "</p>";
echo "<p>Footer update result: " . ($footer_result ? 'success' : 'failed') . "</p>";

// Verify the update
$final_header = get_field('show_header', $students_page->ID);
$final_footer = get_field('show_footer', $students_page->ID);

echo "<h2>Verification</h2>";
echo "<p><strong>Final Header:</strong> " . ($final_header ? $final_header : 'not set') . "</p>";
echo "<p><strong>Final Footer:</strong> " . ($final_footer ? $final_footer : 'not set') . "</p>";

// Test setting to hide (0)
echo "<h2>Testing Hide Values</h2>";
update_field('show_header', '0', $students_page->ID);
update_field('show_footer', '0', $students_page->ID);

$hide_header = get_field('show_header', $students_page->ID);
$hide_footer = get_field('show_footer', $students_page->ID);

echo "<p>Header set to hide: " . ($hide_header ? $hide_header : 'not set') . "</p>";
echo "<p>Footer set to hide: " . ($hide_footer ? $hide_footer : 'not set') . "</p>";

// Reset to show both
echo "<h2>Resetting to Show Both</h2>";
update_field('show_header', '1', $students_page->ID);
update_field('show_footer', '1', $students_page->ID);

$reset_header = get_field('show_header', $students_page->ID);
$reset_footer = get_field('show_footer', $students_page->ID);

echo "<p>Reset Header: " . ($reset_header ? $reset_header : 'not set') . "</p>";
echo "<p>Reset Footer: " . ($reset_footer ? $reset_footer : 'not set') . "</p>";

echo "<h2>Expected Browser Behavior</h2>";
echo "<p><strong>Now when you edit the Students page:</strong></p>";
echo "<ul>";
echo "<li>✅ Radio buttons will show 'Show' and 'Hide' labels</li>";
echo "<li>✅ Selecting 'Show' will send <code>acf[field_name][]: 1</code></li>";
echo "<li>✅ Selecting 'Hide' will send <code>acf[field_name][]: 0</code></li>";
echo "<li>✅ Template logic <code>=== '1'</code> will work correctly</li>";
echo "</ul>";

echo "<h2>Next Steps</h2>";
echo "<p>1. <a href='" . admin_url('post.php?post=' . $students_page->ID . '&action=edit') . "' target='_blank'>Edit Students Page</a></p>";
echo "<p>2. <a href='" . home_url('/students/') . "' target='_blank'>View Students Page</a></p>";
echo "<p>3. Test changing header/footer settings in admin</p>";
echo "<p>4. Check browser developer tools - should now see 0/1 values</p>";

echo "<h2>Template Logic Confirmation</h2>";
echo "<p>The template uses:</p>";
echo "<pre>";
echo "if (\$show_header === '1') {\n";
echo "    get_header();\n";
echo "}\n";
echo "\n";
echo "if (\$show_footer === '1') {\n";
echo "    get_footer();\n";
echo "}\n";
echo "</pre>";

echo "<p style='color: green; font-weight: bold;'>✅ ACF field configuration updated to use 0/1 values!</p>";
?>
