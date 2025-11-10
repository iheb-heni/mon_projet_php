<?php
// Définir le chemin de base de l'application
define('BASE_PATH', dirname(__DIR__));

// Charger la configuration (fichier de config renvoyant un tableau)
// Charger le fichier de configuration PHP (tableau)
$appConfig = require BASE_PATH . '/app/config/config.php';

// Charger et parser le fichier .env si présent, pour surcharger les valeurs
$envPath = BASE_PATH . '/.env';
if (file_exists($envPath)) {
    $envLines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($envLines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        if (!str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v);
        // Normalize keys to lowercase for our $appConfig
        $appConfig[strtolower($k)] = $v;
    // Also set environment variables (always set, including empty values)
    putenv("$k=$v");
    $_ENV[$k] = $v;
    $_SERVER[$k] = $v;
    }
}

// Définir quelques constantes attendues par les vues si elles n'existent pas
if (!defined('APP_NAME')) {
    define('APP_NAME', $appConfig['app_name'] ?? 'Mon Projet PHP');
}
if (!defined('APP_URL')) {
    define('APP_URL', $appConfig['app_url'] ?? '/');
}
if (!defined('APP_ENV')) {
    define('APP_ENV', $appConfig['app_env'] ?? 'production');
}

// Charger l'autoloader
require_once BASE_PATH . '/app/Core/Autoloader.php';
\App\Core\Autoloader::register();

// Activer l'affichage des erreurs en développement
if (true) { // TODO: basé sur APP_ENV
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}

// Charger les helpers
require_once BASE_PATH . '/app/helpers/functions.php';

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// For PHP built-in server: Get path from REQUEST_URI
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);
$path = trim($path, '/');

// Remove 'index.php' if present
$path = str_replace('index.php', '', $path);
$path = trim($path, '/');

// If accessing root, default to home
if (empty($path)) {
    $path = 'home';
}

// Initialize router
$router = new \App\Core\Router();

// Define routes
$router->add('', 'HomeController', 'index');
$router->add('home', 'HomeController', 'index');
$router->add('login', 'UserController', 'login');
$router->add('register', 'UserController', 'register');
$router->add('logout', 'UserController', 'logout');
$router->add('dashboard', 'UserController', 'dashboard');
$router->add('profile/update', 'UserController', 'updateProfile');

// Dispatch the request with the actual path
$router->dispatch($path);
?>