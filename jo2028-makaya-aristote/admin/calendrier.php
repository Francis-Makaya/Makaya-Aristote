<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/crud.php';
require_admin();

$pdo = db();
crud_run($pdo, [
    'title' => 'Gestion du calendrier des épreuves', 'add_label' => 'Ajouter une épreuve',
    'table' => 'epreuve', 'pk' => ['id_epreuve'],
    'fields' => [
        ['name' => 'date_epreuve',  'label' => 'Date',  'type' => 'date'],
        ['name' => 'heure_epreuve', 'label' => 'Heure', 'type' => 'time'],
        ['name' => 'id_lieu',  'label' => 'Lieu',  'type' => 'select', 'options' => 'SELECT id_lieu, nom_lieu FROM lieu ORDER BY nom_lieu'],
        ['name' => 'id_sport', 'label' => 'Sport', 'type' => 'select', 'options' => 'SELECT id_sport, nom_sport FROM sport ORDER BY nom_sport'],
    ],
    'unique' => [['id_sport', 'id_lieu', 'date_epreuve', 'heure_epreuve']],
    'duplicate_msg' => 'Cette épreuve existe déjà (même sport, lieu, date et heure).',
    'list_sql' => 'SELECT e.id_epreuve, e.date_epreuve, e.heure_epreuve, s.nom_sport, l.nom_lieu
                   FROM epreuve e JOIN sport s ON s.id_sport = e.id_sport JOIN lieu l ON l.id_lieu = e.id_lieu
                   ORDER BY e.date_epreuve, e.heure_epreuve',
    'columns' => [['date_epreuve', 'Date', 'fmt' => 'date'], ['heure_epreuve', 'Heure', 'fmt' => 'time'], ['nom_sport', 'Sport'], ['nom_lieu', 'Lieu']],
]);
