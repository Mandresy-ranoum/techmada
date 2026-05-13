<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Gestion des départements</h1>

<a href="<?= base_url('admin/departements/new') ?>" class="btn btn-primary mb-3">+ Ajouter un département</a>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>Nom</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($departements as $dept): ?>
        <tr>
            <td><?= $dept['nom'] ?></td>
            <td><?= substr($dept['description'] ?? '', 0, 100) ?></td>
            <td>
                <a href="<?= base_url('admin/departements/edit/' . $dept['id']) ?>" class="btn btn-sm btn-warning">Éditer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
