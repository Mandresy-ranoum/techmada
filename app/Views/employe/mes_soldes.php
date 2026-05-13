<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Mes soldes de congés</h1>

<p class="text-muted">Année 2026</p>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>Type de congé</th>
            <th>Jours attribués</th>
            <th>Jours pris</th>
            <th>Jours restants</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($soldes as $solde): ?>
        <tr>
            <td><?= $solde['libelle'] ?? 'N/A' ?></td>
            <td><?= $solde['jours_attribues'] ?></td>
            <td><?= $solde['jours_pris'] ?></td>
            <td>
                <?php $restants = $solde['jours_attribues'] - $solde['jours_pris']; ?>
                <strong class="<?= $restants > 0 ? 'text-success' : 'text-danger' ?>">
                    <?= $restants ?>
                </strong>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
