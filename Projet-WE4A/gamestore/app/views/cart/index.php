<style>
.cart-item { background-color: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.5rem; margin-bottom: 1rem; display: flex; gap: 1.5rem; align-items: center; }
.cart-item img { width: 120px; height: 120px; object-fit: cover; border-radius: 6px; }
.cart-item-price { color: var(--accent-red); font-weight: 600; font-size: 1.3rem; }
.quantity-control { display: flex; align-items: center; gap: 0.5rem; margin: 1rem 0; }
.quantity-control button { background-color: var(--secondary-dark); border: 1px solid var(--border-color); color: var(--text-primary); width: 30px; height: 30px; padding: 0; border-radius: 4px; cursor: pointer; }
.quantity-control button:hover { background-color: var(--accent-red); }
.quantity-display { width: 50px; text-align: center; padding: 0.5rem; background-color: var(--secondary-dark); border: 1px solid var(--border-color); border-radius: 4px; }
.cart-summary { background-color: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; padding: 2rem; position: sticky; top: 100px; }
.summary-row { display: flex; justify-content: space-between; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color); }
.summary-row.total { border-bottom: none; padding-bottom: 0; }
.summary-row.total .summary-value { color: var(--accent-red); font-weight: 700; font-size: 1.5rem; }
.btn-checkout { background-color: var(--accent-red); border: none; padding: 1rem; font-weight: 600; font-size: 1.1rem; width: 100%; border-radius: 8px; }
</style>

<main class="container-fluid px-4 py-5">
    <div class="border-bottom border-secondary pb-4 mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="mb-0"><i class="fas fa-shopping-cart text-danger"></i> Votre Panier</h1>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="text-secondary mb-0" id="itemCount">0 article</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div id="cartItems"></div>
            <a href="index.php" class="btn btn-secondary w-100 mt-3">
                <i class="fas fa-arrow-left"></i> Continuer vos achats
            </a>
        </div>
        <div class="col-lg-4">
            <div class="cart-summary">
                <h5 class="mb-3">Résumé de la commande</h5>
                <div class="summary-row"><span>Sous-total</span><span class="summary-value" id="subtotal">0,00€</span></div>
                <div class="summary-row"><span>Livraison</span><span class="summary-value" id="shipping">Gratuit</span></div>
                <div class="summary-row"><span>Réduction</span><span class="summary-value text-success" id="discount">-0,00€</span></div>
                <div class="summary-row total"><span>Total</span><span class="summary-value" id="total">0,00€</span></div>
                <div class="my-3">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control bg-secondary border-secondary text-white" id="promoCode" placeholder="Code promo">
                        <button class="btn btn-outline-secondary" type="button" onclick="applyPromo()"><i class="fas fa-tag"></i> Appliquer</button>
                    </div>
                    <div id="promoMsg" class="small mt-1"></div>
                </div>
                <button class="btn btn-checkout text-white" id="checkoutBtn">
                    <i class="fas fa-lock"></i> Passer la commande
                </button>
                <p class="text-center text-secondary small mt-3 mb-0">
                    <i class="fas fa-shield-alt"></i> Paiement 100% sécurisé
                </p>
            </div>
        </div>
    </div>
</main>

<script>
// Codes promo disponibles
const PROMO_CODES = {
    'GAMER10': 10,
    'SAVE20':  20,
    'WELCOME': 15,
};

let activeDiscount = 0;

function getCart() {
    return JSON.parse(localStorage.getItem('gameCart')) || [];
}

function saveCart(cart) {
    localStorage.setItem('gameCart', JSON.stringify(cart));
    updateCartBadge();
}

