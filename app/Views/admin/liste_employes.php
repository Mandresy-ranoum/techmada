<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Gestion des employés</h1>

<a href="<?= base_url('admin/employes/new') ?>" class="btn btn-primary mb-3">+ Ajouter un employé</a>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Département</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($employes as $employe): ?>
        <tr>
            <td><?= $employe['prenom'] ?> <?= $employe['nom'] ?></td>
            <td><?= $employe['email'] ?></td>
            <td><?= $employe['role'] ?></td>
            <td><?= $employe['departement_nom'] ?? 'N/A' ?></td>
            <td>
                <span class="badge <?= $employe['actif'] ? 'bg-success' : 'bg-danger' ?>">
                    <?= $employe['actif'] ? 'Actif' : 'Inactif' ?>
                </span>
            </td>
            <td>
                <a href="<?= base_url('admin/employes/edit/' . $employe['id']) ?>" class="btn btn-sm btn-warning">Éditer</a>
                <?php if ($employe['actif']): ?>
                    <form method="post" action="<?= base_url('admin/employes/desactiver/' . $employe['id']) ?>" style="display:inline;">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Confirmer ?')">Désactiver</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
