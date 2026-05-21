<style>
.table-dark-custom { background-color: #1e1e1e; border-radius: 10px; overflow: hidden; }
.img-preview { width: 50px; height: 70px; object-fit: cover; border-radius: 4px; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 px-3">
        <div>
            <h2 class="fw-bold"><i class="fas fa-tasks text-danger me-2"></i>Gestion du Catalogue</h2>
            <p class="text-secondary mb-0">Total : <?= count($jeux) ?> jeux enregistrés</p>
        </div>
        <div>
            <a href="admin_dashboard.php" class="btn btn-outline-light me-2">Retour Dashboard</a>
            <a href="ajouter_jeu.php" class="btn btn-danger"><i class="fas fa-plus"></i> Ajouter un jeu</a>
        </div>
    </div>

    <?php if ($msg === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show bg-success text-white border-0 mx-3">
            Le jeu a été supprimé avec succès.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($msg === 'added'): ?>
        <div class="alert alert-success alert-dismissible fade show bg-success text-white border-0 mx-3">
            Le jeu a été ajouté avec succès.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($msg === 'updated'): ?>
        <div class="alert alert-success alert-dismissible fade show bg-success text-white border-0 mx-3">
            Le jeu a été mis à jour avec succès.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="mx-3">
        <div class="table-responsive table-dark-custom shadow">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead class="table-secondary">
                    <tr>
                        <th class="ps-3">ID</th>
                        <th>Image</th>
                        <th>Titre</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Catégories</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jeux as $jeu): ?>
                        <tr>
                            <td class="ps-3 text-secondary">#<?= $jeu['id_jeu'] ?></td>
                            <td>
                                <img src="<?= htmlspecialchars($jeu['image_url'] ?? 'https://via.placeholder.com/50x70') ?>"
                                     class="img-preview" alt="Poster">
                            </td>
                            <td class="fw-bold"><?= htmlspecialchars($jeu['titre']) ?></td>
                            <td>
                                <span class="text-danger fw-bold"><?= number_format($jeu['prix'], 2) ?>€</span>
                                <?php if ($jeu['ancien_prix']): ?>
                                    <br><small class="text-decoration-line-through text-secondary"><?= number_format($jeu['ancien_prix'], 2) ?>€</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= $jeu['stock'] > 5 ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= $jeu['stock'] ?> en stock
                                </span>
                            </td>
                            <td><small class="text-secondary"><?= htmlspecialchars($jeu['noms_categories'] ?? 'Aucune') ?></small></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="modifier_jeu.php?id=<?= $jeu['id_jeu'] ?>" class="btn btn-sm btn-outline-info" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="admin_gestion_jeux.php?delete_id=<?= $jeu['id_jeu'] ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       title="Supprimer"
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce jeu ?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
