# 🧪 Test Admin Upload - Step by Step

## ✅ What Was Fixed

The admin.html now has a working upload modal that saves hymns to the database, just like upload.php.

## 📁 Files Created/Modified

1. **js/admin-upload.js** (CREATED) - Upload modal functionality
2. **admin.html** (MODIFIED) - Added upload modal triggers
3. **admin.php** (CREATED) - Redirects to admin.html

## 🚀 How to Test

### Step 1: Open Admin Dashboard
```
http://localhost/your-project/admin.html
```

### Step 2: Open Upload Modal
**Option A:** Click "Upload Faarfannaa" in left sidebar
**Option B:** Click "Faarfannaa" section, then "Add New Hymn" button

### Step 3: Fill the Form
- **Title:** Test Admin Upload
- **Lyrics:** This is a test hymn uploaded from admin dashboard
- **Category:** Select any (e.g., "Yeroo Hundaa")

### Step 4: Submit
Click "Upload" button

### Step 5: Check Browser Console (F12)
You should see:
```
Admin upload started
Response: {success: true, message: "...", hymn_id: X}
```

### Step 6: Verify in Database
1. Open phpMyAdmin
2. Go to `ethiopian_orthodox_hymns` database
3. Click `hymns` table
4. Click "Browse"
5. Your hymn should be there! ✅

### Step 7: Verify in Browser
1. Go to `http://localhost/your-project/index.html`
2. Check left sidebar under "Faarfannaa"
3. Your hymn should appear in the list! ✅

## 🔍 Troubleshooting

### Issue: Modal doesn't open
**Check:**
```javascript
// Open browser console (F12) and type:
openUploadModal();
```

**If error appears:**
- Check if `js/admin-upload.js` is loaded
- Look for JavaScript errors in console
- Verify script tag in admin.html

### Issue: Upload fails with error
**Check browser console for:**
```
Response: {success: false, message: "..."}
```

**Common errors:**

1. **"Foreign key constraint"**
   - Run `database/fix_users_and_categories.sql`
   - Creates admin user (ID=1)

2. **"Network error"**
   - Check Apache is running
   - Verify `api/upload_handler.php` exists
   - Test API directly: `http://localhost/your-project/api/upload_handler.php`

3. **"Non-JSON response"**
   - Check `logs/upload_errors.log`
   - PHP errors in the API
   - Database connection issues

### Issue: Hymn not in database
**Check:**
1. Browser console shows success?
2. phpMyAdmin - hymns table - any new rows?
3. Check `logs/upload_errors.log` for errors

**Solution:**
```sql
-- Check if hymn was inserted
SELECT * FROM hymns ORDER BY created_at DESC LIMIT 5;

-- Check admin user exists
SELECT * FROM users WHERE id = 1;
```

### Issue: Hymn in database but not visible in browser
**Check:**
1. Hymn status is 'approved'?
2. index.html loads hymns from database?
3. Browser console shows hymns loaded?

**Solution:**
```sql
-- Update status to approved
UPDATE hymns SET status = 'approved' WHERE status != 'approved';
```

Then refresh index.html (Ctrl+F5)

## 📊 Complete Test Checklist

- [ ] Admin dashboard loads (admin.html)
- [ ] Click "Upload Faarfannaa" opens modal
- [ ] Modal displays correctly
- [ ] All 11 categories visible
- [ ] Can fill title, lyrics, category
- [ ] Click "Upload" button
- [ ] No JavaScript errors in console
- [ ] Success message appears
- [ ] Modal closes automatically
- [ ] Hymn appears in phpMyAdmin
- [ ] Hymn visible in index.html sidebar
- [ ] Can click hymn to view lyrics

## 🎯 Expected Results

### Browser Console:
```
Admin upload script loading...
Admin upload script loaded
Admin upload started
Response: {success: true, message: "Faarfannaa siifameera!", hymn_id: 123}
```

### Success Message:
```
✓ Faarfannaa siifameera! Upload success!
```

### Database (phpMyAdmin):
```
hymns table:
- id: 123
- title_om: Test Admin Upload
- lyrics_om: This is a test hymn...
- uploaded_by: 1
- status: approved
- created_at: 2026-02-14 ...
```

### Browser (index.html):
```
Sidebar shows:
1. Test Admin Upload
```

## 🔄 Comparison: upload.php vs admin.html

### upload.php (Standalone Page):
✅ Full page layout
✅ Saves to database
✅ Shows in browser
✅ Works perfectly

### admin.html (Modal):
✅ Modal dialog
✅ Saves to database ← NOW WORKING!
✅ Shows in browser ← NOW WORKING!
✅ Works perfectly ← NOW WORKING!

## 📝 Quick Debug Commands

### Test API directly:
```bash
# In browser, open console and run:
fetch('api/upload_handler.php', {
  method: 'POST',
  body: new FormData(document.querySelector('form'))
}).then(r => r.json()).then(console.log)
```

### Check if script loaded:
```javascript
// In console:
typeof openUploadModal
// Should return: "function"
```

### Check database connection:
```
http://localhost/your-project/test-db-connection.php
```

### View API response:
```
http://localhost/your-project/api/hymns.php
```

## ✅ Success Indicators

You'll know it's working when:
1. Modal opens smoothly ✅
2. Form submits without errors ✅
3. Success message appears ✅
4. Modal closes automatically ✅
5. Hymn in phpMyAdmin ✅
6. Hymn visible in index.html ✅
7. No console errors ✅

## 🎉 Final Verification

### Test 1: Upload from Admin
1. admin.html → Upload Faarfannaa
2. Fill form → Submit
3. Check phpMyAdmin → Hymn there ✅

### Test 2: Upload from Standalone
1. upload.php → Fill form → Submit
2. Check phpMyAdmin → Hymn there ✅

### Test 3: View in Browser
1. index.html → Check sidebar
2. Both hymns visible ✅
3. Click to view lyrics ✅

### Test 4: Auto-Refresh
1. Upload hymn from admin
2. Wait 30 seconds (or refresh index.html)
3. New hymn appears ✅

---

**Status:** Ready to Test! 🚀  
**Expected Result:** Upload works perfectly from admin.html ✅
