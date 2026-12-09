<?php
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/Tournoi.php';
require_once __DIR__ . '/../models/Inscription.php';

// ================================================================
// Classe AdminController
//
// Ce CONTRÔLEUR gère tout l'espace d'administration : connexion,
// tableau de bord, ajout/modification/suppression d'un tournoi, et
// gestion des inscrits (les retirer d'un tournoi).
// ================================================================
class AdminController
{
    // ------------------------------------------------------------
    // verifierConnexion()
    //
    // Fonction "privée" (private : elle ne peut être appelée que
    // depuis l'intérieur de cette classe, pas depuis l'extérieur)
    // qui vérifie qu'un administrateur est bien connecté.
    //
    // Elle est appelée en tout début de CHAQUE méthode réservée à
    // l'administration (dashboard, formulaireTournoi...) : c'est ce
    // qui empêche un visiteur non connecté d'accéder directement à
    // une page d'administration en tapant son URL à la main.
    // ------------------------------------------------------------
    private function verifierConnexion()
    {
        // $_SESSION est un tableau spécial qui permet de conserver
        // des informations tout au long de la navigation d'un
        // visiteur sur le site (contrairement à une variable PHP
        // classique, qui est oubliée entre deux pages). On y stocke
        // ici, au moment de la connexion (voir login() plus bas),
        // l'identifiant de l'administrateur connecté.
        //
        // isset() vérifie qu'une variable existe (et n'est pas
        // null) : si 'admin_id' n'existe pas dans $_SESSION, cela
        // signifie que personne n'est connecté.
        if (!isset($_SESSION['admin_id'])) {
            header('Location: index.php?action=admin_login');
            exit;
        }
    }

    // ------------------------------------------------------------
    // login()
    //
    // Affiche le formulaire de connexion et traite sa soumission.
    // ------------------------------------------------------------
    public function login()
    {
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // On échappe le login par précaution avec
            // htmlspecialchars() (même principe que pour le
            // formulaire d'inscription public : voir
            // InscriptionController). Le mot de passe, lui, n'est
            // jamais échappé ni ré-affiché : il ne sert qu'à un
            // calcul de vérification (password_verify), donc ce
            // traitement n'est pas nécessaire pour ce champ.
            $login = htmlspecialchars($_POST['login'] ?? '', ENT_QUOTES, 'UTF-8');
            $password = $_POST['password'] ?? '';

            // On demande au Modèle Admin de vérifier ce couple
            // login/mot de passe.
            $admin = Admin::verifLogin($login, $password);

            if ($admin) {
                // Connexion réussie : on enregistre dans la session
                // l'identifiant et le login de l'administrateur.
                // Cela permettra à verifierConnexion() de savoir,
                // sur toutes les pages suivantes, que cette personne
                // est bien connectée.
                // On ne stocke JAMAIS le mot de passe en session,
                // même haché : il n'y a aucune raison de le
                // conserver une fois la connexion validée.
                $_SESSION['admin_id'] = $admin['id_admin'];
                $_SESSION['admin_login'] = $admin['login_admin'];
                header('Location: index.php?action=admin_dashboard');
                exit;
            }

            $erreur = 'Identifiants incorrects.';
        }

