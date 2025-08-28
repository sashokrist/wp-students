<?php
/**
 * Test file for Students Block Plugin
 */

// Load WordPress
require_once 'wp-config.php';
require_once 'wp-load.php';

// Manually include plugin files
require_once 'wp-content/plugins/students-block/students-block.php';

echo "<h1>Students Block Plugin Test</h1>";

// Check if plugin is loaded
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

// Check if plugin constants are defined
if (defined('STUDENTS_BLOCK_VERSION')) {
    echo "<p style='color: green;'>✓ STUDENTS_BLOCK_VERSION: " . STUDENTS_BLOCK_VERSION . "</p>";
} else {
    echo "<p style='color: red;'>✗ STUDENTS_BLOCK_VERSION not defined</p>";
}

if (defined('STUDENTS_BLOCK_PLUGIN_DIR')) {
    echo "<p style='color: green;'>✓ STUDENTS_BLOCK_PLUGIN_DIR: " . STUDENTS_BLOCK_PLUGIN_DIR . "</p>";
} else {
    echo "<p style='color: red;'>✗ STUDENTS_BLOCK_PLUGIN_DIR not defined</p>";
}

// Test database connection
global $wpdb;
$result = $wpdb->get_var("SELECT 1");
if ($result) {
    echo "<p style='color: green;'>✓ Database connection successful</p>";
} else {
    echo "<p style='color: red;'>✗ Database connection failed</p>";
}

// Check if tables exist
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

// Test if we can create a database instance
try {
    $database = new Students_Database();
    echo "<p style='color: green;'>✓ Students_Database instance created successfully</p>";
    
    // Test getting students
    $students = $database->get_students(array('limit' => 5));
    if (is_array($students)) {
        echo "<p style='color: green;'>✓ Retrieved " . count($students) . " students</p>";
    } else {
        echo "<p style='color: red;'>✗ Failed to retrieve students</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error creating database instance: " . $e->getMessage() . "</p>";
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
    $filepath = WP_CONTENT_DIR . '/plugins/students-block/' . $file;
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

echo "<h2>Block Registration Test</h2>";

// Check if our block is registered
$registered_blocks = WP_Block_Type_Registry::get_instance()->get_all_registered();
$our_block = 'students-block/students-display';

if (isset($registered_blocks[$our_block])) {
    echo "<p style='color: green;'>✓ Block '$our_block' is registered</p>";
} else {
    echo "<p style='color: red;'>✗ Block '$our_block' is not registered</p>";
}
