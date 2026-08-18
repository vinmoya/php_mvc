# Diccionario de datos del proyecto MVC

Documento de referencia para estudiantes: **qué es cada término, carpeta, archivo, clase, variable y campo** de esta base.

Cómo usarlo:

- Si no entiendes una **palabra** (MVC, PDO, CSRF…) → sección 1.
- Si no sabes **qué hace un archivo** → sección 3.
- Si documentas la **base de datos** en la memoria → sección 7.

---

## 1. Términos y conceptos

| Término | Significado en este proyecto | Dónde se ve |
|---------|------------------------------|-------------|
| **MVC** | Patrón *Model–View–Controller*: datos, pantalla y orquestación separados. | Toda la carpeta `app/` |
| **Modelo (M)** | Clase que habla con una tabla usando PDO. | `app/Core/Model.php`, `app/Models/` |
| **Vista (V)** | Archivo PHP que genera HTML. | `app/Views/` |
| **Controlador (C)** | Clase que atiende una URL y decide qué modelo y qué vista usar. | `app/Controllers/` |
| **Front controller** | Un solo PHP recibe (casi) todas las peticiones HTTP. | `public/index.php`, `index.php` |
| **Bootstrap** | Arranque: carga Composer, `.env`, config, rutas y crea `Application`. | `bootstrap/app.php` |
| **Ruta** | Camino de la URL que la app reconoce (`/`, `/posts/1`). | `routes/web.php` |
| **Enrutador / Router** | Elige qué controlador ejecutar según método HTTP y ruta. | `app/Core/Router.php` |
| **Handler** | Texto `Clase@metodo` (ej. `HomeController@index`). | `routes/web.php` |
| **Parámetro de ruta** | Trozo `{id}` en `/posts/{id}`; llega al método del controlador. | `Router`, `PostController::show` |
| **Request / petición** | Datos de una visita: método GET/POST, URL, formularios. | `app/Core/Request.php` |
| **Prefijo / base path** | Subcarpeta bajo el dominio (`/MVC` o `/MVC/public`). | `app/Core/BasePath.php` |
| **Layout** | Plantilla común (cabecera, menú, pie) que envuelve cada vista. | `app/Views/layouts/main.php` |
| **PDO** | Extensión de PHP para bases de datos con consultas preparadas. | `app/Core/Database.php` |
| **Consulta preparada** | SQL con `:nombre` en lugar de concatenar valores (evita inyección SQL). | `Model::find`, `query`, etc. |
| **DSN** | Cadena de conexión PDO (`mysql:host=…;dbname=…`). | `Database::connection()` |
| **Autoload PSR-4** | PHP encuentra `App\Controllers\X` en `app/Controllers/X.php`. | `composer.json`, `vendor/` |
| **Composer** | Gestor de dependencias y autoload. | `composer.json`, `composer.lock` |
| **`.env`** | Variables locales (nombre de BD, contraseña). No se sube a Git. | raíz del proyecto |
| **Document root** | Carpeta que el servidor web considera “pública”. Lo ideal es `public/`. | Apache / nginx |
| **Rewrite / try_files** | El servidor manda URLs sin archivo real hacia `index.php`. | `.htaccess`, `deploy/` |
| **CSRF** | Ataque que envía un formulario desde otro sitio; se mitiga con un token. | `csrf_*` en `helpers.php` |
| **XSS** | Inyectar HTML/JS en la página; se mitiga escapando con `e()`. | vistas |
| **Inyección SQL** | Colar SQL en un dato de usuario; se mitiga con PDO preparado. | modelos |
| **HTTP 404** | Recurso no encontrado (ruta o artículo inexistente). | `HttpException` |
| **HTTP 500** | Error interno del servidor. | `Application` |
| **JSON** | Formato de datos para APIs (`Controller::json()`). | `app/Core/Controller.php` |
| **Namespace** | Espacio de nombres PHP (`App\Core`, `App\Controllers`…). | cabecera de cada clase |
| **`declare(strict_types=1)`** | PHP exige tipos correctos (int vs string). | casi todos los `.php` |
| **Sesión** | Datos del usuario entre peticiones (`$_SESSION`). | CSRF |
| **Virtual host** | Sitio configurado en Apache o nginx (puerto, carpeta, PHP). | `deploy/` |

