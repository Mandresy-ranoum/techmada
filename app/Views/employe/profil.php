<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Mon profil</h1>

<form method="post" action="<?= base_url('employe/profil/update') ?>" class="mt-4">
    <?= csrf_field() ?>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" class="form-control" value="<?= $employe['nom'] ?>">
        </div>
        <div class="col-md-6">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" id="prenom" class="form-control" value="<?= $employe['prenom'] ?>">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" value="<?= $employe['email'] ?>" disabled>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="password" class="form-label">Nouveau mot de passe (optionnel)</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Laisser vide pour ne pas changer">
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Mettre à jour</button>
</form>
<?= $this->endSection() ?>
