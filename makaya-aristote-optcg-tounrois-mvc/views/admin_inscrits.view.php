<?php require __DIR__ . '/partials/header.view.php'; ?>

<h2>Inscrits — <?= htmlspecialchars($tournoi['nom_tournoi'], ENT_QUOTES, 'UTF-8') ?></h2>
<p><?= count($inscrits) ?> / <?= (int) $tournoi['nb_places_max'] ?> places occupées</p>

<?php if (empty($inscrits)): ?>
    <p>Aucun joueur inscrit pour le moment.</p>
<?php else: ?>
    <table>
        <thead>
        <tr>
            <th>Pseudo</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Mail</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($inscrits as $joueur): ?>
            <tr>
                <td><?= htmlspecialchars($joueur['pseudo_joueur'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($joueur['nom_joueur'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($joueur['prenom_joueur'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($joueur['mail_joueur'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <form class="form-inline" action="index.php?action=admin_inscrit_retirer" method="post"
                          onsubmit="return confirm('Retirer ce joueur du tournoi ?');">
                        <input type="hidden" name="id_joueur" value="<?= (int) $joueur['id_joueur'] ?>">
                        <input type="hidden" name="id_tournoi" value="<?= (int) $tournoi['id_tournoi'] ?>">
                        <button type="submit" class="lien-danger">Retirer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<p><a href="index.php?action=admin_dashboard">&larr; Retour au tableau de bord</a></p>

<?php require __DIR__ . '/partials/footer.view.php'; ?>
