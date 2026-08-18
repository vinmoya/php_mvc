# Outline sugerido para memoria / informe (adaptar a normas del profesor)

> Plantilla orientativa; renombra secciones según la guía de tu universidad.

1. **Portada y datos del trabajo**  
   Título, asignatura, autores, fecha, tutor.

2. **Resumen / Abstract**  
   Qué sistema es, para quién, resultado principal (en 150–250 palabras).

3. **Introducción**  
   Contexto, motivación, objetivos generales y específicos.

4. **Estado del arte o marco teórico (si aplica)**  
   MVC, aplicaciones web, seguridad básica en capa web.

5. **Análisis de requisitos**  
   Funcionales, no funcionales, actores, reglas de negocio.

6. **Diseño**  
   - Arquitectura (diagrama capas: presentación, lógica, datos).  
   - Modelo de datos (ER, normalización breve).  
   - Diccionario de datos (ver `docs/diccionario-de-datos.md`, sección 7, y amplíalo con tus tablas).  
   - Diseño de interfaces (wireframes o capturas).  
   - Rutas principales (tabla URL → controlador).

7. **Implementación**  
   Stack (PHP, MySQL, etc.), estructura de carpetas, decisiones (por qué PDO, por qué front controller).

8. **Pruebas**  
   Casos de prueba, resultados; limitaciones.

9. **Conclusiones y trabajo futuro**

10. **Bibliografía y anexos**  
    Manual de instalación, credenciales de demo (ficticias), fragmentos de código relevantes.

**Consejo**: una figura del flujo *petición HTTP → `index.php` → Router → Controller → Model/View* suele sumar mucho en la calificación.
