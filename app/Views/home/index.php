<p><?= e($message ?? '') ?></p>
<p>Si es tu primer contacto con el proyecto, abre la guía <strong><code>docs/principiantes.md</code></strong> y sigue el orden de lectura.</p>
<p>Estructura sugerida:</p>
<ul>
    <li><code>app/Controllers</code> — controladores</li>
    <li><code>app/Models</code> — acceso a datos (PDO preparado)</li>
    <li><code>app/Views</code> — plantillas PHP</li>
    <li><code>app/Core</code> — núcleo (router, MVC base)</li>
    <li><code>routes/web.php</code> — rutas</li>
    <li><code>public/index.php</code> — front controller</li>
</ul>
<p>Ejemplo con BD: <a href="<?= e(url_for('/posts/1')) ?>">ver artículo de ejemplo</a> (tras crear la tabla <code>posts</code>).</p>
