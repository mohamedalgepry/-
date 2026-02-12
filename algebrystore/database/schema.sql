CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE permissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL,
  INDEX idx_users_role (role_id),
  FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE vendors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  store_name VARCHAR(180) NOT NULL,
  rating DECIMAL(3,2) DEFAULT 0,
  created_at DATETIME NOT NULL,
  INDEX idx_vendors_user (user_id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name_ar VARCHAR(120) NOT NULL,
  name_en VARCHAR(120) NOT NULL,
  parent_id INT NULL,
  INDEX idx_cat_parent (parent_id)
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vendor_id INT NOT NULL,
  category_id INT NOT NULL,
  name_ar VARCHAR(150) NOT NULL,
  name_en VARCHAR(150) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image_path VARCHAR(255),
  created_at DATETIME NOT NULL,
  INDEX idx_products_vendor (vendor_id),
  INDEX idx_products_category (category_id),
  FULLTEXT idx_products_name (name_ar, name_en),
  FOREIGN KEY (vendor_id) REFERENCES vendors(id),
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  vendor_id INT NOT NULL,
  status VARCHAR(40) NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  created_at DATETIME NOT NULL,
  INDEX idx_orders_user (user_id),
  INDEX idx_orders_vendor (vendor_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (vendor_id) REFERENCES vendors(id)
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  INDEX idx_oi_order (order_id),
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  UNIQUE KEY uniq_user_product (user_id, product_id)
);

CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  user_id INT NOT NULL,
  rating TINYINT NOT NULL,
  comment TEXT,
  created_at DATETIME NOT NULL,
  INDEX idx_reviews_product (product_id)
);

CREATE TABLE coupons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  type ENUM('fixed','percent') NOT NULL,
  value DECIMAL(10,2) NOT NULL,
  active TINYINT(1) NOT NULL DEFAULT 1,
  expires_at DATETIME NULL
);

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  type VARCHAR(50) NOT NULL,
  payload JSON NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  INDEX idx_notifications_user (user_id)
);

CREATE TABLE audit_logs (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  actor_id INT NULL,
  action VARCHAR(120) NOT NULL,
  entity_type VARCHAR(80) NOT NULL,
  entity_id INT NULL,
  context JSON,
  created_at DATETIME NOT NULL,
  INDEX idx_audit_actor (actor_id)
);

CREATE TABLE activity_logs (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  activity VARCHAR(255) NOT NULL,
  ip VARCHAR(45) NOT NULL,
  user_agent VARCHAR(255),
  created_at DATETIME NOT NULL,
  INDEX idx_activity_user (user_id)
);

CREATE TABLE plugins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(120) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  enabled TINYINT(1) NOT NULL DEFAULT 0,
  config JSON
);

INSERT INTO roles (name) VALUES ('admin'), ('vendor'), ('customer');
INSERT INTO permissions (slug) VALUES ('manage-products'), ('manage-orders'), ('view-analytics');
INSERT INTO users (role_id, name, email, password_hash, created_at)
VALUES (1, 'System Admin', 'admin@algebrystore.com', '$2y$10$demo', NOW()),
       (2, 'Vendor One', 'vendor1@algebrystore.com', '$2y$10$demo', NOW()),
       (3, 'Customer One', 'customer1@algebrystore.com', '$2y$10$demo', NOW());
INSERT INTO vendors (user_id, name, store_name, rating, created_at)
VALUES (2, 'Vendor One', 'Store One', 4.80, NOW());
INSERT INTO categories (name_ar, name_en, parent_id)
VALUES ('إلكترونيات', 'Electronics', NULL), ('أزياء', 'Fashion', NULL);
INSERT INTO products (vendor_id, category_id, name_ar, name_en, description, price, stock, image_path, created_at)
VALUES (1,1,'ساعة ذكية','Smart Watch','Enterprise grade gadget',399.00,50,'uploads/watch.webp',NOW()),
       (1,2,'حقيبة فاخرة','Premium Bag','Elegant style',249.00,30,'uploads/bag.webp',NOW());
