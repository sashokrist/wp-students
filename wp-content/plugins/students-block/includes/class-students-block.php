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
        
        // Register custom post types
        add_action('init', array($this, 'register_student_post_type'));
        add_action('init', array($this, 'register_course_post_type'));
        add_action('init', array($this, 'register_student_taxonomies'));
        add_action('init', array($this, 'register_course_taxonomies'));
        add_action('add_meta_boxes', array($this, 'add_student_meta_boxes'));
        add_action('add_meta_boxes', array($this, 'add_course_meta_boxes'));
        add_action('save_post', array($this, 'save_student_meta'));
        add_action('save_post', array($this, 'save_course_meta'));
        
        // Auto-sync students from database to custom post type
        add_action('wp_ajax_sync_students_to_posts', array($this, 'ajax_sync_students_to_posts'));
        add_action('wp_ajax_nopriv_sync_students_to_posts', array($this, 'ajax_sync_students_to_posts'));
        
        // Add admin notices and sync functionality
        add_action('admin_notices', array($this, 'admin_notices'));
        add_action('admin_footer', array($this, 'admin_footer_scripts'));
    }
    
    /**
     * Register Student Custom Post Type
     */
    public function register_student_post_type() {
        $labels = array(
            'name'                  => _x('Students', 'Post type general name', 'students-block'),
            'singular_name'         => _x('Student', 'Post type singular name', 'students-block'),
            'menu_name'             => _x('Students', 'Admin Menu text', 'students-block'),
            'name_admin_bar'        => _x('Student', 'Add New on Toolbar', 'students-block'),
            'add_new'               => __('Add New', 'students-block'),
            'add_new_item'          => __('Add New Student', 'students-block'),
            'new_item'              => __('New Student', 'students-block'),
            'edit_item'             => __('Edit Student', 'students-block'),
            'view_item'             => __('View Student', 'students-block'),
            'all_items'             => __('All Students', 'students-block'),
            'search_items'          => __('Search Students', 'students-block'),
            'parent_item_colon'     => __('Parent Students:', 'students-block'),
            'not_found'             => __('No students found.', 'students-block'),
            'not_found_in_trash'    => __('No students found in Trash.', 'students-block'),
            'featured_image'        => _x('Student Photo', 'Overrides the "Featured Image" phrase', 'students-block'),
            'set_featured_image'    => _x('Set student photo', 'Overrides the "Set featured image" phrase', 'students-block'),
            'remove_featured_image' => _x('Remove student photo', 'Overrides the "Remove featured image" phrase', 'students-block'),
            'use_featured_image'    => _x('Use as student photo', 'Overrides the "Use as featured image" phrase', 'students-block'),
            'archives'              => _x('Student archives', 'The post type archive label used in nav menus', 'students-block'),
            'insert_into_item'      => _x('Insert into student', 'Overrides the "Insert into post" phrase', 'students-block'),
            'uploaded_to_this_item' => _x('Uploaded to this student', 'Overrides the "Uploaded to this post" phrase', 'students-block'),
            'filter_items_list'     => _x('Filter students list', 'Screen reader text for the filter links', 'students-block'),
            'items_list_navigation' => _x('Students list navigation', 'Screen reader text for the pagination', 'students-block'),
            'items_list'            => _x('Students list', 'Screen reader text for the items list', 'students-block'),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array('slug' => 'student'),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 5,
            'menu_icon'          => 'dashicons-admin-users',
            'supports'           => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
            'show_in_rest'       => true,
        );

        register_post_type('student', $args);
    }

    /**
     * Register Course Custom Post Type
     */
    public function register_course_post_type() {
        $labels = array(
            'name'                  => _x('Courses', 'Post type general name', 'students-block'),
            'singular_name'         => _x('Course', 'Post type singular name', 'students-block'),
            'menu_name'             => _x('Courses', 'Admin Menu text', 'students-block'),
            'name_admin_bar'        => _x('Course', 'Add New on Toolbar', 'students-block'),
            'add_new'               => __('Add New', 'students-block'),
            'add_new_item'          => __('Add New Course', 'students-block'),
            'new_item'              => __('New Course', 'students-block'),
            'edit_item'             => __('Edit Course', 'students-block'),
            'view_item'             => __('View Course', 'students-block'),
            'all_items'             => __('All Courses', 'students-block'),
            'search_items'          => __('Search Courses', 'students-block'),
            'parent_item_colon'     => __('Parent Courses:', 'students-block'),
            'not_found'             => __('No courses found.', 'students-block'),
            'not_found_in_trash'    => __('No courses found in Trash.', 'students-block'),
            'featured_image'        => _x('Course Image', 'Overrides the "Featured Image" phrase', 'students-block'),
            'set_featured_image'    => _x('Set course image', 'Overrides the "Set featured image" phrase', 'students-block'),
            'remove_featured_image' => _x('Remove course image', 'Overrides the "Remove featured image" phrase', 'students-block'),
            'use_featured_image'    => _x('Use as course image', 'Overrides the "Use as featured image" phrase', 'students-block'),
            'archives'              => _x('Course archives', 'The post type archive label used in nav menus', 'students-block'),
            'insert_into_item'      => _x('Insert into course', 'Overrides the "Insert into post" phrase', 'students-block'),
            'uploaded_to_this_item' => _x('Uploaded to this course', 'Overrides the "Uploaded to this post" phrase', 'students-block'),
            'filter_items_list'     => _x('Filter courses list', 'Screen reader text for the filter links', 'students-block'),
            'items_list_navigation' => _x('Courses list navigation', 'Screen reader text for the pagination', 'students-block'),
            'items_list'            => _x('Courses list', 'Screen reader text for the items list', 'students-block'),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array('slug' => 'course'),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 6,
            'menu_icon'          => 'dashicons-book-alt',
            'supports'           => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
            'show_in_rest'       => true,
        );

        register_post_type('course', $args);
    }

    /**
     * Register Student Taxonomies
     */
    public function register_student_taxonomies() {
        // Register Enrolled Subjects taxonomy
        $labels = array(
            'name'              => _x('Enrolled Subjects', 'taxonomy general name', 'students-block'),
            'singular_name'     => _x('Enrolled Subject', 'taxonomy singular name', 'students-block'),
            'search_items'      => __('Search Enrolled Subjects', 'students-block'),
            'all_items'         => __('All Enrolled Subjects', 'students-block'),
            'parent_item'       => __('Parent Enrolled Subject', 'students-block'),
            'parent_item_colon' => __('Parent Enrolled Subject:', 'students-block'),
            'edit_item'         => __('Edit Enrolled Subject', 'students-block'),
            'update_item'       => __('Update Enrolled Subject', 'students-block'),
            'add_new_item'      => __('Add New Enrolled Subject', 'students-block'),
            'new_item_name'     => __('New Enrolled Subject Name', 'students-block'),
            'menu_name'         => __('Enrolled Subjects', 'students-block'),
        );

        $args = array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'enrolled-subject'),
            'show_in_rest'      => true,
        );

        register_taxonomy('enrolled_subject', array('student'), $args);

        // Register Student Status taxonomy
        $status_labels = array(
            'name'              => _x('Student Status', 'taxonomy general name', 'students-block'),
            'singular_name'     => _x('Student Status', 'taxonomy singular name', 'students-block'),
            'search_items'      => __('Search Student Statuses', 'students-block'),
            'all_items'         => __('All Student Statuses', 'students-block'),
            'edit_item'         => __('Edit Student Status', 'students-block'),
            'update_item'       => __('Update Student Status', 'students-block'),
            'add_new_item'      => __('Add New Student Status', 'students-block'),
            'new_item_name'     => __('New Student Status Name', 'students-block'),
            'menu_name'         => __('Student Status', 'students-block'),
        );

        $status_args = array(
            'hierarchical'      => false,
            'labels'            => $status_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'student-status'),
            'show_in_rest'      => true,
        );

        register_taxonomy('student_status', array('student'), $status_args);
    }

    /**
     * Register Course Taxonomies
     */
    public function register_course_taxonomies() {
        // Register Course Category taxonomy
        $labels = array(
            'name'              => _x('Course Categories', 'taxonomy general name', 'students-block'),
            'singular_name'     => _x('Course Category', 'taxonomy singular name', 'students-block'),
            'search_items'      => __('Search Course Categories', 'students-block'),
            'all_items'         => __('All Course Categories', 'students-block'),
            'parent_item'       => __('Parent Course Category', 'students-block'),
            'parent_item_colon' => __('Parent Course Category:', 'students-block'),
            'edit_item'         => __('Edit Course Category', 'students-block'),
            'update_item'       => __('Update Course Category', 'students-block'),
            'add_new_item'      => __('Add New Course Category', 'students-block'),
            'new_item_name'     => __('New Course Category Name', 'students-block'),
            'menu_name'         => __('Course Categories', 'students-block'),
        );

        $args = array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'course-category'),
            'show_in_rest'      => true,
        );

        register_taxonomy('course_category', array('course'), $args);

        // Register Course Level taxonomy
        $level_labels = array(
            'name'              => _x('Course Levels', 'taxonomy general name', 'students-block'),
            'singular_name'     => _x('Course Level', 'taxonomy singular name', 'students-block'),
            'search_items'      => __('Search Course Levels', 'students-block'),
            'all_items'         => __('All Course Levels', 'students-block'),
            'edit_item'         => __('Edit Course Level', 'students-block'),
            'update_item'       => __('Update Course Level', 'students-block'),
            'add_new_item'      => __('Add New Course Level', 'students-block'),
            'new_item_name'     => __('New Course Level Name', 'students-block'),
            'menu_name'         => __('Course Levels', 'students-block'),
        );

        $level_args = array(
            'hierarchical'      => false,
            'labels'            => $level_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'course-level'),
            'show_in_rest'      => true,
        );

        register_taxonomy('course_level', array('course'), $level_args);
    }

    /**
     * Add Student Meta Boxes
     */
    public function add_student_meta_boxes() {
        add_meta_box(
            'student_details',
            __('Student Details', 'students-block'),
            array($this, 'student_details_callback'),
            'student',
            'normal',
            'high'
        );
    }

    /**
     * Add Course Meta Boxes
     */
    public function add_course_meta_boxes() {
        add_meta_box(
            'course_details',
            __('Course Details', 'students-block'),
            array($this, 'course_details_callback'),
            'course',
            'normal',
            'high'
        );
    }

    /**
     * Student Details Meta Box Callback
     */
    public function student_details_callback($post) {
        wp_nonce_field('student_details_nonce', 'student_details_nonce');
        
        $student_id = get_post_meta($post->ID, '_student_id', true);
        $email = get_post_meta($post->ID, '_student_email', true);
        $phone = get_post_meta($post->ID, '_student_phone', true);
        $date_of_birth = get_post_meta($post->ID, '_student_dob', true);
        $address = get_post_meta($post->ID, '_student_address', true);
        $gpa = get_post_meta($post->ID, '_student_gpa', true);
        
        ?>
        <table class="form-table">
            <tr>
                <th><label for="student_id"><?php _e('Student ID', 'students-block'); ?></label></th>
                <td><input type="text" id="student_id" name="student_id" value="<?php echo esc_attr($student_id); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="student_email"><?php _e('Email', 'students-block'); ?></label></th>
                <td><input type="email" id="student_email" name="student_email" value="<?php echo esc_attr($email); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="student_phone"><?php _e('Phone', 'students-block'); ?></label></th>
                <td><input type="text" id="student_phone" name="student_phone" value="<?php echo esc_attr($phone); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="student_dob"><?php _e('Date of Birth', 'students-block'); ?></label></th>
                <td><input type="date" id="student_dob" name="student_dob" value="<?php echo esc_attr($date_of_birth); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="student_address"><?php _e('Address', 'students-block'); ?></label></th>
                <td><textarea id="student_address" name="student_address" rows="3" class="large-text"><?php echo esc_textarea($address); ?></textarea></td>
            </tr>
            <tr>
                <th><label for="student_gpa"><?php _e('GPA', 'students-block'); ?></label></th>
                <td><input type="number" id="student_gpa" name="student_gpa" value="<?php echo esc_attr($gpa); ?>" step="0.01" min="0" max="4" class="small-text" /></td>
            </tr>
        </table>
        <?php
    }

    /**
     * Save Student Meta
     */
    public function save_student_meta($post_id) {
        if (!isset($_POST['student_details_nonce']) || !wp_verify_nonce($_POST['student_details_nonce'], 'student_details_nonce')) {
            return;
        }
        
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        $fields = array(
            'student_id' => 'sanitize_text_field',
            'student_email' => 'sanitize_email',
            'student_phone' => 'sanitize_text_field',
            'student_dob' => 'sanitize_text_field',
            'student_address' => 'sanitize_textarea_field',
            'student_gpa' => 'floatval'
        );
        
        foreach ($fields as $field => $sanitize_callback) {
            if (isset($_POST[$field])) {
                $value = call_user_func($sanitize_callback, $_POST[$field]);
                update_post_meta($post_id, '_' . $field, $value);
            }
        }
    }
    
    /**
     * AJAX handler to sync students from database to custom post type
     */
    public function ajax_sync_students_to_posts() {
        check_ajax_referer('students_block_nonce', 'nonce');
        
        global $wpdb;
        
        // Get all students from the custom database table
        $students = $wpdb->get_results("
            SELECT * FROM {$wpdb->prefix}students 
            ORDER BY first_name, last_name
        ");
        
        $synced_count = 0;
        $updated_count = 0;
        $errors = array();
        
        foreach ($students as $student) {
            $full_name = trim($student->first_name . ' ' . $student->last_name);
            
            // Check if a student post already exists with this name
            $existing_post = get_page_by_title($full_name, OBJECT, 'student');
            
            // Create student data for the post
            $student_data = array(
                'title' => $full_name,
                'excerpt' => isset($student->bio) ? $student->bio : "Student ID: {$student->student_id}",
                'content' => isset($student->bio) ? $student->bio : "This is {$full_name}, a student with ID {$student->student_id}.",
                'student_id' => $student->student_id,
                'email' => $student->email,
                'phone' => $student->phone,
                'dob' => $student->date_of_birth,
                'address' => $student->address,
                'gpa' => isset($student->gpa) ? $student->gpa : 0.0,
                'status' => $student->status ?: 'Active'
            );
            
            if ($existing_post) {
                // Update existing post
                $post_data = array(
                    'ID' => $existing_post->ID,
                    'post_title' => $student_data['title'],
                    'post_content' => $student_data['content'],
                    'post_excerpt' => $student_data['excerpt'],
                    'post_status' => 'publish',
                    'post_type' => 'student'
                );
                
                $post_id = wp_update_post($post_data);
                
                if (is_wp_error($post_id)) {
                    $errors[] = "Error updating student '{$full_name}': " . $post_id->get_error_message();
                    continue;
                }
                
                $updated_count++;
            } else {
                // Create new post
                $post_data = array(
                    'post_title' => $student_data['title'],
                    'post_content' => $student_data['content'],
                    'post_excerpt' => $student_data['excerpt'],
                    'post_status' => 'publish',
                    'post_type' => 'student',
                    'post_author' => 1
                );
                
                $post_id = wp_insert_post($post_data);
                
                if (is_wp_error($post_id)) {
                    $errors[] = "Error creating student '{$full_name}': " . $post_id->get_error_message();
                    continue;
                }
                
                $synced_count++;
            }
            
            // Add custom meta fields
            update_post_meta($post_id, '_student_id', $student_data['student_id']);
            update_post_meta($post_id, '_student_email', $student_data['email']);
            update_post_meta($post_id, '_student_phone', $student_data['phone']);
            update_post_meta($post_id, '_student_dob', $student_data['dob']);
            update_post_meta($post_id, '_student_address', $student_data['address']);
            update_post_meta($post_id, '_student_gpa', $student_data['gpa']);
            
            // Add student status
            wp_set_object_terms($post_id, $student_data['status'], 'student_status');
            
            // Get enrolled courses for this student
            $enrolled_courses = $wpdb->get_results($wpdb->prepare("
                SELECT c.course_name 
                FROM {$wpdb->prefix}enrollments e
                JOIN {$wpdb->prefix}courses c ON e.course_id = c.id
                WHERE e.student_id = %d
            ", $student->id));
            
            if (!empty($enrolled_courses)) {
                $course_names = array();
                foreach ($enrolled_courses as $course) {
                    $course_names[] = $course->course_name;
                }
                
                // Add enrolled subjects
                wp_set_object_terms($post_id, $course_names, 'enrolled_subject');
            }
        }
        
        wp_send_json_success(array(
            'message' => "Sync completed. Created: $synced_count, Updated: $updated_count",
            'synced_count' => $synced_count,
            'updated_count' => $updated_count,
            'errors' => $errors
        ));
    }
    
    /**
     * Display admin notices
     */
    public function admin_notices() {
        $screen = get_current_screen();
        
        // Only show on student post type pages
        if ($screen && $screen->post_type === 'student') {
            global $wpdb;
            
            // Count students in database vs custom post type
            $db_students_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}students");
            $post_students_count = wp_count_posts('student')->publish;
            
            if ($db_students_count > $post_students_count) {
                echo '<div class="notice notice-warning is-dismissible">';
                echo '<p><strong>Students Block Plugin:</strong> There are ' . $db_students_count . ' students in the database but only ' . $post_students_count . ' in the custom post type. ';
                echo '<button type="button" class="button button-primary" id="sync-students-btn">Sync Students</button></p>';
                echo '</div>';
            }
        }
    }
    
    /**
     * Admin footer scripts for sync functionality
     */
    public function admin_footer_scripts() {
        $screen = get_current_screen();
        
        // Only show on student post type pages
        if ($screen && $screen->post_type === 'student') {
            ?>
            <script type="text/javascript">
            jQuery(document).ready(function($) {
                $('#sync-students-btn').on('click', function() {
                    var button = $(this);
                    var originalText = button.text();
                    
                    button.text('Syncing...').prop('disabled', true);
                    
                    $.ajax({
                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                        type: 'POST',
                        data: {
                            action: 'sync_students_to_posts',
                            nonce: '<?php echo wp_create_nonce('students_block_nonce'); ?>'
                        },
                        success: function(response) {
                            if (response.success) {
                                alert('Sync completed successfully!\n\n' + response.data.message);
                                location.reload();
                            } else {
                                alert('Sync failed: ' + response.data);
                            }
                        },
                        error: function() {
                            alert('Sync failed. Please try again.');
                        },
                        complete: function() {
                            button.text(originalText).prop('disabled', false);
                        }
                    });
                });
            });
            </script>
            <?php
        }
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

    /**
     * Course Details Meta Box Callback
     */
    public function course_details_callback($post) {
        wp_nonce_field('course_details_nonce', 'course_details_nonce');
        
        $course_code = get_post_meta($post->ID, '_course_code', true);
        $credits = get_post_meta($post->ID, '_course_credits', true);
        $instructor = get_post_meta($post->ID, '_course_instructor', true);
        $duration = get_post_meta($post->ID, '_course_duration', true);
        $prerequisites = get_post_meta($post->ID, '_course_prerequisites', true);
        $max_students = get_post_meta($post->ID, '_course_max_students', true);
        
        ?>
        <table class="form-table">
            <tr>
                <th><label for="course_code"><?php _e('Course Code', 'students-block'); ?></label></th>
                <td><input type="text" id="course_code" name="course_code" value="<?php echo esc_attr($course_code); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="course_credits"><?php _e('Credits', 'students-block'); ?></label></th>
                <td><input type="number" id="course_credits" name="course_credits" value="<?php echo esc_attr($credits); ?>" min="1" max="12" class="small-text" /></td>
            </tr>
            <tr>
                <th><label for="course_instructor"><?php _e('Instructor', 'students-block'); ?></label></th>
                <td><input type="text" id="course_instructor" name="course_instructor" value="<?php echo esc_attr($instructor); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="course_duration"><?php _e('Duration (weeks)', 'students-block'); ?></label></th>
                <td><input type="number" id="course_duration" name="course_duration" value="<?php echo esc_attr($duration); ?>" min="1" max="52" class="small-text" /></td>
            </tr>
            <tr>
                <th><label for="course_prerequisites"><?php _e('Prerequisites', 'students-block'); ?></label></th>
                <td><textarea id="course_prerequisites" name="course_prerequisites" rows="3" class="large-text"><?php echo esc_textarea($prerequisites); ?></textarea></td>
            </tr>
            <tr>
                <th><label for="course_max_students"><?php _e('Max Students', 'students-block'); ?></label></th>
                <td><input type="number" id="course_max_students" name="course_max_students" value="<?php echo esc_attr($max_students); ?>" min="1" max="100" class="small-text" /></td>
            </tr>
        </table>
        <?php
    }

    /**
     * Save Course Meta
     */
    public function save_course_meta($post_id) {
        if (!isset($_POST['course_details_nonce']) || !wp_verify_nonce($_POST['course_details_nonce'], 'course_details_nonce')) {
            return;
        }
        
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        $fields = array(
            'course_code' => 'sanitize_text_field',
            'course_credits' => 'intval',
            'course_instructor' => 'sanitize_text_field',
            'course_duration' => 'intval',
            'course_prerequisites' => 'sanitize_textarea_field',
            'course_max_students' => 'intval'
        );
        
        foreach ($fields as $field => $sanitize_callback) {
            if (isset($_POST[$field])) {
                $value = call_user_func($sanitize_callback, $_POST[$field]);
                update_post_meta($post_id, '_' . $field, $value);
            }
        }
    }
}
