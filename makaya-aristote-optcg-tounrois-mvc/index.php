<?php
// session_start() doit être appelé tout au début, avant le moindre
// affichage HTML, sur TOUTES les pages du site (même celles qui
// n'ont rien à voir avec l'administration) : c'est ce qui permet
// ensuite d'utiliser $_SESSION dans AdminController pour savoir si
// un administrateur est connecté.
session_start();

require_once __DIR__ . '/controllers/TournoiController.php';
require_once __DIR__ . '/controllers/InscriptionController.php';
require_once __DIR__ . '/controllers/AdminController.php';

// ================================================================
// Ce fichier est le ROUTEUR du site (on l'appelle aussi le "front
// controller") : c'est LE SEUL point d'entrée de toutes les pages.
// Une seule et même adresse, index.php, sert à afficher toutes les
// pages du site ; c'est le paramètre ?action=... dans l'URL qui
// indique QUELLE page on souhaite réellement afficher.
//
// Exemples d'URL et de ce qu'elles affichent :
//   index.php                          -> liste des tournois
//   index.php?action=detail&id=3       -> détail du tournoi n°3
//   index.php?action=admin_login       -> formulaire de connexion admin
//
// Le switch ci-dessous se comporte comme une longue suite de
// "si...sinon si..." : il regarde la valeur de $action et exécute
// le bloc "case" qui correspond.
// ================================================================

// $_GET['action'] ?? 'liste' : si le paramètre "action" n'est pas
// présent dans l'URL (par exemple si on affiche juste index.php
// sans rien après), on utilise 'liste' par défaut, qui affiche la
// page d'accueil.
$action = $_GET['action'] ?? 'liste';

switch ($action) {
    // --- Pages publiques ---

    case 'liste':
        // On crée un objet TournoiController, puis on appelle sa
        // méthode liste() dessus, en une seule ligne.
        (new TournoiController())->liste();
        break;

    case 'detail':
        (new TournoiController())->detail();
        break;

    case 'inscription':
        (new InscriptionController())->formulaire();
        break;

    // --- Pages d'administration ---

    case 'admin_login':
        (new AdminController())->login();
        break;

    case 'admin_logout':
        (new AdminController())->logout();
        break;

    case 'admin_dashboard':
        (new AdminController())->dashboard();
        break;

    case 'admin_tournoi_form':
        (new AdminController())->formulaireTournoi();
        break;

    case 'admin_tournoi_supprimer':
        (new AdminController())->supprimerTournoi();
        break;

    case 'admin_inscrits':
        (new AdminController())->inscrits();
        break;

    case 'admin_inscrit_retirer':
        (new AdminController())->retirerInscrit();
        break;

    // Si "action" contient une valeur qu'on ne connaît pas (ou
    // n'existe pas du tout et que le défaut 'liste' n'a pas non
    // plus été trouvé ci-dessus, ce qui n'arrive normalement
    // jamais), on affiche quand même la page d'accueil plutôt
    // qu'une page blanche ou une erreur.
    default:
        (new TournoiController())->liste();
}
