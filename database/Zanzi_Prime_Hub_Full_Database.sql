CREATE DATABASE IF NOT EXISTS zanzi_prime_hub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zanzi_prime_hub;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS returns, commissions, quotations, reviews, order_items, orders, cart_items, carts, product_images, products, categories, stores, business_profiles, vendors, settings, users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, email VARCHAR(160) NOT NULL UNIQUE,
 phone VARCHAR(30), password VARCHAR(255) NOT NULL, role ENUM('admin','vendor','customer','business') NOT NULL DEFAULT 'customer',
 status ENUM('active','inactive') NOT NULL DEFAULT 'active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE vendors (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL UNIQUE, business_name VARCHAR(160) NOT NULL,
 status ENUM('pending','approved','rejected') DEFAULT 'pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE stores (
 id INT AUTO_INCREMENT PRIMARY KEY, vendor_id INT NOT NULL UNIQUE, store_name VARCHAR(160) NOT NULL,
 description TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(vendor_id) REFERENCES vendors(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE business_profiles (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL UNIQUE, company_name VARCHAR(160) NOT NULL,
 business_registration VARCHAR(100), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE categories (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY, store_id INT NOT NULL, category_id INT NOT NULL, name VARCHAR(180) NOT NULL,
 description TEXT, price DECIMAL(12,2) NOT NULL, wholesale_price DECIMAL(12,2) NULL,
 min_wholesale_qty INT DEFAULT 10, stock INT NOT NULL DEFAULT 0, image VARCHAR(500),
 status ENUM('active','hidden') DEFAULT 'active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(store_id) REFERENCES stores(id) ON DELETE CASCADE,
 FOREIGN KEY(category_id) REFERENCES categories(id)
) ENGINE=InnoDB;
CREATE TABLE product_images (
 id INT AUTO_INCREMENT PRIMARY KEY, product_id INT NOT NULL, image_path VARCHAR(500) NOT NULL,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE carts (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL UNIQUE, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE cart_items (
 id INT AUTO_INCREMENT PRIMARY KEY, cart_id INT NOT NULL, product_id INT NOT NULL, quantity INT NOT NULL,
 unit_price DECIMAL(12,2) NOT NULL, UNIQUE KEY uq_cart_product(cart_id,product_id),
 FOREIGN KEY(cart_id) REFERENCES carts(id) ON DELETE CASCADE,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE orders (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, store_id INT NOT NULL, total_amount DECIMAL(12,2) NOT NULL,
 delivery_address TEXT NOT NULL, payment_method ENUM('cash_on_delivery','mobile_money','bank_transfer') DEFAULT 'cash_on_delivery',
 payment_details TEXT NULL, payment_status ENUM('unpaid','pending','paid','failed') DEFAULT 'unpaid',
 status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(store_id) REFERENCES stores(id)
) ENGINE=InnoDB;
CREATE TABLE order_items (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NOT NULL, quantity INT NOT NULL,
 unit_price DECIMAL(12,2) NOT NULL, FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
 FOREIGN KEY(product_id) REFERENCES products(id)
) ENGINE=InnoDB;
CREATE TABLE commissions (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, store_id INT NOT NULL,
 amount DECIMAL(12,2) NOT NULL, rate DECIMAL(5,2) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE, FOREIGN KEY(store_id) REFERENCES stores(id)
) ENGINE=InnoDB;
CREATE TABLE quotations (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, product_id INT NOT NULL, store_id INT NOT NULL,
 quantity INT NOT NULL, note TEXT, status ENUM('pending','accepted','declined') DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id),
 FOREIGN KEY(product_id) REFERENCES products(id), FOREIGN KEY(store_id) REFERENCES stores(id)
) ENGINE=InnoDB;
CREATE TABLE reviews (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, product_id INT NOT NULL, rating TINYINT NOT NULL,
 comment TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, UNIQUE KEY uq_user_product_review(user_id,product_id),
 FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(product_id) REFERENCES products(id)
) ENGINE=InnoDB;
CREATE TABLE returns (
 id INT AUTO_INCREMENT PRIMARY KEY, order_item_id INT NOT NULL, user_id INT NOT NULL,
 reason TEXT NOT NULL, status ENUM('pending','approved','rejected','completed') DEFAULT 'pending',
 admin_note TEXT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(order_item_id) REFERENCES order_items(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE settings (
 id INT PRIMARY KEY, commission_rate DECIMAL(5,2) NOT NULL DEFAULT 5.00
) ENGINE=InnoDB;

INSERT INTO categories(name) VALUES
('Electronics'),('Fashion'),('Groceries'),('Furniture'),('Beauty Products'),('Household Goods'),('Others');
INSERT INTO settings(id,commission_rate) VALUES(1,5.00);

-- Demo administrator: email admin@zanziprime.test / password password
INSERT INTO users(name,email,phone,password,role) VALUES
('Zanzi Prime Administrator','admin@zanziprime.test','', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
