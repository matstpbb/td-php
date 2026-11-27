<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/demarrage.php';

exigerConnexion();

$listeId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$utilisateurId = (int) $_SESSION['utilisateur_id'];

if (!is_int($listeId) || $listeId <= 0) {
    require __DIR__ . '/inc/introuvable.php';
}

$liste = trouverListeUtilisateur($pdo, $listeId, $utilisateurId);
if ($liste === null) {
    require __DIR__ . '/inc/introuvable.php';
}

$taches = listerTachesParListe($pdo, $listeId);

$titrePage = (string) $liste['nom'];

require_once __DIR__ . '/inc/entete.php';
?>

<section class="carte">
    <p class="fil-ariane"><a href="listes.php">&larr; Retour à mes listes</a></p>
    <h1><?= e((string) $liste['nom']) ?></h1>

    <?php if (empty($taches)) : ?>
        <p>Cette liste ne contient aucune tâche pour le moment.</p>
    <?php else : ?>
        <ul class="liste-taches">
            <?php foreach ($taches as $tache) : ?>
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

                    <?php if ($tache['description'] !== null && $tache['description'] !== '') : ?>
                        <p class="tache-description"><?= nl2br(e((string) $tache['description'])) ?></p>
                    <?php endif; ?>

                    <?php if ($tache['echeance'] !== null && $tache['echeance'] !== '') : ?>
                        <p class="tache-echeance">Échéance : <?= e((string) $tache['echeance']) ?></p>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/inc/pied.php';
