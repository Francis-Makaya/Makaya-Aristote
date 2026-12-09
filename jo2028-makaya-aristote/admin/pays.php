<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/crud.php';
require_admin();

crud_run(db(), [
    'title' => 'Gestion des pays', 'add_label' => 'Ajouter un pays',
    'table' => 'pays', 'pk' => ['id_pays'],
    'fields' => [['name' => 'nom_pays', 'label' => 'Nom du pays', 'type' => 'text', 'max' => 80]],
    'unique' => [['nom_pays']], 'duplicate_msg' => 'Ce pays existe déjà.',
    'list_sql' => 'SELECT id_pays, nom_pays FROM pays ORDER BY nom_pays',
    'columns' => [['nom_pays', 'Nom du pays']],
]);
