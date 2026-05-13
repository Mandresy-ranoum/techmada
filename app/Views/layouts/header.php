<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">
            <i class="fa-solid fa-building-user me-2"></i>Système RH - Enterprise TechMada
        </span>

        <?php if (session()->has('employe_id')): ?>
            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="text-white top-user-pill">
                    <i class="fa-solid fa-circle-user me-2"></i><?= session()->get('prenom') ?> <?= session()->get('nom') ?>
                </span>
                <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-danger">Déconnexion</a>
            </div>
        <?php endif; ?>
    </div>
</nav>
