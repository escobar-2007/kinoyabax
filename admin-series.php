<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';require_admin();$error='';$message='';
if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_verify()){
 $action=input_str($_POST,'action');
 if($action==='create'){ $title=input_str($_POST,'title');if($title==='')$error='Serialın adı mütləqdir.';else{$s=['id'=>bin2hex(random_bytes(8)),'title'=>$title,'description'=>input_str($_POST,'description'),'poster'=>input_str($_POST,'poster'),'created_at'=>date('c'),'seasons'=>[]];$message=series_save($s)?'Serial yaradıldı.':'Yadda saxlanmadı.';}}
 elseif($action==='episode'){ $id=input_str($_POST,'series_id');$ok=series_add_episode($id,(int)($_POST['season']??1),input_str($_POST,'title'),(int)($_POST['duration']??0),input_str($_POST,'video_url'),input_str($_POST,'description'));$ok?$message='Bölüm əlavə edildi.':$error='Bölüm məlumatlarını yoxla. Video URL HTTPS olmalıdır.';}
}
$all=series_all();$pageTitle='Serial idarəetməsi — '.SITE_NAME;require __DIR__.'/includes/header.php';
?>
<section class="kb-section"><div class="kb-auth-kicker">ADMIN • SERIAL STUDİYASI</div><h1>Seriallar və bölümlər</h1><?php if($error!==''):?><p class="kb-error"><?=h($error)?></p><?php endif;?><?php if($message!==''):?><p class="kb-notice"><?=h($message)?></p><?php endif;?>
<form method="post" class="kb-panel kb-auth-form"><?=csrf_field()?><input type="hidden" name="action" value="create"><h2>Yeni serial yarat</h2><label>Serialın adı<input name="title" required></label><label>Təsvir<textarea name="description"></textarea></label><label>Poster URL<input name="poster"></label><button class="kb-btn">Serial yarat</button></form>
<?php foreach($all as $s):?><div class="kb-panel"><h2><?=h($s['title'])?></h2><p class="kb-muted"><?=series_episode_count($s)?> bölüm · <a href="/series.php?id=<?=h($s['id'])?>">Saytda aç</a></p><form method="post" class="kb-auth-form"><?=csrf_field()?><input type="hidden" name="action" value="episode"><input type="hidden" name="series_id" value="<?=h($s['id'])?>"><h3>Bölüm əlavə et</h3><label>Mövsüm nömrəsi<input type="number" name="season" min="1" max="50" value="1"></label><label>Bölüm adı<input name="title" required></label><label>Müddət (dəqiqə)<input type="number" name="duration" min="1" max="600" required></label><label>Video URL (HTTPS)<input name="video_url" type="url" required></label><label>Təsvir<textarea name="description"></textarea></label><button class="kb-btn">Bölüm əlavə et</button></form></div><?php endforeach;?></section>
<?php require __DIR__.'/includes/footer.php';?>
