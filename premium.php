<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';$user=require_login('/premium.php');$message='';$ok=false;
if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_verify()&&input_str($_POST,'action')==='buy'){[$ok,$message]=v2_purchase_month((string)$user['id']);$user=current_user();}
$pageTitle='Premium — '.SITE_NAME;require __DIR__.'/includes/header.php';
?>
<section class="kb-section kb-narrow"><div class="kb-referral-hero"><div class="kb-auth-kicker">KIN OYA BAX PREMIUM</div><h1>Kinonu daha rahat yaşa.</h1><p>Premium müddətini hesabından yoxla və lazım olduqda coin ilə yenilə.</p></div>
<div class="kb-panel"><h2>Premium statusu</h2><?php if(v2_premium_active($user)):?><p class="kb-badge">Aktivdir</p><p>Qalan müddət: <b><?=v2_premium_days($user)?> gün</b></p><p class="kb-hint">Bitmə tarixi: <?=h($user['premium_until'])?></p><?php else:?><p class="kb-muted">Premium müddətin bitib.</p><?php endif;?>
<p>30 gün Premium — <b>50 coin</b></p><p>Balans: <b><?=coin_balance($user)?> coin</b></p><?php if($message!==''):?><p class="<?=$ok?'kb-notice':'kb-error'?>"><?=h($message)?></p><?php endif;?><form method="post"><?=csrf_field()?><input type="hidden" name="action" value="buy"><button class="kb-btn" <?=coin_balance($user)<50?'disabled':''?>>50 coin ilə 30 gün yenilə</button></form></div></section>
<?php require __DIR__.'/includes/footer.php';?>
