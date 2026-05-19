-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS news_system2;
USE news_system2;

CREATE TABLE users2 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE categories2 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cat_name VARCHAR(100) NOT NULL
);

CREATE TABLE posts2 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    cat_id INT NOT NULL,
    details TEXT NOT NULL,
    post_image VARCHAR(255),
    user_id INT NOT NULL,
    deleted TINYINT(1) DEFAULT 0,
    FOREIGN KEY (cat_id) REFERENCES categories2(id),
    FOREIGN KEY (user_id) REFERENCES users2(id)
);