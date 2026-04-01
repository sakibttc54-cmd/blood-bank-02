-- =============================================
-- Jashore TTC Blood Bank - Database Schema
-- =============================================

CREATE DATABASE IF NOT EXISTS `jttc_bloodbank` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `jttc_bloodbank`;

-- Donors Table
CREATE TABLE IF NOT EXISTS `donors` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `blood_group` ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `address` TEXT NOT NULL,
  `district` VARCHAR(50) DEFAULT 'Jashore',
  `age` INT NOT NULL,
  `gender` ENUM('Male','Female','Other') NOT NULL,
  `last_donation` DATE DEFAULT NULL,
  `available` TINYINT(1) DEFAULT 1,
  `registered_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Blood Requests Table
CREATE TABLE IF NOT EXISTS `blood_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_name` VARCHAR(100) NOT NULL,
  `blood_group` ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  `units_needed` INT NOT NULL DEFAULT 1,
  `hospital` VARCHAR(150) NOT NULL,
  `contact_name` VARCHAR(100) NOT NULL,
  `contact_phone` VARCHAR(20) NOT NULL,
  `urgency` ENUM('Normal','Urgent','Critical') DEFAULT 'Normal',
  `message` TEXT DEFAULT NULL,
  `status` ENUM('Pending','Fulfilled','Cancelled') DEFAULT 'Pending',
  `requested_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Blood Stock Table
CREATE TABLE IF NOT EXISTS `blood_stock` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `blood_group` ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL UNIQUE,
  `units_available` INT DEFAULT 0,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default blood stock
INSERT INTO `blood_stock` (`blood_group`, `units_available`) VALUES
('A+', 5), ('A-', 2), ('B+', 8), ('B-', 1),
('AB+', 3), ('AB-', 0), ('O+', 10), ('O-', 2)
ON DUPLICATE KEY UPDATE `blood_group` = `blood_group`;

-- Default Admin: username=admin, password=admin123
INSERT INTO `admins` (`username`, `password`, `name`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator')
ON DUPLICATE KEY UPDATE `username` = `username`;
-- Note: Change password immediately after setup!
-- Default password is: password (Laravel default hash used above)
-- To set your own: use the change password feature in admin panel

-- Sample Donors (optional)
INSERT INTO `donors` (`name`, `blood_group`, `phone`, `address`, `age`, `gender`, `last_donation`, `available`) VALUES
('রাহেলা বেগম', 'A+', '01711000001', 'Jashore Sadar', 28, 'Female', '2024-10-01', 1),
('করিম হোসেন', 'B+', '01811000002', 'Jashore Sadar', 35, 'Male', '2024-09-15', 1),
('সুমাইয়া আক্তার', 'O+', '01911000003', 'Monirampur', 24, 'Female', NULL, 1),
('মোঃ আলী হোসেন', 'AB+', '01611000004', 'Chaugacha', 40, 'Male', '2025-01-20', 1),
('নাজমুল হাসান', 'O-', '01711000005', 'Jashore Sadar', 30, 'Male', NULL, 1);
