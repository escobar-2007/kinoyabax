<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (current_user() !== null) {
    header('Location: /index.php');
    exit;
}

$redirect = input_str($_GET, 'redirect', '/index.php');

if (!str_starts_with($redirect, '/')) {
    $redirect = '/index.php';
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Təhlükəsizlik yoxlaması uğursuz oldu.';
    } elseif (attempt_login(input_str($_POST, 'username'), (string)($_POST['password'] ?? ''))) {
        header('Location: ' . input_str($_POST, 'redirect', '/index.php'));
        exit;
    } else {
        $error = 'İstifadəçi adı və ya şifrə səhvdir.';
    }
}

$pageTitle = 'Giriş — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>
<div class="kb-auth-box">
    <h1>Daxil ol</h1>
    <?php if ($error !== ''): ?><p class="kb-error"><?= h($error) ?></p><?php endif; ?>
    <form method="post" action="/login.php">
        <?= csrf_field() ?>
        <input type="hidden" name="redirect" value="<?= h($redirect) ?>">
        <input name="username" placeholder="İstifadəçi adı" required>
        <input type="password" name="password" placeholder="Şifrə" required>
        <button type="submit" class="kb-btn">Daxil ol</button>
    </form>
    <p>Hesabın yoxdur? <a href="/register.php">Qeydiyyatdan keç</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
