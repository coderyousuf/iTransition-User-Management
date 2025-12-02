-- init_db.sql
CREATE DATABASE IF NOT EXISTS task4 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE task4;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  status ENUM('unverified','active','blocked') NOT NULL DEFAULT 'unverified',
  confirm_token VARCHAR(64),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  last_login DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ensure email uniqueness (case-insensitive by using the same collation)
CREATE UNIQUE INDEX ux_users_email ON users (email);
