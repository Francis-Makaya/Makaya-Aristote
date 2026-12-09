<?php
require_once __DIR__ . '/../config/database.php';

// ================================================================
// Classe Admin
//
// Cette classe représente la table "admin". Elle ne contient
// qu'une seule fonction : vérifier qu'un couple login/mot de passe
// est correct, pour autoriser (ou non) la connexion à l'espace
// d'administration.
// ================================================================
class Admin
{
    // ------------------------------------------------------------
    // verifLogin($login, $password)
    //
    // Vérifie si le couple login/mot de passe correspond à un
    // administrateur existant.
    // - Si oui, retourne les informations de cet administrateur.
    // - Si non (login inconnu OU mot de passe incorrect), retourne
    //   false.
    // ------------------------------------------------------------
    public static function verifLogin($login, $password)
    {
        global $pdo;

        // Première étape : on cherche s'il existe un admin avec ce
        // login (peu importe le mot de passe pour l'instant).
        $stmt = $pdo->prepare('SELECT * FROM admin WHERE login_admin = :param_login');
        $stmt->bindParam(':param_login', $login, PDO::PARAM_STR);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        // Deuxième étape : si un admin a été trouvé, on vérifie le
        // mot de passe. ATTENTION : on ne compare JAMAIS
        // $password directement avec $admin['password_admin'],
        // car ce dernier n'est pas le mot de passe "en clair" mais
        // son EMPREINTE (hachage Bcrypt, voir database.sql) : une
        // sorte de "code secret" calculé à partir du mot de passe,
        // qu'il est quasiment impossible de retrouver à l'envers.
        //
        // password_verify() sait recalculer ce même hachage à
        // partir de $password et vérifier s'il correspond à celui
        // stocké en base, SANS jamais avoir besoin de "déchiffrer"
        // ce dernier (ce qui est d'ailleurs impossible).
        //
        // Le "&&" signifie "ET" : les deux conditions doivent être
        // vraies (un admin a été trouvé ET le mot de passe
        // correspond) pour que le if soit vrai.
        if ($admin && password_verify($password, $admin['password_admin'])) {
            return $admin;
        }

        return false;
    }
}
