<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/demarrage.php';

exigerConnexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('listes.php');
}

$listeId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$utilisateurId = (int) $_SESSION['utilisateur_id'];

if (!is_int($listeId) || $listeId <= 0) {
    ajouterMessage('erreur', 'Liste introuvable.');
    rediriger('listes.php');
}

$liste = trouverListeUtilisateur($pdo, $listeId, $utilisateurId);
if ($liste === null) {
    ajouterMessage('erreur', 'Action refusée : cette liste est introuvable.');
    rediriger('listes.php');
}

supprimerListe($pdo, $listeId, $utilisateurId);
ajouterMessage('succes', 'La liste « ' . $liste['nom'] . ' » et ses tâches ont été supprimées.');
rediriger('listes.php');
