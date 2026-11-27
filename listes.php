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
    <h1>Mes listes</h1>

    <?php if (empty($listes)) : ?>
        <p>Vous n'avez aucune liste pour le moment.</p>
    <?php else : ?>
        <div class="grille-listes">
            <?php foreach ($listes as $liste) : ?>
                <?php
                $nbTaches = (int) $liste['nb_taches'];
                $nbTerminees = (int) $liste['nb_taches_terminees'];
                $pourcentage = $nbTaches > 0 ? (int) round(($nbTerminees / $nbTaches) * 100) : 0;
                ?>
                <article class="carte-liste">
                    <h2>
                        <a href="liste.php?id=<?= (int) $liste['id'] ?>">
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
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/inc/pied.php';
