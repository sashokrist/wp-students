<?php
/**
 * Show ACF Database Location Script
 * 
 * This script shows exactly where ACF field values are stored
 * in the WordPress database
 */

// Load WordPress
require_once '../../../wp-config.php';
require_once '../../../wp-load.php';

echo "<h1>ACF Field Database Storage Location</h1>";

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

// Show database table and field information
echo "<h2>Database Storage Location</h2>";

global $wpdb;

// Get all meta fields for the Students page
$meta_fields = $wpdb->get_results($wpdb->prepare(
    "SELECT meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d ORDER BY meta_key",
    $students_page->ID
));

echo "<h3>All Meta Fields for Students Page (ID: {$students_page->ID})</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color: #f0f0f0;'>";
echo "<th>Meta Key</th>";
echo "<th>Meta Value</th>";
echo "<th>Description</th>";
echo "</tr>";

foreach ($meta_fields as $meta) {
    $description = '';
    
    // Identify ACF fields
    if (strpos($meta->meta_key, 'show_header') !== false) {
        $description = 'ACF Field: Header visibility setting';
    } elseif (strpos($meta->meta_key, 'show_footer') !== false) {
        $description = 'ACF Field: Footer visibility setting';
    } elseif (strpos($meta->meta_key, '_show_header') !== false) {
        $description = 'ACF Field Key: Internal ACF reference';
    } elseif (strpos($meta->meta_key, '_show_footer') !== false) {
        $description = 'ACF Field Key: Internal ACF reference';
    } elseif ($meta->meta_key === '_wp_page_template') {
        $description = 'WordPress: Page template setting';
    } elseif ($meta->meta_key === '_edit_lock') {
        $description = 'WordPress: Edit lock (prevents concurrent editing)';
    } elseif ($meta->meta_key === '_edit_last') {
        $description = 'WordPress: Last editor user ID';
    } else {
        $description = 'Other meta field';
    }
    
    echo "<tr>";
    echo "<td><code>" . esc_html($meta->meta_key) . "</code></td>";
    echo "<td><code>" . esc_html($meta->meta_value) . "</code></td>";
    echo "<td>" . esc_html($description) . "</td>";
    echo "</tr>";
}

echo "</table>";

// Show specific ACF field storage
echo "<h3>ACF Field Storage Details</h3>";

// Get ACF field keys
$acf_field_keys = $wpdb->get_results($wpdb->prepare(
    "SELECT meta_key, meta_value FROM {$wpdb->postmeta} 
     WHERE post_id = %d AND meta_key LIKE '_show_%'",
    $students_page->ID
));

echo "<h4>ACF Field Keys (Internal References)</h4>";
echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color: #f0f0f0;'>";
echo "<th>Field Key</th>";
echo "<th>Field Value</th>";
echo "<th>Purpose</th>";
echo "</tr>";

foreach ($acf_field_keys as $field_key) {
    $purpose = '';
    if (strpos($field_key->meta_key, '_show_header') !== false) {
        $purpose = 'Internal ACF reference for show_header field';
    } elseif (strpos($field_key->meta_key, '_show_footer') !== false) {
        $purpose = 'Internal ACF reference for show_footer field';
    }
    
    echo "<tr>";
    echo "<td><code>" . esc_html($field_key->meta_key) . "</code></td>";
    echo "<td><code>" . esc_html($field_key->meta_value) . "</code></td>";
    echo "<td>" . esc_html($purpose) . "</td>";
    echo "</tr>";
}

echo "</table>";

// Show the actual field values
echo "<h4>ACF Field Values (User Data)</h4>";
$acf_field_values = $wpdb->get_results($wpdb->prepare(
    "SELECT meta_key, meta_value FROM {$wpdb->postmeta} 
     WHERE post_id = %d AND meta_key IN ('show_header', 'show_footer')",
    $students_page->ID
));

echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color: #f0f0f0;'>";
echo "<th>Field Name</th>";
echo "<th>Field Value</th>";
echo "<th>Meaning</th>";
echo "</tr>";

foreach ($acf_field_values as $field_value) {
    $meaning = '';
    if ($field_value->meta_key === 'show_header') {
        $meaning = $field_value->meta_value === '1' ? 'Show header' : 'Hide header';
    } elseif ($field_value->meta_key === 'show_footer') {
        $meaning = $field_value->meta_value === '1' ? 'Show footer' : 'Hide footer';
    }
    
    echo "<tr>";
    echo "<td><code>" . esc_html($field_value->meta_key) . "</code></td>";
    echo "<td><code>" . esc_html($field_value->meta_value) . "</code></td>";
    echo "<td>" . esc_html($meaning) . "</td>";
    echo "</tr>";
}

