# 📊 phpMyAdmin SQL Setup - Credit Card Integration

## ✅ What You Need to Add to Your Database

Your `payer` table needs 4 new columns to store credit card information.

---

## 🔧 Method 1: Using phpMyAdmin (Easiest)

### Step 1: Open phpMyAdmin
```
Go to: http://localhost/phpmyadmin
Login with your credentials (root / empty password)
```

### Step 2: Select Your Database
```
Click "test" database on the left
```

### Step 3: Modify the payer Table
```
1. Click on "payer" table
2. Click on "Structure" tab
3. Scroll to the bottom
4. Click "Add 4 columns"
5. Fill in as shown below
```

### Step 4: Add These 4 Columns

**Column 1:**
```
Field Name:  card_number
Type:        VARCHAR
Length:      20
Null:        YES (check the box)
```

**Column 2:**
```
Field Name:  card_expiry
Type:        VARCHAR
Length:      5
Null:        YES (check the box)
```

**Column 3:**
```
Field Name:  card_cvv
Type:        VARCHAR
Length:      4
Null:        YES (check the box)
```

**Column 4:**
```
Field Name:  card_name
Type:        VARCHAR
Length:      100
Null:        YES (check the box)
```

Then click "Save"

---

## 🔧 Method 2: Using SQL Query (Copy & Paste)

### In phpMyAdmin:

1. Click "test" database
2. Click "SQL" tab
3. Copy and paste this entire code:

```sql
ALTER TABLE `payer` ADD `card_number` VARCHAR(20) NULL AFTER `pf`;
ALTER TABLE `payer` ADD `card_expiry` VARCHAR(5) NULL AFTER `card_number`;
ALTER TABLE `payer` ADD `card_cvv` VARCHAR(4) NULL AFTER `card_expiry`;
ALTER TABLE `payer` ADD `card_name` VARCHAR(100) NULL AFTER `card_cvv`;
```

4. Click "Go"

---

## 📋 Complete Updated payer Table Structure

After adding the columns, your `payer` table should look like this:

```
Columns:
├─ id              (INT) - User ID
├─ ville           (VARCHAR) - City
├─ adresse         (VARCHAR) - Address
├─ cp              (VARCHAR) - Postal Code
├─ methode         (VARCHAR) - Payment Method
├─ pf              (DECIMAL) - Final Price
├─ card_number     (VARCHAR) - Card Number (NEW!)
├─ card_expiry     (VARCHAR) - Card Expiry (NEW!)
├─ card_cvv        (VARCHAR) - Card CVV (NEW!)
├─ card_name       (VARCHAR) - Card Holder Name (NEW!)
└─ date_paiement   (TIMESTAMP) - Payment Date
```

---

## 🔒 Important Notes

### Why Card Details?
- `card_number` - Stores the credit card number (e.g., "1234 5678 9012 3456")
- `card_expiry` - Stores expiry date (e.g., "12/25" for MM/YY)
- `card_cvv` - Stores the CVV code (e.g., "123")
- `card_name` - Stores the cardholder name (e.g., "JOHN DOE")

### Security Notes
**⚠️ IMPORTANT:** These are for demonstration purposes only!

In a real production system, you should:
- Never store full card numbers
- Use encrypted storage
- Use a payment gateway (Stripe, PayPal)
- Comply with PCI DSS standards

For this project, it's safe to store for testing purposes.

---

## ✅ How to Verify It Worked

### In phpMyAdmin:

1. Click "test" database
2. Click "payer" table
3. Click "Structure" tab
4. Scroll down
5. ✅ You should see all 4 new columns:
   - card_number
   - card_expiry
   - card_cvv
   - card_name

---

## 🧪 Test Data Example

After someone submits a card payment, you should see:

```
id:           1
ville:        Paris
adresse:      123 Rue de la Paix
cp:           75000
methode:      Paiement par carte
pf:           299.99
card_number:  1234 5678 9012 3456
card_expiry:  12/25
card_cvv:     123
card_name:    JOHN DOE
date_paiement: 2026-01-14 15:30:45
```

