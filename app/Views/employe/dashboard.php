<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Tableau de bord</h1>
<p>Bienvenue <strong><?= session()->get('prenom') ?> <?= session()->get('nom') ?></strong></p>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="icon"><i class="fa-solid fa-calendar-days"></i></div>
            <div class="number"><?= count($soldes) ?></div>
            <h4>Types de congé</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="icon"><i class="fa-solid fa-clipboard-list"></i></div>
            <div class="number"><?= count($conges_recents) ?></div>
            <h4>Demandes récentes</h4>
        </div>
    </div>
</div>

<h2 class="mt-5">Mes soldes de congés</h2>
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
            <td><?= $solde['type_conge_id'] ?></td>
            <td><?= $solde['jours_attribues'] ?></td>
            <td><?= $solde['jours_pris'] ?></td>
            <td><strong><?= $solde['jours_attribues'] - $solde['jours_pris'] ?></strong></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="mt-4">
    <a href="<?= base_url('employe/conges/new') ?>" class="btn btn-primary">+ Demander un congé</a>
</div>
<?= $this->endSection() ?>
