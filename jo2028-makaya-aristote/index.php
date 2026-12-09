<?php
require_once __DIR__ . '/includes/session.php';
$pageTitle = 'Accueil';
require __DIR__ . '/includes/header.php';
?>
<h1>Jeux Olympiques – Los Angeles 2028</h1>
<div class="grid grid-3">
    <a class="card" href="sports.php">Sports</a>
    <a class="card" href="calendrier.php">Calendrier des épreuves</a>
    <a class="card" href="resultats.php">Résultats</a>
</div>
<?php require __DIR__ . '/includes/footer.php';
