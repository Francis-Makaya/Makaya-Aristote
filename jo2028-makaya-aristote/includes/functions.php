<?php
// Fonctions pures (sans session) : échappement, validation, accès aux données via PDO (requêtes préparées uniquement).

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function clean(string $v): string
{
    return trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v) ?? '');
}

function valid_date(string $d): bool
{
    $o = DateTime::createFromFormat('Y-m-d', $d);
    return $o && $o->format('Y-m-d') === $d;
}

function valid_time(string $t): bool
{
    return (bool) preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $t);
}

function fmt_date($d): string
{
    $o = DateTime::createFromFormat('Y-m-d', (string) $d);
    return $o ? $o->format('d/m/Y') : (string) $d;
}

function fmt_time($t): string
{
    return substr((string) $t, 0, 5);
}

// Les noms de tables/colonnes viennent du code (jamais de l'utilisateur) ; on les contrôle quand même.
function ident(string $n): string
{
    if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $n)) {
        throw new InvalidArgumentException('Identifiant SQL invalide');
    }
    return '`' . $n . '`';
}

function repo_insert(PDO $pdo, string $table, array $data): string
{
    $cols = implode(',', array_map('ident', array_keys($data)));
    $ph   = implode(',', array_map(fn($c) => ':' . $c, array_keys($data)));
    $st   = $pdo->prepare('INSERT INTO ' . ident($table) . " ($cols) VALUES ($ph)");
    foreach ($data as $c => $v) {
        $st->bindValue(':' . $c, $v);
    }
    $st->execute();
    return $pdo->lastInsertId();
}

function repo_update(PDO $pdo, string $table, array $data, array $where): int
{
    $set = $w = [];
    foreach ($data as $c => $_)  { $set[] = ident($c) . ' = :s_' . $c; }
    foreach ($where as $c => $_) { $w[]   = ident($c) . ' = :w_' . $c; }
    $st = $pdo->prepare('UPDATE ' . ident($table) . ' SET ' . implode(', ', $set) . ' WHERE ' . implode(' AND ', $w));
    foreach ($data as $c => $v)  { $st->bindValue(':s_' . $c, $v); }
    foreach ($where as $c => $v) { $st->bindValue(':w_' . $c, $v); }
    $st->execute();
    return $st->rowCount();
}

function repo_delete(PDO $pdo, string $table, array $where): int
{
    $w = [];
    foreach ($where as $c => $_) { $w[] = ident($c) . ' = :w_' . $c; }
    $st = $pdo->prepare('DELETE FROM ' . ident($table) . ' WHERE ' . implode(' AND ', $w));
    foreach ($where as $c => $v) { $st->bindValue(':w_' . $c, $v); }
    $st->execute();
    return $st->rowCount();
}

function repo_find(PDO $pdo, string $table, array $where): ?array
{
    $w = [];
    foreach ($where as $c => $_) { $w[] = ident($c) . ' = :w_' . $c; }
    $st = $pdo->prepare('SELECT * FROM ' . ident($table) . ' WHERE ' . implode(' AND ', $w) . ' LIMIT 1');
    foreach ($where as $c => $v) { $st->bindValue(':w_' . $c, $v); }
    $st->execute();
    $r = $st->fetch(PDO::FETCH_ASSOC);
    return $r ?: null;
}

// Vrai si une ligne existe déjà avec ces valeurs (en ignorant la ligne $excludePk lors d'une modification).
function repo_duplicate(PDO $pdo, string $table, array $values, array $excludePk = []): bool
{
    $w = [];
    foreach ($values as $c => $_) { $w[] = ident($c) . ' = :v_' . $c; }
    $sql = 'SELECT COUNT(*) FROM ' . ident($table) . ' WHERE ' . implode(' AND ', $w);
    if ($excludePk) {
        $x = [];
        foreach ($excludePk as $c => $_) { $x[] = ident($c) . ' = :x_' . $c; }
        $sql .= ' AND NOT (' . implode(' AND ', $x) . ')';
    }
    $st = $pdo->prepare($sql);
    foreach ($values as $c => $v)    { $st->bindValue(':v_' . $c, $v); }
    foreach ($excludePk as $c => $v) { $st->bindValue(':x_' . $c, $v); }
    $st->execute();
    return (int) $st->fetchColumn() > 0;
}
