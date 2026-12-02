# 🛒 CarrNotFour E-Commerce Platform

A complete e-commerce solution with multi-currency support, multi-language interface, dark mode, and secure payment processing.

## 📁 Project Structure

```
Carrnotfour/
├── code/                          # All PHP application files
│   ├── admin.html                # Admin dashboard
│   ├── login.php                 # User/Admin login
│   ├── sign-up.php              # User registration
│   ├── clientcat.php            # User categories page
│   ├── produit.php              # Products listing
│   ├── cart.php                 # Shopping cart
│   ├── panier.php               # Alternative cart view
│   ├── payer.php                # Payment processing
│   ├── profil.php               # User profile
│   ├── deconnexion.php          # Logout handler
│   ├── voir_user.php            # Admin: User management
│   ├── voir_cat.php             # Admin: Category management
│   ├── voir_pr.php              # Admin: Product management
│   ├── insert_produit.php       # Admin: Add products
│   ├── connect.php              # Database connection
│   ├── security.php             # Security functions
│   ├── translations.php         # Multi-language support
│   ├── countries_currencies.php # Currency conversion
│   ├── dark-mode.css            # Dark theme styles
│   ├── admin-styles.css         # Admin interface styles
│   └── responsive.css           # Responsive design
│
├── basedonne sql/               # Database setup files
│   ├── test.sql                # Main database schema
│   ├── ADD_PHONE_COLUMN.sql    # Phone field migration
│   ├── ADD_COUNTRY_CURRENCY.sql # Multi-currency setup
│   ├── ADD_EMAIL_VERIFICATION_AND_PREFERENCES.sql
│   ├── ADD_USERNAME_FIELD.sql  # Username field migration
│   ├── UPDATE_PANIER_TABLE.sql # Cart table updates
│   └── INSERT_SAMPLE_PAYMENTS.sql # Test data
│
└── documentation/               # Project documentation
    ├── 00-START-HERE.md        # Quick start guide
    ├── QUICK_START.md          # Setup instructions
    ├── DATABASE_SETUP_PHPMYADMIN.md
    ├── SECURITY_GUIDE.md       # Security features
    ├── IMAGE_UPLOAD_GUIDE.md   # File upload setup
    └── [other documentation files]
```

## 🚀 Quick Start

1. **Database Setup**
   ```sql
   - Import: basedonne sql/test.sql
   - Run migrations in order from basedonne sql/
   ```

2. **Configuration**
   ```php
   - Update connect.php with your database credentials
   - Set upload folder permissions (code/uploads/)
   ```

3. **Access URLs**
   - User: http://localhost/projet/Carrnotfour/code/login.php
   - Admin: http://localhost/projet/Carrnotfour/code/login.php?type=admin

## ✨ Features

### User Features
- 🔐 Secure login/registration with email verification
- 🛒 Shopping cart with real-time updates
- 💳 Multiple payment methods (card, PayPal, bank transfer)
- 💱 Multi-currency support (MAD, EUR, USD, GBP)
- 🌍 Multi-language (FR, EN, ES, AR)
- 🌓 Dark/Light mode toggle
- 👤 Profile management with avatar upload
- 📱 Fully responsive design
- 🔒 Secure password management

### Admin Features
- 📊 Dashboard with statistics
- 👥 User management
- 📦 Product management with images
- 📂 Category management
- 💰 Revenue tracking with currency conversion
- 🌓 Dark mode support
- 🍔 Hamburger menu navigation
- 💱 Currency selector

## 🔒 Security Features

- ✅ Password hashing (bcrypt)
- ✅ SQL injection protection (PDO prepared statements)
- ✅ XSS prevention
- ✅ CSRF token protection
- ✅ Session security
- ✅ Rate limiting
- ✅ Secure headers
- ✅ Input validation & sanitization

## 🛠️ Technologies

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Security**: PDO, password_hash, CSRF tokens
- **Payment**: Stripe, PayPal integration ready

## 📝 Default Credentials

**Admin:**
- Email: admin@carrnotfour.com
- Password: admin123

**Test User:**
- Email: test@example.com
- Password: test123

## 🎨 Customization

- **Colors**: Edit CSS variables in dark-mode.css
- **Currencies**: Add rates in countries_currencies.php
- **Languages**: Add translations in translations.php
- **Payment**: Configure in payer.php

## 📧 Support

For issues or questions, refer to documentation/ folder.

## 📄 License

Proprietary - CarrNotFour 2026
