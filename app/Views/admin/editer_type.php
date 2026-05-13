<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Éditer un type de congé</h1>

<form method="post" action="<?= base_url('admin/types/update/' . $type['id']) ?>" class="mt-4">
    <?= csrf_field() ?>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="libelle" class="form-label">Libellé</label>
                <input type="text" name="libelle" id="libelle" class="form-control" value="<?= $type['libelle'] ?>" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="jours_annuels" class="form-label">Jours annuels</label>
                <input type="number" name="jours_annuels" id="jours_annuels" class="form-control" value="<?= $type['jours_annuels'] ?>" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="deductible" id="deductible" class="form-check-input" <?= $type['deductible'] ? 'checked' : '' ?>>
                    <label for="deductible" class="form-check-label">Déductible du solde</label>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="<?= base_url('admin/types') ?>" class="btn btn-secondary">Annuler</a>
    </div>
</form>
<?= $this->endSection() ?>
