<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Gestion des soldes</h1>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Initialiser les soldes pour l'année <?= $annee ?></h5>
        <form method="post" action="<?= base_url('admin/soldes/initialiser') ?>" style="display:inline;">
            <?= csrf_field() ?>
            <input type="hidden" name="annee" value="<?= $annee ?>">
            <button type="submit" class="btn btn-primary">Initialiser tous les soldes</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Ajuster un solde</h5>
        <form method="post" action="<?= base_url('admin/soldes/ajuster') ?>">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Employé</label>
                    <select name="employe_id" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <?php foreach ($employes as $emp): ?>
                        <option value="<?= $emp['id'] ?>"><?= $emp['prenom'] ?> <?= $emp['nom'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type de congé</label>
                    <select name="type_conge_id" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <?php foreach ($types as $type): ?>
                        <option value="<?= $type['id'] ?>"><?= $type['libelle'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Ajustement</label>
                    <input type="number" name="ajustement" class="form-control" step="0.5" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Année</label>
                    <input type="number" name="annee" class="form-control" value="<?= $annee ?>" required>
                </div>
                <div class="col-md-2 mt-4">
                    <button type="submit" class="btn btn-primary w-100">Ajuster</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
