<?php
/**
 * Database handler for Students Block plugin
 */

class Students_Database {
    
    private $wpdb;
    private $students_table;
    private $courses_table;
    private $enrollments_table;
    private $grades_table;
    
    public function __construct() {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->students_table = $wpdb->prefix . 'students';
        $this->courses_table = $wpdb->prefix . 'courses';
        $this->enrollments_table = $wpdb->prefix . 'enrollments';
        $this->grades_table = $wpdb->prefix . 'grades';
    }
    
    /**
     * Create database tables
     */
    public function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Students table
        $students_table = $wpdb->prefix . 'students';
        $sql_students = "CREATE TABLE $students_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            student_id varchar(50) NOT NULL,
            first_name varchar(100) NOT NULL,
            last_name varchar(100) NOT NULL,
            email varchar(255) NOT NULL,
            phone varchar(20),
            date_of_birth date,
            address text,
            status enum('active', 'inactive') DEFAULT 'active',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY student_id (student_id),
            UNIQUE KEY email (email)
        ) $charset_collate;";
        
        // Courses table
        $courses_table = $wpdb->prefix . 'courses';
        $sql_courses = "CREATE TABLE $courses_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            course_name varchar(255) NOT NULL,
            course_code varchar(50) NOT NULL,
            description text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY course_code (course_code)
        ) $charset_collate;";
        
        // Enrollments table
        $enrollments_table = $wpdb->prefix . 'enrollments';
        $sql_enrollments = "CREATE TABLE $enrollments_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            student_id mediumint(9) NOT NULL,
            course_id mediumint(9) NOT NULL,
            enrollment_date datetime DEFAULT CURRENT_TIMESTAMP,
            status enum('enrolled', 'completed', 'dropped') DEFAULT 'enrolled',
            PRIMARY KEY (id),
            UNIQUE KEY student_course (student_id, course_id),
            FOREIGN KEY (student_id) REFERENCES $students_table(id) ON DELETE CASCADE,
            FOREIGN KEY (course_id) REFERENCES $courses_table(id) ON DELETE CASCADE
        ) $charset_collate;";
        
        // Grades table
        $grades_table = $wpdb->prefix . 'grades';
        $sql_grades = "CREATE TABLE $grades_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            student_id mediumint(9) NOT NULL,
            course_id mediumint(9) NOT NULL,
            grade decimal(5,2),
            grade_date datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY student_course_grade (student_id, course_id),
            FOREIGN KEY (student_id) REFERENCES $students_table(id) ON DELETE CASCADE,
            FOREIGN KEY (course_id) REFERENCES $courses_table(id) ON DELETE CASCADE
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_students);
        dbDelta($sql_courses);
        dbDelta($sql_enrollments);
        dbDelta($sql_grades);
        
        // Insert sample data
        $this->insert_sample_data();
    }
    
    /**
     * Insert sample data for testing
     */
    private function insert_sample_data() {
        global $wpdb;
        
        // Insert sample courses
        $courses = array(
            array('course_name' => 'Mathematics', 'course_code' => 'MATH101'),
            array('course_name' => 'English Literature', 'course_code' => 'ENG101'),
            array('course_name' => 'Computer Science', 'course_code' => 'CS101'),
            array('course_name' => 'Physics', 'course_code' => 'PHY101'),
            array('course_name' => 'History', 'course_code' => 'HIST101')
        );
        
        foreach ($courses as $course) {
            $wpdb->insert(
                $wpdb->prefix . 'courses',
                $course,
                array('%s', '%s')
            );
        }
        
        // Insert sample students
        $students = array(
            array(
                'student_id' => 'STU001',
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@example.com',
                'phone' => '555-0101',
                'date_of_birth' => '1995-03-15',
                'address' => '123 Main St, City, State 12345',
                'status' => 'active'
            ),
            array(
                'student_id' => 'STU002',
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '555-0102',
                'date_of_birth' => '1996-07-22',
                'address' => '456 Oak Ave, City, State 12345',
                'status' => 'active'
            ),
            array(
                'student_id' => 'STU003',
                'first_name' => 'Mike',
                'last_name' => 'Johnson',
                'email' => 'mike.johnson@example.com',
                'phone' => '555-0103',
                'date_of_birth' => '1994-11-08',
                'address' => '789 Pine Rd, City, State 12345',
                'status' => 'inactive'
            ),
            array(
                'student_id' => 'STU004',
                'first_name' => 'Sarah',
                'last_name' => 'Wilson',
                'email' => 'sarah.wilson@example.com',
                'phone' => '555-0104',
                'date_of_birth' => '1997-01-30',
                'address' => '321 Elm St, City, State 12345',
                'status' => 'active'
            ),
            array(
                'student_id' => 'STU005',
                'first_name' => 'David',
                'last_name' => 'Brown',
                'email' => 'david.brown@example.com',
                'phone' => '555-0105',
                'date_of_birth' => '1993-09-12',
                'address' => '654 Maple Dr, City, State 12345',
                'status' => 'active'
            )
        );
        
        foreach ($students as $student) {
            $wpdb->insert(
                $wpdb->prefix . 'students',
                $student,
                array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
            );
        }
        
        // Insert sample enrollments and grades
        $this->insert_sample_enrollments_and_grades();
    }
    
    /**
     * Insert sample enrollments and grades
     */
    private function insert_sample_enrollments_and_grades() {
        global $wpdb;
        
        $students = $wpdb->get_results("SELECT id FROM {$wpdb->prefix}students");
        $courses = $wpdb->get_results("SELECT id FROM {$wpdb->prefix}courses");
        
        foreach ($students as $student) {
            // Enroll each student in 2-3 random courses
            $random_courses = array_rand($courses, rand(2, 3));
            if (!is_array($random_courses)) {
                $random_courses = array($random_courses);
            }
            
            foreach ($random_courses as $course_index) {
                $course_id = $courses[$course_index]->id;
                
                // Insert enrollment
                $wpdb->insert(
                    $wpdb->prefix . 'enrollments',
                    array(
                        'student_id' => $student->id,
                        'course_id' => $course_id,
                        'status' => 'enrolled'
                    ),
                    array('%d', '%d', '%s')
                );
                
                // Insert grade (random grade between 60-100)
                $grade = rand(60, 100);
                $wpdb->insert(
                    $wpdb->prefix . 'grades',
                    array(
                        'student_id' => $student->id,
                        'course_id' => $course_id,
                        'grade' => $grade
                    ),
                    array('%d', '%d', '%f')
                );
            }
        }
    }
    
    /**
     * Get students with filters
     */
    public function get_students($args = array()) {
        global $wpdb;
        
        $defaults = array(
            'limit' => 10,
            'offset' => 0,
            'status' => '',
            'search' => '',
            'orderby' => 'last_name',
            'order' => 'ASC',
            'student_id' => ''
        );
        
        $args = wp_parse_args($args, $defaults);
        
        $where_conditions = array();
        $where_values = array();
        
        // Status filter
        if (!empty($args['status']) && in_array($args['status'], array('active', 'inactive'))) {
            $where_conditions[] = 's.status = %s';
            $where_values[] = $args['status'];
        }
        
        // Search filter
        if (!empty($args['search'])) {
            $where_conditions[] = '(s.first_name LIKE %s OR s.last_name LIKE %s OR s.email LIKE %s OR s.student_id LIKE %s)';
            $search_term = '%' . $wpdb->esc_like($args['search']) . '%';
            $where_values[] = $search_term;
            $where_values[] = $search_term;
            $where_values[] = $search_term;
            $where_values[] = $search_term;
        }
        
        // Specific student filter
        if (!empty($args['student_id'])) {
            $where_conditions[] = 's.student_id = %s';
            $where_values[] = $args['student_id'];
        }
        
        $where_clause = '';
        if (!empty($where_conditions)) {
            $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
        }
        
        // Build the query
        $query = "SELECT s.*, 
                         GROUP_CONCAT(DISTINCT c.course_name ORDER BY c.course_name SEPARATOR ', ') as enrolled_courses,
                         GROUP_CONCAT(DISTINCT CONCAT(c.course_name, ': ', COALESCE(g.grade, 'N/A')) ORDER BY c.course_name SEPARATOR ', ') as grades
                  FROM {$wpdb->prefix}students s
                  LEFT JOIN {$wpdb->prefix}enrollments e ON s.id = e.student_id
                  LEFT JOIN {$wpdb->prefix}courses c ON e.course_id = c.id
                  LEFT JOIN {$wpdb->prefix}grades g ON s.id = g.student_id AND c.id = g.course_id
                  $where_clause
                  GROUP BY s.id
                  ORDER BY s.{$args['orderby']} {$args['order']}
                  LIMIT %d OFFSET %d";
        
        $where_values[] = $args['limit'];
        $where_values[] = $args['offset'];
        
        if (!empty($where_values)) {
            $query = $wpdb->prepare($query, $where_values);
        }
        
        return $wpdb->get_results($query);
    }
    
    /**
     * Get total count of students
     */
    public function get_students_count($args = array()) {
        global $wpdb;
        
        $where_conditions = array();
        $where_values = array();
        
        // Status filter
        if (!empty($args['status']) && in_array($args['status'], array('active', 'inactive'))) {
            $where_conditions[] = 'status = %s';
            $where_values[] = $args['status'];
        }
        
        // Search filter
        if (!empty($args['search'])) {
            $where_conditions[] = '(first_name LIKE %s OR last_name LIKE %s OR email LIKE %s OR student_id LIKE %s)';
            $search_term = '%' . $wpdb->esc_like($args['search']) . '%';
            $where_values[] = $search_term;
            $where_values[] = $search_term;
            $where_values[] = $search_term;
            $where_values[] = $search_term;
        }
        
        // Specific student filter
        if (!empty($args['student_id'])) {
            $where_conditions[] = 'student_id = %s';
            $where_values[] = $args['student_id'];
        }
        
        $where_clause = '';
        if (!empty($where_conditions)) {
            $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
        }
        
        $query = "SELECT COUNT(*) FROM {$wpdb->prefix}students $where_clause";
        
        if (!empty($where_values)) {
            $query = $wpdb->prepare($query, $where_values);
        }
        
        return $wpdb->get_var($query);
    }
    
    /**
     * Get all courses
     */
    public function get_courses() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$wpdb->prefix}courses ORDER BY course_name");
    }
    
    /**
     * Add a new student
     */
    public function add_student($data) {
        global $wpdb;
        
        $result = $wpdb->insert(
            $wpdb->prefix . 'students',
            $data,
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
        );
        
        return $result ? $wpdb->insert_id : false;
    }
    
    /**
     * Update a student
     */
    public function update_student($id, $data) {
        global $wpdb;
        
        return $wpdb->update(
            $wpdb->prefix . 'students',
            $data,
            array('id' => $id),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s'),
            array('%d')
        );
    }
    
    /**
     * Delete a student
     */
    public function delete_student($id) {
        global $wpdb;
        
        return $wpdb->delete(
            $wpdb->prefix . 'students',
            array('id' => $id),
            array('%d')
        );
    }
    
    /**
     * Enroll student in a course
     */
    public function enroll_student($student_id, $course_id) {
        global $wpdb;
        
        return $wpdb->insert(
            $wpdb->prefix . 'enrollments',
            array(
                'student_id' => $student_id,
                'course_id' => $course_id,
                'status' => 'enrolled'
            ),
            array('%d', '%d', '%s')
        );
    }
    
    /**
     * Add grade for a student in a course
     */
    public function add_grade($student_id, $course_id, $grade) {
        global $wpdb;
        
        return $wpdb->replace(
            $wpdb->prefix . 'grades',
            array(
                'student_id' => $student_id,
                'course_id' => $course_id,
                'grade' => $grade
            ),
            array('%d', '%d', '%f')
        );
    }
}
