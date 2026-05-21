<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * Modelo de ejemplo: una fila de la tabla `posts`.
 *
 * 1) Ejecuta database/schema.sql en MySQL
 * 2) Configura .env (DB_DATABASE, usuario, contraseña)
 * 3) Visita /posts/1 en el navegador
 */
final class Post extends Model
{
    protected string $table = 'posts';
}
