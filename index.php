<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/demarrage.php';

$titrePage = 'Accueil';

require_once __DIR__ . '/inc/entete.php';
?>

<section class="accueil">
    <h1>ToDo List</h1>
    <?php if (estConnecte()) : ?>
        <p>Bienvenue, <strong><?= e((string) ($_SESSION['utilisateur_identifiant'] ?? '')) ?></strong>.</p>
        <p><a href="listes.php">Accéder à mes listes</a>.</p>
    <?php else : ?>
        <p>Organisez vos tâches en listes, suivez leur avancement et ne ratez plus une échéance.</p>
        <p><a href="inscription.php">Créer un compte</a> ou <a href="connexion.php">se connecter</a>.</p>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/inc/pied.php';
