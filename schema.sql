-- schema.sql — Création de la base de données et des tables.
-- À importer dans phpMyAdmin (XAMPP) ou via : mysql -u root < schema.sql

CREATE DATABASE IF NOT EXISTS lol_cartes
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE lol_cartes;

-- Table des utilisateurs (connexion / inscription)
CREATE TABLE IF NOT EXISTS users (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    email        VARCHAR(255) NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,        -- mot de passe chiffré (password_hash)
    last_booster DATETIME DEFAULT NULL         -- date du dernier booster (pour le délai de 24h)
);

-- Table de la collection : quelles cartes possède chaque utilisateur
CREATE TABLE IF NOT EXISTS collection (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    champion_id VARCHAR(50) NOT NULL,          -- ex : 'Aatrox' (id du champion dans l'API)
    obtained_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
