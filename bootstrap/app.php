<?php

/**
 * ============================================================================
 * ARRANQUE DE LA APLICACIÓN (bootstrap)
 * ============================================================================
 * Aquí se prepara todo lo que el resto del código necesita, en este orden:
 *  1) Autoload de clases (Composer)
 *  2) Variables de entorno (.env)
 *  3) Configuración general y modo debug
 *  4) Conexión a base de datos (config/database.php)
 *  5) Rutas registradas (routes/web.php)
 *  6) Objeto Request (método GET/POST, URL, formularios…)
 *  7) Devolver un Application listo para ->run()
 *
 * No hace falta memorizar cada línea: sigue los números en los comentarios.
 * ============================================================================
 */

declare(strict_types=1);

use App\Core\Application;
use App\Core\Database;
use App\Core\Request;
use App\Core\Router;

// Carpeta raíz del proyecto (un nivel por encima de /public).
$root = dirname(__DIR__);

// --- 1) Composer: permite escribir "use App\..." sin require manual ---
if (is_file($root . '/vendor/autoload.php')) {
    require $root . '/vendor/autoload.php';
} else {
    throw new RuntimeException(
        'Ejecuta `composer install` en la raíz del proyecto para generar el autoload.'
    );
}

// --- 2) .env: claves como DB_PASSWORD sin guardarlas en el código fuente ---
$envFile = $root . '/.env';
if (is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (!str_contains($line, '=')) {
            continue;
        }
        [$name, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, " \t\"'");
        $_ENV[$name] = $value;
        putenv("{$name}={$value}");
    }
}

// --- 3) Config general (nombre app, debug, URL…) ---
$appConfig = require $root . '/config/app.php';

if (!$appConfig['debug']) {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

// --- 4) Base de datos: PDO se creará la primera vez que haga falta ---
Database::boot(require $root . '/config/database.php');

// --- 5) Rutas: el archivo devuelve una función que recibe el Router ---
$router = new Router();
$routesFile = $root . '/routes/web.php';
if (is_file($routesFile)) {
    $register = require $routesFile;
    if (is_callable($register)) {
        $register($router);
    }
}

// --- 6) Petición actual (desde $_SERVER, $_GET, $_POST) ---
$request = Request::fromGlobals();

// --- 7) Todo listo: index.php llamará a ->run() ---
return new Application($router, $request, $appConfig);
