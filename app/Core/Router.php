<?php

/**
 * Enrutador: decide qué controlador ejecutar según la URL y el método (GET, POST…).
 *
 * Flujo típico:
 *  1) routes/web.php registra rutas con $router->get(...) o ->post(...)
 *  2) dispatch() recorre esa lista hasta encontrar coincidencia
 *  3) invokeHandler() instancia el controlador y llama al método (con parámetros {id}, etc.)
 */

declare(strict_types=1);

namespace App\Core;

use App\Exceptions\HttpException;

final class Router
{
    /** Lista interna de rutas registradas (no hace falta tocarla a mano). */
    /** @var list<array{methods: list<string>, pattern: string, regex: string, paramNames: list<string>, handler: string}> */
    private array $routes = [];

    /** Ruta solo para peticiones GET (enlaces, ver página). */
    public function get(string $pattern, string $handler): void
    {
        $this->addRoute(['GET'], $pattern, $handler);
    }

    /** Ruta para envío de formularios u operaciones que cambian datos (POST). */
    public function post(string $pattern, string $handler): void
    {
        $this->addRoute(['POST'], $pattern, $handler);
    }

    /**
     * Varias formas HTTP a la misma ruta (poco habitual al principio).
     *
     * @param list<string> $methods
     */
    public function match(array $methods, string $pattern, string $handler): void
    {
        $this->addRoute($methods, $pattern, $handler);
    }

    /**
     * Normaliza la ruta y convierte {nombre} en parte de una expresión regular.
     *
     * @param list<string> $methods
     */
    private function addRoute(array $methods, string $pattern, string $handler): void
    {
        $pattern = '/' . trim($pattern, '/');
        if ($pattern !== '/') {
            $pattern = rtrim($pattern, '/') ?: '/';
        }

        $paramNames = [];
        $regex = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', static function (array $m) use (&$paramNames): string {
            $paramNames[] = $m[1];

            return '([^/]+)';
        }, $pattern);

        if ($regex === null) {
            throw new \InvalidArgumentException('Patrón de ruta inválido: ' . $pattern);
        }

        $regex = '#^' . $regex . '$#';

        $this->routes[] = [
            'methods' => array_map('strtoupper', $methods),
            'pattern' => $pattern,
            'regex' => $regex,
            'paramNames' => $paramNames,
            'handler' => $handler,
        ];
    }

    /** Busca la primera ruta que coincida; si no hay ninguna, lanza 404. */
    public function dispatch(Request $request): void
    {
        foreach ($this->routes as $route) {
            if (!in_array($request->method, $route['methods'], true)) {
                continue;
            }
            if (!preg_match($route['regex'], $request->path, $matches)) {
                continue;
            }

            $params = [];
            foreach ($route['paramNames'] as $i => $name) {
                $params[$name] = $matches[$i + 1] ?? null;
            }

            $this->invokeHandler($route['handler'], $params);

            return;
        }

        throw new HttpException(404, 'Ruta no encontrada: ' . $request->path);
    }

    /**
     * "HomeController@index" → new HomeController(); $c->index(...)
     *
     * @param array<string, mixed> $params
     */
    private function invokeHandler(string $handler, array $params): void
    {
        if (!str_contains($handler, '@')) {
            throw new \InvalidArgumentException('Handler debe ser Clase@metodo: ' . $handler);
        }
        [$class, $method] = explode('@', $handler, 2);
        $fqcn = str_starts_with($class, '\\') ? $class : 'App\\Controllers\\' . $class;

        if (!class_exists($fqcn)) {
            throw new HttpException(500, 'Controlador no encontrado: ' . $fqcn);
        }

        $controller = new $fqcn();

        if (!method_exists($controller, $method)) {
            throw new HttpException(500, 'Método no encontrado: ' . $fqcn . '::' . $method);
        }

        // ...$params pasa los valores de {id}, {slug}, etc. en el mismo orden que declara el método PHP.
        $controller->{$method}(...$params);
    }
}
