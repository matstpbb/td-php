<?php
declare(strict_types=1);

// Ne jamais afficher les erreurs PHP au visiteur ; les enregistrer dans les logs
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Démarrage de la session si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Chargement des fonctions utilitaires, des requêtes SQL et de la connexion PDO
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/requetes.php';
require_once __DIR__ . '/connexion-bdd.php';
