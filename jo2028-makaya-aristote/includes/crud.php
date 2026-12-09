<?php
/**
 * Moteur CRUD générique de l'espace d'administration (modèle : module « Gestion des sports »).
 * Chaque page admin le configure : table, clé primaire, champs, doublons interdits, liste affichée.
 * Sécurité : session vérifiée, jeton CSRF sur chaque formulaire, requêtes préparées, sorties échappées.
 */
function crud_run(PDO $pdo, array $cfg): void
{
    require_admin();
    $table = $cfg['table'];
    $pk    = $cfg['pk'];
    $self  = basename($_SERVER['SCRIPT_NAME']);

    $fields = $cfg['fields'];
    foreach ($fields as &$f) {
        if ($f['type'] === 'select') {
            $f['choices'] = $pdo->query($f['options'])->fetchAll(PDO::FETCH_KEY_PAIR);
        }
    }
    unset($f);

    // Lit les colonnes de clé primaire dans $_GET / $_POST
    $readPk = function (array $src) use ($pk): ?array {
        $v = [];
        foreach ($pk as $c) {
            if (!isset($src[$c]) || !is_string($src[$c]) || $src[$c] === '') {
                return null;
            }
            $v[$c] = $src[$c];
        }
        return $v;
    };

    $mode = 'list';
    $values = [];
    $pkVals = [];
    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!csrf_check($_POST['csrf'] ?? '')) {
            flash('error', 'Requête invalide (jeton de sécurité). Veuillez réessayer.');
            redirect($self);
        }
        $action = $_POST['action'] ?? '';
        $key    = $readPk($_POST);

        if ($action === 'delete' && $key) {
            $err = isset($cfg['before_delete']) ? $cfg['before_delete']($key) : null;
            try {
                if ($err) {
                    flash('error', $err);
                } elseif (repo_delete($pdo, $table, $key) === 0) {
                    flash('error', 'Élément introuvable.');
                } else {
                    flash('success', 'Suppression effectuée.');
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                flash('error', $e->getCode() === '23000'
                    ? 'Suppression impossible : cet élément est utilisé ailleurs dans le site.'
                    : 'Une erreur technique est survenue.');
            }
            redirect($self);
        }

        if ($action === 'add' || ($action === 'update' && $key)) {
            $mode   = $action === 'add' ? 'add' : 'edit';
            $pkVals = $key ?? [];
            if ($mode === 'edit' && !repo_find($pdo, $table, $pkVals)) {
                flash('error', 'Élément introuvable.');
                redirect($self);
            }
            $data = [];
            foreach ($fields as $f) {
                $n = $f['name'];
                if ($mode === 'edit' && !empty($f['pk'])) {   // clé composée : non modifiable
                    $values[$n] = $pkVals[$n] ?? '';
                    continue;
                }
                $raw = is_string($_POST[$n] ?? null) ? $_POST[$n] : '';
                $v   = $f['type'] === 'password' ? $raw : clean($raw);
                $values[$n] = $f['type'] === 'password' ? '' : $v;
                if ($v === '') {
                    if (!($f['type'] === 'password' && $mode === 'edit')) {
                        $errors[] = $f['label'] . ' est obligatoire.';
                    }
                    continue;
                }
                switch ($f['type']) {
                    case 'text':
                        if (mb_strlen($v) > ($f['max'] ?? 100)) {
                            $errors[] = $f['label'] . ' : ' . ($f['max'] ?? 100) . ' caractères maximum.';
                        } elseif (!empty($f['pattern']) && !preg_match($f['pattern'], $v)) {
                            $errors[] = $f['label'] . ' : ' . ($f['pattern_msg'] ?? 'format invalide.');
                        }
                        break;
                    case 'password':
                        if (strlen($v) < 8 || strlen($v) > 72) {
                            $errors[] = $f['label'] . ' : entre 8 et 72 caractères.';
                        }
                        break;
                    case 'date':
                        if (!valid_date($v)) { $errors[] = $f['label'] . ' : date invalide.'; }
                        break;
                    case 'time':
                        if (!valid_time($v)) { $errors[] = $f['label'] . ' : heure invalide.'; }
                        break;
                    case 'select':
                        if (!array_key_exists($v, $f['choices'])) { $errors[] = $f['label'] . ' : choix invalide.'; }
                        break;
                }
                $data[$n] = $f['type'] === 'password' ? password_hash($v, PASSWORD_BCRYPT) : $v;
            }

            if (!$errors) {
                foreach ($cfg['unique'] as $set) {
                    $vals = [];
                    foreach ($set as $c) { $vals[$c] = $values[$c]; }
                    if (repo_duplicate($pdo, $table, $vals, $mode === 'edit' ? $pkVals : [])) {
                        $errors[] = $cfg['duplicate_msg'];
                        break;
                    }
                }
            }
            if (!$errors) {
                try {
                    if ($mode === 'add') {
                        repo_insert($pdo, $table, $data);
                        flash('success', 'Ajout effectué.');
                    } else {
                        foreach ($fields as $f) { if (!empty($f['pk'])) { unset($data[$f['name']]); } }
                        if ($data) { repo_update($pdo, $table, $data, $pkVals); }
                        flash('success', 'Modification enregistrée.');
                    }
                    redirect($self);
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $errors[] = $e->getCode() === '23000' ? $cfg['duplicate_msg'] : 'Une erreur technique est survenue.';
                }
            }
        }
    } elseif (($_GET['action'] ?? '') === 'add') {
        $mode = 'add';
    } elseif (($_GET['action'] ?? '') === 'edit') {
        $pkVals = $readPk($_GET) ?? [];
        $row = $pkVals ? repo_find($pdo, $table, $pkVals) : null;
        if (!$row) {
            flash('error', 'Élément introuvable.');
            redirect($self);
        }
        $mode = 'edit';
        foreach ($fields as $f) { $values[$f['name']] = $f['type'] === 'password' ? '' : (string) $row[$f['name']]; }
    }

    $flash     = take_flash();
    $pageTitle = $cfg['title'];
    $admin     = true;
    require __DIR__ . '/header.php';
    ?>
    <h1><?= e($cfg['title']) ?></h1>

    <?php if ($mode === 'list'): ?>
        <p class="toolbar"><a class="btn" href="<?= e($self) ?>?action=add"><?= e($cfg['add_label']) ?></a></p>
        <?php if ($flash): ?><div class="msg <?= e($flash['type']) ?>" role="status"><?= e($flash['msg']) ?></div><?php endif; ?>
        <?php $rows = $pdo->query($cfg['list_sql'])->fetchAll(); ?>
        <table>
            <thead><tr>
                <?php foreach ($cfg['columns'] as $c): ?><th><?= e($c[1]) ?></th><?php endforeach; ?>
                <th>Modifier</th><th>Supprimer</th>
            </tr></thead>
            <tbody>
            <?php foreach ($rows as $r):
                $key = [];
                foreach ($pk as $c) { $key[$c] = $r[$c]; } ?>
                <tr>
                    <?php foreach ($cfg['columns'] as $c):
                        $val = $r[$c[0]];
                        $fmt = $c['fmt'] ?? '';
                        if ($fmt === 'date') { $val = fmt_date($val); } elseif ($fmt === 'time') { $val = fmt_time($val); } ?>
                        <td data-label="<?= e($c[1]) ?>"><?= e($val) ?></td>
                    <?php endforeach; ?>
                    <td data-label="Modifier"><a class="btn btn-small" href="<?= e($self) ?>?action=edit&amp;<?= e(http_build_query($key)) ?>">Modifier</a></td>
                    <td data-label="Supprimer" class="actions">
                        <form method="post" action="<?= e($self) ?>" onsubmit="return confirm('Confirmer la suppression ?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <?php foreach ($key as $c => $v): ?><input type="hidden" name="<?= e($c) ?>" value="<?= e($v) ?>"><?php endforeach; ?>
                            <button type="submit" class="btn btn-small btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="<?= count($cfg['columns']) + 2 ?>">Aucune donnée.</td></tr><?php endif; ?>
            </tbody>
        </table>
    <?php else: ?>
        <form class="form" method="post" action="<?= e($self) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="<?= $mode === 'add' ? 'add' : 'update' ?>">
            <?php if ($mode === 'edit'): foreach ($pkVals as $c => $v): ?>
                <input type="hidden" name="<?= e($c) ?>" value="<?= e($v) ?>">
            <?php endforeach; endif; ?>
            <?php if ($errors): ?>
                <div class="msg error" role="alert"><ul><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <?php foreach ($fields as $f):
                $n = $f['name']; $v = $values[$n] ?? '';
                $locked = $mode === 'edit' && !empty($f['pk']); ?>
                <label for="<?= e($n) ?>"><?= e($f['label']) ?></label>
                <?php if ($f['type'] === 'select'): ?>
                    <select id="<?= e($n) ?>" name="<?= $locked ? '' : e($n) ?>" <?= $locked ? 'disabled' : 'required' ?>>
                        <option value="">— Choisir —</option>
                        <?php foreach ($f['choices'] as $id => $label): ?>
                            <option value="<?= e($id) ?>"<?= (string) $id === (string) $v ? ' selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php else:
                    $type = ['text' => 'text', 'password' => 'password', 'date' => 'date', 'time' => 'time'][$f['type']]; ?>
                    <input type="<?= $type ?>" id="<?= e($n) ?>" name="<?= e($n) ?>" value="<?= e($v) ?>"
                        <?= $f['type'] === 'text' ? 'maxlength="' . (int) ($f['max'] ?? 100) . '"' : '' ?>
                        <?= $f['type'] === 'password' ? 'minlength="8" maxlength="72" autocomplete="new-password"' . ($mode === 'edit' ? ' placeholder="Laisser vide pour ne pas changer"' : '') : '' ?>
                        <?= ($f['type'] === 'password' && $mode === 'edit') ? '' : 'required' ?>>
                <?php endif; ?>
            <?php endforeach; ?>
            <div class="form-actions">
                <button type="submit" class="btn"><?= $mode === 'add' ? 'Ajouter' : 'Enregistrer' ?></button>
                <a href="<?= e($self) ?>">Annuler</a>
            </div>
        </form>
    <?php endif;
    require __DIR__ . '/footer.php';
}
