localhost/First_Sector
TODO:
bat file to send ip address to corresponding email addresses
auto backup files. Linked to excel



SQL code used:

CREATE DATABASE IF NOT EXISTS first_sector_db;
USE first_sector_db;

CREATE TABLE IF NOT EXISTS profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sector VARCHAR(50) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    sex VARCHAR(10) NOT NULL,
    age INT,
    birthdate DATE,
    civil_status VARCHAR(50),
    barangay VARCHAR(100),
    contact_no VARCHAR(50),
    occupation VARCHAR(100),
    income_level VARCHAR(50),
    date_registered DATE,
    
    -- Sector Specific Columns
    disability_type VARCHAR(100) DEFAULT 'NA',
    youth_status VARCHAR(100) DEFAULT 'N/A',
    solo_parent_status VARCHAR(100) DEFAULT 'N/A',
    women_status VARCHAR(100) DEFAULT 'N/A',
    toda_role VARCHAR(100) DEFAULT 'N/A',
    toda_safety VARCHAR(10) DEFAULT 'N/A',
    toda_livelihood VARCHAR(10) DEFAULT 'N/A',
    farmer_status VARCHAR(100) DEFAULT 'N/A',
    fisherfolk_status VARCHAR(100) DEFAULT 'N/A'
);
