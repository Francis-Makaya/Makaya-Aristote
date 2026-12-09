<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/crud.php';
require_admin();

$pdo = db();
crud_run($pdo, [
    'title' => 'Gestion des administrateurs', 'add_label' => 'Ajouter un administrateur',
    'table' => 'administrateur', 'pk' => ['id_admin'],
    'fields' => [
        ['name' => 'nom_admin',    'label' => 'Nom',          'type' => 'text', 'max' => 50],
        ['name' => 'prenom_admin', 'label' => 'Prénom',       'type' => 'text', 'max' => 50],
        ['name' => 'login',        'label' => 'Login',        'type' => 'text', 'max' => 50],
        ['name' => 'password',     'label' => 'Mot de passe', 'type' => 'password'],
    ],
    'unique' => [['login']], 'duplicate_msg' => 'Ce login existe déjà.',
    'list_sql' => 'SELECT id_admin, nom_admin, prenom_admin, login FROM administrateur ORDER BY nom_admin',
    'columns' => [['nom_admin', 'Nom'], ['prenom_admin', 'Prénom'], ['login', 'Login']],
    // un administrateur ne peut pas supprimer son propre compte
    'before_delete' => fn(array $k) => (int) $k['id_admin'] === (int) $_SESSION['admin_id']
        ? 'Vous ne pouvez pas supprimer votre propre compte.' : null,
]);
