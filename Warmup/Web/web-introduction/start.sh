#!/bin/bash

# Start nginx
service nginx start

# Wait for MySQL to be ready
while ! mysqladmin ping -h"db" --silent; do
    echo "Waiting for database connection..."
    sleep 3
done

# Initialize the database
mysql -hdb -uvulnuser -pvulnpass vulnapp << EOF
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Delete admin if exists and recreate with random password
DELETE FROM users WHERE username = 'admin';
INSERT INTO users (username, password) VALUES ('admin', CONCAT('randompassword_', FLOOR(RAND() * 100000000)));
EOF

# Start PHP-FPM
php-fpm