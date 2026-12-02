<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/demarrage.php';

$connecte = estConnecte();

if ($connecte) {
    $utilisateurId = (int) $_SESSION['utilisateur_id'];
    $nbListes = compterListesUtilisateur($pdo, $utilisateurId);
    $tachesParStatut = compterTachesParStatut($pdo, $utilisateurId);
    $prochainesTaches = listerProchainesTaches($pdo, $utilisateurId, 5);
    $statuts = statutsAutorises();
    $titrePage = 'Tableau de bord';
} else {
    $titrePage = 'Accueil';
}

require_once __DIR__ . '/inc/entete.php';
?>

<?php if ($connecte) : ?>
    <section class="carte">
        <div class="entete-section">
            <h1>Tableau de bord</h1>
            <a href="listes.php" class="bouton">Voir mes listes</a>
        </div>

        <p>Bienvenue, <strong><?= e((string) ($_SESSION['utilisateur_identifiant'] ?? '')) ?></strong>.</p>

        <div class="grille-stats">
            <article class="carte-stat">
                <span class="stat-valeur"><?= $nbListes ?></span>
                <span class="stat-libelle">Liste<?= $nbListes > 1 ? 's' : '' ?></span>
            </article>

            <?php foreach ($statuts as $cleStatut => $libelleStatut) : ?>
                <?php $nbStatut = $tachesParStatut[$cleStatut] ?? 0; ?>
                <article class="carte-stat">
                    <span class="stat-valeur"><?= $nbStatut ?></span>
                    <span class="stat-libelle"><?= e($libelleStatut) ?></span>
                </article>
            <?php endforeach; ?>
        </div>

        <h2 class="sous-titre-dashboard">5 prochaines tâches à échéance</h2>

        <?php if (empty($prochainesTaches)) : ?>
            <p>Aucune tâche non terminée avec une échéance à venir.</p>
        <?php else : ?>
            <ul class="liste-taches">
                <?php foreach ($prochainesTaches as $tache) : ?>
                    <li class="element-tache">
                        <div class="tache-entete">
                            <strong class="tache-titre"><?= e((string) $tache['titre']) ?></strong>
                            <div class="tache-badges">
                                <span class="badge badge-priorite-<?= e((string) $tache['priorite']) ?>">
                                    <?= e(libellePriorite((string) $tache['priorite'])) ?>
                                </span>
                                <span class="badge badge-statut-<?= e((string) $tache['statut']) ?>">
                                    <?= e(libelleStatut((string) $tache['statut'])) ?>
                                </span>
                            </div>
                        </div>
                        <p class="tache-echeance">
                            Liste :
                            <a href="liste.php?id=<?= (int) $tache['liste_id'] ?>">
                                <?= e((string) $tache['nom_liste']) ?>
                            </a>
                            — Échéance : <?= e((string) $tache['echeance']) ?>
                        </p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
<?php else : ?>
    <section class="accueil">
        <h1>ToDo List</h1>
        <p>Organisez vos tâches en listes, suivez leur avancement et ne ratez plus une échéance.</p>
        <p><a href="inscription.php">Créer un compte</a> ou <a href="connexion.php">se connecter</a>.</p>
    </section>
<?php endif; ?>

<?php
require_once __DIR__ . '/inc/pied.php';
