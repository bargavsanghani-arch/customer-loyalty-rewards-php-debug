# Assumptions and design decisions

1. **Purchase proof:** Each eligible product box contains one unique random code, preferably under a scratch-off label or inside sealed packaging. A customer must enter that code while logged in. This is the proof-of-purchase mechanism; no invoice upload or retailer integration was specified.
2. **Returning customer identity:** Customers register using a unique email address and password. Phone number is collected as a contact field, not used as the login key.
3. **Code format:** Codes are 32 hexadecimal characters (128 bits of randomness from `random_bytes(16)`) displayed uppercase. The system stores only SHA-256 hashes and the last four characters.
4. **One-time use:** Each code can be redeemed once. The code hash is unique, the points ledger has a unique key on `reward_code_id`, and redemption is performed in a transaction with a row lock.
5. **Code issuance:** Only an authenticated factory owner can generate codes for an active product. Full codes are displayed once after generation and must be securely printed/placed in boxes. They cannot be recovered from the database.
6. **Points:** Each product has a fixed points-per-box value. The value is copied into the ledger at redemption time so future product configuration changes do not rewrite prior transactions.
7. **Rewards:** The factory owner defines a reward name, points cost and stock. Customer reward requests immediately deduct points and reserve one stock item.
8. **Redemption status:** The owner may approve, mark fulfilled or reject a request. The educational starter does not automatically refund points/stock on rejection; the owner should decide and apply a documented policy before production.
9. **Fraud controls:** Random codes, hashed storage, one-time status, DB uniqueness, transaction locking and CSRF protection reduce common abuse. They do not stop a code thief who obtains an unused code before the buyer.
10. **No OTP/email verification:** The assignment did not require external SMS/email services. Customer email is unique, but ownership is not verified in this version.
11. **Admin setup:** The first admin is created through `setup_admin.php`. The file must be deleted after the first account is created.
12. **No multiple factories:** One factory owner/admin and one product/reward catalogue are assumed.
13. **Stock:** Reward stock is a simple integer maintained by the application. There is no warehouse or shipping system.
14. **Privacy:** Customer name, email and phone are visible in the owner dashboard. Deploy only with an appropriate privacy notice, access controls, HTTPS and retention policy.
15. **Currency:** No cash value is assigned to points; they are a loyalty balance only.
