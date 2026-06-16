CREATE DATABASE IF NOT EXISTS internet_services;
USE internet_services;

-- 1. Institutions & Contact Persons Table
CREATE TABLE IF NOT EXISTS institutions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(50) NOT NULL, -- e.g., Academic, Corporate, NGO
    contact_name VARCHAR(100) NOT NULL,
    contact_phone VARCHAR(20) NOT NULL,
    contact_email VARCHAR(100) NOT NULL,
    registration_date DATE NOT NULL
);

-- 2. Infrastructure & Services Table
CREATE TABLE IF NOT EXISTS infrastructure (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institution_id INT,
    pc_count INT DEFAULT 0,
    pc_cost_per_unit DECIMAL(10,2) DEFAULT 0.00,
    lan_service_cost DECIMAL(10,2) DEFAULT 0.00,
    other_installation_costs DECIMAL(10,2) DEFAULT 0.00,
    base_bandwidth_cost DECIMAL(10,2) NOT NULL,
    is_upgraded TINYINT(1) DEFAULT 0,
    FOREIGN KEY (institution_id) REFERENCES institutions(id) ON DELETE CASCADE
);

-- 3. Payments Table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institution_id INT,
    registration_fee DECIMAL(10,2) DEFAULT 0.00,
    installation_fee DECIMAL(10,2) DEFAULT 0.00,
    monthly_package_cost DECIMAL(10,2) NOT NULL,
    amount_paid DECIMAL(10,2) DEFAULT 0.00,
    payment_status ENUM('Paid', 'Unpaid', 'Overdue') DEFAULT 'Unpaid',
    due_date DATE NOT NULL,
    actual_payment_date DATE NULL,
    FOREIGN KEY (institution_id) REFERENCES institutions(id) ON DELETE CASCADE
);

-- Insert Sample Data for Testing
INSERT INTO institutions (name, category, contact_name, contact_phone, contact_email, registration_date) VALUES
('Alpha Academy', 'Academic', 'John Doe', '0711223344', 'alpha@edu.com', '2026-05-10'),
('Beta Corporates', 'Corporate', 'Jane Smith', '0722334455', 'info@beta.com', '2026-05-12'),
('Gamma Tech', 'Corporate', 'Alex Mwangi', '0733445566', 'alex@gamma.co.ke', '2026-05-15');

INSERT INTO infrastructure (institution_id, pc_count, pc_cost_per_unit, lan_service_cost, other_installation_costs, base_bandwidth_cost, is_upgraded) VALUES
(1, 20, 45000.00, 15000.00, 5000.00, 30000.00, 1), -- Upgraded
(2, 0, 0.00, 0.00, 8000.00, 50000.00, 0),          -- Regular
(3, 10, 50000.00, 12000.00, 6000.00, 40000.00, 1); -- Upgraded

INSERT INTO payments (institution_id, registration_fee, installation_fee, monthly_package_cost, amount_paid, payment_status, due_date, actual_payment_date) VALUES
(1, 5000.00, 1110000.00, 30000.00, 30000.00, 'Paid', '2026-05-31', '2026-05-28'),
(2, 5000.00, 8000.00, 50000.00, 0.00, 'Overdue', '2026-05-31', NULL),
(3, 5000.00, 518000.00, 40000.00, 0.00, 'Overdue', '2026-05-31', NULL);