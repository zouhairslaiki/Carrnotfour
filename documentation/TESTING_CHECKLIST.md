# Testing Checklist - CarrNotFour ✅

## Before Testing
- [ ] XAMPP is running (Apache + MySQL)
- [ ] Database `test` exists with all tables imported
- [ ] All PHP files are in `C:\xampp\htdocs\projet\`
- [ ] Can access http://localhost/projet

---

## User Authentication
- [ ] Login page loads at http://localhost/projet/Carrnotfour/code/login.php
- [ ] Can login with: `Zouhair.Slaiki@emsi-edu.ma` / `1234`
- [ ] After login, redirects to category page
- [ ] Logout button appears in top navigation

---

## Shopping Cart Functionality
- [ ] Can view categories at http://localhost/projet/Carrnotfour/code/clientcat.php
- [ ] Can add products to cart
- [ ] Cart page loads and shows items: http://localhost/projet/Carrnotfour/code/cart.php
- [ ] Each item shows: product name, price, delete button (🗑️)
- [ ] Total price calculated correctly
- [ ] Delete button shows confirmation dialog
- [ ] Clicking "Ok" removes item from cart
- [ ] Item disappears from cart and total updates
- [ ] Empty cart shows helpful message when all items removed

---

## Payment Page Features
- [ ] Payment page loads: http://localhost/projet/Carrnotfour/code/payer.php
- [ ] Page has two columns: Form (left) + Summary (right)
- [ ] Form includes:
  - [ ] Address field (Adresse)
  - [ ] Postal code field (Code Postal)
  - [ ] City field (Ville)
  - [ ] Payment method selector with 2 options
  - [ ] Submit button (✓ Confirmer le Paiement)
- [ ] Order summary shows:
  - [ ] List of items in cart
  - [ ] Subtotal
  - [ ] Shipping cost
  - [ ] Tax
  - [ ] Final total
- [ ] Trust badges shown (Sécurisée, Livraison, Satisfait)

---

## Database Integration
- [ ] Form validation prevents empty fields
- [ ] Submit button works and shows success message
- [ ] After successful payment:
  - [ ] Redirects to category page after 2 seconds
  - [ ] Success message displays: "Vos informations de paiement..."
  - [ ] New record appears in `payer` table (phpMyAdmin)
  - [ ] Items in `panier` table marked as `paid = 1`

---

## Visual Design
- [ ] All pages have consistent gradient background (#667eea to #764ba2)
- [ ] Navigation bar is sticky and visible
- [ ] Cards/forms have shadows and rounded corners
- [ ] Buttons have hover effects and transitions
- [ ] Mobile responsive (test in browser's mobile view)
- [ ] Text is readable with good contrast
- [ ] Emojis display correctly

---

## Navigation & Links
- [ ] "← Retour" buttons work on all pages
- [ ] Profile dropdown menu appears and shows options
- [ ] "Voir mon profil" links to profile page
- [ ] "Modifier mon nom" links to edit page
- [ ] "Paramètres de sécurité" links to settings
- [ ] "Logout" button works and clears session
- [ ] After logout, redirects to login page

---

## Error Handling
- [ ] Try accessing pages without login → should redirect to login
- [ ] Try submitting payment form with empty fields → shows error
- [ ] Try deleting item multiple times → only deletes one at a time
- [ ] Database connection errors shown clearly

---

## Performance
- [ ] Pages load within 2 seconds
- [ ] No JavaScript errors in console (F12)
- [ ] No PHP warnings or notices in console
- [ ] Images load properly (if any)

---

## Final Sign-Off
- [ ] All tests passed ✅
- [ ] Ready for production
- [ ] User can complete full shopping flow:
  1. Login
  2. Browse categories
  3. Add to cart
  4. View cart
  5. Delete items if needed
  6. Proceed to payment
  7. Fill payment info
  8. Submit payment
  9. Database updated
  10. Logout

---

## Known Issues (if any)
- 

---

## Additional Notes
- Database uses MySQL with PDO for security
- All inputs are sanitized
- Sessions used for user authentication
- Each user's cart is isolated

**Test Date:** _______________
**Tester Name:** _______________
**Status:** _______________
