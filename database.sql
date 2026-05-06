-- ExportEase Database Schema
-- Run this file in MySQL to set up the database

CREATE DATABASE IF NOT EXISTS exportease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE exportease;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    company VARCHAR(150),
    phone VARCHAR(20),
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    category VARCHAR(100),
    hs_code VARCHAR(20),
    unit_price DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) DEFAULT 'piece',
    description TEXT,
    image_url VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Countries table
CREATE TABLE IF NOT EXISTS countries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(3) NOT NULL,
    continent VARCHAR(50),
    currency VARCHAR(10),
    is_active TINYINT(1) DEFAULT 1
);

-- Export rules table (product + country = tax/duty)
CREATE TABLE IF NOT EXISTS export_rules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    country_id INT NOT NULL,
    duty_rate DECIMAL(5,2) DEFAULT 0.00,
    tax_rate DECIMAL(5,2) DEFAULT 0.00,
    shipping_base DECIMAL(10,2) DEFAULT 0.00,
    shipping_per_kg DECIMAL(10,2) DEFAULT 0.00,
    delivery_days INT DEFAULT 14,
    notes TEXT,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (country_id) REFERENCES countries(id) ON DELETE CASCADE,
    UNIQUE KEY unique_rule (product_id, country_id)
);

-- Required documents table
CREATE TABLE IF NOT EXISTS required_documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    country_id INT,
    document_name VARCHAR(200) NOT NULL,
    document_description TEXT,
    is_mandatory TINYINT(1) DEFAULT 1,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (country_id) REFERENCES countries(id) ON DELETE CASCADE
);

-- Export requests table
CREATE TABLE IF NOT EXISTS export_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT NOT NULL,
    country_id INT NOT NULL,
    quantity INT DEFAULT 1,
    product_cost DECIMAL(12,2),
    duty_amount DECIMAL(12,2),
    tax_amount DECIMAL(12,2),
    shipping_cost DECIMAL(12,2),
    total_cost DECIMAL(12,2),
    status ENUM('pending','processing','completed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (country_id) REFERENCES countries(id)
);

-- Generated documents log
CREATE TABLE IF NOT EXISTS generated_documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    doc_type ENUM('invoice','packing_list','export_declaration') NOT NULL,
    file_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES export_requests(id) ON DELETE CASCADE
);

-- Export process steps table
CREATE TABLE IF NOT EXISTS export_steps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    country_id INT,
    step_order INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    FOREIGN KEY (country_id) REFERENCES countries(id) ON DELETE CASCADE
);

-- =============================================
-- SAMPLE DATA
-- =============================================

