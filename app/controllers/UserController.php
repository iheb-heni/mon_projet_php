<?php
class UserController {
    private $userModel;
    
    public function __construct() {
        global $pdo;
        $this->userModel = new User($pdo);
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = escape($_POST['email']);
            $password = $_POST['password'];
            
            $user = $this->userModel->login($email, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                flash("Connexion réussie !", "success");
                redirect('home');
            } else {
                flash("Email ou mot de passe incorrect", "error");
            }
        }
        
        $title = "Connexion";
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/login.php';
        require_once '../app/views/layouts/footer.php';
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = escape($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            
            if ($password !== $confirm_password) {
                flash("Les mots de passe ne correspondent pas", "error");
            } elseif ($this->userModel->register($email, $password)) {
                flash("Inscription réussie ! Vous pouvez maintenant vous connecter.", "success");
                redirect('login');
            } else {
                flash("Erreur lors de l'inscription", "error");
            }
        }
        
        $title = "Inscription";
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/login.php';
        require_once '../app/views/layouts/footer.php';
    }
    
    public function logout() {
        session_destroy();
        redirect('home');
    }
}
?>