---

## 📝 PHP Code That Uses These Columns

The code in payer.php now handles both payment types:

### For Cash Payment (Espèces)
```php
INSERT INTO payer (id, ville, adresse, cp, methode, pf) 
VALUES (1, 'Paris', '123 Rue', '75000', 'Espèces', 299.99)
```
Card columns will be NULL

### For Card Payment (Carte)
```php
INSERT INTO payer (id, ville, adresse, cp, methode, pf, card_number, card_expiry, card_cvv, card_name) 
VALUES (1, 'Paris', '123 Rue', '75000', 'Carte', 299.99, '1234 5678 9012 3456', '12/25', '123', 'JOHN DOE')
```
All columns filled

---

## 🧪 Quick Testing Steps

1. **Update your database** (using one of the methods above)
2. **Go to payment page**: http://localhost/projet/Carrnotfour/code/payer.php
3. **Click "💳 Carte Bancaire"** button
4. ✅ Card fields should appear!
5. **Fill in fake card details:**
   - Card: 1234 5678 9012 3456
   - Expiry: 12/25
   - CVV: 123
   - Name: JOHN DOE
6. **Submit the form**
7. **Check phpMyAdmin:**
   - Open payer table
   - ✅ New record should have card details filled

---

## 🆘 Troubleshooting

### "Unknown column 'card_number' in 'field list'"
**Solution:** You haven't added the columns yet. Follow the steps above.

### Card fields don't appear when clicking button
**Solution:** 
- Clear browser cache (Ctrl+Shift+Delete)
- Refresh the page (Ctrl+F5)
- Make sure payer.php was updated

### Can't submit form with card details
**Solution:** Make sure all 4 fields have been added to the database

### phpMyAdmin shows error when running SQL
**Solution:** 
- Copy one line at a time
- Wait for success message
- Then copy the next line

---

## 📊 Full SQL for All Columns

If you want to recreate the entire `payer` table from scratch:

```sql
CREATE TABLE `payer` (
  `id` int(11) NOT NULL,
  `ville` varchar(100) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `cp` varchar(10) NOT NULL,
  `methode` varchar(100) NOT NULL,
  `pf` decimal(10,2) NOT NULL,
  `card_number` varchar(20) DEFAULT NULL,
  `card_expiry` varchar(5) DEFAULT NULL,
  `card_cvv` varchar(4) DEFAULT NULL,
  `card_name` varchar(100) DEFAULT NULL,
  `date_paiement` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id`) REFERENCES `user` (`IDU`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## ✨ What Happens Now

### User Flow with Card Payment:

```
1. User clicks "💳 Carte Bancaire"
   ↓
2. Card detail fields appear:
   ├─ Card Number: [1234 5678 9012 3456]
   ├─ Expiry: [12/25]
   ├─ CVV: [123]
   └─ Name: [JOHN DOE]
   ↓
3. User fills address + card details
   ↓
4. User clicks "✓ Confirmer le Paiement"
   ↓
5. PHP validates:
   ├─ All fields not empty? ✓
   ├─ Card number valid length? ✓
   ├─ Expiry format MM/YY? ✓
   ├─ CVV is 3+ digits? ✓
   └─ Name not empty? ✓
   ↓
6. INSERT into payer table with all card info
   ↓
7. UPDATE panier to mark items as paid
   ↓
8. Show success message
   ↓
9. Redirect to home page
```

---

## 🎯 Summary

**You need to:**
1. ✅ Open phpMyAdmin
2. ✅ Go to "test" database
3. ✅ Open "payer" table
4. ✅ Add 4 new columns (or run SQL query)
5. ✅ Refresh payer.php in browser

**Then:**
- ✅ Card details will appear when "Carte Bancaire" is clicked
- ✅ Card info will be saved to database
- ✅ Everything will work perfectly!

---

**Everything else is already done in payer.php!** ✅

Just update your database with these 4 columns and you're ready to go!
