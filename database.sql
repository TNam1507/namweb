-- Create database
CREATE DATABASE IF NOT EXISTS product_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE product_management;

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DOUBLE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data (optional)
INSERT INTO products (name, price, description) VALUES
('Laptop Dell XPS 13', 25000000, 'Laptop cao cấp với màn hình 13 inch, RAM 16GB, SSD 512GB'),
('iPhone 15 Pro', 28000000, 'Điện thoại thông minh với chip A17 Pro, camera 48MP'),
('Samsung Galaxy S24', 22000000, 'Điện thoại Android với màn hình AMOLED 6.2 inch'),
('MacBook Pro M3', 45000000, 'Laptop Apple với chip M3, màn hình Retina 14 inch'),
('iPad Air', 18000000, 'Tablet Apple với chip M2, màn hình 10.9 inch'),
('AirPods Pro', 6500000, 'Tai nghe không dây với chống ồn chủ động'),
('Apple Watch Series 9', 12000000, 'Đồng hồ thông minh với màn hình Always-On'),
('Sony WH-1000XM5', 8500000, 'Tai nghe chống ồn với pin 30 giờ'),
('Logitech MX Master 3S', 2500000, 'Chuột không dây với cảm biến 8000 DPI'),
('Mechanical Keyboard', 3500000, 'Bàn phím cơ với switch Cherry MX');

-- Thêm thêm sản phẩm
INSERT INTO products (name, price, description) VALUES
('Xiaomi 14 Pro', 20000000, 'Điện thoại flagship với camera Leica, chip Snapdragon 8 Gen 3'),
('OnePlus 12', 18000000, 'Điện thoại với màn hình 120Hz, sạc nhanh 100W'),
('Google Pixel 8 Pro', 24000000, 'Điện thoại với AI camera, Android thuần'),
('Surface Laptop 5', 30000000, 'Laptop Microsoft với màn hình cảm ứng 13.5 inch'),
('HP Spectre x360', 32000000, 'Laptop 2-in-1 với màn hình OLED, bút cảm ứng'),
('Dell XPS 15', 40000000, 'Laptop 15 inch với màn hình 4K, RTX 4060'),
('ASUS ROG Strix G16', 35000000, 'Laptop gaming với RTX 4070, màn hình 165Hz'),
('Lenovo ThinkPad X1 Carbon', 28000000, 'Laptop doanh nhân siêu nhẹ, bền bỉ'),
('iPad Pro 12.9', 28000000, 'Tablet với chip M2, màn hình Liquid Retina XDR'),
('Samsung Galaxy Tab S9', 20000000, 'Tablet với S Pen, màn hình AMOLED 11 inch'),
('Microsoft Surface Pro 9', 25000000, 'Tablet 2-in-1 với bàn phím rời, chip Intel Core i7'),
('Steam Deck', 15000000, 'Máy chơi game cầm tay với màn hình 7 inch'),
('Nintendo Switch OLED', 9000000, 'Console cầm tay với màn hình OLED 7 inch'),
('PlayStation 5', 12000000, 'Console game với SSD tốc độ cao, ray tracing'),
('Xbox Series X', 11000000, 'Console với 4K 120fps, Game Pass'),
('Monitor LG UltraGear 27', 8000000, 'Màn hình gaming 27 inch 4K, 144Hz'),
('Monitor Dell UltraSharp 32', 12000000, 'Màn hình 32 inch 4K, màu sắc chính xác'),
('Webcam Logitech C920', 2000000, 'Webcam Full HD với micro tích hợp'),
('Microphone Blue Yeti', 5000000, 'Micro thu âm USB với 4 chế độ thu'),
('Speaker JBL Flip 6', 3000000, 'Loa Bluetooth chống nước, pin 12 giờ'),
('Headphone Bose QuietComfort 45', 7000000, 'Tai nghe chống ồn với pin 24 giờ'),
('Smart TV Samsung 55 inch', 15000000, 'TV 4K QLED với Tizen OS, HDR10+'),
('Smart TV LG OLED 65 inch', 35000000, 'TV OLED 4K với WebOS, Dolby Vision'),
('Router ASUS RT-AX88U', 6000000, 'Router WiFi 6 với 8 cổng LAN'),
('SSD Samsung 980 Pro 2TB', 5000000, 'Ổ cứng SSD NVMe tốc độ cao 2TB'),
('RAM Corsair Vengeance 32GB', 4000000, 'RAM DDR4 32GB tốc độ 3200MHz'),
('GPU NVIDIA RTX 4090', 50000000, 'Card đồ họa flagship với 24GB VRAM'),
('CPU Intel Core i9-13900K', 12000000, 'Bộ xử lý 24 lõi, tốc độ 5.8GHz'),
('Motherboard ASUS ROG Strix Z790', 8000000, 'Bo mạch chủ Z790 với WiFi 6E'),
('Power Supply Corsair RM1000x', 5000000, 'Nguồn 1000W 80 Plus Gold, modular');

