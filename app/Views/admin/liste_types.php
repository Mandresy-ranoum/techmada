<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Gestion des types de congé</h1>

<a href="<?= base_url('admin/types/new') ?>" class="btn btn-primary mb-3">+ Ajouter un type</a>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>Libellé</th>
            <th>Jours annuels</th>
            <th>Déductible</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($types as $type): ?>
        <tr>
            <td><?= $type['libelle'] ?></td>
            <td><?= $type['jours_annuels'] ?></td>
            <td><?= $type['deductible'] ? 'Oui' : 'Non' ?></td>
            <td>
                <a href="<?= base_url('admin/types/edit/' . $type['id']) ?>" class="btn btn-sm btn-warning">Éditer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
