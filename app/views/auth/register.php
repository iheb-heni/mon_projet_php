<!-- PAGE D'INSCRIPTION -->
<section class="min-vh-100 d-flex align-items-center bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 70px; height: 70px;">
                                <i class="bi bi-person-plus text-success" style="font-size: 2rem;"></i>
                            </div>
                            <h2 class="fw-bold"><?php echo $title; ?></h2>
                            <p class="text-muted">Créez votre compte gratuitement</p>
                        </div>

                        <form method="POST">
                            <input type="hidden" name="_csrf" value="<?php echo $csrf_token; ?>">

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    <i class="bi bi-envelope"></i> Email
                                </label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email"
                                    required value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES); ?>"
                                    placeholder="votre@email.com">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="bi bi-lock"></i> Mot de passe
                                </label>
                                <input type="password" class="form-control form-control-lg" id="password"
                                    name="password" required minlength="6" placeholder="••••••••">
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i> Minimum 6 caractères
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="confirm_password" class="form-label fw-semibold">
                                    <i class="bi bi-lock-fill"></i> Confirmer le mot de passe
                                </label>
                                <input type="password" class="form-control form-control-lg" id="confirm_password"
                                    name="confirm_password" required placeholder="••••••••">
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-person-plus"></i> S'inscrire
                                </button>
                            </div>
                        </form>

                        <hr class="my-4">

                        <p class="text-center mb-0">
                            Déjà un compte ?
                            <a href="/login" class="text-decoration-none fw-semibold">Se connecter</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>