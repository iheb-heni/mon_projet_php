<?php
namespace App\Core;

use App\Helpers\Security;
use App\Helpers\Logger;
use Exception;

class BaseController {
    protected $logger;
    
    public function __construct() {
        $this->logger = Logger::getInstance();
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    protected function view($view, $data = []) {
        // Extract data to make it accessible in the view
        extract($data);
        
        $viewPath = __DIR__ . "/../views/{$view}.php";
        
        if (file_exists($viewPath)) {
            // Include header, view, and footer
            require_once __DIR__ . "/../views/layouts/header.php";
            require_once $viewPath;
            require_once __DIR__ . "/../views/layouts/footer.php";
        } else {
            throw new Exception("View not found: {$view}");
        }
    }
    
    protected function redirect($url) {
        header("Location: " . APP_URL . "/{$url}");
        exit;
    }
    
    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    protected function validateCsrfToken() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['_csrf'] ?? '';
            
            if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
                http_response_code(419);
                die('CSRF token validation failed');
            }
        }
    }
    
    protected function generateCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    // Check if request is POST
    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    // Check if request is GET
    protected function isGet() {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }
    
    // Get POST data safely
    protected function getPost($key, $default = null) {
        return $_POST[$key] ?? $default;
    }
    
    // Get GET data safely
    protected function getQuery($key, $default = null) {
        return $_GET[$key] ?? $default;
    }

    protected function requireLogin() {
        if (!$this->isLoggedIn()) {
            $this->logger->warning('Tentative d\'accès à une page protégée sans authentification');
            $this->redirect('/login');
        }
    }

    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    protected function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    protected function requireRole($role) {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
            $this->logger->warning('Tentative d\'accès non autorisé', [
                'required_role' => $role,
                'user_role' => $_SESSION['user_role'] ?? 'none'
            ]);
            throw new Exception("Accès non autorisé");
        }
    }

    protected function setFlashMessage($message, $type = 'info') {
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type
        ];
    }

    protected function getFlashMessage() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
?>