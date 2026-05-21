<?php

/**
 * Controlador base (la “C” de MVC).
 *
 * Tus controladores extienden esta clase y definen métodos públicos que el Router llama.
 * Aquí tienes atajos para: mostrar vistas, redirigir, leer la petición o responder JSON.
 */

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    /** Datos del navegador (URL, GET, POST…) preparados en un objeto. */
    protected function request(): Request
    {
        return RequestContext::get();
    }

    /**
     * Renderiza app/Views/$template.php (puntos = carpetas: 'home/index' → Views/home/index.php).
     * $data son variables disponibles en la vista. $layout envuelve la vista en layouts/main.php.
     */
    protected function view(string $template, array $data = [], ?string $layout = 'main'): void
    {
        View::render($template, $data, $layout);
    }

    /** Redirige el navegador a otra URL (después de guardar un formulario, por ejemplo). */
    protected function redirect(string $url, int $code = 302): never
    {
        header('Location: ' . $url, true, $code);
        exit;
    }

    /**
     * Respuesta JSON (útil si más adelante expones una API en el mismo proyecto).
     *
     * @param array<string, mixed> $data
     */
    protected function json(array $data, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        exit;
    }
}
