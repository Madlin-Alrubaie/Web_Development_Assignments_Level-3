CREATE DATABASE IF NOT EXISTS school_db
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE school_db;

CREATE TABLE IF NOT EXISTS students (
    num    INT AUTO_INCREMENT PRIMARY KEY,   
    std_id INT NOT NULL UNIQUE,             
    name   VARCHAR(100) NOT NULL,
    age    INT NOT NULL,
    photo  VARCHAR(255) NOT NULL             
);
