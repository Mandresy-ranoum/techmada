<?php
$role = session()->get('role');
$current_uri = current_url();
?>

<div class="sidebar-brand">
    <div class="sidebar-logo-icon">
        <i class="fa-solid fa-briefcase"></i>
    </div>
    <div class="sidebar-brand-name">
        TechMada RH
        <span><?= $role === 'admin' ? 'Administration' : ($role === 'rh' ? 'Espace responsable' : 'Espace employé') ?></span>
    </div>
</div>

<div class="sidebar-section">Menu</div>

<?php if ($role === 'employe'): ?>
    <ul class="sidebar-nav">
        <li><a href="<?= base_url('employe/dashboard') ?>" class="<?= strpos($current_uri, 'employe/dashboard') ? 'active' : '' ?>"><i class="bi bi-grid-1x2"></i> Tableau de bord</a></li>
        <li><a href="<?= base_url('employe/conges') ?>" class="<?= strpos($current_uri, 'employe/conges') ? 'active' : '' ?>"><i class="bi bi-calendar3"></i> Mes demandes</a></li>
        <li><a href="<?= base_url('employe/conges/new') ?>" class="<?= strpos($current_uri, 'employe/conges/new') ? 'active' : '' ?>"><i class="bi bi-plus-circle"></i> Nouvelle demande</a></li>
        <li><a href="<?= base_url('employe/soldes') ?>" class="<?= strpos($current_uri, 'employe/soldes') ? 'active' : '' ?>"><i class="bi bi-wallet2"></i> Mes soldes</a></li>
        <li><a href="<?= base_url('employe/profil') ?>" class="<?= strpos($current_uri, 'employe/profil') ? 'active' : '' ?>"><i class="bi bi-person"></i> Mon profil</a></li>
    </ul>

<?php elseif ($role === 'rh'): ?>
    <ul class="sidebar-nav">
        <li><a href="<?= base_url('rh/dashboard') ?>" class="<?= strpos($current_uri, 'rh/dashboard') ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Tableau de bord</a></li>
        <li><a href="<?= base_url('rh/conges') ?>" class="<?= strpos($current_uri, 'rh/conges') ? 'active' : '' ?>"><i class="bi bi-inbox"></i> Demandes</a></li>
        <li><a href="<?= base_url('rh/soldes') ?>" class="<?= strpos($current_uri, 'rh/soldes') ? 'active' : '' ?>"><i class="bi bi-people"></i> Soldes employés</a></li>
    </ul>

<?php elseif ($role === 'admin'): ?>
    <ul class="sidebar-nav">
        <li><a href="<?= base_url('admin/dashboard') ?>" class="<?= strpos($current_uri, 'admin/dashboard') ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Vue d'ensemble</a></li>
        <li><a href="<?= base_url('admin/employes') ?>" class="<?= strpos($current_uri, 'admin/employes') ? 'active' : '' ?>"><i class="bi bi-people"></i> Employés</a></li>
        <li><a href="<?= base_url('admin/departements') ?>" class="<?= strpos($current_uri, 'admin/departements') ? 'active' : '' ?>"><i class="bi bi-building"></i> Départements</a></li>
        <li><a href="<?= base_url('admin/types') ?>" class="<?= strpos($current_uri, 'admin/types') ? 'active' : '' ?>"><i class="bi bi-tags"></i> Types de congé</a></li>
        <li><a href="<?= base_url('admin/soldes') ?>" class="<?= strpos($current_uri, 'admin/soldes') ? 'active' : '' ?>"><i class="bi bi-sliders"></i> Soldes annuels</a></li>
        <li><a href="<?= base_url('admin/historique') ?>" class="<?= strpos($current_uri, 'admin/historique') ? 'active' : '' ?>"><i class="bi bi-clock-history"></i> Historique</a></li>
    </ul>
<?php endif; ?>

<div class="sidebar-user">
    <div class="s-user-row">
        <div class="avatar <?= $role === 'admin' ? 'av-amber' : ($role === 'rh' ? 'av-blue' : 'av-green') ?>">
            <?= strtoupper(substr((string) session()->get('prenom'), 0, 1) . substr((string) session()->get('nom'), 0, 1)) ?>
        </div>
        <div>
            <div class="user-name"><?= session()->get('prenom') ?> <?= session()->get('nom') ?></div>
            <div class="user-role"><?= $role ?: 'invité' ?></div>
        </div>
        <?php if (session()->has('employe_id')): ?>
            <a href="<?= base_url('logout') ?>" style="margin-left:auto;color:rgba(255,255,255,.25);font-size:1.1rem" title="Déconnexion"><i class="bi bi-box-arrow-right"></i></a>
        <?php endif; ?>
    </div>
</div>
