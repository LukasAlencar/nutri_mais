CREATE DATABASE nutri_mais CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE nutri_mais;

-- HERO
CREATE TABLE hero (
  id INT AUTO_INCREMENT PRIMARY KEY,
  headline VARCHAR(255),
  subtitle TEXT,
  cta_text VARCHAR(100),
  cta_link VARCHAR(255),
  image VARCHAR(255)
);

-- SOBRE
CREATE TABLE about (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content TEXT,
  image VARCHAR(255)
);

-- FUNCIONALIDADES
CREATE TABLE features (
  id INT AUTO_INCREMENT PRIMARY KEY,
  icon VARCHAR(100),
  title VARCHAR(100),
  description TEXT,
  image VARCHAR(255)
);

-- PLANOS E PREÇOS
CREATE TABLE pricing (
  id INT AUTO_INCREMENT PRIMARY KEY,
  icon VARCHAR(100),
  plan_name VARCHAR(100),
  price DECIMAL(10,2),
  benefits TEXT,
  image VARCHAR(255)
);

-- FAQ
CREATE TABLE faq (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(255),
  answer TEXT,
  image VARCHAR(255)
);
