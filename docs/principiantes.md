# Guía para quien empieza con PHP y MVC

Este proyecto usa **PHP moderno** (tipado estricto, clases, espacio de nombres `App\...`). Si vienes de PHP en **un solo archivo** sin estructura de carpetas, la clave es: **cada archivo tiene un rol** y el flujo siempre sigue el mismo camino.

## Orden sugerido para leer el código (primera vez)

1. **`public/index.php`** — Punto de entrada: solo arranca la app.
2. **`bootstrap/app.php`** — Aquí se “prepara todo”: Composer, `.env`, base de datos, rutas y objeto `Application`.
3. **`routes/web.php`** — Lista de URLs y qué controlador las atiende.
4. **`app/Core/Router.php`** — Cómo se elige la ruta correcta.
5. **`app/Core/Application.php`** — Ejecuta el router y muestra errores amigables.
6. **`app/Controllers/HomeController.php`** — Ejemplo de controlador (la **C** de MVC).
7. **`app/Core/Controller.php`** — Métodos útiles: `view()`, `redirect()`, `request()`.
8. **`app/Core/View.php`** y **`app/Views/...`** — La **V** de MVC (HTML).
9. **`app/Core/Database.php`** y **`app/Core/Model.php`** — La **M** de MVC (datos con PDO).
10. **`app/Models/Post.php`** y **`app/Controllers/PostController.php`** — Ejemplo con base de datos.

Después lee **`docs/flujo-de-una-peticion.md`** para el recorrido HTTP, y **`docs/diccionario-de-datos.md`** para el significado de cada archivo y término.

## Glosario rápido

| Término | Significado sencillo |
|--------|----------------------|
| **MVC** | *Model* (datos), *View* (pantalla), *Controller* (orquesta entre ambos). |
| **Ruta** | La parte de la URL que la app reconoce, p. ej. `/` o `/posts/1`. |
| **Controlador** | Clase que responde a una ruta: recibe la petición y decide qué vista o datos mostrar. |
| **Modelo** | Clase que habla con la base de datos (consultas preparadas con PDO). |
| **Vista** | Archivo PHP que genera HTML; usa `e()` para escapar texto y evitar XSS. |
| **PDO** | Capa de PHP para conectar con la base de datos de forma segura (preparar consultas). |
| **Front controller** | Un solo archivo (`public/index.php`) recibe todas las peticiones; el servidor redirige el resto hacia él. |
| **`.env`** | Archivo local con datos sensibles (contraseña de BD); **no** se sube a Git en proyectos reales. |

## Árbol de carpetas (qué es cada cosa)

```
MVC/
├── public/              ← Lo único “expuesto” al navegador (idealmente)
│   └── index.php        ← Primera línea que se ejecuta
├── bootstrap/           ← Arranque: carga config y rutas
├── routes/              ← “Si la URL es X, llama a Y”
├── config/              ← Valores de aplicación y base de datos (leen .env)
├── app/
│   ├── Core/            ← Motor MVC (no borres sin saber qué haces)
│   ├── Controllers/     ← Tus pantallas / acciones (empieza aquí al ampliar)
│   ├── Models/          ← Tablas de la base de datos (uno por tabla o recurso)
│   ├── Views/           ← Plantillas HTML
│   └── helpers.php      ← Funciones globales: e(), CSRF, etc.
├── database/            ← SQL de ejemplo
└── docs/                ← Textos de ayuda (como este archivo)
```

## Errores muy comunes al principio

- **Olvidar `composer install`** → falta `vendor/autoload.php` y PHP no encuentra las clases.
- **No copiar `.env`** → la base de datos no tiene usuario/clave correctos.
- **403 en `http://localhost/MVC/`:** ya no debería ocurrir (hay `index.php` en la raíz). Si sigue, lee [`servidores-web.md`](servidores-web.md).
- **Ves el código `<?php` en el navegador:** PHP no se está ejecutando (falta `fastcgi_pass` en nginx o el módulo PHP en Apache). Ver la misma guía.
- **Enlaces rotos en subcarpeta:** usa **`url_for('/ruta')`** en las vistas, no `href="/ruta"`.
- **Concatenar variables dentro del SQL** → riesgo de inyección SQL. Usa siempre `prepare` / métodos del modelo.
- **Imprimir datos del usuario sin `e()`** → riesgo XSS en HTML.

## Convenciones que verás en el código

- **`declare(strict_types=1);`** — PHP exige tipos correctos (entero vs string); ayuda a detectar errores pronto.
- **`namespace` e `use`** — Organizan clases; `App\Controllers\HomeController` vive en `app/Controllers/HomeController.php`.
- **`final class`** — La clase no se hereda; simplifica el diseño para proyectos de aprendizaje.

Si algo no cuadra, abre **`docs/flujo-de-una-peticion.md`** y sigue los pasos con el depurador o `var_dump` (solo en desarrollo).
