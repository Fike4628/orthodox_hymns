# 🔧 Fix Upload Error - Foreign Key Constraint

## Error Message
```
Database error: SQLSTATE[23000]: Integrity constraint violation: 1452 
Cannot add or update a child row: a foreign key constraint fails 
(`ethiopian_orthodox_hymns`.`hymns`, CONSTRAINT `hymns_ibfk_1` 
FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE)
```

## What This Means
The system is trying to upload a hymn with `uploaded_by = 1` (admin user), but user ID 1 doesn't exist in the database.

## Quick Fix (2 Minutes)

### Step 1: Open phpMyAdmin
```
http://localhost/phpmyadmin
```

### Step 2: Select Database
- Click on `ethiopian_orthodox_hymns` in the left sidebar

### Step 3: Run Fix Script
1. Click the **"SQL"** tab at the top
2. Open the file: `database/fix_users_and_categories.sql`
3. Copy **ALL** the contents
4. Paste into the SQL query box
5. Click **"Go"** button at the bottom

### Step 4: Verify Fix
You should see messages like:
```
✅ Users created: 1 row
✅ Categories created: 11 rows
```

### Step 5: Test Upload Again
1. Go to: `http://localhost/your-project/upload.php`
2. Fill in the form
3. Click "Upload Faarfannaa"
4. Should work now! ✅

## What the Fix Does

### 1. Creates Admin User
```sql
INSERT INTO users (id=1, username='admin', role='admin')
```
This creates the required admin user that hymns reference.

### 2. Adds All 11 Categories (in Oromo)
```
1. Fannoo (Masqala) - Finding of the Cross
2. Faarfannaa Dhaloota Kiristoos - Christmas
3. Faarfannaa Cuuphaa (Timkat) - Epiphany
4. Faarfannaa Hosaa'iinaa - Palm Sunday
5. Faarfannaa Du'aa Ka'uumsaa - Easter
6. Faarfannaa Bara Haarawaa - New Year
7. Faarfannaa Yeroo Hundaa - General
8. Faarfannaa Dubartii Maariyaam - St. Mary
9. Faarfannaa Ergammootaa - Apostles
10. Faarfannaa Qulqullootaa - Saints
11. Faarfannaa Faaruu Gaabii - Fasting/Lent
```

## Verify the Fix

### Option 1: Use Test Page
```
http://localhost/your-project/test-db-connection.php
```
Should show:
- ✅ Admin user (ID=1) exists
- ✅ All 11 categories exist

### Option 2: Check Manually in phpMyAdmin

**Check Users:**
```sql
SELECT * FROM users WHERE id = 1;
```
Should return 1 row (admin user)

**Check Categories:**
```sql
SELECT COUNT(*) FROM categories;
```
Should return 11

**List Categories:**
```sql
SELECT id, name_om, name_am FROM categories ORDER BY sort_order;
```
Should show all 11 categories

## Alternative: Manual Fix

If you can't run the SQL file, do this manually:

### Create Admin User
1. In phpMyAdmin, click `users` table
2. Click "Insert" tab
3. Fill in:
   - id: 1
   - username: admin
   - email: admin@ethiopianhymns.org
   - password: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
   - role: admin
   - status: active
4. Click "Go"

### Add Categories
1. Click `categories` table
2. Click "Insert" tab
3. Add each category one by one (see list above)

## Common Issues

### Issue: "Duplicate entry for key 'PRIMARY'"
**Solution:** User or categories already exist. That's OK! The error is harmless.

### Issue: Still getting foreign key error
**Solution:** 
1. Check user ID 1 exists: `SELECT * FROM users WHERE id = 1;`
2. If not, delete and re-run fix script
3. Make sure you selected the correct database

### Issue: Categories not showing in Oromo
**Solution:** 
1. Run the fix script - it updates all category names to Oromo
2. Refresh the upload.php page

## After Fix Works

### Test Upload:
1. Go to upload.php
2. Title: "Test Faarfannaa"
3. Lyrics: "Test qabxii"
4. Category: Select any from dropdown
5. Click Upload
6. Should see: "Faarfannaa siifameera! Upload success!"

### Verify in Database:
1. phpMyAdmin → ethiopian_orthodox_hymns → hymns table
2. Click "Browse"
3. See your test hymn ✅

## Prevention

This error happens when:
- Database schema imported but sample data not inserted
- Users table is empty
- Admin user deleted accidentally

**Solution:** Always run `fix_users_and_categories.sql` after importing schema.

## Need More Help?

1. Run: `test-db-connection.php` - Shows detailed diagnostics
2. Check: `logs/upload_errors.log` - Shows error details
3. Verify: Database name is exactly `ethiopian_orthodox_hymns`
4. Confirm: XAMPP MySQL is running

## Quick Command Reference

```sql
-- Check if admin exists
SELECT * FROM users WHERE id = 1;

-- Check category count
SELECT COUNT(*) FROM categories;

-- List all categories
SELECT id, name_om, name_am FROM categories;

-- Check recent hymns
SELECT id, title_om, uploaded_by, created_at FROM hymns ORDER BY created_at DESC LIMIT 5;
```

---

**Status After Fix:**
- [ ] Admin user exists (ID=1)
- [ ] 11 categories exist
- [ ] Upload works without errors
- [ ] Hymn visible in phpMyAdmin

**Fixed Date:** _______________
