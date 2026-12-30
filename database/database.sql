CREATE DATABASE IF NOT EXISTS customer_loyalty CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE customer_loyalty;

CREATE TABLE admins (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE customers (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(25) NOT NULL,
 password_hash VARCHAR(255) NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_customer_phone(phone)
) ENGINE=InnoDB;

CREATE TABLE products (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 product_name VARCHAR(150) NOT NULL,
 sku VARCHAR(60) NOT NULL UNIQUE,
 description TEXT NULL,
 points_per_box INT UNSIGNED NOT NULL DEFAULT 10,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE reward_codes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 product_id BIGINT UNSIGNED NOT NULL,
 code_hash CHAR(64) NOT NULL UNIQUE,
 code_hint CHAR(4) NOT NULL,
 status ENUM('unused','redeemed','disabled') NOT NULL DEFAULT 'unused',
 redeemed_by BIGINT UNSIGNED NULL,
 redeemed_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_code_product FOREIGN KEY(product_id) REFERENCES products(id),
 CONSTRAINT fk_code_customer FOREIGN KEY(redeemed_by) REFERENCES customers(id),
 INDEX idx_code_status(status)
) ENGINE=InnoDB;

CREATE TABLE rewards (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 reward_name VARCHAR(150) NOT NULL,
 description TEXT NULL,
 points_required INT UNSIGNED NOT NULL,
 stock INT UNSIGNED NOT NULL DEFAULT 0,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE points_ledger (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 customer_id BIGINT UNSIGNED NOT NULL,
 points_change INT NOT NULL,
 entry_type ENUM('earn','redeem','adjustment') NOT NULL,
 description VARCHAR(255) NOT NULL,
 reward_code_id BIGINT UNSIGNED NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_ledger_customer FOREIGN KEY(customer_id) REFERENCES customers(id),
 CONSTRAINT fk_ledger_code FOREIGN KEY(reward_code_id) REFERENCES reward_codes(id),
 UNIQUE KEY uq_ledger_code(reward_code_id),
 INDEX idx_ledger_customer_date(customer_id,created_at)
) ENGINE=InnoDB;

CREATE TABLE reward_redemptions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 customer_id BIGINT UNSIGNED NOT NULL,
 reward_id BIGINT UNSIGNED NOT NULL,
 points_spent INT UNSIGNED NOT NULL,
 status ENUM('requested','approved','fulfilled','rejected') NOT NULL DEFAULT 'requested',
 admin_note VARCHAR(255) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_redemption_customer FOREIGN KEY(customer_id) REFERENCES customers(id),
 CONSTRAINT fk_redemption_reward FOREIGN KEY(reward_id) REFERENCES rewards(id),
 INDEX idx_redemption_status(status)
) ENGINE=InnoDB;

-- First admin account: create it using setup_admin.php, then delete that setup file.
