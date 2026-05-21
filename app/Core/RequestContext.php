<?php

/**
 * Guarda la petición actual para que cualquier controlador pueda usar $this->request()
 * sin pasar el objeto Request a mano en cada método.
 *
 * Se rellena al inicio en Application::run().
 */

declare(strict_types=1);

namespace App\Core;

final class RequestContext
{
    private static ?Request $request = null;

    public static function set(Request $request): void
    {
        self::$request = $request;
    }

    public static function get(): Request
    {
        if (self::$request === null) {
            self::$request = Request::fromGlobals();
        }

        return self::$request;
    }
}
