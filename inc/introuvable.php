<?php
declare(strict_types=1);

http_response_code(404);

$titrePage = 'Page introuvable';

require_once __DIR__ . '/entete.php';
?>

<section class="carte">
    <h1>Page introuvable (404)</h1>
    <p>La ressource demandée n'existe pas ou vous n'y avez pas accès.</p>
    <p><a href="listes.php">Retour à mes listes</a></p>
</section>

<?php
require_once __DIR__ . '/pied.php';
exit;
