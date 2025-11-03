<?php
// Point d'entrée principal

// Charger manuellement les fichiers nécessaires dans le bon ordre
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/helpers/functions.php';

// Charger manuellement les classes
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/UserController.php';

// Récupérer l'URL demandée
$url = $_GET['url'] ?? 'home';

// Router simple
switch ($url) {
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;
    case 'login':
        $controller = new UserController();
        $controller->login();
        break;
    case 'register':
        $controller = new UserController();
        $controller->register();
        break;
    case 'logout':
        $controller = new UserController();
        $controller->logout();
        break;
    default:
        http_response_code(404);
        echo "Page non trouvée";
        break;
}
?>