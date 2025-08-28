<?php
/**
 * Convert ACF Fields to 0/1 Values Script
 * 
 * This script converts the ACF fields to use 0/1 values instead of show/hide
 * and updates the template logic accordingly
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>Converting ACF Fields to 0/1 Values</h1>";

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

// Convert current values to 0/1
echo "<h2>Converting Current Values</h2>";

$current_header = get_field('show_header', $students_page->ID);
$current_footer = get_field('show_footer', $students_page->ID);

echo "<p><strong>Current Header:</strong> " . ($current_header ? $current_header : 'not set') . "</p>";
echo "<p><strong>Current Footer:</strong> " . ($current_footer ? $current_footer : 'not set') . "</p>";

// Convert show/hide to 1/0
$new_header = ($current_header === 'show' || $current_header === '1') ? '1' : '0';
$new_footer = ($current_footer === 'show' || $current_footer === '1') ? '1' : '0';

echo "<p><strong>Converting Header:</strong> $current_header → $new_header</p>";
echo "<p><strong>Converting Footer:</strong> $current_footer → $new_footer</p>";

// Update the fields with 0/1 values
$header_result = update_field('show_header', $new_header, $students_page->ID);
$footer_result = update_field('show_footer', $new_footer, $students_page->ID);

echo "<p>Header update result: " . ($header_result ? 'success' : 'failed') . "</p>";
echo "<p>Footer update result: " . ($footer_result ? 'success' : 'failed') . "</p>";

// Verify the conversion
$final_header = get_field('show_header', $students_page->ID);
$final_footer = get_field('show_footer', $students_page->ID);

echo "<h2>Verification</h2>";
echo "<p><strong>Final Header:</strong> " . ($final_header ? $final_header : 'not set') . "</p>";
echo "<p><strong>Final Footer:</strong> " . ($final_footer ? $final_footer : 'not set') . "</p>";

// Test the new template logic
$header_should_show = ($final_header === '1');
$footer_should_show = ($final_footer === '1');

echo "<h2>New Template Logic Test</h2>";
echo "<p><strong>Header should show:</strong> " . ($header_should_show ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Footer should show:</strong> " . ($footer_should_show ? 'YES' : 'NO') . "</p>";

// Update the template logic
echo "<h2>Updating Template Logic</h2>";

$template_file = get_template_directory() . '/page-students.php';
if (file_exists($template_file)) {
    $template_content = file_get_contents($template_file);
    
    // Replace the old logic with new 0/1 logic
    $old_logic = "if (\$show_header !== 'hide') {";
    $new_logic = "if (\$show_header === '1') {";
    
    $old_footer_logic = "if (\$show_footer !== 'hide') {";
    $new_footer_logic = "if (\$show_footer === '1') {";
    
    $updated_content = str_replace($old_logic, $new_logic, $template_content);
    $updated_content = str_replace($old_footer_logic, $new_footer_logic, $updated_content);
    
    // Write the updated content back to the file
    $write_result = file_put_contents($template_file, $updated_content);
    
    if ($write_result !== false) {
        echo "<p style='color: green;'>✅ Template updated successfully</p>";
        echo "<p><strong>Old Logic:</strong> <code>if (\$show_header !== 'hide')</code></p>";
        echo "<p><strong>New Logic:</strong> <code>if (\$show_header === '1')</code></p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to update template</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Template file not found</p>";
}

// Test setting different values
echo "<h2>Testing Different Values</h2>";

// Test setting both to 1 (show)
echo "<h3>Setting both to 1 (show)</h3>";
update_field('show_header', '1', $students_page->ID);
update_field('show_footer', '1', $students_page->ID);

$test_header_1 = get_field('show_header', $students_page->ID);
$test_footer_1 = get_field('show_footer', $students_page->ID);

echo "<p>Header: " . ($test_header_1 ? $test_header_1 : 'not set') . " (should show)</p>";
echo "<p>Footer: " . ($test_footer_1 ? $test_footer_1 : 'not set') . " (should show)</p>";

// Test setting both to 0 (hide)
echo "<h3>Setting both to 0 (hide)</h3>";
update_field('show_header', '0', $students_page->ID);
update_field('show_footer', '0', $students_page->ID);

$test_header_0 = get_field('show_header', $students_page->ID);
$test_footer_0 = get_field('show_footer', $students_page->ID);

echo "<p>Header: " . ($test_header_0 ? $test_header_0 : 'not set') . " (should hide)</p>";
echo "<p>Footer: " . ($test_footer_0 ? $test_footer_0 : 'not set') . " (should hide)</p>";

// Reset to show both
echo "<h3>Resetting to show both</h3>";
update_field('show_header', '1', $students_page->ID);
update_field('show_footer', '1', $students_page->ID);

$final_test_header = get_field('show_header', $students_page->ID);
$final_test_footer = get_field('show_footer', $students_page->ID);

echo "<p>Final Header: " . ($final_test_header ? $final_test_header : 'not set') . "</p>";
echo "<p>Final Footer: " . ($final_test_footer ? $final_test_footer : 'not set') . "</p>";

echo "<h2>Browser Developer Tools Expected Values</h2>";
echo "<p><strong>Now the browser should send:</strong></p>";
echo "<ul>";
echo "<li>When 'Show' is selected: <code>acf[field_name][]: 1</code></li>";
echo "<li>When 'Hide' is selected: <code>acf[field_name][]: 0</code></li>";
echo "</ul>";

echo "<h2>Updated Template Logic</h2>";
echo "<p>The template now uses:</p>";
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
echo "<p>3. Test changing the header/footer settings in the admin</p>";
echo "<p>4. Check browser developer tools to see 0/1 values being sent</p>";

echo "<h2>Expected Behavior</h2>";
echo "<p>When you edit the Students page and change the header/footer settings:</p>";
echo "<ul>";
echo "<li>✅ Browser will send <code>acf[field_name][]: 1</code> for 'Show'</li>";
echo "<li>✅ Browser will send <code>acf[field_name][]: 0</code> for 'Hide'</li>";
echo "<li>✅ Template will check for <code>=== '1'</code> to show header/footer</li>";
echo "<li>✅ Template will hide header/footer when value is not '1'</li>";
echo "</ul>";
?>
