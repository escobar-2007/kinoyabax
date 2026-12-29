<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
if(current_user()!==null){header('Location: /profiles.php');exit;}
$ref=input_str($_GET,'ref',input_str($_GET,'promo',input_str($_POST,'referral_code')));
$errors=[
'invalid_username'=>'İstifadəçi adı 3-30 simvol olmalıdır.',
'invalid_password'=>'Şifrə ən azı 8 simvol olmalıdır.',
'taken'=>'Bu istifadəçi adı artıq mövcuddur.',
'error'=>'Xəta baş verdi, yenidən cəhd et.'
];
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_verify())$error='Təhlükəsizlik yoxlaması uğursuz oldu.';
 else {
  [$ok,$code]=register_user(input_str($_POST,'username'),(string)($_POST['password']??''),input_str($_POST,'referral_code'));
  if($ok){v2_redeem_promo($code,input_str($_POST,'referral_code'));header('Location: /profiles.php');exit;}
  $error=$errors[$code]??$code;
 }
}
$pageTitle='Qeydiyyat — '.SITE_NAME;
require __DIR__.'/includes/header.php';
?>
<section class="kb-auth-shell">
 <div class="kb-auth-art"><span class="kb-glow-orb"></span><div class="kb-auth-brand">KIN<span>OYA</span> BAX</div><h2>Yeni hekayələrə<br>yer aç.</h2><p>İlk 30 gün Premium bizdən.</p><div class="kb-auth-perk">✦ 30 gün Premium <b>pulsuz</b></div></div>
 <div class="kb-auth-box kb-auth-modern">
  <div class="kb-auth-kicker">HESAB YARAT</div><h1>Kinoya xoş gəldin</h1><p class="kb-muted">Bir neçə addımda öz kino dünyanı yarat.</p>
  <?php if($error!==''):?><p class="kb-error"><?=h($error)?></p><?php endif;?>
  <form method="post" action="/register.php" class="kb-auth-form">
   <?=csrf_field()?>
   <label>İstifadəçi adı<input name="username" minlength="3" maxlength="30" autocomplete="username" placeholder="Məsələn, TheEsco" required></label>
   <label>Şifrə<input type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Ən azı 8 simvol" required></label>
   <label>Referal / promo kodu <span class="kb-optional">istəyə görə</span><input name="referral_code" value="<?=h($ref)?>" placeholder="Kodu daxil et"></label>
   <button type="submit" class="kb-btn kb-btn-lg">Pulsuz hesab yarat <span>→</span></button>
  </form>
  <p class="kb-auth-bottom">Artıq hesabın var? <a href="/login.php">Daxil ol</a></p>
 </div>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
