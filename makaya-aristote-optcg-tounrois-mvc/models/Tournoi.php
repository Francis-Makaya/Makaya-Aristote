<?php
require_once __DIR__ . '/../config/database.php';

// ================================================================
// Classe Tournoi
//
// Cette classe représente la table "tournoi". Comme pour Joueur,
// c'est un MODÈLE : uniquement des fonctions qui lisent ou écrivent
// dans la base de données, aucun HTML, aucune décision complexe.
// ================================================================
class Tournoi
{
    // ------------------------------------------------------------
    // getAll()
    //
    // Retourne la liste de TOUS les tournois, triés par date
    // (du plus proche au plus lointain), avec en plus, pour chacun,
    // le nombre de joueurs déjà inscrits (nb_inscrits).
    //
    // Utilisée pour afficher la page d'accueil et le tableau de
    // bord de l'admin.
    // ------------------------------------------------------------
    public static function getAll()
    {
        global $pdo;

        // La partie entre parenthèses "(SELECT COUNT(*) ...)" est
        // une SOUS-REQUÊTE : pour chaque tournoi (t), on va compter
        // combien de lignes existent dans la table "inscrire" pour
        // ce tournoi. On obtient ainsi directement le nombre
        // d'inscrits, sans avoir à faire une deuxième requête par
        // tournoi.
        // Ici, aucune valeur ne vient de l'utilisateur (pas de
        // $_GET, $_POST...) : une requête préparée n'est donc pas
        // nécessaire, un simple $pdo->query() suffit.
        $sql = "SELECT t.*,
                       (SELECT COUNT(*) FROM inscrire i WHERE i.id_tournoi = t.id_tournoi) AS nb_inscrits
                FROM tournoi t
                ORDER BY t.date_tournoi ASC";
        $stmt = $pdo->query($sql);

        // fetchAll() récupère TOUTES les lignes de résultat (alors
        // que fetch(), utilisé ailleurs, n'en récupère qu'une
        // seule). On obtient donc un tableau de tournois.
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ------------------------------------------------------------
    // getById($id)
    //
    // Retourne les informations d'UN SEUL tournoi, celui dont
    // l'identifiant est $id. Retourne null si aucun tournoi ne
    // correspond à cet identifiant.
    // ------------------------------------------------------------
    public static function getById($id)
    {
        global $pdo;

        // $id peut venir d'une URL (?id=3) tapée ou modifiée par
        // n'importe qui : même s'il s'agit "juste" d'un nombre, on
        // utilise quand même une requête préparée par réflexe et
        // par sécurité (c'est une bonne habitude à prendre dès
        // qu'une valeur vient de l'extérieur du programme).
        $stmt = $pdo->prepare('SELECT * FROM tournoi WHERE id_tournoi = :param_id');
        $stmt->bindParam(':param_id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $tournoi = $stmt->fetch(PDO::FETCH_ASSOC);
        return $tournoi ?: null;
    }

    // ------------------------------------------------------------
    // getNbInscrits($idTournoi)
    //
    // Compte simplement le nombre de joueurs inscrits à un tournoi
    // donné, en comptant les lignes de la table "inscrire" qui
    // concernent ce tournoi.
    // ------------------------------------------------------------
    public static function getNbInscrits($idTournoi)
    {
        global $pdo;
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM inscrire WHERE id_tournoi = :param_id');
        $stmt->bindParam(':param_id', $idTournoi, PDO::PARAM_INT);
        $stmt->execute();

        // fetchColumn() retourne directement la valeur d'une seule
        // colonne (ici, le résultat de COUNT(*)), plutôt qu'un
        // tableau complet comme fetch(). On force le résultat en
        // entier avec (int) car COUNT() renvoie parfois une chaîne
        // de caractères selon la configuration de PHP/PDO.
        return (int) $stmt->fetchColumn();
    }

    // ------------------------------------------------------------
    // estComplet($idTournoi)
    //
    // LA fonction la plus importante du site : elle répond à la
    // question "ce tournoi a-t-il atteint son nombre maximum de
    // places ?" en comparant le nombre d'inscrits au nombre de
    // places maximum (nb_places_max).
    //
    // Elle est utilisée à deux endroits bien distincts, et c'est
    // important de comprendre pourquoi :
    // 1. Dans la VUE, pour savoir s'il faut afficher ou non le
    //    bouton "S'inscrire" (juste un confort d'affichage).
    // 2. Dans le CONTRÔLEUR (InscriptionController), juste avant
    //    d'enregistrer une nouvelle inscription en base : c'est ce
    //    deuxième contrôle qui empêche VRAIMENT de dépasser la
    //    limite de places, car un bouton masqué dans le HTML peut
    //    toujours être contourné par quelqu'un qui envoie une
    //    requête directement (avec un outil comme Postman, ou en
    //    modifiant le code source de la page).
    // ------------------------------------------------------------
    public static function estComplet($idTournoi)
    {
        $tournoi = self::getById($idTournoi);

        // Si le tournoi n'existe même pas (par exemple un id
        // invalide), on considère par sécurité qu'il est "complet"
        // pour empêcher toute inscription dessus.
        if (!$tournoi) {
            return true;
        }

        $nbInscrits = self::getNbInscrits($idTournoi);

        // >= et non pas > : si nb_inscrits est EXACTEMENT égal à
        // nb_places_max, le tournoi est déjà complet (toutes les
        // places sont prises, il n'en reste aucune).
        return $nbInscrits >= (int) $tournoi['nb_places_max'];
    }

    // ------------------------------------------------------------
    // add($nom, $date, $nbPlacesMax, $adresse, $cp, $ville)
    //
    // Crée un nouveau tournoi dans la base de données et retourne
    // son identifiant. Utilisée par l'administrateur (formulaire
    // "Ajouter un tournoi").
    // ------------------------------------------------------------
    public static function add($nom, $date, $nbPlacesMax, $adresse, $cp, $ville)
    {
        global $pdo;

        // Toutes ces valeurs viennent du formulaire rempli par
        // l'admin : requête préparée avec un marqueur par champ,
        // puis bindParam() pour chacun, en précisant bien le type
        // attendu (PDO::PARAM_STR pour du texte, PDO::PARAM_INT
        // pour un nombre entier).
        $stmt = $pdo->prepare(
            'INSERT INTO tournoi (nom_tournoi, date_tournoi, nb_places_max, adresse_tournoi, cp_tournoi, ville_tournoi)
             VALUES (:param_nom, :param_date, :param_nbPlaces, :param_adresse, :param_cp, :param_ville)'
        );
        $stmt->bindParam(':param_nom', $nom, PDO::PARAM_STR);
        $stmt->bindParam(':param_date', $date, PDO::PARAM_STR);
        $stmt->bindParam(':param_nbPlaces', $nbPlacesMax, PDO::PARAM_INT);
        $stmt->bindParam(':param_adresse', $adresse, PDO::PARAM_STR);
        $stmt->bindParam(':param_cp', $cp, PDO::PARAM_STR);
        $stmt->bindParam(':param_ville', $ville, PDO::PARAM_STR);
        $stmt->execute();
        return $pdo->lastInsertId();
    }

    // ------------------------------------------------------------
    // update($id, $nom, $date, $nbPlacesMax, $adresse, $cp, $ville)
    //
    // Modifie un tournoi déjà existant (celui dont l'identifiant
    // est $id) avec de nouvelles valeurs. Utilisée par l'admin
    // (formulaire "Modifier le tournoi").
    // ------------------------------------------------------------
    public static function update($id, $nom, $date, $nbPlacesMax, $adresse, $cp, $ville)
    {
        global $pdo;

        // ============================================================
        // À VOUS DE JOUER — Mission "Modifier un tournoi"
        //
        // Écrivez ici la requête SQL UPDATE qui modifie le tournoi
        // d'identifiant $id, avec les nouvelles valeurs reçues en
        // paramètres (nom, date, nb_places_max, adresse, cp, ville).
        //
        // Étapes à suivre (inspirez-vous de la méthode add() juste
        // au-dessus, qui utilise déjà une requête préparée avec les
        // mêmes paramètres) :
        //
        // 1. Préparer une requête du type :
        //    UPDATE tournoi
        //    SET nom_tournoi = :param_nom, date_tournoi = :param_date, ...
        //    WHERE id_tournoi = :param_id
        //    (avec $pdo->prepare(...))
        //
        // 2. Lier chaque valeur à son marqueur avec bindParam(),
        //    sans oublier :param_id pour la clause WHERE (sinon MySQL ne
        //    saura pas QUEL tournoi modifier !).
        //
        // 3. Exécuter la requête avec execute() et retourner son
        //    résultat.
        // ============================================================

        // Requête préparée : un marqueur par valeur, y compris
        // :param_id dans le WHERE (sans lui, TOUS les tournois
        // seraient modifiés).
        $stmt = $pdo->prepare(
            'UPDATE tournoi
             SET nom_tournoi = :param_nom,
                 date_tournoi = :param_date,
                 nb_places_max = :param_nbPlaces,
                 adresse_tournoi = :param_adresse,
                 cp_tournoi = :param_cp,
                 ville_tournoi = :param_ville
             WHERE id_tournoi = :param_id'
        );
        $stmt->bindParam(':param_nom', $nom, PDO::PARAM_STR);
        $stmt->bindParam(':param_date', $date, PDO::PARAM_STR);
        $stmt->bindParam(':param_nbPlaces', $nbPlacesMax, PDO::PARAM_INT);
        $stmt->bindParam(':param_adresse', $adresse, PDO::PARAM_STR);
        $stmt->bindParam(':param_cp', $cp, PDO::PARAM_STR);
        $stmt->bindParam(':param_ville', $ville, PDO::PARAM_STR);
        $stmt->bindParam(':param_id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // ------------------------------------------------------------
    // delete($id)
    //
    // Supprime définitivement un tournoi de la base de données,
    // ainsi que toutes les inscriptions qui lui étaient liées.
    // ------------------------------------------------------------
    public static function delete($id)
    {
        global $pdo;

        // Attention à l'ordre : la table "inscrire" a une clé
        // étrangère (FOREIGN KEY) vers "tournoi". Si on essayait de
        // supprimer le tournoi AVANT ses inscriptions, MySQL
        // refuserait (un tournoi ne peut pas être supprimé tant que
        // des inscriptions y font encore référence). On supprime
        // donc d'abord les inscriptions liées à ce tournoi...
        $stmt = $pdo->prepare('DELETE FROM inscrire WHERE id_tournoi = :param_id');
        $stmt->bindParam(':param_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // ...puis seulement ensuite le tournoi lui-même.
        $stmt = $pdo->prepare('DELETE FROM tournoi WHERE id_tournoi = :param_id');
        $stmt->bindParam(':param_id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
