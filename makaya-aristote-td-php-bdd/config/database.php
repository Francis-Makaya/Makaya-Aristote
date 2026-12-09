<?php
// -------------------------------------------------------
// Paramètres de connexion à la base de données
// Modifier ces 4 valeurs selon votre configuration MAMP
// -------------------------------------------------------
$servername = "localhost";               // Adresse du serveur MySQL (toujours localhost en local)
$username   = "root";                    // Nom d'utilisateur (toujours root sur MAMP)
$password   = "root";                    // Mot de passe (root sur MAMP, vide "" sur XAMPP)
$dbname     = "nom_prenom_mangaworldo";  // Nom de la base de données à utiliser

// -------------------------------------------------------
// On active l'affichage des erreurs PHP (utile pour déboguer)
// A retirer quand le site est mis en ligne
// -------------------------------------------------------
error_reporting(E_ALL);
ini_set("display_errors", 1);

// -------------------------------------------------------
// Connexion à la base de données avec PDO
//
// PDO (PHP Data Objects) est la façon moderne de se connecter
// à une base de données en PHP. Elle protège notamment contre
// les injections SQL grâce aux requêtes préparées.
//
// try/catch car la connexion peut échouer de façon imprévisible
// (mauvais mot de passe, serveur MySQL éteint, base inexistante...)
// -------------------------------------------------------
try {

    // On crée la connexion PDO en lui passant 3 informations :
    // 1. Le type de base (mysql), l'adresse du serveur et le nom de la base
    // 2. Le nom d'utilisateur
    // 3. Le mot de passe
    $db = new PDO(
        "mysql:host=$servername;dbname=$dbname",
        $username,
        $password
    );

    // Cette ligne demande à PDO de signaler les erreurs SQL
    // sous forme d'exceptions (attrapables avec try/catch)
    // Sans elle, les erreurs SQL passeraient silencieusement inaperçues
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    // Si la connexion échoue, on affiche le message d'erreur
    // et on arrête l'exécution du script avec die()
    die("Erreur de connexion : " . $e->getMessage());
}
?>
