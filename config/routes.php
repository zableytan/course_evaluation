<?php
/**
 * Application Router
 * Handles URL routing and dispatches to controllers
 */

class Router {
    private $routes = [];
    private $middleware = [];
    
    /**
     * Register a GET route
     */
    public function get($path, $handler, $middleware = []) {
        $this->addRoute('GET', $path, $handler, $middleware);
    }
    
    /**
     * Register a POST route
     */
    public function post($path, $handler, $middleware = []) {
        $this->addRoute('POST', $path, $handler, $middleware);
    }
    
    /**
     * Register a PUT route
     */
    public function put($path, $handler, $middleware = []) {
        $this->addRoute('PUT', $path, $handler, $middleware);
    }
    
    /**
     * Register a DELETE route
     */
    public function delete($path, $handler, $middleware = []) {
        $this->addRoute('DELETE', $path, $handler, $middleware);
    }
    
    /**
     * Add route to collection
     */
    private function addRoute($method, $path, $handler, $middleware) {
        // Convert route pattern to regex
        $pattern = preg_replace('/\{([a-zA-Z]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';
        
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler,
            'middleware' => $middleware
        ];
    }
    
    /**
     * Dispatch the current request
     */
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove base path if application is in subdirectory
        $basePath = '/production-management'; // Adjust as needed
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        
        // Remove trailing slash
        $uri = rtrim($uri, '/');
        if (empty($uri)) {
            $uri = '/';
        }
        
        // Find matching route
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            if (preg_match($route['pattern'], $uri, $matches)) {
                // Extract named parameters
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                // Run middleware
                foreach ($route['middleware'] as $middlewareClass) {
                    $middleware = new $middlewareClass();
                    if (!$middleware->handle()) {
                        return; // Middleware stopped execution
                    }
                }
                
                // Call the handler
                $handler = $route['handler'];
                
                if (is_callable($handler)) {
                    // It's a closure/function
                    call_user_func_array($handler, $params);
                } elseif (is_string($handler)) {
                    // It's a controller string like 'SMRController@index'
                    list($controller, $action) = explode('@', $handler);
                    $this->callController($controller, $action, $params);
                } elseif (is_array($handler)) {
                    // It's [ControllerClass, method]
                    $controller = $handler[0];
                    $action = $handler[1];
                    $this->callController($controller, $action, $params);
                }
                
                return;
            }
        }
        
        // No route matched - 404
        $this->handle404();
    }
    
    /**
     * Call controller method
     */
    private function callController($controllerName, $action, $params) {
        $controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';
        
        if (!file_exists($controllerFile)) {
            // Try API controller
            $controllerFile = __DIR__ . '/../api/v1/' . $controllerName . '.php';
        }
        
        if (!file_exists($controllerFile)) {
            throw new Exception("Controller not found: $controllerName");
        }
        
        require_once $controllerFile;
        
        $controller = new $controllerName();
        
        if (!method_exists($controller, $action)) {
            throw new Exception("Method not found: $action in $controllerName");
        }
        
        // Pass parameters to the method
        call_user_func_array([$controller, $action], array_values($params));
    }
    
    /**
     * Handle 404 error
     */
    private function handle404() {
        http_response_code(404);
        
        if ($this->isAjaxRequest()) {
            echo json_encode([
                'success' => false,
                'message' => 'Route not found'
            ]);
        } else {
            require_once __DIR__ . '/../views/errors/404.php';
        }
        
        exit();
    }
    
    /**
     * Check if request is AJAX
     */
    private function isAjaxRequest() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}