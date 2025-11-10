<?php
/**
 * Redirect to URL
 */
function redirect($url) {
    // Use relative URL for better compatibility
    $redirectUrl = "/" . ltrim($url, '/');
    header("Location: " . $redirectUrl);
    exit;
}

// ... keep the rest of your functions the same
/**
 * Escape data to prevent XSS
 */
function escape($data) {
    if (is_array($data)) {
        return array_map('escape', $data);
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Display flash message
 */
function flash($message, $type = 'success') {
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Display flash message if exists
 */
function displayFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        $type = escape($flash['type']);
        $message = escape($flash['message']);
        echo "<div class='alert alert-{$type}'>{$message}</div>";
        unset($_SESSION['flash']);
    }
}

/**
 * Generate random token
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Check if request is AJAX
 */
function isAjax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Sanitize file name
 */
function sanitizeFileName($filename) {
    $filename = preg_replace('/[^a-zA-Z0-9\.\-\_]/', '_', $filename);
    return time() . '_' . $filename;
}

/**
 * Debug function
 */
function debug($data) {
    if (APP_ENV === 'development') {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }
}

/**
 * Get current URL
 */
function currentUrl() {
    return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . 
           "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
}
?>