CREATE DATABASE IF NOT EXISTS cake_presents CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cake_presents;
CREATE TABLE IF NOT EXISTS products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 category VARCHAR(80) NOT NULL,
 description TEXT,
 price DECIMAL(10,2) NOT NULL,
 image_url VARCHAR(500) NOT NULL,
 active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS orders (
 id INT AUTO_INCREMENT PRIMARY KEY,
 customer_name VARCHAR(150) NOT NULL,
 phone VARCHAR(30) NOT NULL,
 email VARCHAR(190),
 address TEXT NOT NULL,
 city VARCHAR(100) NOT NULL,
 delivery_date DATE NOT NULL,
 payment_method VARCHAR(50) NOT NULL,
 notes TEXT,
 total DECIMAL(10,2) NOT NULL,
 status VARCHAR(40) NOT NULL DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS order_items (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id INT NOT NULL,
 product_id INT NOT NULL,
 product_name VARCHAR(150) NOT NULL,
 quantity INT NOT NULL,
 unit_price DECIMAL(10,2) NOT NULL,
 line_total DECIMAL(10,2) NOT NULL,
 FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
 FOREIGN KEY (product_id) REFERENCES products(id)
);
INSERT INTO products (name,category,description,price,image_url) VALUES
('Classic Chocolate Cake','Chocolate Cakes','Rich chocolate sponge with silky chocolate frosting.',4500,'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=800&q=80'),
('Strawberry Celebration','Birthday Cakes','Soft vanilla layers with strawberry cream.',5200,'https://images.unsplash.com/photo-1562777717-dc6984f65a63?auto=format&fit=crop&w=800&q=80'),
('Elegant Butter Cake','Butter Cakes','A timeless, buttery favourite for every occasion.',2800,'https://images.unsplash.com/photo-1486427944299-d1955d23e34d?auto=format&fit=crop&w=800&q=80'),
('Pink Rose Cupcakes','Cupcakes','A box of pretty cupcakes topped with buttercream.',2400,'https://images.unsplash.com/photo-1426869981800-95ebf51ce900?auto=format&fit=crop&w=800&q=80'),
('Vanilla Dream Cake','Ribbon Cakes','Light vanilla sponge with smooth cream filling.',3900,'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=800&q=80'),
('Celebration Drip Cake','Custom Design Cakes','A show-stopping cake for your special day.',6500,'https://images.unsplash.com/photo-1535141192574-5d4897c12636?auto=format&fit=crop&w=800&q=80');
