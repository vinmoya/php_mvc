# Base MVC + PDO (PHP 8.1+)

Esqueleto listo para ampliar: enrutamiento simple, controladores, modelos con **PDO** (consultas preparadas), vistas PHP y configuración por entorno.

## ¿Estás empezando con PHP?

Este proyecto está pensado para **estudiantes que se inician**: código comentado en español en los puntos clave y textos de apoyo en **`docs/`**.

| Documento | Para qué sirve |
|-----------|----------------|
| [**Guía para principiantes**](docs/principiantes.md) | Orden de lectura del código, glosario MVC, árbol de carpetas, errores típicos |
| [**Diccionario de datos**](docs/diccionario-de-datos.md) | Cada término, carpeta, archivo, clase, variable `.env`, ruta y campo SQL |
| [**Flujo de una petición**](docs/flujo-de-una-peticion.md) | Qué pasa desde que abres una URL hasta ver HTML (incluye diagrama) |
| [Guía académica](docs/guia-academica.md) | Proyectos universitarios, ideas de sistemas, checklist del informe |

**Consejo:** abre `public/index.php` y sigue los comentarios número por número; después salta a `bootstrap/app.php`.

## Uso pensado: proyectos académicos universitarios

Esta base sirve como **punto de partida** para plataformas y sistemas web en trabajos de grado, prácticas o asignaturas de desarrollo web: puedes explicar arquitectura MVC, capa de datos con PDO y buenas prácticas de seguridad básica en la memoria o defensa oral.

- **Guía detallada** (objetivos de aprendizaje, ideas de sistemas, checklist del informe, integridad académica): [`docs/guia-academica.md`](docs/guia-academica.md).
- **Diccionario de datos** (términos, archivos, clases, `.env`, tabla `posts`): [`docs/diccionario-de-datos.md`](docs/diccionario-de-datos.md).
- **Outline sugerido** para memoria / informe: [`docs/plantilla-outline-memoria.md`](docs/plantilla-outline-memoria.md).

## Requisitos

- PHP 8.1 o superior con extensiones `pdo` y `pdo_mysql` (u otra según el driver).
- [Composer](https://getcomposer.org/) para el autoload PSR-4.
- Servidor web con **document root** apuntando a la carpeta `public/` (recomendado).

## Instalación

```bash
cd /var/www/html/MVC
composer install
cp .env.example .env
# Edita .env con tus credenciales de base de datos
```

### Base de datos (ejemplo)

```bash
mysql -u root -p mvc_app < database/schema.sql
```

Ajusta `DB_*` en `.env` para que coincidan con tu servidor.

## Servidor de desarrollo (PHP built-in)

Desde la carpeta `public`:

```bash
php -S localhost:8080 -t /var/www/html/MVC/public /var/www/html/MVC/public/router.php
```

Abre `http://localhost:8080/`. La ruta de ejemplo con modelo es `/posts/1`.

## Apache y nginx

La URL de trabajo en un laboratorio típico (`DocumentRoot` = `/var/www/html`) es:

**`http://localhost/MVC/`**

La app detecta sola la subcarpeta. Guía paso a paso (403, PHP como texto, includes): [`docs/servidores-web.md`](docs/servidores-web.md).

- **Apache:** `deploy/apache-mvc.conf` (AllowOverride) + `.htaccess` en la raíz.
- **nginx:** `deploy/nginx-mvc.conf` (try_files) y `fastcgi_pass` activo en el bloque PHP.
- **Sin servidor web:** `php -S localhost:8080 -t public public/router.php`

## Estructura

| Ruta | Rol |
|------|-----|
| `index.php` | Entrada en subcarpeta `/MVC/` (Apache y nginx) |
| `public/index.php` | Front controller (producción: DocumentRoot = `public/`) |
| `bootstrap/app.php` | Carga `.env`, config, rutas y la aplicación |
| `routes/web.php` | Definición de rutas |
| `app/Core` | Router, `Controller`, `Model`, `Database`, `View` |
| `app/Controllers` | Controladores |
| `app/Models` | Modelos (heredan de `App\Core\Model`) |
| `app/Views` | Plantillas; layout en `layouts/main.php` |
| `config/` | Ajustes de app y base de datos |

Los nombres de carpetas siguen el patrón habitual en PHP moderno. **Qué es cada cosa** (con glosario): [`docs/principiantes.md`](docs/principiantes.md).

## Rutas

En `routes/web.php`:

```php
$router->get('/', 'HomeController@index');
$router->get('/posts/{id}', 'PostController@show');
$router->post('/contacto', 'ContactController@send');
```

El formato del handler es `NombreControlador@metodo` (clase dentro de `App\Controllers`).

## Buenas prácticas incluidas

- **Un solo punto de entrada** (`public/`).
- **PDO** con `ERRMODE_EXCEPTION`, `FETCH_ASSOC` y `ATTR_EMULATE_PREPARES => false`.
- **Consultas preparadas** en el modelo base (`find`, `insert`, `update`, `delete`, `query`).
- **Escape de vistas** con la función `e()` en `app/helpers.php`.
- **Helpers CSRF** (`csrf_token()`, `csrf_field()`, `csrf_verify()`) para formularios con sesión.
- **Entorno** vía archivo `.env` sin dependencias extra.
- **Excepciones HTTP** (`App\Exceptions\HttpException`) para 404/errores controlados.

## Próximos pasos sugeridos

- Añadir validación de entrada y capa de **servicios** si la lógica crece.
- Middleware de autenticación y políticas por ruta.
- Para APIs, usar `Controller::json()` y convenciones REST en `routes/web.php`.

## Licencia

MIT
