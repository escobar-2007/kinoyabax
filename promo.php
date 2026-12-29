<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';
$user=require_login('/promo.php');$message='';$ok=false;
if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_verify()){[$ok,$message]=v2_redeem_promo((string)$user['id'],input_str($_POST,'code'));$user=current_user();}
$pageTitle='Promo kod — '.SITE_NAME;require __DIR__.'/includes/header.php';
?>
<section class="kb-section kb-narrow"><div class="kb-panel"><div class="kb-auth-kicker">BONUSLAR</div><h1>Promo kodunu aktiv et</h1><p class="kb-muted">Endirim və bonus kodunu buraya daxil et.</p><?php if($message!==''):?><p class="<?=$ok?'kb-notice':'kb-error'?>"><?=h($message)?></p><?php endif;?><form method="post" class="kb-auth-form"><?=csrf_field()?><label>Promo kod<input name="code" placeholder="Məsələn, NEWYEAR2027" required></label><button class="kb-btn">Aktiv et</button></form></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
