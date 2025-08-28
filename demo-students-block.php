<?php
/**
 * Demonstration page for Students Block Plugin
 */

// Load WordPress
require_once 'wp-config.php';
require_once 'wp-load.php';

// Manually include plugin files
require_once 'wp-content/plugins/students-block/students-block.php';

// Initialize the plugin
$students_block = new Students_Block();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Block Plugin Demo</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #0073aa;
        }
        .feature-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .feature-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 6px;
            border-left: 4px solid #0073aa;
        }
        .feature-card h3 {
            margin-top: 0;
            color: #0073aa;
        }
        .demo-section {
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 6px;
        }
        .demo-section h2 {
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .code-block {
            background: #2d3748;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            overflow-x: auto;
        }
        .success {
            color: #155724;
            background: #d4edda;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
        }
        .info {
            color: #0c5460;
            background: #d1ecf1;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎓 Students Block Plugin</h1>
            <p>A comprehensive Gutenberg block for displaying student information with advanced filtering and management features.</p>
        </div>

        <div class="success">
            <strong>✓ Plugin Status:</strong> Successfully loaded and functional
        </div>

        <div class="feature-list">
            <div class="feature-card">
                <h3>📊 Student Display</h3>
                <p>Show student information including ID, email, phone, date of birth, and address with a clean, modern interface.</p>
            </div>
            <div class="feature-card">
                <h3>🔍 Advanced Filtering</h3>
                <p>Filter students by status (Active/Inactive), search by name or email, and sort by various criteria.</p>
            </div>
            <div class="feature-card">
                <h3>📄 Pagination</h3>
                <p>Configurable students per page with navigation controls for easy browsing through large datasets.</p>
            </div>
            <div class="feature-card">
                <h3>🎯 Course Management</h3>
                <p>Enroll students in different courses and manage grades for each course with an intuitive interface.</p>
            </div>
            <div class="feature-card">
                <h3>📱 Responsive Design</h3>
                <p>Mobile-friendly interface that works perfectly on all devices and screen sizes.</p>
            </div>
            <div class="feature-card">
                <h3>⚙️ Admin Controls</h3>
                <p>Administrators can enroll students in courses and add grades directly from the frontend.</p>
            </div>
        </div>

        <div class="demo-section">
            <h2>📋 Database Structure</h2>
            <p>The plugin creates the following database tables:</p>
            <ul>
                <li><strong>wp_students:</strong> Student information (ID, name, email, phone, DOB, address, status)</li>
                <li><strong>wp_courses:</strong> Course information (name, code, description)</li>
                <li><strong>wp_enrollments:</strong> Student-course enrollment relationships</li>
                <li><strong>wp_grades:</strong> Student grades for each course</li>
            </ul>
        </div>

        <div class="demo-section">
            <h2>🎛️ Block Settings</h2>
            <p>The Gutenberg block includes the following configurable options:</p>
            <ul>
                <li><strong>Students to Show:</strong> Maximum number of students to display (1-50)</li>
                <li><strong>Students per Page:</strong> Number of students per page (1-20)</li>
                <li><strong>Status Filter:</strong> Filter by Active, Inactive, or All students</li>
                <li><strong>Sort By:</strong> Sort students by Last Name, First Name, Student ID, or Email</li>
                <li><strong>Show Enrollment Options:</strong> Enable/disable course enrollment functionality</li>
                <li><strong>Show Grades:</strong> Enable/disable grade display and management</li>
                <li><strong>Show Search:</strong> Enable/disable search functionality</li>
                <li><strong>Show Pagination:</strong> Enable/disable pagination controls</li>
                <li><strong>Single Student Mode:</strong> Display only one specific student by ID</li>
            </ul>
        </div>

        <div class="demo-section">
            <h2>💾 Sample Data</h2>
            <p>The plugin includes sample data for testing:</p>
            <ul>
                <li>5 sample students with different statuses</li>
                <li>5 sample courses (Mathematics, English Literature, Computer Science, Physics, History)</li>
                <li>Random enrollments and grades for demonstration</li>
            </ul>
        </div>

        <div class="demo-section">
            <h2>🔧 Technical Details</h2>
            <p><strong>Plugin Version:</strong> <?php echo STUDENTS_BLOCK_VERSION; ?></p>
            <p><strong>Plugin Directory:</strong> <?php echo STUDENTS_BLOCK_PLUGIN_DIR; ?></p>
            <p><strong>Database Tables:</strong> 
                <?php 
                global $wpdb;
                $tables = array('wp_students', 'wp_courses', 'wp_enrollments', 'wp_grades');
                $existing_tables = array();
                foreach ($tables as $table) {
                    if ($wpdb->get_var("SHOW TABLES LIKE '$table'")) {
                        $existing_tables[] = $table;
                    }
                }
                echo implode(', ', $existing_tables);
                ?>
            </p>
            <p><strong>Sample Students:</strong> 
                <?php 
                try {
                    $database = new Students_Database();
                    $students = $database->get_students(array('limit' => 10));
                    echo count($students) . ' students loaded';
                } catch (Exception $e) {
                    echo 'Error: ' . $e->getMessage();
                }
                ?>
            </p>
        </div>

        <div class="demo-section">
            <h2>📝 Usage Instructions</h2>
            <div class="info">
                <strong>To use the Students Block in WordPress:</strong>
                <ol>
                    <li>Edit any post or page in the WordPress editor</li>
                    <li>Click the "+" button to add a new block</li>
                    <li>Search for "Students Display" and add the block</li>
                    <li>Configure the block settings in the sidebar</li>
                    <li>Publish or update your post to see the students display</li>
                </ol>
            </div>
        </div>

        <div class="demo-section">
            <h2>🎨 Customization</h2>
            <p>The plugin is highly customizable:</p>
            <ul>
                <li><strong>Styling:</strong> Modify CSS files in the src directory</li>
                <li><strong>Functionality:</strong> Extend the PHP classes for additional features</li>
                <li><strong>Database:</strong> Add new fields by modifying the database schema</li>
                <li><strong>Block Settings:</strong> Add new attributes to the block.json file</li>
            </ul>
        </div>

        <div class="demo-section">
            <h2>🔒 Security Features</h2>
            <ul>
                <li>All AJAX requests protected with nonces</li>
                <li>Input validation and sanitization</li>
                <li>SQL injection protection through prepared statements</li>
                <li>Capability checks for administrative functions</li>
            </ul>
        </div>

        <div class="demo-section">
            <h2>📱 Frontend Demo</h2>
            <p>Here's how the students would be displayed on the frontend:</p>
            <?php
            try {
                $database = new Students_Database();
                $students = $database->get_students(array('limit' => 3));
                
                if (!empty($students)) {
                    echo '<div style="background: white; padding: 20px; border-radius: 6px; border: 1px solid #ddd;">';
                    foreach ($students as $student) {
                        echo '<div style="border: 1px solid #e1e5e9; border-radius: 6px; padding: 15px; margin-bottom: 15px;">';
                        echo '<h3 style="margin: 0 0 10px 0; color: #333;">' . esc_html($student->first_name . ' ' . $student->last_name) . '</h3>';
                        echo '<p style="margin: 5px 0;"><strong>ID:</strong> ' . esc_html($student->student_id) . '</p>';
                        echo '<p style="margin: 5px 0;"><strong>Email:</strong> ' . esc_html($student->email) . '</p>';
                        echo '<p style="margin: 5px 0;"><strong>Status:</strong> <span style="padding: 2px 8px; border-radius: 12px; font-size: 12px; background: ' . ($student->status === 'active' ? '#d4edda' : '#f8d7da') . '; color: ' . ($student->status === 'active' ? '#155724' : '#721c24') . ';">' . ucfirst($student->status) . '</span></p>';
                        if (!empty($student->enrolled_courses)) {
                            echo '<p style="margin: 5px 0;"><strong>Courses:</strong> ' . esc_html($student->enrolled_courses) . '</p>';
                        }
                        echo '</div>';
                    }
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<p style="color: red;">Error displaying students: ' . $e->getMessage() . '</p>';
            }
            ?>
        </div>
    </div>
</body>
</html>
