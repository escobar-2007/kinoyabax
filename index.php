<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$movies = array_values(array_filter(movie_all(), fn($m) => v2_profile_can_view($user, $m)));
$shows = array_values(array_filter(series_all(), fn($s) => v2_profile_can_view($user, $s)));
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
    <?php $w = [
        'az' => ['Kino axşamı burada başlayır', 'Filmlər tezliklə əlavə olunacaq.', 'Qeydiyyatdan keç', 'Film əlavə et'],
        'tr' => ['Sinema keyfi burada başlıyor', 'Filmler yakında eklenecek.', 'Kayıt ol', 'Film ekle'],
        'en' => ['Movie night starts here', 'Films are coming soon.', 'Sign up', 'Add a movie'],
    ][lang()]; ?>
    <section class="kb-welcome">
        <h1><?= h($w[0]) ?></h1>
        <p><?= h($w[1]) ?></p>
        <?php if (is_admin($user)): ?><a class="kb-btn kb-btn-lg" href="/admin-movie.php"><?= h($w[3]) ?></a>
        <?php elseif (!$user): ?><a class="kb-btn kb-btn-lg" href="/register.php"><?= h($w[2]) ?></a><?php endif; ?>
    </section>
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

<?php if ($shows): ?><section class="kb-row" id="series"><h2>Seriallar</h2><div class="kb-row-track"><?php foreach ($shows as $show): ?><a class="kb-card" href="/series.php?id=<?= h($show['id']) ?>"><?php if (!empty($show['poster'])): ?><img src="<?= h($show['poster']) ?>" alt="" loading="lazy"><?php else: ?><span class="kb-card-fallback">S</span><?php endif; ?><span class="kb-card-title"><?= h($show['title']) ?></span></a><?php endforeach; ?></div></section><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
