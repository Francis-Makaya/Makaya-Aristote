<?php
require_once __DIR__ . '/includes/session.php';
$sports = db()->query('SELECT nom_sport FROM sport ORDER BY nom_sport')->fetchAll();
$pageTitle = 'Sports';
require __DIR__ . '/includes/header.php';
?>
<h1>Sports</h1>
<?php if (!$sports): ?>
    <p>Aucun sport enregistré pour le moment.</p>
<?php else: ?>
<div class="grid grid-3">
    <?php foreach ($sports as $s): ?>
        <div class="card"><?= e($s['nom_sport']) ?></div>
    <?php endforeach; ?>
</div>
<?php endif;
require __DIR__ . '/includes/footer.php';
