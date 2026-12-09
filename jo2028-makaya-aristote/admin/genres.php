<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/crud.php';
require_admin();

crud_run(db(), [
    'title' => 'Gestion des genres', 'add_label' => 'Ajouter un genre',
    'table' => 'genre', 'pk' => ['id_genre'],
    'fields' => [['name' => 'nom_genre', 'label' => 'Nom du genre', 'type' => 'text', 'max' => 40]],
    'unique' => [['nom_genre']], 'duplicate_msg' => 'Ce genre existe déjà.',
    'list_sql' => 'SELECT id_genre, nom_genre FROM genre ORDER BY nom_genre',
    'columns' => [['nom_genre', 'Nom du genre']],
]);
