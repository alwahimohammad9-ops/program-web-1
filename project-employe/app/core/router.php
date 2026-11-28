<?php

class Router
{
    private $routes = [];

    public function get($path, $callback)
    {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback)
    {
        $this->routes['POST'][$path] = $callback;
    }

    public function dispatch($method, $path)
    {
        if (isset($this->routes[$method][$path])) {
            $callback = $this->routes[$method][$path];

            [$controller, $action] = $callback;

            $object = new $controller();

            if (method_exists($object, $action)) {
                $object->$action();
                return;
            }
        }

        http_response_code(404);
        echo "404 - Halaman tidak ditemukan";
    }
}