-- =============================================================================
-- Projet PHP : ToDo List
-- Script de création des tables et insertion des données de test
-- Importer dans une base vide (encodage utf8mb4) via phpMyAdmin
-- =============================================================================

SET NAMES utf8mb4;

DROP TABLE IF EXISTS tache;
DROP TABLE IF EXISTS liste;
DROP TABLE IF EXISTS utilisateur;
DROP TABLE IF EXISTS taches;
DROP TABLE IF EXISTS listes;
DROP TABLE IF EXISTS utilisateurs;

-- -----------------------------------------------------------------------------
-- Table 1 : utilisateur
-- -----------------------------------------------------------------------------
CREATE TABLE utilisateur (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    identifiant VARCHAR(50) NOT NULL UNIQUE,
    mdp_hash VARCHAR(255) NOT NULL,
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table 2 : liste (chaque liste appartient à un utilisateur)
-- -----------------------------------------------------------------------------
CREATE TABLE liste (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    utilisateur_id INT UNSIGNED NOT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_liste_utilisateur
        FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table 3 : tache (chaque tâche appartient à une liste)
-- -----------------------------------------------------------------------------
CREATE TABLE tache (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    liste_id INT UNSIGNED NOT NULL,
    titre VARCHAR(150) NOT NULL,
    description TEXT NULL,
    priorite ENUM('basse', 'normale', 'haute') NOT NULL DEFAULT 'normale',
    statut ENUM('a_faire', 'en_cours', 'termine') NOT NULL DEFAULT 'a_faire',
    echeance DATE NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tache_liste
        FOREIGN KEY (liste_id) REFERENCES liste(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- Données de test
-- Comptes :
--   alice / Alice2026!
--   bob   / Bob2026!
-- =============================================================================

INSERT INTO utilisateur (id, identifiant, mdp_hash) VALUES
(1, 'alice', '$2y$12$29j3XHfBpGWU/BCSN4L3huMJ0KtpK71oUNgLt3RtQjZ3eWhw6rY9W'),
(2, 'bob', '$2y$12$Q4WsRQuhSD8zPGR38C5AK.0OgMGUJyvXE/G3i0qp2nXLRRE.xmYU6');

INSERT INTO liste (id, nom, utilisateur_id) VALUES
(1, 'Travail', 1),
(2, 'Personnel', 1),
(3, 'Courses', 1),
(4, 'Projet PHP', 2);

INSERT INTO tache (liste_id, titre, description, priorite, statut, echeance) VALUES
(1, 'Préparer la réunion d\'équipe', 'Rédiger l\'ordre du jour et envoyer l\'invitation.', 'haute', 'a_faire', '2026-12-01'),
(1, 'Relire le cahier des charges', 'Vérifier les 11 fonctionnalités et les règles de sécurité.', 'normale', 'en_cours', '2026-11-30'),
(1, 'Mettre à jour la documentation', 'Compléter le README avec les consignes d\'installation.', 'basse', 'termine', '2026-11-28'),
(2, 'Prendre rendez-vous chez le dentiste', NULL, 'normale', 'a_faire', '2026-12-05'),
(2, 'Renouveler l\'abonnement transport', NULL, 'haute', 'a_faire', '2026-12-03'),
(3, 'Acheter du café et du lait', 'Prendre du café en grains.', 'basse', 'termine', NULL),
(3, 'Commander des fruits et légumes', NULL, 'normale', 'en_cours', '2026-11-29'),
(4, 'Créer le schéma SQL', '3 tables avec clés étrangères et données de test.', 'haute', 'termine', '2026-11-27'),
(4, 'Tester la connexion PDO', 'Vérifier la gestion des erreurs via error_log().', 'haute', 'a_faire', '2026-12-02');
