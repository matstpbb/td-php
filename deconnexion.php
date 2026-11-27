<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/demarrage.php';

if (estConnecte()) {
    unset($_SESSION['utilisateur_id'], $_SESSION['utilisateur_identifiant']);
    session_regenerate_id(true);
    ajouterMessage('succes', 'Vous avez été déconnecté.');
}

rediriger('index.php');
