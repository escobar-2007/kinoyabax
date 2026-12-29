<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$user = require_login('/my-list.php');
$ids = (array)($user['watchlist'] ?? []);
$movies = array_values(array_filter(array_map(fn($id) => movie_find((string)$id), $ids)));

$pageTitle = 'Siyahım — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<div class="kb-section">
    <h1>Siyahım</h1>

    <?php if (!$movies): ?>
        <p>Siyahın boşdur. <a href="/movies.php">Filmlərə bax</a> və bəziləri əlavə et.</p>
    <?php else: ?>
        <div class="kb-grid">
            <?php foreach ($movies as $movie): ?>
                <?= render_movie_card($movie, $user) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
