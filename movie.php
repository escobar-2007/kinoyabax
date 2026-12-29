<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$id = input_str($_GET, 'id');
$movie = movie_find($id);

if ($movie === null || !v2_profile_can_view(current_user(), $movie)) {
    header('Location: /movies.php');
    exit;
}

$user = current_user();
$price = (int)($movie['coin_price'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = require_login('/movie.php?id=' . rawurlencode($id));
    $action = input_str($_POST, 'action');

    if (!csrf_verify()) {
        $error = 'Təhlükəsizlik yoxlaması uğursuz oldu.';
    } elseif ($action === 'unlock') {
        [$ok, $code] = unlock_movie((string)$user['id'], $id, $price);
        $error = $ok ? '' : 'Balansın kifayət etmir.';
        if ($ok) {
            header('Location: /movie.php?id=' . rawurlencode($id));
            exit;
        }
    } elseif ($action === 'watchlist') {
        v2_profile_watchlist_toggle((string)$user['id'], $id);
        header('Location: /movie.php?id=' . rawurlencode($id));
        exit;
    }

    $user = current_user();
}

$unlocked = user_has_unlocked($user, $id) || $price === 0;

$inWatchlist = $user !== null && in_array($id, v2_profile_watchlist($user), true);

$pageTitle = localized($movie, 'title') . ' — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<div class="kb-section kb-movie-page">

    <?php if ($error !== ''): ?><p class="kb-error"><?= h($error) ?></p><?php endif; ?>

    <?php if ($unlocked): ?>
        <?php if (!empty($movie['embed_url'])): ?>
            <div class="kb-player">
                <iframe src="<?= h((string)$movie['embed_url']) ?>" allowfullscreen loading="lazy"></iframe>
            </div>
        <?php elseif (!empty($movie['video_path'])): ?>
            <div class="kb-player">
                <video controls poster="<?= h((string)($movie['poster'] ?? '')) ?>">
                    <source src="<?= h('/' . ltrim((string)$movie['video_path'], '/')) ?>">
                </video>
            </div>
        <?php else: ?>
            <p>Bu filmin video mənbəyi hələ təyin olunmayıb.</p>
        <?php endif; ?>
    <?php else: ?>
        <div class="kb-locked-box" style="background-image:linear-gradient(0deg, rgba(10,10,10,.9), rgba(10,10,10,.5)), url('<?= h((string)($movie['poster'] ?? '')) ?>');">
            <?= icon('lock') ?>
            <p><?= (int)$price ?> coin ilə aç</p>
            <?php if ($user === null): ?>
                <a class="kb-btn" href="/login.php?redirect=<?= h(rawurlencode('/movie.php?id=' . $id)) ?>">Daxil ol və aç</a>
            <?php else: ?>
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="unlock">
                    <button type="submit" class="kb-btn">🪙 <?= (int)$price ?> coin ilə aç (balans: <?= coin_balance($user) ?>)</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="kb-movie-meta">
        <h1><?= h(localized($movie, 'title')) ?></h1>
        <p class="kb-movie-sub">
            <?= h(category_label((string)($movie['category'] ?? ''))) ?>
            <?php if (!empty($movie['year'])): ?> · <?= h((string)$movie['year']) ?><?php endif; ?>
        </p>
        <p><?= nl2br(h(localized($movie, 'description'))) ?></p>

        <?php if ($user !== null): ?>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="watchlist">
                <button type="submit" class="kb-btn kb-btn-outline">
                    <?= $inWatchlist ? '✓ Siyahımdadır' : '+ Siyahıma əlavə et' ?>
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php if ($unlocked && !empty($movie['video_path'])): ?><script>document.querySelector('video')?.addEventListener('ended',()=>{const f=new FormData();f.append('csrf_token',<?= json_encode(csrf_token()) ?>);f.append('movie_id',<?= json_encode($id) ?>);fetch('/movie-complete.php',{method:'POST',body:f,credentials:'same-origin'}).catch(()=>{});});</script><?php endif; ?>
<?php if ($unlocked && !empty($movie['video_path']) && $user !== null): ?>
<script>
document.querySelector('video')?.addEventListener('ended', () => {
 const f = new FormData();
 f.append('csrf_token', <?= json_encode(csrf_token()) ?>);
 f.append('movie_id', <?= json_encode($id) ?>);
 fetch('/movie-complete.php', {method:'POST', body:f, credentials:'same-origin'}).catch(()=>{});
});
</script>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
