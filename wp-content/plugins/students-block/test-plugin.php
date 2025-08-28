<?php
/**
 * Test file for Students Block Plugin
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    define('ABSPATH', dirname(dirname(dirname(dirname(__FILE__)))) . '/');
    require_once ABSPATH . 'wp-config.php';
}

echo "<h1>Students Block Plugin Test</h1>";

// Test if classes exist
if (class_exists('Students_Block')) {
    echo "<p style='color: green;'>✓ Students_Block class exists</p>";
} else {
    echo "<p style='color: red;'>✗ Students_Block class not found</p>";
}

if (class_exists('Students_Database')) {
    echo "<p style='color: green;'>✓ Students_Database class exists</p>";
} else {
    echo "<p style='color: red;'>✗ Students_Database class not found</p>";
}

// Test database connection
try {
    global $wpdb;
    $result = $wpdb->get_var("SELECT 1");
    if ($result) {
        echo "<p style='color: green;'>✓ Database connection successful</p>";
    } else {
        echo "<p style='color: red;'>✗ Database connection failed</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database error: " . $e->getMessage() . "</p>";
}

// Test if tables exist
$tables = array(
    $wpdb->prefix . 'students',
    $wpdb->prefix . 'courses',
    $wpdb->prefix . 'enrollments',
    $wpdb->prefix . 'grades'
);

foreach ($tables as $table) {
    $exists = $wpdb->get_var("SHOW TABLES LIKE '$table'");
    if ($exists) {
        echo "<p style='color: green;'>✓ Table $table exists</p>";
    } else {
        echo "<p style='color: red;'>✗ Table $table does not exist</p>";
    }
}

// Test plugin constants
if (defined('STUDENTS_BLOCK_VERSION')) {
    echo "<p style='color: green;'>✓ STUDENTS_BLOCK_VERSION constant defined: " . STUDENTS_BLOCK_VERSION . "</p>";
} else {
    echo "<p style='color: red;'>✗ STUDENTS_BLOCK_VERSION constant not defined</p>";
}

if (defined('STUDENTS_BLOCK_PLUGIN_DIR')) {
    echo "<p style='color: green;'>✓ STUDENTS_BLOCK_PLUGIN_DIR constant defined: " . STUDENTS_BLOCK_PLUGIN_DIR . "</p>";
} else {
    echo "<p style='color: red;'>✗ STUDENTS_BLOCK_PLUGIN_DIR constant not defined</p>";
}

echo "<h2>Plugin Files Check</h2>";

$files = array(
    'students-block.php',
    'includes/class-students-block.php',
    'includes/class-students-database.php',
    'templates/students-display.php',
    'src/block.json',
    'src/index.js',
    'src/frontend.js',
    'src/style.css',
    'src/editor.css'
);

foreach ($files as $file) {
    $filepath = STUDENTS_BLOCK_PLUGIN_DIR . $file;
    if (file_exists($filepath)) {
        echo "<p style='color: green;'>✓ File exists: $file</p>";
    } else {
        echo "<p style='color: red;'>✗ File missing: $file</p>";
    }
}

echo "<h2>WordPress Hooks Check</h2>";

// Check if our hooks are registered
global $wp_filter;

$hooks_to_check = array(
    'init',
    'enqueue_block_editor_assets',
    'wp_enqueue_scripts',
    'wp_ajax_get_students',
    'wp_ajax_enroll_student',
    'wp_ajax_add_grade'
);

foreach ($hooks_to_check as $hook) {
    if (isset($wp_filter[$hook])) {
        echo "<p style='color: green;'>✓ Hook '$hook' has callbacks registered</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Hook '$hook' has no callbacks</p>";
    }
}
