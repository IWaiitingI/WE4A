<!-- admin/orders.php -->
<div class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="fas fa-history text-primary me-2"></i>Historique des commandes</h2>
            <p class="text-secondary mb-0">Toutes les ventes enregistrées sur la plateforme.</p>
        </div>
        <a href="admin_dashboard.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Tableau de bord
        </a>
    </div>

    <?php if (empty($commandes)): ?>
        <div class="alert alert-secondary text-center py-5">
            <i class="fas fa-box-open fa-3x mb-3 d-block text-secondary"></i>
            Aucune commande enregistrée pour le moment.
        </div>
    <?php else: ?>

        <?php
        // Calcul des stats globales
        $totalRevenu = array_sum(array_column($commandes, 'total_ligne'));
        $totalArticles = array_sum(array_column($commandes, 'qty'));
        $uniqueClients = count(array_unique(array_column($commandes, 'user_email')));
        ?>

        <!-- Cartes de stats -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card bg-dark border-secondary p-3 text-center">
                    <div class="text-primary fw-bold fs-4"><?= number_format($totalRevenu, 2, ',', ' ') ?> €</div>
                    <div class="text-secondary small">Chiffre d'affaires total</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark border-secondary p-3 text-center">
                    <div class="text-success fw-bold fs-4"><?= count($commandes) ?></div>
                    <div class="text-secondary small">Lignes de commande</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark border-secondary p-3 text-center">
                    <div class="text-warning fw-bold fs-4"><?= $uniqueClients ?></div>
                    <div class="text-secondary small">Clients uniques</div>
                </div>
            </div>
        </div>

        <!-- Barre de recherche -->
        <div class="mb-3">
            <input type="text" id="searchOrders" class="form-control bg-secondary border-secondary text-white"
                   placeholder="🔍 Filtrer par client, e-mail ou jeu...">
        </div>

        <!-- Tableau -->
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle border-secondary" id="ordersTable">
                <thead class="table-secondary text-dark">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Client</th>
                        <th>E-mail</th>
                        <th>Jeu</th>
                        <th class="text-center">Qté</th>
                        <th class="text-end">Prix unit.</th>
                        <th class="text-end">Total ligne</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commandes as $cmd): ?>
                        <tr>
                            <td class="text-secondary"><?= (int)$cmd['id_com'] ?></td>
                            <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($cmd['date_com']))) ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($cmd['user_nom']) ?></td>
                            <td class="text-secondary small"><?= htmlspecialchars($cmd['user_email']) ?></td>
                            <td><?= htmlspecialchars($cmd['jeu_titre']) ?></td>
                            <td class="text-center">
                                <span class="badge bg-secondary"><?= (int)$cmd['qty'] ?></span>
                            </td>
                            <td class="text-end"><?= number_format((float)$cmd['jeu_prix'], 2, ',', ' ') ?> €</td>
                            <td class="text-end fw-bold text-success">
                                <?= number_format((float)$cmd['total_ligne'], 2, ',', ' ') ?> €
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-secondary text-dark fw-bold">
                        <td colspan="7" class="text-end">Total général :</td>
                        <td class="text-end"><?= number_format($totalRevenu, 2, ',', ' ') ?> €</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
document.getElementById('searchOrders')?.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#ordersTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
