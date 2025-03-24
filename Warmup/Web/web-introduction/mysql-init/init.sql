CREATE DATABASE IF NOT EXISTS vulnapp;
USE vulnapp;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Initial admin user with random password (will be overwritten by start.sh)
INSERT INTO users (username, password) VALUES ('admin', 'this_will_be_replaced');