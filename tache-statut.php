<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/demarrage.php';

exigerConnexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('listes.php');
}

$tacheId = filter_input(INPUT_POST, 'tache_id', FILTER_VALIDATE_INT);
$statut = (string) ($_POST['statut'] ?? '');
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
$statuts = statutsAutorises();

if (!isset($statuts[$statut])) {
    ajouterMessage('erreur', 'Le statut choisi n\'est pas valide.');
    rediriger('liste.php?id=' . $listeId);
}

changerStatutTache($pdo, $tacheId, $utilisateurId, $statut);
ajouterMessage('succes', 'Statut de la tâche mis à jour.');
rediriger('liste.php?id=' . $listeId);
