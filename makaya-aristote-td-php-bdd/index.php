<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil — Mangaworldo</title>
    <!-- Ce fichier est à la racine du projet, le chemin vers le CSS est donc direct -->
    <link rel="stylesheet" href="style/normalize.css">
    <link rel="stylesheet" href="style/style.css">
</head>

<body>

    <header>
        <!-- lien équivaut à <a href="index.php"> et permet de ne pas afficher "index.php" dans l'URL -->
        <a href="">
            <h1>漫画 <span>Manga</span>Worldo</h1>
        </a>
    </header>

    <main>

        <h2>Bienvenue</h2>

        <p style="margin-bottom: 2rem; color: #7f8c8d;">
            Utilisez les boutons ci-dessous pour naviguer entre les auteurs et les œuvres.
        </p>

        <!-- Deux grandes cartes de navigation -->
        <div style="display: flex; gap: 1.5rem; flex-wrap: wrap;">

            <a href="gestion-auteurs/afficher-auteurs.php" style="text-decoration: none; flex: 1; min-width: 200px;">
                <div class="carte-nav">
                    <div class="carte-nav-titre">Auteurs</div>
                    <div class="carte-nav-texte">Consulter, ajouter, modifier et supprimer des auteurs</div>
                </div>
            </a>

            <a href="gestion-oeuvres/afficher-oeuvres.php" style="text-decoration: none; flex: 1; min-width: 200px;">
                <div class="carte-nav">
                    <div class="carte-nav-titre">Œuvres</div>
                    <div class="carte-nav-texte">Consulter, ajouter, modifier et supprimer des œuvres</div>
                </div>
            </a>

        </div>

    </main>

    <footer>
        <p>&copy; 2026 MangaWorldo</p>
    </footer>

</body>

</html>