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

/**
 * Retourne toutes les listes d'un utilisateur avec le nombre total de tâches
 * et le nombre de tâches terminées pour chacune.
 *
 * @return array<int, array<string, mixed>>
 */
function listerListesUtilisateur(PDO $pdo, int $utilisateurId): array
{
    $sql = 'SELECT l.id,
                   l.nom,
                   l.date_creation,
                   COUNT(t.id) AS nb_taches,
                   COUNT(CASE WHEN t.statut = \'termine\' THEN 1 END) AS nb_taches_terminees
            FROM liste l
            LEFT JOIN tache t ON t.liste_id = l.id
            WHERE l.utilisateur_id = :utilisateur_id
            GROUP BY l.id, l.nom, l.date_creation
            ORDER BY l.date_creation DESC, l.id DESC';
    $requete = $pdo->prepare($sql);
    $requete->execute(['utilisateur_id' => $utilisateurId]);

    return $requete->fetchAll();
}

/**
 * Recherche une liste par son identifiant uniquement si elle appartient à l'utilisateur.
 *
 * @return array<string, mixed>|null
 */
function trouverListeUtilisateur(PDO $pdo, int $listeId, int $utilisateurId): ?array
{
    $sql = 'SELECT id, nom, utilisateur_id, date_creation
            FROM liste
            WHERE id = :id AND utilisateur_id = :utilisateur_id';
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'id'             => $listeId,
        'utilisateur_id' => $utilisateurId,
    ]);

    $liste = $requete->fetch();

    return $liste !== false ? $liste : null;
}

/**
 * Retourne toutes les tâches d'une liste donnée.
 *
 * @return array<int, array<string, mixed>>
 */
function listerTachesParListe(PDO $pdo, int $listeId): array
{
    $sql = 'SELECT id, liste_id, titre, description, priorite, statut, echeance, date_creation
            FROM tache
            WHERE liste_id = :liste_id
            ORDER BY date_creation DESC, id DESC';
    $requete = $pdo->prepare($sql);
    $requete->execute(['liste_id' => $listeId]);

    return $requete->fetchAll();
}
