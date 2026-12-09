<?php
require_once __DIR__ . '/../models/Tournoi.php';
require_once __DIR__ . '/../models/Inscription.php';

// ================================================================
// Classe TournoiController
//
// C'est le CONTRÔLEUR (le "C" de MVC) qui gère tout ce qui
// concerne l'affichage des tournois côté public (liste et détail).
// Un Contrôleur fait le lien entre le Modèle (qui parle à la base
// de données) et la Vue (qui génère le HTML) : il ne fait ni l'un
// ni l'autre lui-même, il coordonne les deux.
// ================================================================
class TournoiController
{
    // ------------------------------------------------------------
    // liste()
    //
    // Affiche la page d'accueil : la liste de tous les tournois.
    // ------------------------------------------------------------
    public function liste()
    {
        // 1. On demande au Modèle la liste des tournois.
        $tournois = Tournoi::getAll();

        // 2. On charge la Vue, qui pourra utiliser la variable
        //    $tournois pour générer le tableau HTML. C'est
        //    require qui "donne" cette variable à la vue : tout ce
        //    qui est défini juste au-dessus dans cette méthode est
        //    accessible dans le fichier chargé par require.
        require __DIR__ . '/../views/accueil.view.php';
    }

    // ------------------------------------------------------------
    // detail()
    //
    // Affiche la page de détail d'UN tournoi précis : ses
    // informations et la liste de ses inscrits.
    // ------------------------------------------------------------
    public function detail()
    {
        // filter_input() va chercher la valeur "id" dans $_GET
        // (donc dans l'URL, par exemple ?id=3) ET vérifie en même
        // temps qu'il s'agit bien d'un nombre entier valide, grâce
        // à FILTER_VALIDATE_INT. Si "id" n'existe pas dans l'URL,
        // ou si ce n'est pas un nombre entier, la fonction renvoie
        // false.
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        // Si $id est invalide (false, ou 0), on renvoie l'utilisa-
        // teur vers la page d'accueil plutôt que de continuer avec
        // une valeur inexploitable.
        // header('Location: ...') envoie une redirection au
        // navigateur : ce n'est pas la page demandée qui s'affiche,
        // mais celle indiquée entre guillemets.
        // exit; arrête immédiatement l'exécution du script : c'est
        // indispensable après un header('Location: ...'), sinon le
        // reste du code continuerait à s'exécuter inutilement.
        if (!$id) {
            header('Location: index.php');
            exit;
        }

        // On demande au Modèle le tournoi correspondant à cet id.
        $tournoi = Tournoi::getById($id);

        // Si aucun tournoi ne correspond à cet id (par exemple,
        // quelqu'un a tapé une URL avec un id qui n'existe pas),
        // getById() a renvoyé null : on redirige, comme au-dessus.
        if (!$tournoi) {
            header('Location: index.php');
            exit;
        }

        // On récupère la liste des joueurs inscrits à ce tournoi...
        $inscrits = Inscription::getByTournoi($id);

        // ...et on en déduit le nombre d'inscrits en comptant les
        // éléments du tableau $inscrits (count() donne la taille
        // d'un tableau).
        $nbInscrits = count($inscrits);

        // On calcule si le tournoi est complet, pour que la Vue
        // sache si elle doit afficher le bouton "S'inscrire" ou
        // non. Ce test est ici juste pour l'AFFICHAGE : le vrai
        // contrôle de sécurité est refait dans
        // InscriptionController avant l'inscription elle-même.
        $complet = $nbInscrits >= (int) $tournoi['nb_places_max'];

        require __DIR__ . '/../views/tournoi_detail.view.php';
    }
}
