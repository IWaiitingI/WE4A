<style>
.auth-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 50%, #6366f1 100%); padding: 2rem 0; }
.auth-card { background-color: var(--bg-card); border: 1px solid var(--border-color); border-radius: 15px; max-width: 500px; width: 100%; padding: 3rem; box-shadow: 0 20px 60px rgba(0,0,0,0.5); }
.form-control, .form-select { background-color: var(--secondary-dark) !important; border: 1px solid var(--border-color) !important; color: var(--text-primary) !important; padding: 0.75rem 1rem; border-radius: 8px; }
.form-control:focus { border-color: var(--accent-red) !important; box-shadow: 0 0 0 0.2rem rgba(220,53,69,.25); }
.btn-auth { background-color: var(--accent-red); border: none; padding: 0.75rem 1.5rem; font-weight: 600; width: 100%; border-radius: 8px; }
.password-strength { margin-top: 0.5rem; height: 4px; background-color: var(--border-color); border-radius: 2px; overflow: hidden; }
.password-strength-bar { height: 100%; transition: all 0.3s ease; width: 0%; }
</style>

<div class="auth-container">
    <div class="auth-card">
        <h2 class="text-white fw-bold">Créer un compte</h2>
        <p class="text-muted mb-4">Rejoignez GameStore et commencez à économiser dès maintenant</p>

        <?php if ($success): ?>
            <div class="alert alert-success">
                Compte créé avec succès ! <a href="connexion.php" class="alert-link">Se connecter</a>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" id="registrationForm">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" class="form-control" name="firstName" placeholder="Jean" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" class="form-control" name="lastName" placeholder="Dupont" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Adresse Email</label>
                <input type="email" class="form-control" name="email" placeholder="votre@email.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                <div class="password-strength">
                    <div class="password-strength-bar" id="strengthBar"></div>
                </div>
                <p class="small text-secondary mt-1">Minimum 8 caractères, majuscule, minuscule et chiffre</p>
            </div>
            <div class="mb-3">
                <label class="form-label">Confirmer le mot de passe</label>
                <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="••••••••" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Pays</label>
                <select class="form-select" name="country">
                    <option selected>Sélectionner...</option>
                    <option value="france">France</option>
                    <option value="belgique">Belgique</option>
                    <option value="suisse">Suisse</option>
                    <option value="luxembourg">Luxembourg</option>
                    <option value="other">Autre</option>
                </select>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                <label class="form-check-label" for="terms">
                    J'accepte les <a href="#" class="text-danger text-decoration-none">conditions d'utilisation</a>
                </label>
            </div>
            <button type="submit" class="btn btn-auth btn-lg text-white">Créer mon compte</button>
        </form>

        <div class="text-center mt-3">
            <p class="text-secondary">Déjà inscrit? <a href="connexion.php" class="text-danger fw-bold">Se connecter</a></p>
        </div>
    </div>
</div>

<script>
document.getElementById('password').addEventListener('input', function () {
    const p = this.value, bar = document.getElementById('strengthBar');
    let s = 0;
    if (p.length >= 8) s += 25;
    if (/[a-z]/.test(p)) s += 25;
    if (/[A-Z]/.test(p)) s += 25;
    if (/[0-9]/.test(p)) s += 25;
    bar.style.width = s + '%';
    bar.style.backgroundColor = s < 50 ? '#dc3545' : s < 75 ? '#ffc107' : '#28a745';
});

document.getElementById('registrationForm').addEventListener('submit', function (e) {
    if (document.getElementById('password').value !== document.getElementById('confirmPassword').value) {
        e.preventDefault();
        alert('Les mots de passe ne correspondent pas!');
    }
});
</script>
