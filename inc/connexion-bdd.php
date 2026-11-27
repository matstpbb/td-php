<?php
declare(strict_types=1);

// Paramètres de connexion à la base de données MySQL (WampServer par défaut)
$dbHost = 'localhost';
$dbName = 'td-php';
$dbUser = 'root';
$dbPass = '';
$dbCharset = 'utf8mb4';

//indique à PDO quel pilote utiliser
$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=$dbCharset";

//en cas d'erreur SQL ou de connexion, PDO lève une exception
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,  //force l'utilisation de vraies requêtes préparées
];

try { //tente d'ouvrir la BDD
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) { //leve erreur 
    error_log('Erreur de connexion à la base de données : ' . $e->getMessage());
    http_response_code(500);
    exit('Une erreur technique est survenue. Veuillez réessayer ultérieurement.');
}
