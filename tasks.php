<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$user = require_login('/tasks.php');
$notice = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taskId = input_str($_POST, 'task');
    $tasks = daily_tasks();

    if (!csrf_verify()) {
        $error = 'Təhlükəsizlik yoxlaması uğursuz oldu.';
    } elseif (!isset($tasks[$taskId]) || !empty($tasks[$taskId]['auto'])) {
        $error = 'Bu tapşırığı belə tələb etmək olmaz.';
    } elseif (task_complete((string)$user['id'], $taskId)) {
        $notice = 'Tapşırıq tamamlandı, coin hesabına əlavə edildi!';
    } else {
        $error = 'Bu tapşırığı bu gün artıq tamamlamısan.';
    }

    header('Location: /tasks.php');
    $_SESSION['tasks_notice'] = $notice;
    $_SESSION['tasks_error'] = $error;
    exit;
}

$notice = input_str($_SESSION, 'tasks_notice');
$error = input_str($_SESSION, 'tasks_error');
unset($_SESSION['tasks_notice'], $_SESSION['tasks_error']);

$user = current_user();
$pageTitle = 'Tapşırıqlar — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<div class="kb-section">
    <div class="kb-panel kb-flex-between">
        <h1>Gündəlik tapşırıqlar</h1>
        <div class="kb-coin-big">🪙 <?= coin_balance($user) ?></div>
    </div>

    <?php if ($notice !== ''): ?><div class="kb-notice"><?= h($notice) ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><p class="kb-error"><?= h($error) ?></p><?php endif; ?>

    <?php foreach (daily_tasks() as $taskId => $task): ?>
        <?php $done = task_done_today($user, $taskId); ?>
        <div class="kb-panel kb-flex-between">
            <div>
                <strong><?= h(task_label($task)) ?></strong><br>
                <small>🪙 +<?= (int)$task['coins'] ?></small>
            </div>
            <?php if ($done): ?>
                <span class="kb-badge">Tamamlandı ✓</span>
            <?php elseif (empty($task['auto'])): ?>
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="task" value="<?= h($taskId) ?>">
                    <button type="submit" class="kb-btn kb-btn-small">Al</button>
                </form>
            <?php else: ?>
                <span class="kb-badge kb-badge-muted">Film izləyəndə avtomatik</span>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
