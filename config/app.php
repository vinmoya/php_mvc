<?php

/**
 * Valores generales de la aplicación (nombre, modo debug, URL pública).
 * Los datos vienen del archivo .env (clave APP_*).
 */

declare(strict_types=1);

return [
    'name' => $_ENV['APP_NAME'] ?? 'MVC App',
    'env' => $_ENV['APP_ENV'] ?? 'production',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
    'url' => rtrim($_ENV['APP_URL'] ?? '', '/'),
    /** Ruta bajo el dominio hasta /public, p. ej. MVC/public (sin slashes obligatorios; ver .env) */
    'base_path' => trim((string) ($_ENV['APP_BASE_PATH'] ?? ''), '/'),
];
