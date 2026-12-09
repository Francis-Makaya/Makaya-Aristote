<?php
$admin     = $admin ?? false;
$pageTitle = $pageTitle ?? 'Accueil';
$current   = basename($_SERVER['SCRIPT_NAME']);
$nav = [
    'index.php'      => 'Accueil',
    'sports.php'     => 'Sports',
    'calendrier.php' => 'Calendrier des épreuves',
    'resultats.php'  => 'Résultats',
    'login.php'      => 'Accès administrateur',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> – JO Los Angeles 2028</title>
    <link rel="icon" href="<?= BASE ?>img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="<?= BASE ?>css/normalize.css">
    <link rel="stylesheet" href="<?= BASE ?>css/styles-computer.css">
    <link rel="stylesheet" href="<?= BASE ?>css/styles-responsive.css" media="screen and (max-width: 900px)">
</head>
<body>
<header class="site-header">
    <a href="<?= BASE ?><?= $admin ? 'admin/index.php' : 'index.php' ?>" class="logo"><img src="<?= BASE ?>img/logo-la28.svg" alt="Logo LA28" height="44"></a>
    <nav aria-label="Navigation principale">
        <?php if ($admin): ?>
            <a class="pill" href="<?= BASE ?>admin/index.php">Accueil administrateur</a>
            <form method="post" action="<?= BASE ?>logout.php" class="inline-form">
                <?= csrf_field() ?>
                <button type="submit" class="pill">Déconnexion</button>
            </form>
        <?php else: foreach ($nav as $file => $label): ?>
            <a class="pill<?= $current === $file ? ' active' : '' ?>" href="<?= BASE . $file ?>"<?= $current === $file ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; endif; ?>
    </nav>
</header>
<main>
