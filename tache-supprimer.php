<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/demarrage.php';

exigerConnexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('listes.php');
}

$tacheId = filter_input(INPUT_POST, 'tache_id', FILTER_VALIDATE_INT);
$utilisateurId = (int) $_SESSION['utilisateur_id'];

if (!is_int($tacheId) || $tacheId <= 0) {
    ajouterMessage('erreur', 'Tâche introuvable.');
    rediriger('listes.php');
}

$tache = trouverTacheUtilisateur($pdo, $tacheId, $utilisateurId);
if ($tache === null) {
    ajouterMessage('erreur', 'Action refusée : cette tâche est introuvable.');
    rediriger('listes.php');
}

$listeId = (int) $tache['liste_id'];
supprimerTache($pdo, $tacheId, $utilisateurId);

ajouterMessage('succes', 'La tâche « ' . $tache['titre'] . ' » a été supprimée.');
rediriger('liste.php?id=' . $listeId);
