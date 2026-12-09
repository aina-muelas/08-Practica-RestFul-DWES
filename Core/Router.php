<?php

namespace Core;

use Core\Middleware\Authenticated;
use Core\Middleware\Guest;
use Core\Middleware\Middleware;

class Router
{
    protected $routes = [];

    public function add($method, $uri, $controller, $action = null)
    {
        $this->routes[] = [
            'action' => $action,
            'uri' => $uri,
            'controller' => $controller,
            'method' => $method,
            'middleware' => null
        ];

        return $this;
    }

    public function get($uri, $controller, $action = null)
    {
        return $this->add('GET', $uri, $controller, $action);
    }

    public function post($uri, $controller, $action = null)
    {
        return $this->add('POST', $uri, $controller, $action);
    }

    public function delete($uri, $controller, $action = null)
    {
        return $this->add('DELETE', $uri, $controller, $action);
    }

    public function patch($uri, $controller, $action = null)
    {
        return $this->add('PATCH', $uri, $controller, $action);
    }

    public function put($uri, $controller, $action = null)
    {
        return $this->add('PUT', $uri, $controller, $action);
    }

    public function only($key)
    {
        $this->routes[array_key_last($this->routes)]['middleware'] = $key;

        return $this;
    }

    public function route($uri, $method)
    {
        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === strtoupper($method)) {
                Middleware::resolve($route['middleware']);

                if ($route['action']) {
                    $classeNeta = str_replace('.php', '', $route['controller']);
                    $controller = new $classeNeta();
                    $action = $route['action'];

                    return $controller->$action();
                }

                return require base_path('Http/controllers/' . $route['controller']);
            }
        }

        $this->abort();
    }

    public function previousUrl()
    {
        return $_SERVER['HTTP_REFERER'];
    }

    protected function abort($code = 404)
    {
        http_response_code($code);

        require base_path("views/{$code}.php");

        die();
    }
}
