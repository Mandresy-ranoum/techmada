<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Tableau de bord RH</h1>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="icon"><i class="fa-solid fa-hourglass-half"></i></div>
            <div class="number"><?= $conges_en_attente ?></div>
            <h4>En attente</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="icon"><i class="fa-solid fa-users"></i></div>
            <div class="number"><?= $employes_total ?></div>
            <h4>Employés actifs</h4>
        </div>
    </div>
</div>

<div class="mt-5">
    <a href="<?= base_url('rh/conges') ?>" class="btn btn-primary">Gérer les demandes</a>
</div>
<?= $this->endSection() ?>
