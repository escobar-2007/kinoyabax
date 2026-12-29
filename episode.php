<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';$user=require_login('/index.php');$s=series_find(input_str($_GET,'series'));if($s&&!v2_profile_can_view(current_user(),$s))$s=null;$episodeId=input_str($_GET,'episode');$ep=null;$seasonNo=1;if($s)foreach((array)($s['seasons']??[]) as $sn=>$season)foreach((array)($season['episodes']??[]) as $e)if((string)$e['id']===$episodeId){$ep=$e;$seasonNo=(int)$sn;break 2;}if(!$s||!$ep){header('Location: /index.php');exit;}
$flat=[];foreach((array)($s['seasons']??[]) as $sn=>$season)foreach((array)($season['episodes']??[]) as $item)$flat[]=['season'=>(int)$sn,'episode'=>$item];$next=null;foreach($flat as $i=>$item)if((string)$item['episode']['id']===$episodeId&&isset($flat[$i+1])){$next=$flat[$i+1];break;}$nextUrl=$next?'/episode.php?series='.rawurlencode((string)$s['id']).'&episode='.rawurlencode((string)$next['episode']['id']):'';
$pageTitle=$s['title'].' · '.$ep['title'].' — '.SITE_NAME;require __DIR__.'/includes/header.php';
?>
<section class="kb-section kb-movie-page"><div class="kb-auth-kicker"><?=h($s['title'])?> · <?= $seasonNo?>-ci mövsüm · <?= (int)$ep['number']?>-ci bölüm</div><h1><?=h($ep['title'])?></h1><div class="kb-player"><video controls playsinline preload="metadata" poster="<?=h($s['poster']??'')?>"><source src="<?=h($ep['video_url'])?>"></video></div><p><?=h($ep['description']??'')?></p><p class="kb-hint">Bölümün sonuna çatdıqda izləmə tapşırığı avtomatik qeydə alınır.</p><a class="kb-btn kb-btn-outline" href="/series.php?id=<?=h($s['id'])?>">← Bütün bölümlər</a></section>
<script>
(()=>{const v=document.querySelector('video');if(!v)return;let sent=false;v.addEventListener('ended',()=>{if(sent)return;sent=true;const f=new FormData();f.append('csrf_token',<?=json_encode(csrf_token())?>);f.append('series_id',<?=json_encode($s['id'])?>);f.append('episode_id',<?=json_encode($ep['id'])?>);fetch('/episode-complete.php',{method:'POST',body:f,credentials:'same-origin'}).catch(()=>{});<?= $nextUrl!=='' ? 'setTimeout(()=>location.href='.json_encode($nextUrl).',1800);' : '' ?>});})();
</script>
<?php require __DIR__.'/includes/footer.php';?>
