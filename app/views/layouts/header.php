<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Mon Projet PHP'; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/css/style.css">
</head>

<body>
    <header>
        <nav>
            <div class="nav-container">
                <h1><a href="<?php echo APP_URL; ?>/home"><?php echo APP_NAME; ?></a></h1>
                <ul>
                    <li><a href="<?php echo APP_URL; ?>/home">Accueil</a></li>
                    <?php if (isLoggedIn()): ?>
                    <li><a href="<?php echo APP_URL; ?>/logout">Déconnexion</a></li>
                    <?php else: ?>
                    <li><a href="<?php echo APP_URL; ?>/login">Connexion</a></li>
                    <li><a href="<?php echo APP_URL; ?>/register">Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <div class="container">
            <?php displayFlash(); ?>