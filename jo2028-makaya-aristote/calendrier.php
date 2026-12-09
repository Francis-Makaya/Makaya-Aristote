<?php
require_once __DIR__ . '/includes/session.php';
$rows = db()->query(
    'SELECT e.date_epreuve, e.heure_epreuve, s.nom_sport, l.nom_lieu
     FROM epreuve e
     JOIN sport s ON s.id_sport = e.id_sport
     JOIN lieu l  ON l.id_lieu  = e.id_lieu
     ORDER BY e.date_epreuve, e.heure_epreuve, s.nom_sport'
)->fetchAll();
$pageTitle = 'Calendrier des épreuves';
require __DIR__ . '/includes/header.php';
?>
<h1>Calendrier des épreuves</h1>
<table>
    <thead><tr><th>Date</th><th>Heure</th><th>Sport</th><th>Lieu</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td data-label="Date"><?= e(fmt_date($r['date_epreuve'])) ?></td>
            <td data-label="Heure"><?= e(fmt_time($r['heure_epreuve'])) ?></td>
            <td data-label="Sport"><?= e($r['nom_sport']) ?></td>
            <td data-label="Lieu"><?= e($r['nom_lieu']) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="4">Aucune épreuve programmée.</td></tr><?php endif; ?>
    </tbody>
</table>
<?php require __DIR__ . '/includes/footer.php';