        require __DIR__ . '/../views/admin_login.view.php';
    }

    // ------------------------------------------------------------
    // logout()
    //
    // Déconnecte l'administrateur en vidant sa session.
    // ------------------------------------------------------------
    public function logout()
    {
        // session_unset() efface toutes les variables de la
        // session en cours (admin_id, admin_login...).
        session_unset();

        // session_destroy() détruit complètement la session côté
        // serveur. Après ces deux appels, isset($_SESSION['admin_id'])
        // renverra à nouveau false : verifierConnexion() redirigera
        // donc vers la page de connexion si on essaie d'accéder à
        // une page d'administration.
        session_destroy();
        header('Location: index.php');
        exit;
    }

    // ------------------------------------------------------------
    // dashboard()
    //
    // Affiche le tableau de bord de l'admin : la liste de tous les
    // tournois, avec les actions possibles (modifier, supprimer,
    // voir les inscrits).
    // ------------------------------------------------------------
    public function dashboard()
    {
        $this->verifierConnexion();
        $tournois = Tournoi::getAll();
        require __DIR__ . '/../views/admin_dashboard.view.php';
    }

    // ------------------------------------------------------------
    // formulaireTournoi()
    //
    // Gère à la fois l'AJOUT et la MODIFICATION d'un tournoi, avec
    // le même formulaire (vue admin_tournoi_form.view.php) :
    // - Si un "id" est présent dans l'URL (?id=3), on est en train
    //   de MODIFIER le tournoi n°3 : le formulaire sera pré-rempli
    //   avec ses informations actuelles.
    // - S'il n'y a pas d'"id", on est en train de créer un NOUVEAU
    //   tournoi : le formulaire est vide.
    // ------------------------------------------------------------
    public function formulaireTournoi()
    {
        $this->verifierConnexion();

        // $tournoi restera à "null" si on est en train d'AJOUTER un
        // tournoi (pas de $id dans l'URL). Il contiendra les
        // informations du tournoi si on est en train de le MODIFIER.
        $tournoi = null;
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $tournoi = Tournoi::getById($id);
        }

        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Comme pour le formulaire d'inscription public, toute
            // valeur saisie est échappée avec htmlspecialchars()
            // avant d'être utilisée, même ici côté admin : un compte
            // admin piraté, ou simplement une erreur de saisie, ne
            // doit pas pouvoir injecter du HTML/JavaScript indésirable
            // dans le site.
            $nom = htmlspecialchars($_POST['nom'] ?? '', ENT_QUOTES, 'UTF-8');
            $date = htmlspecialchars($_POST['date'] ?? '', ENT_QUOTES, 'UTF-8');
            $adresse = htmlspecialchars($_POST['adresse'] ?? '', ENT_QUOTES, 'UTF-8');
            $cp = htmlspecialchars($_POST['cp'] ?? '', ENT_QUOTES, 'UTF-8');
            $ville = htmlspecialchars($_POST['ville'] ?? '', ENT_QUOTES, 'UTF-8');

            // filter_var(..., FILTER_VALIDATE_INT) vérifie que la
            // valeur saisie est bien un nombre entier valide.
            $nbPlaces = filter_var($_POST['nb_places'] ?? '', FILTER_VALIDATE_INT);

            // On récupère aussi un éventuel "id_tournoi" caché dans
            // le formulaire (voir admin_tournoi_form.view.php) :
            // c'est ainsi qu'on saura, une fois le formulaire
            // envoyé, s'il s'agissait d'une MODIFICATION (id_tournoi
            // présent) ou d'un AJOUT (id_tournoi absent).
            $idPost = filter_input(INPUT_POST, 'id_tournoi', FILTER_VALIDATE_INT);

            if (empty($nom) || empty($date) || empty($adresse) || empty($cp) || empty($ville)
                || $nbPlaces === false || $nbPlaces <= 0) {
                $message = 'Veuillez remplir tous les champs correctement.';
            } else {
                if ($idPost) {
                    // Un id_tournoi était présent : on MODIFIE le
                    // tournoi existant.
                    Tournoi::update($idPost, $nom, $date, $nbPlaces, $adresse, $cp, $ville);
                } else {
                    // Pas d'id_tournoi : on CRÉE un nouveau tournoi.
                    Tournoi::add($nom, $date, $nbPlaces, $adresse, $cp, $ville);
                }
                header('Location: index.php?action=admin_dashboard');
                exit;
            }
        }

        require __DIR__ . '/../views/admin_tournoi_form.view.php';
    }

    // ------------------------------------------------------------
    // supprimerTournoi()
    //
    // Supprime un tournoi (appelée par le bouton "Supprimer" du
    // tableau de bord admin).
    // ------------------------------------------------------------
    public function supprimerTournoi()
    {
        $this->verifierConnexion();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            Tournoi::delete($id);
        }
        header('Location: index.php?action=admin_dashboard');
        exit;
    }

    // ------------------------------------------------------------
    // inscrits()
    //
    // Affiche la liste des joueurs inscrits à un tournoi donné,
    // avec la possibilité de les retirer un par un.
    // ------------------------------------------------------------
    public function inscrits()
    {
        $this->verifierConnexion();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: index.php?action=admin_dashboard');
            exit;
        }
        $tournoi = Tournoi::getById($id);
        if (!$tournoi) {
            header('Location: index.php?action=admin_dashboard');
            exit;
        }
        $inscrits = Inscription::getByTournoi($id);
        require __DIR__ . '/../views/admin_inscrits.view.php';
    }

    // ------------------------------------------------------------
    // retirerInscrit()
    //
    // Retire un joueur précis d'un tournoi précis (appelée par le
    // bouton "Retirer" de la page des inscrits).
    // ------------------------------------------------------------
    public function retirerInscrit()
    {
        $this->verifierConnexion();
        $idJoueur = filter_input(INPUT_POST, 'id_joueur', FILTER_VALIDATE_INT);
        $idTournoi = filter_input(INPUT_POST, 'id_tournoi', FILTER_VALIDATE_INT);

        // On ne fait l'appel que si les deux identifiants sont
        // valides (le "&&" signifie "ET").
        if ($idJoueur && $idTournoi) {
            Inscription::delete($idJoueur, $idTournoi);
        }

        // On revient sur la page des inscrits de CE tournoi (et non
        // sur le tableau de bord général), pour que l'admin voie
        // immédiatement le résultat de son action.
        header('Location: index.php?action=admin_inscrits&id=' . $idTournoi);
        exit;
    }
}
