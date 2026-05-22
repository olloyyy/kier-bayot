-- ============================================================ -- 01_schema.sql -- Initial database schema for the Inventory CRUD application -- Runs automatically when the MySQL container first starts -- ============================================================ 
  
CREATE DATABASE IF NOT EXISTS inventory_db 
  CHARACTER SET utf8mb4 
  COLLATE utf8mb4_unicode_ci; 
  
USE inventory_db; 
  
CREATE TABLE IF NOT EXISTS products ( 
  id          INT UNSIGNED     NOT NULL AUTO_INCREMENT, 
  name        VARCHAR(150)     NOT NULL, 
  description TEXT, 
  category    VARCHAR(100)     NOT NULL DEFAULT 'Uncategorized', 
  quantity    INT UNSIGNED     NOT NULL DEFAULT 0, 
  unit_price  DECIMAL(10, 2)  NOT NULL DEFAULT 0.00, 
  created_at  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP, 
  updated_at  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP 
                               ON UPDATE CURRENT_TIMESTAMP, 
  PRIMARY KEY (id) 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; 
  -- ── Seed data ────────────────────────────────────────────── 
INSERT INTO products (name, description, category, quantity, unit_price) VALUES 
  ('Wireless Keyboard',   'Compact Bluetooth keyboard',            'Electronics',  45,  29.99), 
  ('USB-C Hub',           '7-in-1 multiport adapter',             'Electronics',  30,  49.99), 
  ('Ergonomic Mouse',     'Vertical ergonomic design',            'Electronics',  60,  39.99), 
  ('Notebook A5',         '200-page ruled notebook',              'Stationery',  120,   4.50), 
  ('Ballpen Set',         'Pack of 12 assorted colors',           'Stationery',  200,   3.25), 
  ('Desk Lamp',           'LED lamp with adjustable brightness',  'Furniture',    25,  22.00), 
  ('Monitor Stand',       'Adjustable bamboo monitor riser',      'Furniture',    18,  35.00), 
  ('HDMI Cable 2m',       'High-speed HDMI 2.0 cable',           'Electronics',  75,   8.99), 
  ('Sticky Notes Pack',   'Pack of 6 pads, 3x3 inches',          'Stationery',  300,   2.99), 
  ('Cable Organizer',     'Silicone cable management clips',      'Accessories',  90,   6.50);