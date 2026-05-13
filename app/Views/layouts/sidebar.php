<?php
$role = session()->get('role');
$current_uri = current_url();
?>

<div class="menu-title">
    Navigation
</div>

<?php if ($role === 'employe'): ?>
    <a href="<?= base_url('employe/dashboard') ?>" class="nav-link <?= strpos($current_uri, 'employe/dashboard') ? 'active' : '' ?>"><i class="fa-solid fa-chart-line"></i>Tableau de bord</a>
    <a href="<?= base_url('employe/conges') ?>" class="nav-link <?= strpos($current_uri, 'employe/conges') ? 'active' : '' ?>"><i class="fa-solid fa-calendar-days"></i>Mes conges</a>
    <a href="<?= base_url('employe/soldes') ?>" class="nav-link <?= strpos($current_uri, 'employe/soldes') ? 'active' : '' ?>"><i class="fa-solid fa-wallet"></i>Mes soldes</a>
    <a href="<?= base_url('employe/profil') ?>" class="nav-link <?= strpos($current_uri, 'employe/profil') ? 'active' : '' ?>"><i class="fa-solid fa-user-pen"></i>Mon profil</a>

<?php elseif ($role === 'rh'): ?>
    <a href="<?= base_url('rh/dashboard') ?>" class="nav-link <?= strpos($current_uri, 'rh/dashboard') ? 'active' : '' ?>"><i class="fa-solid fa-gauge-high"></i>Tableau de bord</a>
    <a href="<?= base_url('rh/conges') ?>" class="nav-link <?= strpos($current_uri, 'rh/conges') ? 'active' : '' ?>"><i class="fa-solid fa-list-check"></i>Gerer conges</a>
    <a href="<?= base_url('rh/soldes') ?>" class="nav-link <?= strpos($current_uri, 'rh/soldes') ? 'active' : '' ?>"><i class="fa-solid fa-coins"></i>Voir soldes</a>

<?php elseif ($role === 'admin'): ?>
    <a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= strpos($current_uri, 'admin/dashboard') ? 'active' : '' ?>"><i class="fa-solid fa-chart-pie"></i>Tableau de bord</a>
    <a href="<?= base_url('admin/employes') ?>" class="nav-link <?= strpos($current_uri, 'admin/employes') ? 'active' : '' ?>"><i class="fa-solid fa-users"></i>Employes</a>
    <a href="<?= base_url('admin/departements') ?>" class="nav-link <?= strpos($current_uri, 'admin/departements') ? 'active' : '' ?>"><i class="fa-solid fa-sitemap"></i>Departements</a>
    <a href="<?= base_url('admin/types') ?>" class="nav-link <?= strpos($current_uri, 'admin/types') ? 'active' : '' ?>"><i class="fa-solid fa-tags"></i>Types conges</a>
    <a href="<?= base_url('admin/soldes') ?>" class="nav-link <?= strpos($current_uri, 'admin/soldes') ? 'active' : '' ?>"><i class="fa-solid fa-money-check-dollar"></i>Gerer soldes</a>
    <a href="<?= base_url('admin/historique') ?>" class="nav-link <?= strpos($current_uri, 'admin/historique') ? 'active' : '' ?>"><i class="fa-solid fa-clock-rotate-left"></i>Historique</a>
<?php endif; ?>
