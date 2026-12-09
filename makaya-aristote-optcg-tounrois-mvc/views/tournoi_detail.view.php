<?php require __DIR__ . '/partials/header.view.php'; ?>

<?php if (isset($_GET['inscription']) && $_GET['inscription'] === 'ok'): ?>
    <p class="message message-succes">Inscription enregistrée avec succès !</p>
<?php endif; ?>

<h2><?= htmlspecialchars($tournoi['nom_tournoi'], ENT_QUOTES, 'UTF-8') ?></h2>
<p>Date : <?= htmlspecialchars($tournoi['date_tournoi'], ENT_QUOTES, 'UTF-8') ?></p>
<p>
    Lieu :
    <?= htmlspecialchars($tournoi['adresse_tournoi'], ENT_QUOTES, 'UTF-8') ?>,
    <?= htmlspecialchars($tournoi['cp_tournoi'], ENT_QUOTES, 'UTF-8') ?>
    <?= htmlspecialchars($tournoi['ville_tournoi'], ENT_QUOTES, 'UTF-8') ?>
</p>
<p>Places : <?= $nbInscrits ?> / <?= (int) $tournoi['nb_places_max'] ?></p>

<?php if ($complet): ?>
    <p class="message message-erreur">Ce tournoi est complet, les inscriptions sont closes.</p>
<?php else: ?>
    <a class="bouton" href="index.php?action=inscription&id_tournoi=<?= (int) $tournoi['id_tournoi'] ?>">S'inscrire à ce tournoi</a>
<?php endif; ?>

<h3>Joueurs inscrits</h3>
<?php if (empty($inscrits)): ?>
    <p>Aucun joueur inscrit pour le moment.</p>
<?php else: ?>
    <ul>
        <?php foreach ($inscrits as $joueur): ?>
            <li>
                <?= htmlspecialchars($joueur['pseudo_joueur'], ENT_QUOTES, 'UTF-8') ?>
                (<?= htmlspecialchars($joueur['prenom_joueur'] . ' ' . $joueur['nom_joueur'], ENT_QUOTES, 'UTF-8') ?>)
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p><a href="index.php">&larr; Retour à la liste des tournois</a></p>

<?php require __DIR__ . '/partials/footer.view.php'; ?>
