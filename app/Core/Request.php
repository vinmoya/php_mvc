<?php

/**
 * Representa la petición HTTP actual de forma ordenada (sin leer $_GET/$_POST sueltos en cada sitio).
 *
 * - method: GET, POST, …
 * - path: ruta interna para el Router (sin subcarpeta), p. ej. /posts/3
 * - input('campo'): busca primero en POST y luego en GET (útil en formularios y búsquedas)
 */

declare(strict_types=1);

namespace App\Core;

final class Request
{
    public function __construct(
        public readonly string $method,
        public readonly string $path,
        /** @var array<string, string> */
        public readonly array $query,
        /** @var array<string, mixed> */
        public readonly array $post,
        /** @var array<string, mixed> */
        public readonly array $server,
    ) {
    }

    /** Construye un Request desde las superglobales de PHP (uso normal en web). */
    public static function fromGlobals(): self
    {
        return new self(
            strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'),
            self::resolvePath(),
            $_GET,
            $_POST,
            $_SERVER,
        );
    }

    /**
     * Obtiene la ruta que entiende el Router.
     * Funciona con rewrite (Apache/nginx), PATH_INFO (/index.php/posts/1) y subcarpetas.
     */
    private static function resolvePath(): string
    {
        $pathInfo = $_SERVER['PATH_INFO'] ?? '';
        if (is_string($pathInfo) && $pathInfo !== '') {
            return BasePath::normalize($pathInfo);
        }

        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            $path = '/';
        }

        return BasePath::strip($path);
    }

    public function input(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, $this->post)) {
            return $this->post[$key];
        }
        if (array_key_exists($key, $this->query)) {
            return $this->query[$key];
        }

        return $default;
    }
}
