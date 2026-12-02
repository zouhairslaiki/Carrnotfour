# 📸 Image Upload System - Complete Guide

## Setup Instructions

### 1. Create the Database Table
Copy and paste this SQL in phpMyAdmin:

```sql
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `image_name` VARCHAR(255) NOT NULL COMMENT 'Filename: user_ID_timestamp_random.ext',
  `image_path` VARCHAR(500) NOT NULL COMMENT 'Relative path to image',
  `upload_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `file_size` INT COMMENT 'File size in bytes',
  `file_type` VARCHAR(50) COMMENT 'MIME type',
  FOREIGN KEY (user_id) REFERENCES user(IDU) ON DELETE CASCADE,
  INDEX idx_user (user_id),
  INDEX idx_date (upload_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2. Create Upload Directory
The system automatically creates the `uploads/` folder on first upload.
- Location: `/uploads/` (in project root)
- Permissions: 755 (automatically set)

### 3. Access the Upload Page
- URL: `http://127.0.0.1/projet/upload_image.php`
- Must be logged in to access

---

## File Naming Convention

### Format:
```
user_[USER_ID]_[TIMESTAMP]_[RANDOM].[EXTENSION]
```

### Example:
```
user_5_1673001234_4782.jpg
```

### Breakdown:
| Part | Description | Example |
|------|-------------|---------|
| `user_` | Prefix | user_ |
| `[USER_ID]` | User's ID from database | 5 |
| `[TIMESTAMP]` | Unix timestamp (date/time) | 1673001234 |
| `[RANDOM]` | Random 4-digit number | 4782 |
| `[EXTENSION]` | File extension | jpg |

### Advantages:
✅ **Unique**: Every upload gets a unique filename  
✅ **Trackable**: User ID identifies who uploaded it  
✅ **Chronological**: Timestamp shows when it was uploaded  
✅ **Collision-proof**: Random number prevents duplicates  
✅ **Safe**: Uses only URL-safe characters  

---

## Database Field Mapping

### Gallery Table Structure:
```
id                (INT)        - Primary key
user_id           (INT)        - Foreign key to user table
image_name        (VARCHAR)    - Full filename (user_5_1673001234_4782.jpg)
image_path        (VARCHAR)    - Relative path (uploads/user_5_1673001234_4782.jpg)
upload_date       (TIMESTAMP)  - Auto-set upload time
file_size         (INT)        - Size in bytes (optional)
file_type         (VARCHAR)    - MIME type like image/jpeg (optional)
```

---

## File Storage

### Allowed Formats:
- ✅ JPG / JPEG
- ✅ PNG
- ✅ GIF
- ✅ WEBP

### Restrictions:
- Max file size: **5 MB**
- Auto-compressed during upload

### Storage Location:
- All files stored in: `/uploads/` folder
- Relative path format: `uploads/user_5_1673001234_4782.jpg`
- Database stores full relative path

---

## Usage Examples

### In Your Code:
```php
// Get user's images
$query = $pdo->prepare("SELECT * FROM gallery WHERE user_id = ? ORDER BY upload_date DESC");
$query->execute([$user_id]);
$images = $query->fetchAll(PDO::FETCH_ASSOC);

// Display image
foreach ($images as $image) {
    echo '<img src="' . htmlspecialchars($image['image_path']) . '">';
}
```

### For Products (Alternative):
If you want to store product images separately, update `produit` table:
```sql
ALTER TABLE produit ADD COLUMN image_name VARCHAR(255) AFTER IMAGE;
```

Then update insert_produit.php to save the filename.

---

## Security Features

✅ **File Type Validation**: Only images allowed  
✅ **Size Limits**: Max 5MB per file  
✅ **Database Isolation**: Foreign key to user table  
✅ **Automatic Directory**: Creates uploads/ if missing  
✅ **Unique Filenames**: Prevents overwriting  
✅ **Prepared Statements**: SQL injection proof  

---

## Testing Checklist

- [ ] Create gallery table in phpMyAdmin
- [ ] Login to account
- [ ] Navigate to http://127.0.0.1/projet/upload_image.php
- [ ] Upload test image (JPG, PNG, GIF, or WEBP)
- [ ] Verify image appears in gallery
- [ ] Check filename format in database
- [ ] Check file exists in /uploads/ folder

---

## To Add to Product Pages (Optional):

If you want products to have images too, update [insert_produit.php](insert_produit.php):

```php
// After product insert
if (isset($_FILES['product_image'])) {
    $image_name = 'product_' . $product_id . '_' . time() . '_' . rand(1000, 9999) . '.jpg';
    move_uploaded_file($_FILES['product_image']['tmp_name'], 'uploads/' . $image_name);
    
    // Update product with image
    $stmt = $pdo->prepare("UPDATE produit SET IMAGE = ? WHERE ID = ?");
    $stmt->execute([$image_name, $product_id]);
}
```

---

## Support Notes

- **Max file size**: Change `5 * 1024 * 1024` in upload_image.php line to increase
- **Allowed formats**: Edit `$allowed` array in upload_image.php
- **Drag & drop**: Works in modern browsers
- **Mobile friendly**: Responsive design included
