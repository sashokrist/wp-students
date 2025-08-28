<?php
/**
 * Plugin Name: Students Block
 * Description: A Gutenberg block to display student information with filtering and pagination options.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * Text Domain: students-block
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('STUDENTS_BLOCK_VERSION', '1.0.0');
define('STUDENTS_BLOCK_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('STUDENTS_BLOCK_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include required files
require_once STUDENTS_BLOCK_PLUGIN_DIR . 'includes/class-students-block.php';
require_once STUDENTS_BLOCK_PLUGIN_DIR . 'includes/class-students-database.php';

// Initialize the plugin
function students_block_init() {
    new Students_Block();
}
add_action('plugins_loaded', 'students_block_init');

// Activation hook
register_activation_hook(__FILE__, 'students_block_activate');
function students_block_activate() {
    $database = new Students_Database();
    $database->create_tables();
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'students_block_deactivate');
function students_block_deactivate() {
    // Cleanup if needed
}
