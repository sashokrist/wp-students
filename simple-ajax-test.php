<?php
require_once 'wp-config.php';
require_once 'wp-load.php';

echo "<h1>Simple AJAX Test</h1>";

// Check if the plugin is active
$active_plugins = get_option('active_plugins');
echo "<p><strong>Active Plugins:</strong></p>";
echo "<ul>";
foreach ($active_plugins as $plugin) {
    echo "<li>$plugin</li>";
}
echo "</ul>";

// Check if our AJAX action is registered
global $wp_filter;
if (isset($wp_filter['wp_ajax_get_students'])) {
    echo "<p style='color: green;'>✓ AJAX action 'get_students' is registered</p>";
} else {
    echo "<p style='color: red;'>✗ AJAX action 'get_students' is NOT registered</p>";
}

if (isset($wp_filter['wp_ajax_nopriv_get_students'])) {
    echo "<p style='color: green;'>✓ AJAX action 'wp_ajax_nopriv_get_students' is registered</p>";
} else {
    echo "<p style='color: red;'>✗ AJAX action 'wp_ajax_nopriv_get_students' is NOT registered</p>";
}

// Test the database directly
echo "<h2>Database Test</h2>";
global $wpdb;
$students = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}students LIMIT 3");
echo "<p><strong>Students in database:</strong> " . count($students) . "</p>";
foreach ($students as $student) {
    echo "<p>- {$student->first_name} {$student->last_name} ({$student->student_id})</p>";
}

echo "<h2>AJAX URL</h2>";
$ajax_url = admin_url('admin-ajax.php');
echo "<p><strong>AJAX URL:</strong> $ajax_url</p>";

echo "<h2>Nonce Test</h2>";
$nonce = wp_create_nonce('students_block_nonce');
echo "<p><strong>Nonce:</strong> $nonce</p>";
echo "<p><strong>Nonce verification:</strong> " . (wp_verify_nonce($nonce, 'students_block_nonce') ? 'Valid' : 'Invalid') . "</p>";
