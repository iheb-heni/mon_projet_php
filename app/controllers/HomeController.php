<?php
class HomeController {
    public function index() {
        $title = "Accueil";
        $welcome_message = "Bienvenue sur notre site !";
        
        // Inclure la vue
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/home.php';
        require_once '../app/views/layouts/footer.php';
    }
}
?>