<!-- cart/my_orders.php -->
<div class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="fas fa-receipt text-danger me-2"></i>Mes commandes</h2>
            <p class="text-secondary mb-0">Bonjour <?= htmlspecialchars($_SESSION['nom']) ?>, voici l'historique de vos achats.</p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour à la boutique
        </a>
    </div>

    <?php if (empty($commandes)): ?>
        <div class="text-center py-5">
            <i class="fas fa-box-open fa-4x text-secondary mb-3 d-block"></i>
            <h5 class="text-secondary">Vous n'avez pas encore passé de commande.</h5>
            <a href="index.php" class="btn btn-danger mt-3">Découvrir les jeux</a>
        </div>
    <?php else: ?>

        <?php
        $totalDepense = array_sum(array_column($commandes, 'total_ligne'));
        ?>

        <!-- Résumé -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card bg-dark border-secondary p-3 text-center">
                    <div class="text-danger fw-bold fs-4"><?= count($commandes) ?></div>
                    <div class="text-secondary small">Achat<?= count($commandes) > 1 ? 's' : '' ?> effectué<?= count($commandes) > 1 ? 's' : '' ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark border-secondary p-3 text-center">
                    <div class="text-success fw-bold fs-4"><?= number_format($totalDepense, 2, ',', ' ') ?> €</div>
                    <div class="text-secondary small">Total dépensé</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark border-secondary p-3 text-center">
                    <div class="text-warning fw-bold fs-4">
                        <?= array_sum(array_column($commandes, 'qty')) ?>
                    </div>
                    <div class="text-secondary small">Jeu<?= array_sum(array_column($commandes, 'qty')) > 1 ? 'x' : '' ?> commandé<?= array_sum(array_column($commandes, 'qty')) > 1 ? 's' : '' ?></div>
                </div>
            </div>
        </div>

        <!-- Liste des commandes -->
        <div class="d-flex flex-column gap-3">
            <?php foreach ($commandes as $cmd): ?>
                <div class="card bg-dark border-secondary">
                    <div class="card-body d-flex align-items-center gap-4">
                        <!-- Image du jeu -->
                        <?php if (!empty($cmd['image_url'])): ?>
                            <img src="<?= htmlspecialchars($cmd['image_url']) ?>"
                                 alt="<?= htmlspecialchars($cmd['jeu_titre']) ?>"
                                 class="rounded"
                                 style="width:80px; height:60px; object-fit:cover; flex-shrink:0;">
                        <?php else: ?>
                            <div class="rounded bg-secondary d-flex align-items-center justify-content-center"
                                 style="width:80px; height:60px; flex-shrink:0;">
                                <i class="fas fa-gamepad text-muted"></i>
                            </div>
                        <?php endif; ?>

                        <!-- Infos -->
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-semibold"><?= htmlspecialchars($cmd['jeu_titre']) ?></h6>
                            <div class="text-secondary small">
                                <i class="fas fa-calendar-alt me-1"></i>
                                <?= date('d/m/Y à H:i', strtotime($cmd['date_com'])) ?>
                                &nbsp;·&nbsp;
                                Quantité : <strong><?= (int)$cmd['qty'] ?></strong>
                                &nbsp;·&nbsp;
                                Prix unit. : <strong><?= number_format((float)$cmd['jeu_prix'], 2, ',', ' ') ?> €</strong>
                            </div>
                        </div>

                        <!-- Total ligne -->
                        <div class="text-end" style="flex-shrink:0;">
                            <div class="text-success fw-bold fs-5">
                                <?= number_format((float)$cmd['total_ligne'], 2, ',', ' ') ?> €
                            </div>
                            <div class="text-secondary small">Total</div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>
