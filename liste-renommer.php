<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/demarrage.php';

exigerConnexion();

$utilisateurId = (int) $_SESSION['utilisateur_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $listeId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
} else {
    $listeId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}

if (!is_int($listeId) || $listeId <= 0) {
    require __DIR__ . '/inc/introuvable.php';
}

$liste = trouverListeUtilisateur($pdo, $listeId, $utilisateurId);
if ($liste === null) {
    require __DIR__ . '/inc/introuvable.php';
}

$nom = (string) $liste['nom'];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim((string) ($_POST['nom'] ?? ''));

    if ($nom === '') {
        $erreurs[] = 'Le nom de la liste est obligatoire.';
    } elseif (strlen($nom) > 100) {
        $erreurs[] = 'Le nom de la liste ne doit pas dépasser 100 caractères.';
    }

    if (empty($erreurs)) {
        renommerListe($pdo, $listeId, $utilisateurId, $nom);
        ajouterMessage('succes', 'La liste a été renommée.');
        rediriger('liste.php?id=' . $listeId);
    }
}

$titrePage = 'Renommer la liste';

require_once __DIR__ . '/inc/entete.php';
?>

<section class="carte">
    <p class="fil-ariane"><a href="liste.php?id=<?= $listeId ?>">&larr; Retour à la liste</a></p>
    <h1>Renommer la liste</h1>

    <?php if (!empty($erreurs)) : ?>
        <ul class="liste-erreurs">
            <?php foreach ($erreurs as $erreur) : ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="liste-renommer.php" method="post" class="formulaire">
        <input type="hidden" name="id" value="<?= $listeId ?>">

        <div class="champ">
            <label for="nom">Nouveau nom</label>
            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= e($nom) ?>"
                maxlength="100"
                autofocus
            >
        </div>

        <button type="submit" class="bouton">Enregistrer</button>
    </form>
</section>

<?php
require_once __DIR__ . '/inc/pied.php';
