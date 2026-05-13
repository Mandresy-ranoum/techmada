<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Gestion des demandes de congé</h1>

<div class="mb-3">
    <a href="<?= base_url('rh/conges?statut=en_attente') ?>" class="btn <?= $statut_actuel === 'en_attente' ? 'btn-primary' : 'btn-outline-primary' ?>">En attente</a>
    <a href="<?= base_url('rh/conges?statut=approuvee') ?>" class="btn <?= $statut_actuel === 'approuvee' ? 'btn-success' : 'btn-outline-success' ?>">Approuvées</a>
    <a href="<?= base_url('rh/conges?statut=refusee') ?>" class="btn <?= $statut_actuel === 'refusee' ? 'btn-danger' : 'btn-outline-danger' ?>">Refusées</a>
</div>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>Employé</th>
            <th>Type</th>
            <th>Du</th>
            <th>Au</th>
            <th>Jours</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($conges as $conge): ?>
        <tr>
            <td><?= $conge['employe_nom'] ?></td>
            <td><?= $conge['type_libelle'] ?></td>
            <td><?= date('d/m/Y', strtotime($conge['date_debut'])) ?></td>
            <td><?= date('d/m/Y', strtotime($conge['date_fin'])) ?></td>
            <td><?= $conge['nb_jours'] ?></td>
            <td>
                <?php $badges = ['en_attente' => 'warning', 'approuvee' => 'success', 'refusee' => 'danger', 'annulee' => 'secondary']; ?>
                <span class="badge bg-<?= $badges[$conge['statut']] ?? 'info' ?>"><?= $conge['statut'] ?></span>
            </td>
            <td>
                <?php if ($conge['statut'] === 'en_attente'): ?>
                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveModal<?= $conge['id'] ?>">Approuver</button>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#refuseModal<?= $conge['id'] ?>">Refuser</button>

                    <!-- Approve Modal -->
                    <div class="modal fade" id="approveModal<?= $conge['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="post" action="<?= base_url('rh/conges/approuver/' . $conge['id']) ?>">
                                <div class="modal-content">
                                    <?= csrf_field() ?>
                                    <div class="modal-header">
                                        <h5 class="modal-title">Approuver le congé</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Approuver le congé de <strong><?= $conge['employe_nom'] ?></strong> ?</p>
                                        <div class="mb-3">
                                            <label for="commentaire" class="form-label">Commentaire (optionnel)</label>
                                            <textarea name="commentaire_rh" class="form-control" rows="2"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-success">Approuver</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Refuse Modal -->
                    <div class="modal fade" id="refuseModal<?= $conge['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="post" action="<?= base_url('rh/conges/refuser/' . $conge['id']) ?>">
                                <div class="modal-content">
                                    <?= csrf_field() ?>
                                    <div class="modal-header">
                                        <h5 class="modal-title">Refuser le congé</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Refuser le congé de <strong><?= $conge['employe_nom'] ?></strong> ?</p>
                                        <div class="mb-3">
                                            <label for="commentaire" class="form-label">Motif du refus</label>
                                            <textarea name="commentaire_rh" class="form-control" rows="2" required></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-danger">Refuser</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
