-- Création de la base
CREATE DATABASE IF NOT EXISTS tp_security
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp_security;

-- Table users
DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,     -- en clair pour la version vulnérable   -- pour la version sécurisée
  role VARCHAR(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table comments
DROP TABLE IF EXISTS comments;
CREATE TABLE comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  message TEXT,
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Comptes de démo (mot de passe clair + hashé)
INSERT INTO users (username, password, role) VALUES
('admin', 'admin123', 'admin'),
('alice', 'alice123', 'user'),
('bob',   'bob123', 'user');
