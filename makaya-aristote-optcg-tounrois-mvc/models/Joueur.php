<?php
require_once __DIR__ . '/../config/database.php';

// ================================================================
// Classe Joueur
//
// Cette classe représente la table "joueur" de la base de données.
// C'est le MODÈLE (le "M" de MVC) : son seul travail est de parler
// à la base de données. Elle ne fait AUCUN affichage (pas de HTML)
// et ne prend AUCUNE décision métier compliquée : elle se contente
// de fournir des fonctions simples que le Contrôleur viendra
// utiliser (chercher un joueur, en créer un...).
// ================================================================
class Joueur
{
    // ------------------------------------------------------------
    // getByMail($mail)
    //
    // Recherche un joueur à partir de son adresse mail.
    // - Si un joueur existe avec ce mail, la fonction retourne ses
    //   informations sous forme de tableau associatif, par exemple :
    //   ['id_joueur' => 3, 'pseudo_joueur' => 'Zoro'...]
    // - Si aucun joueur ne correspond, la fonction retourne null.
    //
    // Cette fonction sert notamment à savoir si un joueur qui
    // s'inscrit à un tournoi existe déjà (pour ne pas le créer
    // une deuxième fois : voir InscriptionController).
    // ------------------------------------------------------------
    public static function getByMail($mail)
    {
        global $pdo;

        // On prépare la requête SQL. Le ":param_mail" est un "marqueur" :
        // c'est un espace réservé qui sera remplacé juste après par
        // la vraie valeur, de façon sécurisée (voir bindParam plus
        // bas). On appelle cela une REQUÊTE PRÉPARÉE.
        $stmt = $pdo->prepare('SELECT * FROM joueur WHERE mail_joueur = :param_mail');

        // bindParam() vient remplacer le marqueur ":param_mail" par la
        // valeur de la variable $mail. L'intérêt, par rapport à
        // écrire directement "WHERE mail_joueur = '$mail'" dans le
        // SQL, est que PDO traite TOUJOURS $mail comme une simple
        // donnée, jamais comme du code SQL. Cela protège contre les
        // injections SQL, une attaque où un utilisateur malveillant
        // écrirait du code SQL dans un champ de formulaire pour
        // manipuler la base de données.
        $stmt->bindParam(':param_mail', $mail, PDO::PARAM_STR);

        // execute() lance réellement la requête vers la base.
        $stmt->execute();

        // fetch() récupère UNE seule ligne de résultat (puisqu'un
        // mail est unique, il y a au maximum un joueur qui
        // correspond). PDO::FETCH_ASSOC signifie qu'on veut recevoir
        // un tableau associatif (avec les noms de colonnes comme
        // clés), plutôt qu'un tableau numéroté.
        $joueur = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si fetch() n'a rien trouvé, elle retourne "false". On
        // préfère retourner "null" dans ce cas (plus clair à tester
        // ensuite avec if ($joueur) ou if (!$joueur)).
        // Le "?:" est un raccourci d'écriture pour :
        //   if ($joueur) { return $joueur; } else { return null; }
        return $joueur ?: null;
    }

    // ------------------------------------------------------------
    // getByPseudo($pseudo)
    //
    // Exactement le même principe que getByMail(), mais on
    // recherche cette fois par pseudo plutôt que par mail.
    // ------------------------------------------------------------
    public static function getByPseudo($pseudo)
    {
        global $pdo;
        $stmt = $pdo->prepare('SELECT * FROM joueur WHERE pseudo_joueur = :param_pseudo');
        $stmt->bindParam(':param_pseudo', $pseudo, PDO::PARAM_STR);
        $stmt->execute();
        $joueur = $stmt->fetch(PDO::FETCH_ASSOC);
        return $joueur ?: null;
    }

    // ------------------------------------------------------------
    // add($pseudo, $nom, $prenom, $mail)
    //
    // Crée un nouveau joueur dans la table "joueur" et retourne
    // l'identifiant (id_joueur) qui vient d'être généré automati-
    // quement par la base de données (grâce à AUTO_INCREMENT).
    //
    // Cette fonction est appelée uniquement quand on a déjà vérifié
    // qu'aucun joueur n'existe avec ce mail ET ce pseudo (sinon on
    // aurait une erreur, car mail_joueur et pseudo_joueur sont
    // déclarés UNIQUE dans la base de données : voir database.sql).
    // ------------------------------------------------------------
    public static function add($pseudo, $nom, $prenom, $mail)
    {
        global $pdo;

        // Ici, les 4 valeurs viennent directement d'un formulaire
        // rempli par un visiteur : n'importe qui peut taper
        // n'importe quoi dedans. On utilise donc, comme toujours
        // dès qu'une valeur externe entre dans une requête SQL, une
        // requête préparée avec un marqueur par valeur à insérer.
        $stmt = $pdo->prepare(
            'INSERT INTO joueur (pseudo_joueur, nom_joueur, prenom_joueur, mail_joueur)
             VALUES (:param_pseudo, :param_nom, :param_prenom, :param_mail)'
        );
        $stmt->bindParam(':param_pseudo', $pseudo, PDO::PARAM_STR);
        $stmt->bindParam(':param_nom', $nom, PDO::PARAM_STR);
        $stmt->bindParam(':param_prenom', $prenom, PDO::PARAM_STR);
        $stmt->bindParam(':param_mail', $mail, PDO::PARAM_STR);
        $stmt->execute();

        // lastInsertId() retourne l'identifiant (id_joueur) que
        // MySQL vient d'attribuer automatiquement à la ligne
        // insérée juste au-dessus. C'est ainsi que le Contrôleur
        // saura QUEL joueur vient d'être créé, pour ensuite
        // l'inscrire à un tournoi.
        return $pdo->lastInsertId();
    }
}
