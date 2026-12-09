# OPTCG Tournois — Site MVC (version professeur / corrigé)

Application de gestion des inscriptions à des tournois One Piece TCG,
développée en PHP avec une architecture Modèle-Vue-Contrôleur.
Cette version est **complète et fonctionnelle**.

## Installation

1. Démarrez MAMP / XAMPP / LAMP.
2. Importez `database.sql` dans phpMyAdmin (ou en ligne de commande :
   `mysql -u root < database.sql`). Cela crée la base
   `nom_prenom_optcg_mvc` avec ses 4 tables et des données de test.
3. Placez ce dossier dans `htdocs` (ou `www`).
4. Si besoin, adaptez les identifiants de connexion dans
   `config/database.php`.
5. Ouvrez `http://localhost/optcg-prof/` dans votre navigateur.

## Compte administrateur de test

- Login : `admin`
- Mot de passe : `admin123`

## Arborescence

```
optcg-prof/
├── config/
│   └── database.php          # Connexion PDO
├── models/
│   ├── Tournoi.php            # dont estComplet() : règle du blocage
│   ├── Joueur.php
│   ├── Inscription.php        # table d'association joueur <-> tournoi
│   └── Admin.php
├── controllers/
│   ├── TournoiController.php
│   ├── InscriptionController.php
│   └── AdminController.php
├── views/
│   ├── partials/               # en-tête / pied de page communs
│   └── *.view.php
├── assets/
│   └── style.css
├── database.sql
└── index.php                   # routeur (point d'entrée unique)
```

## Fonctionnement du blocage des inscriptions

La règle "un tournoi complet n'accepte plus d'inscriptions" est
centralisée dans `Tournoi::estComplet()`. Elle est appliquée à
**deux endroits distincts** dans `InscriptionController::formulaire()` :

1. À l'ouverture du formulaire (empêche d'accéder à un formulaire
   pour un tournoi déjà complet).
2. Juste avant l'écriture en base, après validation du formulaire
   (empêche qu'une inscription concurrente fasse dépasser la limite
   entre le moment où l'utilisateur a ouvert le formulaire et celui
   où il l'a validé).

C'est ce **second contrôle, côté serveur, juste avant l'écriture**,
qui garantit réellement la règle — masquer le bouton "S'inscrire"
côté vue n'est qu'un confort d'affichage, pas une sécurité.

## Version étudiants

Une version "trouée" de ce même projet (`optcg-etudiant`) est fournie
séparément : les étudiants y retrouvent l'intégralité de ce code et de
ses commentaires pédagogiques, à l'exception de 3 méthodes qu'ils
doivent écrire eux-mêmes :

- `InscriptionController::formulaire()` — la logique complète de
  blocage et d'inscription
- `Tournoi::update()` — la requête de modification d'un tournoi
- `Inscription::delete()` — la requête de suppression d'un participant

Ce présent dossier (`optcg-prof`) sert de corrigé.
