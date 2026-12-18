CREATE DATABASE IF NOT EXISTS noor_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE noor_store;
CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(40) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','enduser') NOT NULL DEFAULT 'enduser',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS products (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 price DECIMAL(10,2) NOT NULL DEFAULT 0,
 discount DECIMAL(5,2) NOT NULL DEFAULT 0,
 stock INT UNSIGNED NOT NULL DEFAULT 0,
 image VARCHAR(255) NULL,
 description VARCHAR(1000) NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_products_created(created_at),
 CONSTRAINT chk_product_discount CHECK (discount >= 0 AND discount <= 100),
 CONSTRAINT chk_product_price CHECK (price >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- بيانات الحسابات التجريبية: admin/admin12345 و customer/customer12345
INSERT INTO users(username,password_hash,role) VALUES
('admin','$2b$12$0MBo6G57R5aVPQZuXP2zs.ObpwZgxx12gUMiNFvmhTblhvgGoaHJC','admin'),
('customer','$2b$12$heFsplJUXA5hlgWfxRrfYOa7SGGYRYCJ/W3ifTO4QhBj8ycJfnxzm','enduser')
ON DUPLICATE KEY UPDATE username=VALUES(username);
INSERT INTO products(name,price,discount,stock,description) VALUES
('فنجان سُلاف الخزفي',85.00,10.00,18,'فنجان خزفي بتصميم هادئ ولمسة يدوية.'),
('شمعة المساء العطريّة',120.00,0.00,12,'شمعة برائحة دافئة لأمسيات مريحة.'),
('مزهرية غصن الزيتون',160.00,15.00,7,'مزهرية أنيقة تضيف لمسة طبيعية للمكان.')
ON DUPLICATE KEY UPDATE name=VALUES(name);
