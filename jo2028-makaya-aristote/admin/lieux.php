<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/crud.php';
require_admin();

crud_run(db(), [
    'title' => 'Gestion des lieux', 'add_label' => 'Ajouter un lieu',
    'table' => 'lieu', 'pk' => ['id_lieu'],
    'fields' => [
        ['name' => 'nom_lieu',     'label' => 'Nom du lieu', 'type' => 'text', 'max' => 100],
        ['name' => 'adresse_lieu', 'label' => 'Adresse',     'type' => 'text', 'max' => 150],
        ['name' => 'cp_lieu',      'label' => 'Code postal', 'type' => 'text', 'max' => 5,
         'pattern' => '/^\d{5}$/', 'pattern_msg' => '5 chiffres attendus.'],
        ['name' => 'ville_lieu',   'label' => 'Ville',       'type' => 'text', 'max' => 80],
    ],
    'unique' => [['nom_lieu']], 'duplicate_msg' => 'Ce lieu existe déjà.',
    'list_sql' => 'SELECT * FROM lieu ORDER BY nom_lieu',
    'columns' => [['nom_lieu', 'Nom'], ['adresse_lieu', 'Adresse'], ['cp_lieu', 'Code postal'], ['ville_lieu', 'Ville']],
]);
