<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$user = current_user();
$q = mb_strtolower(input_str($_GET, 'q'), 'UTF-8');
$catFilter = input_str($_GET, 'cat');

$movies = array_values(array_filter(movie_all(), fn($m) => v2_profile_can_view($user, $m)));

if ($q !== '') {
    $movies = array_values(array_filter($movies, function ($m) use ($q) {
        return str_contains(mb_strtolower(localized($m, 'title'), 'UTF-8'), $q);
    }));
}

if ($catFilter !== '') {
    $movies = array_values(array_filter($movies, fn($m) => (string)($m['category'] ?? '') === $catFilter));
}

$pageTitle = 'Filmlər — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<div class="kb-section">
    <h1>Filmlər</h1>

    <div class="kb-filters">
        <a class="kb-chip <?= $catFilter === '' ? 'active' : '' ?>" href="/movies.php">Hamısı</a>
        <?php foreach (movie_categories() as $key => $label): ?>
            <a class="kb-chip <?= $catFilter === $key ? 'active' : '' ?>" href="/movies.php?cat=<?= h($key) ?>">
                <?= h($label[lang()] ?? $label['az']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (!$movies): ?>
        <p>Heç bir nəticə tapılmadı.</p>
    <?php else: ?>
        <div class="kb-grid">
            <?php foreach ($movies as $movie): ?>
                <?= render_movie_card($movie, $user) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
