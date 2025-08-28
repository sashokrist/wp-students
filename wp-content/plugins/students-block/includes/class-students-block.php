<?php
/**
 * Main Students Block class
 */

class Students_Block {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_ajax_get_students', array($this, 'ajax_get_students'));
        add_action('wp_ajax_nopriv_get_students', array($this, 'ajax_get_students'));
        add_action('wp_ajax_enroll_student', array($this, 'ajax_enroll_student'));
        add_action('wp_ajax_add_grade', array($this, 'ajax_add_grade'));
    }
    
    /**
     * Initialize the plugin
     */
    public function init() {
        // Register block
        register_block_type(
            STUDENTS_BLOCK_PLUGIN_DIR . 'build/block.json',
            array(
                'render_callback' => array($this, 'render_block'),
                'attributes' => array(
                    'studentsToShow' => array(
                        'type' => 'number',
                        'default' => 10
                    ),
                    'statusFilter' => array(
                        'type' => 'string',
                        'default' => ''
                    ),
                    'studentsPerPage' => array(
                        'type' => 'number',
                        'default' => 5
                    ),
                    'sortBy' => array(
                        'type' => 'string',
                        'default' => 'last_name'
                    ),
                    'showEnrollment' => array(
                        'type' => 'boolean',
                        'default' => true
                    ),
                    'showGrades' => array(
                        'type' => 'boolean',
                        'default' => true
                    ),
                    'showSingleStudent' => array(
                        'type' => 'boolean',
                        'default' => false
                    ),
                    'specificStudentId' => array(
                        'type' => 'string',
                        'default' => ''
                    ),
                    'showPagination' => array(
                        'type' => 'boolean',
                        'default' => true
                    ),
                    'showSearch' => array(
                        'type' => 'boolean',
                        'default' => true
                    )
                )
            )
        );
        
        // Enqueue scripts and styles
        add_action('enqueue_block_editor_assets', array($this, 'enqueue_editor_assets'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
    }
    
    /**
     * Enqueue editor assets
     */
    public function enqueue_editor_assets() {
        wp_enqueue_script(
            'students-block-editor',
            STUDENTS_BLOCK_PLUGIN_URL . 'build/index.js',
            array('wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n'),
            STUDENTS_BLOCK_VERSION,
            true
        );
        
        wp_enqueue_style(
            'students-block-editor-style',
            STUDENTS_BLOCK_PLUGIN_URL . 'build/editor.css',
            array(),
            STUDENTS_BLOCK_VERSION
        );
        
        // Localize script with AJAX URL and nonce
        wp_localize_script('students-block-editor', 'studentsBlockAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('students_block_nonce')
        ));
        
        // Add inline script to ensure studentsBlockAjax is available
        wp_add_inline_script('students-block-editor', 'window.studentsBlockAjax = window.studentsBlockAjax || ' . json_encode(array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('students_block_nonce')
        )) . ';', 'before');
    }
    
    /**
     * Enqueue frontend assets
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_script(
            'students-block-frontend',
            STUDENTS_BLOCK_PLUGIN_URL . 'src/frontend.js',
            array('jquery'),
            STUDENTS_BLOCK_VERSION,
            true
        );
        
        wp_enqueue_style(
            'students-block-frontend-style',
            STUDENTS_BLOCK_PLUGIN_URL . 'build/style.css',
            array(),
            STUDENTS_BLOCK_VERSION
        );
        
        // Localize script
        wp_localize_script('students-block-frontend', 'studentsBlockAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('students_block_nonce')
        ));
    }
    
    /**
     * Render the block
     */
    public function render_block($attributes, $content) {
        $database = new Students_Database();
        
        // Get current page
        $current_page = isset($_GET['students_page']) ? max(1, intval($_GET['students_page'])) : 1;
        $offset = ($current_page - 1) * $attributes['studentsPerPage'];
        
        // Build query args
        $args = array(
            'limit' => $attributes['studentsPerPage'],
            'offset' => $offset,
            'orderby' => $attributes['sortBy'],
            'order' => 'ASC'
        );
        
        // Apply filters
        if (!empty($attributes['statusFilter'])) {
            $args['status'] = $attributes['statusFilter'];
        }
        
        if ($attributes['showSingleStudent'] && !empty($attributes['specificStudentId'])) {
            $args['student_id'] = $attributes['specificStudentId'];
        }
        
        // Get students
        $students = $database->get_students($args);
        $total_students = $database->get_students_count($args);
        $total_pages = ceil($total_students / $attributes['studentsPerPage']);
        
        // Start output buffering
        ob_start();
        
        // Include the template
        include STUDENTS_BLOCK_PLUGIN_DIR . 'templates/students-display.php';
        
        return ob_get_clean();
    }
    
    /**
     * AJAX handler for getting students
     */
    public function ajax_get_students() {
        check_ajax_referer('students_block_nonce', 'nonce');
        
        $database = new Students_Database();
        
        $args = array(
            'limit' => isset($_POST['limit']) ? intval($_POST['limit']) : 10,
            'offset' => isset($_POST['offset']) ? intval($_POST['offset']) : 0,
            'orderby' => isset($_POST['orderby']) ? sanitize_text_field($_POST['orderby']) : 'last_name',
            'order' => isset($_POST['order']) ? sanitize_text_field($_POST['order']) : 'ASC'
        );
        
        if (!empty($_POST['status'])) {
            $args['status'] = sanitize_text_field($_POST['status']);
        }
        
        if (!empty($_POST['search'])) {
            $args['search'] = sanitize_text_field($_POST['search']);
        }
        
        if (!empty($_POST['student_id'])) {
            $args['student_id'] = sanitize_text_field($_POST['student_id']);
        }
        
        $students = $database->get_students($args);
        $total = $database->get_students_count($args);
        
        wp_send_json_success(array(
            'students' => $students,
            'total' => $total
        ));
    }
    
    /**
     * AJAX handler for enrolling a student
     */
    public function ajax_enroll_student() {
        check_ajax_referer('students_block_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Insufficient permissions');
        }
        
        $student_id = intval($_POST['student_id']);
        $course_id = intval($_POST['course_id']);
        
        if (!$student_id || !$course_id) {
            wp_send_json_error('Invalid student or course ID');
        }
        
        $database = new Students_Database();
        $result = $database->enroll_student($student_id, $course_id);
        
        if ($result) {
            wp_send_json_success('Student enrolled successfully');
        } else {
            wp_send_json_error('Failed to enroll student');
        }
    }
    
    /**
     * AJAX handler for adding a grade
     */
    public function ajax_add_grade() {
        check_ajax_referer('students_block_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Insufficient permissions');
        }
        
        $student_id = intval($_POST['student_id']);
        $course_id = intval($_POST['course_id']);
        $grade = floatval($_POST['grade']);
        
        if (!$student_id || !$course_id || $grade < 0 || $grade > 100) {
            wp_send_json_error('Invalid data provided');
        }
        
        $database = new Students_Database();
        $result = $database->add_grade($student_id, $course_id, $grade);
        
        if ($result) {
            wp_send_json_success('Grade added successfully');
        } else {
            wp_send_json_error('Failed to add grade');
        }
    }
}
