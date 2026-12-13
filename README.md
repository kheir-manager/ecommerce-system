# Zanzi Prime Hub Platform

A PHP + MySQL multi-vendor marketplace coursework project.

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8.0+
- Modern browser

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
