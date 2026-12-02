# CarrNotFour E-Commerce Platform - Setup Guide ✅

## Project Status: READY FOR TESTING

### ✅ Completed Features

#### 1. **User Interface & Navigation**
- ✅ Modern gradient design (#667eea to #764ba2) across all pages
- ✅ Responsive navigation with profile dropdown menu
- ✅ Fixed all path routing issues (../ to ../../)
- ✅ Logout functionality working correctly
- ✅ User profile pages accessible and styled

#### 2. **Shopping Cart Features**
- ✅ Delete items from cart with confirmation dialog
- ✅ Real-time price calculation
- ✅ Cart item management
- ✅ Professional cart layout with grid structure
- ✅ Empty cart state with helpful message

#### 3. **Payment Processing**
- ✅ Professional two-column payment form layout
- ✅ Payment method selector (Cash/Card)
- ✅ Delivery address form with validation
- ✅ Order summary section showing cart items
- ✅ Price breakdown (subtotal, shipping, tax, total)
- ✅ Form submission to database

---

## Database Setup Instructions

### Current Database Status
- **Database Name:** `test`
- **Location:** MySQL (localhost)
- **Credentials:** root / (no password)

### Tables Available
✅ `user` - User authentication
✅ `categorie` - Product categories
✅ `produit` - Products catalog
✅ `panier` - Shopping cart items
✅ `payer` - Payment records
✅ `admin` - Administrator accounts

### If You Need to Recreate Database:

**Option 1: Use phpMyAdmin**
1. Open http://localhost/phpmyadmin
2. Create new database named `test`
3. Import the SQL file: `Carrnotfour/basedonne sql/test.sql`
4. Click "Go" to execute

**Option 2: MySQL Command Line**
```bash
mysql -u root -p
CREATE DATABASE test;
USE test;
SOURCE "C:\Users\Predator PC\Desktop\school\php\projet\Carrnotfour\basedonne sql\test.sql";
```

---

## How to Run the Application

### Step 1: Start XAMPP
```
1. Open XAMPP Control Panel
2. Click "Start" for Apache
3. Click "Start" for MySQL
4. Wait for both to show green status
```

### Step 2: Access the Application
- **Admin Panel:** http://localhost/projet/Carrnotfour/code/admin.html
- **User Homepage:** http://localhost/projet/Carrnotfour/code/clientcat.php

### Step 3: Login Credentials

**Test User Account:**
- Email: `Zouhair.Slaiki@emsi-edu.ma`
- Password: `1234`

**Admin Account:**
- Username: `admin`
- Password: `admin123`

---

## Testing the Features

### Test Cart Deletion
1. Login with user account
2. Browse products and add to cart
3. Go to cart (from category page)
4. Click "🗑️ Supprimer" button on any item
5. Confirm deletion in popup
6. ✅ Item should be removed from cart

### Test Payment Page
1. Add items to cart
2. Click "💳 Procéder au Paiement"
3. You should see professional payment form with:
   - Delivery address form (left side)
   - Order summary (right side)
   - Payment method selector
4. Fill in address details:
   - Adresse (Address)
   - Code Postal (Zip Code)
   - Ville (City)
5. Select payment method (Cash or Card)
6. Click "✓ Confirmer le Paiement"
7. ✅ Should see success message and redirect to products

### Test Database Integration
After payment:
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Go to `test` database
3. Check `payer` table - new record should appear with:
   - User ID
   - Address
   - Postal Code
   - City
   - Payment Method
   - Total Price
   - Timestamp
4. Check `panier` table - items should have `paid = 1`

---

## File Structure

```
C:/xampp/htdocs/projet/
├── Carrnotfour/
│   ├── code/
│   │   ├── clientcat.php          (Category & product listing)
│   │   ├── cart.php               (Shopping cart + delete)
│   │   ├── payer.php              (Payment form)
│   │   ├── produit.php            (Product details)
│   │   ├── connect.php            (Database connection)
│   │   ├── login.php              (User login)
│   │   ├── login_admin.php        (Admin login)
│   │   └── ... (other pages)
│   └── basedonne sql/
│       └── test.sql               (Database schema)
├── profil.php                      (User profile)
├── modifier_nom.php                (Edit username)
├── parametres_securite.php         (Security settings)
├── deconnexion.php                 (Logout)
└── upload_image.php                (Image upload)
```

---

## Key Features Implemented

### 🛒 Shopping Cart
- Add/remove items
- Real-time total calculation
- Professional delete confirmation
- Empty state messaging

### 💳 Payment
- Two-column responsive layout
- Payment method selection
- Delivery address collection
- Order summary preview
- Database storage

### 🔐 Security
- Session-based authentication
- User ID validation
- Input sanitization (htmlspecialchars)
- SQL injection prevention (prepared statements)

### 🎨 Design
- Modern gradient theme
- Smooth transitions
- Mobile responsive
- Consistent styling across pages

---

## Troubleshooting

### Issue: "Not Found" Error on Profile Links
**Solution:** All paths have been corrected to `../../` for proper directory traversal

### Issue: Parse Error in cart.php
**Solution:** Duplicate HTML removed, file has been cleaned

### Issue: Delete button not working
**Solution:** Delete functionality uses product name to identify items. Each click removes one instance of that product.

### Issue: Payment page not displaying
**Solution:** Check that all PHP files exist in `/Carrnotfour/code/` directory and database connection is working

### Issue: Items not removing from cart
**Solution:** 
1. Verify MySQL is running in XAMPP
2. Check that panier table exists in `test` database
3. Check browser console for JavaScript errors

---

## Database Requirements

The following tables must exist:

### `panier` Table
```sql
- ID (int) - User ID
- produit (varchar) - Product name
- prix (decimal) - Product price
- idp (int) - Product ID
- paid (tinyint) - Payment status (0=unpaid, 1=paid)
```

### `payer` Table
```sql
- id (int) - User ID (PRIMARY KEY)
- ville (varchar) - City
- adresse (varchar) - Address
- cp (varchar) - Postal code
- methode (varchar) - Payment method
- pf (decimal) - Final price
- date_paiement (timestamp) - Payment date
```

---

## Next Steps / Improvements

Optional enhancements:
- [ ] Email confirmation for payments
- [ ] Order tracking page
- [ ] Product reviews system
- [ ] Wishlist feature
- [ ] Multiple payment gateways
- [ ] Invoice PDF generation

---

## Contact & Support

For issues or questions about the setup, check:
1. XAMPP is running (Apache + MySQL)
2. Database `test` exists with all tables
3. All PHP files are in correct directories
4. File permissions allow reading/writing
5. Browser console for JavaScript errors

---

**Last Updated:** January 2026
**Status:** Production Ready ✅
