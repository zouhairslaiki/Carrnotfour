# Project Setup & Run Instructions

## Database Setup ✓ (Already Complete)

The database has been created with the following tables:
- `user` - User credentials (LOGIN, PWD)
- `categorie` - Product categories (Libelle, Description)
- `produit` - Products (LIBELLE, DESCRIPTION, PRIX, REDUCTION, IMAGE, idc)
- `panier` - Shopping cart (ID, produit, prix, idp, paid)

### Database Creation Query (Already executed in phpMyAdmin):
```sql
CREATE DATABASE IF NOT EXISTS `test`;
USE `test`;

CREATE TABLE IF NOT EXISTS `user` (
  `IDU` INT AUTO_INCREMENT PRIMARY KEY,
  `LOGIN` VARCHAR(100) NOT NULL UNIQUE,
  `PWD` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categorie` (
  `ID` INT AUTO_INCREMENT PRIMARY KEY,
  `Libelle` VARCHAR(255) NOT NULL,
  `Description` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `produit` (
  `ID` INT AUTO_INCREMENT PRIMARY KEY,
  `LIBELLE` VARCHAR(255) NOT NULL,
  `DESCRIPTION` TEXT,
  `PRIX` DECIMAL(10, 2) NOT NULL,
  `REDUCTION` INT DEFAULT 0,
  `IMAGE` VARCHAR(255),
  `idc` INT,
  FOREIGN KEY (`idc`) REFERENCES `categorie`(`ID`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `panier` (
  `ID` INT NOT NULL,
  `produit` VARCHAR(255),
  `prix` DECIMAL(10, 2),
  `idp` INT,
  `paid` BOOLEAN DEFAULT FALSE,
  FOREIGN KEY (`ID`) REFERENCES `user`(`IDU`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## How to Run the Project

### Option 1: Using PHP Built-in Server (Recommended)
```bash
cd C:\Users\Predator PC\Desktop\school\php\projet
php -S localhost:8000
```
Then open your browser and go to: **http://localhost:8000**

### Option 2: Using Apache/XAMPP/WAMP
1. Copy the project folder to your web server's document root (htdocs for XAMPP)
2. Start Apache and MySQL services
3. Access via: **http://localhost/projet** or **http://127.0.0.1/projet**

### Option 3: Using Herd (PHP IDE)
1. Open Herd application
2. Add this folder as a project
3. Herd will provide a local URL like: **http://projet.test**

## Project Structure

### Main Pages:
- `home.html` / `home1.php` - Homepage
- `login.php` - User login
- `sign-up.php` - User registration
- `admin.html` / `login_admin.php` - Admin login

### Client Pages:
- `client.php` - Client dashboard
- `clientcat.php` - Client categories view
- `produit.php` / `produits.php` - Products display
- `panier.php` / `cart.php` - Shopping cart
- `payer.php` - Checkout/Payment page

### Admin Pages:
- `voir_pr.php` - View all products
- `voir_cat.php` - View all categories
- `voir_user.php` - View all users
- `insert_produit.php` - Add new product
- `insertC.php` / `insertP.php` - Insert category/product
- `modifier_C.php` / `modifier_P.php` - Edit category/product
- `supp_pr.php` / `supp_ct.php` / `supp_user.php` - Delete product/category/user

### Database Connection:
- `connect.php` - Centralized database connection (configured for localhost MySQL)

## Database Credentials

- **Host:** localhost
- **Database:** test
- **Username:** root
- **Password:** (empty)

## Troubleshooting

### If you get "Connection Error":
1. Verify MySQL is running
2. Check that database `test` exists
3. Verify credentials in `connect.php`

### If PHP won't start:
1. Try using XAMPP, WAMP, or Herd instead
2. Check Windows execution policies
3. Temporarily disable antivirus if it's blocking PHP

## Test Connection
Visit: **test_connection.php** to verify database connectivity and table structure
