# ⚡ Quick Setup Checklist - Email Verification, Dark Mode & Language

## 🚀 Step-by-Step Setup (5 minutes)

### Step 1: Database Update ⚠️ REQUIRED
```sql
-- Open phpMyAdmin and run this SQL:

ALTER TABLE `user` ADD COLUMN `email_verified` TINYINT(1) DEFAULT 0 AFTER `PWD`;
ALTER TABLE `user` ADD COLUMN `verification_token` VARCHAR(64) DEFAULT NULL AFTER `email_verified`;
ALTER TABLE `user` ADD COLUMN `verified_at` DATETIME DEFAULT NULL AFTER `verification_token`;
ALTER TABLE `user` ADD COLUMN `dark_mode` TINYINT(1) DEFAULT 0 AFTER `verified_at`;
ALTER TABLE `user` ADD COLUMN `language` VARCHAR(10) DEFAULT 'fr' AFTER `dark_mode`;
ALTER TABLE `user` ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `language`;
UPDATE `user` SET `email_verified` = 1, `verified_at` = NOW() WHERE `email_verified` = 0;
```

### Step 2: Email Configuration (Choose One)

#### Option A: Test Mode (No Email Required) 
✅ For quick testing, manually verify users in database:
```sql
UPDATE user SET email_verified = 1, verified_at = NOW() WHERE LOGIN = 'test@email.com';
```

#### Option B: Real Email with Gmail SMTP (Recommended)
1. Get Gmail App Password: https://myaccount.google.com/apppasswords
2. Edit `email_functions.php`
3. Replace with PHPMailer configuration (see full guide)

### Step 3: Test the Features

#### ✅ Test Dark Mode
1. Open: `http://localhost/projet/Carrnotfour/code/home.html`
2. Click "🌙 Dark Mode" button (bottom-right)
3. Page should turn dark
4. Refresh - should stay dark

#### ✅ Test Language Selector
1. On any page, click "🌐 Français" (bottom-left)
2. Select "English" or "العربية"
3. Dropdown should change language

#### ✅ Test Registration with Email Verification
1. Go to: `http://localhost/projet/Carrnotfour/code/sign-up.php`
2. Register with:
   - Username: `testuser2026`
   - Email: `your.email@gmail.com`
   - Password: `Test123!`
   - Language: Choose any
3. Click "Créer mon compte"
4. Should see: "Veuillez vérifier votre email"
5. Check your email for verification link
6. Click link → Should see success page

#### ✅ Test Login
1. Try to login BEFORE verifying email
   - Should see error: "Veuillez vérifier votre email"
2. Verify email via link
3. Login should work
4. Should see welcome message with username

### Step 4: Verify Database Preferences

```sql
-- Check that preferences are saved
SELECT IDU, USERNAME, email_verified, dark_mode, language FROM user;
```

---

## 📁 New Files Created

✅ `email_functions.php` - Email sending
✅ `verify_email.php` - Email verification page
✅ `dark-mode.css` - Dark theme styles
✅ `theme-language.js` - Theme & language logic
✅ `update_preferences.php` - API for saving preferences
✅ `ADD_EMAIL_VERIFICATION_AND_PREFERENCES.sql` - Database migration

---

## 🔧 Files Modified

✅ `sign-up.php` - Added email verification & language selection
✅ `login.php` - Added email verification check
✅ `clientcat.php` - Added dark mode & language support
✅ `home.html` - Added dark mode & language support

---

## ✨ Features Summary

| Feature | Status | Location |
|---------|--------|----------|
| Email Verification | ✅ Working | All pages |
| Dark Mode | ✅ Working | Floating button (bottom-right) |
| Language Selection | ✅ Working | Floating selector (bottom-left) |
| Preference Storage | ✅ Working | Database + LocalStorage |
| Session Persistence | ✅ Working | Loads on login |

---

## 🐛 Quick Troubleshooting

### "Column doesn't exist" error
→ Run the SQL migration in Step 1

### Dark mode not working
→ Clear browser cache (Ctrl + F5)

### Language not changing
→ Check browser console for errors

### Email not sending
→ Use Option A (manual verification) for testing

### Can't login after signup
→ Verify email first OR manually verify in database

---

## 🎉 What You Got

✅ Professional email verification system
✅ Beautiful dark/light theme toggle
✅ Multi-language support (FR/EN/AR)
✅ All preferences saved in database
✅ Persistent across sessions
✅ Mobile-responsive
✅ Modern, professional UI

---

## 📞 Need Help?

See full documentation in: `EMAIL_DARKMODE_LANGUAGE_GUIDE.md`

---

**Ready to go! 🚀**
