<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Tableau de bord Admin</h1>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="dashboard-card">
            <div>👥</div>
            <div class="number"><?= $employes_total ?></div>
            <h4>Employés actifs</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-card">
            <div>🏢</div>
            <div class="number"><?= $departements_total ?></div>
            <h4>Départements</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-card">
            <div>⏳</div>
            <div class="number"><?= $conges_en_attente ?></div>
            <h4>Demandes en attente</h4>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-3">
        <a href="<?= base_url('admin/employes') ?>" class="btn btn-primary w-100">👥 Gérer employés</a>
    </div>
    <div class="col-md-3">
        <a href="<?= base_url('admin/departements') ?>" class="btn btn-primary w-100">🏢 Gérer départements</a>
    </div>
    <div class="col-md-3">
        <a href="<?= base_url('admin/types') ?>" class="btn btn-primary w-100">📌 Gérer types</a>
    </div>
    <div class="col-md-3">
        <a href="<?= base_url('admin/historique') ?>" class="btn btn-primary w-100">📈 Historique</a>
    </div>
</div>
<?= $this->endSection() ?>
