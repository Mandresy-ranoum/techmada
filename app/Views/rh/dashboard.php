<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:end;gap:1rem;flex-wrap:wrap;margin-bottom:1rem">
    <div>
        <h1 style="margin:0">Vue d'ensemble</h1>
        <p class="td-muted mb-0">Responsable RH</p>
    </div>
    <a href="<?= base_url('rh/conges') ?>" class="btn-forest" style="padding:7px 14px;font-size:.82rem"><i class="bi bi-inbox"></i> Demandes à traiter</a>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-amber"><i class="bi bi-hourglass-split"></i></div></div>
        <div class="metric-val"><?= $conges_en_attente ?></div>
        <div class="metric-label">Demandes en attente</div>
    </div>
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-green"><i class="bi bi-calendar-check"></i></div></div>
        <div class="metric-val"><?= $approuvees ?></div>
        <div class="metric-label">Approuvées</div>
    </div>
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-red"><i class="bi bi-x-circle"></i></div></div>
        <div class="metric-val"><?= $refusees ?></div>
        <div class="metric-label">Refusées</div>
    </div>
    <div class="metric">
        <div class="metric-top"><div class="metric-icon mi-blue"><i class="bi bi-people"></i></div></div>
        <div class="metric-val"><?= $employes_total ?></div>
        <div class="metric-label">Employés actifs</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:1.5rem;align-items:start">
    <div class="data-card" style="margin:0">
        <div class="data-card-head">
            <h3>Toutes les demandes</h3>
            <a href="<?= base_url('rh/conges') ?>" style="font-size:.8rem;color:var(--forest);text-decoration:none">Tout voir →</a>
        </div>
        <table class="tbl">
            <thead>
                <tr><th>Employé</th><th>Type</th><th>Période</th><th>Durée</th><th>Solde dispo</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach (($conges ?? []) as $conge): ?>
                    <?php
                        $typeClass = stripos($conge['type_libelle'] ?? '', 'maladie') !== false ? 't-maladie' : (stripos($conge['type_libelle'] ?? '', 'sp') !== false ? 't-special' : 't-annuel');
                        $statusClass = match ($conge['statut']) {
                            'en_attente' => 's-attente',
                            'approuvee' => 's-approuvee',
                            'refusee' => 's-refusee',
                            default => 's-annulee',
                        };
                        $avatarClass = stripos($conge['type_libelle'] ?? '', 'maladie') !== false ? 'av-amber' : (stripos($conge['type_libelle'] ?? '', 'sp') !== false ? 'av-blue' : 'av-green');
                    ?>
                    <tr>
                        <td>
                            <div class="profile-row">
                                <div class="avatar <?= $avatarClass ?>" style="width:32px;height:32px;font-size:.7rem"><?= esc($conge['employe_initiales'] ?? '--') ?></div>
                                <div class="profile-info">
                                    <div class="pname"><?= esc($conge['employe_nom'] ?? '') ?></div>
                                    <div class="pdept"><?= esc($conge['departement_nom'] ?? 'N/A') ?> · <?= date('d/m', strtotime($conge['date_debut'])) ?> → <?= date('d/m', strtotime($conge['date_fin'])) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="type-badge <?= $typeClass ?>"><?= esc($conge['type_libelle'] ?? '') ?></span></td>
                        <td class="td-muted" style="font-size:.8rem"><?= date('d/m/Y', strtotime($conge['date_debut'])) ?> – <?= date('d/m/Y', strtotime($conge['date_fin'])) ?></td>
                        <td class="td-mono"><?= number_format((float) $conge['nb_jours'], 0) ?> j</td>
                        <td>
                            <?php if (isset($conge['solde_dispo'])): ?>
                                <span style="font-family:'DM Mono',monospace;font-size:.82rem;color:<?= $conge['solde_dispo'] < 2 ? 'var(--warn)' : 'var(--success)' ?>;font-weight:500"><?= number_format((float) $conge['solde_dispo'], 0) ?> j</span>
                                <span style="font-size:.72rem;color:var(--muted)"> dispo</span>
                            <?php else: ?>
                                <span style="font-family:'DM Mono',monospace;font-size:.82rem;color:var(--muted)">—</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="statut <?= $statusClass ?>"><?= esc($conge['statut']) ?></span></td>
                        <td>
                            <?php if ($conge['statut'] === 'en_attente'): ?>
                                <div class="action-btns">
                                    <form method="post" action="<?= base_url('rh/conges/approuver/' . $conge['id']) ?>" style="display:inline">
                                        <?= csrf_field() ?>
                                        <button class="btn-sm btn-approve" type="submit"><i class="bi bi-check-lg"></i> Approuver</button>
                                    </form>
                                    <form method="post" action="<?= base_url('rh/conges/refuser/' . $conge['id']) ?>" style="display:inline">
                                        <?= csrf_field() ?>
                                        <button class="btn-sm btn-refuse" type="submit"><i class="bi bi-x-lg"></i> Refuser</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="td-muted" style="font-size:.75rem">Traité</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($conges)): ?>
                    <tr><td colspan="7"><div class="empty"><i class="bi bi-inbox"></i><p>Aucune demande à traiter.</p></div></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="display:flex;flex-direction:column;gap:1rem">
        <div class="data-card" style="margin:0">
            <div class="data-card-head"><h3><i class="bi bi-hourglass-split" style="color:var(--muted);margin-right:5px"></i>Résumé RH</h3></div>
            <div style="padding:.85rem 1.1rem;display:flex;flex-direction:column;gap:.65rem">
                <div style="display:flex;justify-content:space-between;gap:1rem;font-size:.82rem"><span class="td-muted">Total congés</span><strong style="color:var(--ink)"><?= $totalConge ?></strong></div>
                <div style="display:flex;justify-content:space-between;gap:1rem;font-size:.82rem"><span class="td-muted">En attente</span><strong style="color:var(--warn)"><?= $conges_en_attente ?></strong></div>
                <div style="display:flex;justify-content:space-between;gap:1rem;font-size:.82rem"><span class="td-muted">Approuvées</span><strong style="color:var(--success)"><?= $approuvees ?></strong></div>
                <div style="display:flex;justify-content:space-between;gap:1rem;font-size:.82rem"><span class="td-muted">Refusées</span><strong style="color:var(--danger)"><?= $refusees ?></strong></div>
            </div>
        </div>

        <div style="background:#fff8ea;border:1px solid #f5c66b;border-radius:10px;padding:.95rem 1rem;color:#8d5a00">
            <div style="font-size:.82rem;font-weight:600;display:flex;align-items:center;gap:6px;margin-bottom:2px">
                <i class="bi bi-exclamation-triangle"></i>
                Vérifiez les demandes en attente avant la fin de journée.
            </div>
            <a href="<?= base_url('rh/conges') ?>" style="font-size:.75rem;color:#8d5a00;text-decoration:underline">Voir la file RH →</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
