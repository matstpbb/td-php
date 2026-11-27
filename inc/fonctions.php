<?php
declare(strict_types=1);

/**
 * Échappe une chaîne pour un affichage sûr en HTML (protection XSS).
 */
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirige vers une URL et interrompt immédiatement l'exécution du script.
 */
function rediriger(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/**
 * Indique si un utilisateur est actuellement connecté.
 */
function estConnecte(): bool
{
    return isset($_SESSION['utilisateur_id']) && is_int($_SESSION['utilisateur_id']);
}

/**
 * Exige qu'un utilisateur soit connecté ; sinon redirige vers la page de connexion.
 */
function exigerConnexion(): void
{
    if (!estConnecte()) {
        ajouterMessage('erreur', 'Veuillez vous connecter pour accéder à cette page.');
        rediriger('connexion.php');
    }
}

/**
 * Enregistre un message flash en session (succes ou erreur).
 */
function ajouterMessage(string $type, string $texte): void
{
    if (!isset($_SESSION['messages']) || !is_array($_SESSION['messages'])) {
        $_SESSION['messages'] = [];
    }

    $_SESSION['messages'][] = [
        'type'  => $type,
        'texte' => $texte,
    ];
}

/**
 * Récupère et vide les messages flash stockés en session.
 *
 * @return array<int, array{type: string, texte: string}>
 */
function recupererMessages(): array
{
    $messages = $_SESSION['messages'] ?? [];
    unset($_SESSION['messages']);

    return is_array($messages) ? $messages : [];
}

/**
 * Retourne les statuts autorisés et leurs libellés (source unique).
 *
 * @return array<string, string>
 */
function statutsAutorises(): array
{
    return [
        'a_faire'  => 'À faire',
        'en_cours' => 'En cours',
        'termine'  => 'Terminée',
    ];
}

/**
 * Retourne les priorités autorisées et leurs libellés (source unique).
 *
 * @return array<string, string>
 */
function prioritesAutorisees(): array
{
    return [
        'basse'   => 'Basse',
        'normale' => 'Normale',
        'haute'   => 'Haute',
    ];
}

/**
 * Retourne le libellé lisible d'un statut de tâche.
 */
function libelleStatut(string $statut): string
{
    $statuts = statutsAutorises();

    return $statuts[$statut] ?? 'Inconnu';
}

/**
 * Retourne le libellé lisible d'une priorité de tâche.
 */
function libellePriorite(string $priorite): string
{
    $priorites = prioritesAutorisees();

    return $priorites[$priorite] ?? 'Inconnue';
}
