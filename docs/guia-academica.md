# Guía para proyectos académicos con esta base MVC

Este documento orienta el uso del repositorio como **base técnica** para plataformas y sistemas web en contexto universitario (prácticas, TFG, proyectos de asignatura).

Para **primeros pasos** con el código: [`principiantes.md`](principiantes.md), [`flujo-de-una-peticion.md`](flujo-de-una-peticion.md) y el **[`diccionario-de-datos.md`](diccionario-de-datos.md)** (términos, archivos y tabla `posts`).

## Objetivos de aprendizaje que puedes demostrar

- **Arquitectura MVC**: separación entre rutas/controladores (lógica de aplicación), modelos (persistencia) y vistas (presentación).
- **Capa de datos**: acceso con **PDO**, consultas preparadas y manejo de errores.
- **Seguridad básica**: escape de salida en vistas (`e()`), tokens CSRF en formularios, configuración sensible fuera del código (`.env`).
- **Despliegue razonable**: document root en `public/`, variables de entorno, script SQL de ejemplo.

En la memoria o la exposición, conecta cada decisión con *qué problema resuelve* (mantenibilidad, inyección SQL, XSS, etc.).

## Ideas de sistemas académicos encajables en esta base

Cada idea implica: entidades en BD, CRUD, roles o permisos (si aplica), validación y vistas. Elige alcance acorde al tiempo del curso.

| Tipo de sistema | Ejemplos de módulos |
|-----------------|---------------------|
| Gestión académica | Materias, inscripciones, notas, docentes/alumnos |
| Biblioteca / préstamos | Catálogo, usuarios, reservas, multas simuladas |
| Inventario / almacén | Productos, movimientos, reportes simples |
| Turnos o citas | Calendario, estados, notificaciones por correo (opcional) |
| Bolsa de trabajo / prácticas | Ofertas, postulaciones, estados |
| Mini e-commerce | Catálogo, carrito en sesión, pedidos (sin pasarela real) |

**Consejo**: define en el informe un **alcance mínimo viable** y una lista de “mejoras futuras” para mostrar criterio.

## Qué documentar en el trabajo (checklist)

- **Diagrama** de capas o secuencia: petición → `public/index.php` → enrutador → controlador → modelo/vista.
- **Modelo entidad-relación** y breve justificación de tablas y claves.
- **Diccionario de datos** de cada tabla (campo, tipo, nulo, clave, descripción); el ejemplo de `posts` está en [`diccionario-de-datos.md`](diccionario-de-datos.md) sección 7.
- **Tabla de rutas** principales (método, URL, controlador, descripción).
- **Usuarios de prueba** y cómo instalar (sin contraseñas reales en el repo; usa `.env` local).
- **Limitaciones** conocidas (por ejemplo: sin colas, sin caché, pruebas manuales).
- Si hay **login**: explicar almacenamiento de contraseña (idealmente `password_hash` / `password_verify` en PHP).

## Integridad académica

- Si la normativa de tu facultad exige **código original** o citar bases de terceros, **declara el uso de esta plantilla** en fuentes o anexos y detalla **qué añadiste tú** (módulos, diseño, BD, pruebas).
- No entregues credenciales reales; usa datos ficticios en capturas y en `database/`.

## Relación con el código del proyecto

| Concepto teórico | Dónde verlo |
|------------------|-------------|
| Front controller | `public/index.php`, `bootstrap/app.php` |
| Rutas | `routes/web.php` |
| Controlador base | `app/Core/Controller.php` |
| Modelo y PDO | `app/Core/Model.php`, `app/Core/Database.php` |
| Vistas y layout | `app/Views/`, `app/Core/View.php` |
| Ejemplo extremo a extremo | `PostController`, `Post`, `database/schema.sql` |

## Recursos para ampliar el marco teórico

- Documentación PHP: [PHP manual — PDO](https://www.php.net/manual/es/book.pdo.php)
- OWASP (conceptos para el apartado de seguridad): [OWASP Top 10](https://owasp.org/www-project-top-ten/)

Para el **outline** del informe, usa también `plantilla-outline-memoria.md` en esta misma carpeta.
