<?php

/**
 * Ejemplo mínimo de controlador: solo muestra una vista con datos de prueba.
 *
 * Para añadir páginas: crea un método público y registra la ruta en routes/web.php
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'title' => 'Inicio',
            'message' => 'Base MVC + PDO lista para extender.',
        ]);
    }
}
