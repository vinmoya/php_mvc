<article>
    <h1><?= e((string) ($post['title'] ?? 'Sin título')) ?></h1>
    <?php if (!empty($post['body'])): ?>
        <p><?= nl2br(e((string) $post['body'])) ?></p>
    <?php endif; ?>
</article>
