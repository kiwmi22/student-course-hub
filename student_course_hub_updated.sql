-- ============================================================
-- STUDENT COURSE HUB — NORTHGATE UNIVERSITY
-- Safe Update Script (does NOT delete existing data)
-- ============================================================
-- How to use:
-- 1. Open phpMyAdmin at http://localhost/phpmyadmin
-- 2. Click on student_course_hub in the left sidebar
-- 3. Click the SQL tab at the top
-- 4. Copy and paste this entire file into the text box
-- 5. Click Go
-- ============================================================

USE student_course_hub;

-- ============================================================
-- STEP 1 — Add new columns to existing tables
-- These use IF NOT EXISTS so they won't error if already added
-- ============================================================

-- Add Published column to Programmes (controls student visibility)
ALTER TABLE Programmes
ADD COLUMN IF NOT EXISTS Published TINYINT(1) DEFAULT 1;

-- Add Image column to Programmes
ALTER TABLE Programmes
ADD COLUMN IF NOT EXISTS Image TEXT;

-- Add Image column to Staff
ALTER TABLE Staff
ADD COLUMN IF NOT EXISTS Image TEXT;

-- Add Image column to Modules
ALTER TABLE Modules
ADD COLUMN IF NOT EXISTS Image TEXT;

-- ============================================================
-- STEP 2 — Add unique constraint to InterestedStudents
-- Prevents same email registering for same programme twice
-- ============================================================

-- Drop it first if it already exists to avoid errors
ALTER TABLE InterestedStudents
DROP INDEX IF EXISTS unique_student_programme;

ALTER TABLE InterestedStudents
ADD CONSTRAINT unique_student_programme
UNIQUE (Email, ProgrammeID);

-- ============================================================
-- STEP 3 — Create Admins table if not already there
-- ============================================================

CREATE TABLE IF NOT EXISTS Admins (
    AdminID  INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(100) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL
);

-- ============================================================
-- STEP 4 — Create Students table if not already there
-- ============================================================

CREATE TABLE IF NOT EXISTS Students (
    StudentID  INT AUTO_INCREMENT PRIMARY KEY,
    FirstName  VARCHAR(100) NOT NULL,
    LastName   VARCHAR(100) NOT NULL,
    Email      VARCHAR(255) NOT NULL UNIQUE,
    Password   VARCHAR(255) NOT NULL,
    CreatedAt  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- STEP 5 — Insert admin account if not already there
-- Username: admin
-- Password: admin123 (stored as a secure bcrypt hash)
-- ============================================================

INSERT IGNORE INTO Admins (Username, Password)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ============================================================
-- STEP 6 — Update programme images
-- These set the image filename for each programme
-- Make sure the matching images exist in assets/images/programmes/
-- ============================================================

UPDATE Programmes SET Image = 'bsc-cs.jpg'    WHERE ProgrammeName = 'BSc Computer Science';
UPDATE Programmes SET Image = 'bsc-se.jpg'    WHERE ProgrammeName = 'BSc Software Engineering';
UPDATE Programmes SET Image = 'bsc-ai.jpg'    WHERE ProgrammeName = 'BSc Artificial Intelligence';
UPDATE Programmes SET Image = 'bsc-cyber.jpg' WHERE ProgrammeName = 'BSc Cyber Security';
UPDATE Programmes SET Image = 'bsc-data.jpg'  WHERE ProgrammeName = 'BSc Data Science';
UPDATE Programmes SET Image = 'msc-ml.jpg'    WHERE ProgrammeName = 'MSc Machine Learning';
UPDATE Programmes SET Image = 'msc-cyber.jpg' WHERE ProgrammeName = 'MSc Cyber Security';
UPDATE Programmes SET Image = 'msc-data.jpg'  WHERE ProgrammeName = 'MSc Data Science';
UPDATE Programmes SET Image = 'msc-ai.jpg'    WHERE ProgrammeName = 'MSc Artificial Intelligence';
UPDATE Programmes SET Image = 'msc-se.jpg'    WHERE ProgrammeName = 'MSc Software Engineering';

-- ============================================================
-- STEP 7 — Make sure all existing programmes are published
-- ============================================================

UPDATE Programmes SET Published = 1 WHERE Published IS NULL;

-- ============================================================
-- DONE — Your database is now fully updated
-- ============================================================
-- Tables in your database:
-- Levels              — Undergraduate / Postgraduate
-- Staff               — 20 staff members
-- Modules             — 31 modules
-- Programmes          — 10 programmes (5 BSc, 5 MSc)
-- ProgrammeModules    — Links programmes to modules by year
-- InterestedStudents  — Stores student interest registrations
-- Admins              — Admin login accounts
-- Students            — Student accounts (optional)
-- ============================================================
-- Admin login details:
-- Username: admin
-- Password: admin123
-- ============================================================