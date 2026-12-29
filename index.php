<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$movies = movie_all();
$user = current_user();

$featured = null;
foreach ($movies as $movie) {
    if (!empty($movie['featured'])) {
        $featured = $movie;
        break;
    }
}
$featured ??= $movies[0] ?? null;

$pageTitle = SITE_NAME . ' — İctimai sahə və açıq lisenziyalı filmlər';
require __DIR__ . '/includes/header.php';
?>

<?php if ($featured !== null): ?>
    <section class="kb-hero" style="background-image:linear-gradient(0deg, rgba(10,10,10,1), rgba(10,10,10,.1)), url('<?= h((string)($featured['poster'] ?? '')) ?>');">
        <div class="kb-hero-content">
            <h1><?= h(localized($featured, 'title')) ?></h1>
            <p><?= h(mb_substr(localized($featured, 'description'), 0, 220, 'UTF-8')) ?></p>
            <a class="kb-btn kb-btn-lg" href="/movie.php?id=<?= h(rawurlencode((string)$featured['id'])) ?>">
                <?= icon('play') ?> İzlə
            </a>
        </div>
    </section>
<?php endif; ?>

<?php if (!$movies): ?>
    <div class="kb-section">
        <p>Hələlik film əlavə olunmayıb. <?php if (is_admin($user)): ?><a href="/admin.php">Admin paneldən əlavə et</a>.<?php endif; ?></p>
    </div>
<?php endif; ?>

<?php $rowIndex = 0; foreach (movie_categories() as $catKey => $catLabel): ?>
    <?php $inCategory = movie_by_category($catKey); if (!$inCategory) continue; ?>

    <section class="kb-row">
        <h2><?= h($catLabel[lang()] ?? $catLabel['az']) ?></h2>
        <div class="kb-row-track">
            <?php foreach ($inCategory as $movie): ?>
                <?= render_movie_card($movie, $user) ?>
            <?php endforeach; ?>
        </div>
    </section>

    <?php $rowIndex++; if ($rowIndex % 2 === 0): $banner = render_random_banner(); if ($banner !== '') echo $banner; endif; ?>
<?php endforeach; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
