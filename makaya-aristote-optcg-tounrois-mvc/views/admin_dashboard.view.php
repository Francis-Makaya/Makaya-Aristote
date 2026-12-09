<?php require __DIR__ . '/partials/header.view.php'; ?>

<h2>Espace administrateur — Gestion des tournois</h2>

<p><a class="bouton" href="index.php?action=admin_tournoi_form">+ Ajouter un tournoi</a></p>

<?php if (empty($tournois)): ?>
    <p>Aucun tournoi n'a encore été créé.</p>
<?php else: ?>
    <table>
        <thead>
        <tr>
            <th>Nom du tournoi</th>
            <th>Date</th>
            <th>Ville</th>
            <th>Places</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($tournois as $tournoi): ?>
            <?php $complet = (int) $tournoi['nb_inscrits'] >= (int) $tournoi['nb_places_max']; ?>
            <tr>
                <td><?= htmlspecialchars($tournoi['nom_tournoi'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($tournoi['date_tournoi'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($tournoi['ville_tournoi'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= (int) $tournoi['nb_inscrits'] ?> / <?= (int) $tournoi['nb_places_max'] ?></td>
                <td>
                    <?php if ($complet): ?>
                        <span class="badge badge-complet">Complet</span>
                    <?php else: ?>
                        <span class="badge badge-ouvert">Ouvert</span>
                    <?php endif; ?>
                </td>
                <td class="actions">
                    <a href="index.php?action=admin_inscrits&id=<?= (int) $tournoi['id_tournoi'] ?>">Inscrits</a>
                    <a href="index.php?action=admin_tournoi_form&id=<?= (int) $tournoi['id_tournoi'] ?>">Modifier</a>
                    <form class="form-inline" action="index.php?action=admin_tournoi_supprimer" method="post"
                          onsubmit="return confirm('Supprimer ce tournoi et toutes ses inscriptions ?');">
                        <input type="hidden" name="id" value="<?= (int) $tournoi['id_tournoi'] ?>">
                        <button type="submit" class="lien-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.view.php'; ?>
