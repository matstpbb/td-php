USE `td-php`;

-- 1. Table utilisateur
CREATE TABLE utilisateur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    identifiant VARCHAR(100) NOT NULL UNIQUE,
    mdp_hash VARCHAR(255) NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- 2. Table liste
CREATE TABLE liste (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    utilisateur_id INT NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_liste_utilisateur
        FOREIGN KEY (utilisateur_id)
        REFERENCES utilisateur(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;


-- 3. Table tache
CREATE TABLE tache (
    id INT AUTO_INCREMENT PRIMARY KEY,
    liste_id INT NOT NULL,
    titre VARCHAR(255) NOT NULL,
    description TEXT NULL,
    priorite ENUM('basse', 'moyenne', 'haute') NOT NULL DEFAULT 'moyenne',
    statut ENUM('à faire', 'en cours', 'terminée') NOT NULL DEFAULT 'à faire',
    echeance DATE NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_tache_liste
        FOREIGN KEY (liste_id)
        REFERENCES liste(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;