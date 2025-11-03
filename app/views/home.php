<section class="hero">
    <h2>Bienvenue sur notre site</h2>
    <p><?php echo $welcome_message; ?></p>

    <?php if (isLoggedIn()): ?>
    <div class="user-welcome">
        <h3>Bonjour <?php echo escape($_SESSION['user_email']); ?> !</h3>
        <p>Vous êtes connecté avec succès.</p>
    </div>
    <?php else: ?>
    <div class="auth-links">
        <a href="<?php echo APP_URL; ?>/login" class="btn btn-primary">Se connecter</a>
        <a href="<?php echo APP_URL; ?>/register" class="btn btn-secondary">S'inscrire</a>
    </div>
    <?php endif; ?>
</section>

<section class="features">
    <h3>Fonctionnalités</h3>
    <div class="feature-grid">
        <div class="feature">
            <h4>✅ Sécurisé</h4>
            <p>Protection contre les injections SQL et XSS</p>
        </div>
        <div class="feature">
            <h4>🚀 Rapide</h4>
            <p>Architecture MVC optimisée</p>
        </div>
        <div class="feature">
            <h4>📱 Responsive</h4>
            <p>Interface adaptée à tous les appareils</p>
        </div>
    </div>
</section>