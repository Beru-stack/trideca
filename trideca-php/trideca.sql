-- ---------------------------------------------------------------------------
-- Trideca — the database for the shop stock and sales tracker (DBT 1305)
--
-- Import this file in XAMPP to build the database trideca_web.
-- Importing it again is safe: it deletes trideca_web and builds it afresh.
--
-- If phpMyAdmin crashes MySQL on your laptop, use the command line instead:
--   mysql -u root < trideca.sql
-- from the folder that holds this file.
-- ---------------------------------------------------------------------------

DROP DATABASE IF EXISTS trideca_web;
CREATE DATABASE trideca_web
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE trideca_web;


-- --- Products ----------------------------------------------------------------
-- One row per item the shop sells. low_stock is the level at which the
-- product counts as running low, and the products page warns about it.

CREATE TABLE product (
    product_id   INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(60)  NOT NULL UNIQUE,
    price        DECIMAL(10,2) NOT NULL,
    stock        INT           NOT NULL DEFAULT 0,
    low_stock    INT           NOT NULL DEFAULT 5,

    CONSTRAINT chk_product_price CHECK (price > 0),
    CONSTRAINT chk_product_stock CHECK (stock >= 0)
);


-- --- Sales -------------------------------------------------------------------
-- One row per sale. The total is the price at the time of the sale times
-- the quantity, and it is stored so it never changes if the price changes
-- later. Recording a sale takes the quantity out of the product's stock.

CREATE TABLE sale (
    sale_id    INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT           NOT NULL,
    quantity   INT           NOT NULL,
    total      DECIMAL(10,2) NOT NULL,
    sale_date  DATE          NOT NULL,

    CONSTRAINT fk_sale_product
        FOREIGN KEY (product_id) REFERENCES product(product_id),
    CONSTRAINT chk_sale_quantity CHECK (quantity > 0),
    CONSTRAINT chk_sale_total CHECK (total > 0)
);

CREATE INDEX idx_sale_date ON sale(sale_date);


-- --- Shops -------------------------------------------------------------------
-- One row per duka registered on the register page.

CREATE TABLE shop (
    shop_id    INT AUTO_INCREMENT PRIMARY KEY,
    shop_name  VARCHAR(60) NOT NULL,
    owner_name VARCHAR(60) NOT NULL,
    phone      VARCHAR(20) NOT NULL,
    location   VARCHAR(40) NOT NULL
);


-- --- Accounts ---------------------------------------------------------------
-- One row per duka that can log in. Each account belongs to one shop.
-- The password is stored as a hash, never as plain text, so nobody
-- reading this table can see the password. The hash is made when the
-- duka registers, in process-register.php — no password is seeded here.
-- The seed shop below, Mama Njeri Duka, has no account, so it cannot
-- log in. Register a new duka to test logging in.

CREATE TABLE account (
    account_id    INT AUTO_INCREMENT PRIMARY KEY,
    shop_id       INT          NOT NULL,
    phone         VARCHAR(20)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,

    CONSTRAINT fk_account_shop
        FOREIGN KEY (shop_id) REFERENCES shop(shop_id)
);


-- --- Products: the four from the static site ---------------------------------
-- Stock is the count on the shelf now, after the sales below.

INSERT INTO product (product_name, price, stock, low_stock) VALUES
    ('Maize flour 2kg', 180.00, 42, 5),
    ('Sugar 1kg',       160.00, 35, 5),
    ('Cooking oil 1L',  320.00, 18, 5),
    ('Tea leaves 250g', 140.00,  9, 10);


-- --- Sales: four sales, one product each --------------------------------------
-- The old orders page showed orders with two items in one order, such as
-- Maize flour and Sugar for KES 340. A sale here holds one product, so
-- those two orders are split into one sale per product. The totals are
-- all price times quantity:
--   Maize flour 2kg x 2 = 360, Cooking oil 1L x 1 = 320,
--   Sugar 1kg x 1 = 160, Tea leaves 250g x 1 = 140.
-- Total sold: KES 980.00. The two dated 2026-11-30 are today's sales.

INSERT INTO sale (product_id, quantity, total, sale_date) VALUES
    (1, 2, 360.00, '2026-11-30'),
    (3, 1, 320.00, '2026-11-30'),
    (2, 1, 160.00, '2026-11-29'),
    (4, 1, 140.00, '2026-11-29');


-- --- Shops: one example duka ---------------------------------------------------

INSERT INTO shop (shop_name, owner_name, phone, location) VALUES
    ('Mama Njeri Duka', 'Mary Wanjiku', '0712 345 678', 'Nairobi');
