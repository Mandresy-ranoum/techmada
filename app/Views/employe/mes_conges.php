<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Mes demandes de congé</h1>

<a href="<?= base_url('employe/conges/new') ?>" class="btn btn-primary mb-3">+ Nouvelle demande</a>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>Type</th>
            <th>Du</th>
            <th>Au</th>
            <th>Jours</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($conges as $conge): ?>
        <tr>
            <td>#<?= $conge['id'] ?></td>
            <td><?= date('d/m/Y', strtotime($conge['date_debut'])) ?></td>
            <td><?= date('d/m/Y', strtotime($conge['date_fin'])) ?></td>
            <td><?= $conge['nb_jours'] ?></td>
            <td>
                <?php
                $badges = [
                    'en_attente' => 'warning',
                    'approuvee' => 'success',
                    'refusee' => 'danger',
                    'annulee' => 'secondary'
                ];
                $badge_class = $badges[$conge['statut']] ?? 'info';
                ?>
                <span class="badge bg-<?= $badge_class ?>"><?= $conge['statut'] ?></span>
            </td>
            <td>
                <?php if ($conge['statut'] === 'en_attente'): ?>
                    <form method="post" action="<?= base_url('employe/conges/annuler/' . $conge['id']) ?>" style="display:inline;">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Confirmer annulation ?')">Annuler</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
