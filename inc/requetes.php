<?php
declare(strict_types=1);

/**
 * Fichier dédié aux requêtes SQL de l'application.
 * Toutes les fonctions reçoivent l'objet PDO en paramètre et utilisent des requêtes préparées.
 */

/**
 * Recherche un utilisateur par son identifiant.
 *
 * @return array{id: int, identifiant: string, mdp_hash: string, date_inscription: string}|null
 */
function trouverUtilisateurParIdentifiant(PDO $pdo, string $identifiant): ?array
{
    $sql = 'SELECT id, identifiant, mdp_hash, date_inscription
            FROM utilisateur
            WHERE identifiant = :identifiant';
    $requete = $pdo->prepare($sql);
    $requete->execute(['identifiant' => $identifiant]);

    $utilisateur = $requete->fetch();

    return $utilisateur !== false ? $utilisateur : null;
}

/**
 * Ajoute un nouvel utilisateur en base et retourne son identifiant.
 */
function ajouterUtilisateur(PDO $pdo, string $identifiant, string $motDePasseHash): int
{
    $sql = 'INSERT INTO utilisateur (identifiant, mdp_hash)
            VALUES (:identifiant, :mdp_hash)';
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'identifiant' => $identifiant,
        'mdp_hash'    => $motDePasseHash,
    ]);

    return (int) $pdo->lastInsertId();
}
