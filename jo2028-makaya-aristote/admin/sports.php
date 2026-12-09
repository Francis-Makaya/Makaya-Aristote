<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/crud.php';
require_admin();

crud_run(db(), [
    'title' => 'Gestion des sports', 'add_label' => 'Ajouter un sport',
    'table' => 'sport', 'pk' => ['id_sport'],
    'fields' => [['name' => 'nom_sport', 'label' => 'Nom du sport', 'type' => 'text', 'max' => 80]],
    'unique' => [['nom_sport']], 'duplicate_msg' => 'Ce sport existe déjà.',
    'list_sql' => 'SELECT id_sport, nom_sport FROM sport ORDER BY nom_sport',
    'columns' => [['nom_sport', 'Nom du sport']],
]);
