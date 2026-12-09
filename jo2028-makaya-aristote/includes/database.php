<?php
// Paramètres de connexion : à adapter à l'hébergeur (Infinity Free : hôte sqlXXX.infinityfree.com, nom, utilisateur, mot de passe).
const APP_ENV = 'dev';            // 'dev' en local, 'prod' en ligne
const DB_HOST = 'localhost';
const DB_NAME = 'nom_prenom_jo2028';
const DB_USER = 'root';
const DB_PASS = '';

error_reporting(E_ALL);
ini_set('display_errors', APP_ENV === 'dev' ? '1' : '0'); // erreurs PHP visibles uniquement en développement
ini_set('log_errors', '1');

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Connexion BD : ' . $e->getMessage());
            http_response_code(500);
            exit('Service momentanément indisponible. Veuillez réessayer plus tard.');
        }
    }
    return $pdo;
}
