<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/crud.php';
require_admin();

$pdo = db();
crud_run($pdo, [
    'title' => 'Gestion des résultats', 'add_label' => 'Ajouter un résultat',
    'table' => 'participer', 'pk' => ['id_athlete', 'id_epreuve'],
    'fields' => [
        ['name' => 'id_athlete', 'label' => 'Athlète', 'type' => 'select', 'pk' => true,
         'options' => "SELECT a.id_athlete, CONCAT(a.nom_athlete, ' ', a.prenom_athlete, ' (', p.nom_pays, ')')
                       FROM athlete a JOIN pays p ON p.id_pays = a.id_pays ORDER BY a.nom_athlete, a.prenom_athlete"],
        ['name' => 'id_epreuve', 'label' => 'Épreuve', 'type' => 'select', 'pk' => true,
         'options' => "SELECT e.id_epreuve, CONCAT(s.nom_sport, ' – ', DATE_FORMAT(e.date_epreuve, '%d/%m/%Y'), ' ', TIME_FORMAT(e.heure_epreuve, '%H:%i'), ' – ', l.nom_lieu)
                       FROM epreuve e JOIN sport s ON s.id_sport = e.id_sport JOIN lieu l ON l.id_lieu = e.id_lieu
                       ORDER BY e.date_epreuve, e.heure_epreuve"],
        ['name' => 'resultat', 'label' => 'Résultat', 'type' => 'text', 'max' => 100],
    ],
    'unique' => [['id_athlete', 'id_epreuve']],
    'duplicate_msg' => 'Cet athlète a déjà un résultat pour cette épreuve.',
    'list_sql' => 'SELECT pa.id_athlete, pa.id_epreuve, s.nom_sport, e.date_epreuve, a.nom_athlete, a.prenom_athlete, pa.resultat
                   FROM participer pa
                   JOIN athlete a ON a.id_athlete = pa.id_athlete
                   JOIN epreuve e ON e.id_epreuve = pa.id_epreuve
                   JOIN sport s ON s.id_sport = e.id_sport
                   ORDER BY e.date_epreuve, s.nom_sport, a.nom_athlete',
    'columns' => [['nom_sport', 'Sport'], ['date_epreuve', 'Date', 'fmt' => 'date'], ['nom_athlete', 'Nom'], ['prenom_athlete', 'Prénom'], ['resultat', 'Résultat']],
]);
