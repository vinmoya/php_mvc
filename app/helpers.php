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
 * Prefijo de URL (subcarpeta). Se detecta solo; o usa APP_BASE_PATH si está en .env.
 */
function app_url_prefix(): string
{
    return \App\Core\BasePath::prefix();
}

/**
 * Enlace interno respetando Apache/nginx y subcarpetas.
 * Ej.: url_for('/posts/1') → /MVC/posts/1 o /posts/1 según cómo se acceda.
 */
function url_for(string $path = '/'): string
{
    $path = \App\Core\BasePath::normalize($path);
    $prefix = app_url_prefix();
    if ($path === '/') {
        return $prefix === '' ? '/' : $prefix . '/';
    }

    return $prefix . $path;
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
