# JO Los Angeles 2028 – Projet E6 BTS SIO SLAM (PHP / MySQL)

Site de consultation (sports, calendrier, résultats) + espace d'administration CRUD (8 modules), conforme au cahier des charges et aux wireframes.

## Structure
- `index.php`, `sports.php`, `calendrier.php`, `resultats.php` : pages publiques (F1–F5)
- `login.php`, `logout.php` : authentification Bcrypt, CSRF, déconnexion (F6–F8)
- `admin/` : accueil admin + 8 modules (F9–F16). `sports.php` sert de modèle, tous reposent sur `includes/crud.php`
- `includes/` : `database.php` (paramètres PDO), `functions.php` (échappement, validation, requêtes préparées), `session.php` (session, CSRF, accès), `header/footer.php`
- `css/` : `normalize.css`, `styles-computer.css`, `styles-responsive.css` (tablette ≤ 900 px, smartphone ≤ 600 px)
- `sql/` : `jo2028.sql` (8 tables) puis `test-data-jo.sql` (jeu de test)
- `tests/` : PHPUnit

## Installation locale (XAMPP / WAMP / MAMP)
1. Copier le dossier dans `htdocs` (renommer en `jo2028-nom-prenom`).
2. Dans phpMyAdmin : créer la base `nom_prenom_jo2028` (utf8mb4_unicode_ci), importer `sql/jo2028.sql` puis `sql/test-data-jo.sql`.
3. Vérifier `includes/database.php` (hôte, base, utilisateur, mot de passe).
4. Ouvrir http://localhost/jo2028-nom-prenom/
5. Comptes de test : `admin` / `Admin2028!` — `gestionnaire` / `Gestion2028!` (à changer avant mise en ligne).

## Tests unitaires
```
composer install
vendor/bin/phpunit
```
(PHP avec l'extension `pdo_sqlite`.) Joindre une capture du résultat au dossier.

## Déploiement Infinity Free
1. Créer la base MySQL depuis le panneau, importer les deux fichiers SQL via phpMyAdmin.
2. Dans `includes/database.php` : renseigner hôte, nom de base, utilisateur, mot de passe fournis par l'hébergeur et passer `APP_ENV` à `'prod'`.
3. Envoyer les fichiers par FTP (FileZilla) dans `htdocs`. Ne pas envoyer `tests/`, `vendor/`, `composer.*`.
4. Dépôt GitHub : `jo2028-nom-prenom`. Visiter le site régulièrement (désactivation après 1 mois sans visite).

## À remplacer
`img/logo-la28.svg`, `img/anneaux-olympiques.svg`, `img/favicon.svg` sont des images provisoires : les remplacer par les fichiers officiels du dossier `img` fourni (adapter les extensions dans `includes/header.php` / `footer.php` si besoin).
