<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/demarrage.php';

exigerConnexion();

$utilisateurId = (int) $_SESSION['utilisateur_id'];
$listes = listerListesUtilisateur($pdo, $utilisateurId);

$titrePage = 'Mes listes';

require_once __DIR__ . '/inc/entete.php';
?>

<section class="carte">
    <div class="entete-section">
        <h1>Mes listes</h1>
    </div>

    <form action="liste-creer.php" method="post" class="formulaire-inline">
        <input
            type="text"
            name="nom"
            placeholder="Nom de la nouvelle liste"
            maxlength="100"
            aria-label="Nom de la nouvelle liste"
        >
        <button type="submit" class="bouton">Créer une liste</button>
    </form>

    <?php if (empty($listes)) : ?>
        <p>Vous n'avez aucune liste pour le moment.</p>
    <?php else : ?>
        <div class="grille-listes">
            <?php foreach ($listes as $liste) : ?>
                <?php
                $listeId = (int) $liste['id'];
                $nbTaches = (int) $liste['nb_taches'];
                $nbTerminees = (int) $liste['nb_taches_terminees'];
                $pourcentage = $nbTaches > 0 ? (int) round(($nbTerminees / $nbTaches) * 100) : 0;
                ?>
                <article class="carte-liste">
                    <h2>
                        <a href="liste.php?id=<?= $listeId ?>">
                            <?= e((string) $liste['nom']) ?>
                        </a>
                    </h2>
                    <p class="meta-liste">
                        <?= $nbTaches ?> tâche<?= $nbTaches > 1 ? 's' : '' ?>
                        — <?= $pourcentage ?> % terminée<?= $nbTerminees > 1 ? 's' : '' ?>
                    </p>
                    <div class="barre-progression" aria-label="Avancement <?= $pourcentage ?> %">
                        <div class="barre-progression-remplissage" style="width: <?= $pourcentage ?>%;"></div>
                    </div>
                    <div class="actions-liste">
                        <a href="liste-renommer.php?id=<?= $listeId ?>" class="bouton-secondaire">Renommer</a>
                        <form action="liste-supprimer.php" method="post" class="form-inline-action">
                            <input type="hidden" name="id" value="<?= $listeId ?>">
                            <button type="submit" class="bouton-danger">Supprimer</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/inc/pied.php';
