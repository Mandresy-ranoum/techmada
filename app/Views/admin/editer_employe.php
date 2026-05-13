<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Éditer un employé</h1>

<form method="post" action="<?= base_url('admin/employes/update/' . $employe['id']) ?>" class="mt-4">
    <?= csrf_field() ?>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control" value="<?= $employe['nom'] ?>" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-control" value="<?= $employe['prenom'] ?>" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= $employe['email'] ?>" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="role" class="form-label">Rôle</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="employe" <?= $employe['role'] === 'employe' ? 'selected' : '' ?>>Employé</option>
                    <option value="rh" <?= $employe['role'] === 'rh' ? 'selected' : '' ?>>RH</option>
                    <option value="admin" <?= $employe['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="departement_id" class="form-label">Département</label>
                <select name="departement_id" id="departement_id" class="form-select">
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($departements as $dept): ?>
                    <option value="<?= $dept['id'] ?>" <?= $dept['id'] == $employe['departement_id'] ? 'selected' : '' ?>>
                        <?= $dept['nom'] ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="date_embauche" class="form-label">Date d'embauche</label>
                <input type="date" name="date_embauche" id="date_embauche" class="form-control" value="<?= $employe['date_embauche'] ?>" required>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="<?= base_url('admin/employes') ?>" class="btn btn-secondary">Annuler</a>
    </div>
</form>
<?= $this->endSection() ?>
