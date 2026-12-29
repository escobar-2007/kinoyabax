<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';
$user=require_login('/profiles.php');$error='';$notice='';
if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_verify()){
 $action=input_str($_POST,'action');
 if($action==='switch'&&v2_switch_profile((string)$user['id'],input_str($_POST,'profile_id'))){header('Location: /index.php');exit;}
 if($action==='create'){[$ok,$msg]=v2_create_profile((string)$user['id'],input_str($_POST,'name'),input_str($_POST,'avatar','🎬'),!empty($_POST['is_child']));$ok?$notice=$msg:$error=$msg;}
}
$user=current_user();$profiles=v2_profiles($user);$pageTitle='Profil seç — '.SITE_NAME;require __DIR__.'/includes/header.php';
?>
<section class="kb-profiles-page">
 <div class="kb-profile-heading"><div class="kb-auth-kicker">SƏNİN KINO DÜNYAN</div><h1>Kim izləyir?</h1><p>Profilini seç və izləməyə davam et.</p></div>
 <?php if($error!==''):?><p class="kb-error"><?=$error?></p><?php endif;?><?php if($notice!==''):?><p class="kb-notice"><?=$notice?></p><?php endif;?>
 <div class="kb-profile-grid">
 <?php foreach($profiles as $p):?><form method="post" class="kb-profile-card"><?=csrf_field()?><input type="hidden" name="action" value="switch"><input type="hidden" name="profile_id" value="<?=h($p['id'])?>"><button type="submit"><span class="kb-profile-avatar"><?=h($p['avatar']??'🎬')?></span><b><?=h($p['name'])?></b><small><?=!empty($p['is_child'])?'Uşaq profili':'Profil'?></small></button></form><?php endforeach;?>
 <?php if(count($profiles)<5):?><button class="kb-profile-card kb-add-profile" type="button" onclick="document.getElementById('newProfile').showModal()"><span class="kb-profile-avatar">＋</span><b>Profil əlavə et</b><small><?=count($profiles)?> / 5 profil</small></button><?php endif;?>
 </div>
 <p class="kb-profile-note">Uşaq profillərində yaşa uyğun məzmun seçimi ayrıca tətbiq olunacaq.</p>
 <dialog id="newProfile" class="kb-dialog"><form method="post"><?=csrf_field()?><h2>Yeni profil</h2><input type="hidden" name="action" value="create"><label>Profil adı<input name="name" maxlength="24" required></label><label>Avatar<select name="avatar"><?php foreach(['🎬','🍿','🦊','🐼','🚀','🌟','🐱','🦁'] as $a):?><option><?=h($a)?></option><?php endforeach;?></select></label><label class="kb-check"><input type="checkbox" name="is_child" value="1"> Uşaq profili</label><button class="kb-btn">Yarat</button><button type="button" class="kb-btn kb-btn-outline" onclick="this.closest('dialog').close()">Bağla</button></form></dialog>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
