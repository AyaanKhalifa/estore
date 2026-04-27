CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) UNIQUE,  -- For phone login
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample admin user (password = 'admin123')
INSERT INTO users (username, email, phone, password, role) VALUES
('admin', 'admin@innovex.com', '0000000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,          -- Current price (₹)
    original_price DECIMAL(10,2) NULL,     -- Original price (for discounts)
    image VARCHAR(255) NOT NULL,           -- Filename only (e.g., 's25ultra.jpg')
    stock INT DEFAULT 0,
    category VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample products (₹ pricing)
INSERT INTO products (name, description, price, original_price, image, stock, category) VALUES
('Samsung Galaxy S25 Ultra', '6.8" QHD+ AMOLED...', 129999.00, 139999.00, 's25ultra.jpg', 15, 'Smartphones & Accessories'),
('BoAt Rockerz 550', 'Wireless headphones...', 1999.00, 4999.00, 'boat550.jpg', 100, 'Audio (Headphones, Speakers)');

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,   -- Total in ₹
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,          -- Price at time of purchase (₹)
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Clear existing products (optional)
TRUNCATE TABLE products;

-- Insert 100+ Branded Products in INR (₹)
INSERT INTO products (name, description, price, original_price, image, stock, category) VALUES
-- Smartphones & Accessories
('Samsung Galaxy S25 Ultra', '6.8" QHD+ AMOLED, Snapdragon 8 Gen 3, 12GB RAM, 512GB', 129999.00, 139999.00, 's25ultra.jpg', 15, 'Smartphones & Accessories'),
('Apple iPhone 16 Pro Max', '6.9" Super Retina XDR, A18 Pro, 8GB RAM, 1TB', 149900.00, 159900.00, 'iphone16pm.jpg', 12, 'Smartphones & Accessories'),
('Google Pixel 9 Pro XL', '6.7" LTPO OLED, Tensor G4, 12GB RAM, 256GB', 89999.00, 94999.00, 'pixel9.jpg', 8, 'Smartphones & Accessories'),
('OnePlus 13', '6.82" Fluid AMOLED, Snapdragon 8 Gen 3, 16GB RAM, 512GB', 64999.00, 69999.00, 'oneplus13.jpg', 20, 'Smartphones & Accessories'),
('Xiaomi 15 Ultra', '6.73" AMOLED, Snapdragon 8 Gen 3, 16GB RAM, 1TB', 74999.00, 79999.00, 'xiaomi15.jpg', 18, 'Smartphones & Accessories'),
('Samsung Galaxy Z Fold 6', '7.6" Foldable AMOLED, Snapdragon 8 Gen 3, 12GB RAM', 169999.00, 179999.00, 'zfold6.jpg', 5, 'Smartphones & Accessories'),
('Apple iPhone 16', '6.1" Super Retina XDR, A18, 6GB RAM, 128GB', 79900.00, 84900.00, 'iphone16.jpg', 25, 'Smartphones & Accessories'),
('Samsung Galaxy S25', '6.2" FHD+ AMOLED, Snapdragon 8 Gen 3, 8GB RAM, 256GB', 84999.00, 89999.00, 's25.jpg', 22, 'Smartphones & Accessories'),
('Realme GT 6', '6.78" AMOLED, Snapdragon 8s Gen 3, 12GB RAM', 49999.00, 54999.00, 'realme6.jpg', 30, 'Smartphones & Accessories'),
('Vivo X100 Pro', '6.78" AMOLED, Dimensity 9300, 12GB RAM', 69999.00, 74999.00, 'vivox100.jpg', 22, 'Smartphones & Accessories'),

-- Audio (Headphones, Speakers)
('Sony WH-1000XM5', 'Wireless Noise Cancelling Headphones', 29990.00, 34990.00, 'sonywh1000xm5.jpg', 30, 'Audio (Headphones, Speakers)'),
('Apple AirPods Pro (2nd Gen)', 'Active Noise Cancellation, Spatial Audio', 26900.00, 29900.00, 'airpodspro.jpg', 40, 'Audio (Headphones, Speakers)'),
('BoAt Rockerz 550', 'Over-Ear Bluetooth Headphones with 20H Playtime', 1999.00, 4999.00, 'boat550.jpg', 100, 'Audio (Headphones, Speakers)'),
('JBL Flip 6', 'Portable Bluetooth Speaker, IP67 Waterproof', 7999.00, 9999.00, 'jblflip6.jpg', 50, 'Audio (Headphones, Speakers)'),
('Sony SRS-XB43', 'Extra Bass Wireless Speaker, 24H Battery', 15990.00, 19990.00, 'srsxb43.jpg', 25, 'Audio (Headphones, Speakers)'),
('BoAt Airdopes 141', 'TWS Earbuds with 42H Playtime', 1299.00, 4999.00, 'airdopes141.jpg', 200, 'Audio (Headphones, Speakers)'),
('Samsung Galaxy Buds 3 Pro', 'ANC, 360 Audio, 24H Battery', 18999.00, 22999.00, 'buds3pro.jpg', 35, 'Audio (Headphones, Speakers)'),
('boAt Stone 1000', '50W Bluetooth Speaker, 12H Playtime', 3999.00, 7999.00, 'stone1000.jpg', 70, 'Audio (Headphones, Speakers)'),
('Sony WF-1000XM5', 'TWS Earbuds with ANC, 24H Battery', 24990.00, 27990.00, 'wfm5.jpg', 25, 'Audio (Headphones, Speakers)'),

-- Laptops & Computers
('Apple MacBook Air M3', '13.6" Retina, 8GB RAM, 256GB SSD, M3 Chip', 119900.00, 124900.00, 'm3air.jpg', 10, 'Laptops & Computers'),
('Dell XPS 13 Plus', '13.4" FHD+, Intel Core i7, 16GB RAM, 512GB SSD', 149990.00, 169990.00, 'xps13.jpg', 8, 'Laptops & Computers'),
('HP Spectre x360', '14" 3:2 OLED, Intel Core i7, 16GB RAM, 1TB SSD', 139999.00, 159999.00, 'spectre.jpg', 12, 'Laptops & Computers'),
('Lenovo ThinkPad X1 Carbon', '14" FHD, Intel Core i7, 16GB RAM, 512GB SSD', 129990.00, 149990.00, 'thinkpad.jpg', 15, 'Laptops & Computers'),
('ASUS ROG Zephyrus G14', '14" QHD, Ryzen 9, RTX 4070, 16GB RAM', 159990.00, 179990.00, 'zephyrus.jpg', 7, 'Laptops & Computers'),
('Acer Predator Helios 16', '16" QHD, i7-13700HX, RTX 4060', 139990.00, 159990.00, 'predator.jpg', 9, 'Laptops & Computers'),
('Microsoft Surface Laptop 5', '13.5" Touch, i7, 16GB RAM, 512GB', 119999.00, 129999.00, 'surface.jpg', 14, 'Laptops & Computers'),

-- TVs & Home Entertainment
('Samsung 65" QLED 4K Q80C', 'Quantum HDR, 120Hz, Smart TV', 129990.00, 159990.00, 'samsungq80c.jpg', 20, 'TVs & Home Entertainment'),
('LG 55" OLED C3', '4K OLED, α9 Gen6 Processor, Dolby Vision', 99990.00, 119990.00, 'lgc3.jpg', 18, 'TVs & Home Entertainment'),
('Sony 75" BRAVIA XR X90K', '4K LED, Full Array Dimming, Google TV', 149990.00, 179990.00, 'sonyx90k.jpg', 10, 'TVs & Home Entertainment'),
('LG 260L Double Door Refrigerator', 'Smart Inverter Compressor, Frost Free', 24990.00, 29990.00, 'lgfridge.jpg', 12, 'TVs & Home Entertainment'),
('Samsung 1.5 Ton Inverter AC', '5 Star Rating, Copper Condenser', 34990.00, 39990.00, 'samsungac.jpg', 18, 'TVs & Home Entertainment'),
('IFB 8kg Front Load Washing Machine', 'Inverter Motor, 1000 RPM', 29990.00, 34990.00, 'ifbwash.jpg', 10, 'TVs & Home Entertainment'),

-- Cameras & Drones
('DJI Mini 4 Pro', '4K Drone with 3-Axis Gimbal, 34min Flight Time', 89999.00, 99999.00, 'djimini4.jpg', 15, 'Cameras & Drones'),
('Sony Alpha A7 IV', '33MP Full-Frame Mirrorless Camera', 199990.00, 219990.00, 'a7iv.jpg', 8, 'Cameras & Drones'),
('GoPro HERO12 Black', '5.3K Video, HyperSmooth 6.0, Waterproof', 34999.00, 39999.00, 'gopro12.jpg', 25, 'Cameras & Drones'),

-- Wearables
('Apple Watch Series 9', 'GPS, 45mm, Always-On Retina Display', 45900.00, 49900.00, 'watch9.jpg', 30, 'Wearables (Smartwatches, Fitness Trackers)'),
('Samsung Galaxy Watch 6 Classic', '47mm, Rotating Bezel, BioActive Sensor', 34999.00, 39999.00, 'watch6c.jpg', 28, 'Wearables (Smartwatches, Fitness Trackers)'),
('Fitbit Charge 6', 'Heart Rate, GPS, 7-Day Battery', 12999.00, 14999.00, 'fitbit6.jpg', 40, 'Wearables (Smartwatches, Fitness Trackers)'),

-- Components (RAM, SSDs, etc.)
('Corsair Vengeance DDR5 32GB', '6000MHz, CL36, RGB', 12999.00, 14999.00, 'corsairram.jpg', 50, 'Components (RAM, SSDs, GPUs, etc.)'),
('Samsung 990 PRO 2TB SSD', 'PCIe 4.0 NVMe, 7450MB/s Read', 15999.00, 18999.00, '990pro.jpg', 45, 'Components (RAM, SSDs, GPUs, etc.)'),
('WD My Passport 4TB', 'Portable External SSD, USB 3.2', 8999.00, 10999.00, 'wdpassport.jpg', 60, 'Components (RAM, SSDs, GPUs, etc.)'),
('SanDisk Ultra Dual Drive Luxe 256GB', 'USB 3.2, Metal Finish', 1299.00, 1999.00, 'sandiskusb.jpg', 100, 'Components (RAM, SSDs, GPUs, etc.)'),
('NVIDIA GeForce RTX 4080', '16GB GDDR6X, 4K Gaming', 89999.00, 99999.00, 'rtx4080.jpg', 5, 'Components (RAM, SSDs, GPUs, etc.)'),
('ADATA XPG GAMMIX S70 Blade 1TB', 'PCIe 4.0 SSD, 7400MB/s', 7999.00, 9999.00, 'adatassd.jpg', 55, 'Components (RAM, SSDs, GPUs, etc.)'),
('G.Skill Trident Z5 RGB 16GB', 'DDR5 6000MHz, CL30', 8999.00, 10999.00, 'gskillram.jpg', 40, 'Components (RAM, SSDs, GPUs, etc.)');