echo "</table>";

// Show database table structure
echo "<h3>Database Table Structure</h3>";
echo "<p><strong>Table:</strong> <code>{$wpdb->postmeta}</code></p>";
echo "<p><strong>Table Description:</strong> WordPress post meta table - stores custom fields for posts/pages</p>";

$table_structure = $wpdb->get_results("DESCRIBE {$wpdb->postmeta}");
echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color: #f0f0f0;'>";
echo "<th>Column</th>";
echo "<th>Type</th>";
echo "<th>Null</th>";
echo "<th>Key</th>";
echo "<th>Default</th>";
echo "<th>Extra</th>";
echo "</tr>";

foreach ($table_structure as $column) {
    echo "<tr>";
    echo "<td><code>" . esc_html($column->Field) . "</code></td>";
    echo "<td>" . esc_html($column->Type) . "</td>";
    echo "<td>" . esc_html($column->Null) . "</td>";
    echo "<td>" . esc_html($column->Key) . "</td>";
    echo "<td>" . esc_html($column->Default) . "</td>";
    echo "<td>" . esc_html($column->Extra) . "</td>";
    echo "</tr>";
}

echo "</table>";

// Show SQL query examples
echo "<h3>SQL Query Examples</h3>";

echo "<h4>1. Get all ACF fields for Students page:</h4>";
echo "<pre><code>";
echo "SELECT meta_key, meta_value \n";
echo "FROM {$wpdb->postmeta} \n";
echo "WHERE post_id = {$students_page->ID} \n";
echo "AND (meta_key LIKE 'show_%' OR meta_key LIKE '_show_%');";
echo "</code></pre>";

echo "<h4>2. Get specific ACF field value:</h4>";
echo "<pre><code>";
echo "SELECT meta_value \n";
echo "FROM {$wpdb->postmeta} \n";
echo "WHERE post_id = {$students_page->ID} \n";
echo "AND meta_key = 'show_header';";
echo "</code></pre>";

echo "<h4>3. Update ACF field value:</h4>";
echo "<pre><code>";
echo "UPDATE {$wpdb->postmeta} \n";
echo "SET meta_value = '0' \n";
echo "WHERE post_id = {$students_page->ID} \n";
echo "AND meta_key = 'show_header';";
echo "</code></pre>";

// Show how ACF stores field groups
echo "<h3>ACF Field Group Storage</h3>";
echo "<p><strong>Field Groups are stored in:</strong> <code>{$wpdb->posts}</code> table</p>";
echo "<p><strong>Post Type:</strong> <code>acf-field-group</code></p>";

$field_groups = $wpdb->get_results(
    "SELECT ID, post_title, post_name FROM {$wpdb->posts} 
     WHERE post_type = 'acf-field-group' AND post_status = 'publish'"
);

echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color: #f0f0f0;'>";
echo "<th>ID</th>";
echo "<th>Title</th>";
echo "<th>Name</th>";
echo "</tr>";

foreach ($field_groups as $group) {
    echo "<tr>";
    echo "<td>" . esc_html($group->ID) . "</td>";
    echo "<td>" . esc_html($group->post_title) . "</td>";
    echo "<td><code>" . esc_html($group->post_name) . "</code></td>";
    echo "</tr>";
}

echo "</table>";

echo "<h2>Summary</h2>";
echo "<p><strong>ACF field values (0/1) are stored in:</strong></p>";
echo "<ul>";
echo "<li><strong>Table:</strong> <code>{$wpdb->postmeta}</code></li>";
echo "<li><strong>Post ID:</strong> {$students_page->ID} (Students page)</li>";
echo "<li><strong>Field Names:</strong> <code>show_header</code>, <code>show_footer</code></li>";
echo "<li><strong>Field Values:</strong> <code>1</code> (show) or <code>0</code> (hide)</li>";
echo "<li><strong>Field Keys:</strong> <code>_show_header</code>, <code>_show_footer</code> (internal ACF references)</li>";
echo "</ul>";

echo "<h2>Links</h2>";
echo "<p><a href='" . admin_url('post.php?post=' . $students_page->ID . '&action=edit') . "' target='_blank'>Edit Students Page</a></p>";
echo "<p><a href='" . home_url('/students/') . "' target='_blank'>View Students Page</a></p>";
echo "<p><a href='" . admin_url('edit.php?post_type=acf-field-group') . "' target='_blank'>ACF Field Groups</a></p>";
?>
