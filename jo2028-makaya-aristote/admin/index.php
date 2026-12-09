<?php
require_once __DIR__ . '/../includes/session.php';
require_admin();
$pageTitle = 'Accueil administrateur';
$admin = true;
$modules = [
    'administrateurs.php' => 'Gestion des administrateurs',
    'sports.php'          => 'Gestion des sports',
    'lieux.php'           => 'Gestion des lieux',
    'calendrier.php'      => 'Gestion du calendrier des épreuves',
    'genres.php'          => 'Gestion des genres',
    'pays.php'            => 'Gestion des pays',
    'athletes.php'        => 'Gestion des athlètes',
    'resultats.php'       => 'Gestion des résultats',
];
require __DIR__ . '/../includes/header.php';
?>
<h1>Accueil administrateur</h1>
<div class="grid grid-4">
    <?php foreach ($modules as $file => $label): ?><a class="card" href="<?= e($file) ?>"><?= e($label) ?></a><?php endforeach; ?>
</div>
<p class="note">Pages réservées : redirection vers l'accueil si l'utilisateur n'est pas connecté.</p>
<?php require __DIR__ . '/../includes/footer.php';
