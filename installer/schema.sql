-- NE PAS créer de base, elle existe déjà (projet)

USE projet;  -- ← Utiliser la base existante

-- Supprimer les tables si elles existent déjà (pour réinstallation)
DROP TABLE IF EXISTS photos;
DROP TABLE IF EXISTS listings;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- Table des utilisateurs
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des catégories
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE ads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  category_id INT NOT NULL,
  title VARCHAR(30) NOT NULL,
  description VARCHAR(200) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  delivery ENUM('shipping','pickup','both') NOT NULL,
  status ENUM('available','sold') DEFAULT 'available',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE photos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ad_id INT NOT NULL,
  filename VARCHAR(255) NOT NULL,
  FOREIGN KEY (ad_id) REFERENCES ads(id)
);

CREATE TABLE purchases (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ad_id INT NOT NULL,
  buyer_id INT NOT NULL,
  delivery_method ENUM('postal','pickup'),
  received TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  status ENUM('pending', 'received') DEFAULT 'pending',
  FOREIGN KEY (ad_id) REFERENCES ads(id),
  FOREIGN KEY (buyer_id) REFERENCES users(id)
);

-- Insertion de quelques catégories par défaut
INSERT INTO categories (name) VALUES 
    ('Électronique'),
    ('Meubles'),
    ('Vêtements'),
    ('Livres'),
    ('Sport'),
    ('Jeux & Jouets'),
    ('Maison & Jardin'),
    ('Véhicules');


