<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Historique des congés</h1>

<table class="table table-striped table-sm">
    <thead class="table-dark">
        <tr>
            <th>Employé</th>
            <th>Type</th>
            <th>Du</th>
            <th>Au</th>
            <th>Jours</th>
            <th>Statut</th>
            <th>Créé le</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($conges as $conge): ?>
        <tr>
            <td><?= $conge['employe_nom'] ?></td>
            <td><?= $conge['type_libelle'] ?></td>
            <td><?= date('d/m/Y', strtotime($conge['date_debut'])) ?></td>
            <td><?= date('d/m/Y', strtotime($conge['date_fin'])) ?></td>
            <td><?= $conge['nb_jours'] ?></td>
            <td>
                <?php $badges = ['en_attente' => 'warning', 'approuvee' => 'success', 'refusee' => 'danger', 'annulee' => 'secondary']; ?>
                <span class="badge bg-<?= $badges[$conge['statut']] ?? 'info' ?>"><?= $conge['statut'] ?></span>
            </td>
            <td><?= date('d/m/Y H:i', strtotime($conge['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
