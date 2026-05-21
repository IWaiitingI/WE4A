<style>
.auth-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 50%, #6366f1 100%); }
.auth-card { background-color: var(--bg-card); border: 1px solid var(--border-color); border-radius: 15px; max-width: 450px; width: 100%; padding: 3rem; box-shadow: 0 20px 60px rgba(0,0,0,0.5); }
.form-control { background-color: var(--secondary-dark) !important; border: 1px solid var(--border-color) !important; color: var(--text-primary) !important; padding: 0.75rem 1rem; border-radius: 8px; }
.form-control:focus { border-color: var(--accent-red) !important; box-shadow: 0 0 0 0.2rem rgba(220,53,69,.25); }
.btn-auth { background-color: var(--accent-red); border: none; padding: 0.75rem 1.5rem; font-weight: 600; width: 100%; border-radius: 8px; }
.btn-auth:hover { background-color: #c82333; }
.social-login { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem; }
.btn-social { background-color: var(--secondary-dark); border: 1px solid var(--border-color); color: var(--text-primary); padding: 0.6rem; border-radius: 8px; display: flex; align-items: center; justify-content: center; gap: 0.5rem; }
.btn-social:hover { border-color: var(--accent-red); color: var(--accent-red); }
.divider { text-align: center; margin: 2rem 0; position: relative; }
.divider::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background-color: var(--border-color); }
.divider span { background-color: var(--bg-card); padding: 0 1rem; position: relative; color: var(--text-secondary); }
</style>

<div class="auth-container">
    <div class="auth-card">
        <h2 class="text-white fw-bold">Connexion</h2>
        <p class="text-muted mb-4">Connectez-vous pour accéder à votre compte</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 text-center" style="font-size:.85rem;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="social-login">
            <button class="btn btn-social"><i class="fab fa-google"></i> Google</button>
            <button class="btn btn-social"><i class="fab fa-github"></i> GitHub</button>
        </div>

        <div class="divider"><span>Ou connectez-vous</span></div>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Adresse Email</label>
                <input type="email" class="form-control" name="email" placeholder="votre@email.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" class="form-control" name="password" placeholder="••••••••" required>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3 small">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Se souvenir de moi</label>
                </div>
                <a href="#" class="text-secondary text-decoration-none">Mot de passe oublié?</a>
            </div>
            <button type="submit" class="btn btn-auth btn-lg text-white">Connexion</button>
        </form>

        <div class="text-center mt-4">
            <p class="text-secondary">Pas encore de compte? <a href="inscription.php" class="text-danger fw-bold">Créer un compte</a></p>
        </div>
    </div>
</div>
