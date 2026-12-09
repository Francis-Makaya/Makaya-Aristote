<?php require __DIR__ . '/partials/header.view.php'; ?>

<h2>Liste des tournois</h2>

<?php if (empty($tournois)): ?>
    <p>Aucun tournoi n'est programmé pour le moment.</p>
<?php else: ?>
    <table>
        <thead>
        <tr>
            <th>Nom du tournoi</th>
            <th>Date</th>
            <th>Ville</th>
            <th>Places</th>
            <th>Statut</th>
            <th></th>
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
                <td><a href="index.php?action=detail&id=<?= (int) $tournoi['id_tournoi'] ?>">Voir le détail</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.view.php'; ?>
