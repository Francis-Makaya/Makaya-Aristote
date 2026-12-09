<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des œuvres — Mangathèque</title>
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
            <button class="btn-principal" onclick="ajouterOeuvre()">+ Ajouter une œuvre</button>
            <button class="btn-secondaire" onclick="window.location.href='../gestion-auteurs/afficher-auteurs.php'">Voir
                les auteurs</button>
        </nav>
    </header>

    <main>

        <h2>Liste des œuvres</h2>

        <?php
        // -------------------------------------------------------
        // On active l'affichage des erreurs PHP (utile pour déboguer)
        // A retirer quand le site est mis en ligne
        // -------------------------------------------------------
        error_reporting(E_ALL);
        ini_set("display_errors", 1);

        // -------------------------------------------------------
        // On inclut le fichier qui contient la connexion à la base de données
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
        //   Ex : est-ce que cette œuvre existe déjà ? L'ID est-il valide ?
        //   → On l'utilise pour la logique métier du formulaire
        // -------------------------------------------------------
        
        // try/catch car une erreur PDO est imprévisible
        // La jointure INNER JOIN récupère le prénom et le nom de l'auteur depuis la table AUTEUR
        try {
            $requete = "SELECT O.id_oeuvre, O.nom_oeuvre, A.prenom_auteur, A.nom_auteur
                    FROM OEUVRE O
                    INNER JOIN AUTEUR A ON O.id_auteur = A.id_auteur
                    ORDER BY O.id_oeuvre ASC";
            $resultat = $db->query($requete);
        } catch (PDOException $e) {
            die("Erreur base de données : " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }
        ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre de l'œuvre</th>
                    <th>Auteur</th>
                    <th>Modifier</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($oeuvre = $resultat->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?= htmlspecialchars($oeuvre['id_oeuvre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($oeuvre['nom_oeuvre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($oeuvre['prenom_auteur'] . ' ' . $oeuvre['nom_auteur'], ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td>
                            <button class="btn-modifier"
                                onclick="modifierOeuvre(<?= $oeuvre['id_oeuvre'] ?>)">Modifier</button>
                        </td>
                        <td>
                            <button class="btn-supprimer"
                                onclick="confirmationSuppOeuvre(<?= $oeuvre['id_oeuvre'] ?>)">Supprimer</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </main>

    <script>
        function ajouterOeuvre() {
            window.open('ajouter-oeuvre.php', 'Ajouter Œuvre', 'width=460,height=400');
        }

        function modifierOeuvre(id_oeuvre) {
            window.open('modifier-oeuvre.php?id=' + id_oeuvre, 'Modifier Œuvre', 'width=460,height=400');
        }

        function confirmationSuppOeuvre(id_oeuvre) {
            if (confirm("Êtes-vous sûr de vouloir supprimer cette œuvre ?")) {
                window.location.href = 'supprimer-oeuvre.php?id_oeuvre=' + id_oeuvre;
            }
        }
    </script>

</body>

</html>