
CREATE DATABASE IF NOT EXISTS chefmealz_db;
USE chefmealz_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS faq;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS promo_codes;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    phone       VARCHAR(20),
    password    VARCHAR(255) NOT NULL,
    role        ENUM('admin','customer') DEFAULT 'customer',
    address     TEXT,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    status      ENUM('active','inactive') DEFAULT 'active'
);

INSERT INTO users (full_name,email,phone,password,role,status) VALUES
('Administrator','admin@chefmealz.lk','+94771234000','$2b$10$arsvLXLV9CR4.P8oKqjngOOIBmBD8Ki5wSYu4nXYyxd0OKvD4xfj6','admin','active'),
('Kasun Perera','kasun@gmail.com','+94771234001','$2b$10$arsvLXLV9CR4.P8oKqjngOOIBmBD8Ki5wSYu4nXYyxd0OKvD4xfj6','customer','active'),
('Nimal Silva','nimal@gmail.com','+94771234002','$2b$10$arsvLXLV9CR4.P8oKqjngOOIBmBD8Ki5wSYu4nXYyxd0OKvD4xfj6','customer','active'),
('Sanduni K.','sanduni@gmail.com','+94771234003','$2b$10$arsvLXLV9CR4.P8oKqjngOOIBmBD8Ki5wSYu4nXYyxd0OKvD4xfj6','customer','active'),
('Amali Fernando','amali@gmail.com','+94771234004','$2b$10$arsvLXLV9CR4.P8oKqjngOOIBmBD8Ki5wSYu4nXYyxd0OKvD4xfj6','customer','active');

CREATE TABLE categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    icon        VARCHAR(10) DEFAULT '🍽️',
    description VARCHAR(255),
    status      ENUM('active','inactive') DEFAULT 'active',
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name,icon,description) VALUES
('Kottu','🍜','Sri Lankan stir-fried chopped roti'),
('Rice & Curry','🍚','Traditional Sri Lankan rice dishes'),
('Noodles','🍝','Local and Asian noodle dishes'),
('Burgers','🍔','Gourmet beef and chicken burgers'),
('Pizza','🍕','Wood-fired and pan pizzas'),
('Desserts','🍰','Sweet treats and local desserts'),
('Beverages','🥤','Cold drinks, juices and smoothies');

CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    category_id INT,
    description TEXT,
    price       DECIMAL(10,2) NOT NULL,
    image       VARCHAR(255) DEFAULT 'default.jpg',
    tag         VARCHAR(50),
    status      ENUM('available','unavailable') DEFAULT 'available',
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

INSERT INTO products (name,category_id,description,price,image,tag) VALUES
('Chicken Kottu',1,'Shredded roti stir-fried with chicken, egg and spices.',1200.00,'img 01.png','🏆 Best Seller'),
('Egg Kottu',1,'Classic kottu with egg and vegetables.',950.00,'img 07.jpg',''),
('Cheese Kottu',1,'Kottu topped with melted cheese and spices.',1100.00,'img 07.jpg','🧀 Special'),
('Chicken Biriyani',2,'Fragrant basmati rice with spiced chicken.',1250.00,'img 14.jpg',"👨‍🍳 Chef's Pick"),
('Mutton Biriyani',2,'Slow-cooked mutton with aromatic basmati.',1500.00,'img 15.jpeg','💎 Premium'),
('Rice & Curry',2,'Traditional Sri Lankan rice with curry.',900.00,'img 16.jpg','🇱🇰 Local'),
('Korean Noodles',3,'Spicy garlic noodles with vegetables.',1350.00,'img 22.webp','🆕 New'),
('Classic Burger',4,'Beef patty, cheddar and special sauce.',950.00,'img 29.webp','🔥 Trending'),
('BBQ Chicken Burger',4,'Grilled chicken with smoky BBQ sauce.',1050.00,'img 29.webp','⭐ Popular'),
('BBQ Chicken Pizza',5,'Smoky BBQ sauce, chicken and cheddar.',2250.00,'img 25.webp','⭐ Popular'),
('Margherita Pizza',5,'Classic tomato, mozzarella and basil.',1900.00,'img 40.jpg','🌿 Veg'),
('Chocolate Lava Cake',6,'Warm chocolate cake with molten centre.',380.00,'img 48.jpg','🍰 Dessert'),
('Watalappan',6,'Traditional coconut custard with jaggery.',280.00,'img 50.jpg','🇱🇰 Local Fav'),
('Mango Juice',7,'Fresh mango blended with lime.',250.00,'img 51.jpg','🥤 Cold');

CREATE TABLE orders (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    order_code     VARCHAR(20) NOT NULL UNIQUE,
    user_id        INT,
    total          DECIMAL(10,2) NOT NULL,
    status         ENUM('pending','confirmed','preparing','on_the_way','delivered','cancelled') DEFAULT 'pending',
    address        TEXT,
    payment_method ENUM('cash','card','online') DEFAULT 'cash',
    promo_code     VARCHAR(50),
    discount       DECIMAL(10,2) DEFAULT 0.00,
    notes          TEXT,
    created_at     DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at     DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO orders (order_code,user_id,total,status,address,payment_method) VALUES
('CF5230',2,2400.00,'delivered','12 Temple Rd, Kandy','cash'),
('CF5231',3,1250.00,'delivered','45 Galle Rd, Colombo','card'),
('CF5232',4,2250.00,'on_the_way','7 Lake Rd, Negombo','cash'),
('CF5233',2,950.00,'preparing','12 Temple Rd, Kandy','cash'),
('CF5234',5,1500.00,'pending','22 Beach Rd, Galle','card');

CREATE TABLE order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    product_id INT,
    qty        INT NOT NULL DEFAULT 1,
    price      DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

INSERT INTO order_items (order_id,product_id,qty,price) VALUES
(1,1,2,1200.00),(2,4,1,1250.00),(3,10,1,2250.00),(4,8,1,950.00),(5,5,1,1500.00);

CREATE TABLE faq (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    question   VARCHAR(255) NOT NULL,
    answer     TEXT NOT NULL,
    status     ENUM('active','inactive') DEFAULT 'active',
    sort_order INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO faq (question,answer,sort_order) VALUES
('How long does delivery take?','Our average delivery time is 30 minutes.',1),
('Do you offer free delivery?','Yes! Free delivery on all orders.',2),
('Can I customize my order?','Yes. Add special instructions in the cart.',3),
('What payment methods are accepted?','Cash, cards, FriMi and iPay.',4),
('How do I use a promo code?','Enter code in cart before checkout. Use CHEFNEW for 20% off!',5);

CREATE TABLE promo_codes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    code       VARCHAR(50) NOT NULL UNIQUE,
    type       ENUM('percent','fixed') DEFAULT 'percent',
    value      DECIMAL(10,2) NOT NULL,
    max_uses   INT DEFAULT 0,
    used_count INT DEFAULT 0,
    expires_at DATE,
    status     ENUM('active','inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO promo_codes (code,type,value,max_uses,expires_at) VALUES
('CHEFNEW','percent',20.00,1000,'2026-12-31'),
('SAVE50','fixed',50.00,500,'2026-06-30');

CREATE TABLE contact_messages (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    phone      VARCHAR(20),
    subject    VARCHAR(150),
    message    TEXT,
    status     ENUM('unread','read','resolved') DEFAULT 'unread',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO contact_messages (name,email,subject,message) VALUES
('Saman Perera','saman@lk','Delivery Problem','My order was late.'),
('Ayesha R.','ayesha@lk','Payment Query','I was charged twice.'),
('Nuwan M.','nuwan@lk','Order Issue','Wrong item delivered.');
