CREATE DATABASE IF NOT EXISTS bacha_kucha CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bacha_kucha;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30),
 password VARCHAR(255) NOT NULL,
 role ENUM('donor','ngo','volunteer','admin') NOT NULL,
 is_verified TINYINT(1) NOT NULL DEFAULT 0,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS donations (
 id INT AUTO_INCREMENT PRIMARY KEY,
 donor_id INT NOT NULL,
 food_name VARCHAR(150) NOT NULL,
 food_type ENUM('vegetarian') NOT NULL DEFAULT 'vegetarian',
 quantity INT NOT NULL,
 prepared_at DATETIME NOT NULL,
 safe_until DATETIME NOT NULL,
 storage VARCHAR(80) NOT NULL,
 area VARCHAR(120) NOT NULL,
 address TEXT NOT NULL,
 description TEXT,
 image_path VARCHAR(255),
 status ENUM('available','claimed','completed','removed') NOT NULL DEFAULT 'available',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_donor FOREIGN KEY (donor_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS donation_requests (
 id INT AUTO_INCREMENT PRIMARY KEY,
 donation_id INT NOT NULL,
 requester_id INT NOT NULL,
 status ENUM('pending','accepted','rejected','completed') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_request (donation_id, requester_id),
 CONSTRAINT fk_request_donation FOREIGN KEY (donation_id) REFERENCES donations(id) ON DELETE CASCADE,
 CONSTRAINT fk_request_user FOREIGN KEY (requester_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
