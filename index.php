<?php

/**
 * Entrada cuando el DocumentRoot es /var/www/html (caso habitual en clase).
 *
 * Así http://localhost/MVC/ funciona en nginx y en Apache:
 * no hace falta entrar a /MVC/public/ (esa carpeta sigue siendo la recomendada en producción).
 *
 * Siguiente archivo: public/index.php
 */

declare(strict_types=1);

require __DIR__ . '/public/index.php';
