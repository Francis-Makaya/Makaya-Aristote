<?php
<?php
/**
 * afficher-oeuvres.php
 * Affiche la liste des œuvres présentes dans la base de données "Mangaworldo".
 * Adapter les paramètres de connexion et les noms de colonnes à votre schéma réel.
 */

// --- Paramètres de connexion à la base de données ---
$host = "localhost";
$dbname = "mangaworldo";
$user = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// --- Récupération des œuvres (avec le nom de l'auteur associé) ---
$sql = "SELECT o.id, o.titre, o.genre, o.annee, a.nom AS auteur_nom
        FROM oeuvres o
        LEFT JOIN auteurs a ON o.auteur_id = a.id
        ORDER BY o.titre ASC";

$stmt = $pdo->query($sql);
$oeuvres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des œuvres - Mangaworldo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f7f7f7; }
        h1 { color: #222; }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        th, td { padding: 10px 14px; border: 1px solid #ddd; text-align: left; }
        th { background: #333; color: #fff; }
        tr:nth-child(even) { background: #f2f2f2; }
        nav { margin-bottom: 20px; }
        nav a {
            display: inline-block;
            padding: 8px 14px;
            background: #444;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }
        nav a:hover { background: #666; }
    </style>
</head>
<body>

    <h1>Liste des œuvres - Mangaworldo</h1>

    <nav>
        <a href="afficher-auteurs.php">Voir la liste des auteurs</a>
    </nav>

    <?php if (count($oeuvres) === 0): ?>
        <p>Aucune œuvre n'est enregistrée pour le moment.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Genre</th>
                    <th>Année</th>
                    <th>Auteur</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($oeuvres as $oeuvre): ?>
                    <tr>
                        <td><?= htmlspecialchars($oeuvre['id']) ?></td>
                        <td><?= htmlspecialchars($oeuvre['titre']) ?></td>
                        <td><?= htmlspecialchars($oeuvre['genre'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($oeuvre['annee'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($oeuvre['auteur_nom'] ?? 'Inconnu') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>