<?php
// Installation automatique en local : crée la base, les 8 tables et le jeu de test.
// À SUPPRIMER après usage. Refuse de tourner si APP_ENV n'est pas 'dev'.
require_once __DIR__ . '/includes/database.php';
if (APP_ENV !== 'dev') { http_response_code(403); exit('Installation désactivée en production.'); }

$msg = null; $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        $pdo->exec('USE `' . DB_NAME . '`');
        foreach (['sql/jo2028.sql', 'sql/test-data-jo.sql'] as $f) {
            $sql = preg_replace('/^--.*$/m', '', file_get_contents(__DIR__ . '/' . $f));
            foreach (preg_split('/;\s*\n/', $sql) as $stmt) {
                if (trim($stmt) !== '') { $pdo->exec($stmt); }
            }
        }
        $ok = true;
        $msg = 'Installation terminée.';
    } catch (PDOException $e) {
        $msg = 'Erreur : ' . $e->getMessage() . ' (MySQL est-il bien démarré dans XAMPP ?)';
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><title>Installation</title></head>
<body style="font-family:Arial;max-width:600px;margin:40px auto">
<h1>Installation du site JO 2028</h1>
<?php if ($msg): ?><p style="color:<?= $ok ? 'green' : 'red' ?>"><strong><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></strong></p><?php endif; ?>
<?php if ($ok): ?>
    <p><a href="index.php">Ouvrir le site</a> — connexion admin : <code>admin</code> / <code>Admin2028!</code></p>
    <p>Pense ensuite à supprimer le fichier <code>install.php</code>.</p>
<?php else: ?>
    <p>Ce bouton crée la base <code><?= htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8') ?></code> avec les tables et les données de test.<br>Attention : si elle existe déjà, ses données sont effacées.</p>
    <form method="post"><button type="submit" style="padding:10px 20px;font-size:1rem">Installer</button></form>
<?php endif; ?>
</body></html>
