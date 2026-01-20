-- Database Schema for OTP Verification System
-- Run this in your MySQL database (quiz_project)

-- Alter users table to add verified column
ALTER TABLE users ADD COLUMN verified TINYINT(1) DEFAULT 0;

-- Create otp_verifications table
CREATE TABLE otp_verifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    otp_hash VARCHAR(255) NOT NULL,
    expiry DATETIME NOT NULL,
    INDEX idx_email (email),
    INDEX idx_expiry (expiry)
);
