<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';
if(current_user()!==null){header('Location: /profiles.php');exit;}
$redirect=input_str($_GET,'redirect','/profiles.php');
if(!str_starts_with($redirect,'/')||str_starts_with($redirect,'//'))$redirect='/profiles.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_verify())$error='Təhlükəsizlik yoxlaması uğursuz oldu.';
 elseif(attempt_login(input_str($_POST,'username'),(string)($_POST['password']??''))){
  $to=input_str($_POST,'redirect','/profiles.php');if(!str_starts_with($to,'/')||str_starts_with($to,'//'))$to='/profiles.php';
  header('Location: '.$to);exit;
 }else $error='İstifadəçi adı və ya şifrə səhvdir.';
}
$pageTitle='Giriş — '.SITE_NAME;require __DIR__.'/includes/header.php';
?>
<section class="kb-auth-shell">
 <div class="kb-auth-art"><span class="kb-glow-orb"></span><div class="kb-auth-brand">KIN<span>OYA</span> BAX</div><h2>Hər baxışda<br>yeni dünya.</h2><p>Sevdiyin filmlər bir klik uzaqlığında.</p></div>
 <div class="kb-auth-box kb-auth-modern">
  <div class="kb-auth-kicker">YENİDƏN XOŞ GƏLDİN</div><h1>Daxil ol</h1><p class="kb-muted">Kino macərana davam et.</p>
  <?php if($error!==''):?><p class="kb-error"><?=h($error)?></p><?php endif;?>
  <form method="post" action="/login.php" class="kb-auth-form"><?=csrf_field()?>
   <input type="hidden" name="redirect" value="<?=h($redirect)?>">
   <label>İstifadəçi adı<input name="username" autocomplete="username" required></label>
   <label>Şifrə<input type="password" name="password" autocomplete="current-password" required></label>
   <button type="submit" class="kb-btn kb-btn-lg">Daxil ol <span>→</span></button>
  </form>
  <p class="kb-auth-bottom">Hesabın yoxdur? <a href="/register.php">Qeydiyyatdan keç</a></p>
 </div>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
