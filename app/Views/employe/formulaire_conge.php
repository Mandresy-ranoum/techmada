<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Demander un congé</h1>

<form method="post" action="<?= base_url('employe/conges/create') ?>" class="mt-4">
    <?= csrf_field() ?>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="type_conge_id" class="form-label">Type de congé</label>
                <select name="type_conge_id" id="type_conge_id" class="form-select" required>
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($types as $type): ?>
                    <option value="<?= $type['id'] ?>"><?= $type['libelle'] ?> (<?= $type['jours_annuels'] ?> j)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="date_debut" class="form-label">Date de début</label>
                <input type="date" name="date_debut" id="date_debut" class="form-control" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="date_fin" class="form-label">Date de fin</label>
                <input type="date" name="date_fin" id="date_fin" class="form-control" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="mb-3">
                <label for="motif" class="form-label">Motif</label>
                <textarea name="motif" id="motif" class="form-control" rows="3"></textarea>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Envoyer la demande</button>
        <a href="<?= base_url('employe/conges') ?>" class="btn btn-secondary">Annuler</a>
    </div>
</form>
<?= $this->endSection() ?>
