<?php

/**
 * Funciones de ayuda cargadas automáticamente por Composer (ver composer.json → "files").
 *
 * - e(), url_for() → vistas y enlaces con subcarpeta (APP_BASE_PATH)
 * - csrf_*     → protección básica en formularios (requiere session_start implícito en csrf_token)
 */

declare(strict_types=1);

/** Escapa salida HTML: úsalo al mostrar datos del usuario o de la base de datos. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Prefijo de URL cuando la app no está en la raíz del dominio (ver APP_BASE_PATH en .env).
 * Ej.: /MVC/public  o cadena vacía si el document root ya es la carpeta public/.
 */
function app_url_prefix(): string
{
    $base = trim((string) ($_ENV['APP_BASE_PATH'] ?? ''), '/');

    return $base === '' ? '' : '/' . $base;
}

/**
 * Enlace interno respetando subcarpeta. Ej.: url_for('/posts/1') → /MVC/public/posts/1
 */
function url_for(string $path = '/'): string
{
    $path = '/' . ltrim($path, '/');
    if ($path !== '/') {
        $path = rtrim($path, '/') ?: '/';
    }

    return app_url_prefix() . $path;
}

/** Genera o reutiliza un token secreto guardado en sesión (para validar formularios POST). */
function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

/** Inserta en el formulario: <?= csrf_field() ?> */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/** Comprueba que el POST trae el mismo token (evita envíos desde sitios externos). */
function csrf_verify(?string $token): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $session = $_SESSION['_csrf'] ?? '';

    return is_string($token) && $session !== '' && hash_equals($session, $token);
}
