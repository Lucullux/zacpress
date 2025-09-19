<?php

class Router {
    protected $routes = [
        'GET' => [],
        'POST' => []
    ];

    public function get($route, $class_method = []) {
        $this->addRoute('GET', $route, $class_method);
    }

    public function post($route, $class_method = []) {
        $this->addRoute('POST', $route, $class_method);
    }

    private function addRoute($method, $route, $class_method) {
        // Replace all placeholders {variable} with regex patterns (?P<variable>[^/]+)
        $regexRoute = preg_replace('/{(\w+)}/', '(?P<\1>[^/]+)', $route);
    
        // Store the regex route pattern and class/method pair
        $this->routes[$method][$regexRoute] = $class_method;
    }

    public function mitte($url) {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = trim(explode('?', $url)[0], '/'); // Remove query string and trim slashes

        // Handle root route
        if ($requestUri === '') {
            $requestUri = '/';
        }
    
        foreach ($this->routes[$requestMethod] as $routePattern => $classMethod) {
            if (preg_match('#^' . $routePattern . '$#', $requestUri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->dispatch($classMethod, $params);
                return;
            }
        }
        
        // If no match, handle 404
        $this->handleNotFound();
    }
    
    private function dispatch($classMethod, $params = []) {
        $class = $classMethod[0];
        $method = $classMethod[1];
    
        if (!class_exists($class)) {
            throw new \Exception("Controller class $class not found");
        }
    
        $controller = new $class();
    
        // Merge named route parameters with GET or POST data
        $requestData = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : $_GET;
        $args = array_merge($params, $requestData);
    
        // Call the method with combined arguments
        call_user_func_array([$controller, $method], [$args]);
    }
    

    private function handleNotFound() {
        http_response_code(404);
        echo "404 - Page Not Found";
    }

    public function getRoutes($type) {
        return $this->routes[$type] ?? [];
    }
}
