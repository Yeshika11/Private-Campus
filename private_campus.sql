CREATE DATABASE private_campus;

USE private_campus;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);


INSERT INTO users (username, password) VALUES ('admin', 'admin123');

USE private_campus;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nic VARCHAR(12) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    tel_no VARCHAR(15) NOT NULL,
    course VARCHAR(50) NOT NULL
);

