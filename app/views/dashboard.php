<section class="py-5">
    <div class="container">
        <!-- En-tête du dashboard -->
        <div class="row mb-4">
            <div class="col">
                <h1 class="display-5 fw-bold">
                    <i class="bi bi-speedometer2 text-primary"></i> Tableau de bord
                </h1>
                <p class="lead text-muted">Bienvenue dans votre espace personnel</p>
            </div>
        </div>

        <!-- Carte de bienvenue -->
        <div class="row mb-4">
            <div class="col">
                <div class="card border-0 shadow-sm bg-primary text-white">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 70px; height: 70px;">
                                    <i class="bi bi-person-circle" style="font-size: 2.5rem;"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-4">
                                <h3 class="mb-2">Bonjour <?php echo escape($_SESSION['user_email']); ?> !</h3>
                                <p class="mb-0 opacity-75">
                                    <i class="bi bi-check-circle"></i> Vous êtes connecté avec succès
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="bi bi-calendar-check text-primary" style="font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="fw-bold mb-1">15</h3>
                        <p class="text-muted mb-0">Jours actifs</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="bi bi-trophy text-success" style="font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="fw-bold mb-1">8</h3>
                        <p class="text-muted mb-0">Objectifs atteints</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="bi bi-graph-up text-info" style="font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="fw-bold mb-1">127</h3>
                        <p class="text-muted mb-0">Points</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="bi bi-star text-warning" style="font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="fw-bold mb-1">4.8</h3>
                        <p class="text-muted mb-0">Note</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="row g-4 mb-4">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4">
                            <i class="bi bi-lightning-fill text-warning"></i> Actions rapides
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <button class="btn btn-outline-primary w-100 p-3 text-start">
                                    <i class="bi bi-file-text"></i>
                                    <span class="ms-2">Nouveau document</span>
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-outline-success w-100 p-3 text-start">
                                    <i class="bi bi-upload"></i>
                                    <span class="ms-2">Télécharger un fichier</span>
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-outline-info w-100 p-3 text-start">
                                    <i class="bi bi-people"></i>
                                    <span class="ms-2">Gérer l'équipe</span>
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-outline-warning w-100 p-3 text-start">
                                    <i class="bi bi-gear"></i>
                                    <span class="ms-2">Paramètres</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4">
                            <i class="bi bi-bell text-danger"></i> Notifications
                        </h5>
                        <div class="d-flex align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-shrink-0">
                                <span class="badge bg-primary rounded-circle" style="width: 10px; height: 10px;"></span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-1 small">Nouveau message reçu</p>
                                <small class="text-muted">Il y a 5 min</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-shrink-0">
                                <span class="badge bg-success rounded-circle" style="width: 10px; height: 10px;"></span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-1 small">Tâche complétée</p>
                                <small class="text-muted">Il y a 1h</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <span class="badge bg-info rounded-circle" style="width: 10px; height: 10px;"></span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-1 small">Mise à jour disponible</p>
                                <small class="text-muted">Il y a 2h</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="row">
            <div class="col">
                <div class="d-flex gap-3 flex-wrap">
                    <a href="/home" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-house-door"></i> Retour à l'accueil
                    </a>
                    <a href="/logout" class="btn btn-outline-danger btn-lg px-4">
                        <i class="bi bi-box-arrow-right"></i> Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>