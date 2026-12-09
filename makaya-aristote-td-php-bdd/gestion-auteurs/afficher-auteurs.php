<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des auteurs — Mangathèque</title>
    <!-- Lien vers la feuille de style commune à toutes les pages -->
    <link rel="stylesheet" href="../style/normalize.css">
    <link rel="stylesheet" href="../style/style.css">
</head>

<body>

    <header>
        <!-- lien équivaut à <a href="../index.php"> et permet de ne pas afficher "index.php" dans l'URL -->
        <a href="../">
            <h1>漫画 <span>Manga</span>Worldo</h1>
        </a>
        <nav>
            <button class="btn-principal" onclick="ajouterAuteur()">+ Ajouter un auteur</button>
            <button class="btn-secondaire" onclick="window.location.href='../gestion-oeuvres/afficher-oeuvres.php'">Voir
                les œuvres</button>
        </nav>
    </header>

    <main>

        <h2>Liste des auteurs</h2>

        <?php
        // -------------------------------------------------------
        // On active l'affichage des erreurs PHP (utile pour déboguer)
        // A retirer quand le site est mis en ligne
        // -------------------------------------------------------
        error_reporting(E_ALL);
        ini_set("display_errors", 1);

        // -------------------------------------------------------
        // On inclut le fichier qui contient la connexion à la base de données
        // La variable $db est créée dans ce fichier et représente la connexion PDO
        // -------------------------------------------------------
        require_once '../config/database.php';

        // -------------------------------------------------------
        // RAPPEL : quand utiliser try/catch et quand utiliser if/else ?
        //
        // - try/catch : pour les erreurs IMPRÉVISIBLES que l'on ne peut pas anticiper
        //   Ex : perte de connexion à la base, serveur MySQL éteint, table inexistante...
        //   → On l'utilise autour des appels PDO (query, prepare, execute)
        //
        // - if/else : pour les vérifications que L'ON CONTRÔLE soi-même
        //   Ex : est-ce que cet auteur existe déjà ? L'ID est-il valide ?
        //   → On l'utilise pour la logique métier du formulaire
        // -------------------------------------------------------
        
        // try/catch car une erreur PDO est imprévisible
        try {
            $requete = "SELECT id_auteur, prenom_auteur, nom_auteur FROM AUTEUR";
            $resultat = $db->query($requete);
        } catch (PDOException $e) {
            die("Erreur base de données : " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }
        ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Modifier</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // La boucle while parcourt chaque ligne renvoyée par la requête
                // A chaque tour, $auteur contient les données d'un auteur
                while ($auteur = $resultat->fetch(PDO::FETCH_ASSOC)):
                    ?>
                    <tr>
                        <!-- htmlspecialchars() protège contre les failles XSS -->
                        <td><?= htmlspecialchars($auteur['id_auteur'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($auteur['prenom_auteur'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($auteur['nom_auteur'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <button class="btn-modifier"
                                onclick="modifierAuteur(<?= $auteur['id_auteur'] ?>)">Modifier</button>
                        </td>
                        <td>
                            <button class="btn-supprimer"
                                onclick="confirmationSuppAuteur(<?= $auteur['id_auteur'] ?>)">Supprimer</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </main>

    <script>
        // Ouvre une fenêtre pop-up pour modifier un auteur
        function modifierAuteur(id_auteur) {
            window.open('modifier-auteur.php?id=' + id_auteur, 'Modifier Auteur', 'width=460,height=360');
        }

        // Demande une confirmation avant de supprimer
        function confirmationSuppAuteur(id_auteur) {
            if (confirm("Êtes-vous sûr de vouloir supprimer cet auteur ?")) {
                window.location.href = 'supprimer-auteur.php?id_auteur=' + id_auteur;
            }
        }

        // Ouvre une fenêtre pop-up pour ajouter un auteur
        function ajouterAuteur() {
            window.open('ajouter-auteur.php', 'Ajouter Auteur', 'width=460,height=360');
        }
    </script>

</body>

</html>