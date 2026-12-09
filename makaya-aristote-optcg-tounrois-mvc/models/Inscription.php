<?php
require_once __DIR__ . '/../config/database.php';

// ================================================================
// Classe Inscription
//
// Cette classe représente la table "inscrire", celle qui fait le
// lien entre un joueur et un tournoi (on dit que c'est une TABLE
// D'ASSOCIATION, car un joueur peut être inscrit à plusieurs
// tournois, et un tournoi peut avoir plusieurs joueurs : c'est une
// relation "plusieurs à plusieurs", notée N,N).
// ================================================================
class Inscription
{
    // ------------------------------------------------------------
    // getByTournoi($idTournoi)
    //
    // Retourne la liste des joueurs inscrits à un tournoi donné,
    // avec leurs informations complètes (pseudo, nom, prénom, mail).
    // ------------------------------------------------------------
    public static function getByTournoi($idTournoi)
    {
        global $pdo;

        // La table "inscrire" ne contient que des identifiants
        // (id_joueur, id_tournoi), pas les informations du joueur
        // lui-même (son pseudo, son nom...). On utilise donc une
        // JOINTURE (JOIN) : elle "assemble" les lignes de la table
        // inscrire avec les lignes correspondantes de la table
        // joueur, en les faisant correspondre sur id_joueur.
        // Résultat : pour chaque inscription à ce tournoi, on
        // récupère directement les informations complètes du
        // joueur concerné, en une seule requête.
        $sql = "SELECT j.id_joueur, j.pseudo_joueur, j.nom_joueur, j.prenom_joueur, j.mail_joueur
                FROM inscrire i
                JOIN joueur j ON j.id_joueur = i.id_joueur
                WHERE i.id_tournoi = :param_id
                ORDER BY j.nom_joueur ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':param_id', $idTournoi, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ------------------------------------------------------------
    // estInscrit($idJoueur, $idTournoi)
    //
    // Répond à la question : "ce joueur est-il déjà inscrit à ce
    // tournoi précis ?". Retourne true ou false.
    //
    // Utilisée pour empêcher un même joueur de s'inscrire deux fois
    // au même tournoi (la table "inscrire" l'empêcherait de toute
    // façon avec sa clé primaire composée, mais cette vérification
    // permet d'afficher un message clair plutôt qu'une erreur SQL).
    // ------------------------------------------------------------
    public static function estInscrit($idJoueur, $idTournoi)
    {
        global $pdo;
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM inscrire WHERE id_joueur = :param_idJoueur AND id_tournoi = :param_idTournoi'
        );
        $stmt->bindParam(':param_idJoueur', $idJoueur, PDO::PARAM_INT);
        $stmt->bindParam(':param_idTournoi', $idTournoi, PDO::PARAM_INT);
        $stmt->execute();

        // fetchColumn() renvoie le résultat de COUNT(*), donc soit
        // 0 (pas encore inscrit), soit 1 (déjà inscrit, puisque la
        // clé primaire composée empêche d'avoir plus d'une ligne
        // pour ce couple joueur/tournoi).
        // "> 0" transforme ce nombre en un booléen (true si > 0,
        // false si égal à 0), plus pratique à utiliser dans un if.
        return $stmt->fetchColumn() > 0;
    }

    // ------------------------------------------------------------
    // add($idJoueur, $idTournoi)
    //
    // Inscrit un joueur à un tournoi : ajoute une ligne dans la
    // table "inscrire" avec ces deux identifiants.
    // ------------------------------------------------------------
    public static function add($idJoueur, $idTournoi)
    {
        global $pdo;
        $stmt = $pdo->prepare(
            'INSERT INTO inscrire (id_joueur, id_tournoi) VALUES (:param_idJoueur, :param_idTournoi)'
        );
        $stmt->bindParam(':param_idJoueur', $idJoueur, PDO::PARAM_INT);
        $stmt->bindParam(':param_idTournoi', $idTournoi, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // ------------------------------------------------------------
    // delete($idJoueur, $idTournoi)
    //
    // Retire un joueur d'un tournoi : supprime la ligne
    // correspondant à ce COUPLE précis (id_joueur, id_tournoi) dans
    // la table "inscrire".
    //
    // Important : on ne supprime PAS le joueur lui-même (la table
    // "joueur" n'est pas concernée), seulement sa participation à
    // CE tournoi. S'il est inscrit à d'autres tournois, ces autres
    // inscriptions restent intactes.
    // ------------------------------------------------------------
    public static function delete($idJoueur, $idTournoi)
    {
        global $pdo;

        // ============================================================
        // À VOUS DE JOUER — Mission "Supprimer un participant"
        //
        // Écrivez ici la requête SQL DELETE qui retire, dans la table
        // inscrire, la ligne correspondant à ce joueur ($idJoueur) et
        // à ce tournoi ($idTournoi).
        //
        // Étapes à suivre (inspirez-vous de la méthode estInscrit()
        // juste au-dessus, qui utilise déjà ces deux mêmes
        // paramètres dans une requête préparée) :
        //
        // 1. Préparer une requête du type :
        //    DELETE FROM inscrire
        //    WHERE id_joueur = :param_idJoueur AND id_tournoi = :param_idTournoi
        //
        // 2. Lier les deux valeurs à leurs marqueurs avec bindParam().
        //
        // 3. Exécuter la requête avec execute() et retourner son
        //    résultat.
        // ============================================================

        // Le WHERE porte sur le COUPLE (joueur, tournoi) : on ne
        // retire le joueur que de CE tournoi, et on ne touche pas
        // à la table "joueur".
        $stmt = $pdo->prepare(
            'DELETE FROM inscrire
             WHERE id_joueur = :param_idJoueur AND id_tournoi = :param_idTournoi'
        );
        $stmt->bindParam(':param_idJoueur', $idJoueur, PDO::PARAM_INT);
        $stmt->bindParam(':param_idTournoi', $idTournoi, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
