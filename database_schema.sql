-- Criminal Database Schema for Protector's Eye
-- PostgreSQL Database Schema

-- Create database (run this separately)
-- CREATE DATABASE criminal_database;

-- Connect to the database
-- \c criminal_database;

-- Users table for authentication
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP
);

-- Officers table
CREATE TABLE officers (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    badge_number VARCHAR(20) UNIQUE NOT NULL,
    department VARCHAR(50) NOT NULL,
    rank VARCHAR(50) NOT NULL,
    contact_number VARCHAR(15),
    email VARCHAR(100),
    station VARCHAR(100),
    date_joined DATE,
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Criminals table
CREATE TABLE criminals (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INTEGER,
    gender VARCHAR(10),
    address TEXT,
    contact_number VARCHAR(15),
    date_of_birth DATE,
    criminal_id VARCHAR(20) UNIQUE,
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Crimes table
CREATE TABLE crimes (
    id SERIAL PRIMARY KEY,
    crime_type VARCHAR(50) NOT NULL,
    description TEXT,
    severity VARCHAR(20) DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Criminal records (linking criminals to crimes)
CREATE TABLE criminal_records (
    id SERIAL PRIMARY KEY,
    criminal_id INTEGER REFERENCES criminals(id),
    crime_id INTEGER REFERENCES crimes(id),
    case_number VARCHAR(50),
    date_committed DATE,
    status VARCHAR(20) DEFAULT 'pending',
    sentence VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Court cases table
CREATE TABLE court_cases (
    id SERIAL PRIMARY KEY,
    case_number VARCHAR(50) UNIQUE NOT NULL,
    criminal_id INTEGER REFERENCES criminals(id),
    crime_id INTEGER REFERENCES crimes(id),
    status VARCHAR(20) DEFAULT 'pending',
    court_name VARCHAR(100),
    judge_name VARCHAR(100),
    hearing_date DATE,
    verdict VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data

-- Insert sample users
INSERT INTO users (username, password_hash, email, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@protectors.com', 'admin'),
('officer1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'officer1@protectors.com', 'officer'),
('user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user1@protectors.com', 'user');

-- Insert sample officers
INSERT INTO officers (name, badge_number, department, rank, contact_number, email, station) VALUES 
('John Smith', 'OFF001', 'Homicide', 'Inspector', '555-0101', 'john.smith@police.com', 'Central Police Station'),
('Sarah Johnson', 'OFF002', 'Narcotics', 'Sub Inspector', '555-0102', 'sarah.johnson@police.com', 'East Police Station'),
('Mike Wilson', 'OFF003', 'Traffic', 'Head Constable', '555-0103', 'mike.wilson@police.com', 'West Police Station'),
('Lisa Brown', 'OFF004', 'Cyber Crime', 'Deputy Superintendent', '555-0104', 'lisa.brown@police.com', 'Cyber Crime Unit'),
('David Davis', 'OFF005', 'Fraud', 'Assistant Sub Inspector', '555-0105', 'david.davis@police.com', 'Financial Crimes Unit');

-- Insert sample criminals
INSERT INTO criminals (name, age, gender, address, contact_number, date_of_birth, criminal_id) VALUES 
('Pratham Kumar', 25, 'male', '123 Main St, City', '555-1001', '1998-05-15', 'CRIM001'),
('Rajesh Singh', 30, 'male', '456 Oak Ave, City', '555-1002', '1993-08-22', 'CRIM002'),
('Priya Sharma', 28, 'female', '789 Pine St, City', '555-1003', '1995-12-10', 'CRIM003'),
('Amit Patel', 35, 'male', '321 Elm St, City', '555-1004', '1988-03-18', 'CRIM004');

-- Insert sample crimes
INSERT INTO crimes (crime_type, description, severity) VALUES 
('Theft', 'Petty theft and burglary', 'medium'),
('Murder', 'First-degree murder', 'high'),
('Rape', 'Sexual assault', 'high'),
('Domestic Violence', 'Physical abuse in domestic setting', 'medium'),
('Fraud', 'Financial fraud and embezzlement', 'medium'),
('Dowry', 'Dowry-related harassment', 'medium');

-- Insert sample criminal records
INSERT INTO criminal_records (criminal_id, crime_id, case_number, date_committed, status, sentence) VALUES 
(1, 1, 'CASE001', '2023-01-15', 'convicted', '2 years imprisonment'),
(1, 4, 'CASE002', '2023-03-20', 'pending', NULL),
(2, 2, 'CASE003', '2023-02-10', 'convicted', 'Life imprisonment'),
(3, 3, 'CASE004', '2023-04-05', 'pending', NULL),
(4, 5, 'CASE005', '2023-01-30', 'convicted', '5 years imprisonment');

-- Insert sample court cases
INSERT INTO court_cases (case_number, criminal_id, crime_id, status, court_name, judge_name, hearing_date, verdict) VALUES 
('CASE001', 1, 1, 'disposed', 'District Court', 'Judge Smith', '2023-06-15', 'Guilty'),
('CASE002', 1, 4, 'pending', 'District Court', 'Judge Johnson', '2024-01-20', NULL),
('CASE003', 2, 2, 'disposed', 'High Court', 'Judge Wilson', '2023-08-10', 'Guilty'),
('CASE004', 3, 3, 'pending', 'District Court', 'Judge Brown', '2024-02-15', NULL),
('CASE005', 4, 5, 'disposed', 'District Court', 'Judge Davis', '2023-09-05', 'Guilty');

-- Create indexes for better performance
CREATE INDEX idx_criminals_name ON criminals(name);
CREATE INDEX idx_criminals_criminal_id ON criminals(criminal_id);
CREATE INDEX idx_officers_badge_number ON officers(badge_number);
CREATE INDEX idx_officers_department ON officers(department);
CREATE INDEX idx_crimes_type ON crimes(crime_type);
CREATE INDEX idx_court_cases_case_number ON court_cases(case_number);
CREATE INDEX idx_criminal_records_criminal_id ON criminal_records(criminal_id);
