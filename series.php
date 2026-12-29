<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';$id=input_str($_GET,'id');$s=series_find($id);if($s&&!v2_profile_can_view(current_user(),$s))$s=null;if(!$s){header('Location: /index.php');exit;}$pageTitle=(string)$s['title'].' — '.SITE_NAME;require __DIR__.'/includes/header.php';
?>
<section class="kb-section"><div class="kb-flex-between"><?php if(!empty($s['poster'])):?><img src="<?=h($s['poster'])?>" alt="" style="width:190px;border-radius:20px"><?php endif;?><div style="flex:1"><div class="kb-auth-kicker">SERİAL</div><h1><?=h($s['title'])?></h1><p class="kb-muted"><?=h($s['description']??'')?></p><p><?=series_episode_count($s)?> bölüm</p></div></div>
<?php foreach((array)($s['seasons']??[]) as $season):?><div class="kb-panel"><h2><?= (int)($season['number']??1)?>-ci mövsüm</h2><?php foreach((array)($season['episodes']??[]) as $ep):?><a class="kb-episode-row" href="/episode.php?series=<?=h($s['id'])?>&episode=<?=h($ep['id'])?>"><span class="kb-episode-number"><?= (int)$ep['number']?></span><span><b><?=h($ep['title'])?></b><small><?= (int)$ep['duration']?> dəqiqə · <?=h($ep['description']??'')?></small></span><b>▶</b></a><?php endforeach;?></div><?php endforeach;?></section>
<?php require __DIR__.'/includes/footer.php';?>
