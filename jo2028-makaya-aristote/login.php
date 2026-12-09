<?php
require_once __DIR__ . '/includes/session.php';
if (is_admin()) {
    redirect('admin/index.php');
}
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = is_string($_POST['login'] ?? null) ? clean($_POST['login']) : '';
    $pass  = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $error = 'Requête invalide. Veuillez réessayer.';
    } else {
        $st = db()->prepare('SELECT id_admin, password FROM administrateur WHERE login = :login');
        $st->bindValue(':login', $login);
        $st->execute();
        $admin = $st->fetch();
        // Vérification même si le login est inconnu (limite l'énumération des comptes par le temps de réponse)
        $hash = $admin['password'] ?? '$2y$12$usesomesillystringforsaltuYb1nHTHGnZ3cNQLMh4o4D0wmbwu.';
        if (password_verify($pass, $hash) && $admin) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id_admin'];
            unset($_SESSION['csrf']);
            redirect('admin/index.php');
        }
        $error = 'Login ou mot de passe incorrect.';
    }
}
$pageTitle = 'Connexion administrateur';
require __DIR__ . '/includes/header.php';
?>
<h1 class="center">Connexion administrateur</h1>
<form class="form" method="post" action="login.php">
    <?= csrf_field() ?>
    <label for="login">Login</label>
    <input type="text" id="login" name="login" maxlength="50" required autocomplete="username" value="<?= e($_POST['login'] ?? '') ?>" placeholder="login">
    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="mot de passe">
    <?php if ($error): ?><div class="msg error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <button type="submit" class="btn">Se connecter</button>
</form>
<?php require __DIR__ . '/includes/footer.php';
