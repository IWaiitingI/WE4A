<style>
.form-container { background-color: #1e1e1e; border-radius: 15px; padding: 30px; border: 1px solid #333; }
.form-control, .form-select { background-color: #2d2d2d !important; border: 1px solid #444 !important; color: #fff !important; }
.form-control:focus { border-color: #dc3545 !important; box-shadow: none !important; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-danger">Ajouter un nouveau jeu</h2>
                <a href="admin_gestion_jeux.php" class="btn btn-outline-light btn-sm">Annuler</a>
            </div>

            <form action="" method="POST" class="form-container shadow">
                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="form-label">Titre du jeu</label>
                        <input type="text" name="titre" class="form-control" placeholder="Ex: Elden Ring" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Prix (€)</label>
                        <input type="number" step="0.01" name="prix" class="form-control" placeholder="59.99" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Résumé du jeu..."></textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">URL de l'image</label>
                        <input type="text" name="image_url" class="form-control" placeholder="https://...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control" value="10" required>
                    </div>
                    <div class="col-md-3 d-flex align-items-end pb-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="nouveau" id="nouveauCheck">
                            <label class="form-check-label" for="nouveauCheck">Nouveauté</label>
                        </div>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Catégories</label>
                        <div class="p-3 border border-secondary rounded" style="max-height:150px;overflow-y:auto;">
                            <?php foreach ($categories as $cat): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="categories[]"
                                           value="<?= $cat['id_cat'] ?>" id="cat<?= $cat['id_cat'] ?>">
                                    <label class="form-check-label" for="cat<?= $cat['id_cat'] ?>"><?= $cat['libelle'] ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Plateformes</label>
                        <div class="p-3 border border-secondary rounded" style="max-height:150px;overflow-y:auto;">
                            <?php foreach ($plateformes as $plat): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="plateformes[]"
                                           value="<?= $plat['id_plateforme'] ?>" id="plat<?= $plat['id_plateforme'] ?>">
                                    <label class="form-check-label" for="plat<?= $plat['id_plateforme'] ?>"><?= $plat['nom_plateforme'] ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-danger w-100 py-2 fw-bold">
                    Enregistrer le jeu dans la base
                </button>
            </form>
        </div>
    </div>
</div>
