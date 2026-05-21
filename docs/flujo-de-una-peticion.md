# Flujo de una petición web (de principio a fin)

Cuando escribes en el navegador `http://localhost:8080/posts/5`, ocurre lo siguiente.

## Pasos en texto

1. El servidor web entrega el control a **`public/index.php`** (front controller).
2. **`index.php`** incluye **`bootstrap/app.php`**, que:
   - carga el autoload de Composer;
   - lee **`.env`** y **`config/`**;
   - prepara la conexión a la base de datos (`Database::boot`);
   - registra las rutas de **`routes/web.php`**;
   - crea el objeto **`Application`** con el **Router** y la **Request** actual.
3. **`Application::run()`** llama a **`Router::dispatch()`**.
4. El **Router** busca en la lista de rutas cuál coincide con el método (`GET`) y la ruta (`/posts/5`).
5. Si encuentra **`/posts/{id}`**, extrae `id = "5"` y llama al método del controlador, por ejemplo **`PostController::show("5")`**.
6. El **controlador** puede usar un **modelo** para leer la fila en la tabla `posts`.
7. El controlador llama a **`$this->view(...)`**, que renderiza un archivo en **`app/Views`** (y opcionalmente el **layout**).
8. El HTML resultante se envía al navegador.

Si ninguna ruta coincide → **404**. Si falla algo no previsto → **500** (en modo producción se muestra una página genérica).

## Diagrama

```mermaid
flowchart LR
  Browser[Navegador] --> index[public/index.php]
  index --> boot[bootstrap/app.php]
  boot --> routes[routes/web.php]
  boot --> appObj[Application]
  appObj --> router[Router]
  router --> ctrl[Controlador]
  ctrl --> model[Modelo y PDO]
  ctrl --> view[Vistas HTML]
  view --> Browser
```

## Dónde tocar según lo que quieras hacer

| Quiero… | Archivo / carpeta típica |
|--------|---------------------------|
| Añadir una página nueva | `routes/web.php` + nuevo controlador + nueva vista |
| Consultar o guardar datos | `app/Models/...` y tablas SQL |
| Cambiar el diseño común | `app/Views/layouts/main.php` |
| Cambiar nombre de la app o depuración | `.env` y `config/app.php` |
