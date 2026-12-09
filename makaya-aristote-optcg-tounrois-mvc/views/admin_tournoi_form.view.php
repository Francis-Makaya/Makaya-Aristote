<?php require __DIR__ . '/partials/header.view.php'; ?>

<h2><?= $tournoi ? 'Modifier le tournoi' : 'Ajouter un tournoi' ?></h2>

<?php if (!empty($message)): ?>
    <p class="message message-erreur"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form action="index.php?action=admin_tournoi_form" method="post">
    <?php if ($tournoi): ?>
        <input type="hidden" name="id_tournoi" value="<?= (int) $tournoi['id_tournoi'] ?>">
    <?php endif; ?>

    <label>Nom du tournoi :</label><br>
    <input type="text" name="nom"
           value="<?= $tournoi ? htmlspecialchars($tournoi['nom_tournoi'], ENT_QUOTES, 'UTF-8') : '' ?>" required><br><br>

    <label>Date :</label><br>
    <input type="date" name="date"
           value="<?= $tournoi ? htmlspecialchars($tournoi['date_tournoi'], ENT_QUOTES, 'UTF-8') : '' ?>" required><br><br>

    <label>Adresse :</label><br>
    <input type="text" name="adresse"
           value="<?= $tournoi ? htmlspecialchars($tournoi['adresse_tournoi'], ENT_QUOTES, 'UTF-8') : '' ?>" required><br><br>

    <label>Code postal :</label><br>
    <input type="text" name="cp"
           value="<?= $tournoi ? htmlspecialchars($tournoi['cp_tournoi'], ENT_QUOTES, 'UTF-8') : '' ?>" required><br><br>

    <label>Ville :</label><br>
    <input type="text" name="ville"
           value="<?= $tournoi ? htmlspecialchars($tournoi['ville_tournoi'], ENT_QUOTES, 'UTF-8') : '' ?>" required><br><br>

    <label>Nombre de places max :</label><br>
    <input type="number" name="nb_places" min="1"
           value="<?= $tournoi ? (int) $tournoi['nb_places_max'] : '' ?>" required><br><br>

    <button type="submit"><?= $tournoi ? 'Enregistrer les modifications' : 'Créer le tournoi' ?></button>
</form>

<p><a href="index.php?action=admin_dashboard">&larr; Retour au tableau de bord</a></p>

<?php require __DIR__ . '/partials/footer.view.php'; ?>
