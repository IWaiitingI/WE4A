<?php
$platform = $filters['platform'] ?? null;
$catId    = $filters['category'] ?? 0;
$search   = $filters['search'] ?? '';
?>

<section class="hero-section position-relative overflow-hidden">
    <div class="hero-background" style="background: linear-gradient(135deg, #1a1a2e 0%, #2d1b4e 100%);"></div>
    <div class="container-fluid h-100 d-flex align-items-center" style="min-height: 350px;">
        <div class="row w-100">
            <div class="col-lg-8 z-3 ps-5">
                <h1 class="display-4 fw-bold text-white mb-3">
                    <?php
                    if ($platform == 'PC')      echo 'Jeux <span class="text-danger">PC</span>';
                    elseif ($platform == 'Console') echo 'Jeux <span class="text-danger">Console</span>';
                    else                        echo 'Les Meilleurs <span class="text-danger">Jeux</span>';
                    ?>
                </h1>
                <p class="lead text-secondary mb-4">Découvrez notre sélection exclusive au meilleur prix avec activation instantanée.</p>
            </div>
        </div>
    </div>
</section>

<main class="py-5">
    <div class="container-fluid px-4">

        <!-- Filtres -->
        <section class="mb-5" id="filters">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" class="form-control bg-secondary border-0 text-white"
                               placeholder="Rechercher un jeu..." id="searchInput"
                               value="<?= htmlspecialchars($search) ?>">
                        <button class="btn btn-danger" type="button" onclick="updateGames()">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select bg-secondary border-0 text-white" id="categorySelect" onchange="updateGames()">
                        <option value="0">Toutes les catégories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id_cat'] ?>"
                                <?= $catId == $cat['id_cat'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['libelle']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select bg-secondary border-0 text-white" id="sortSelect" onchange="updateGames()">
                        <option value="news">Nouveautés</option>
                        <option value="price-asc">Prix : croissant</option>
                        <option value="price-desc">Prix : décroissant</option>
                    </select>
                </div>
            </div>
        </section>

        <!-- Cartes de jeux -->
        <div class="row g-4" id="games-container">
            <?php require __DIR__ . '/cards.php'; ?>
        </div>
    </div>
</main>

<script>
function updateGames() {
    const sort     = document.getElementById('sortSelect').value;
    const category = document.getElementById('categorySelect').value;
    const search   = document.getElementById('searchInput').value
                  || document.getElementById('searchInputTop').value;
    const platform = new URLSearchParams(window.location.search).get('platform') || '';

    const container = document.getElementById('games-container');
    container.style.opacity = '0.5';

    fetch(`script.php?sort=${sort}&category=${category}&search=${encodeURIComponent(search)}&platform=${platform}`)
        .then(res => res.text())
        .then(data => {
            container.innerHTML = data;
            container.style.opacity = '1';
        });
}
</script>
