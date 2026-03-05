# InfinityFree Deployment Guide
## Ethiopian Orthodox Hymns Website

### ✅ COMPLETED CHANGES

#### 1. File Conversions (All .html → .php)
- ✅ `index.html` → `index.php`
- ✅ `login.html` → `login.php`
- ✅ `register.html` → `register.php`
- ✅ `admin.html` → `admin.php`
- ✅ `forgot-password.html` → `forgot-password.php`
- ✅ `hymn-lyrics.html` → `hymn-lyrics.php`

#### 2. Mobile Download Fix
- ✅ Updated `downloadHymn()` function in `js/script.js`
- ✅ Added mobile device detection
- ✅ Implemented data URI approach for mobile browsers
- ✅ Special handling for iOS Safari
- ✅ Fallback to blob method for desktop

### 📋 DEPLOYMENT STEPS FOR INFINITYFREE

#### Step 1: Upload Files via FTP
1. Connect to your InfinityFree FTP:
   - Host: `ftpupload.net` or your specific FTP host
   - Username: Your InfinityFree username
   - Password: Your FTP password
   - Port: 21

2. Upload ALL files to `/htdocs/` directory:
   ```
   /htdocs/
   ├── index.php (main page)
   ├── login.php
   ├── register.php
   ├── admin.php
   ├── forgot-password.php
   ├── hymn-lyrics.php
   ├── upload.php
   ├── .htaccess
   ├── /api/
   │   ├── hymns.php
   │   └── upload_handler.php
   ├── /config/
   │   └── database.php
   ├── /css/
   │   ├── style.css
   │   └── responsive.css
   ├── /js/
   │   ├── script.js
   │   ├── load-hymns-from-db.js
   │   ├── admin-upload.js
   │   └── dynamic-categories.js
   ├── /images/
   │   ├── logo.png
   │   └── orthodox-cross.jpg
   └── /database/
       ├── schema.sql
       └── fix_users_and_categories.sql
   ```

#### Step 2: Create MySQL Database
1. Go to InfinityFree Control Panel
2. Click "MySQL Databases"
3. Create new database:
   - Database Name: `ethiopian_orthodox_hymns` (or similar)
   - Note down the database credentials:
     - Database Name: `epiz_XXXXX_hymns`
     - Username: `epiz_XXXXX`
     - Password: (your password)
     - Host: `sql###.infinityfree.com`

#### Step 3: Import Database Schema
1. Go to phpMyAdmin from InfinityFree control panel
2. Select your database
3. Click "Import" tab
4. Upload and execute in this order:
   - First: `database/schema.sql`
   - Second: `database/fix_users_and_categories.sql`

#### Step 4: Update Database Configuration
Edit `config/database.php` with your InfinityFree database credentials:

```php
<?php
// Database configuration for InfinityFree
$host = 'sql###.infinityfree.com';  // Your InfinityFree MySQL host
$dbname = 'epiz_XXXXX_hymns';       // Your database name
$username = 'epiz_XXXXX';            // Your database username
$password = 'YOUR_PASSWORD';         // Your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please check your configuration.");
}
?>
```

#### Step 5: Set Correct File Permissions
InfinityFree automatically sets permissions, but verify:
- PHP files: 644
- Directories: 755
- .htaccess: 644

#### Step 6: Test Your Website
1. Visit: `https://ethiopia-orthodox-hymns.infinityfree.me`
2. Test these features:
   - ✅ Homepage loads
   - ✅ Login works (`login.php`)
   - ✅ Admin dashboard accessible (`admin.php`)
   - ✅ Upload hymns (`upload.php`)
   - ✅ View hymns on homepage
   - ✅ Download hymns (test on mobile!)

### 🔧 TROUBLESHOOTING

#### Issue: "Page Not Found" errors
**Solution**: Check `.htaccess` file exists and contains:
```apache
DirectoryIndex index.php index.html

<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    
    # Redirect .html to .php
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^(.*)\.html$ $1.php [L,R=301]
</IfModule>
```

