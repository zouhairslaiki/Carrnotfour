# Currency System Setup Guide

## 🎯 What Was Added:

### 1. **Country & Currency Selection in Registration**
   - Users can now select their country during registration
   - Currency is automatically assigned based on country
   - 30+ countries supported with their local currencies

### 2. **Currency Settings Page** (`parametres_devise.php`)
   - Users can change their currency anytime from their profile
   - Shows current currency with symbol
   - Lists all available countries and currencies

### 3. **Currency Conversion System** (`countries_currencies.php`)
   - Automatic currency conversion
   - Exchange rates from EUR base
   - Proper formatting for each currency

### 4. **Supported Currencies:**
   - 🇫🇷 EUR (€) - France
   - 🇺🇸 USD ($) - United States
   - 🇬🇧 GBP (£) - United Kingdom
   - 🇸🇦 SAR (ر.س) - Saudi Arabia
   - 🇦🇪 AED (د.إ) - UAE
   - 🇲🇦 MAD (DH) - Morocco
   - And 24 more currencies!

## 📋 Setup Steps:

### Step 1: Update Database
Run this SQL in phpMyAdmin:

```sql
ALTER TABLE `user` 
ADD COLUMN `country` VARCHAR(2) DEFAULT 'FR' AFTER `language`,
ADD COLUMN `currency` VARCHAR(3) DEFAULT 'EUR' AFTER `country`;

UPDATE `user` SET `country` = 'FR', `currency` = 'EUR' WHERE `country` IS NULL;
```

### Step 2: Test Registration
1. Go to sign-up.php
2. You'll see a new "Country" dropdown
3. Select your country - currency is auto-assigned
4. Complete registration

### Step 3: Test Currency Change
1. Login to your account
2. Go to Profile (Mon Compte → Voir Profil)
3. Click "💱 Devise" button
4. Select a new country/currency
5. All prices will update automatically

## 🎨 Features:

✅ **30+ Countries** with local currencies
✅ **Automatic Currency Conversion** based on live-ish rates
✅ **Beautiful UI** matching CarrNotFour design
✅ **Multi-language Support** (FR/EN/AR)
✅ **Dark Mode Support**
✅ **Profile Integration** - Easy access to change currency

## 💡 How Prices Will Display:

- **EUR user**: €10.00
- **USD user**: $11.00
- **GBP user**: £8.60
- **SAR user**: ر.س41.20
- **AED user**: د.إ40.40

## 📝 Notes:

- Prices are stored in EUR in database
- Converted on-the-fly for display
- Users can change currency anytime
- No need to re-register
- Existing users default to EUR (France)

## 🚀 Next Steps (Optional):

1. Update exchange rates periodically
2. Add more countries if needed
3. Display prices across all product pages
4. Add currency converter tool for users

Enjoy your international e-commerce platform! 🌍💰
