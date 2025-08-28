<?php
/**
 * Template for displaying students
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="students-block-container" data-attributes='<?php echo esc_attr(json_encode($attributes)); ?>'>
    
    <?php if ($attributes['showSearch']): ?>
    <div class="students-search">
        <input type="text" id="students-search-input" placeholder="Search students..." class="students-search-input">
        <button type="button" id="students-search-btn" class="students-search-btn">Search</button>
    </div>
    <?php endif; ?>
    
    <div class="students-filters">
        <?php if (!empty($attributes['statusFilter'])): ?>
            <div class="students-filter">
                <label for="status-filter">Status:</label>
                <select id="status-filter" class="students-filter-select">
                    <option value="">All</option>
                    <option value="active" <?php selected($attributes['statusFilter'], 'active'); ?>>Active</option>
                    <option value="inactive" <?php selected($attributes['statusFilter'], 'inactive'); ?>>Inactive</option>
                </select>
            </div>
        <?php endif; ?>
        
        <div class="students-filter">
            <label for="sort-by">Sort by:</label>
            <select id="sort-by" class="students-filter-select">
                <option value="last_name" <?php selected($attributes['sortBy'], 'last_name'); ?>>Last Name</option>
                <option value="first_name" <?php selected($attributes['sortBy'], 'first_name'); ?>>First Name</option>
                <option value="student_id" <?php selected($attributes['sortBy'], 'student_id'); ?>>Student ID</option>
                <option value="email" <?php selected($attributes['sortBy'], 'email'); ?>>Email</option>
            </select>
        </div>
    </div>
    
    <div class="students-list" id="students-list">
        <?php if (!empty($students)): ?>
            <?php foreach ($students as $student): ?>
                <div class="student-card">
                    <div class="student-header">
                        <h3 class="student-name">
                            <?php echo esc_html($student->first_name . ' ' . $student->last_name); ?>
                        </h3>
                        <span class="student-status student-status-<?php echo esc_attr($student->status); ?>">
                            <?php echo esc_html(ucfirst($student->status)); ?>
                        </span>
                    </div>
                    
                    <div class="student-info">
                        <div class="student-detail">
                            <strong>Student ID:</strong> <?php echo esc_html($student->student_id); ?>
                        </div>
                        <div class="student-detail">
                            <strong>Email:</strong> <a href="mailto:<?php echo esc_attr($student->email); ?>"><?php echo esc_html($student->email); ?></a>
                        </div>
                        <div class="student-detail">
                            <strong>Phone:</strong> <?php echo esc_html($student->phone); ?>
                        </div>
                        <div class="student-detail">
                            <strong>Date of Birth:</strong> <?php echo esc_html(date('F j, Y', strtotime($student->date_of_birth))); ?>
                        </div>
                        <div class="student-detail">
                            <strong>Address:</strong> <?php echo esc_html($student->address); ?>
                        </div>
                        
                        <?php if ($attributes['showEnrollment'] && !empty($student->enrolled_courses)): ?>
                        <div class="student-detail">
                            <strong>Enrolled Courses:</strong> <?php echo esc_html($student->enrolled_courses); ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($attributes['showGrades'] && !empty($student->grades)): ?>
                        <div class="student-detail">
                            <strong>Grades:</strong> <?php echo esc_html($student->grades); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (current_user_can('manage_options')): ?>
                    <div class="student-actions">
                        <?php if ($attributes['showEnrollment']): ?>
                        <button type="button" class="enroll-btn" data-student-id="<?php echo esc_attr($student->id); ?>">
                            Enroll in Course
                        </button>
                        <?php endif; ?>
                        
                        <?php if ($attributes['showGrades']): ?>
                        <button type="button" class="add-grade-btn" data-student-id="<?php echo esc_attr($student->id); ?>">
                            Add Grade
                        </button>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-students">
                <p>No students found matching your criteria.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <?php if ($attributes['showPagination'] && $total_pages > 1): ?>
    <div class="students-pagination">
        <?php if ($current_page > 1): ?>
            <a href="<?php echo esc_url(add_query_arg('students_page', $current_page - 1)); ?>" class="pagination-link">&laquo; Previous</a>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <?php if ($i == $current_page): ?>
                <span class="pagination-current"><?php echo $i; ?></span>
            <?php else: ?>
                <a href="<?php echo esc_url(add_query_arg('students_page', $i)); ?>" class="pagination-link"><?php echo $i; ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        
        <?php if ($current_page < $total_pages): ?>
            <a href="<?php echo esc_url(add_query_arg('students_page', $current_page + 1)); ?>" class="pagination-link">Next &raquo;</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <div class="students-summary">
        <p>Showing <?php echo count($students); ?> of <?php echo $total_students; ?> students</p>
    </div>
</div>

<!-- Enrollment Modal -->
<?php if (current_user_can('manage_options') && $attributes['showEnrollment']): ?>
<div id="enrollment-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Enroll Student in Course</h3>
        <form id="enrollment-form">
            <input type="hidden" id="enrollment-student-id" name="student_id">
            <div class="form-group">
                <label for="enrollment-course">Select Course:</label>
                <select id="enrollment-course" name="course_id" required>
                    <option value="">Choose a course...</option>
                    <?php 
                    $database = new Students_Database();
                    $courses = $database->get_courses();
                    foreach ($courses as $course): 
                    ?>
                        <option value="<?php echo esc_attr($course->id); ?>"><?php echo esc_html($course->course_name . ' (' . $course->course_code . ')'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="submit-btn">Enroll Student</button>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Grade Modal -->
<?php if (current_user_can('manage_options') && $attributes['showGrades']): ?>
<div id="grade-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Add Grade</h3>
        <form id="grade-form">
            <input type="hidden" id="grade-student-id" name="student_id">
            <div class="form-group">
                <label for="grade-course">Select Course:</label>
                <select id="grade-course" name="course_id" required>
                    <option value="">Choose a course...</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo esc_attr($course->id); ?>"><?php echo esc_html($course->course_name . ' (' . $course->course_code . ')'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="grade-value">Grade (0-100):</label>
                <input type="number" id="grade-value" name="grade" min="0" max="100" step="0.01" required>
            </div>
            <button type="submit" class="submit-btn">Add Grade</button>
        </form>
    </div>
</div>
<?php endif; ?>
