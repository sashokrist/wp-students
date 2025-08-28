<?php
/**
 * Test script to verify AJAX endpoint
 */

// Load WordPress
require_once 'wp-config.php';
require_once 'wp-load.php';

// Manually include plugin files
require_once 'wp-content/plugins/students-block/students-block.php';

echo "<h1>AJAX Endpoint Test</h1>";

// Initialize the plugin
$students_block = new Students_Block();

// Create a test nonce
$nonce = wp_create_nonce('students_block_nonce');
echo "<p><strong>Test Nonce:</strong> $nonce</p>";

// Simulate AJAX request
$_POST['action'] = 'get_students';
$_POST['nonce'] = $nonce;
$_POST['limit'] = 5;
$_POST['offset'] = 0;
$_POST['orderby'] = 'last_name';
$_POST['order'] = 'ASC';

echo "<h2>Testing AJAX Handler</h2>";

// Capture the output
ob_start();
$students_block->ajax_get_students();
$output = ob_get_clean();

echo "<h3>AJAX Response:</h3>";
echo "<pre>" . htmlspecialchars($output) . "</pre>";

// Test with different parameters
echo "<h2>Testing with Status Filter</h2>";
$_POST['status'] = 'active';

ob_start();
$students_block->ajax_get_students();
$output = ob_get_clean();

echo "<h3>AJAX Response (Active Students):</h3>";
echo "<pre>" . htmlspecialchars($output) . "</pre>";

// Test with specific student ID
echo "<h2>Testing with Specific Student ID</h2>";
unset($_POST['status']);
$_POST['student_id'] = 'STU001';

ob_start();
$students_block->ajax_get_students();
$output = ob_get_clean();

echo "<h3>AJAX Response (Specific Student):</h3>";
echo "<pre>" . htmlspecialchars($output) . "</pre>";

echo "<h2>AJAX URL Check</h2>";
$ajax_url = admin_url('admin-ajax.php');
echo "<p><strong>AJAX URL:</strong> $ajax_url</p>";

echo "<h2>Next Steps</h2>";
echo "<p>If the AJAX responses look correct, the block should now work in the editor.</p>";
echo "<p>Try refreshing the WordPress admin and testing the block again.</p>";
