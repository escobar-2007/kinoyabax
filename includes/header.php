<?php
$currentLang = lang();
$user = current_user();

$hw = [
    'az' => ['home' => 'Ana Səhifə', 'movies' => 'Filmlər', 'mylist' => 'Siyahım', 'tasks' => 'Tapşırıqlar', 'admin' => 'İdarəetmə', 'login' => 'Giriş', 'register' => 'Qeydiyyat', 'logout' => 'Çıxış', 'search' => 'Film axtar...'],
    'tr' => ['home' => 'Ana Sayfa', 'movies' => 'Filmler', 'mylist' => 'Listem', 'tasks' => 'Görevler', 'admin' => 'Yönetim', 'login' => 'Giriş', 'register' => 'Kayıt ol', 'logout' => 'Çıkış', 'search' => 'Film ara...'],
    'en' => ['home' => 'Home', 'movies' => 'Movies', 'mylist' => 'My List', 'tasks' => 'Tasks', 'admin' => 'Admin', 'login' => 'Login', 'register' => 'Sign up', 'logout' => 'Logout', 'search' => 'Search movies...'],
][$currentLang];

$query = $_GET;
unset($query['lang']);
$languageUrl = fn(string $l) => '?' . http_build_query(array_merge($query, ['lang' => $l]));
$script = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));
?>
<!doctype html>
<html lang="<?= h($currentLang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a0a0a">
    <title><?= h($pageTitle ?? SITE_NAME) ?></title>
    <link rel="stylesheet" href="/assets/style.css?v=3">
    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <link rel="apple-touch-icon" href="/assets/favicon.png">
</head>
<body>

<header class="kb-header" id="kb-header">
    <div class="kb-header-inner">
        <a href="/index.php" class="kb-brand"><img src="/assets/logo.png" alt="<?= h(SITE_NAME) ?>"></a>

        <nav class="kb-nav">
            <a href="/index.php" class="<?= $script === 'index.php' ? 'active' : '' ?>"><?= h($hw['home']) ?></a>
            <a href="/movies.php" class="<?= $script === 'movies.php' ? 'active' : '' ?>"><?= h($hw['movies']) ?></a>
            <?php if ($user): ?>
                <a href="/my-list.php" class="<?= $script === 'my-list.php' ? 'active' : '' ?>"><?= h($hw['mylist']) ?></a>
                <a href="/tasks.php" class="<?= $script === 'tasks.php' ? 'active' : '' ?>"><?= h($hw['tasks']) ?></a>
            <?php endif; ?>
        </nav>

        <form class="kb-search" action="/movies.php" method="get">
            <?= icon('search') ?>
            <input type="search" name="q" placeholder="<?= h($hw['search']) ?>" value="<?= h(input_str($_GET, 'q')) ?>">
        </form>

        <div class="kb-header-right">
            <details class="kb-menu">
                <summary class="kb-pill"><?= icon('globe') ?> <?= h(strtoupper($currentLang)) ?></summary>
                <div class="kb-menu-list">
                    <a href="<?= h($languageUrl('az')) ?>">🇦🇿 Azərbaycan</a>
                    <a href="<?= h($languageUrl('tr')) ?>">🇹🇷 Türkçe</a>
                    <a href="<?= h($languageUrl('en')) ?>">🇬🇧 English</a>
                </div>
            </details>

            <?php if ($user): ?>
                <a href="/tasks.php" class="kb-pill">🪙 <?= coin_balance($user) ?></a>
                <details class="kb-menu">
                    <summary class="kb-pill kb-avatar"><?= icon('user') ?> <span><?= h((string)$user['username']) ?></span></summary>
                    <div class="kb-menu-list">
                        <?php if (is_admin($user)): ?>
                            <a href="/admin.php"><?= h($hw['admin']) ?></a>
                        <?php endif; ?>
                        <form method="post" action="/logout.php">
                            <?= csrf_field() ?>
                            <button type="submit"><?= h($hw['logout']) ?></button>
                        </form>
                    </div>
                </details>
            <?php else: ?>
                <a href="/login.php" class="kb-pill"><?= h($hw['login']) ?></a>
                <a href="/register.php" class="kb-pill kb-cta"><?= h($hw['register']) ?></a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="kb-main">
<script>
window.addEventListener('scroll', function () {
    document.getElementById('kb-header').classList.toggle('scrolled', window.scrollY > 10);
});
</script>
