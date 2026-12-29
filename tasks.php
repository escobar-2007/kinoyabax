<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';
$user=require_login('/tasks.php');$notice='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $taskId=input_str($_POST,'task');
 if(!csrf_verify())$error='Təhlükəsizlik yoxlaması uğursuz oldu.';
 elseif(!isset(daily_tasks()[$taskId])||!empty(daily_tasks()[$taskId]['auto']))$error='Tapşırıq avtomatik tamamlanır.';
 elseif(task_complete((string)$user['id'],$taskId))$notice='Tapşırıq tamamlandı, coin hesabına əlavə edildi!';
 else $error='Bu tapşırığı bu gün artıq tamamlamısan.';
 $_SESSION['tasks_notice']=$notice;$_SESSION['tasks_error']=$error;header('Location: /tasks.php');exit;
}
$notice=input_str($_SESSION,'tasks_notice');$error=input_str($_SESSION,'tasks_error');unset($_SESSION['tasks_notice'],$_SESSION['tasks_error']);
$user=current_user();$pageTitle='Gündəlik tapşırıqlar — '.SITE_NAME;require __DIR__.'/includes/header.php';
?>
<section class="kb-section"><div class="kb-flex-between"><div><div class="kb-auth-kicker">HƏR GÜN YENİ BONUS</div><h1>Gündəlik tapşırıqlar</h1></div><div class="kb-coin-big">🪙 <?=coin_balance($user)?></div></div>
<?php if($notice!==''):?><p class="kb-notice"><?=h($notice)?></p><?php endif;?><?php if($error!==''):?><p class="kb-error"><?=h($error)?></p><?php endif;?>
<?php foreach(daily_tasks() as $id=>$task):$done=task_done_today($user,$id);?><div class="kb-panel kb-flex-between"><div><b><?=h(task_label($task))?></b><br><small class="kb-muted">🪙 +<?= (int)$task['coins']?></small></div><?php if($done):?><span class="kb-badge">Tamamlandı ✓</span><?php elseif(empty($task['auto'])):?><form method="post"><?=csrf_field()?><input type="hidden" name="task" value="<?=h($id)?>"><button class="kb-btn">Mükafatı al</button></form><?php else:?><span class="kb-badge">İzlədikcə avtomatik</span><?php endif;?></div><?php endforeach;?>
</section><?php require __DIR__.'/includes/footer.php'; ?>
