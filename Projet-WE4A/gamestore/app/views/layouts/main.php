<?php
$platform = $_GET['platform'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-dark text-white">

    <nav class="navbar navbar-expand-lg navbar-dark bg-darker sticky-top border-bottom border-secondary">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-gamepad text-danger"></i> <span class="text-danger">Game</span>Store
            </a>

            <div class="search-box-wrapper ms-3 flex-grow-1 d-none d-md-block">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control bg-secondary border-0 text-white" id="searchInputTop" placeholder="Rechercher un jeu...">
                    <button class="btn btn-danger" type="button" onclick="updateGames()"><i class="fas fa-search"></i></button>
                </div>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="admin_dashboard.php" class="nav-link text-warning fw-bold">🛠 Admin Panel</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link <?= !($platform ?? null) ? 'active' : '' ?>" href="index.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($platform ?? null) == 'PC' ? 'active' : '' ?>" href="index.php?platform=PC">PC</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($platform ?? null) == 'Console' ? 'active' : '' ?>" href="index.php?platform=Console">Console</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="panier.php" style="position:relative; padding-right:1.2rem;">
                            <span style="position:relative; display:inline-block;">
                                <i class="fas fa-shopping-cart"></i>
                                <span id="cartBadge" style="display:none; position:absolute; top:-8px; right:-10px; background:#dc3545; color:#fff; font-size:0.65rem; font-weight:700; min-width:17px; height:17px; border-radius:50%; text-align:center; line-height:17px;"></span>
                            </span>
                            Panier
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="mes_commandes.php"><i class="fas fa-receipt me-1"></i>Mes commandes</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="connexion.php"><i class="fas fa-sign-in-alt"></i> Connexion</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <?php require dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $content) . '.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // ── Panier global (localStorage) ──────────────────────────────────────────

    function getCart() {
        return JSON.parse(localStorage.getItem('gameCart')) || [];
    }

    function saveCart(cart) {
        localStorage.setItem('gameCart', JSON.stringify(cart));
        updateCartBadge();
    }

    function updateCartBadge() {
        const cart  = getCart();
        const total = cart.reduce((n, i) => n + i.quantity, 0);
        const badge = document.getElementById('cartBadge');
        if (!badge) return;
        if (total > 0) {
            badge.textContent = total;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    }

    function addToCart(btn) {
        const id    = btn.dataset.id;
        const title = btn.dataset.title;
        const price = parseFloat(btn.dataset.price);
        const image = btn.dataset.image;
        const stock = parseInt(btn.dataset.stock) || 0;

        let cart = getCart();
        const existing = cart.find(i => i.id == id);
        const currentQty = existing ? existing.quantity : 0;

        if (currentQty >= stock) {
            // Feedback stock insuffisant
            const original = btn.innerHTML;
            btn.innerHTML  = '<i class="fas fa-times"></i> Stock max atteint';
            btn.disabled   = true;
            btn.classList.remove('btn-danger');
            btn.classList.add('btn-warning');
            setTimeout(() => {
                btn.innerHTML = original;
                btn.disabled  = false;
                btn.classList.add('btn-danger');
                btn.classList.remove('btn-warning');
            }, 1500);
            return;
        }

        if (existing) {
            existing.quantity += 1;
        } else {
            cart.push({ id, title, price, image, quantity: 1, stock });
        }

        saveCart(cart);

        // Feedback visuel sur le bouton
        const original = btn.innerHTML;
        btn.innerHTML  = '<i class="fas fa-check"></i> Ajouté !';
        btn.disabled   = true;
        btn.classList.remove('btn-danger');
        btn.classList.add('btn-success');
        setTimeout(() => {
            btn.innerHTML = original;
            btn.disabled  = false;
            btn.classList.add('btn-danger');
            btn.classList.remove('btn-success');
        }, 1200);
    }

    // Initialisation badge au chargement
    document.addEventListener('DOMContentLoaded', updateCartBadge);
    </script>
</body>
</html>