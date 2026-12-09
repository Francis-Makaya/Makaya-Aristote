<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un auteur — Mangathèque</title>
    <link rel="stylesheet" href="../style/normalize.css">
    <link rel="stylesheet" href="../style/style.css">
</head>

<body>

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
//   Ex : est-ce que cet auteur existe déjà ? L'ID est-il valide ?
//   → On l'utilise pour la logique métier du formulaire
// -------------------------------------------------------
    
    $message = '';
    $type_message = ''; // vaudra 'succes' ou 'erreur' pour choisir la classe CSS
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Récupération et protection XSS des données du formulaire
        $prenom_auteur = htmlspecialchars($_POST['prenom_auteur'], ENT_QUOTES, 'UTF-8');
        $nom_auteur = htmlspecialchars($_POST['nom_auteur'], ENT_QUOTES, 'UTF-8');

        // try/catch car l'appel PDO peut échouer de façon imprévisible
        try {
            $sql_verification = "SELECT COUNT(*) FROM AUTEUR
                             WHERE prenom_auteur = :param_prenom
                             AND nom_auteur = :param_nom";
            $stmt_verification = $db->prepare($sql_verification);
            $stmt_verification->bindParam(':param_prenom', $prenom_auteur, PDO::PARAM_STR);
            $stmt_verification->bindParam(':param_nom', $nom_auteur, PDO::PARAM_STR);
            $stmt_verification->execute();
            $nombre_auteurs_trouves = $stmt_verification->fetchColumn();
        } catch (PDOException $e) {
            die("Erreur base de données : " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }

        // if/else car c'est une vérification que L'ON CONTRÔLE (doublon ou non)
        if ($nombre_auteurs_trouves > 0) {

            $message = "Cet auteur existe déjà en base de données.";
            $type_message = 'erreur';

        } else {

            // try/catch car l'appel PDO peut échouer de façon imprévisible
            try {
                $sql_insertion = "INSERT INTO AUTEUR (prenom_auteur, nom_auteur)
                              VALUES (:param_prenom, :param_nom)";
                $stmt_insertion = $db->prepare($sql_insertion);
                $stmt_insertion->bindParam(':param_prenom', $prenom_auteur, PDO::PARAM_STR);
                $stmt_insertion->bindParam(':param_nom', $nom_auteur, PDO::PARAM_STR);
                $stmt_insertion->execute();
            } catch (PDOException $e) {
                die("Erreur base de données : " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
            }

            $message = "Nouvel auteur ajouté avec succès !";
            $type_message = 'succes';
            echo "<script>window.opener.location.reload();</script>";
        }
    }
    ?>

    <div class="carte-formulaire">
        <div class="carte-formulaire-titre">Ajouter un nouvel auteur</div>
        <div class="carte-formulaire-corps">

            <!-- Affichage du message selon son type (classe CSS différente) -->
            <?php if ($message): ?>
                <p class="message-<?= $type_message ?>"><?= $message ?></p>
            <?php endif; ?>

            <form method="POST" action="ajouter-auteur.php">

                <div class="champ">
                    <label for="prenom_auteur">Prénom de l'auteur</label>
                    <input type="text" id="prenom_auteur" name="prenom_auteur" required>
                </div>

                <div class="champ" style="margin-top: 0.75rem;">
                    <label for="nom_auteur">Nom de l'auteur</label>
                    <input type="text" id="nom_auteur" name="nom_auteur" required>
                </div>

                <div class="groupe-boutons">
                    <input type="submit" class="btn-principal" value="Ajouter">
                    <button type="button" class="btn-secondaire" onclick="window.close();">Fermer</button>
                </div>

            </form>

        </div>
    </div>

</body>

</html>