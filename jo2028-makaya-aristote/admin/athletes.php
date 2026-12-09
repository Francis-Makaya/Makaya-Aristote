<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/crud.php';
require_admin();

$pdo = db();
crud_run($pdo, [
    'title' => 'Gestion des athlètes', 'add_label' => 'Ajouter un athlète',
    'table' => 'athlete', 'pk' => ['id_athlete'],
    'fields' => [
        ['name' => 'nom_athlete',    'label' => 'Nom',    'type' => 'text', 'max' => 60],
        ['name' => 'prenom_athlete', 'label' => 'Prénom', 'type' => 'text', 'max' => 60],
        ['name' => 'id_pays',  'label' => 'Pays',  'type' => 'select', 'options' => 'SELECT id_pays, nom_pays FROM pays ORDER BY nom_pays'],
        ['name' => 'id_genre', 'label' => 'Genre', 'type' => 'select', 'options' => 'SELECT id_genre, nom_genre FROM genre ORDER BY nom_genre'],
    ],
    'unique' => [['nom_athlete', 'prenom_athlete', 'id_pays']],
    'duplicate_msg' => 'Cet athlète existe déjà (même nom, prénom et pays).',
    'list_sql' => 'SELECT a.id_athlete, a.nom_athlete, a.prenom_athlete, p.nom_pays, g.nom_genre
                   FROM athlete a JOIN pays p ON p.id_pays = a.id_pays JOIN genre g ON g.id_genre = a.id_genre
                   ORDER BY a.nom_athlete, a.prenom_athlete',
    'columns' => [['nom_athlete', 'Nom'], ['prenom_athlete', 'Prénom'], ['nom_pays', 'Pays'], ['nom_genre', 'Genre']],
]);
