<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'App') ?></title>
    <style>
        :root { font-family: system-ui, sans-serif; line-height: 1.5; }
        body { margin: 0 auto; max-width: 720px; padding: 1.5rem; color: #1a1a1a; }
        header { border-bottom: 1px solid #ddd; margin-bottom: 1.5rem; padding-bottom: 1rem; }
        a { color: #0b57d0; }
        code { background: #f4f4f4; padding: 0.15rem 0.35rem; border-radius: 4px; }
    </style>
</head>
<body>
    <header>
        <strong><?= e($title ?? 'App') ?></strong>
        <nav style="margin-top: .5rem;">
            <a href="<?= e(url_for('/')) ?>">Inicio</a>
        </nav>
    </header>
    <main>
        <?= $content ?>
    </main>
</body>
</html>
