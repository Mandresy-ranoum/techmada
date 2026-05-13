<?php
$role = session()->get('role');
$current_uri = current_url();
?>

<div class="mb-4 text-center">
    <h6 class="text-light">Menu</h6>
</div>

<?php if ($role === 'employe'): ?>
    <a href="<?= base_url('employe/dashboard') ?>" class="<?= strpos($current_uri, 'employe/dashboard') ? 'active' : '' ?>">📊 Tableau de bord</a>
    <a href="<?= base_url('employe/conges') ?>" class="<?= strpos($current_uri, 'employe/conges') ? 'active' : '' ?>">📅 Mes congés</a>
    <a href="<?= base_url('employe/soldes') ?>" class="<?= strpos($current_uri, 'employe/soldes') ? 'active' : '' ?>">💰 Mes soldes</a>
    <a href="<?= base_url('employe/profil') ?>" class="<?= strpos($current_uri, 'employe/profil') ? 'active' : '' ?>">👤 Mon profil</a>

<?php elseif ($role === 'rh'): ?>
    <a href="<?= base_url('rh/dashboard') ?>" class="<?= strpos($current_uri, 'rh/dashboard') ? 'active' : '' ?>">📊 Tableau de bord</a>
    <a href="<?= base_url('rh/conges') ?>" class="<?= strpos($current_uri, 'rh/conges') ? 'active' : '' ?>">📋 Gérer congés</a>
    <a href="<?= base_url('rh/soldes') ?>" class="<?= strpos($current_uri, 'rh/soldes') ? 'active' : '' ?>">💰 Voir soldes</a>

<?php elseif ($role === 'admin'): ?>
    <a href="<?= base_url('admin/dashboard') ?>" class="<?= strpos($current_uri, 'admin/dashboard') ? 'active' : '' ?>">📊 Tableau de bord</a>
    <a href="<?= base_url('admin/employes') ?>" class="<?= strpos($current_uri, 'admin/employes') ? 'active' : '' ?>">👥 Employés</a>
    <a href="<?= base_url('admin/departements') ?>" class="<?= strpos($current_uri, 'admin/departements') ? 'active' : '' ?>">🏢 Départements</a>
    <a href="<?= base_url('admin/types') ?>" class="<?= strpos($current_uri, 'admin/types') ? 'active' : '' ?>">📌 Types congés</a>
    <a href="<?= base_url('admin/soldes') ?>" class="<?= strpos($current_uri, 'admin/soldes') ? 'active' : '' ?>">💰 Gérer soldes</a>
    <a href="<?= base_url('admin/historique') ?>" class="<?= strpos($current_uri, 'admin/historique') ? 'active' : '' ?>">📈 Historique</a>
<?php endif; ?>
