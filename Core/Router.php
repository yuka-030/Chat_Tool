<?php

declare(strict_types=1);

namespace Core;

class Router
{
    protected array $routes = [];

    public function add(string $method, string $path, callable $handler): void
    {
        $method = strtoupper($method);

        $this->routes[$method][] = [
            'pattern' => $path,
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);

        if (!isset($this->routes[$method])) {
            http_response_code(404);
            echo "Not Found (no routes for method)";
            return;
        }

        foreach ($this->routes[$method] as $route) {
            $params = [];

            if ($this->match($route['pattern'], $path, $params)) {
                $handler = $route['handler'];
                $handler(...array_values($params));
                return;
            }
        }

        http_response_code(404);
        echo "Not Found";
    }

    private function match(string $pattern, string $path, array &$params): bool
    {
        $patternParts = explode('/', trim($pattern, '/'));
        $pathParts    = explode('/', trim($path, '/'));

        if (count($patternParts) !== count($pathParts)) {
            return false;
        }

        $params = [];

        foreach ($patternParts as $i => $part) {
            if (preg_match('/^{(.+)}$/', $part, $m)) {
                $name = $m[1];
                $params[$name] = $pathParts[$i];
            } else {
                if ($part !== $pathParts[$i]) {
                    return false;
                }
            }
        }

        return true;
    }
}