---

## 2. Carpetas

| Carpeta | Rol | ¿La editas al hacer tu sistema? |
|---------|-----|----------------------------------|
| *(raíz)* `/var/www/html/MVC` | Proyecto completo. | Entrada `index.php`, `.env` |
| `app/` | Código de la aplicación (MVC). | Sí |
| `app/Core/` | Motor (router, PDO, vistas). | Solo si entiendes el efecto |
| `app/Controllers/` | Acciones por pantalla. | **Sí (principal)** |
| `app/Models/` | Tablas / recursos de BD. | **Sí** |
| `app/Views/` | HTML/PHP de pantallas. | **Sí** |
| `app/Views/layouts/` | Plantilla común. | Sí (diseño global) |
| `app/Exceptions/` | Errores HTTP controlados. | Poco habitual |
| `bootstrap/` | Arranque único. | Casi nunca |
| `config/` | Arrays de configuración. | Si añades opciones |
| `routes/` | URLs del sistema. | **Sí** |
| `public/` | Archivos visibles al navegador. | CSS/JS/imágenes más adelante |
| `database/` | Scripts SQL. | **Sí** (tus tablas) |
| `deploy/` | Ejemplos Apache/nginx. | Al instalar en el servidor |
| `docs/` | Manuales para estudiantes. | Lectura / memoria |
| `vendor/` | Autoload de Composer. | No editar; se genera con `composer install` |

Los `.htaccess` dentro de `app/`, `config/`, `bootstrap/`, `routes/`, `database/`, `docs/` y `vendor/` **niegan el acceso web** si Apache lee `.htaccess` (protección). nginx usa reglas en `deploy/nginx-mvc.conf`.

---

## 3. Archivos (diccionario de la estructura)

### 3.1 Raíz del proyecto

