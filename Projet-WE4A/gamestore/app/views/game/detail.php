<?php
function renderStars(float $rating = 4.5): string {
    $fullStars = floor($rating);
    $hasHalf   = ($rating - $fullStars) >= 0.5;
    $html = '';
    for ($i = 0; $i < 5; $i++) {
        if ($i < $fullStars)              $html .= '<i class="fas fa-star"></i>';
        elseif ($i == $fullStars && $hasHalf) $html .= '<i class="fas fa-star-half-alt"></i>';
        else                              $html .= '<i class="far fa-star"></i>';
    }
    return $html;
}
?>

<style>
.game-header { background: linear-gradient(135deg, #1a1a2e 0%, #2d1b4e 100%); padding: 3rem 0; margin-bottom: 3rem; }
.game-image { width: 100%; max-width: 400px; border-radius: 10px; box-shadow: 0 20px 40px rgba(0,0,0,0.5); margin-bottom: 2rem; }
.game-info-section { background-color: var(--bg-card); border: 1px solid var(--border-color); border-radius: 10px; padding: 2rem; margin-bottom: 2rem; }
.price-large { font-size: 2.5rem; color: var(--accent-red); font-weight: 700; margin: 1.5rem 0; }
.rating { display: flex; align-items: center; gap: 1rem; margin: 1.5rem 0; padding: 1rem; background-color: var(--secondary-dark); border-radius: 8px; }
.stars { color: #ffc107; font-size: 1.2rem; }
.btn-add-large { background-color: var(--accent-red); border: none; padding: 1rem 2rem; font-size: 1.1rem; width: 100%; border-radius: 8px; transition: all 0.3s ease; margin-bottom: 1rem; color: white; }
.spec-item { padding: 1rem; background-color: var(--secondary-dark); border-radius: 6px; border-left: 3px solid var(--accent-red); margin-bottom: 1rem; }
.spec-label { color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem; }
.spec-value { color: var(--text-primary); font-weight: 600; }
</style>

<section class="game-header">
    <div class="container-fluid px-4">
        <div class="row align-items-center">
            <div class="col-lg-4 text-center">
                <img src="<?= htmlspecialchars($jeu['image_url']) ?>" alt="Cover" class="game-image">
            </div>
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3"><?= htmlspecialchars($jeu['titre']) ?></h1>
                <div class="rating">
                    <span class="stars"><?= renderStars($noteMoyenne ?? 0) ?></span>
                    <?php if ($noteMoyenne): ?>
                        <span class="text-secondary">
                            <?= $noteMoyenne ?>/5
                            <span class="ms-1">(<?= count($avis) ?> avis)</span>
                        </span>
                    <?php else: ?>
                        <span class="text-secondary">Aucun avis pour le moment</span>
                    <?php endif; ?>
                </div>
                <div class="price-large"><?= number_format($jeu['prix'], 2, ',', ' ') ?>€</div>
                <p class="lead text-secondary mb-4"><?= htmlspecialchars($jeu['categories_noms'] ?? 'Non classé') ?></p>
                <div class="col-md-8">
                    <button class="btn btn-add-large btn-add-to-cart"
                            data-id="<?= $jeu['id_jeu'] ?>"
                            data-title="<?= htmlspecialchars($jeu['titre'], ENT_QUOTES) ?>"
                            data-price="<?= $jeu['prix'] ?>"
                            data-image="<?= htmlspecialchars($jeu['image_url'], ENT_QUOTES) ?>"
                            data-stock="<?= (int)$jeu['stock'] ?>"
                            onclick="addToCart(this)">
                        <i class="fas fa-shopping-cart"></i> Ajouter au panier
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<main class="container-fluid px-4 py-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="game-info-section">
                <h3 class="mb-3">À propos du jeu</h3>
                <p style="line-height: 1.8; color: var(--text-secondary);">
                    <?= nl2br(htmlspecialchars($jeu['description'])) ?>
                </p>
            </div>
            <div class="game-info-section">
                <h3 class="mb-3">Caractéristiques</h3>
                <div class="row">
                    <div class="col-md-6">
                        <div class="spec-item">
                            <div class="spec-label">Plateformes</div>
                            <div class="spec-value">
                                <?= implode(', ', array_column($plateformes, 'nom_plateforme')) ?: 'N/A' ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="spec-item">
                            <div class="spec-label">Stock disponible</div>
                            <div class="spec-value"><?= (int)$jeu['stock'] ?> unités</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="game-info-section">
                <h4 class="mb-4">Informations rapides</h4>
                <div class="mb-3">
                    <label class="form-label small text-muted">Plateforme</label>
                    <select class="form-select bg-dark text-white border-secondary">
                        <?php foreach ($plateformes as $plat): ?>
                            <option><?= htmlspecialchars($plat['nom_plateforme']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <hr class="border-secondary">
                <div class="d-flex justify-content-between mb-2 small text-secondary">
                    <span>Référence:</span>
                    <span class="text-white">#<?= $jeu['id_jeu'] ?></span>
                </div>
                <div class="d-flex justify-content-between small text-secondary">
                    <span>État:</span>
                    <span class="<?= $jeu['stock'] > 0 ? 'text-success' : 'text-danger' ?>">
                        <?= $jeu['stock'] > 0 ? 'En stock' : 'Rupture' ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Avis -->
    <div class="mt-5">
        <h3 class="mb-4">
            Avis des joueurs
            <?php if ($noteMoyenne): ?>
                <span class="ms-3 fs-5 text-warning">
                    <?= renderStars($noteMoyenne) ?>
                    <span class="text-secondary ms-2"><?= $noteMoyenne ?>/5 (<?= count($avis) ?> avis)</span>
                </span>
            <?php endif; ?>
        </h3>

        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="game-info-section mb-4">
                <h5 class="mb-3">Laisser un avis</h5>
                <?php if ($avisError): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($avisError) ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Note</label>
                        <div class="d-flex gap-2">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="note"
                                           id="note<?= $i ?>" value="<?= $i ?>" required>
                                    <label class="form-check-label text-warning" for="note<?= $i ?>">
                                        <?= $i ?> <i class="fas fa-star"></i>
                                    </label>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Commentaire</label>
                        <textarea class="form-control bg-secondary border-0 text-white" name="commentaire" rows="3"
                                  placeholder="Partagez votre expérience..." required></textarea>
                    </div>
                    <button type="submit" name="submit_avis" class="btn btn-danger">
                        <i class="fas fa-paper-plane"></i> Publier mon avis
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="alert alert-secondary mb-4">
                <a href="connexion.php" class="text-danger fw-bold">Connectez-vous</a> pour laisser un avis.
            </div>
        <?php endif; ?>

        <?php if (count($avis) > 0): ?>
            <?php foreach ($avis as $av): ?>
                <div class="game-info-section mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong class="text-white">
                            <i class="fas fa-user-circle text-danger me-2"></i>
                            <?= htmlspecialchars($av['nom']) ?>
                        </strong>
                        <span class="text-warning">
                            <?= renderStars($av['note']) ?>
                            <span class="text-secondary ms-1"><?= $av['note'] ?>/5</span>
                        </span>
                    </div>
                    <p class="text-secondary mb-0"><?= nl2br(htmlspecialchars($av['com'])) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-secondary text-center py-4">
                <i class="fas fa-comment-slash fa-2x mb-3 d-block"></i>
                Aucun avis pour ce jeu pour l'instant. Soyez le premier !
            </div>
        <?php endif; ?>
    </div>
</main>