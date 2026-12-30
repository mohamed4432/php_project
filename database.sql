CREATE DATABASE IF NOT EXISTS ca23_project CHARACTER SET utf8mb4;
USE ca23_project;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(50) NOT NULL,
  last_name VARCHAR(50) NOT NULL,
  sex ENUM('Male','Female') NOT NULL,
  username VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  photo VARCHAR(100) NOT NULL DEFAULT '',
  user_type ENUM('admin','user') NOT NULL DEFAULT 'user',
  status ENUM('active','not active') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE pages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  content TEXT NOT NULL,
  position ENUM('menu','sidebar') NOT NULL DEFAULT 'menu'
);
CREATE TABLE settings (id INT PRIMARY KEY, site_name VARCHAR(100) NOT NULL, footer VARCHAR(200) NOT NULL);
INSERT INTO settings VALUES (1,'CA23 Student Portal','Jamhuriya University - Faculty of Computer Science & IT');
INSERT INTO pages (title,content,position) VALUES
('Home','Welcome to the CA23 Student Portal.','menu'),
('About','This project is built with PHP and MySQL.','menu'),
('Contact','Email: info@example.com','menu'),
('Announcements','Project presentations: 2 January 2027.','sidebar');