-- Admin user (password: admin123)
INSERT INTO users (name, email, password, company, role) VALUES
('Admin User', 'admin@exportease.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ExportEase', 'admin'),
('John Trader', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Global Trade Co.', 'user');

-- Products
INSERT INTO products (name, category, hs_code, unit_price, unit, description) VALUES
('Basmati Rice', 'Agricultural', '1006.30', 1.50, 'kg', 'Premium quality long-grain basmati rice'),
('Leather Goods', 'Handicrafts', '4201.00', 45.00, 'piece', 'Handcrafted genuine leather bags and accessories'),
('Surgical Instruments', 'Medical', '9018.90', 120.00, 'set', 'High-grade stainless steel surgical tools'),
('Textile Fabric', 'Textiles', '5208.11', 3.20, 'meter', 'Cotton woven fabric, plain weave'),
('Mangoes', 'Fruits', '0804.50', 2.00, 'kg', 'Fresh Sindhri/Anwar Ratol mangoes'),
('Sports Equipment', 'Sports', '9506.99', 25.00, 'piece', 'Football, cricket gear and accessories'),
('Marble Products', 'Stone', '6802.91', 80.00, 'piece', 'Carved marble decorative items'),
('Pharmaceutical Tablets', 'Pharma', '3004.90', 15.00, 'pack', 'Generic pharmaceutical formulations'),
('Dried Fruits', 'Food', '0813.40', 8.00, 'kg', 'Almonds, walnuts, and mixed dried fruits'),
('Engineering Tools', 'Industrial', '8205.59', 35.00, 'set', 'Hand tools and precision instruments');

-- Countries
INSERT INTO countries (name, code, continent, currency) VALUES
('United States', 'USA', 'North America', 'USD'),
('United Kingdom', 'GBR', 'Europe', 'GBP'),
('Germany', 'DEU', 'Europe', 'EUR'),
('United Arab Emirates', 'UAE', 'Asia', 'AED'),
('China', 'CHN', 'Asia', 'CNY'),
('Saudi Arabia', 'SAU', 'Asia', 'SAR'),
('Canada', 'CAN', 'North America', 'CAD'),
('Australia', 'AUS', 'Oceania', 'AUD'),
('France', 'FRA', 'Europe', 'EUR'),
('Japan', 'JPN', 'Asia', 'JPY'),
('Netherlands', 'NLD', 'Europe', 'EUR'),
('Turkey', 'TUR', 'Europe/Asia', 'TRY');

-- Export rules (duty, tax, shipping)
INSERT INTO export_rules (product_id, country_id, duty_rate, tax_rate, shipping_base, shipping_per_kg, delivery_days, notes) VALUES
-- Basmati Rice
(1, 1, 4.00, 2.00, 150.00, 1.20, 21, 'FDA registration required'),
(1, 2, 0.00, 0.00, 120.00, 1.00, 18, 'UK preferential tariff applies'),
(1, 4, 5.00, 5.00, 80.00, 0.80, 7, 'GCC country, quick delivery'),
(1, 6, 5.00, 15.00, 90.00, 0.90, 10, 'SFDA approval needed'),
-- Leather Goods
(2, 1, 6.00, 3.00, 200.00, 2.50, 21, 'Country of origin labeling required'),
(2, 2, 0.00, 0.00, 180.00, 2.00, 18, 'CE marking may be required'),
(2, 3, 3.20, 19.00, 190.00, 2.20, 15, 'EU import VAT applies'),
(2, 4, 0.00, 5.00, 100.00, 1.50, 7, 'Dubai free zone benefits'),
-- Surgical Instruments
(3, 1, 0.00, 0.00, 300.00, 3.50, 14, 'FDA 510(k) clearance may be needed'),
(3, 2, 0.00, 0.00, 280.00, 3.00, 14, 'MHRA registration required'),
(3, 3, 0.00, 19.00, 290.00, 3.20, 12, 'CE marking mandatory'),
-- Textiles
(4, 1, 12.00, 2.00, 180.00, 1.80, 21, 'Quota restrictions may apply'),
(4, 2, 9.60, 0.00, 160.00, 1.60, 18, 'GSP preferences available'),
(4, 3, 12.00, 19.00, 170.00, 1.70, 15, 'EU textile regulations apply'),
(4, 4, 0.00, 5.00, 90.00, 1.00, 7, 'Favorable for UAE market'),
-- Mangoes
(5, 4, 0.00, 5.00, 60.00, 0.50, 5, 'Phytosanitary certificate essential'),
(5, 1, 0.00, 0.00, 150.00, 0.60, 14, 'USDA APHIS approval required'),
(5, 2, 0.00, 0.00, 130.00, 0.55, 12, 'UK plant health cert needed'),
-- Dried Fruits
(9, 1, 0.00, 0.00, 130.00, 1.50, 18, 'FDA food facility registration'),
(9, 2, 0.00, 0.00, 110.00, 1.30, 15, 'Food safety cert needed'),
(9, 4, 0.00, 5.00, 70.00, 1.00, 6, 'GCC halal cert preferred'),
(9, 6, 5.00, 15.00, 80.00, 1.10, 8, 'SFDA approval required'),
-- Sports Equipment
(6, 1, 4.40, 2.00, 200.00, 3.00, 21, 'Standard sports goods tariff'),
(6, 2, 0.00, 0.00, 180.00, 2.80, 18, 'CE marking for safety'),
(6, 4, 0.00, 5.00, 100.00, 2.00, 8, 'Growing market opportunity');

-- Required Documents
INSERT INTO required_documents (product_id, country_id, document_name, document_description, is_mandatory) VALUES
-- All products, all countries (general)
(NULL, NULL, 'Commercial Invoice', 'Detailed invoice showing product, quantity, price and parties involved', 1),
(NULL, NULL, 'Packing List', 'Itemized list of goods in each package/container', 1),
(NULL, NULL, 'Bill of Lading / Airway Bill', 'Transport document issued by carrier', 1),
(NULL, NULL, 'Certificate of Origin', 'Document certifying country of manufacture', 1),
(NULL, NULL, 'Export Declaration Form', 'Customs export declaration filed with authorities', 1),
-- Agricultural products (USA)
(1, 1, 'Phytosanitary Certificate', 'USDA-approved plant health certificate for agricultural goods', 1),
(1, 1, 'FDA Food Facility Registration', 'Registration of food facility with US FDA', 1),
(5, 1, 'USDA APHIS Permit', 'Agricultural permit from Animal and Plant Health Inspection Service', 1),
-- EU documents
(2, 3, 'CE Declaration of Conformity', 'Manufacturer declaration for CE marking compliance', 1),
(3, 3, 'CE Marking Certificate', 'Mandatory for medical devices in EU market', 1),
-- UK documents
(3, 2, 'UKCA Marking Certificate', 'UK Conformity Assessed marking for medical devices', 1),
-- UAE documents
(1, 4, 'Halal Certificate', 'Certification from approved halal certifying body', 1),
(5, 4, 'Phytosanitary Certificate', 'Plant health certificate for fresh produce', 1),
-- Saudi Arabia
(1, 6, 'SFDA Approval', 'Saudi Food and Drug Authority approval', 1),
(1, 6, 'Halal Certificate', 'Mandatory halal certification for food products', 1),
-- Medical devices globally
(3, 1, 'FDA 510(k) Clearance', 'Premarket clearance from US FDA for medical devices', 0),
(3, 2, 'MHRA Registration', 'UK Medicines and Healthcare products Regulatory Agency registration', 1);

-- Export process steps (generic for all countries)
INSERT INTO export_steps (country_id, step_order, title, description, icon) VALUES
(NULL, 1, 'Product Classification', 'Identify the correct HS code for your product to determine applicable tariffs and regulations', 'tag'),
(NULL, 2, 'Market Research', 'Research demand, competitors, and regulations in the destination country', 'search'),
(NULL, 3, 'Pricing & Costing', 'Calculate total export cost including duties, freight, insurance and other charges', 'calculator'),
(NULL, 4, 'Documentation Preparation', 'Prepare all required export documents including commercial invoice, packing list, and certificates', 'file-text'),
(NULL, 5, 'Customs Clearance', 'File export declaration with Pakistan Customs and obtain clearance', 'shield'),
(NULL, 6, 'Freight Booking', 'Book cargo space with shipping line or freight forwarder', 'truck'),
(NULL, 7, 'Shipment & Tracking', 'Ship goods and share tracking information with buyer', 'package'),
(NULL, 8, 'Payment Collection', 'Collect payment via agreed terms (LC, TT, etc.) and close the trade', 'credit-card'),
-- USA specific steps
(1, 3, 'US FDA / Agency Approvals', 'Obtain necessary pre-market approvals from US regulatory agencies (FDA, USDA, etc.)', 'check-circle'),
-- UAE specific
(4, 2, 'Dubai Chamber Registration', 'Register with Dubai Chamber of Commerce for enhanced market access', 'building');

-- Sample export request
INSERT INTO export_requests (user_id, product_id, country_id, quantity, product_cost, duty_amount, tax_amount, shipping_cost, total_cost, status) VALUES
(2, 1, 4, 500, 750.00, 37.50, 37.50, 110.00, 935.00, 'completed'),
(2, 2, 1, 20, 900.00, 54.00, 27.00, 250.00, 1231.00, 'processing');
