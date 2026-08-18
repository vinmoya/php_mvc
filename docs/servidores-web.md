# Apache y nginx (laboratorio / localhost)

El proyecto funciona en **los dos** servidores. La URL habitual en clase es:

**`http://localhost/MVC/`**

No uses solo `http://localhost/MVC` sin barra si tu servidor no redirige; con la config de ejemplo se redirige a `/MVC/`.

## Por qué salía 403 Forbidden

La carpeta del proyecto no tenía un `index.php` en la raíz. nginx no lista directorios y responde **403**.

Ahora existe **`/MVC/index.php`**, que arranca la misma aplicación que `public/index.php`.

## 1) Que PHP se ejecute (si no, verás el código fuente)

Si al abrir `/MVC/` o `/MVC/public/index.php` **se descarga el archivo** o ves `<?php` en el navegador, el servidor **no está pasando PHP a PHP-FPM / el módulo PHP**.

### nginx

En `sites-available/default`, el bloque `location ~ \.php$` debe incluir **`fastcgi_pass`** (sin comentar):

```nginx
location ~ \.php$ {
    include snippets/fastcgi-php.conf;
    fastcgi_pass unix:/run/php/php-fpm.sock;
}
```

El socket real: `ls /run/php/*.sock` (a veces `php8.3-fpm.sock`).

URLs amigables (`/MVC/posts/1`) en nginx: incluye el archivo del proyecto **antes** del bloque PHP:

```nginx
include /var/www/html/MVC/deploy/nginx-mvc.conf;
```

Luego: `sudo nginx -t` y `sudo systemctl reload nginx`.

### Apache

```bash
sudo a2enmod rewrite
# php_module suele estar ya activo
```

En este tipo de servidor, `/var/www/html` suele tener **`AllowOverride None`**: los `.htaccess` **no se leen** hasta que añades:

```apache
Include /var/www/html/MVC/deploy/apache-mvc.conf
```

dentro del `<VirtualHost>`. Luego: `sudo apache2ctl configtest` y `sudo systemctl reload apache2`.

Apache y nginx **no pueden escuchar los dos en el puerto 80** a la vez. Usa uno u otro (o cambia el puerto).

## 2) Prefijo de URL (automático)

No hace falta poner `APP_BASE_PATH` en `.env` salvo que quieras forzarla.

| Cómo entras | Prefijo que usa la app |
|-------------|-------------------------|
| `http://localhost/MVC/` | `/MVC` |
| `http://localhost/MVC/public/` | `/MVC/public` |
| DocumentRoot = `.../MVC/public` | *(vacío)* |

Los enlaces de las vistas deben usar **`url_for('/ruta')`**, no `href="/ruta"`.

## 3) Servidor de PHP (sin Apache ni nginx)

```bash
cd /var/www/html/MVC
php -S localhost:8080 -t public public/router.php
```

Abre `http://localhost:8080/`.

## Archivos del proyecto

| Archivo | Servidor |
|---------|----------|
| `index.php` y `.htaccess` (raíz) | Apache (subcarpeta `/MVC/`) y nginx (entrada `/MVC/`) |
| `public/.htaccess` | Apache si el DocumentRoot es `public/` |
| `public/router.php` | `php -S` |
| `deploy/nginx-mvc.conf` | nginx (include) |
| `deploy/apache-mvc.conf` | Apache (AllowOverride) |