| Archivo | Tipo | Qué hace |
|---------|------|----------|
| `index.php` | PHP | Entrada cuando la URL es `http://localhost/MVC/`. Incluye `public/index.php`. |
| `.htaccess` | Apache | `DirectoryIndex` + rewrite hacia `index.php`; bloquea `.env`. nginx lo ignora. |
| `.env` | Texto | Credenciales reales de **tu** máquina. No se versiona. Copia de `.env.example`. |
| `.env.example` | Texto | Plantilla de variables `APP_*` y `DB_*` (sin secretos reales). |
| `.gitignore` | Git | Lista lo que no se sube (`vendor/`, `.env`, logs). |
| `composer.json` | JSON | PHP ≥ 8.1, autoload `App\` → `app/`, carga `app/helpers.php`. |
| `composer.lock` | JSON | Versiones fijadas por Composer. No se edita a mano. |
| `README.md` | Markdown | Instalación, Apache/nginx, estructura resumida. |

### 3.2 `public/` — punto de entrada web

| Archivo | Qué hace |
|---------|----------|
| `public/index.php` | Front controller: carga bootstrap y llama `Application::run()`. |
| `public/.htaccess` | Rewrite Apache si el DocumentRoot es `public/`. |
| `public/router.php` | Para `php -S … public/router.php` (archivos estáticos + resto a `index.php`). |

### 3.3 Arranque, rutas y configuración

| Archivo | Qué hace |
|---------|----------|
| `bootstrap/app.php` | Autoload, `.env`, debug, `Database::boot`, rutas, `Request`, devuelve `Application`. |
| `routes/web.php` | Lista GET `/` y GET `/posts/{id}`. Aquí añades URLs nuevas. |
| `config/app.php` | `name`, `env`, `debug`, `url`, `base_path` (desde `.env`). |
| `config/database.php` | `driver`, `host`, `port`, `database`, `username`, `password`, `charset`. |

### 3.4 Núcleo (`app/Core/`)

| Archivo | Clase | Qué hace |
|---------|-------|----------|
| `Application.php` | `App\Core\Application` | Ejecuta el router; captura 404/500. |
| `Router.php` | `App\Core\Router` | `get`/`post`/`match`, `dispatch`, llama `Clase@metodo`. |
| `Controller.php` | `App\Core\Controller` | Base: `view()`, `redirect()`, `request()`, `json()`. |
| `Model.php` | `App\Core\Model` | Base PDO: `all`, `find`, `insert`, `update`, `delete`, `query`. |
| `Database.php` | `App\Core\Database` | Una conexión PDO (MySQL / pgsql / sqlite). |
| `View.php` | `App\Core\View` | Incluye la plantilla y el layout; `extract` de datos. |
| `Request.php` | `App\Core\Request` | Método, path interno, GET/POST, `input()`. |
| `RequestContext.php` | `App\Core\RequestContext` | Guarda el `Request` actual para `$this->request()`. |
| `BasePath.php` | `App\Core\BasePath` | Detecta `/MVC` o `/MVC/public` y lo quita del path del router. |

### 3.5 Controladores, modelos, vistas, helpers

| Archivo | Qué hace |
|---------|----------|
| `app/helpers.php` | Funciones globales: `e()`, `url_for()`, `csrf_*`. |
| `app/Exceptions/HttpException.php` | Excepción con código HTTP (`404`, etc.). |
| `app/Controllers/HomeController.php` | Inicio: vista `home/index`. |
| `app/Controllers/PostController.php` | Muestra un `posts.id`; si no hay BD, vista de error amable. |
| `app/Models/Post.php` | Modelo de la tabla `posts`. |
| `app/Views/layouts/main.php` | HTML común; variable `$content` y enlaces con `url_for()`. |
| `app/Views/home/index.php` | Texto de bienvenida y enlace de ejemplo a un artículo. |
| `app/Views/post/show.php` | Título y cuerpo de un artículo. |
| `app/Views/post/error.php` | Mensaje si falla la conexión o no está la tabla. |

### 3.6 Base de datos, despliegue y documentación

| Archivo | Qué hace |
|---------|----------|
| `database/schema.sql` | Crea la tabla `posts` y una fila de ejemplo (`id = 1`). |
| `deploy/nginx-mvc.conf` | `try_files` para `/MVC/` y bloqueo de carpetas internas. |
| `deploy/apache-mvc.conf` | `AllowOverride All` para que Apache lea los `.htaccess`. |
| `docs/principiantes.md` | Orden de lectura, glosario corto, errores típicos. |
| `docs/flujo-de-una-peticion.md` | Recorrido HTTP → HTML (diagrama). |
| `docs/servidores-web.md` | 403, PHP como texto, Apache vs nginx. |
| `docs/nginx-y-subcarpetas.md` | Redirige a `servidores-web.md`. |
| `docs/guia-academica.md` | Proyectos universitarios, checklist de memoria. |
| `docs/plantilla-outline-memoria.md` | Índice sugerido del informe. |
| `docs/diccionario-de-datos.md` | **Este archivo.** |

### 3.7 Generados (no se documentan uno a uno)

| Elemento | Qué es |
|----------|--------|
| `vendor/autoload.php` | Carga clases `App\…` y `helpers.php`. Obliga `composer install`. |
| Resto de `vendor/composer/` | Interno de Composer. No lo uses en la memoria como “tu código”. |

---

## 4. Clases y métodos (API interna)

### 4.1 `App\Core\Application`

| Método | Para qué |
|--------|----------|
| `__construct(Router, Request, array $config)` | Recibe lo preparado en bootstrap. |
| `run()` | `dispatch` + páginas de error 404/500. |

### 4.2 `App\Core\Router`

| Método | Para qué |
|--------|----------|
| `get($patron, $handler)` | Ruta GET (ver página, enlace). |
| `post($patron, $handler)` | Ruta POST (formularios). |
| `match($metodos, $patron, $handler)` | Varios verbos HTTP. |
| `dispatch(Request)` | Busca coincidencia o lanza 404. |

### 4.3 `App\Core\Controller` (tus controladores heredan esto)

| Método | Para qué |
|--------|----------|
| `request()` | Objeto `Request` (GET/POST/URL). |
| `view($plantilla, $datos, $layout)` | Pinta HTML. Plantilla `home/index` → `Views/home/index.php`. |
| `redirect($url, $codigo)` | Encabezado `Location` y termina. |
| `json($datos, $codigo)` | Respuesta API JSON y termina. |

### 4.4 `App\Core\Model`

| Método | Entrada / salida breve |
|--------|------------------------|
| `all()` | Todas las filas de `$table`. |
| `find($id, $columna)` | Una fila o `false`. |
| `insert($datos)` | Inserta; devuelve `lastInsertId`. |
| `update($id, $datos, $columnaId)` | Filas afectadas. |
| `delete($id, $columnaId)` | Filas borradas. |
| `query($sql, $params)` | SQL propio con `:placeholders` (protegido). |

Propiedad obligatoria en cada modelo hijo: **`$table`** (nombre de tabla).

### 4.5 `App\Core\Database`

| Método | Para qué |
|--------|----------|
| `boot($config)` | Guarda host, usuario, etc. (aún no conecta). |
| `connection()` | Devuelve el `PDO` (una sola vez por petición). |

### 4.6 `App\Core\View`

| Método | Para qué |
|--------|----------|
| `render($template, $data, $layout)` | Incluye vista + layout. |
| `setViewsPath($ruta)` | Cambia la carpeta de vistas (poco habitual). |

### 4.7 `App\Core\Request`

| Miembro | Para qué |
|---------|----------|
| `$method` | `GET`, `POST`, … |
| `$path` | Ruta interna (`/`, `/posts/1`), **sin** `/MVC`. |
| `$query` / `$post` | Arrays `$_GET` / `$_POST`. |
| `fromGlobals()` | Construye el objeto desde el servidor. |
| `input($clave, $default)` | Busca en POST y luego en GET. |

### 4.8 `App\Core\BasePath`

| Método | Para qué |
|--------|----------|
| `prefix()` | `/MVC`, `/MVC/public` o vacío. |
| `strip($path)` | Quita el prefijo para el Router. |
| `normalize($path)` | Siempre `/algo` sin barra final (salvo `/`). |
| `reset()` | Limpia caché (pruebas). |

### 4.9 Controladores de ejemplo

| Clase | Método | Ruta | Resultado |
|-------|--------|------|-----------|
| `HomeController` | `index()` | `GET /` | Vista inicio. |
| `PostController` | `show($id)` | `GET /posts/{id}` | Artículo o error de BD/404. |

### 4.10 `App\Exceptions\HttpException`

| Método | Para qué |
|--------|----------|
| `__construct($statusCode, $message)` | Ej. `new HttpException(404, 'No encontrado')`. |
| `getStatusCode()` | Código HTTP numérico. |

---

## 5. Funciones auxiliares (`app/helpers.php`)

| Función | Uso |
|---------|-----|
| `e($texto)` | Escapa HTML. **Obligatoria** al mostrar datos en vistas. |
| `url_for($ruta)` | Enlace interno con subcarpeta (`/MVC/posts/1`). |
| `app_url_prefix()` | Solo el prefijo (`/MVC`). |
| `csrf_token()` | Token en sesión. |
| `csrf_field()` | `<input hidden>` para pegar en `<form method="post">`. |
| `csrf_verify($token)` | `true` si el POST es legítimo. |

---

## 6. Variables de entorno (`.env`)

| Variable | Ejemplo | Significado |
|----------|---------|-------------|
| `APP_NAME` | `MVC Base` | Nombre para mostrar / informes. |
| `APP_ENV` | `local` | Entorno (`local`, `production`…). |
| `APP_DEBUG` | `true` | Si es `true`, se ven errores detallados. En entrega real: `false`. |
| `APP_URL` | `http://localhost/MVC` | URL pública (documentación / enlaces absolutos). |
| `APP_BASE_PATH` | *(vacío)* | Fuerza el prefijo; vacío = detección automática. |
| `DB_CONNECTION` | `mysql` | Driver PDO: `mysql`, `pgsql`, `sqlite`. |
| `DB_HOST` | `127.0.0.1` | Servidor de BD. |
| `DB_PORT` | `3306` | Puerto MySQL/MariaDB. |
| `DB_DATABASE` | `mvc_app` | Nombre de la base. |
| `DB_USERNAME` | `root` | Usuario de BD. |
| `DB_PASSWORD` | *(vacío)* | Contraseña. **Nunca en el código fuente.** |
| `DB_CHARSET` | `utf8mb4` | Juego de caracteres (incluye emojis). |

