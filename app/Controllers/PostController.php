<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Exceptions\HttpException;
use App\Models\Post;

/**
 * Ejemplo completo: URL con parámetro (/posts/5) + lectura en base de datos.
 *
 * Si la BD no está lista, se muestra una vista amable en lugar de un error crudo.
 */
final class PostController extends Controller
{
    public function show(string $id): void
    {
        if (!ctype_digit($id)) {
            throw new HttpException(404, 'ID inválido');
        }

        try {
            $model = new Post();
            $post = $model->find((int) $id);
        } catch (\Throwable) {
            $this->view('post/error', [
                'title' => 'Base de datos',
                'message' => 'Configura la base de datos y la tabla `posts` (ver README), o revisa la conexión.',
            ], layout: 'main');

            return;
        }

        if ($post === false) {
            throw new HttpException(404, 'Artículo no encontrado');
        }

        $this->view('post/show', [
            'title' => 'Artículo #' . $post['id'],
            'post' => $post,
        ]);
    }
}
