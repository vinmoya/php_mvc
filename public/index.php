<?php

/**
 * ============================================================================
 * FRONT CONTROLLER — Primera parada de cada petición web
 * ============================================================================
 * El navegador solo debe llegar aquí (Apache/Nginx redirige el resto de URLs).
 * Este archivo casi no “hace lógica”: solo carga la aplicación y la ejecuta.
 *
 * Siguiente archivo para leer: ../bootstrap/app.php
 * Guía para principiantes: ../docs/principiantes.md
 * ============================================================================
 */

declare(strict_types=1);

// Crea el objeto Application (ver bootstrap/app.php) y lo pone en marcha.
$app = require dirname(__DIR__) . '/bootstrap/app.php';

$app->run();
