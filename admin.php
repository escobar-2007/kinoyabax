<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify() && input_str($_POST, 'action') === 'delete') {
    movie_delete(input_str($_POST, 'id'));
    header('Location: /admin.php');
    exit;
}

$movies = movie_all();
usort($movies, fn($a, $b) => strcmp((string)($b['created_at'] ?? ''), (string)($a['created_at'] ?? '')));

$pageTitle = 'Admin — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<div class="kb-section">
    <div class="kb-flex-between">
        <h1>Admin panel</h1>
        <div>
            <a class="kb-btn" href="/admin-movie.php">+ Yeni film</a>
            <a class="kb-btn kb-btn-outline" href="/admin-banners.php">Banner reklamları</a>
        </div>
    </div>

    <p>Ümumi film sayı: <b><?= count($movies) ?></b> · İstifadəçi sayı: <b><?= count(load_json(USERS_FILE, [])) ?></b></p>

    <table class="kb-table">
        <thead>
            <tr><th>Poster</th><th>Ad</th><th>Kateqoriya</th><th>Lisenziya</th><th>Qiymət</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($movies as $movie): ?>
                <?php $license = license_types()[(string)($movie['license'] ?? 'unknown')] ?? null; ?>
                <tr>
                    <td><?php if (!empty($movie['poster'])): ?><img src="<?= h((string)$movie['poster']) ?>" style="width:46px;border-radius:6px;"><?php endif; ?></td>
                    <td><?= h(localized($movie, 'title')) ?></td>
                    <td><?= h(category_label((string)($movie['category'] ?? ''))) ?></td>
                    <td>
                        <?= h($license['label'] ?? (string)($movie['license'] ?? '')) ?>
                        <?php if ($license && $license['risky']): ?><span class="kb-badge kb-badge-warn">Risk</span><?php endif; ?>
                    </td>
                    <td><?= (int)($movie['coin_price'] ?? 0) ?: 'Pulsuz' ?></td>
                    <td>
                        <a href="/admin-movie.php?id=<?= h((string)$movie['id']) ?>">Redaktə</a>
                        <form method="post" style="display:inline;" onsubmit="return confirm('Silinsin?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= h((string)$movie['id']) ?>">
                            <button type="submit" class="kb-link-danger">Sil</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
