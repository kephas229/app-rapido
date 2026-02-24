-- ============================================================
-- RAPIDO - Système de gestion des courses de taxis interurbains
-- Script SQL - Base de données
-- ============================================================

CREATE DATABASE IF NOT EXISTS rapido CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rapido;

-- ----------------------------
-- Table : chauffeurs
-- ----------------------------
CREATE TABLE IF NOT EXISTS chauffeurs (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) DEFAULT NULL,
    numero_permis VARCHAR(50) DEFAULT NULL,
    vehicule VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Table : courses
-- ----------------------------
CREATE TABLE IF NOT EXISTS courses (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    depart VARCHAR(150) NOT NULL,
    arrivee VARCHAR(150) NOT NULL,
    date_heure DATETIME NOT NULL,
    chauffeur_id INT(11) UNSIGNED DEFAULT NULL,
    statut VARCHAR(20) NOT NULL DEFAULT 'en attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_chauffeur FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Données de test : 5 chauffeurs
-- ----------------------------
INSERT INTO chauffeurs (nom, prenom, telephone, numero_permis, vehicule) VALUES
('Adjovi', 'Kokou', '+229 97000001', 'BJ-2019-001', 'Toyota Corolla - Blanc'),
('Mensah', 'Yao', '+229 97000002', 'BJ-2020-045', 'Honda Civic - Gris'),
('Gbedji', 'Akossi', '+229 97000003', 'BJ-2018-112', 'Kia Picanto - Rouge'),
('Dossou', 'Adéola', '+229 97000004', 'BJ-2021-078', 'Hyundai i10 - Bleu'),
('Hounkpe', 'Edgard', '+229 97000005', 'BJ-2022-033', 'Suzuki Alto - Noir');

-- ----------------------------
-- Données de test : 3 courses
-- ----------------------------
INSERT INTO courses (depart, arrivee, date_heure, chauffeur_id, statut) VALUES
('Cotonou', 'Porto-Novo', '2026-02-22 08:00:00', NULL, 'en attente'),
('Cotonou', 'Abomey-Calavi', '2026-02-22 09:30:00', 1, 'en cours'),
('Bohicon', 'Parakou', '2026-02-21 14:00:00', 2, 'terminée');
