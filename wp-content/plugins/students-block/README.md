# Students Block Plugin

A comprehensive Gutenberg block plugin for displaying student information with advanced filtering, pagination, and management features.

## Features

- **Student Display**: Show student information including ID, email, phone, date of birth, and address
- **Status Filtering**: Filter students by Active/Inactive status
- **Pagination**: Configurable students per page with navigation
- **Sorting**: Sort students by name, ID, email, or other criteria
- **Search**: Search functionality across student data
- **Course Enrollment**: Enroll students in different courses
- **Grade Management**: Add and manage grades for different courses
- **Single Student View**: Display specific student by ID
- **Responsive Design**: Mobile-friendly interface
- **Admin Controls**: Enrollment and grade management for administrators

## Installation

1. Upload the `students-block` folder to your `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. The plugin will automatically create the necessary database tables and sample data

## Usage

### Adding the Block

1. Edit any post or page in the WordPress editor
2. Click the "+" button to add a new block
3. Search for "Students Display" and add the block
4. Configure the block settings in the sidebar

### Block Settings

#### Display Settings
- **Students to Show**: Maximum number of students to display (1-50)
- **Students per Page**: Number of students per page (1-20)
- **Status Filter**: Filter by Active, Inactive, or All students
- **Sort By**: Sort students by Last Name, First Name, Student ID, or Email

#### Display Options
- **Show Enrollment Options**: Enable/disable course enrollment functionality
- **Show Grades**: Enable/disable grade display and management
- **Show Search**: Enable/disable search functionality
- **Show Pagination**: Enable/disable pagination controls

#### Single Student Options
- **Show Single Student**: Enable to display only one specific student
- **Specific Student ID**: Enter the student ID to display (e.g., STU001)

### Database Structure

The plugin creates the following database tables:

- `wp_students`: Student information (ID, name, email, phone, DOB, address, status)
- `wp_courses`: Course information (name, code, description)
- `wp_enrollments`: Student-course enrollment relationships
- `wp_grades`: Student grades for each course

### Sample Data

The plugin includes sample data for testing:
- 5 sample students with different statuses
- 5 sample courses (Mathematics, English Literature, Computer Science, Physics, History)
- Random enrollments and grades for demonstration

## Development

### Building the Plugin

1. Navigate to the plugin directory: `cd wp-content/plugins/students-block`
2. Install dependencies: `npm install`
3. Build for production: `npm run build`
4. For development with hot reloading: `npm start`

### File Structure

```
students-block/
├── students-block.php          # Main plugin file
├── package.json               # Build configuration
├── README.md                  # This file
├── includes/
│   ├── class-students-block.php    # Main block class
│   └── class-students-database.php # Database operations
├── src/
│   ├── block.json             # Block registration
│   ├── index.js               # Editor JavaScript
│   ├── frontend.js            # Frontend JavaScript
│   ├── editor.css             # Editor styles
│   └── style.css              # Frontend styles
└── templates/
    └── students-display.php   # Frontend template
```

### Customization

#### Adding New Fields

To add new student fields:

1. Update the database schema in `class-students-database.php`
2. Modify the template in `templates/students-display.php`
3. Update the JavaScript files to handle new fields
4. Add corresponding block attributes if needed

#### Styling

- Frontend styles: `src/style.css`
- Editor styles: `src/editor.css`
- Both files support responsive design and modern CSS features

## API Endpoints

The plugin provides the following AJAX endpoints:

- `get_students`: Retrieve students with filters
- `enroll_student`: Enroll a student in a course
- `add_grade`: Add a grade for a student in a course

## Security

- All AJAX requests are protected with nonces
- Input validation and sanitization
- SQL injection protection through prepared statements
- Capability checks for administrative functions

## Browser Support

- Modern browsers (Chrome, Firefox, Safari, Edge)
- Responsive design for mobile devices
- Progressive enhancement for older browsers

## Troubleshooting

### Common Issues

1. **Block not appearing**: Ensure the plugin is activated and try refreshing the editor
2. **Database errors**: Check WordPress database permissions and table creation
3. **Styling issues**: Clear browser cache and ensure CSS files are loading
4. **AJAX errors**: Check browser console for JavaScript errors

### Debug Mode

Enable WordPress debug mode to see detailed error messages:

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

## Support

For support and feature requests, please create an issue in the plugin repository or contact the developer.

## License

This plugin is licensed under the GPL v2 or later.

## Changelog

### Version 1.0.0
- Initial release
- Basic student display functionality
- Filtering and pagination
- Course enrollment and grade management
- Responsive design
- Gutenberg block integration
