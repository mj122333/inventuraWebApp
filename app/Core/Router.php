<?php

namespace App\Core;

/**
 * Jednostavan router. Mapira (metoda + putanja) na [Controller::class, 'akcija'].
 * Bazni prefiks (BASE_URL, npr. /inventura2) se automatski skida.
 */
class Router
{
    private array $routes = ['GET' => [], 'POST' => []];
    private $notFound = null;

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$this->clean($path)] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$this->clean($path)] = $handler;
    }

    /** Ista akcija za GET i POST. */
    public function any(string $path, array $handler): void
    {
        $this->get($path, $handler);
        $this->post($path, $handler);
    }

    public function fallback(array $handler): void
    {
        $this->notFound = $handler;
    }

    public function dispatch(string $uri, string $method): void
    {
        $path = $this->normalize($uri);
        $method = $method === 'POST' ? 'POST' : 'GET';

        $handler = $this->routes[$method][$path] ?? null;

        if ($handler === null) {
            http_response_code(404);
            $handler = $this->notFound;
            if ($handler === null) {
                echo '404 - Stranica nije pronađena';
                return;
            }
        }

        [$class, $action] = $handler;
        (new $class())->$action();
    }

    private function clean(string $path): string
    {
        return trim($path, '/');
    }

    private function normalize(string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '';
        $path = rawurldecode($path);

        if (BASE_URL !== '' && strpos($path, BASE_URL) === 0) {
            $path = substr($path, strlen(BASE_URL));
        }
        return trim($path, '/');
    }
}
