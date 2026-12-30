# LoyalBox — Customer Loyalty Rewards System

A Core PHP and MySQL loyalty platform for a factory that sells physical products in boxes.

## Features
- Customer registration/login and points dashboard.
- Factory owner login and dashboard.
- Product catalogue with SKU and points per box.
- Factory-generated, cryptographically random one-time codes.
- Customers submit a code to prove purchase and earn points.
- Codes are stored as SHA-256 hashes; full codes are displayed only once after generation.
- Duplicate/reuse protection using unique database constraints and a row lock.
- Reward catalogue, stock tracking, customer redemption requests and owner fulfilment status.
- Customer transaction history and owner monitoring pages.

## Requirements
- PHP 8.1+ with PDO MySQL and mbstring.
- MySQL 5.7+ or MariaDB 10.4+.
- Apache / XAMPP.

## XAMPP installation
1. Extract the folder to `C:\\xampp\\htdocs\\customer-loyalty-rewards`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin` and import `database/database.sql`.
4. Check database credentials in `config/config.php` (default XAMPP user is `root`, blank password).
5. Open `http://localhost/customer-loyalty-rewards/setup_admin.php`.
6. Create the first factory owner account using a strong password of at least 10 characters.
7. **Immediately delete `setup_admin.php` after creating the admin.**
8. Visit `http://localhost/customer-loyalty-rewards/` for customers.
9. Admin login: `http://localhost/customer-loyalty-rewards/admin/login.php`.

## Factory owner workflow
1. Sign in to the admin area.
2. Add products and set the points earned per box.
3. Open Code batches, choose a product and generate codes.
4. Print or securely transfer the generated codes to the packaging/label team. The full codes are displayed once only.
5. Add rewards and set required points and stock.
6. Monitor customers, code redemption and reward requests.
7. Approve, fulfil or reject reward requests.

## Customer workflow
1. Register and sign in.
2. Buy an eligible product.
3. Find the unique code inside the box.
4. Enter it in **Enter code**.
5. The server validates the code and awards the product's points once.
6. Browse rewards and submit a redemption request when the balance is sufficient.

## Security decisions
- Passwords use `password_hash()` / `password_verify()`.
- Database access uses PDO prepared statements.
- POST forms use CSRF tokens.
- Session ID is regenerated after login.
- Codes are generated using `random_bytes(8)` and stored as SHA-256 hashes.
- Unique code hash and unique ledger code constraints prevent duplicate claims.
- Code redemption runs in a transaction and locks the selected code row.
- Customer input and rendered output are validated/escaped.

## Important limitations / production notes
- This is an educational starter project, not a production-certified financial rewards platform.
- The customer proves purchase by submitting a unique code physically placed inside an eligible product box. Codes must be printed and inserted securely by the factory.
- No SMS OTP, email verification, QR scanning, invoice upload, shipping integration or automated fulfilment is included.
- Add HTTPS, password reset, rate limiting, admin audit logs, customer data deletion and backups before real-world deployment.
- If a code is exposed before packaging, it can be claimed by someone else. Use scratch-off/inside-box labels and secure code custody.
- A rejected redemption currently does not refund points or restore stock automatically. Review the business policy before production use.
- The first admin setup file must be deleted after use.

## Project structure
```
customer-loyalty-rewards/
├── admin/
├── assets/css/
├── config/
├── customer/
├── database/
├── tests/
├── index.php
├── register.php
├── login.php
├── logout.php
├── setup_admin.php
├── ASSUMPTIONS.md
├── AI_LOG.md
├── ARCHITECTURE.md
└── .env.example
```
