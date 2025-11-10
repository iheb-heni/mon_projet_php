<?php
namespace App\Core;

use Exception;

class Router {
    private $routes = [];
    private $middlewares = [];
    
    public function add($route, $controller, $method, $middleware = null) {
        $this->routes[$route] = [
            'controller' => $controller, 
            'method' => $method,
            'middleware' => $middleware
        ];
    }
    
    public function addMiddleware($name, $callback) {
        $this->middlewares[$name] = $callback;
    }
    
    public function dispatch($path) {
        // Clean the path
        $path = trim($path, '/');
        
        // Default route
        if (empty($path)) {
            $path = 'home';
        }
        
        // Check if route exists
        if (isset($this->routes[$path])) {
            $route = $this->routes[$path];
            $controllerName = "App\\Controllers\\" . $route['controller'];
            $methodName = $route['method'];
            
            // Check if controller and method exist
            if (class_exists($controllerName) && method_exists($controllerName, $methodName)) {
                
                // Handle middleware if exists
                if ($route['middleware'] && isset($this->middlewares[$route['middleware']])) {
                    $middlewareResult = call_user_func($this->middlewares[$route['middleware']]);
                    if ($middlewareResult === false) {
                        return; // Middleware blocked the request
                    }
                }
                
                $controller = new $controllerName();
                $controller->$methodName();
                return;
            }
        }
        
        // 404 Not Found
        $this->notFound();
    }
    
    private function notFound() {
        http_response_code(404);
        
        if (file_exists(__DIR__ . '/../views/errors/404.php')) {
            $title = "Page non trouvée";
            require_once __DIR__ . '/../views/layouts/header.php';
            require_once __DIR__ . '/../views/errors/404.php';
            require_once __DIR__ . '/../views/layouts/footer.php';
        } else {
            echo "404 - Page not found";
        }
        exit;
    }
    
    // Get all registered routes (useful for debugging)
    public function getRoutes() {
        return $this->routes;
    }
}
?>