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
$statuts = statutsAutorises();
$priorites = prioritesAutorisees();
$tris = trisAutorises();

$filtreStatut = (string) ($_GET['statut'] ?? '');
$filtrePriorite = (string) ($_GET['priorite'] ?? '');
$recherche = trim((string) ($_GET['recherche'] ?? ''));
$tri = (string) ($_GET['tri'] ?? 'date_creation');

if (!isset($statuts[$filtreStatut])) {
    $filtreStatut = '';
}
if (!isset($priorites[$filtrePriorite])) {
    $filtrePriorite = '';
}
if (!isset($tris[$tri])) {
    $tri = 'date_creation';
}

$tachesAffichees = filtrerEtTrierTaches($taches, $filtreStatut, $filtrePriorite, $recherche, $tri);
$filtresActifs = $filtreStatut !== '' || $filtrePriorite !== '' || $recherche !== '';

$titrePage = (string) $liste['nom'];

require_once __DIR__ . '/inc/entete.php';
?>

<section class="carte">
    <p class="fil-ariane"><a href="listes.php">&larr; Retour à mes listes</a></p>

    <div class="entete-section">
        <h1><?= e((string) $liste['nom']) ?></h1>
        <div class="actions-liste">
            <a href="liste-renommer.php?id=<?= $listeId ?>" class="bouton-secondaire">Renommer</a>
            <form action="liste-supprimer.php" method="post" class="form-inline-action">
                <input type="hidden" name="id" value="<?= $listeId ?>">
                <button type="submit" class="bouton-danger">Supprimer la liste</button>
            </form>
        </div>
    </div>

    <div class="bloc-ajout-tache">
        <h2>Ajouter une tâche</h2>
        <form action="tache-ajouter.php" method="post" class="formulaire">
            <input type="hidden" name="liste_id" value="<?= $listeId ?>">

            <div class="champ">
                <label for="titre">Titre</label>
                <input type="text" id="titre" name="titre" maxlength="150">
            </div>

            <div class="champ">
                <label for="description">Description (facultative)</label>
                <textarea id="description" name="description" rows="2"></textarea>
            </div>

            <div class="champs-ligne">
                <div class="champ">
                    <label for="priorite">Priorité</label>
                    <select id="priorite" name="priorite">
                        <?php foreach ($priorites as $valeur => $libelle) : ?>
                            <option value="<?= e($valeur) ?>" <?= $valeur === 'normale' ? 'selected' : '' ?>>
                                <?= e($libelle) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="champ">
                    <label for="echeance">Échéance (facultative)</label>
                    <input type="date" id="echeance" name="echeance">
                </div>
            </div>

            <button type="submit" class="bouton">Ajouter la tâche</button>
        </form>
    </div>

    <div class="bloc-filtres">
        <form action="liste.php" method="get" class="formulaire-filtres">
            <input type="hidden" name="id" value="<?= $listeId ?>">

            <div class="champ">
                <label for="filtre-statut">Statut</label>
                <select id="filtre-statut" name="statut">
                    <option value="">Tous</option>
                    <?php foreach ($statuts as $valeur => $libelle) : ?>
                        <option value="<?= e($valeur) ?>" <?= $filtreStatut === $valeur ? 'selected' : '' ?>>
                            <?= e($libelle) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="champ">
                <label for="filtre-priorite">Priorité</label>
                <select id="filtre-priorite" name="priorite">
                    <option value="">Toutes</option>
                    <?php foreach ($priorites as $valeur => $libelle) : ?>
                        <option value="<?= e($valeur) ?>" <?= $filtrePriorite === $valeur ? 'selected' : '' ?>>
                            <?= e($libelle) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="champ">
                <label for="filtre-recherche">Recherche</label>
                <input
                    type="text"
                    id="filtre-recherche"
                    name="recherche"
                    value="<?= e($recherche) ?>"
                    placeholder="Mot-clé dans le titre..."
                >
            </div>

            <div class="champ">
                <label for="filtre-tri">Trier par</label>
                <select id="filtre-tri" name="tri">
                    <?php foreach ($tris as $valeur => $libelle) : ?>
                        <option value="<?= e($valeur) ?>" <?= $tri === $valeur ? 'selected' : '' ?>>
                            <?= e($libelle) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filtres-actions">
                <button type="submit" class="bouton">Filtrer</button>
                <?php if ($filtresActifs || $tri !== 'date_creation') : ?>
                    <a href="liste.php?id=<?= $listeId ?>" class="bouton-secondaire">Réinitialiser</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <?php if (empty($taches)) : ?>
        <p>Cette liste ne contient aucune tâche pour le moment.</p>
    <?php elseif (empty($tachesAffichees)) : ?>
        <p>Aucune tâche ne correspond à vos critères.</p>
    <?php else : ?>
        <ul class="liste-taches">
            <?php foreach ($tachesAffichees as $tache) : ?>
                <?php $tacheId = (int) $tache['id']; ?>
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

                    <div class="tache-actions">
                        <form action="tache-statut.php" method="post" class="form-inline-action">
                            <input type="hidden" name="tache_id" value="<?= $tacheId ?>">
                            <select name="statut" aria-label="Changer le statut">
                                <?php foreach ($statuts as $valeur => $libelle) : ?>
                                    <option value="<?= e($valeur) ?>" <?= $tache['statut'] === $valeur ? 'selected' : '' ?>>
                                        <?= e($libelle) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="bouton-secondaire">Changer</button>
                        </form>

                        <form action="tache-supprimer.php" method="post" class="form-inline-action">
                            <input type="hidden" name="tache_id" value="<?= $tacheId ?>">
                            <button type="submit" class="bouton-danger">Supprimer</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/inc/pied.php';
