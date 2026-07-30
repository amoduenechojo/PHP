<?php

class Router
{
    private $routes = [];

    public function get($path, $handler){
        $this->add('GET', $path, $handler);
    }

    public function post($path, $handler){
        $this->add('POST', $path, $handler);
    }

    public function put($path, $handler){
        $this->add('PUT', $path, $handler);
    }

    public function patch($path, $handler){
        $this->add('PATCH', $path, $handler);
    }

    public function delete($path, $handler){
        $this->add('DELETE', $path, $handler);
    }

    private function add($method, $path, $handler){
        $this->routes[] = ['method' => $method, 'path' => $path, 'handler' => $handler];
    }

    public function dispatch($method, $uri){
        $path = parse_url($uri, PHP_URL_PATH);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '(\d+)', $route['path']);

            if (preg_match("#^{$pattern}$#", $path, $matches)) {
                array_shift($matches);
                call_user_func_array($route['handler'], $matches);
                return;
            }
        }

        header('Content-Type: application/json');
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Route not found.']);
    }
}
