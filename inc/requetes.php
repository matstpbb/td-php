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
 * Crée une nouvelle liste pour un utilisateur et retourne son identifiant.
 */
function ajouterListe(PDO $pdo, string $nom, int $utilisateurId): int
{
    $sql = 'INSERT INTO liste (nom, utilisateur_id)
            VALUES (:nom, :utilisateur_id)';
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'nom'            => $nom,
        'utilisateur_id' => $utilisateurId,
    ]);

    return (int) $pdo->lastInsertId();
}

/**
 * Renomme une liste appartenant à l'utilisateur connecté.
 */
function renommerListe(PDO $pdo, int $listeId, int $utilisateurId, string $nom): bool
{
    $sql = 'UPDATE liste
            SET nom = :nom
            WHERE id = :id AND utilisateur_id = :utilisateur_id';
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'nom'            => $nom,
        'id'             => $listeId,
        'utilisateur_id' => $utilisateurId,
    ]);

    return $requete->rowCount() > 0;
}

/**
 * Supprime une liste appartenant à l'utilisateur (les tâches liées sont supprimées en cascade).
 */
function supprimerListe(PDO $pdo, int $listeId, int $utilisateurId): bool
{
    $sql = 'DELETE FROM liste
            WHERE id = :id AND utilisateur_id = :utilisateur_id';
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'id'             => $listeId,
        'utilisateur_id' => $utilisateurId,
    ]);

    return $requete->rowCount() > 0;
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

/**
 * Recherche une tâche par son identifiant en vérifiant qu'elle appartient
 * à une liste de l'utilisateur connecté (jointure tache / liste).
 *
 * @return array<string, mixed>|null
 */
function trouverTacheUtilisateur(PDO $pdo, int $tacheId, int $utilisateurId): ?array
{
    $sql = 'SELECT t.id, t.liste_id, t.titre, t.description, t.priorite, t.statut, t.echeance, t.date_creation
            FROM tache t
            INNER JOIN liste l ON l.id = t.liste_id
            WHERE t.id = :id AND l.utilisateur_id = :utilisateur_id';
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'id'             => $tacheId,
        'utilisateur_id' => $utilisateurId,
    ]);

    $tache = $requete->fetch();

    return $tache !== false ? $tache : null;
}

/**
 * Ajoute une nouvelle tâche dans une liste (statut 'a_faire' par défaut).
 */
function ajouterTache(
    PDO $pdo,
    int $listeId,
    string $titre,
    ?string $description,
    string $priorite,
    ?string $echeance
): int {
    $sql = 'INSERT INTO tache (liste_id, titre, description, priorite, statut, echeance)
            VALUES (:liste_id, :titre, :description, :priorite, \'a_faire\', :echeance)';
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'liste_id'    => $listeId,
        'titre'       => $titre,
        'description' => $description,
        'priorite'    => $priorite,
        'echeance'    => $echeance,
    ]);

    return (int) $pdo->lastInsertId();
}

/**
 * Change le statut d'une tâche en vérifiant son appartenance via la liste.
 */
function changerStatutTache(PDO $pdo, int $tacheId, int $utilisateurId, string $statut): bool
{
    $sql = 'UPDATE tache t
            INNER JOIN liste l ON l.id = t.liste_id
            SET t.statut = :statut
            WHERE t.id = :id AND l.utilisateur_id = :utilisateur_id';
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'statut'         => $statut,
        'id'             => $tacheId,
        'utilisateur_id' => $utilisateurId,
    ]);

    return $requete->rowCount() > 0;
}

/**
 * Supprime une tâche en vérifiant son appartenance via la liste.
 */
function supprimerTache(PDO $pdo, int $tacheId, int $utilisateurId): bool
{
    $sql = 'DELETE t
            FROM tache t
            INNER JOIN liste l ON l.id = t.liste_id
            WHERE t.id = :id AND l.utilisateur_id = :utilisateur_id';
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'id'             => $tacheId,
        'utilisateur_id' => $utilisateurId,
    ]);

    return $requete->rowCount() > 0;
}

/**
 * Compte le nombre total de listes appartenant à l'utilisateur connecté.
 */
function compterListesUtilisateur(PDO $pdo, int $utilisateurId): int
{
    $sql = 'SELECT COUNT(*)
            FROM liste
            WHERE utilisateur_id = :utilisateur_id';
    $requete = $pdo->prepare($sql);
    $requete->execute(['utilisateur_id' => $utilisateurId]);

    return (int) $requete->fetchColumn();
}

/**
 * Compte les tâches de l'utilisateur regroupées par statut.
 *
 * @return array<string, int>
 */
function compterTachesParStatut(PDO $pdo, int $utilisateurId): array
{
    $sql = 'SELECT t.statut, COUNT(*) AS total
            FROM tache t
            INNER JOIN liste l ON l.id = t.liste_id
            WHERE l.utilisateur_id = :utilisateur_id
            GROUP BY t.statut';
    $requete = $pdo->prepare($sql);
    $requete->execute(['utilisateur_id' => $utilisateurId]);

    $totaux = [];
    foreach (array_keys(statutsAutorises()) as $statut) {
        $totaux[$statut] = 0;
    }

    foreach ($requete->fetchAll() as $ligne) {
        $statut = (string) $ligne['statut'];
        if (isset($totaux[$statut])) {
            $totaux[$statut] = (int) $ligne['total'];
        }
    }

    return $totaux;
}

/**
 * Retourne les prochaines tâches non terminées avec une échéance, classées par échéance croissante.
 *
 * @return array<int, array<string, mixed>>
 */
function listerProchainesTaches(PDO $pdo, int $utilisateurId, int $limite = 5): array
{
    $sql = 'SELECT t.id, t.liste_id, t.titre, t.priorite, t.statut, t.echeance, l.nom AS nom_liste
            FROM tache t
            INNER JOIN liste l ON l.id = t.liste_id
            WHERE l.utilisateur_id = :utilisateur_id
              AND t.statut != \'termine\'
              AND t.echeance IS NOT NULL
            ORDER BY t.echeance ASC, t.id ASC
            LIMIT :limite';
    $requete = $pdo->prepare($sql);
    $requete->bindValue('utilisateur_id', $utilisateurId, PDO::PARAM_INT);
    $requete->bindValue('limite', $limite, PDO::PARAM_INT);
    $requete->execute();

    return $requete->fetchAll();
}
