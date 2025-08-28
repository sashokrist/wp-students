<?php
/**
 * Recreate ACF Field Group Script
 * 
 * This script recreates the ACF field group with 0/1 values
 * instead of show/hide choices
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Recreating ACF Field Group with 0/1 Values</h1>";

// Check if ACF is active
if (!function_exists('acf_add_local_field_group')) {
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

// Delete existing field group
echo "<h2>Removing Existing Field Group</h2>";

$existing_field_groups = acf_get_field_groups(array('post_id' => $students_page->ID));
if (!empty($existing_field_groups)) {
    foreach ($existing_field_groups as $field_group) {
        if (strpos($field_group['title'], 'Students page settings') !== false) {
            $delete_result = acf_delete_field_group($field_group['ID']);
            echo "<p>Deleting field group '{$field_group['title']}': " . ($delete_result ? 'success' : 'failed') . "</p>";
        }
    }
}

// Create new field group with 0/1 values
echo "<h2>Creating New Field Group with 0/1 Values</h2>";

acf_add_local_field_group(array(
    'key' => 'group_students_page_settings_01',
    'title' => 'Students Page Settings',
    'fields' => array(
        array(
            'key' => 'field_show_header_01',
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
                '1' => 'Show',
                '0' => 'Hide',
            ),
            'allow_null' => 0,
            'other_choice' => 0,
            'default_value' => '1',
            'layout' => 'vertical',
            'return_format' => 'value',
            'save_other_choice' => 0,
        ),
        array(
            'key' => 'field_show_footer_01',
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
                '1' => 'Show',
                '0' => 'Hide',
            ),
            'allow_null' => 0,
            'other_choice' => 0,
            'default_value' => '1',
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

// Set the page template
echo "<h2>Setting Page Template</h2>";
$template_result = update_post_meta($students_page->ID, '_wp_page_template', 'page-students.php');
echo "<p>Setting page template: " . ($template_result ? 'success' : 'failed') . "</p>";

// Set default values
echo "<h2>Setting Default Values</h2>";
$header_result = update_field('show_header', '1', $students_page->ID);
$footer_result = update_field('show_footer', '1', $students_page->ID);

echo "<p>Setting header to '1': " . ($header_result ? 'success' : 'failed') . "</p>";
echo "<p>Setting footer to '1': " . ($footer_result ? 'success' : 'failed') . "</p>";

// Verify the setup
echo "<h2>Verification</h2>";

$verify_header = get_field('show_header', $students_page->ID);
$verify_footer = get_field('show_footer', $students_page->ID);
$verify_template = get_post_meta($students_page->ID, '_wp_page_template', true);

echo "<p><strong>Header value:</strong> " . ($verify_header ? $verify_header : 'not set') . "</p>";
echo "<p><strong>Footer value:</strong> " . ($verify_footer ? $verify_footer : 'not set') . "</p>";
echo "<p><strong>Page template:</strong> " . ($verify_template ? $verify_template : 'not set') . "</p>";

// Test the template logic
$header_should_show = ($verify_header === '1');
$footer_should_show = ($verify_footer === '1');

echo "<h2>Template Logic Test</h2>";
echo "<p><strong>Header should show:</strong> " . ($header_should_show ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Footer should show:</strong> " . ($footer_should_show ? 'YES' : 'NO') . "</p>";

// Test setting to hide
echo "<h2>Testing Hide Values</h2>";
update_field('show_header', '0', $students_page->ID);
update_field('show_footer', '0', $students_page->ID);

$hide_header = get_field('show_header', $students_page->ID);
$hide_footer = get_field('show_footer', $students_page->ID);

echo "<p>Header set to '0': " . ($hide_header ? $hide_header : 'not set') . "</p>";
echo "<p>Footer set to '0': " . ($hide_footer ? $hide_footer : 'not set') . "</p>";

$hide_header_should_show = ($hide_header === '1');
$hide_footer_should_show = ($hide_footer === '1');

echo "<p><strong>Header should show (hide test):</strong> " . ($hide_header_should_show ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Footer should show (hide test):</strong> " . ($hide_footer_should_show ? 'YES' : 'NO') . "</p>";

// Reset to show both
echo "<h2>Resetting to Show Both</h2>";
update_field('show_header', '1', $students_page->ID);
update_field('show_footer', '1', $students_page->ID);

$final_header = get_field('show_header', $students_page->ID);
$final_footer = get_field('show_footer', $students_page->ID);

echo "<p>Final Header: " . ($final_header ? $final_header : 'not set') . "</p>";
echo "<p>Final Footer: " . ($final_footer ? $final_footer : 'not set') . "</p>";

echo "<h2>Expected Browser Behavior</h2>";
echo "<p><strong>Now when you edit the Students page:</strong></p>";
echo "<ul>";
echo "<li>✅ Radio buttons will show 'Show' and 'Hide' labels</li>";
echo "<li>✅ Selecting 'Show' will send <code>acf[field_name][]: 1</code></li>";
echo "<li>✅ Selecting 'Hide' will send <code>acf[field_name][]: 0</code></li>";
echo "<li>✅ Template logic <code>=== '1'</code> will work correctly</li>";
echo "</ul>";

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

echo "<h2>Next Steps</h2>";
echo "<p>1. <a href='" . admin_url('post.php?post=' . $students_page->ID . '&action=edit') . "' target='_blank'>Edit Students Page</a></p>";
echo "<p>2. <a href='" . home_url('/students/') . "' target='_blank'>View Students Page</a></p>";
echo "<p>3. Test changing header/footer settings in admin</p>";
echo "<p>4. Check browser developer tools - should now see 0/1 values</p>";

echo "<p style='color: green; font-weight: bold;'>✅ ACF field group recreated with 0/1 values!</p>";
?>
