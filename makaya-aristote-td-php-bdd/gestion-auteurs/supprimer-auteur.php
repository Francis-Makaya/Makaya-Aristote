<?php
// -------------------------------------------------------
// On active l'affichage des erreurs PHP (utile pour déboguer)
// A retirer quand le site est mis en ligne
// -------------------------------------------------------
error_reporting(E_ALL);
ini_set("display_errors", 1);

// -------------------------------------------------------
// On inclut le fichier qui contient la connexion à la base de données
// -------------------------------------------------------
require_once '../config/database.php';

// -------------------------------------------------------
// RAPPEL : quand utiliser try/catch et quand utiliser if/else ?
//
// - try/catch : pour les erreurs IMPRÉVISIBLES que l'on ne peut pas anticiper
//   Ex : perte de connexion à la base, serveur MySQL éteint, table inexistante...
//   → On l'utilise autour des appels PDO (query, prepare, execute)
//
// - if/else : pour les vérifications que L'ON CONTRÔLE soi-même
//   Ex : est-ce que cet auteur existe déjà ? L'ID est-il valide ?
//   → On l'utilise pour la logique métier
// -------------------------------------------------------

// if/else car on contrôle cette vérification (paramètre présent dans l'URL ou non)
if (!isset($_GET['id_auteur'])) {
    echo "<script>alert('ID de l\'auteur non spécifié.'); window.location.href='afficher-auteurs.php';</script>";
    exit();
}

// (int) garantit que la valeur est bien un entier
$id_auteur = (int) $_GET['id_auteur'];

// if/else car on contrôle cette vérification (un ID doit être supérieur à 0)
if ($id_auteur <= 0) {
    echo "<script>alert('ID invalide.'); window.location.href='afficher-auteurs.php';</script>";
    exit();
}

// try/catch car l'appel PDO peut échouer de façon imprévisible
try {
    $sql_verification = "SELECT COUNT(*) FROM OEUVRE WHERE id_auteur = :param_id";
    $stmt_verification = $db->prepare($sql_verification);
    $stmt_verification->bindParam(':param_id', $id_auteur, PDO::PARAM_INT);
    $stmt_verification->execute();
    $nombre_oeuvres = $stmt_verification->fetchColumn();
} catch (PDOException $e) {
    echo "<script>alert('Erreur base de données : " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "'); window.location.href='afficher-auteurs.php';</script>";
    exit();
}

// if/else car on contrôle cette vérification (l'auteur a-t-il des œuvres associées ?)
if ($nombre_oeuvres > 0) {
    echo "<script>alert('Impossible de supprimer cet auteur : il a encore des œuvres associées.'); window.location.href='afficher-auteurs.php';</script>";
    exit();
}

// try/catch car l'appel PDO peut échouer de façon imprévisible
try {
    $sql_suppression = "DELETE FROM AUTEUR WHERE id_auteur = :param_id";
    $stmt_suppression = $db->prepare($sql_suppression);
    $stmt_suppression->bindParam(':param_id', $id_auteur, PDO::PARAM_INT);
    $stmt_suppression->execute();
} catch (PDOException $e) {
    echo "<script>alert('Erreur base de données : " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "'); window.location.href='afficher-auteurs.php';</script>";
    exit();
}

// Suppression réussie : redirection vers la liste
header('Location: afficher-auteurs.php');
exit();
?>