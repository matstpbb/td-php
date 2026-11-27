<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/demarrage.php';

if (estConnecte()) {
    rediriger('index.php');
}

$identifiant = '';
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim((string) ($_POST['identifiant'] ?? ''));
    $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');

    if ($identifiant === '') {
        $erreurs[] = 'L\'identifiant est obligatoire.';
    } elseif (strlen($identifiant) > 50) {
        $erreurs[] = 'L\'identifiant ne doit pas dépasser 50 caractères.';
    } elseif (trouverUtilisateurParIdentifiant($pdo, $identifiant) !== null) {
        $erreurs[] = 'Cet identifiant est déjà utilisé.';
    }

    if (strlen($motDePasse) < 8) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if (empty($erreurs)) {
        $motDePasseHash = password_hash($motDePasse, PASSWORD_DEFAULT);
        ajouterUtilisateur($pdo, $identifiant, $motDePasseHash);

        ajouterMessage('succes', 'Votre compte a bien été créé. Vous pouvez maintenant vous connecter.');
        rediriger('connexion.php');
    }
}

$titrePage = 'Inscription';

require_once __DIR__ . '/inc/entete.php';
?>

<section class="carte">
    <h1>Inscription</h1>

    <?php if (!empty($erreurs)) : ?>
        <ul class="liste-erreurs">
            <?php foreach ($erreurs as $erreur) : ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="inscription.php" method="post" class="formulaire">
        <div class="champ">
            <label for="identifiant">Identifiant</label>
            <input
                type="text"
                id="identifiant"
                name="identifiant"
                value="<?= e($identifiant) ?>"
                maxlength="50"
                required
                autofocus
            >
        </div>

        <div class="champ">
            <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
            <input
                type="password"
                id="mot_de_passe"
                name="mot_de_passe"
                minlength="8"
                required
            >
        </div>

        <button type="submit" class="bouton">Créer mon compte</button>
    </form>

    <p class="lien-alternatif">
        Déjà inscrit ? <a href="connexion.php">Se connecter</a>.
    </p>
</section>

<?php
require_once __DIR__ . '/inc/pied.php';
