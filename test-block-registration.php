<?php
/**
 * Test script to verify block registration
 */

// Load WordPress
require_once 'wp-config.php';
require_once 'wp-load.php';

// Manually include plugin files
require_once 'wp-content/plugins/students-block/students-block.php';

echo "<h1>Block Registration Test</h1>";

// Initialize the plugin
$students_block = new Students_Block();

// Check if block is registered
$registered_blocks = WP_Block_Type_Registry::get_instance()->get_all_registered();
$our_block = 'students-block/students-display';

echo "<h2>Registered Blocks</h2>";
echo "<p>Looking for block: <strong>$our_block</strong></p>";

if (isset($registered_blocks[$our_block])) {
    echo "<p style='color: green;'>✓ Block '$our_block' is registered!</p>";
    
    $block = $registered_blocks[$our_block];
    echo "<h3>Block Details:</h3>";
    echo "<ul>";
    echo "<li><strong>Name:</strong> " . $block->name . "</li>";
    echo "<li><strong>Title:</strong> " . $block->title . "</li>";
    echo "<li><strong>Category:</strong> " . $block->category . "</li>";
    echo "<li><strong>Attributes:</strong> " . count($block->attributes) . " attributes</li>";
    echo "</ul>";
} else {
    echo "<p style='color: red;'>✗ Block '$our_block' is NOT registered</p>";
    
    echo "<h3>Available Blocks:</h3>";
    echo "<ul>";
    foreach ($registered_blocks as $name => $block) {
        if (strpos($name, 'students') !== false || strpos($name, 'student') !== false) {
            echo "<li style='color: blue;'>$name - " . $block->title . "</li>";
        }
    }
    echo "</ul>";
}

// Check if the block.json file exists and is readable
echo "<h2>Block.json File Check</h2>";
$block_json_path = WP_CONTENT_DIR . '/plugins/students-block/build/block.json';
if (file_exists($block_json_path)) {
    echo "<p style='color: green;'>✓ Block.json file exists</p>";
    
    $block_json_content = file_get_contents($block_json_path);
    $block_json_data = json_decode($block_json_content, true);
    
    if ($block_json_data) {
        echo "<p style='color: green;'>✓ Block.json is valid JSON</p>";
        echo "<p><strong>Block Name:</strong> " . $block_json_data['name'] . "</p>";
        echo "<p><strong>Block Title:</strong> " . $block_json_data['title'] . "</p>";
    } else {
        echo "<p style='color: red;'>✗ Block.json is not valid JSON</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Block.json file does not exist</p>";
}

// Check if the JavaScript file exists
echo "<h2>JavaScript File Check</h2>";
$js_file_path = WP_CONTENT_DIR . '/plugins/students-block/build/index.js';
if (file_exists($js_file_path)) {
    echo "<p style='color: green;'>✓ JavaScript file exists</p>";
    echo "<p><strong>File size:</strong> " . filesize($js_file_path) . " bytes</p>";
} else {
    echo "<p style='color: red;'>✗ JavaScript file does not exist</p>";
}

// Check if CSS files exist
echo "<h2>CSS Files Check</h2>";
$editor_css_path = WP_CONTENT_DIR . '/plugins/students-block/build/editor.css';
$style_css_path = WP_CONTENT_DIR . '/plugins/students-block/build/style.css';

if (file_exists($editor_css_path)) {
    echo "<p style='color: green;'>✓ Editor CSS file exists</p>";
} else {
    echo "<p style='color: red;'>✗ Editor CSS file does not exist</p>";
}

if (file_exists($style_css_path)) {
    echo "<p style='color: green;'>✓ Style CSS file exists</p>";
} else {
    echo "<p style='color: red;'>✗ Style CSS file does not exist</p>";
}

echo "<h2>Next Steps</h2>";
echo "<p>If the block is registered but not appearing in the editor:</p>";
echo "<ol>";
echo "<li>Clear your browser cache</li>";
echo "<li>Try refreshing the WordPress admin</li>";
echo "<li>Check the browser console for JavaScript errors</li>";
echo "<li>Try searching for 'Students' or 'Display' in the block inserter</li>";
echo "</ol>";
