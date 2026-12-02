# 🔐 Email Verification Code System - Quick Setup

## ✅ What Changed

Instead of clicking a link in email, users now:
1. Receive a **6-digit code** via email
2. Enter the code on the website
3. Get verified and auto-logged in

---

## 🚀 Setup Steps

### Step 1: Run this SQL in phpMyAdmin ⚠️ REQUIRED

```sql
-- Add verification code columns
ALTER TABLE `user` ADD COLUMN `email_verified` TINYINT(1) DEFAULT 0 AFTER `PWD`;
ALTER TABLE `user` ADD COLUMN `verification_code` VARCHAR(6) DEFAULT NULL AFTER `email_verified`;
ALTER TABLE `user` ADD COLUMN `code_expires_at` DATETIME DEFAULT NULL AFTER `verification_code`;
ALTER TABLE `user` ADD COLUMN `verified_at` DATETIME DEFAULT NULL AFTER `code_expires_at`;

-- Add user preferences
ALTER TABLE `user` ADD COLUMN `dark_mode` TINYINT(1) DEFAULT 0 AFTER `verified_at`;
ALTER TABLE `user` ADD COLUMN `language` VARCHAR(10) DEFAULT 'fr' AFTER `dark_mode`;
ALTER TABLE `user` ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `language`;

-- Set existing users as verified
UPDATE `user` SET `email_verified` = 1, `verified_at` = NOW() WHERE `email_verified` = 0;
```

---

## 🧪 Test the Flow

### 1. Register New User
```
1. Go to: http://localhost/projet/Carrnotfour/code/sign-up.php
2. Fill in:
   - Username: testuser2026
   - Email: your.email@gmail.com
   - Password: Test123!
   - Language: Français
3. Click "Créer mon compte"
4. Will redirect to verification page
```

### 2. Check Your Email
```
Subject: "CarrNotFour - Votre code de vérification"
Body: Contains a 6-digit code like: 123456
```

### 3. Enter Code
```
1. On verification page, enter the 6-digit code
2. Click "Vérifier mon email"
3. If correct → Verified & auto-logged in → Redirected to shop
4. If wrong → Error message, try again
```

### 4. Code Features
- ⏱️ Expires in 15 minutes
- 📧 Can resend new code
- ✅ Auto-login after verification
- 🚫 Can't login without verifying (optional - currently disabled)

---

## 📧 Email Configuration

### For Testing (No Real Email)

Option 1: **Manual Verification**
```sql
-- In phpMyAdmin, manually verify a user:
UPDATE user 
SET email_verified = 1, verified_at = NOW(), verification_code = NULL 
WHERE LOGIN = 'test@email.com';
```

Option 2: **Check Code in Database**
```sql
-- See what code was generated:
SELECT USERNAME, LOGIN, verification_code, code_expires_at 
FROM user 
WHERE email_verified = 0;
```

### For Production (Real Email)

Use Gmail SMTP in `email_functions.php`:
```php
// Install PHPMailer first
// Then configure SMTP settings
```

---

## 🗂️ Files Updated/Created

### Updated:
- ✅ `sign-up.php` - Generates and sends code
- ✅ `email_functions.php` - Sends code email instead of link
- ✅ `ADD_EMAIL_VERIFICATION_AND_PREFERENCES.sql` - Database schema

### Created:
- ✅ `verify_code.php` - Code entry page

---

## 🎨 User Flow

```
User signs up
    ↓
System generates 6-digit code
    ↓
Code saved in database (expires in 15 min)
    ↓
Email sent with code
    ↓
User redirected to verify_code.php
    ↓
User enters code
    ↓
System validates:
  - Code matches?
  - Not expired?
    ↓
If valid:
  - Mark email as verified
  - Auto-login user
  - Redirect to shop
    ↓
If invalid:
  - Show error
  - Allow retry or resend
```

---

## 🔧 Configuration

### Change Code Expiry Time

In `sign-up.php` and `verify_code.php`:
```php
// Default: 15 minutes
$code_expires_at = date('Y-m-d H:i:s', strtotime('+15 minutes'));

// Change to 30 minutes:
$code_expires_at = date('Y-m-d H:i:s', strtotime('+30 minutes'));
```

### Enable/Disable Login Requirement

Currently, users can login even without verifying. To require verification:

In `login.php`, add this check:
```php
if ($user['email_verified'] == 0) {
    $error = "Veuillez vérifier votre email avant de vous connecter.";
    $login_type = 'user';
} else {
    // ... proceed with login
}
```

---

## 🎯 Features

✅ 6-digit verification code
✅ Email with beautiful HTML template
✅ 15-minute expiry
✅ Resend code option
✅ Auto-login after verification
✅ Dark mode support
✅ Multi-language support
✅ Mobile responsive

---

## 🐛 Troubleshooting

**Problem: "Column not found" error**
→ Run the SQL migration in Step 1

**Problem: Not receiving email**
→ Check spam folder
→ Or check code directly in database

**Problem: Code expired**
→ Click "Renvoyer le code" to get new one

**Problem: Wrong code**
→ Check database for actual code (for testing)

---

## ✨ Quick Test Without Email

```sql
-- 1. Register a user (will create code in database)

-- 2. Check what code was generated:
SELECT verification_code FROM user WHERE LOGIN = 'test@email.com';

-- 3. Enter that code on verify_code.php

-- OR skip verification:
UPDATE user SET email_verified = 1, verified_at = NOW() 
WHERE LOGIN = 'test@email.com';
```

---

**All set! Your verification code system is ready! 🎉**
