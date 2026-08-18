CREATE DATABASE IF NOT EXISTS campus_equipment_library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_equipment_library;

CREATE TABLE users (
 user_id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 student_staff_id VARCHAR(50) NOT NULL UNIQUE,
 contact VARCHAR(30) NOT NULL,
 password VARCHAR(255) NOT NULL,
 role ENUM('Student','Staff') NOT NULL DEFAULT 'Student',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
 category_id INT AUTO_INCREMENT PRIMARY KEY,
 category_name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE equipment (
 equipment_id INT AUTO_INCREMENT PRIMARY KEY,
 owner_id INT NOT NULL,
 category_id INT NOT NULL,
 equipment_name VARCHAR(150) NOT NULL,
 description TEXT NOT NULL,
 `condition` ENUM('Excellent','Good','Fair') NOT NULL,
 image VARCHAR(255) DEFAULT NULL,
 availability ENUM('Available','Borrowed') NOT NULL DEFAULT 'Available',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(owner_id) REFERENCES users(user_id) ON DELETE CASCADE,
 FOREIGN KEY(category_id) REFERENCES categories(category_id) ON DELETE RESTRICT
);

CREATE TABLE borrowings (
 borrowing_id INT AUTO_INCREMENT PRIMARY KEY,
 equipment_id INT NOT NULL,
 borrower_id INT NOT NULL,
 request_date DATE NOT NULL,
 expected_return_date DATE NOT NULL,
 actual_return_date DATE DEFAULT NULL,
 message TEXT DEFAULT NULL,
 status ENUM('Pending','Approved','Rejected','Borrowed','Returned') NOT NULL DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(equipment_id) REFERENCES equipment(equipment_id) ON DELETE CASCADE,
 FOREIGN KEY(borrower_id) REFERENCES users(user_id) ON DELETE CASCADE
);

INSERT INTO categories(category_name) VALUES
('Electronics'),('Laboratory Tools'),('Books'),('Cameras'),('Calculators'),('Computer Accessories');
