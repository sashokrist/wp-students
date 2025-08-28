<?php
/**
 * Test page to verify block AJAX functionality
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
<html>
<head>
    <title>Students Block AJAX Test</title>
    <script src="<?php echo admin_url('admin-ajax.php'); ?>"></script>
</head>
<body>
    <h1>Students Block AJAX Test</h1>
    
    <div id="test-results"></div>
    
    <script>
        // Test AJAX functionality
        async function testAjax() {
            const resultsDiv = document.getElementById('test-results');
            
            try {
                // Create form data
                const formData = new FormData();
                formData.append('action', 'get_students');
                formData.append('nonce', '<?php echo wp_create_nonce('students_block_nonce'); ?>');
                formData.append('limit', 5);
                formData.append('offset', 0);
                formData.append('orderby', 'last_name');
                formData.append('order', 'ASC');
                
                // Make AJAX request
                const response = await fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    resultsDiv.innerHTML = '<p style="color: green;">✓ AJAX request successful!</p>';
                    resultsDiv.innerHTML += '<h3>Students Data:</h3>';
                    resultsDiv.innerHTML += '<ul>';
                    data.data.students.forEach(student => {
                        resultsDiv.innerHTML += `<li>${student.first_name} ${student.last_name} (${student.student_id}) - ${student.status}</li>`;
                    });
                    resultsDiv.innerHTML += '</ul>';
                    resultsDiv.innerHTML += `<p><strong>Total students:</strong> ${data.data.total}</p>`;
                } else {
                    resultsDiv.innerHTML = '<p style="color: red;">✗ AJAX request failed</p>';
                    resultsDiv.innerHTML += '<p>Response: ' + JSON.stringify(data) + '</p>';
                }
            } catch (error) {
                resultsDiv.innerHTML = '<p style="color: red;">✗ AJAX request error: ' + error.message + '</p>';
            }
        }
        
        // Run test when page loads
        window.onload = testAjax;
    </script>
    
    <h2>Plugin Status</h2>
    <p><strong>Plugin Active:</strong> <?php echo is_plugin_active('students-block/students-block.php') ? 'Yes' : 'No'; ?></p>
    <p><strong>AJAX URL:</strong> <?php echo admin_url('admin-ajax.php'); ?></p>
    <p><strong>Nonce:</strong> <?php echo wp_create_nonce('students_block_nonce'); ?></p>
    
    <h2>Database Check</h2>
    <?php
    global $wpdb;
    $students = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}students LIMIT 3");
    echo "<p><strong>Students in database:</strong> " . count($students) . "</p>";
    foreach ($students as $student) {
        echo "<p>- {$student->first_name} {$student->last_name} ({$student->student_id})</p>";
    }
    ?>
    
    <h2>Next Steps</h2>
    <p>If the AJAX test above shows success, the block should work in the WordPress editor.</p>
    <p>Try refreshing the WordPress admin and testing the block again.</p>
</body>
</html>
