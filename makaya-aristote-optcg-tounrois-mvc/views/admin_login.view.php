<?php require __DIR__ . '/partials/header.view.php'; ?>

<h2>Connexion administrateur</h2>

<?php if (!empty($erreur)): ?>
    <p class="message message-erreur"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form action="index.php?action=admin_login" method="post">
    <label>Login :</label><br>
    <input type="text" name="login" required><br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Se connecter</button>
</form>

<?php require __DIR__ . '/partials/footer.view.php'; ?>
