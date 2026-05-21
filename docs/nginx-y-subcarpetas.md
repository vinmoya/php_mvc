# Nginx: error 403 y rutas con `/MVC/`

## Por qué ves `403 Forbidden` en `http://localhost/MVC/`

El **único** archivo de entrada público es **`public/index.php`**. La carpeta `/var/www/html/MVC/` (sin `public`) **no tiene** `index.php` ni `index.html`. Nginx tiene desactivado el listado de carpetas (`autoindex off`), así que al pedir `/MVC/` responde **403**.

### Qué hacer (elige una)

#### Opción A — URL con `public` (rápida para practicar)

1. Abre **`http://localhost/MVC/public/`** (con la barra final o sin ella, según tu nginx).
2. En **`.env`** define:
   ```env
   APP_BASE_PATH=MVC/public
   APP_URL=http://localhost/MVC/public
   ```
3. Así el **Router** recibe rutas como `/` o `/posts/1` y los enlaces generados con `url_for()` apuntan bien.

#### Opción B — Recomendada: DocumentRoot en `public/`

Configura el sitio para que la raíz web sea la carpeta **`.../MVC/public`**. Entonces la URL puede ser `http://localhost/` (o un virtual host tipo `http://mvc.test/`).

En **`.env`** deja:

```env
APP_BASE_PATH=
APP_URL=http://localhost
```

Ejemplo de bloque `server` (ajusta la versión del socket PHP-FPM):

```nginx
server {
    listen 80;
    server_name localhost;
    root /var/www/html/MVC/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;   # Debian/Ubuntu
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
}
```

Tras cambiar la config: `sudo nginx -t` y `sudo systemctl reload nginx`.

## Permisos

Si tras lo anterior sigues con 403, comprueba que el usuario con el que corre **nginx** puede **leer** los archivos (y ejecutar carpetas en la ruta): `namei -l /var/www/html/MVC/public/index.php`.

## Resumen

| URL que usas | `APP_BASE_PATH` en `.env` |
|--------------|---------------------------|
| `http://localhost/MVC/public/...` | `MVC/public` |
| Document root = `.../MVC/public` | vacío |

Más contexto en el **README** del proyecto (sección Nginx / solución de problemas).
