<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un auteur — Mangathèque</title>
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
    
    $erreur = '';
    $prenom_valeur = '';
    $nom_valeur = '';

    // -------------------------------------------------------
// L'ID vient toujours de l'URL (?id=3), que ce soit à l'ouverture (GET)
// ou à la soumission du formulaire (POST)
// On n'a plus besoin d'un champ caché : le action="modifier-auteur.php?id=3"
// du formulaire retransmet l'ID dans l'URL à chaque soumission
// -------------------------------------------------------
    $id_auteur = (int) ($_GET['id'] ?? 0);

    // if/else car on contrôle cette vérification (un ID doit être supérieur à 0)
    if ($id_auteur <= 0) {
        die("L'ID de l'auteur est invalide.");
    }

    // try/catch car l'appel PDO peut échouer de façon imprévisible
    try {
        $sql_recherche = "SELECT prenom_auteur, nom_auteur FROM AUTEUR WHERE id_auteur = :param_id";
        $stmt_recherche = $db->prepare($sql_recherche);
        $stmt_recherche->bindParam(':param_id', $id_auteur, PDO::PARAM_INT);
        $stmt_recherche->execute();
        $auteur = $stmt_recherche->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur base de données : " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
    }

    // if/else car on contrôle cette vérification (existe-t-il un auteur avec cet ID ?)
    if (!$auteur) {
        die("Aucun auteur trouvé avec cet ID.");
    }

    // Initialisation des valeurs affichées dans le formulaire
    $prenom_valeur = $auteur['prenom_auteur'];
    $nom_valeur = $auteur['nom_auteur'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nouveau_prenom = htmlspecialchars($_POST['nouveau_prenom'], ENT_QUOTES, 'UTF-8');
        $nouveau_nom = htmlspecialchars($_POST['nouveau_nom'], ENT_QUOTES, 'UTF-8');

        // On conserve les valeurs saisies pour les réafficher en cas d'erreur
        $prenom_valeur = $nouveau_prenom;
        $nom_valeur = $nouveau_nom;

        // try/catch car l'appel PDO peut échouer de façon imprévisible
        try {
            $sql_verification = "SELECT COUNT(*) FROM AUTEUR
                             WHERE prenom_auteur = :param_prenom
                             AND nom_auteur = :param_nom
                             AND id_auteur != :param_id";
            $stmt_verification = $db->prepare($sql_verification);
            $stmt_verification->bindParam(':param_prenom', $nouveau_prenom, PDO::PARAM_STR);
            $stmt_verification->bindParam(':param_nom', $nouveau_nom, PDO::PARAM_STR);
            $stmt_verification->bindParam(':param_id', $id_auteur, PDO::PARAM_INT);
            $stmt_verification->execute();
            $nombre_auteurs_trouves = $stmt_verification->fetchColumn();
        } catch (PDOException $e) {
            die("Erreur base de données : " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }

        // if/else car on contrôle cette vérification (doublon ou non)
        if ($nombre_auteurs_trouves > 0) {

            $erreur = "Un auteur avec ce prénom et ce nom existe déjà.";

        } else {

            // try/catch car l'appel PDO peut échouer de façon imprévisible
            try {
                $sql_modification = "UPDATE AUTEUR
                                 SET prenom_auteur = :param_prenom, nom_auteur = :param_nom
                                 WHERE id_auteur = :param_id";
                $stmt_modification = $db->prepare($sql_modification);
                $stmt_modification->bindParam(':param_prenom', $nouveau_prenom, PDO::PARAM_STR);
                $stmt_modification->bindParam(':param_nom', $nouveau_nom, PDO::PARAM_STR);
                $stmt_modification->bindParam(':param_id', $id_auteur, PDO::PARAM_INT);
                $stmt_modification->execute();
            } catch (PDOException $e) {
                die("Erreur base de données : " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
            }

            echo "<script>window.opener.location.reload(); window.close();</script>";
            exit();
        }
    }
    ?>

    <div class="carte-formulaire">
        <div class="carte-formulaire-titre">Modifier l'auteur</div>
        <div class="carte-formulaire-corps">

            <?php if ($erreur): ?>
                <p class="message-erreur"><?= $erreur ?></p>
            <?php endif; ?>

            <!-- L'ID est retransmis dans l'URL à chaque soumission -->
            <form method="POST" action="modifier-auteur.php?id=<?= $id_auteur ?>">

                <div class="champ">
                    <label for="nouveau_prenom">Nouveau prénom</label>
                    <input type="text" id="nouveau_prenom" name="nouveau_prenom"
                        value="<?= htmlspecialchars($prenom_valeur, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="champ" style="margin-top: 0.75rem;">
                    <label for="nouveau_nom">Nouveau nom</label>
                    <input type="text" id="nouveau_nom" name="nouveau_nom"
                        value="<?= htmlspecialchars($nom_valeur, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="groupe-boutons">
                    <input type="submit" class="btn-principal" value="Modifier">
                    <button type="button" class="btn-secondaire" onclick="window.close();">Fermer</button>
                </div>

            </form>

        </div>
    </div>

</body>

</html>