`config/app.php` y `config/database.php` **solo leen** estas claves; no duplican secretos en Git si usas `.env` local.

---

## 7. Diccionario de datos de la base (tabla de ejemplo)

Base sugerida: **`mvc_app`**. Motor: **InnoDB**. Collation: **utf8mb4_unicode_ci**.

### Tabla `posts`

Almacena artículos de demostración para la ruta `/posts/{id}`. Modelo PHP: `App\Models\Post` (`$table = 'posts'`).

| Campo | Tipo SQL | Nulo | Clave | Predeterminado | Descripción |
|-------|----------|------|-------|----------------|-------------|
| `id` | `INT UNSIGNED` | No | PK, autoincremento | — | Identificador único del artículo. |
| `title` | `VARCHAR(255)` | No | — | — | Título visible. |
| `body` | `TEXT` | Sí | — | `NULL` | Cuerpo del texto. |
| `created_at` | `TIMESTAMP` | No | — | `CURRENT_TIMESTAMP` | Fecha/hora de alta. |

**Fila de semilla:** `id = 1`, `title = Bienvenido`, texto de ejemplo en `body`.

Al ampliar el sistema (alumnos, préstamos, inventario…) **añade aquí una tabla por entidad** con el mismo formato: campo, tipo, nulo, clave, descripción. Ese bloque es el “diccionario de datos” que suelen pedir en la memoria.

