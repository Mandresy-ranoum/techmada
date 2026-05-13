<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:end;gap:1rem;flex-wrap:wrap;margin-bottom:1rem">
    <div>
        <h1 style="margin:0">Tableau de bord</h1>
        <p class="td-muted mb-0">Bienvenue <strong><?= session()->get('prenom') ?> <?= session()->get('nom') ?></strong></p>
    </div>
    <a href="<?= base_url('employe/conges/new') ?>" class="btn-forest" style="width:auto"><i class="bi bi-plus-lg"></i> Nouvelle demande</a>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-amber"><i class="bi bi-hourglass-split"></i></div></div>
        <div class="metric-val"><?= count(array_filter($conges_recents, fn($c) => $c['statut'] === 'en_attente')) ?></div>
        <div class="metric-label">En attente</div>
    </div>
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-green"><i class="bi bi-check-circle"></i></div></div>
        <div class="metric-val"><?= count(array_filter($conges_recents, fn($c) => $c['statut'] === 'approuvee')) ?></div>
        <div class="metric-label">Approuvées</div>
    </div>
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-forest"><i class="bi bi-calendar-check"></i></div></div>
        <div class="metric-val"><?= array_sum(array_map(fn($s) => (int) $s['jours_restants'], $soldes)) ?></div>
        <div class="metric-label">Jours restants</div>
        <div class="metric-sub">sur <?= array_sum(array_map(fn($s) => (int) $s['jours_attribues'], $soldes)) ?> cette année</div>
    </div>
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-red"><i class="bi bi-x-circle"></i></div></div>
        <div class="metric-val"><?= count(array_filter($conges_recents, fn($c) => $c['statut'] === 'refusee')) ?></div>
        <div class="metric-label">Refusées</div>
    </div>
</div>

<div class="data-card">
    <div class="data-card-head"><h3>Mes soldes de congés — <?= date('Y') ?></h3></div>
    <div style="padding:1rem 1.25rem;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem">
        <?php foreach ($soldes as $solde): ?>
            <?php
                $restants = (float) $solde['jours_restants'];
                $attribues = (float) $solde['jours_attribues'];
                $pris = (float) $solde['jours_pris'];
                $usedPct = $attribues > 0 ? max(0, min(100, ($pris / $attribues) * 100)) : 0;
                $barClass = $restants <= 2 ? 'danger' : ($restants <= 5 ? 'warn' : '');
            ?>
            <div class="solde-card" style="margin:0">
                <div class="solde-header">
                    <span class="solde-type"><?= esc($solde['libelle']) ?></span>
                    <span class="solde-nums"><strong><?= number_format($restants, 0) ?></strong> / <?= number_format($attribues, 0) ?> j</span>
                </div>
                <div class="solde-bar"><div class="solde-fill <?= $barClass ?>" style="width: <?= $usedPct ?>%"></div></div>
                <div class="solde-label"><?= number_format($restants, 0) ?> jours restants · <?= number_format($pris, 0) ?> pris</div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="data-card">
    <div class="data-card-head">
        <h3>Mes dernières demandes</h3>
        <a href="<?= base_url('employe/conges') ?>" style="font-size:.8rem;color:var(--forest);text-decoration:none">Voir tout →</a>
    </div>
    <table class="tbl">
        <thead>
            <tr><th>Type</th><th>Du</th><th>Au</th><th>Durée</th><th>Statut</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php foreach (array_slice($conges_recents, 0, 5) as $conge): ?>
                <?php
                    $typeClass = stripos($conge['type_libelle'], 'maladie') !== false ? 't-maladie' : (stripos($conge['type_libelle'], 'sp') !== false ? 't-special' : 't-annuel');
                    $statusClass = match ($conge['statut']) {
                        'en_attente' => 's-attente',
                        'approuvee' => 's-approuvee',
                        'refusee' => 's-refusee',
                        default => 's-annulee',
                    };
                ?>
                <tr>
                    <td><span class="type-badge <?= $typeClass ?>"><?= esc($conge['type_libelle']) ?></span></td>
                    <td class="td-muted"><?= date('d/m/Y', strtotime($conge['date_debut'])) ?></td>
                    <td class="td-muted"><?= date('d/m/Y', strtotime($conge['date_fin'])) ?></td>
                    <td class="td-mono"><?= number_format((float) $conge['nb_jours'], 0) ?> j</td>
                    <td><span class="statut <?= $statusClass ?>"><?= esc($conge['statut']) ?></span></td>
                    <td>
                        <?php if ($conge['statut'] === 'en_attente'): ?>
                            <form method="post" action="<?= base_url('employe/conges/annuler/' . $conge['id']) ?>" style="display:inline;">
                                <?= csrf_field() ?>
                                <button class="btn-sm btn-cancel" type="submit"><i class="bi bi-x"></i> Annuler</button>
                            </form>
                        <?php else: ?>
                            <span class="td-muted" style="font-size:.75rem">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
