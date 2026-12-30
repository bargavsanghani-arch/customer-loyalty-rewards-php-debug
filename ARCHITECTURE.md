# Architecture — LoyalBox

## Technology choice
Core PHP 8.1+ and PDO are used because the assignment is a small server-rendered web application and the client needs a conventional PHP/MySQL deployment. MySQL InnoDB supports transactions, foreign keys, unique constraints and row locks. Bootstrap 5 provides responsive forms, tables and dashboards without a frontend build pipeline.

## Components
- `register.php`, `login.php`, `logout.php`: customer authentication.
- `customer/`: customer dashboard, code redemption, rewards and history.
- `admin/`: owner authentication, dashboard, products, code batches, rewards, customers and fulfilment.
- `setup_admin.php`: creates the first owner account; remove after use.
- `config/config.php`: database connection, session, CSRF and shared helpers.
- `database/database.sql`: schema and constraints.

## Data model

```mermaid
erDiagram
    CUSTOMERS ||--o{ REWARD_CODES : redeems
    PRODUCTS ||--o{ REWARD_CODES : issues
    CUSTOMERS ||--o{ POINTS_LEDGER : owns
    REWARD_CODES ||--o| POINTS_LEDGER : earns
    CUSTOMERS ||--o{ REWARD_REDEMPTIONS : requests
    REWARDS ||--o{ REWARD_REDEMPTIONS : selected
    CUSTOMERS {
      bigint id PK
      varchar full_name
      varchar email UK
      varchar phone
      varchar password_hash
    }
    PRODUCTS {
      bigint id PK
      varchar sku UK
      varchar product_name
      int points_per_box
    }
    REWARD_CODES {
      bigint id PK
      bigint product_id FK
      char code_hash UK
      enum status
      bigint redeemed_by FK
    }
    POINTS_LEDGER {
      bigint id PK
      bigint customer_id FK
      int points_change
      enum entry_type
      bigint reward_code_id UK
    }
    REWARDS {
      bigint id PK
      varchar reward_name
      int points_required
      int stock
    }
    REWARD_REDEMPTIONS {
      bigint id PK
      bigint customer_id FK
      bigint reward_id FK
      int points_spent
      enum status
    }
```

## Purchase verification and anti-reuse flow
1. Owner adds a product and points-per-box value.
2. Owner generates random codes. The raw code is displayed once; SHA-256 hash is stored.
3. Customer enters the code after purchasing a box.
4. Server normalizes input, hashes it and selects the matching code `FOR UPDATE`.
5. Server verifies status is `unused`, updates it to `redeemed` for the customer and inserts one points ledger entry in the same transaction.
6. Database unique constraints prevent a second ledger entry for the same code.

## Reward flow
1. Owner creates a reward with points cost and stock.
2. Customer sees only active, in-stock rewards.
3. A transaction locks the reward row, checks customer balance and stock, decrements stock, records a negative points ledger entry and creates a request.
4. Owner updates the request status.

## Security
- Password hashing, PDO prepared statements, CSRF tokens, HTML escaping.
- Session ID rotation on successful login.
- Random code generation and hash-only storage.
- Unique constraints and transactional row locking.
- Input validation for email, phone, product SKU, points, stock and code.
- Production additions still needed: rate limiting, email verification, audit logs, password reset and HTTPS.
