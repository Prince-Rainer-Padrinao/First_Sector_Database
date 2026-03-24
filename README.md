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

================== ADDITIONALS =============

-- 1. GFPS Members Table
CREATE TABLE IF NOT EXISTS gfps_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gfps_id VARCHAR(50),
    last_name VARCHAR(100),
    first_name VARCHAR(100),
    sex VARCHAR(10),
    age INT,
    department VARCHAR(100),
    position VARCHAR(100),
    gfps_role VARCHAR(100),
    contact_number VARCHAR(50),
    email VARCHAR(100),
    date_designated DATE
);

-- 2. LGU Employees Table
CREATE TABLE IF NOT EXISTS lgu_employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id VARCHAR(50),
    last_name VARCHAR(100),
    first_name VARCHAR(100),
    sex VARCHAR(10),
    age INT,
    civil_status VARCHAR(50),
    department VARCHAR(100),
    position_title VARCHAR(100),
    employment_status VARCHAR(50),
    salary_grade VARCHAR(20),
    years_in_service INT,
    is_leadership_position VARCHAR(10) DEFAULT 'No' -- Helps with your Image 5 summary
);

-- 3. Training/Capacity Building Table
CREATE TABLE IF NOT EXISTS capacity_trainings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    training_title VARCHAR(200),
    participants_male INT DEFAULT 0,
    participants_female INT DEFAULT 0,
    office VARCHAR(100),
    date_conducted DATE
);

That's a very real problem. This crash usually happens if the PC is turned off or loses power while XAMPP is still running in the background.

**The easy prevention:**
Tell the staff to always click **Stop** on Apache and MySQL, and then click **Quit** on the XAMPP control panel before shutting down the computer. 

**The permanent fail-safe:**
To make sure they survive after you leave, we can make a one-click "Fix Database" button. We'll put a shortcut right on their desktop. If it ever breaks, they just double-click it, and it does that whole folder copy-paste fix automatically behind the scenes.

Want me to show you how to make that clickable file?
