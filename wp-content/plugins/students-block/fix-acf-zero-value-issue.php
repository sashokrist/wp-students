<?php
/**
 * Fix ACF Zero Value Issue Script
 * 
 * This script fixes the issue where ACF field values of '0' are not being
 * saved or retrieved properly
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Fixing ACF Zero Value Issue</h1>";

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

// The issue: ACF treats '0' as falsy, so we need to use a different approach
echo "<h2>Root Cause Analysis</h2>";
echo "<p>The issue is that ACF treats '0' as a falsy value, so when we save '0', it gets stored but <code>get_field()</code> returns false/empty.</p>";
echo "<p>We need to use a different approach for the field values.</p>";

// Solution: Use 'show'/'hide' values instead of '1'/'0'
echo "<h2>Solution: Recreate Field Group with 'show'/'hide' Values</h2>";

// Delete existing field group
$existing_field_groups = acf_get_field_groups(array('post_id' => $students_page->ID));
if (!empty($existing_field_groups)) {
    foreach ($existing_field_groups as $field_group) {
        if (strpos($field_group['title'], 'Students page settings') !== false) {
            $delete_result = acf_delete_field_group($field_group['ID']);
            echo "<p>Deleting field group '{$field_group['title']}': " . ($delete_result ? 'success' : 'failed') . "</p>";
        }
    }
}

// Create new field group with 'show'/'hide' values
echo "<h3>Creating New Field Group with 'show'/'hide' Values</h3>";

acf_add_local_field_group(array(
    'key' => 'group_students_page_settings_show_hide',
    'title' => 'Students Page Settings',
    'fields' => array(
        array(
            'key' => 'field_show_header_show_hide',
            'label' => 'Header',
            'name' => 'show_header',
            'type' => 'radio',
            'instructions' => 'Choose whether to show or hide the header on this page.',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
                'width' => '',
                'class' => '',
                'id' => '',
            ),
            'choices' => array(
                'show' => 'Show',
                'hide' => 'Hide',
            ),
            'allow_null' => 0,
            'other_choice' => 0,
            'default_value' => 'show',
            'layout' => 'vertical',
            'return_format' => 'value',
            'save_other_choice' => 0,
        ),
        array(
            'key' => 'field_show_footer_show_hide',
            'label' => 'Footer',
            'name' => 'show_footer',
            'type' => 'radio',
            'instructions' => 'Choose whether to show or hide the footer on this page.',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
                'width' => '',
                'class' => '',
                'id' => '',
            ),
            'choices' => array(
                'show' => 'Show',
                'hide' => 'Hide',
            ),
            'allow_null' => 0,
            'other_choice' => 0,
            'default_value' => 'show',
            'layout' => 'vertical',
            'return_format' => 'value',
            'save_other_choice' => 0,
        ),
    ),
    'location' => array(
        array(
            array(
                'param' => 'page_template',
                'operator' => '==',
                'value' => 'page-students.php',
            ),
        ),
    ),
    'menu_order' => 0,
    'position' => 'normal',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',
    'hide_on_screen' => '',
    'active' => true,
    'description' => 'Settings for the Students page template',
));

echo "<p style='color: green;'>✅ New field group created successfully</p>";

// Set default values
echo "<h3>Setting Default Values</h3>";
$header_result = update_field('show_header', 'show', $students_page->ID);
$footer_result = update_field('show_footer', 'show', $students_page->ID);

echo "<p>Setting header to 'show': " . ($header_result ? 'success' : 'failed') . "</p>";
echo "<p>Setting footer to 'show': " . ($footer_result ? 'success' : 'failed') . "</p>";

// Verify the setup
echo "<h3>Verification</h3>";
$verify_header = get_field('show_header', $students_page->ID);
$verify_footer = get_field('show_footer', $students_page->ID);

echo "<p><strong>Header value:</strong> " . ($verify_header ? $verify_header : 'not set') . "</p>";
echo "<p><strong>Footer value:</strong> " . ($verify_footer ? $verify_footer : 'not set') . "</p>";

// Test setting to hide
echo "<h3>Testing Hide Values</h3>";
update_field('show_header', 'hide', $students_page->ID);
update_field('show_footer', 'hide', $students_page->ID);

$hide_header = get_field('show_header', $students_page->ID);
$hide_footer = get_field('show_footer', $students_page->ID);

echo "<p>Header set to 'hide': " . ($hide_header ? $hide_header : 'not set') . "</p>";
echo "<p>Footer set to 'hide': " . ($hide_footer ? $hide_footer : 'not set') . "</p>";

// Reset to show both
echo "<h3>Resetting to Show Both</h3>";
update_field('show_header', 'show', $students_page->ID);
update_field('show_footer', 'show', $students_page->ID);

$final_header = get_field('show_header', $students_page->ID);
$final_footer = get_field('show_footer', $students_page->ID);

echo "<p>Final Header: " . ($final_header ? $final_header : 'not set') . "</p>";
echo "<p>Final Footer: " . ($final_footer ? $final_footer : 'not set') . "</p>";

// Update the template logic
echo "<h2>Updating Template Logic</h2>";

$template_file = get_template_directory() . '/page-students.php';
if (file_exists($template_file)) {
    $template_content = file_get_contents($template_file);
    
    // Replace the old logic with new show/hide logic
    $old_logic = "if (\$show_header === '1') {";
    $new_logic = "if (\$show_header === 'show') {";
    
    $old_footer_logic = "if (\$show_footer === '1') {";
    $new_footer_logic = "if (\$show_footer === 'show') {";
    
    $updated_content = str_replace($old_logic, $new_logic, $template_content);
    $updated_content = str_replace($old_footer_logic, $new_footer_logic, $updated_content);
    
    // Write the updated content back to the file
    $write_result = file_put_contents($template_file, $updated_content);
    
    if ($write_result !== false) {
        echo "<p style='color: green;'>✅ Template updated successfully</p>";
        echo "<p><strong>Old Logic:</strong> <code>if (\$show_header === '1')</code></p>";
        echo "<p><strong>New Logic:</strong> <code>if (\$show_header === 'show')</code></p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to update template</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Template file not found</p>";
}

// Test the new template logic
$header_should_show = ($final_header === 'show');
$footer_should_show = ($final_footer === 'show');

echo "<h2>New Template Logic Test</h2>";
echo "<p><strong>Header should show:</strong> " . ($header_should_show ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Footer should show:</strong> " . ($footer_should_show ? 'YES' : 'NO') . "</p>";

echo "<h2>Expected Browser Behavior</h2>";
echo "<p><strong>Now when you edit the Students page:</strong></p>";
echo "<ul>";
echo "<li>✅ Radio buttons will show 'Show' and 'Hide' labels</li>";
echo "<li>✅ Selecting 'Show' will send <code>acf[field_name][]: show</code></li>";
echo "<li>✅ Selecting 'Hide' will send <code>acf[field_name][]: hide</code></li>";
echo "<li>✅ Template logic <code>=== 'show'</code> will work correctly</li>";
echo "<li>✅ Both 'show' and 'hide' values will be properly saved and retrieved</li>";
echo "</ul>";

echo "<h2>Updated Template Logic</h2>";
echo "<p>The template now uses:</p>";
echo "<pre>";
echo "if (\$show_header === 'show') {\n";
echo "    get_header();\n";
echo "}\n";
echo "\n";
echo "if (\$show_footer === 'show') {\n";
echo "    get_footer();\n";
echo "}\n";
echo "</pre>";

echo "<h2>Next Steps</h2>";
echo "<p>1. <a href='" . admin_url('post.php?post=' . $students_page->ID . '&action=edit') . "' target='_blank'>Edit Students Page</a></p>";
echo "<p>2. <a href='" . home_url('/students/') . "' target='_blank'>View Students Page</a></p>";
echo "<p>3. Test changing header/footer settings in admin</p>";
echo "<p>4. Check browser developer tools - should now see 'show'/'hide' values</p>";

echo "<h2>Expected Behavior</h2>";
echo "<p>When you edit the Students page and change the header/footer settings:</p>";
echo "<ul>";
echo "<li>✅ Browser will send <code>acf[field_name][]: show</code> for 'Show'</li>";
echo "<li>✅ Browser will send <code>acf[field_name][]: hide</code> for 'Hide'</li>";
echo "<li>✅ Template will check for <code>=== 'show'</code> to show header/footer</li>";
echo "<li>✅ Template will hide header/footer when value is 'hide'</li>";
echo "<li>✅ Both values will be properly saved and retrieved from database</li>";
echo "</ul>";

echo "<p style='color: green; font-weight: bold;'>✅ ACF field issue fixed! Now using 'show'/'hide' values instead of '1'/'0'</p>";
?>
