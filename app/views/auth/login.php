<!-- PAGE DE CONNEXION -->
<section class="min-vh-100 d-flex align-items-center bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 70px; height: 70px;">
                                <i class="bi bi-box-arrow-in-right text-primary" style="font-size: 2rem;"></i>
                            </div>
                            <h2 class="fw-bold"><?php echo $title; ?></h2>
                            <p class="text-muted">Connectez-vous à votre compte</p>
                        </div>

                        <form method="POST">
                            <input type="hidden" name="_csrf" value="<?php echo $csrf_token; ?>">

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    <i class="bi bi-envelope"></i> Email
                                </label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email"
                                    required placeholder="votre@email.com">
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="bi bi-lock"></i> Mot de passe
                                </label>
                                <input type="password" class="form-control form-control-lg" id="password"
                                    name="password" required placeholder="••••••••">
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right"></i> Se connecter
                                </button>
                            </div>
                        </form>

                        <hr class="my-4">

                        <p class="text-center mb-0">
                            Pas de compte ?
                            <a href="/register" class="text-decoration-none fw-semibold">S'inscrire</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>