function loadCart() {
    const cart      = getCart();
    const container = document.getElementById('cartItems');
    const countEl   = document.getElementById('itemCount');

    if (cart.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5 bg-dark border border-secondary rounded">
                <i class="fas fa-shopping-cart fa-3x text-secondary mb-3"></i>
                <h3 class="text-secondary">Votre panier est vide</h3>
                <a href="index.php" class="btn btn-danger mt-3"><i class="fas fa-arrow-right"></i> Retour à la boutique</a>
            </div>`;
        countEl.textContent = '0 article';
        updateSummary();
        return;
    }

    const totalItems = cart.reduce((n, i) => n + i.quantity, 0);
    countEl.textContent = `${totalItems} article${totalItems > 1 ? 's' : ''}`;

    container.innerHTML = cart.map(item => {
        const atMax = item.stock && item.quantity >= item.stock;
        return `
        <div class="cart-item">
            <img src="${item.image}" alt="${item.title}">
            <div class="flex-grow-1">
                <div class="fw-bold fs-5">${item.title}</div>
                <p class="text-secondary small mb-1">Clé d'activation instantanée</p>
                <div class="quantity-control">
                    <button onclick="updateQuantity('${item.id}', -1)" title="Diminuer">−</button>
                    <span class="quantity-display">${item.quantity}</span>
                    <button onclick="updateQuantity('${item.id}', 1)" title="Augmenter"
                            ${atMax ? 'disabled style="opacity:0.4;cursor:not-allowed;"' : ''}>+</button>
                </div>
                ${atMax ? `<p class="text-warning small mb-1"><i class="fas fa-exclamation-triangle"></i> Stock maximum atteint (${item.stock} dispo)</p>` : `<p class="text-secondary small mb-1">${item.stock ? item.stock - item.quantity + ' restant(s) en stock' : ''}</p>`}
                <div class="cart-item-price">${(item.price * item.quantity).toFixed(2)}€</div>
            </div>
            <button class="btn btn-link text-secondary" onclick="removeItem('${item.id}')" title="Supprimer">
                <i class="fas fa-trash-alt"></i> Supprimer
            </button>
        </div>`;
    }).join('');

    updateSummary();
}

function updateQuantity(id, change) {
    let cart = getCart();
    const item = cart.find(i => i.id == id);
    if (item) {
        if (change > 0 && item.quantity >= (item.stock || Infinity)) {
            showStockWarning(id);
            return;
        }
        item.quantity += change;
        if (item.quantity <= 0) cart = cart.filter(i => i.id != id);
        saveCart(cart);
        loadCart();
    }
}

function showStockWarning(id) {
    const btns = document.querySelectorAll(`[onclick="updateQuantity('${id}', 1)"]`);
    btns.forEach(btn => {
        const orig = btn.textContent;
        btn.textContent = '✗';
        btn.style.background = '#dc3545';
        setTimeout(() => {
            btn.textContent = orig;
            btn.style.background = '';
        }, 1000);
    });
}

function removeItem(id) {
    saveCart(getCart().filter(i => i.id != id));
    loadCart();
}

function updateSummary() {
    const cart     = getCart();
    const subtotal = cart.reduce((s, i) => s + (i.price * i.quantity), 0);
    const discAmt  = subtotal * (activeDiscount / 100);
    const total    = subtotal - discAmt;

    document.getElementById('subtotal').textContent = subtotal.toFixed(2) + '€';
    document.getElementById('discount').textContent = '-' + discAmt.toFixed(2) + '€';
    document.getElementById('total').textContent    = total.toFixed(2) + '€';
}

function applyPromo() {
    const code  = document.getElementById('promoCode').value.trim().toUpperCase();
    const msgEl = document.getElementById('promoMsg');

    if (PROMO_CODES[code] !== undefined) {
        activeDiscount = PROMO_CODES[code];
        msgEl.innerHTML = `<span class="text-success"><i class="fas fa-check-circle"></i> Code appliqué : -${activeDiscount}%</span>`;
        updateSummary();
    } else {
        activeDiscount = 0;
        msgEl.innerHTML = `<span class="text-danger"><i class="fas fa-times-circle"></i> Code invalide</span>`;
        updateSummary();
    }
}

document.getElementById('checkoutBtn').addEventListener('click', async () => {
    const cart = getCart();

    if (cart.length === 0) {
        showToast('Votre panier est vide !', 'warning');
        return;
    }

    const btn = document.getElementById('checkoutBtn');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Traitement…';

    try {
        const resp = await fetch('panier.php?action=checkout', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify({ cart }),
        });

        const result = await resp.json();

        if (result.success) {
            // Vider le panier local
            localStorage.removeItem('gameCart');
            updateCartBadge();

            // Afficher message de succès
            document.getElementById('cartItems').innerHTML = `
                <div class="text-center py-5 bg-dark border border-success rounded">
                    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                    <h3 class="text-success">Commande confirmée !</h3>
                    <p class="text-secondary mt-2">Merci pour votre achat. Vos clés d'activation vous seront envoyées par e-mail.</p>
                    <a href="index.php" class="btn btn-danger mt-3"><i class="fas fa-home"></i> Retour à la boutique</a>
                </div>`;
            document.getElementById('itemCount').textContent = '0 article';
            document.querySelector('.cart-summary').style.display = 'none';

        } else {
            showToast(result.error || 'Une erreur est survenue.', 'danger');
            btn.disabled  = false;
            btn.innerHTML = '<i class="fas fa-credit-card"></i> Commander';
        }

    } catch (e) {
        showToast('Erreur réseau. Veuillez réessayer.', 'danger');
        btn.disabled  = false;
        btn.innerHTML = '<i class="fas fa-credit-card"></i> Commander';
    }
});

function showToast(message, type = 'danger') {
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.style.cssText = 'position:fixed;top:80px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;';
        document.body.appendChild(container);
    }
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} shadow mb-0`;
    toast.style.cssText = 'min-width:280px;animation:fadeIn .2s ease;';
    toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : type === 'warning' ? 'exclamation-triangle' : 'times-circle'} me-2"></i>${message}`;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
}

document.addEventListener('DOMContentLoaded', loadCart);
</script>