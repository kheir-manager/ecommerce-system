# Zanzi Prime Hub Platform

A PHP + MySQL multi-vendor marketplace coursework project.

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8.0+
- Modern browser

## Installation
1. Copy `zanzi-prime-hub` into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/zanzi_prime_hub.sql`.
5. Open `config/database.php` and adjust database credentials if necessary.
6. Visit `http://localhost/zanzi-prime-hub/`.

## Initial admin account
- Email: `admin@zanziprime.test`
- Password: `password`

Change this password after first login.

## Main features
- Public product catalogue and category filtering
- Customer registration and login
- Vendor registration with pending approval
- Admin approval/suspension of vendors
- Vendor store and product management
- Shopping cart and checkout (demo/manual payment selection)
- Orders and vendor-specific order visibility
- B2B business profile, wholesale pricing and quotation request (basic workflow)
- Reviews, admin overview and commission settings
- Prepared SQL statements, password hashing, sessions and role checks

## Important notes
This is a coursework-ready local prototype, not a production payment platform.
Payment options are recorded as payment methods/statuses; no real mobile-money or card gateway is connected.
Shipping, email/SMS notifications, advanced inventory reservations, refunds and production deployment hardening
are future enhancements. Use HTTPS and additional security review before public deployment.

## Suggested test flow
1. Login as admin and approve a vendor after registration.
2. Register a vendor using a second email, then approve it from Admin > Vendors.
3. Login as the vendor and add products.
4. Register/login as a customer, add products to cart and checkout.
5. Review the order in customer, vendor and admin dashboards.


## Assignment requirements added
- Product reviews and feedback: customers/business buyers can review a product after a delivered order; one review per customer/product, editable by resubmission.
- Product returns: customers can request a return for delivered order items and must give a reason. Admin can approve, reject or mark a request completed.
- Payment methods explained at checkout: Cash on Delivery, mobile money (M-Pesa, Tigo Pesa, Airtel Money, HaloPesa) and bank transfer. In this coursework prototype these are manual/demo methods; no live gateway is connected and no card details are collected.
- Brand symbol: `assets/images/logo.svg` and compact ZP mark in the navigation.
- Security: PDO prepared statements, password hashing, CSRF tokens on POST forms, role-based access checks, HTML output escaping, session ID regeneration at login, HttpOnly/SameSite session cookies, and HTTPS-only secure cookies when HTTPS is active.

## Database update
For a fresh installation, import `database/zanzi_prime_hub.sql`. It recreates the database and tables (so back up any existing coursework data first). If you already have data you need to keep, do not import the full SQL file because it contains DROP TABLE statements; apply only the new `returns` table and the unique review index manually.

## Prototype limitations
Mobile money and bank transfer are recorded as selected payment methods only. To accept real payments, integrate and test a provider's official payment gateway and webhook verification. Return approval in this prototype is an administrative workflow; physical collection/refund processing is handled outside the system.

### Payment form simulation update
- Choosing **Mobile Money** reveals a network selector (M-Pesa, Tigo Pesa, Airtel Money, HaloPesa) and a 10-digit phone number field.
- Choosing **Bank Transfer** reveals bank name, account holder name, and transfer reference/transaction number fields.
- These details are validated and saved with the order in `orders.payment_details` as JSON. Mobile Money and Bank Transfer orders are marked `pending` for manual/demo verification. No real payment is processed.
- For a fresh database, the updated `database/zanzi_prime_hub.sql` already includes `payment_details`.
- For an existing database, run `database/migrations/2026_12_add_payment_details.sql` once in phpMyAdmin. Do not re-import the full SQL file if you need to preserve existing records.
