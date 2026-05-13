<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:end;gap:1rem;flex-wrap:wrap;margin-bottom:1rem">
    <div>
        <h1 style="margin:0">Vue d'ensemble</h1>
        <p class="td-muted mb-0">Administration</p>
    </div>
    <div class="topbar-actions">
        <a href="<?= base_url('admin/employes/new') ?>" class="btn-forest" style="padding:7px 14px;font-size:.82rem"><i class="bi bi-person-plus"></i> Ajouter un employé</a>
    </div>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-forest"><i class="bi bi-people"></i></div></div>
        <div class="metric-val"><?= $employes_total ?></div>
        <div class="metric-label">Employés actifs</div>
        <div class="metric-sub up"><i class="bi bi-arrow-up-short"></i> +2 ce mois</div>
    </div>
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-amber"><i class="bi bi-hourglass-split"></i></div></div>
        <div class="metric-val"><?= $conges_en_attente ?></div>
        <div class="metric-label">Demandes en attente</div>
    </div>
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-green"><i class="bi bi-calendar-check"></i></div></div>
        <div class="metric-val"><?= $approuvees_ce_mois ?></div>
        <div class="metric-label">Approuvées ce mois</div>
        <div class="metric-sub up"><i class="bi bi-arrow-up-short"></i> +6 vs mois dernier</div>
    </div>
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-blue"><i class="bi bi-building"></i></div></div>
        <div class="metric-val"><?= $departements_total ?></div>
        <div class="metric-label">Départements</div>
    </div>
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-red"><i class="bi bi-person-slash"></i></div></div>
        <div class="metric-val"><?= count($absents_today ?? []) ?></div>
        <div class="metric-label">Absents aujourd'hui</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:1.5rem;align-items:start">

    <div class="data-card" style="margin:0">
        <div class="data-card-head">
            <h3>Demandes récentes</h3>
            <a href="<?= base_url('admin/historique') ?>" style="font-size:.8rem;color:var(--forest);text-decoration:none">Tout voir →</a>
        </div>
        <table class="tbl">
            <thead>
                <tr><th>Employé</th><th>Type</th><th>Durée</th><th>Statut</th></tr>
            </thead>
            <tbody>
                <?php foreach (($recent_conges ?? []) as $conge): ?>
                    <?php
                        $statusClass = match ($conge['statut']) {
                            'en_attente' => 's-attente',
                            'approuvee' => 's-approuvee',
                            'refusee' => 's-refusee',
                            default => 's-annulee',
                        };
                        $typeClass = stripos($conge['type_libelle'] ?? '', 'maladie') !== false ? 't-maladie' : (stripos($conge['type_libelle'] ?? '', 'sp') !== false ? 't-special' : 't-annuel');
                        $avatarClass = stripos($conge['type_libelle'] ?? '', 'maladie') !== false ? 'av-amber' : (stripos($conge['type_libelle'] ?? '', 'sp') !== false ? 'av-blue' : 'av-green');
                    ?>
                    <tr>
                        <td>
                            <div class="profile-row">
                                <div class="avatar <?= $avatarClass ?>" style="width:32px;height:32px;font-size:.7rem"><?= esc($conge['employe_initiales'] ?? '--') ?></div>
                                <div class="profile-info">
                                    <div class="pname"><?= esc($conge['employe_nom'] ?? '') ?></div>
                                    <div class="pdept"><?= esc($conge['departement_nom'] ?? 'N/A') ?></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="type-badge <?= $typeClass ?>"><?= esc($conge['type_libelle'] ?? '') ?></span></td>
                        <td class="td-mono"><?= number_format((float) $conge['nb_jours'], 0) ?> j</td>
                        <td><span class="statut <?= $statusClass ?>"><?= esc($conge['statut']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($recent_conges)): ?>
                    <tr><td colspan="4"><div class="empty"><i class="bi bi-inbox"></i><p>Aucune demande récente.</p></div></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="display:flex;flex-direction:column;gap:1rem">
        <div class="data-card" style="margin:0">
            <div class="data-card-head"><h3><i class="bi bi-person-slash" style="color:var(--muted);margin-right:5px"></i>Absents aujourd'hui</h3></div>
            <div style="padding:.75rem 1.1rem;display:flex;flex-direction:column;gap:.6rem">
                <?php foreach (($absents_today ?? []) as $absent): ?>
                    <div style="display:flex;align-items:center;gap:8px">
                        <div class="avatar av-green" style="width:30px;height:30px;font-size:.65rem"><?= esc($absent['initiales'] ?? '--') ?></div>
                        <div>
                            <div style="font-size:.83rem;font-weight:500;color:var(--ink)"><?= esc($absent['nom'] ?? '') ?></div>
                            <div style="font-size:.72rem;color:var(--muted)"><?= esc($absent['type_libelle'] ?? 'Congé') ?> · retour <?= esc($absent['retour'] ?? '') ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($absents_today)): ?>
                    <div class="empty" style="padding:.5rem 0"><p>Aucun absent aujourd'hui.</p></div>
                <?php endif; ?>
            </div>
        </div>

        <div style="background:#fff8ea;border:1px solid #f5c66b;border-radius:10px;padding:.95rem 1rem;color:#8d5a00">
            <div style="font-size:.82rem;font-weight:600;display:flex;align-items:center;gap:6px;margin-bottom:2px">
                <i class="bi bi-exclamation-triangle"></i>
                <?= count($soldes_critiques ?? []) ?> employés ont un solde critique (&lt; 2 jours).
            </div>
            <a href="<?= base_url('admin/soldes') ?>" style="font-size:.75rem;color:#8d5a00;text-decoration:underline">Voir les soldes →</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>