<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/demarrage.php';

exigerConnexion();

$utilisateurId = (int) $_SESSION['utilisateur_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $listeId = filter_input(INPUT_POST, 'liste_id', FILTER_VALIDATE_INT);
} else {
    $listeId = filter_input(INPUT_GET, 'liste_id', FILTER_VALIDATE_INT);
}

if (!is_int($listeId) || $listeId <= 0) {
    require __DIR__ . '/inc/introuvable.php';
}

$liste = trouverListeUtilisateur($pdo, $listeId, $utilisateurId);
if ($liste === null) {
    require __DIR__ . '/inc/introuvable.php';
}

$titre = '';
$description = '';
$priorite = 'normale';
$echeance = '';
$erreurs = [];

$priorites = prioritesAutorisees();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim((string) ($_POST['titre'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $priorite = (string) ($_POST['priorite'] ?? '');
    $echeance = trim((string) ($_POST['echeance'] ?? ''));

    if ($titre === '') {
        $erreurs[] = 'Le titre de la tâche est obligatoire.';
    } elseif (strlen($titre) > 150) {
        $erreurs[] = 'Le titre ne doit pas dépasser 150 caractères.';
    }

    if (!isset($priorites[$priorite])) {
        $erreurs[] = 'La priorité choisie n\'est pas valide.';
    }

    if ($echeance !== '') {
        $date = DateTimeImmutable::createFromFormat('Y-m-d', $echeance);
        if ($date === false || $date->format('Y-m-d') !== $echeance) {
            $erreurs[] = 'La date d\'échéance n\'est pas valide.';
        }
    }

    if (empty($erreurs)) {
        ajouterTache(
            $pdo,
            $listeId,
            $titre,
            $description !== '' ? $description : null,
            $priorite,
            $echeance !== '' ? $echeance : null
        );

        ajouterMessage('succes', 'La tâche « ' . $titre . ' » a été ajoutée.');
        rediriger('liste.php?id=' . $listeId);
    }
}

$titrePage = 'Ajouter une tâche';

require_once __DIR__ . '/inc/entete.php';
?>

<section class="carte">
    <p class="fil-ariane"><a href="liste.php?id=<?= $listeId ?>">&larr; Retour à « <?= e((string) $liste['nom']) ?> »</a></p>
    <h1>Ajouter une tâche</h1>

    <?php if (!empty($erreurs)) : ?>
        <ul class="liste-erreurs">
            <?php foreach ($erreurs as $erreur) : ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="tache-ajouter.php" method="post" class="formulaire">
        <input type="hidden" name="liste_id" value="<?= $listeId ?>">

        <div class="champ">
            <label for="titre">Titre</label>
            <input
                type="text"
                id="titre"
                name="titre"
                value="<?= e($titre) ?>"
                maxlength="150"
                autofocus
            >
        </div>

        <div class="champ">
            <label for="description">Description (facultative)</label>
            <textarea id="description" name="description" rows="3"><?= e($description) ?></textarea>
        </div>

        <div class="champ">
            <label for="priorite">Priorité</label>
            <select id="priorite" name="priorite">
                <?php foreach ($priorites as $valeur => $libelle) : ?>
                    <option value="<?= e($valeur) ?>" <?= $priorite === $valeur ? 'selected' : '' ?>>
                        <?= e($libelle) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="champ">
            <label for="echeance">Échéance (facultative)</label>
            <input
                type="date"
                id="echeance"
                name="echeance"
                value="<?= e($echeance) ?>"
            >
        </div>

        <button type="submit" class="bouton">Ajouter la tâche</button>
    </form>
</section>

<?php
require_once __DIR__ . '/inc/pied.php';
