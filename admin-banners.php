<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify()) {
    $action = input_str($_POST, 'action');

    if ($action === 'save') {
        $image = input_str($_POST, 'image');
        $link = input_str($_POST, 'link');

        if ($image === '' || $link === '') {
            $error = 'Şəkil və link mütləqdir.';
        } else {
            banner_save([
                'id' => bin2hex(random_bytes(6)),
                'image' => $image,
                'link' => $link,
                'active' => true,
                'created_at' => date('c'),
            ]);
            header('Location: /admin-banners.php');
            exit;
        }
    } elseif ($action === 'toggle') {
        $id = input_str($_POST, 'id');
        foreach (banner_all() as $b) {
            if ((string)($b['id'] ?? '') === $id) {
                $b['active'] = empty($b['active']);
                banner_save($b);
                break;
            }
        }
        header('Location: /admin-banners.php');
        exit;
    } elseif ($action === 'delete') {
        banner_delete(input_str($_POST, 'id'));
        header('Location: /admin-banners.php');
        exit;
    }
}

$banners = banner_all();
$pageTitle = 'Banner reklamları — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<div class="kb-section" style="max-width:720px;">
    <h1>Banner reklamları</h1>
    <a href="/admin.php">← Admin panelə qayıt</a>

    <?php if ($error !== ''): ?><p class="kb-error"><?= h($error) ?></p><?php endif; ?>

    <form method="post" class="kb-panel" style="margin:16px 0;display:flex;flex-direction:column;gap:10px;">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <label>Şəkil URL<input name="image" required></label>
        <label>Link (klikləyəndə hara aparsın)<input name="link" required></label>
        <button type="submit" class="kb-btn">Əlavə et</button>
    </form>

    <?php foreach ($banners as $b): ?>
        <div class="kb-panel kb-flex-between">
            <div><img src="<?= h((string)$b['image']) ?>" style="width:120px;border-radius:6px;"><br>
                <small><?= h((string)$b['link']) ?></small></div>
            <div>
                <span class="kb-badge <?= !empty($b['active']) ? '' : 'kb-badge-muted' ?>"><?= !empty($b['active']) ? 'Aktiv' : 'Deaktiv' ?></span>
                <form method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="id" value="<?= h((string)$b['id']) ?>">
                    <button type="submit" class="kb-link">Aç/Bağla</button>
                </form>
                <form method="post" style="display:inline;" onsubmit="return confirm('Silinsin?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= h((string)$b['id']) ?>">
                    <button type="submit" class="kb-link-danger">Sil</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
