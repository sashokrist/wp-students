<?php
/**
 * Script to activate the Students Block plugin
 */

// Load WordPress
require_once 'wp-config.php';
require_once 'wp-load.php';

echo "<h1>Activating Students Block Plugin</h1>";

// Check if plugin is already active
$active_plugins = get_option('active_plugins');
$plugin_file = 'students-block/students-block.php';

if (in_array($plugin_file, $active_plugins)) {
    echo "<p style='color: green;'>✓ Plugin is already active</p>";
} else {
    // Activate the plugin
    $active_plugins[] = $plugin_file;
    update_option('active_plugins', $active_plugins);
    echo "<p style='color: green;'>✓ Plugin activated successfully</p>";
}

// Verify activation
$active_plugins = get_option('active_plugins');
if (in_array($plugin_file, $active_plugins)) {
    echo "<p style='color: green;'>✓ Plugin is now active</p>";
} else {
    echo "<p style='color: red;'>✗ Plugin activation failed</p>";
}

// Test if classes are available
if (class_exists('Students_Block')) {
    echo "<p style='color: green;'>✓ Students_Block class is available</p>";
} else {
    echo "<p style='color: red;'>✗ Students_Block class not available</p>";
}

if (class_exists('Students_Database')) {
    echo "<p style='color: green;'>✓ Students_Database class is available</p>";
} else {
    echo "<p style='color: red;'>✗ Students_Database class not available</p>";
}

// Test database functionality
try {
    $database = new Students_Database();
    $students = $database->get_students(array('limit' => 3));
    echo "<p style='color: green;'>✓ Database functionality working - Retrieved " . count($students) . " students</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database error: " . $e->getMessage() . "</p>";
}

echo "<h2>Plugin Information</h2>";
echo "<p><strong>Plugin File:</strong> $plugin_file</p>";
echo "<p><strong>Active Plugins:</strong></p>";
echo "<ul>";
foreach ($active_plugins as $plugin) {
    echo "<li>$plugin</li>";
}
echo "</ul>";

echo "<h2>Next Steps</h2>";
echo "<p>1. Go to <a href='http://localhost/students/wp-admin/plugins.php'>WordPress Admin > Plugins</a></p>";
echo "<p>2. You should see 'Students Block' in the list of plugins</p>";
echo "<p>3. Go to <a href='http://localhost/students/wp-admin/post-new.php'>Create a new post</a></p>";
echo "<p>4. Add the 'Students Display' block to your post</p>";
echo "<p>5. Configure the block settings in the sidebar</p>";
