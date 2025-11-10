<?php
namespace App\Helpers;

class Security {
    public static function generateCSRFToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['csrf_token_time'] = time();
        }
        return $_SESSION['csrf_token'];
    }

    public static function validateCSRFToken($token) {
        $config = require __DIR__ . '/../config/config.php';
        if (
            empty($_SESSION['csrf_token']) ||
            empty($_SESSION['csrf_token_time']) ||
            $token !== $_SESSION['csrf_token'] ||
            time() - $_SESSION['csrf_token_time'] > $config['csrf_token_lifetime']
        ) {
            return false;
        }
        return true;
    }

    public static function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitizeInput'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    public static function validatePassword($password) {
        $config = require __DIR__ . '/../config/config.php';
        
        if (strlen($password) < $config['password_min_length']) {
            return false;
        }

        if ($config['password_requires_special'] && !preg_match('/[^a-zA-Z\d]/', $password)) {
            return false;
        }

        if ($config['password_requires_number'] && !preg_match('/\d/', $password)) {
            return false;
        }

        return true;
    }

    public static function generateRandomToken($length = 32) {
        return bin2hex(random_bytes($length));
    }

    public static function rateLimit($key, $maxAttempts, $timeWindow) {
        if (!isset($_SESSION['rate_limits'][$key])) {
            $_SESSION['rate_limits'][$key] = [
                'attempts' => 0,
                'first_attempt' => time()
            ];
        }

        $limit = &$_SESSION['rate_limits'][$key];

        if (time() - $limit['first_attempt'] > $timeWindow) {
            $limit['attempts'] = 0;
            $limit['first_attempt'] = time();
        }

        $limit['attempts']++;

        return $limit['attempts'] <= $maxAttempts;
    }

    public static function validateFileUpload($file, $allowedTypes = null, $maxSize = null) {
        $config = require __DIR__ . '/../config/config.php';
        
        if ($allowedTypes === null) {
            $allowedTypes = $config['allowed_file_types'];
        }
        
        if ($maxSize === null) {
            $maxSize = $config['upload_max_size'];
        }

        // Vérifier la taille
        if ($file['size'] > $maxSize) {
            throw new \Exception("Le fichier est trop volumineux");
        }

        // Vérifier le type
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedTypes)) {
            throw new \Exception("Type de fichier non autorisé");
        }

        // Vérifier si c'est une vraie image si l'extension est une image
        $imageTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($extension, $imageTypes)) {
            if (!getimagesize($file['tmp_name'])) {
                throw new \Exception("Le fichier n'est pas une image valide");
            }
        }

        return true;
    }
}