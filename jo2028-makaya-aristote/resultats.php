<?php
require_once __DIR__ . '/includes/session.php';
$rows = db()->query(
    "SELECT s.nom_sport, e.date_epreuve, e.heure_epreuve,
            a.nom_athlete, a.prenom_athlete, p.nom_pays, g.nom_genre, pa.resultat
     FROM participer pa
     JOIN athlete a ON a.id_athlete = pa.id_athlete
     JOIN epreuve e ON e.id_epreuve = pa.id_epreuve
     JOIN sport s   ON s.id_sport   = e.id_sport
     JOIN pays p    ON p.id_pays    = a.id_pays
     JOIN genre g   ON g.id_genre   = a.id_genre
     ORDER BY e.date_epreuve, e.heure_epreuve, s.nom_sport, a.nom_athlete"
)->fetchAll();
$pageTitle = 'Résultats';
require __DIR__ . '/includes/header.php';
?>
<h1>Résultats</h1>
<table>
    <thead><tr><th>Épreuve</th><th>Athlète</th><th>Pays</th><th>Genre</th><th>Résultat</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td data-label="Épreuve"><?= e($r['nom_sport'] . ' – ' . fmt_date($r['date_epreuve']) . ' ' . fmt_time($r['heure_epreuve'])) ?></td>
            <td data-label="Athlète"><?= e($r['nom_athlete'] . ' ' . $r['prenom_athlete']) ?></td>
            <td data-label="Pays"><?= e($r['nom_pays']) ?></td>
            <td data-label="Genre"><?= e($r['nom_genre']) ?></td>
            <td data-label="Résultat"><?= e($r['resultat']) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="5">Aucun résultat publié.</td></tr><?php endif; ?>
    </tbody>
</table>
<?php require __DIR__ . '/includes/footer.php';
