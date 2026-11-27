<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/demarrage.php';

exigerConnexion();

$nom = '';
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim((string) ($_POST['nom'] ?? ''));

    if ($nom === '') {
        $erreurs[] = 'Le nom de la liste est obligatoire.';
    } elseif (strlen($nom) > 100) {
        $erreurs[] = 'Le nom de la liste ne doit pas dépasser 100 caractères.';
    }

    if (empty($erreurs)) {
        $utilisateurId = (int) $_SESSION['utilisateur_id'];
        ajouterListe($pdo, $nom, $utilisateurId);

        ajouterMessage('succes', 'La liste « ' . $nom . ' » a été créée.');
        rediriger('listes.php');
    }
}

$titrePage = 'Créer une liste';

require_once __DIR__ . '/inc/entete.php';
?>

<section class="carte">
    <p class="fil-ariane"><a href="listes.php">&larr; Retour à mes listes</a></p>
    <h1>Créer une liste</h1>

    <?php if (!empty($erreurs)) : ?>
        <ul class="liste-erreurs">
            <?php foreach ($erreurs as $erreur) : ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="liste-creer.php" method="post" class="formulaire">
        <div class="champ">
            <label for="nom">Nom de la liste</label>
            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= e($nom) ?>"
                maxlength="100"
                autofocus
            >
        </div>

        <button type="submit" class="bouton">Créer la liste</button>
    </form>
</section>

<?php
require_once __DIR__ . '/inc/pied.php';
