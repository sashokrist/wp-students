# Students Theme

A modern, responsive WordPress theme designed specifically for educational institutions and student management systems. This theme integrates seamlessly with the Students Block plugin to provide a comprehensive student information display solution.

## Features

### 🎨 **Modern Design**
- Clean, professional layout with gradient headers
- Responsive design that works on all devices
- Custom color scheme with easy customization
- Modern typography and spacing

### 📚 **Educational Focus**
- Custom post types for Students and Courses
- Student information meta boxes
- Course management capabilities
- Educational institution branding

### 🛠️ **Customization Options**
- WordPress Customizer integration
- Primary and secondary color controls
- Contact information customization
- Footer text customization
- Logo support

### 📱 **Responsive Features**
- Mobile-first design approach
- Touch-friendly navigation
- Optimized for tablets and phones
- Flexible grid layouts

### 🎯 **Student Management Integration**
- Sidebar widgets showing student statistics
- Recent students display
- Quick action links
- Integration with Students Block plugin

## Installation

1. **Upload the Theme**
   - Copy the `students-theme` folder to `/wp-content/themes/`
   - Or upload via WordPress admin: Appearance > Themes > Add New > Upload Theme

2. **Activate the Theme**
   - Go to Appearance > Themes
   - Click "Activate" on the Students Theme

3. **Configure Settings**
   - Go to Appearance > Customize
   - Configure colors, contact information, and other settings

## Customization

### Colors
- **Primary Color**: Main brand color for buttons and highlights
- **Secondary Color**: Used in gradients and secondary elements

### Contact Information
- **Address**: Institution address
- **Phone**: Contact phone number
- **Email**: Contact email address

### Footer
- **Footer Text**: Custom copyright and footer text

## File Structure

```
students-theme/
├── style.css                 # Main stylesheet
├── index.php                 # Main template file
├── header.php                # Header template
├── footer.php                # Footer template
├── content.php               # Content template
├── sidebar.php               # Sidebar template
├── functions.php             # Theme functions
├── inc/
│   ├── template-tags.php     # Custom template tags
│   ├── template-functions.php # Template enhancement functions
│   └── customizer.php        # Customizer settings
├── js/
│   ├── navigation.js         # Navigation functionality
│   └── customizer.js         # Customizer preview
└── README.md                 # This file
```

## Custom Post Types

### Students
- **Features**: Student ID, email, phone, status
- **Meta Boxes**: Student information fields
- **Archive**: Displays all students
- **Single**: Individual student profiles

### Courses
- **Features**: Course information and descriptions
- **Archive**: Course catalog
- **Single**: Individual course pages

## Widgets

### Students Stats Widget
- Shows active student count
- Displays available courses count
- Real-time statistics

### Quick Actions Widget
- Links to student management
- Course browsing
- Admin panel access

### Recent Students Widget
- Shows latest 5 students
- Student status indicators
- Quick student information

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Internet Explorer 11+

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher

## Support

For support and customization requests, please contact the theme developer.

## License

This theme is licensed under the GPL v2 or later.

## Changelog

### Version 1.0.0
- Initial release
- Custom post types for students and courses
- Responsive design
- WordPress Customizer integration
- Students Block plugin integration
- Modern gradient design
- Mobile-friendly navigation
