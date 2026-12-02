<?php
declare(strict_types=1);

$titreComplet = isset($titrePage) && $titrePage !== ''
    ? $titrePage . ' - ToDo List'
    : 'ToDo List';

$messagesFlash = recupererMessages();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titreComplet) ?></title>
    <link rel="stylesheet" href="css/style.css?v=<?= (int) filemtime(__DIR__ . '/../css/style.css') ?>">
</head>
<body>
    <header class="entete-site">
        <div class="conteneur entete-contenu">
            <nav class="menu-principal" aria-label="Navigation principale">
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <?php if (estConnecte()) : ?>
                        <li><a href="listes.php">Mes listes</a></li>
                        <li class="utilisateur-connecte">
                            Connecté en tant que <strong><?= e((string) ($_SESSION['utilisateur_identifiant'] ?? '')) ?></strong>
                        </li>
                        <li>
                            <form action="deconnexion.php" method="post" class="form-deconnexion">
                                <button type="submit" class="lien-deconnexion">Déconnexion</button>
                            </form>
                        </li>
                    <?php else : ?>
                        <li><a href="connexion.php">Connexion</a></li>
                        <li><a href="inscription.php">Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main class="conteneur contenu-principal">
        <?php if (!empty($messagesFlash)) : ?>
            <div class="zone-messages">
                <?php foreach ($messagesFlash as $message) : ?>
                    <p class="message message-<?= e($message['type']) ?>">
                        <?= e($message['texte']) ?>
                    </p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
