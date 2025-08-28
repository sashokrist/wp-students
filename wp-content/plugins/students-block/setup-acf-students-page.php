<?php
/**
 * Setup ACF Fields and Students Page Script
 * 
 * This script helps set up the ACF fields for the Students page
 * and creates the Students page with the custom template
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Setting up ACF Fields and Students Page</h1>";

// Check if ACF is active
if (!function_exists('acf_get_field_groups')) {
    echo "<p style='color: red;'>❌ ACF Pro is not active. Please activate ACF Pro plugin first.</p>";
    exit;
}

echo "<p style='color: green;'>✅ ACF Pro is active</p>";

// Create ACF Field Group for Students Page Settings
$field_group = array(
    'key' => 'group_students_page_settings',
    'title' => 'Students Page Settings',
    'fields' => array(
        array(
            'key' => 'field_show_header',
            'label' => 'Header',
            'name' => 'show_header',
            'type' => 'radio',
            'instructions' => 'Choose whether to show or hide the header on the Students page',
            'required' => 0,
            'choices' => array(
                'show' => 'Show',
                'hide' => 'Hide',
            ),
            'default_value' => 'show',
            'layout' => 'horizontal',
        ),
        array(
            'key' => 'field_show_footer',
            'label' => 'Footer',
            'name' => 'show_footer',
            'type' => 'radio',
            'instructions' => 'Choose whether to show or hide the footer on the Students page',
            'required' => 0,
            'choices' => array(
                'show' => 'Show',
                'hide' => 'Hide',
            ),
            'default_value' => 'show',
            'layout' => 'horizontal',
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
);

// Try to create the field group
try {
    $field_group_id = acf_add_local_field_group($field_group);
    if ($field_group_id) {
        echo "<p style='color: green;'>✅ ACF Field Group created successfully</p>";
    } else {
        echo "<p style='color: orange;'>⚠ ACF Field Group may already exist</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: orange;'>⚠ ACF Field Group creation: " . $e->getMessage() . "</p>";
}

// Check if Students page already exists
$students_page = get_page_by_path('students');

if (!$students_page) {
    // Create the Students page
    $page_data = array(
        'post_title' => 'Students',
        'post_name' => 'students',
        'post_status' => 'publish',
        'post_type' => 'page',
        'post_content' => 'This page displays all students with customizable header and footer settings.',
        'page_template' => 'page-students.php'
    );
    
    $page_id = wp_insert_post($page_data);
    
    if ($page_id && !is_wp_error($page_id)) {
        echo "<p style='color: green;'>✅ Students page created successfully (ID: $page_id)</p>";
        
        // Set the page template
        update_post_meta($page_id, '_wp_page_template', 'page-students.php');
        
        // Set default ACF values
        update_field('show_header', 'show', $page_id);
        update_field('show_footer', 'show', $page_id);
        
        echo "<p style='color: green;'>✅ Page template and default ACF values set</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create Students page</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Students page already exists (ID: {$students_page->ID})</p>";
    
    // Update the page template if needed
    $current_template = get_post_meta($students_page->ID, '_wp_page_template', true);
    if ($current_template !== 'page-students.php') {
        update_post_meta($students_page->ID, '_wp_page_template', 'page-students.php');
        echo "<p style='color: green;'>✅ Updated page template to page-students.php</p>";
    }
    
    // Check if ACF fields exist, if not set defaults
    $show_header = get_field('show_header', $students_page->ID);
    $show_footer = get_field('show_footer', $students_page->ID);
    
    if (!$show_header) {
        update_field('show_header', 'show', $students_page->ID);
        echo "<p style='color: green;'>✅ Set default show_header value</p>";
    }
    
    if (!$show_footer) {
        update_field('show_footer', 'show', $students_page->ID);
        echo "<p style='color: green;'>✅ Set default show_footer value</p>";
    }
}

// Test the ACF fields
echo "<h2>Testing ACF Fields</h2>";

if ($students_page) {
    $test_show_header = get_field('show_header', $students_page->ID);
    $test_show_footer = get_field('show_footer', $students_page->ID);
    
    echo "<p><strong>Current ACF Values:</strong></p>";
    echo "<ul>";
    echo "<li>Show Header: " . ($test_show_header ? $test_show_header : 'not set') . "</li>";
    echo "<li>Show Footer: " . ($test_show_footer ? $test_show_footer : 'not set') . "</li>";
    echo "</ul>";
    
    // Test different values
    echo "<h3>Testing Field Values</h3>";
    
    // Test with header hidden
    update_field('show_header', 'hide', $students_page->ID);
    $test_hide_header = get_field('show_header', $students_page->ID);
    echo "<p>Header set to 'hide': " . $test_hide_header . "</p>";
    
    // Test with footer hidden
    update_field('show_footer', 'hide', $students_page->ID);
    $test_hide_footer = get_field('show_footer', $students_page->ID);
    echo "<p>Footer set to 'hide': " . $test_hide_footer . "</p>";
    
    // Reset to show both
    update_field('show_header', 'show', $students_page->ID);
    update_field('show_footer', 'show', $students_page->ID);
    echo "<p style='color: green;'>✅ Reset to show both header and footer</p>";
}

echo "<h2>Next Steps</h2>";
echo "<p>1. <a href='" . admin_url('edit.php?post_type=page') . "' target='_blank'>Go to Pages Admin</a></p>";
echo "<p>2. <a href='" . admin_url('post.php?post=' . ($students_page ? $students_page->ID : '') . '&action=edit') . "' target='_blank'>Edit Students Page</a></p>";
echo "<p>3. <a href='" . home_url('/students/') . "' target='_blank'>View Students Page</a></p>";
echo "<p>4. <a href='" . admin_url('edit.php?post_type=acf-field-group') . "' target='_blank'>Manage ACF Field Groups</a></p>";

echo "<h2>How to Use</h2>";
echo "<p><strong>To control header and footer visibility:</strong></p>";
echo "<ol>";
echo "<li>Go to Pages → Students</li>";
echo "<li>In the 'Students Page Settings' section, you'll see Header and Footer options</li>";
echo "<li>Choose 'Show' or 'Hide' for each</li>";
echo "<li>Update the page</li>";
echo "<li>Visit the Students page to see the changes</li>";
echo "</ol>";

echo "<h2>Template Features</h2>";
echo "<ul>";
echo "<li>✅ <strong>ACF Integration:</strong> Header and footer visibility controlled by ACF fields</li>";
echo "<li>✅ <strong>Students Quick Stats:</strong> Shows active students and available courses counts</li>";
echo "<li>✅ <strong>Plugin Template Notice:</strong> Shows which template is being used</li>";
echo "<li>✅ <strong>Student Cards:</strong> Displays all students with luxury car images</li>";
echo "<li>✅ <strong>Responsive Design:</strong> Works on all screen sizes</li>";
echo "<li>✅ <strong>Page Content:</strong> Supports WordPress page content above student list</li>";
echo "</ul>";
?>
