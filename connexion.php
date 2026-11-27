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

    if ($identifiant === '' || $motDePasse === '') {
        $erreurs[] = 'Veuillez saisir votre identifiant et votre mot de passe.';
    } else {
        $utilisateur = trouverUtilisateurParIdentifiant($pdo, $identifiant);

        if ($utilisateur === null || !password_verify($motDePasse, $utilisateur['mdp_hash'])) {
            $erreurs[] = 'Identifiant ou mot de passe incorrect.';
        } else {
            session_regenerate_id(true);
            $_SESSION['utilisateur_id'] = (int) $utilisateur['id'];
            $_SESSION['utilisateur_identifiant'] = $utilisateur['identifiant'];

            ajouterMessage('succes', 'Connexion réussie. Bienvenue, ' . $utilisateur['identifiant'] . ' !');
            rediriger('index.php');
        }
    }
}

$titrePage = 'Connexion';

require_once __DIR__ . '/inc/entete.php';
?>

<section class="carte">
    <h1>Connexion</h1>

    <?php if (!empty($erreurs)) : ?>
        <ul class="liste-erreurs">
            <?php foreach ($erreurs as $erreur) : ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="connexion.php" method="post" class="formulaire">
        <div class="champ">
            <label for="identifiant">Identifiant</label>
            <input
                type="text"
                id="identifiant"
                name="identifiant"
                value="<?= e($identifiant) ?>"
                required
                autofocus
            >
        </div>

        <div class="champ">
            <label for="mot_de_passe">Mot de passe</label>
            <input
                type="password"
                id="mot_de_passe"
                name="mot_de_passe"
                required
            >
        </div>

        <button type="submit" class="bouton">Se connecter</button>
    </form>

    <p class="lien-alternatif">
        Pas encore de compte ? <a href="inscription.php">Créer un compte</a>.
    </p>
</section>

<?php
require_once __DIR__ . '/inc/pied.php';
