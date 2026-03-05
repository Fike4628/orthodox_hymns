# 🎵 Ethiopian Orthodox Hymns Database System

A comprehensive web-based system for managing and storing Ethiopian Orthodox Church hymns with MySQL database integration.

## ✨ Features

- ✅ Upload hymns with title, lyrics, and category
- ✅ MySQL database storage (visible in phpMyAdmin)
- ✅ No audio upload required (simplified system)
- ✅ Comprehensive error handling and logging
- ✅ Admin dashboard for management
- ✅ Category-based organization
- ✅ Multi-language support (Amharic, Oromo, English)

## 🚀 Quick Start

### 1. Start XAMPP
```
- Open XAMPP Control Panel
- Start Apache
- Start MySQL
```

### 2. Run Installation Wizard
```
http://localhost/your-project/install.php
```

OR follow manual setup:

### 3. Create Database
```
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Create database: ethiopian_orthodox_hymns
3. Import: database/schema.sql
4. Run: database/schema_updated.sql
```

### 4. Verify Setup
```
http://localhost/your-project/verify-setup.php
```

### 5. Start Using
```
Upload: http://localhost/your-project/upload.php
Admin:  http://localhost/your-project/admin.html
```

## 📁 Project Structure

```
ethiopian-orthodox-hymns/
├── config/
│   └── database.php              # Database connection
├── api/
│   ├── upload_handler.php        # Upload processing
│   └── hymns.php                 # Hymns API
├── database/
│   ├── schema.sql                # Database schema
│   └── schema_updated.sql        # Schema updates
├── css/
│   ├── style.css                 # Main styles
│   └── responsive.css            # Mobile styles
├── js/
│   ├── script.js                 # Main JavaScript
│   ├── dynamic-categories.js    # Category management
│   └── dynamic-upload.js         # Upload functionality
├── logs/                         # Error logs (auto-created)
│   ├── php_errors.log
│   ├── upload_errors.log
│   └── api_errors.log
├── images/                       # Images and assets
├── upload.php                    # Upload form (NEW)
├── admin.html                    # Admin dashboard
├── index.html                    # Home page
├── test-db-connection.php        # Database test (NEW)
├── verify-setup.php              # Setup verification (NEW)
├── install.php                   # Installation wizard (NEW)
├── .htaccess                     # Apache configuration
├── README.md                     # This file
├── SETUP_INSTRUCTIONS.md         # Detailed setup guide
├── QUICK_START.md                # Quick reference
└── FIXES_SUMMARY.md              # List of fixes
```

## 🔧 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB)
- Apache web server (XAMPP recommended)
- PDO and PDO_MySQL extensions

## 📋 Database Schema

### Main Tables

1. **hymns** - Stores hymn information
   - id, title_om, title_am, title_en
   - lyrics_om, lyrics_am, lyrics_en
   - status, uploaded_by, created_at

2. **categories** - Hymn categories
   - id, name_am, name_om, name_en
   - description, color_code, icon_path

3. **hymn_categories** - Links hymns to categories
   - hymn_id, category_id

4. **users** - System users
   - id, username, email, password, role

## 🎯 Usage

### Upload a Hymn

1. Go to `upload.php`
2. Fill in:
   - Title (required)
   - Lyrics (required)
   - Category (required)
3. Click "Upload Faarfannaa"
4. Hymn is saved to database

### Verify in phpMyAdmin

1. Open phpMyAdmin
2. Select `ethiopian_orthodox_hymns` database
3. Click `hymns` table
4. Click "Browse" to see all hymns

### Check Logs

If something goes wrong, check:
- `logs/php_errors.log` - PHP errors
- `logs/upload_errors.log` - Upload errors
- `logs/api_errors.log` - API errors

## 🔍 Troubleshooting

### Database Connection Failed
```
✅ Check: XAMPP MySQL is running
✅ Check: Database name is "ethiopian_orthodox_hymns"
✅ Check: config/database.php credentials
✅ Run: test-db-connection.php
```

### Upload Not Saving to Database
```
✅ Check: logs/upload_errors.log
✅ Check: Browser console (F12)
✅ Run: verify-setup.php
✅ Verify: Database schema imported
```

### Audio Path Error
```
✅ Run: database/schema_updated.sql
✅ This makes audio_path optional
```

## 📚 Documentation

- **SETUP_INSTRUCTIONS.md** - Detailed setup guide with troubleshooting
- **QUICK_START.md** - Quick reference for common tasks
- **FIXES_SUMMARY.md** - Complete list of fixes and changes

## 🔐 Default Admin User

```
Username: admin
Email: admin@ethiopianhymns.org
Password: admin123
Role: admin
```

## 🛠️ Development

### Enable Error Reporting

Already enabled in:
- `config/database.php`
- `api/upload_handler.php`
- `.htaccess`

### Test Database Connection

```php
http://localhost/your-project/test-db-connection.php
```

### Verify Setup

```php
http://localhost/your-project/verify-setup.php
```

## 📊 API Endpoints

### GET /api/hymns.php
Fetch all hymns with categories

### POST /api/upload_handler.php
Upload new hymn
```json
{
  "title": "Hymn Title",
  "lyrics": "Hymn Lyrics",
  "category": "1"
}
```

## 🎨 Customization

### Add New Category

1. Go to phpMyAdmin
2. Select `categories` table
3. Insert new row with:
   - name_am, name_om, name_en
   - description
   - color_code (hex color)

### Modify Upload Form

Edit `upload.php` to add/remove fields

### Change Database Credentials

Edit `config/database.php`:
```php
private $host = 'localhost';
private $db_name = 'your_database';
private $username = 'your_username';
private $password = 'your_password';
```

## 🔒 Security

- ✅ PDO prepared statements (SQL injection protection)
- ✅ Input validation
- ✅ Error logging (not displayed to users)
- ✅ Transaction support
- ✅ .htaccess protection for sensitive files

## 📝 License

This project is for the Ethiopian Orthodox Tewahedo Church community.

## 🤝 Contributing

Contributions are welcome! Please:
1. Test your changes thoroughly
2. Update documentation
3. Follow existing code style
4. Add error handling

## 📞 Support

For issues or questions:
1. Check documentation files
2. Review logs in `logs/` directory
3. Run `verify-setup.php` for diagnostics
4. Check `SETUP_INSTRUCTIONS.md` for troubleshooting

## ✅ Success Checklist

- [ ] XAMPP running (Apache + MySQL)
- [ ] Database created and schema imported
- [ ] verify-setup.php shows 100% complete
- [ ] Can upload hymn via upload.php
- [ ] Hymn visible in phpMyAdmin
- [ ] No errors in logs/

## 🎉 Credits

Built for the Ethiopian Orthodox Tewahedo Church
Haramaya University Oromo Language Choir (GAREE FAARUU YMYHKAO)

---

**Version:** 2.0  
**Last Updated:** February 2026  
**Status:** Production Ready ✅
