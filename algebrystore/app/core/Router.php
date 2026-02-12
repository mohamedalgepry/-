<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<string,array<string,mixed>> */
    private array $routes = [];

    public function add(string $method, string $uri, callable|array $handler): void
    {
        $this->routes[strtoupper($method)][$uri] = $handler;
    }

    public function dispatch(string $method, string $uri, Container $container): array
    {
        $handler = $this->routes[strtoupper($method)][$uri] ?? null;
        if ($handler === null) {
            return ['status' => 404, 'headers' => ['Content-Type' => 'text/html'], 'body' => '<h1>404</h1>'];
        }

        if (is_array($handler)) {
            [$class, $action] = $handler;
            $controller = new $class($container);
            return $controller->$action();
        }

        return $handler($container);
    }
}
