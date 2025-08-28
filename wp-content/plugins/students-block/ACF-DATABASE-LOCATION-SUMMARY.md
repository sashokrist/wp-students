# 📊 **ACF Field Database Storage Location**

## 🎯 **Where ACF Field Values (0/1) Are Stored**

### **Database Table:**
- **Table Name:** `wp_postmeta`
- **Table Purpose:** WordPress post meta table - stores custom fields for posts/pages

### **Specific Location for Students Page:**

#### **Post ID:** `6` (Students page)

#### **Field Values (User Data):**
| Field Name | Field Value | Meaning |
|------------|-------------|---------|
| `show_header` | `1` | Show header |
| `show_footer` | `1` | Show footer |

#### **Field Keys (Internal ACF References):**
| Field Key | Field Value | Purpose |
|-----------|-------------|---------|
| `_show_header` | `field_show_header_01` | Internal ACF reference for show_header field |
| `_show_footer` | `field_show_footer_01` | Internal ACF reference for show_footer field |

## 🔍 **Complete Database Records**

### **All Meta Fields for Students Page (ID: 6):**

| Meta Key | Meta Value | Description |
|----------|------------|-------------|
| `_edit_last` | `1` | WordPress: Last editor user ID |
| `_edit_lock` | `1756392098:1` | WordPress: Edit lock (prevents concurrent editing) |
| `_footer` | `field_68b05823a7830` | Other meta field |
| `_header` | `field_68b057bda782f` | Other meta field |
| `_show_footer` | `field_show_footer_01` | ACF Field: Footer visibility setting |
| `_show_header` | `field_show_header_01` | ACF Field: Header visibility setting |
| `_wp_page_template` | `page-students.php` | WordPress: Page template setting |
| `footer` | `a:1:{i:0;s:4:"hide";}` | Other meta field |
| `footnotes` | `` | Other meta field |
| `header` | `a:1:{i:0;s:4:"hide";}` | Other meta field |
| `show_footer` | `1` | ACF Field: Footer visibility setting |
| `show_header` | `1` | ACF Field: Header visibility setting |

## 🗄️ **Database Table Structure**

### **Table:** `wp_postmeta`

| Column | Type | Null | Key | Default | Extra |
|--------|------|------|-----|---------|-------|
| `meta_id` | bigint unsigned | NO | PRI | | auto_increment |
| `post_id` | bigint unsigned | NO | MUL | 0 | |
| `meta_key` | varchar(255) | YES | MUL | | |
| `meta_value` | longtext | YES | | | |

## 🔧 **SQL Query Examples**

### **1. Get all ACF fields for Students page:**
```sql
SELECT meta_key, meta_value 
FROM wp_postmeta 
WHERE post_id = 6 
AND (meta_key LIKE 'show_%' OR meta_key LIKE '_show_%');
```

### **2. Get specific ACF field value:**
```sql
SELECT meta_value 
FROM wp_postmeta 
WHERE post_id = 6 
AND meta_key = 'show_header';
```

### **3. Update ACF field value:**
```sql
UPDATE wp_postmeta 
SET meta_value = '0' 
WHERE post_id = 6 
AND meta_key = 'show_header';
```

### **4. Get all ACF fields for all pages:**
```sql
SELECT post_id, meta_key, meta_value 
FROM wp_postmeta 
WHERE meta_key IN ('show_header', 'show_footer')
ORDER BY post_id, meta_key;
```

## 📋 **ACF Field Group Storage**

### **Field Groups are stored in:** `wp_posts` table
### **Post Type:** `acf-field-group`

The ACF field group configuration (field definitions, choices, etc.) is stored as a post in the `wp_posts` table with post type `acf-field-group`.

## 🎯 **Summary**

### **ACF field values (0/1) are stored in:**
- **Table:** `wp_postmeta`
- **Post ID:** `6` (Students page)
- **Field Names:** `show_header`, `show_footer`
- **Field Values:** `1` (show) or `0` (hide)
- **Field Keys:** `_show_header`, `_show_footer` (internal ACF references)

### **Current Values:**
- **show_header:** `1` (Show header)
- **show_footer:** `1` (Show footer)

### **How WordPress Reads These Values:**
1. **Template calls:** `get_field('show_header', 6)`
2. **ACF looks up:** `_show_header` to get field reference
3. **ACF retrieves:** `show_header` value from database
4. **Template receives:** `1` or `0`

### **How Values Are Updated:**
1. **User changes setting** in WordPress admin
2. **ACF saves:** `show_header` = `1` or `0` in `wp_postmeta`
3. **Template reads:** new value on next page load

## 🔗 **Related Links**

- **Edit Students Page:** `/wp-admin/post.php?post=6&action=edit`
- **View Students Page:** `/students/`
- **ACF Field Groups:** `/wp-admin/edit.php?post_type=acf-field-group`

## 💡 **Key Points**

1. **ACF stores field values** in `wp_postmeta` table
2. **Each field has two records:**
   - Field value: `show_header` = `1`
   - Field reference: `_show_header` = `field_show_header_01`
3. **Values are strings:** `"1"` or `"0"` (not integers)
4. **Template logic:** `if ($show_header === '1')` checks for exact string match
5. **Database queries:** Use `post_id = 6` to target Students page specifically
