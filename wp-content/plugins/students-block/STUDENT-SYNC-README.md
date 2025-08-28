# Student Sync Solution

## Problem
The Students Block plugin creates students in a custom database table (`wp_students`), but the custom post type 'student' stores data in the WordPress posts table (`wp_posts`). These are two separate systems that don't automatically sync with each other.

## Solution
We've implemented a sync system that bridges the gap between the custom database table and the custom post type.

## How It Works

### 1. Manual Sync Script
- **File**: `sync-students-to-posts.php`
- **Purpose**: One-time sync of all students from database to custom post type
- **Usage**: Run `php sync-students-to-posts.php` in the plugin directory

### 2. Automatic Sync via AJAX
- **Function**: `ajax_sync_students_to_posts()`
- **Purpose**: Sync students on-demand through WordPress admin
- **Trigger**: Click "Sync Students" button in admin

### 3. Admin Integration
- **Location**: WordPress Admin → Students
- **Feature**: Automatic detection of sync needed
- **Button**: "Sync Students" appears when database has more students than posts

## Data Mapping

| Database Field | Post Type Field | Description |
|----------------|-----------------|-------------|
| `first_name + last_name` | `post_title` | Student's full name |
| `bio` | `post_content` | Student description |
| `bio` | `post_excerpt` | Short bio |
| `student_id` | `_student_id` | Custom meta field |
| `email` | `_student_email` | Custom meta field |
| `phone` | `_student_phone` | Custom meta field |
| `date_of_birth` | `_student_dob` | Custom meta field |
| `address` | `_student_address` | Custom meta field |
| `gpa` | `_student_gpa` | Custom meta field |
| `status` | `student_status` | Taxonomy |
| Enrolled courses | `enrolled_subject` | Taxonomy |

## Benefits

1. **Unified Management**: Students appear in both systems
2. **WordPress Admin**: Full CRUD operations through WordPress admin
3. **Gutenberg Block**: Students display in the custom block
4. **Theme Integration**: Students work with the custom theme templates
5. **SEO Friendly**: Students get proper URLs and meta data

## Usage

### For Administrators
1. Go to **WordPress Admin → Students**
2. If you see a sync warning, click **"Sync Students"**
3. Students will appear in the admin interface
4. You can now edit students through WordPress admin

### For Developers
1. Run the sync script: `php sync-students-to-posts.php`
2. Students will be created as custom post type entries
3. All meta data and taxonomies will be preserved

## Files Modified

1. **`includes/class-students-block.php`**
   - Added sync AJAX handler
   - Added admin notices
   - Added admin footer scripts

2. **`sync-students-to-posts.php`** (new)
   - Manual sync script

3. **Custom Post Type Registration**
   - Added to the main plugin class
   - Includes taxonomies and meta boxes

## Troubleshooting

### Students Not Appearing
1. Check if sync has been run
2. Verify custom post type is registered
3. Check for JavaScript errors in admin

### Sync Errors
1. Verify database connection
2. Check WordPress permissions
3. Ensure nonce is valid

### Duplicate Students
- The sync system checks for existing posts by title
- Updates existing posts instead of creating duplicates

## Future Enhancements

1. **Automatic Sync**: Sync on student creation/update
2. **Bidirectional Sync**: Changes in admin reflect in database
3. **Bulk Operations**: Sync multiple students at once
4. **Sync Logging**: Track sync history and errors
