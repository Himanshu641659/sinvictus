<?php

class Router {
    protected $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function resolve() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        
        // Remove query string
        $position = strpos($path, '?');
        if ($position !== false) {
            $path = substr($path, 0, $position);
        }
        
        if (strlen($path) > 1) {
            $path = rtrim($path, '/');
        }

        // Remove base path if needed (for subdirectory deployment)
        $config = require __DIR__ . '/../config/config.php';
        $basePath = rtrim($config['base_url'] ?? '', '/');
        
        // Auto-detect script directory if basePath doesn't match
        if ($basePath === '' || strpos($path, $basePath) !== 0) {
            $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
            if ($scriptDir !== '' && $scriptDir !== '/' && strpos($path, $scriptDir) === 0) {
                $basePath = $scriptDir;
            }
        }
        
        // Adjust path relative to base path
        if ($basePath !== '' && strpos($path, $basePath) === 0) {
             $path = substr($path, strlen($basePath));
        }

        if ($path === '' || $path === false) $path = '/';

        $callback = $this->routes[$method][$path] ?? false;
        $routeParams = [];

        if ($callback === false && isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $routePattern => $handler) {
                if (strpos($routePattern, '{') !== false) {
                    $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $routePattern);
                    $pattern = '#^' . $pattern . '$#';
                    if (preg_match($pattern, $path, $matches)) {
                        $callback = $handler;
                        foreach ($matches as $key => $val) {
                            if (is_string($key)) {
                                $routeParams[$key] = $val;
                            }
                        }
                        break;
                    }
                }
            }
        }

        if ($callback === false) {
            http_response_code(404);
            echo "Not Found";
            return;
        }

        if (is_string($callback)) {
            return $this->renderView($callback, $routeParams);
        }

        if (is_array($callback)) {
            $controller = new $callback[0]();
            $action = $callback[1];
            return call_user_func_array([$controller, $action], array_values($routeParams));
        }

        echo call_user_func_array($callback, array_values($routeParams));
    }

    public function renderView($view, $params = []) {
        foreach ($params as $key => $value) {
            $$key = $value;
        }
        ob_start();
        include __DIR__ . "/../views/$view.php";
        return ob_get_clean();
    }
}
