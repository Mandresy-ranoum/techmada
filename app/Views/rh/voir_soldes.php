<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Soldes des employés</h1>

<p class="text-muted">Année <?= $annee ?></p>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>Employé</th>
            <th>Nombre de soldes</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($employes as $employe): ?>
        <tr>
            <td><?= $employe['prenom'] ?> <?= $employe['nom'] ?></td>
            <td><?= count($employe['soldes_summary'] ?? []) ?></td>
            <td>
                <a href="<?= base_url('rh/soldes/' . $employe['id']) ?>" class="btn btn-sm btn-info">Voir détails</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
