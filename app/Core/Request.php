<?php

/**
 * Representa la petición HTTP actual de forma ordenada (sin leer $_GET/$_POST sueltos en cada sitio).
 *
 * - method: GET, POST, …
 * - path: ruta normalizada, p. ej. /posts/3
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
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = self::normalizePublicPath($path);
        $path = self::stripBasePath($path);

        return new self(
            strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'),
            $path,
            $_GET,
            $_POST,
            $_SERVER,
        );
    }

    /**
     * Normaliza la ruta de la URL: siempre empieza por / y sin barra final (excepto la raíz).
     */
    private static function normalizePublicPath(string $path): string
    {
        $path = '/' . trim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/') ?: '/';
        }

        return $path;
    }

    /**
     * Si la app vive en un subdirectorio (p. ej. /MVC/public), quita ese prefijo para el Router.
     * Configura APP_BASE_PATH en .env (ej: /MVC/public sin barra final o con ella, da igual).
     */
    private static function stripBasePath(string $path): string
    {
        $base = trim((string) ($_ENV['APP_BASE_PATH'] ?? ''), '/');
        if ($base === '') {
            return $path;
        }

        $prefix = '/' . $base;
        if (!str_starts_with($path, $prefix)) {
            return $path;
        }

        $rest = substr($path, strlen($prefix));

        return self::normalizePublicPath($rest === '' || $rest === false ? '/' : $rest);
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
