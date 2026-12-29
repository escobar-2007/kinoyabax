<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (current_user() !== null) {
    header('Location: /index.php');
    exit;
}

$errors = [
    'invalid_username' => ['az' => 'İstifadəçi adı 3-30 simvol olmalıdır.', 'tr' => 'Kullanıcı adı 3-30 karakter olmalı.', 'en' => 'Username must be 3-30 characters.'],
    'invalid_password' => ['az' => 'Şifrə ən azı 6 simvol olmalıdır.', 'tr' => 'Şifre en az 6 karakter olmalı.', 'en' => 'Password must be at least 6 characters.'],
    'taken' => ['az' => 'Bu istifadəçi adı artıq mövcuddur.', 'tr' => 'Bu kullanıcı adı zaten alınmış.', 'en' => 'This username is already taken.'],
    'error' => ['az' => 'Xəta baş verdi, yenidən cəhd et.', 'tr' => 'Bir hata oluştu, tekrar dene.', 'en' => 'Something went wrong, try again.'],
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify()) {
    [$ok, $code] = register_user(input_str($_POST, 'username'), (string)($_POST['password'] ?? ''));

    if ($ok) {
        header('Location: /index.php');
        exit;
    }

    $error = $errors[$code][lang()] ?? $code;
}

$pageTitle = 'Qeydiyyat — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>
<div class="kb-auth-box">
    <h1>Qeydiyyatdan keç</h1>
    <?php if ($error !== ''): ?><p class="kb-error"><?= h($error) ?></p><?php endif; ?>
    <form method="post" action="/register.php">
        <?= csrf_field() ?>
        <input name="username" placeholder="İstifadəçi adı" required>
        <input type="password" name="password" placeholder="Şifrə (ən azı 6 simvol)" required>
        <button type="submit" class="kb-btn">Qeydiyyatdan keç</button>
    </form>
    <p>Hesabın var? <a href="/login.php">Daxil ol</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