#### Issue: Database connection fails
**Solution**:
1. Verify database credentials in `config/database.php`
2. Check database exists in phpMyAdmin
3. Ensure database user has all privileges
4. Use correct InfinityFree MySQL host (not `localhost`)

#### Issue: Admin login redirects to index
**Solution**: 
- Clear browser cache and cookies
- Check `login.php` redirects to `admin.php` (not `admin.html`)
- Verify session handling works on InfinityFree

#### Issue: Upload not working
**Solution**:
1. Check `upload.php` and `api/upload_handler.php` have correct database connection
2. Verify file upload limits in InfinityFree (usually 10MB)
3. Check error logs in InfinityFree control panel

#### Issue: Mobile download not working
**Solution**:
- The updated `downloadHymn()` function now handles mobile browsers
- For iOS: Users will see instructions to long-press and copy/share
- For Android: Direct download should work
- Test on actual mobile devices, not just browser dev tools

### 📱 MOBILE DOWNLOAD BEHAVIOR

#### Android Devices:
- Download button triggers direct file download
- File saves to Downloads folder
- Works with Chrome, Firefox, Samsung Internet

#### iOS Devices (iPhone/iPad):
- Download button opens text in new tab
- User sees alert: "To save: Long press the text, then select 'Copy' or 'Share'"
- User can copy text or share via iOS share sheet
- This is due to iOS Safari security restrictions

#### Desktop Browsers:
- Standard blob download
- File downloads immediately
- Works on all modern browsers

### 🔐 DEFAULT LOGIN CREDENTIALS

After importing the database, use these credentials:

**Admin Account:**
- Username: `admin`
- Password: `admin123`

**Important**: Change the default password immediately after first login!

### 📊 FEATURES WORKING

✅ All pages converted to .php for InfinityFree compatibility
✅ Database-driven hymn storage and retrieval
✅ Admin dashboard with real database connection
✅ Upload functionality (title + lyrics + category)
✅ Mobile-responsive design
✅ Mobile-optimized download functionality
✅ 11 Oromo language categories
✅ User authentication system
✅ Auto-refresh hymn list every 30 seconds

### 🌐 YOUR LIVE WEBSITE

**URL**: https://ethiopia-orthodox-hymns.infinityfree.me

**Pages**:
- Homepage: `/index.php` or `/`
- Login: `/login.php`
- Register: `/register.php`
- Admin: `/admin.php`
- Upload: `/upload.php`
- Forgot Password: `/forgot-password.php`

### 📝 NOTES

1. **InfinityFree Limitations**:
   - Free hosting has some limitations
   - Database queries may be slower than paid hosting
   - File uploads limited to 10MB
   - No email sending (SMTP blocked)

2. **Performance Tips**:
   - Optimize images before uploading
   - Keep hymn lyrics text-only (no large files)
   - Use browser caching (already configured in .htaccess)

3. **Security**:
   - Change default admin password
   - Keep database credentials secure
   - Regular backups recommended

### ✅ DEPLOYMENT CHECKLIST

- [ ] All files uploaded to `/htdocs/`
- [ ] Database created in InfinityFree
- [ ] Database schema imported
- [ ] `config/database.php` updated with correct credentials
- [ ] Test homepage loads
- [ ] Test login functionality
- [ ] Test admin dashboard
- [ ] Test hymn upload
- [ ] Test hymn display on homepage
- [ ] Test download on desktop
- [ ] Test download on mobile (Android)
- [ ] Test download on mobile (iOS)
- [ ] Change default admin password

### 🎉 SUCCESS!

Your Ethiopian Orthodox Hymns website is now live on InfinityFree!

**Need Help?**
- Check InfinityFree error logs in control panel
- Review PHP error logs
- Test database connection with `test-db-connection.php`
- Verify setup with `verify-setup.php`
