<?php

/**
 * ============================================================================
 * RUTAS WEB — “¿Qué URL hace qué?”
 * ============================================================================
 * Cada línea enlaza:
 *   - un método HTTP (get, post, …)
 *   - una ruta (lo que el usuario escribe después del dominio)
 *   - un controlador y su método: NombreClase@nombreMetodo
 *
 * La clase debe estar en app/Controllers/NombreClase.php
 * Los trozos entre {llaves} son parámetros: /posts/{id} → llega al método como string.
 *
 * Más ayuda: docs/principiantes.md
 * ============================================================================
 */

declare(strict_types=1);

use App\Core\Router;

return static function (Router $router): void {
    // Página de inicio → método index() de HomeController
    $router->get('/', 'HomeController@index');

    // Ejemplo con base de datos: /posts/1, /posts/2, …
    $router->get('/posts/{id}', 'PostController@show');
};