---

## 8. Rutas HTTP actuales

El prefijo `/MVC` o `/MVC/public` **no** se escribe en `routes/web.php`; lo añade el servidor y lo quita `BasePath`.

| Método | Patrón interno | Handler | Descripción |
|--------|----------------|---------|-------------|
| `GET` | `/` | `HomeController@index` | Página de inicio. |
| `GET` | `/posts/{id}` | `PostController@show` | Un artículo; `{id}` solo dígitos. |

Otras peticiones → **404** (`HttpException`).

---

## 9. Códigos HTTP que usa la base

| Código | Cuándo |
|--------|--------|
| `200` | Página o JSON correctos (implícito / `json()`). |
| `302` | `redirect()` por defecto. |
| `404` | Ruta o registro no encontrado; `id` no numérico. |
| `500` | Controlador/método inexistente u error no controlado. |

---

## 10. Relación rápida (para diagramas)

```
Navegador
    → index.php (raíz o public/)
        → bootstrap/app.php
            → routes/web.php + Router
                → Controller
                    → Model → PDO → tabla SQL
                    → View + layout → HTML
```

| Concepto teórico | Archivo o carpeta |
|------------------|-------------------|
| Entrada HTTP | `index.php`, `public/index.php` |
| Configuración | `.env`, `config/` |
| Rutas | `routes/web.php` |
| Controladores | `app/Controllers/` |
| Modelos | `app/Models/` + `app/Core/Model.php` |
| Vistas | `app/Views/` |
| Seguridad salida | `e()` |
| Seguridad SQL | PDO en `Model` |
| Seguridad formularios | `csrf_field()` / `csrf_verify()` |

Cuando crees **tus** módulos, duplica el patrón: ruta → controlador → modelo (`$table`) → vistas, y amplía la **sección 7** con cada tabla nueva.
