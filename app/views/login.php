<section class="auth-section">
    <div class="auth-container">
        <h2><?php echo $title; ?></h2>

        <?php if ($title === "Connexion"): ?>
        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>

        <p>Pas de compte ? <a href="<?php echo APP_URL; ?>/register">S'inscrire</a></p>

        <?php else: ?>
        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirmer le mot de passe:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn btn-primary">S'inscrire</button>
        </form>

        <p>Déjà un compte ? <a href="<?php echo APP_URL; ?>/login">Se connecter</a></p>
        <?php endif; ?>
    </div>
</section>