<?php
// ================================================================
// Ce fichier établit la connexion à la base de données. Il est
// chargé (avec require_once) par tous les Modèles, qui ont besoin
// de cette connexion pour envoyer leurs requêtes SQL.
// ================================================================

// Paramètres de connexion à adapter selon votre environnement.
$host = 'localhost';
$dbname = 'nom_prenom_optcg_mvc';
$user = 'root';
$pass = ''; // Vide sous WAMP Windows / 'root' sous XAMPP Mac

// Le bloc try/catch permet de "capturer" une erreur si elle se
// produit à l'intérieur du try, plutôt que de laisser le site
// planter avec un message d'erreur PHP illisible pour le visiteur.
try {
    // On crée un objet PDO (PHP Data Objects), qui représente la
    // connexion à la base de données. On utilise PDO plutôt que les
    // anciennes fonctions mysqli_*, car PDO permet notamment
    // d'utiliser facilement des requêtes préparées (voir les
    // commentaires dans les fichiers du dossier models/) et
    // fonctionne avec plusieurs types de bases de données, pas
    // seulement MySQL.
    $pdo = new PDO(
        'mysql:host=' . $host . ';dbname=' . $dbname . ';charset=utf8mb4',
        $user,
        $pass
    );

    // Par défaut, si une requête SQL échoue, PDO ne dit presque
    // rien. setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION)
    // change ce comportement : désormais, toute erreur SQL provoque
    // une "exception" (une sorte d'alerte que l'on peut intercepter
    // avec un catch), ce qui facilite grandement la détection des
    // erreurs pendant le développement.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si la connexion échoue (mauvais mot de passe, serveur MySQL
    // éteint...), on arrête le script avec die() et on affiche le
    // message d'erreur retourné par PDO, via $e->getMessage().
    die('Connexion impossible : ' . $e->getMessage());
}
