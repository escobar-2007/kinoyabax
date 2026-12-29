<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';
$user=require_login('/referral.php');$pageTitle='Dostlarını dəvət et — '.SITE_NAME;require __DIR__.'/includes/header.php';
$count=count((array)($user['referred_ids']??[]));$url=v2_referral_url($user);
?>
<section class="kb-section kb-referral">
 <div class="kb-referral-hero"><div class="kb-auth-kicker">PAYLAŞ • DƏVƏT ET • QAZAN</div><h1>Dostlarınla kino<br>zövqünü paylaş.</h1><p>5 nəfər qeydiyyatdan keçib sənin referalınla qoşulanda 1 aylıq Premium qazanırsan.</p><div class="kb-referral-progress"><b><?=min(5,$count)?> / 5</b><span><i style="width:<?=min(100,$count*20)?>%"></i></span></div><strong><?=max(0,5-$count)?> dəvət qalıb</strong></div>
 <div class="kb-panel"><h2>Sənin dəvət linkin</h2><div class="kb-copy-row"><input id="refLink" readonly value="<?=h($url)?>"><button class="kb-btn" onclick="navigator.clipboard.writeText(document.getElementById('refLink').value);this.textContent='Kopyalandı ✓'">Kopyala</button></div><p class="kb-hint">Dostun linkə daxil olduqda qeydiyyat səhifəsi açılır və referal kodu avtomatik yazılır.</p><p>Referal kodun: <b><?=h($user['referral_code']??'')?></b></p></div>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
