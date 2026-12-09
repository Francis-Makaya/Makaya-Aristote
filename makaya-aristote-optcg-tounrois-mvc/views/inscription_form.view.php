<?php require __DIR__ . '/partials/header.view.php'; ?>

<h2>Inscription — <?= htmlspecialchars($tournoi['nom_tournoi'], ENT_QUOTES, 'UTF-8') ?></h2>

<?php if (!empty($erreur)): ?>
    <p class="message message-erreur"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <p><a href="index.php">&larr; Retour à la liste des tournois</a></p>
<?php else: ?>

    <?php if (!empty($message)): ?>
        <p class="message message-erreur"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form action="index.php?action=inscription&id_tournoi=<?= (int) $tournoi['id_tournoi'] ?>" method="post">
        <label>Pseudo :</label><br>
        <input type="text" name="pseudo" required><br><br>

        <label>Nom :</label><br>
        <input type="text" name="nom" required><br><br>

        <label>Prénom :</label><br>
        <input type="text" name="prenom" required><br><br>

        <label>Adresse mail :</label><br>
        <input type="email" name="mail" required><br><br>

        <button type="submit">S'inscrire</button>
    </form>

<?php endif; ?>

<?php require __DIR__ . '/partials/footer.view.php'; ?>
