<?php

/**
 * Detecta el prefijo de URL de la app (subcarpeta) en Apache, nginx o `php -S`.
 *
 * Ejemplos:
 *  - DocumentRoot = public/          → prefijo vacío, rutas / y /posts/1
 *  - http://localhost/MVC/           → prefijo /MVC
 *  - http://localhost/MVC/public/    → prefijo /MVC/public
 *
 * Si APP_BASE_PATH está en .env, se usa ese valor y no se adivina.
 */

declare(strict_types=1);

namespace App\Core;

final class BasePath
{
    private static ?string $prefix = null;

    /** Reinicia la caché (útil en pruebas). */
    public static function reset(): void
    {
        self::$prefix = null;
    }

    /**
     * Prefijo que debe usarse en los enlaces, sin barra final.
     * Ej.: "/MVC" o "/MVC/public" o "".
     */
    public static function prefix(): string
    {
        if (self::$prefix !== null) {
            return self::$prefix;
        }

        $fromEnv = trim((string) ($_ENV['APP_BASE_PATH'] ?? ''), '/');
        if ($fromEnv !== '') {
            self::$prefix = '/' . $fromEnv;

            return self::$prefix;
        }

        self::$prefix = self::detect();

        return self::$prefix;
    }

    /** Quita el prefijo de una ruta de petición para que el Router vea /, /posts/1, etc. */
    public static function strip(string $path): string
    {
        $path = self::normalize($path);

        $candidates = self::candidatePrefixes();
        foreach ($candidates as $prefix) {
            if ($prefix === '') {
                continue;
            }
            if ($path === $prefix) {
                return '/';
            }
            if (str_starts_with($path, $prefix . '/')) {
                $path = self::normalize(substr($path, strlen($prefix)));
                break;
            }
        }

        return self::stripFrontController($path);
    }

    public static function normalize(string $path): string
    {
        $path = '/' . trim(str_replace('\\', '/', $path), '/');
        if ($path !== '/') {
            $path = rtrim($path, '/') ?: '/';
        }

        return $path;
    }

    /** /index.php o /index.php/posts/1 → / o /posts/1 */
    public static function stripFrontController(string $path): string
    {
        if ($path === '/index.php') {
            return '/';
        }
        if (str_starts_with($path, '/index.php/')) {
            return self::normalize(substr($path, strlen('/index.php')));
        }

        return $path;
    }

    /**
     * @return list<string>
     */
    private static function candidatePrefixes(): array
    {
        $prefix = self::prefix();
        $list = $prefix !== '' ? [$prefix] : [];

        $scriptDir = self::scriptDir();
        if ($scriptDir !== '' && !in_array($scriptDir, $list, true)) {
            $list[] = $scriptDir;
        }
        if (str_ends_with($scriptDir, '/public')) {
            $parent = substr($scriptDir, 0, -strlen('/public'));
            if ($parent !== '' && $parent !== '/' && !in_array($parent, $list, true)) {
                $list[] = $parent;
            }
        }

        usort($list, static fn (string $a, string $b): int => strlen($b) <=> strlen($a));

        return $list;
    }

    private static function detect(): string
    {
        $scriptDir = self::scriptDir();
        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $uriPath = self::normalize($uriPath);

        if ($scriptDir === '') {
            return '';
        }

        if ($uriPath === $scriptDir || str_starts_with($uriPath, $scriptDir . '/')) {
            return $scriptDir;
        }

        if (str_ends_with($scriptDir, '/public')) {
            $parent = substr($scriptDir, 0, -strlen('/public'));
            if ($parent !== '' && $parent !== '/' && ($uriPath === $parent || str_starts_with($uriPath, $parent . '/'))) {
                return $parent;
            }
        }

        return $scriptDir;
    }

    private static function scriptDir(): string
    {
        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $dir = str_replace('\\', '/', dirname($script));
        if ($dir === '/' || $dir === '.' || $dir === '\\') {
            return '';
        }

        return rtrim($dir, '/');
    }
}
