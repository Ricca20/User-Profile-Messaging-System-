<?php
/**
 * Router Class
 * Handles URL routing and controller/action dispatching
 */

class Router {
    private $routes = [];

    /**
     * Add a GET route
     * @param string $path
     * @param string $controller
     * @param string $action
     */
    public function get($path, $controller, $action) {
        $this->addRoute('GET', $path, $controller, $action);
    }

    /**
     * Add a POST route
     * @param string $path
     * @param string $controller
     * @param string $action
     */
    public function post($path, $controller, $action) {
        $this->addRoute('POST', $path, $controller, $action);
    }

    /**
     * Add route to routes array
     * @param string $method
     * @param string $path
     * @param string $controller
     * @param string $action
     */
    private function addRoute($method, $path, $controller, $action) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }

    /**
     * Dispatch route
     */
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove trailing slash
        $requestUri = rtrim($requestUri, '/');
        if (empty($requestUri)) {
            $requestUri = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && $route['path'] === $requestUri) {
                $this->callAction($route['controller'], $route['action']);
                return;
            }
        }

        // 404 Not Found
        http_response_code(404);
        echo "404 - Page Not Found";
    }

    /**
     * Call controller action
     * @param string $controllerName
     * @param string $actionName
     */
    private function callAction($controllerName, $actionName) {
        $controllerFile = ROOT_PATH . '/controllers/' . $controllerName . '.php';
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            
            $controller = new $controllerName();
            
            if (method_exists($controller, $actionName)) {
                $controller->$actionName();
            } else {
                die("Method {$actionName} not found in {$controllerName}");
            }
        } else {
            die("Controller {$controllerName} not found");
        }
    }
}
