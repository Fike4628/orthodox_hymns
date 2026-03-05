# Ethiopian Orthodox Hymns - Database Setup Instructions

## 🔧 Fixed Issues

1. ✅ Converted HTML files to PHP for database functionality
2. ✅ Removed all audio upload functionality
3. ✅ Updated database schema to make audio_path optional
4. ✅ Added comprehensive error handling and logging
5. ✅ Fixed database insertion logic
6. ✅ Added proper error reporting

## 📋 Prerequisites

- XAMPP installed and running
- MySQL/MariaDB running in XAMPP
- PHP 7.4 or higher
- Web browser

## 🚀 Setup Steps

### Step 1: Start XAMPP Services

1. Open XAMPP Control Panel
2. Start **Apache** service
3. Start **MySQL** service
4. Verify both services show "Running" status

### Step 2: Create Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click "New" to create a new database
3. Database name: `ethiopian_orthodox_hymns`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### Step 3: Import Database Schema

**Option A: Using phpMyAdmin**
1. Select the `ethiopian_orthodox_hymns` database
2. Click "Import" tab
3. Choose file: `database/schema.sql`
4. Click "Go" to import

**Option B: Update Existing Database**
If you already have the database, run this to remove audio requirements:
1. Select the `ethiopian_orthodox_hymns` database
2. Click "SQL" tab
3. Copy and paste contents from `database/schema_updated.sql`
4. Click "Go"

### Step 4: Verify Database Configuration

1. Open `config/database.php`
2. Verify these settings:
   ```php
   private $host = 'localhost';
   private $db_name = 'ethiopian_orthodox_hymns';
   private $username = 'root';
   private $password = ''; // Usually empty for XAMPP
   ```

### Step 5: Test Database Connection

1. Open browser and go to: `http://localhost/your-project-folder/test-db-connection.php`
2. You should see:
   - ✅ PHP Configuration (PDO available)
   - ✅ Database connection successful
   - ✅ Query successful
   - Table structure displayed
   - Recent hymns listed (if any)

3. If you see errors:
   - Check XAMPP MySQL is running
   - Verify database name matches
   - Check database credentials
   - Ensure schema.sql was imported

### Step 6: Create Logs Directory

The system will auto-create this, but you can manually create it:
```
mkdir logs
chmod 755 logs
```

### Step 7: Test Upload Functionality

1. Go to: `http://localhost/your-project-folder/upload.php`
2. Fill in the form:
   - **Title**: Enter hymn title
   - **Lyrics**: Enter hymn lyrics
   - **Category**: Select a category
3. Click "Upload Faarfannaa"
4. You should see: "Faarfannaa siifameera! Hymn uploaded successfully!"

### Step 8: Verify in phpMyAdmin

1. Open phpMyAdmin
2. Select `ethiopian_orthodox_hymns` database
3. Click on `hymns` table
4. Click "Browse" tab
5. You should see your uploaded hymn with:
   - title_om (your title)
   - lyrics_om (your lyrics)
   - status = 'approved'
   - created_at (current timestamp)

## 📁 Important Files Changed

### New Files:
- `upload.php` - Replaces upload.html (PHP version with database integration)
- `test-db-connection.php` - Database connection testing tool
- `database/schema_updated.sql` - Schema updates to remove audio requirements
- `SETUP_INSTRUCTIONS.md` - This file

### Updated Files:
- `config/database.php` - Added error reporting and logging
- `api/upload_handler.php` - Complete rewrite with proper error handling
- `api/hymns.php` - New API endpoint to fetch hymns from database

### Files to Delete (Optional):
- `upload.html` - No longer needed (use upload.php instead)

## 🔍 Troubleshooting

### Issue: "Database connection failed"
**Solution:**
- Verify MySQL is running in XAMPP
- Check database name is exactly: `ethiopian_orthodox_hymns`
- Verify username is `root` and password is empty
- Run schema.sql to create database

### Issue: "Table 'hymns' doesn't exist"
**Solution:**
- Import `database/schema.sql` in phpMyAdmin
- Verify all tables were created

### Issue: "Column 'audio_path' cannot be null"
**Solution:**
- Run `database/schema_updated.sql` to update schema
- This makes audio_path optional

### Issue: "Upload successful but not in database"
**Solution:**
- Check `logs/upload_errors.log` for errors
- Check `logs/php_errors.log` for PHP errors
- Verify database connection in test-db-connection.php
- Check browser console (F12) for JavaScript errors

### Issue: "Permission denied" errors
**Solution:**
- Ensure logs directory exists and is writable
- On Windows, this is usually not an issue
- On Linux/Mac: `chmod 755 logs`

## 📊 Checking Logs

### PHP Errors:
```
logs/php_errors.log
```

### Upload Errors:
```
logs/upload_errors.log
```

### API Errors:
```
logs/api_errors.log
```

## 🎯 Testing Checklist

- [ ] XAMPP Apache and MySQL running
- [ ] Database created in phpMyAdmin
- [ ] Schema imported successfully
- [ ] test-db-connection.php shows success
- [ ] upload.php form loads correctly
- [ ] Can submit form without errors
- [ ] Hymn appears in phpMyAdmin hymns table
- [ ] Hymn has title_om, lyrics_om, and category
- [ ] No audio_path required

## 📝 Database Schema Changes

### What Changed:
1. **audio_path**: Changed from `NOT NULL` to `NULL` (optional)
2. **title_am**: Changed to `NULL` (optional)
3. **title_om**: Changed to `NULL` (optional)
4. **title_en**: Changed to `NULL` (optional)

### Why:
- Audio upload functionality removed
- System now works with title, lyrics, and category only
- More flexible for different language inputs

## 🔐 Default Admin User

The schema creates a default admin user:
- **Username**: admin
- **Email**: admin@ethiopianhymns.org
- **Password**: admin123
- **Role**: admin

## 📞 Support

If you encounter issues:
1. Check the troubleshooting section above
2. Review log files in `logs/` directory
3. Verify all setup steps were completed
4. Check browser console (F12) for JavaScript errors
5. Check phpMyAdmin for database structure

## ✅ Success Indicators

You'll know everything is working when:
1. test-db-connection.php shows all green checkmarks
2. upload.php successfully submits without errors
3. Hymn appears in phpMyAdmin hymns table
4. No errors in logs/ directory
5. Browser console shows no errors

## 🎉 Next Steps

After successful setup:
1. Test uploading multiple hymns
2. Verify hymns appear in admin.html
3. Test different categories
4. Monitor logs for any issues
5. Customize as needed for your requirements
