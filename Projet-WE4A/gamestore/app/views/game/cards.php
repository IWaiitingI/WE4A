<?php if (!empty($games)): ?>
    <?php foreach ($games as $jeu): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="game-card h-100">
                <a href="game-detail.php?id=<?= $jeu['id_jeu'] ?>" class="game-link text-decoration-none text-reset">
                    <div class="game-image-wrapper position-relative overflow-hidden">
                        <img src="<?= htmlspecialchars($jeu['image_url']) ?>"
                             class="card-img-top"
                             alt="<?= htmlspecialchars($jeu['titre']) ?>">
                        <?php if (isset($jeu['stock']) && $jeu['stock'] > 0 && $jeu['stock'] < 5): ?>
                            <div class="badge bg-warning text-dark position-absolute top-0 start-0 m-2">Stock limité</div>
                        <?php endif; ?>
                    </div>
                </a>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= htmlspecialchars($jeu['titre']) ?></h5>
                    <p class="text-secondary small mb-2"><?= htmlspecialchars($jeu['categories_noms'] ?? '') ?></p>
                    <div class="mt-auto">
                        <div class="price-section mb-3">
                            <span class="h4 text-danger fw-bold">
                                <?= number_format($jeu['prix'], 2, ',', ' ') ?>€
                            </span>
                            <?php if (!empty($jeu['ancien_prix']) && $jeu['ancien_prix'] > $jeu['prix']): ?>
                                <span class="text-secondary small ms-2">
                                    <del><?= number_format($jeu['ancien_prix'], 2, ',', ' ') ?>€</del>
                                </span>
                                <span class="badge bg-danger ms-1">
                                    -<?= round((1 - $jeu['prix'] / $jeu['ancien_prix']) * 100) ?>%
                                </span>
                            <?php endif; ?>
                        </div>
                        <button class="btn btn-danger w-100 btn-sm btn-add-to-cart"
                                data-id="<?= $jeu['id_jeu'] ?>"
                                data-title="<?= htmlspecialchars($jeu['titre'], ENT_QUOTES) ?>"
                                data-price="<?= $jeu['prix'] ?>"
                                data-image="<?= htmlspecialchars($jeu['image_url'], ENT_QUOTES) ?>"
                                data-stock="<?= (int)$jeu['stock'] ?>"
                                onclick="addToCart(this)">
                            <i class="fas fa-shopping-cart"></i> Ajouter
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="col-12 text-center py-5">
        <p class="text-secondary">Aucun jeu trouvé pour ces critères.</p>
    </div>
<?php endif; ?>