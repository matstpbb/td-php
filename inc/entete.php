<?php
declare(strict_types=1);

//vérifie si la page qui inclut l'en-tête a défini une variable
$titreComplet = isset($titrePage) && $titrePage !== ''
    ? $titrePage . ' - ToDo List'
    : 'ToDo List';

//récupère les éventuels messages stockés en session
$messagesFlash = recupererMessages();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titreComplet) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="entete-site">
        <div class="conteneur entete-contenu">
            <a href="index.php" class="marque">ToDo List</a>
            <nav class="menu-principal" aria-label="Navigation principale">
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <?php if (estConnecte()) : ?>
                        <li class="utilisateur-connecte">
                            Connecté en tant que <strong><?= e((string) ($_SESSION['utilisateur_identifiant'] ?? '')) ?></strong>
                        </li>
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
