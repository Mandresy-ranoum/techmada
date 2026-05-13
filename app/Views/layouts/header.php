<?php if (session()->has('employe_id')): ?>
    <div class="d-flex justify-content-end align-items-center px-3 py-2 d-md-none" style="background:var(--white);border-bottom:1px solid var(--border)">
        <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-secondary"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </div>
<?php endif; ?>
