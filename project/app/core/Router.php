<?php
// File: app/core/Router.php

namespace App\Core;

class Router
{
    private $routes = [];
    private $params = [];

    public function get($route, $action)
    {
        $this->addRoute('GET', $route, $action);
    }

    public function post($route, $action)
    {
        $this->addRoute('POST', $route, $action);
    }

    private function addRoute($method, $route, $action)
    {
        $this->routes[] = [
            'method' => $method,
            'route' => $route,
            'action' => $action
        ];
    }

    public function dispatch()
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $requestUri = trim($requestUri, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod) {
                $pattern = $this->convertRouteToRegex($route['route']);

                if (preg_match($pattern, $requestUri, $matches)) {
                    array_shift($matches);
                    $this->params = $matches;
                    $this->callAction($route['action']);
                    return;
                }
            }
        }

        $this->handleNotFound();
    }

    private function convertRouteToRegex($route)
    {
        $route = trim($route, '/');
        $route = preg_replace('/\{([^}]+)\}/', '([^/]+)', $route);
        return '/^' . str_replace('/', '\/', $route) . '$/';
    }

    private function callAction($action)
    {
        list($controller, $method) = explode('@', $action);
        $controllerClass = 'App\\Controllers\\' . $controller;

        if (class_exists($controllerClass)) {
            $controllerInstance = new $controllerClass();
            if (method_exists($controllerInstance, $method)) {
                call_user_func_array([$controllerInstance, $method], $this->params);
            } else {
                $this->handleNotFound();
            }
        } else {
            $this->handleNotFound();
        }
    }

    private function handleNotFound()
    {
        http_response_code(404);
        include APP_PATH . '/views/errors/404.php';
    }
}
