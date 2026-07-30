-- Run this once to create the database and table
CREATE DATABASE IF NOT EXISTS student_teacher_app;
USE student_teacher_app;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role ENUM('student', 'teacher') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,

    -- Student-specific fields
    class_grade VARCHAR(50) DEFAULT NULL,
    roll_number VARCHAR(50) DEFAULT NULL,

    -- Teacher-specific fields
    subject VARCHAR(100) DEFAULT NULL,
    department VARCHAR(100) DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
