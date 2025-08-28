import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { 
    useBlockProps, 
    InspectorControls,
    RichText 
} from '@wordpress/block-editor';
import { 
    PanelBody, 
    TextControl, 
    SelectControl, 
    ToggleControl,
    RangeControl,
    Button,
    Notice
} from '@wordpress/components';
import { useState, useEffect } from '@wordpress/element';
import { useSelect } from '@wordpress/data';
import apiFetch from '@wordpress/api-fetch';

registerBlockType('students-block/students-display', {
    title: __('Students Display', 'students-block'),
    description: __('Display student information with filtering and pagination options.', 'students-block'),
    category: 'widgets',
    icon: 'admin-users',
    attributes: {
        studentsToShow: {
            type: 'number',
            default: 10
        },
        statusFilter: {
            type: 'string',
            default: ''
        },
        studentsPerPage: {
            type: 'number',
            default: 5
        },
        sortBy: {
            type: 'string',
            default: 'last_name'
        },
        showEnrollment: {
            type: 'boolean',
            default: true
        },
        showGrades: {
            type: 'boolean',
            default: true
        },
        showSingleStudent: {
            type: 'boolean',
            default: false
        },
        specificStudentId: {
            type: 'string',
            default: ''
        },
        showPagination: {
            type: 'boolean',
            default: true
        },
        showSearch: {
            type: 'boolean',
            default: true
        }
    },
    
    edit: function Edit({ attributes, setAttributes }) {
        const blockProps = useBlockProps();
        const [students, setStudents] = useState([]);
        const [loading, setLoading] = useState(false);
        const [error, setError] = useState('');
        
        // Fetch students data
        const fetchStudents = async () => {
            setLoading(true);
            setError('');
            
            try {
                // Check if studentsBlockAjax is available
                if (typeof studentsBlockAjax === 'undefined') {
                    setError('AJAX configuration not available');
                    return;
                }
                
                const formData = new FormData();
                formData.append('action', 'get_students');
                formData.append('nonce', studentsBlockAjax.nonce);
                formData.append('limit', attributes.studentsPerPage);
                formData.append('offset', 0);
                formData.append('status', attributes.statusFilter);
                formData.append('orderby', attributes.sortBy);
                formData.append('order', 'ASC');
                formData.append('student_id', attributes.showSingleStudent ? attributes.specificStudentId : '');
                
                const response = await fetch(studentsBlockAjax.ajaxurl, {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    setStudents(data.data.students);
                } else {
                    setError('Failed to fetch students: ' + (data.data || 'Unknown error'));
                }
            } catch (err) {
                setError('Error fetching students: ' + err.message);
            } finally {
                setLoading(false);
            }
        };
        
        // Fetch students when attributes change
        useEffect(() => {
            fetchStudents();
        }, [attributes.statusFilter, attributes.sortBy, attributes.studentsPerPage, attributes.showSingleStudent, attributes.specificStudentId]);
        
        return (
            <div {...blockProps}>
                <InspectorControls>
                    <PanelBody title={__('Display Settings', 'students-block')} initialOpen={true}>
                        <RangeControl
                            label={__('Students to Show', 'students-block')}
                            value={attributes.studentsToShow}
                            onChange={(value) => setAttributes({ studentsToShow: value })}
                            min={1}
                            max={50}
                        />
                        
                        <RangeControl
                            label={__('Students per Page', 'students-block')}
                            value={attributes.studentsPerPage}
                            onChange={(value) => setAttributes({ studentsPerPage: value })}
                            min={1}
                            max={20}
                        />
                        
                        <SelectControl
                            label={__('Status Filter', 'students-block')}
                            value={attributes.statusFilter}
                            options={[
                                { label: __('All', 'students-block'), value: '' },
                                { label: __('Active', 'students-block'), value: 'active' },
                                { label: __('Inactive', 'students-block'), value: 'inactive' }
                            ]}
                            onChange={(value) => setAttributes({ statusFilter: value })}
                        />
                        
                        <SelectControl
                            label={__('Sort By', 'students-block')}
                            value={attributes.sortBy}
                            options={[
                                { label: __('Last Name', 'students-block'), value: 'last_name' },
                                { label: __('First Name', 'students-block'), value: 'first_name' },
                                { label: __('Student ID', 'students-block'), value: 'student_id' },
                                { label: __('Email', 'students-block'), value: 'email' }
                            ]}
                            onChange={(value) => setAttributes({ sortBy: value })}
                        />
                    </PanelBody>
                    
                    <PanelBody title={__('Display Options', 'students-block')} initialOpen={false}>
                        <ToggleControl
                            label={__('Show Enrollment Options', 'students-block')}
                            checked={attributes.showEnrollment}
                            onChange={(value) => setAttributes({ showEnrollment: value })}
                        />
                        
                        <ToggleControl
                            label={__('Show Grades', 'students-block')}
                            checked={attributes.showGrades}
                            onChange={(value) => setAttributes({ showGrades: value })}
                        />
                        
                        <ToggleControl
                            label={__('Show Search', 'students-block')}
                            checked={attributes.showSearch}
                            onChange={(value) => setAttributes({ showSearch: value })}
                        />
                        
                        <ToggleControl
                            label={__('Show Pagination', 'students-block')}
                            checked={attributes.showPagination}
                            onChange={(value) => setAttributes({ showPagination: value })}
                        />
                    </PanelBody>
                    
                    <PanelBody title={__('Single Student Options', 'students-block')} initialOpen={false}>
                        <ToggleControl
                            label={__('Show Single Student', 'students-block')}
                            checked={attributes.showSingleStudent}
                            onChange={(value) => setAttributes({ showSingleStudent: value })}
                        />
                        
                        {attributes.showSingleStudent && (
                            <TextControl
                                label={__('Specific Student ID', 'students-block')}
                                value={attributes.specificStudentId}
                                onChange={(value) => setAttributes({ specificStudentId: value })}
                                placeholder="e.g., STU001"
                            />
                        )}
                    </PanelBody>
                </InspectorControls>
                
                <div className="students-block-editor">
                    <div className="students-block-header">
                        <h3>{__('Students Display Block', 'students-block')}</h3>
                        <Button 
                            isPrimary 
                            onClick={fetchStudents}
                            disabled={loading}
                        >
                            {loading ? __('Loading...', 'students-block') : __('Refresh', 'students-block')}
                        </Button>
                    </div>
                    
                    {error && (
                        <Notice status="error" isDismissible={false}>
                            {error}
                        </Notice>
                    )}
                    
                    <div className="students-block-preview">
                        <div className="students-filters">
                            {attributes.statusFilter && (
                                <div className="filter-item">
                                    <strong>{__('Status:', 'students-block')}</strong> {attributes.statusFilter}
                                </div>
                            )}
                            <div className="filter-item">
                                <strong>{__('Sort by:', 'students-block')}</strong> {attributes.sortBy}
                            </div>
                            <div className="filter-item">
                                <strong>{__('Per page:', 'students-block')}</strong> {attributes.studentsPerPage}
                            </div>
                        </div>
                        
                        {loading ? (
                            <div className="students-loading">
                                {__('Loading students...', 'students-block')}
                            </div>
                        ) : students.length > 0 ? (
                            <div className="students-list">
                                {students.slice(0, 3).map((student, index) => (
                                    <div key={index} className="student-card-preview">
                                        <div className="student-header">
                                            <h4>{student.first_name} {student.last_name}</h4>
                                            <span className={`status status-${student.status}`}>
                                                {student.status}
                                            </span>
                                        </div>
                                        <div className="student-details">
                                            <p><strong>{__('ID:', 'students-block')}</strong> {student.student_id}</p>
                                            <p><strong>{__('Email:', 'students-block')}</strong> {student.email}</p>
                                            {attributes.showEnrollment && student.enrolled_courses && (
                                                <p><strong>{__('Courses:', 'students-block')}</strong> {student.enrolled_courses}</p>
                                            )}
                                            {attributes.showGrades && student.grades && (
                                                <p><strong>{__('Grades:', 'students-block')}</strong> {student.grades}</p>
                                            )}
                                        </div>
                                    </div>
                                ))}
                                {students.length > 3 && (
                                    <div className="students-more">
                                        {__('... and', 'students-block')} {students.length - 3} {__('more students', 'students-block')}
                                    </div>
                                )}
                            </div>
                        ) : (
                            <div className="no-students">
                                {__('No students found.', 'students-block')}
                            </div>
                        )}
                    </div>
                    
                    <div className="students-block-info">
                        <p>
                            <strong>{__('Block Settings:', 'students-block')}</strong>
                        </p>
                        <ul>
                            <li>{__('Students to show:', 'students-block')} {attributes.studentsToShow}</li>
                            <li>{__('Students per page:', 'students-block')} {attributes.studentsPerPage}</li>
                            <li>{__('Show enrollment:', 'students-block')} {attributes.showEnrollment ? __('Yes', 'students-block') : __('No', 'students-block')}</li>
                            <li>{__('Show grades:', 'students-block')} {attributes.showGrades ? __('Yes', 'students-block') : __('No', 'students-block')}</li>
                            <li>{__('Show search:', 'students-block')} {attributes.showSearch ? __('Yes', 'students-block') : __('No', 'students-block')}</li>
                            <li>{__('Show pagination:', 'students-block')} {attributes.showPagination ? __('Yes', 'students-block') : __('No', 'students-block')}</li>
                            {attributes.showSingleStudent && (
                                <li>{__('Single student ID:', 'students-block')} {attributes.specificStudentId || __('Not specified', 'students-block')}</li>
                            )}
                        </ul>
                    </div>
                </div>
            </div>
        );
    },
    
    save: function Save() {
        return null; // Dynamic block, rendered on server
    }
});
