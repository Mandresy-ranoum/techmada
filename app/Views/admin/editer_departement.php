<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Éditer un département</h1>

<form method="post" action="<?= base_url('admin/departements/update/' . $departement['id']) ?>" class="mt-4">
    <?= csrf_field() ?>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control" value="<?= $departement['nom'] ?>" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="3"><?= $departement['description'] ?></textarea>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="<?= base_url('admin/departements') ?>" class="btn btn-secondary">Annuler</a>
    </div>
</form>
<?= $this->endSection() ?>
