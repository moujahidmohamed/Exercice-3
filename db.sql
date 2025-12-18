-- Créer la base de données
CREATE DATABASE IF NOT EXISTS jeu_combat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jeu_combat;

-- Créer la table guerrier
CREATE TABLE IF NOT EXISTS guerrier (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL UNIQUE,
    degats INT DEFAULT 0 NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insérer quelques données de test
INSERT INTO guerrier (nom, degats) VALUES 
('Conan', 0),
('Xena', 0),
('Achille', 0),
('Spartacus', 0);

-- Vérification
SELECT * FROM guerrier;