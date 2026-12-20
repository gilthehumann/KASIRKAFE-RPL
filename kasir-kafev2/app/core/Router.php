<?php

declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function get(string $uri, string $controller, string $method): void
    {
        $this->addRoute('GET', $uri, $controller, $method);
    }

    public function post(string $uri, string $controller, string $method): void
    {
        $this->addRoute('POST', $uri, $controller, $method);
    }

    private function addRoute(string $httpMethod, string $uri, string $controller, string $method): void
    {
        $normalizedUri = '/' . trim($uri, '/');
        $this->routes[$httpMethod][$normalizedUri] = [
            'controller' => $controller,
            'method'     => $method,
        ];
    }

    public function dispatch(string $requestUri, string $requestMethod): void
    {
        $url = $_GET['url'] ?? parse_url($requestUri, PHP_URL_PATH);
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $baseDir = str_replace('\\', '/', dirname($scriptName));

        $urlStr = (string) $url;
        if ($scriptName !== '' && str_starts_with($urlStr, $scriptName)) {
            $urlStr = substr($urlStr, strlen($scriptName));
        } elseif ($baseDir !== '/' && $baseDir !== '.' && $baseDir !== '' && str_starts_with($urlStr, $baseDir)) {
            $urlStr = substr($urlStr, strlen($baseDir));
        }

        $normalizedUri = '/' . trim($urlStr, '/');
        $httpMethod = strtoupper($requestMethod);

        if (!isset($this->routes[$httpMethod][$normalizedUri])) {
            http_response_code(404);
            echo "404 - Halaman tidak ditemukan ({$normalizedUri})";
            return;
        }

        $route = $this->routes[$httpMethod][$normalizedUri];
        $controllerName = $route['controller'];
        $actionName = $route['method'];

        if (!class_exists($controllerName)) {
            http_response_code(500);
            die("Controller {$controllerName} belum dibuat.");
        }

        $controllerInstance = new $controllerName();
        if (!method_exists($controllerInstance, $actionName)) {
            http_response_code(500);
            die("Method {$actionName} tidak ditemukan pada {$controllerName}.");
        }

        $controllerInstance->$actionName();
    }
}
