<?php
require_once __DIR__ . '/../models/Tournoi.php';
require_once __DIR__ . '/../models/Joueur.php';
require_once __DIR__ . '/../models/Inscription.php';

// ================================================================
// Classe InscriptionController
//
// C'est le CONTRÔLEUR qui gère l'inscription d'un joueur à un
// tournoi : c'est la fonctionnalité la plus importante du site,
// car c'est elle qui applique la règle "on ne peut pas s'inscrire
// à un tournoi complet".
// ================================================================
class InscriptionController
{
    // ------------------------------------------------------------
    // formulaire()
    //
    // Cette méthode gère à la fois :
    // - l'AFFICHAGE du formulaire d'inscription (quand la page est
    //   demandée en GET, c'est-à-dire un simple clic sur un lien) ;
    // - le TRAITEMENT du formulaire une fois rempli et envoyé
    //   (quand la page est demandée en POST, c'est-à-dire après un
    //   clic sur le bouton "S'inscrire").
    //
    // C'est un principe très courant en PHP : la même page/méthode
    // sait aussi bien montrer un formulaire vide que réagir à son
    // envoi, en distinguant les deux grâce à
    // $_SERVER['REQUEST_METHOD'] (voir plus bas).
    // ------------------------------------------------------------
    public function formulaire()
    {
        // On récupère l'identifiant du tournoi concerné, transmis
        // dans l'URL (index.php?action=inscription&id_tournoi=3).
        $idTournoi = filter_input(INPUT_GET, 'id_tournoi', FILTER_VALIDATE_INT);
        if (!$idTournoi) {
            header('Location: index.php');
            exit;
        }

        $tournoi = Tournoi::getById($idTournoi);
        if (!$tournoi) {
            header('Location: index.php');
            exit;
        }

        $erreur = '';
        $message = '';

        // ============================================================
        // À VOUS DE JOUER — Mission "S'inscrire à un tournoi"
        //
        // Complétez cette méthode pour permettre à un joueur de
        // s'inscrire à ce tournoi. Voici les étapes à suivre, dans
        // l'ordre :
        //
        // 1. Vérifier si le tournoi est déjà complet
        //    (Tournoi::estComplet($idTournoi)).
        //    → Si oui, placer un message dans $erreur (par exemple
        //      "Ce tournoi est complet, les inscriptions sont
        //      closes.") et NE PAS afficher le formulaire (regardez
        //      comment la vue inscription_form.view.php utilise
        //      $erreur pour choisir quoi afficher).
        //
        // 2. Si le formulaire a été soumis
        //    ($_SERVER['REQUEST_METHOD'] === 'POST') :
        //
        //    a. Récupérer et sécuriser les champs pseudo, nom,
        //       prénom, mail envoyés dans $_POST. Pensez à
        //       htmlspecialchars() pour le texte (voir les exemples
        //       dans AdminController::formulaireTournoi()), et à
        //       filter_var(..., FILTER_VALIDATE_EMAIL) pour le mail.
        //
        //    b. Vérifier que tous les champs sont bien remplis et
        //       que le mail est valide (sinon, message d'erreur).
        //
        //    c. Revérifier que le tournoi n'est pas complet (un
        //       DEUXIÈME contrôle, juste avant l'écriture : le
        //       tournoi a pu se remplir entre l'affichage du
        //       formulaire et sa soumission par quelqu'un d'autre).
        //
        //    d. Vérifier les doublons AVANT toute écriture :
        //       - Chercher si un joueur existe déjà avec ce mail
        //         (Joueur::getByMail()).
        //       - Chercher si un joueur existe déjà avec ce pseudo
        //         (Joueur::getByPseudo()).
        //       - Si un pseudo identique existe mais avec un mail
        //         DIFFÉRENT : c'est un conflit entre deux personnes
        //         différentes → message d'erreur, on n'inscrit
        //         personne.
        //       - Sinon, si le joueur existe déjà (retrouvé par
        //         mail) : réutiliser son id_joueur.
        //       - Sinon : créer un nouveau joueur (Joueur::add()).
        //
        //    e. Vérifier que ce joueur n'est pas déjà inscrit à CE
        //       tournoi (Inscription::estInscrit()).
        //
        //    f. Si tout est bon : enregistrer l'inscription
        //       (Inscription::add()) puis rediriger vers la page de
        //       détail du tournoi avec un message de succès
        //       (index.php?action=detail&id=...&inscription=ok).
        //
        // Astuce : la fiche ressource du Chapitre 5 (section
        // "Exemples de code PHP") vous montre un Contrôleur complet
        // à titre d'exemple, avec la même structure.
        // ============================================================

        // 1. Premier contrôle : tournoi déjà complet ?
        //    $erreur non vide => la vue n'affiche PAS le formulaire.
        if (Tournoi::estComplet($idTournoi)) {
            $erreur = "Ce tournoi est complet, les inscriptions sont closes.";
        }

        // 2. Traitement du formulaire soumis
        if ($erreur === '' && $_SERVER['REQUEST_METHOD'] === 'POST') {

            // a. Récupération et sécurisation des champs
            $pseudo = htmlspecialchars(trim($_POST['pseudo'] ?? ''), ENT_QUOTES, 'UTF-8');
            $nom    = htmlspecialchars(trim($_POST['nom'] ?? ''), ENT_QUOTES, 'UTF-8');
            $prenom = htmlspecialchars(trim($_POST['prenom'] ?? ''), ENT_QUOTES, 'UTF-8');
            $mail   = filter_var(trim($_POST['mail'] ?? ''), FILTER_VALIDATE_EMAIL);

            // b. Tous les champs remplis et mail valide ?
            if ($pseudo === '' || $nom === '' || $prenom === '' || !$mail) {
                $message = "Tous les champs sont obligatoires et le mail doit être valide.";

            // c. Deuxième contrôle, juste avant l'écriture en base
            } elseif (Tournoi::estComplet($idTournoi)) {
                $erreur = "Ce tournoi vient d'être complet, les inscriptions sont closes.";

            } else {
                // d. Gestion des doublons
                $joueurParMail   = Joueur::getByMail($mail);
                $joueurParPseudo = Joueur::getByPseudo($pseudo);
                $idJoueur = null;

                if ($joueurParPseudo && (!$joueurParMail
                        || $joueurParPseudo['id_joueur'] != $joueurParMail['id_joueur'])) {
                    // Pseudo déjà pris par une autre personne (mail différent)
                    $message = "Ce pseudo est déjà utilisé par un autre joueur.";
                } elseif ($joueurParMail) {
                    // Joueur déjà connu : on réutilise son id
                    $idJoueur = $joueurParMail['id_joueur'];
                } else {
                    // Nouveau joueur
                    $idJoueur = Joueur::add($pseudo, $nom, $prenom, $mail);
                }

                if ($idJoueur !== null) {
                    // e. Déjà inscrit à CE tournoi ?
                    if (Inscription::estInscrit($idJoueur, $idTournoi)) {
                        $message = "Vous êtes déjà inscrit à ce tournoi.";
                    } else {
                        // f. Enregistrement puis redirection
                        Inscription::add($idJoueur, $idTournoi);
                        header('Location: index.php?action=detail&id=' . (int) $idTournoi . '&inscription=ok');
                        exit;
                    }
                }
            }
        }

        require __DIR__ . '/../views/inscription_form.view.php';
    }
}
