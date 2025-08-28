jQuery(document).ready(function($) {
    'use strict';
    
    // Handle search functionality
    $('#students-search-btn').on('click', function() {
        const searchTerm = $('#students-search-input').val();
        updateStudentsList({ search: searchTerm });
    });
    
    // Handle search input on Enter key
    $('#students-search-input').on('keypress', function(e) {
        if (e.which === 13) {
            $('#students-search-btn').click();
        }
    });
    
    // Handle status filter
    $('#status-filter').on('change', function() {
        const status = $(this).val();
        updateStudentsList({ status: status });
    });
    
    // Handle sort by
    $('#sort-by').on('change', function() {
        const sortBy = $(this).val();
        updateStudentsList({ orderby: sortBy });
    });
    
    // Handle enrollment button clicks
    $(document).on('click', '.enroll-btn', function() {
        const studentId = $(this).data('student-id');
        $('#enrollment-student-id').val(studentId);
        $('#enrollment-modal').show();
    });
    
    // Handle add grade button clicks
    $(document).on('click', '.add-grade-btn', function() {
        const studentId = $(this).data('student-id');
        $('#grade-student-id').val(studentId);
        $('#grade-modal').show();
    });
    
    // Handle modal close buttons
    $('.close').on('click', function() {
        $(this).closest('.modal').hide();
    });
    
    // Close modal when clicking outside
    $(window).on('click', function(e) {
        if ($(e.target).hasClass('modal')) {
            $('.modal').hide();
        }
    });
    
    // Handle enrollment form submission
    $('#enrollment-form').on('submit', function(e) {
        e.preventDefault();
        
        const formData = {
            action: 'enroll_student',
            nonce: studentsBlockAjax.nonce,
            student_id: $('#enrollment-student-id').val(),
            course_id: $('#enrollment-course').val()
        };
        
        $.post(studentsBlockAjax.ajaxurl, formData, function(response) {
            if (response.success) {
                alert('Student enrolled successfully!');
                $('#enrollment-modal').hide();
                $('#enrollment-form')[0].reset();
                // Refresh the students list
                updateStudentsList();
            } else {
                alert('Error: ' + response.data);
            }
        }).fail(function() {
            alert('An error occurred while enrolling the student.');
        });
    });
    
    // Handle grade form submission
    $('#grade-form').on('submit', function(e) {
        e.preventDefault();
        
        const formData = {
            action: 'add_grade',
            nonce: studentsBlockAjax.nonce,
            student_id: $('#grade-student-id').val(),
            course_id: $('#grade-course').val(),
            grade: $('#grade-value').val()
        };
        
        $.post(studentsBlockAjax.ajaxurl, formData, function(response) {
            if (response.success) {
                alert('Grade added successfully!');
                $('#grade-modal').hide();
                $('#grade-form')[0].reset();
                // Refresh the students list
                updateStudentsList();
            } else {
                alert('Error: ' + response.data);
            }
        }).fail(function() {
            alert('An error occurred while adding the grade.');
        });
    });
    
    // Function to update students list via AJAX
    function updateStudentsList(filters = {}) {
        const container = $('.students-block-container');
        const attributes = container.data('attributes');
        
        const data = {
            action: 'get_students',
            nonce: studentsBlockAjax.nonce,
            limit: attributes.studentsPerPage || 5,
            offset: 0,
            orderby: filters.orderby || attributes.sortBy || 'last_name',
            order: 'ASC'
        };
        
        // Add filters
        if (filters.status) data.status = filters.status;
        if (filters.search) data.search = filters.search;
        if (attributes.showSingleStudent && attributes.specificStudentId) {
            data.student_id = attributes.specificStudentId;
        }
        
        // Show loading state
        $('#students-list').html('<div class="loading">Loading students...</div>');
        
        $.post(studentsBlockAjax.ajaxurl, data, function(response) {
            if (response.success) {
                renderStudentsList(response.data.students, response.data.total, attributes);
            } else {
                $('#students-list').html('<div class="error">Error loading students</div>');
            }
        }).fail(function() {
            $('#students-list').html('<div class="error">An error occurred while loading students</div>');
        });
    }
    
    // Function to render students list
    function renderStudentsList(students, total, attributes) {
        let html = '';
        
        if (students.length > 0) {
            students.forEach(function(student) {
                html += `
                    <div class="student-card">
                        <div class="student-header">
                            <h3 class="student-name">${student.first_name} ${student.last_name}</h3>
                            <span class="student-status student-status-${student.status}">${student.status.charAt(0).toUpperCase() + student.status.slice(1)}</span>
                        </div>
                        
                        <div class="student-info">
                            <div class="student-detail">
                                <strong>Student ID:</strong> ${student.student_id}
                            </div>
                            <div class="student-detail">
                                <strong>Email:</strong> <a href="mailto:${student.email}">${student.email}</a>
                            </div>
                            <div class="student-detail">
                                <strong>Phone:</strong> ${student.phone}
                            </div>
                            <div class="student-detail">
                                <strong>Date of Birth:</strong> ${formatDate(student.date_of_birth)}
                            </div>
                            <div class="student-detail">
                                <strong>Address:</strong> ${student.address}
                            </div>
                `;
                
                if (attributes.showEnrollment && student.enrolled_courses) {
                    html += `
                        <div class="student-detail">
                            <strong>Enrolled Courses:</strong> ${student.enrolled_courses}
                        </div>
                    `;
                }
                
                if (attributes.showGrades && student.grades) {
                    html += `
                        <div class="student-detail">
                            <strong>Grades:</strong> ${student.grades}
                        </div>
                    `;
                }
                
                html += `
                        </div>
                `;
                
                if (attributes.showEnrollment || attributes.showGrades) {
                    html += `
                        <div class="student-actions">
                    `;
                    
                    if (attributes.showEnrollment) {
                        html += `
                            <button type="button" class="enroll-btn" data-student-id="${student.id}">
                                Enroll in Course
                            </button>
                        `;
                    }
                    
                    if (attributes.showGrades) {
                        html += `
                            <button type="button" class="add-grade-btn" data-student-id="${student.id}">
                                Add Grade
                            </button>
                        `;
                    }
                    
                    html += `
                        </div>
                    `;
                }
                
                html += `
                    </div>
                `;
            });
        } else {
            html = '<div class="no-students"><p>No students found matching your criteria.</p></div>';
        }
        
        $('#students-list').html(html);
        
        // Update summary
        $('.students-summary p').text(`Showing ${students.length} of ${total} students`);
    }
    
    // Function to format date
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }
    
    // Initialize tooltips or other UI enhancements
    function initializeUI() {
        // Add any additional UI enhancements here
        $('.student-card').hover(
            function() {
                $(this).addClass('hover');
            },
            function() {
                $(this).removeClass('hover');
            }
        );
    }
    
    // Initialize UI after page load
    initializeUI();
});
