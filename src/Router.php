<?php

class Router {
    protected $routes = [
        'GET' => [],
        'POST' => []
    ];

    public function get($uri, $callback) {
        $this->routes['GET'][$uri] = $callback;
    }

    public function post($uri, $callback) {
        $this->routes['POST'][$uri] = $callback;
    }

    public function dispatch($uri, $method) {
        $path = parse_url($uri, PHP_URL_PATH);
        if ($path === false) {
            $path = '/';
        }

        // Exact match
        if (isset($this->routes[$method][$path])) {
            $callback = $this->routes[$method][$path];
            return $this->invoke($callback);
        }

        // Dynamic routes
        foreach ($this->routes[$method] as $route => $callback) {
            // Convert {param} to regex
            if (strpos($route, '{') !== false) {
                $pattern = '#^' . preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $route) . '$#';

                if (preg_match($pattern, $path, $matches)) {
                    array_shift($matches); // Remove full match
                    return $this->invoke($callback, $matches);
                }
            }
        }

        $this->abort();
    }

    protected function invoke($callback, $params = []) {
        if (is_array($callback)) {
            $controller = new $callback[0]();
            $method = $callback[1];
            return call_user_func_array([$controller, $method], $params);
        }

        return call_user_func_array($callback, $params);
    }

    protected function abort($code = 404) {
        http_response_code($code);
        require __DIR__ . "/../templates/errors/{$code}.php";
        die();
    }
}
