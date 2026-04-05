-- Blood Donor Management System Database
-- Create Database
CREATE DATABASE IF NOT EXISTS blood_donor_system;
USE blood_donor_system;

-- Donors Table
CREATE TABLE donors (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    age INT(3) NOT NULL,
    blood_group VARCHAR(5) NOT NULL,
    contact VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    last_donation DATE NULL,
    date_registered DATETIME DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Recipients Table
CREATE TABLE recipients (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT(3) NOT NULL,
    blood_group VARCHAR(5) NOT NULL,
    contact VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    request_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Blood Inventory Table
CREATE TABLE blood_inventory (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    blood_group VARCHAR(5) NOT NULL UNIQUE,
    quantity INT(5) DEFAULT 0,
    last_updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Blood Requests Table
CREATE TABLE blood_requests (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    recipient_id INT(11) NOT NULL,
    blood_group VARCHAR(5) NOT NULL,
    quantity INT(5) NOT NULL,
    status VARCHAR(20) DEFAULT 'Pending',
    request_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    approved_by INT(11) NULL,
    approved_date DATETIME NULL,
    remarks TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (recipient_id) REFERENCES recipients(id) ON DELETE CASCADE
);

-- Admins Table
CREATE TABLE admins (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    status VARCHAR(20) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Blood Groups into Inventory
INSERT INTO blood_inventory (blood_group, quantity) VALUES
('A+', 10),
('A-', 5),
('B+', 8),
('B-', 3),
('AB+', 6),
('AB-', 2),
('O+', 15),
('O-', 7);

-- Insert Sample Admin
INSERT INTO admins (username, password, email, full_name) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@bloodbank.com', 'System Administrator');
-- Password is: 123456

-- Insert Sample Donors (Tamil Nadu names)
INSERT INTO donors (name, gender, age, blood_group, contact, email, address, last_donation, status) VALUES
('Rajesh Kumar', 'Male', 28, 'O+', '9876543210', 'rajesh.kumar@email.com', '123 Anna Nagar, Chennai, Tamil Nadu', '2024-08-15', 'Active'),
('Priya Devi', 'Female', 25, 'A+', '9876543211', 'priya.devi@email.com', '456 T. Nagar, Chennai, Tamil Nadu', '2024-07-20', 'Active'),
('Murugan Selvan', 'Male', 35, 'B+', '9876543212', 'murugan.selvan@email.com', '789 Coimbatore Road, Coimbatore, Tamil Nadu', '2024-06-10', 'Active'),
('Lakshmi Priya', 'Female', 30, 'AB+', '9876543213', 'lakshmi.priya@email.com', '321 Madurai Main Road, Madurai, Tamil Nadu', '2024-09-01', 'Active'),
('Karthik Raj', 'Male', 32, 'O-', '9876543214', 'karthik.raj@email.com', '654 Salem Junction, Salem, Tamil Nadu', '2024-05-25', 'Active'),
('Meera Bai', 'Female', 27, 'A-', '9876543215', 'meera.bai@email.com', '987 Trichy Road, Tiruchirappalli, Tamil Nadu', '2024-08-30', 'Active'),
('Suresh Babu', 'Male', 29, 'B-', '9876543216', 'suresh.babu@email.com', '147 Vellore Fort Road, Vellore, Tamil Nadu', '2024-07-15', 'Active'),
('Divya Shree', 'Female', 26, 'AB-', '9876543217', 'divya.shree@email.com', '258 Thanjavur Palace Road, Thanjavur, Tamil Nadu', NULL, 'Active'),
('Arjun Das', 'Male', 31, 'O+', '9876543218', 'arjun.das@email.com', '369 Erode Textile Street, Erode, Tamil Nadu', '2024-06-20', 'Active'),
('Sangeetha Rani', 'Female', 24, 'A+', '9876543219', 'sangeetha.rani@email.com', '741 Tirunelveli Temple Street, Tirunelveli, Tamil Nadu', '2024-08-05', 'Active');

-- Insert Sample Recipients
INSERT INTO recipients (name, age, blood_group, contact, email, address, status) VALUES
('Ramesh Chandra', 45, 'O+', '9876543220', 'ramesh.chandra@email.com', '111 Gandhi Road, Chennai, Tamil Nadu', 'Active'),
('Kavitha Devi', 38, 'A-', '9876543221', 'kavitha.devi@email.com', '222 Nehru Street, Coimbatore, Tamil Nadu', 'Active'),
('Venkatesh Iyer', 42, 'B+', '9876543222', 'venkatesh.iyer@email.com', '333 Bharathi Avenue, Madurai, Tamil Nadu', 'Active'),
('Shanti Priya', 35, 'AB+', '9876543223', 'shanti.priya@email.com', '444 Rajaji Road, Salem, Tamil Nadu', 'Active'),
('Ganesh Murugan', 40, 'O-', '9876543224', 'ganesh.murugan@email.com', '555 Kamaraj Street, Tiruchirappalli, Tamil Nadu', 'Active');

-- Insert Sample Blood Requests
INSERT INTO blood_requests (recipient_id, blood_group, quantity, status, remarks) VALUES
(1, 'O+', 2, 'Pending', 'Urgent requirement for surgery'),
(2, 'A-', 1, 'Approved', 'Approved by admin for emergency case'),
(3, 'B+', 3, 'Pending', 'Required for cancer treatment'),
(4, 'AB+', 1, 'Rejected', 'Stock not available'),
(5, 'O-', 2, 'Pending', 'Emergency blood requirement');