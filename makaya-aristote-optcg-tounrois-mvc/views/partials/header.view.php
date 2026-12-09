<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OPTCG Tournois</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <h1><a href="index.php">OPTCG Tournois</a></h1>
    <nav>
        <a href="index.php">Accueil</a>
        <?php if (isset($_SESSION['admin_id'])): ?>
            <a href="index.php?action=admin_dashboard">Espace admin</a>
            <a href="index.php?action=admin_logout">Déconnexion (<?= htmlspecialchars($_SESSION['admin_login'], ENT_QUOTES, 'UTF-8') ?>)</a>
        <?php else: ?>
            <a href="index.php?action=admin_login">Connexion admin</a>
        <?php endif; ?>
    </nav>
</header>
<main>
