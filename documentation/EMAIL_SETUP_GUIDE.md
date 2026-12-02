# 📧 How to Configure Email Sending

## Quick Setup - Gmail SMTP

### Step 1: Get Gmail App Password

1. Go to your Google Account: https://myaccount.google.com/
2. Click on "Security"
3. Enable "2-Step Verification" if not already enabled
4. Go to "App passwords": https://myaccount.google.com/apppasswords
5. Select "Mail" and "Windows Computer" (or Other)
6. Click "Generate"
7. Copy the 16-character password (e.g., `xxxx xxxx xxxx xxxx`)

### Step 2: Configure email_functions.php

Open: `Carrnotfour/code/email_functions.php`

Replace these lines at the top:
```php
define('SMTP_USERNAME', 'your.email@gmail.com'); // Replace with your Gmail
define('SMTP_PASSWORD', 'your_app_password');     // Replace with Gmail App Password
```

With your actual credentials:
```php
define('SMTP_USERNAME', 'youremail@gmail.com');
define('SMTP_PASSWORD', 'abcd efgh ijkl mnop'); // Your 16-char app password
```

### Step 3: Test

Register a new user - email should be sent automatically!

---

## Alternative: XAMPP Built-in Mail (Not Recommended)

If you want to use XAMPP's mail without Gmail:

1. Edit `C:\xampp\php\php.ini`
2. Find these lines and update:
```ini
[mail function]
SMTP=smtp.gmail.com
smtp_port=587
sendmail_from=your.email@gmail.com
```

3. Restart Apache

---

## For Testing Without Email

The system will automatically show the verification code on screen if email fails!

---

## Troubleshooting

**Problem: Still not sending**
- Make sure 2-Step Verification is enabled in Google
- Use App Password, not regular password
- Check firewall isn't blocking port 587
- Restart Apache after changing php.ini

**Problem: "Less secure app" error**
- Don't use "less secure apps" - use App Passwords instead
- App Passwords are more secure and work better

---

**Need Help?** The code will display on screen if email fails, so you can still test!
