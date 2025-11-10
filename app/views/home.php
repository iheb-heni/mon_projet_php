<!-- Hero Section avec gradient -->
<section class="hero-section bg-gradient text-white py-5">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-3 fw-bold mb-4 text-dark">Bienvenue sur notre site</h1>
                <p class="lead mb-4 text-dark"><?php echo $welcome_message; ?></p>

                <?php if (isLoggedIn()): ?>
                <div class="card bg-white bg-opacity-10 backdrop-blur border-0 shadow-lg p-4">
                    <h3 class="h4 mb-3 text-dark">
                        <i class="bi bi-person-circle"></i>
                        Bonjour <?php echo escape($_SESSION['user_email']); ?> !
                    </h3>
                    <p class="mb-3 text-dark">Vous êtes connecté avec succès.</p>
                    <a href="/dashboard" class="btn btn-light btn-lg">
                        <i class="bi bi-speedometer2"></i> Tableau de bord
                    </a>
                </div>
                <?php else: ?>
                <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                    <a href="/login" class="btn btn-light btn-lg px-4">
                        <i class="bi bi-box-arrow-in-right"></i> Se connecter
                    </a>
                    <a href="/register" class="btn btn-light btn-lg px-4">
                        <i class="bi bi-person-plus"></i> S'inscrire
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-6 d-none d-lg-block text-center">
                <i class="bi bi-laptop display-1" style="font-size: 15rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Fonctionnalités</h2>
            <p class="lead text-muted">Des fonctionnalités modernes pour une expérience optimale</p>
        </div>

        <div class="row g-4">
            <!-- Feature 1 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-shield-check text-success" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Sécurisé</h4>
                        <p class="card-text text-muted">Protection contre les injections SQL et XSS. Vos données sont en
                            sécurité avec notre système de sécurité avancé.</p>
                    </div>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-rocket-takeoff text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Rapide</h4>
                        <p class="card-text text-muted">Architecture MVC optimisée pour des performances maximales.
                            Profitez d'une expérience fluide et réactive.</p>
                    </div>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-phone text-info" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Responsive</h4>
                        <p class="card-text text-muted">Interface adaptée à tous les appareils. Accédez à votre compte
                            depuis n'importe où, sur mobile, tablette ou ordinateur.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3">
                <div class="p-4">
                    <h2 class="display-4 fw-bold text-primary">1000+</h2>
                    <p class="text-muted">Utilisateurs actifs</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4">
                    <h2 class="display-4 fw-bold text-success">99.9%</h2>
                    <p class="text-muted">Disponibilité</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4">
                    <h2 class="display-4 fw-bold text-info">24/7</h2>
                    <p class="text-muted">Support</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4">
                    <h2 class="display-4 fw-bold text-warning">5⭐</h2>
                    <p class="text-muted">Note moyenne</p>
                </div>
            </div>
        </div>
    </div>
</section>