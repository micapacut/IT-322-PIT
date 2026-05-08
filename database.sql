CREATE DATABASE IF NOT EXISTS freedom_wall;
USE freedom_wall;

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author_name VARCHAR(60) NOT NULL DEFAULT 'Unknown User',
    is_anonymous TINYINT(1) NOT NULL DEFAULT 0,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
