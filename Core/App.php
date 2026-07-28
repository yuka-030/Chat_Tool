<?php

declare(strict_types=1);

namespace Core;

use Core\Controller;

class App
{
    /** デフォルトのコントローラクラス名 (文字列) */
    protected string $controllerClass = 'App\\Controllers\\HomeController';

    /** 実際のコントローラインスタンス */
    protected ?Controller $controller = null;

    protected string $method = 'index';
    protected array $params = [];
    protected string $url = '/';

    private Router $router;

    public function __construct()
    {
        $url = $this->parseUrl();

        $this->url = '/' . ($url[3] ?? ''). '/' . ($url[4] ?? ''). '/' . ($url[5] ?? '');

        if (!empty($url[3])) {

            if (ucfirst($url[3]) === 'Users') {
                $candidate = 'App\\Controllers\\UserController';
                $this->controllerClass = $candidate;
                unset($url[3]);

            } elseif (ucfirst($url[3]) === 'Posts') {
                $candidate = 'App\\Controllers\\PostController';
                $this->controllerClass = $candidate;
                unset($url[3]);

            } else {
                $candidate = 'App\\Controllers\\' . ucfirst($url[3]) . 'Controller';

                if (class_exists($candidate)) {
                    $this->controllerClass = $candidate;
                    unset($url[3]);
                }
            }

        }

        $class = $this->controllerClass;
        $this->controller = new $class();

        if (!empty($url[4]) && method_exists($this->controller, $url[4])) {
            $this->method = $url[4];
            unset($url[4]);
        }

        $this->controller->params = $this->params;

        $this->router = new Router();

        $router = $this->router;
        $controller = $this->controller;
        $params     = $this->params;
        require __DIR__ . '/../Routes/web.php';

    }


    public function run(): void
    {
        if ($this->controller === null) {
            throw new \RuntimeException('Controller is not set.');
        }

        $method  = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        $this->router->dispatch($method, $this->url, $this->params);
    }

    private function parseUrl(): array
    {
        if (isset($_GET['url'])) {
            $url = rtrim((string)$_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }
}
