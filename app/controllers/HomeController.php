<?php
namespace App\Controllers;

use App\Core\BaseController;

class HomeController extends BaseController {
    public function index() {
        $data = [
            'title' => "Accueil",
            'welcome_message' => "Bienvenue sur notre site !",
            'csrf_token' => $this->generateCsrfToken()
        ];
        
        $this->view('home', $data);
    }
}
?>