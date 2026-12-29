<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_verify()&&input_str($_POST,'action')==='delete'){movie_delete(input_str($_POST,'id'));header('Location: /admin.php');exit;}
$movies=movie_all();usort($movies,fn($a,$b)=>strcmp((string)($b['created_at']??''),(string)($a['created_at']??'')));
$pageTitle='Admin — '.SITE_NAME;require __DIR__.'/includes/header.php';
?>
<div class="kb-section"><div class="kb-flex-between"><h1>Admin panel</h1><div><a class="kb-btn" href="/admin-movie.php">+ Yeni film</a> <a class="kb-btn kb-btn-outline" href="/admin-v2.php">Bonus mərkəzi</a> <a class="kb-btn kb-btn-outline" href="/admin-banners.php">Bannerlər</a></div></div>
<p>Film sayı: <b><?=count($movies)?></b> · İstifadəçi sayı: <b><?=count(load_json(USERS_FILE,[]))?></b></p>
<table class="kb-table"><thead><tr><th>Poster</th><th>Ad</th><th>Kateqoriya</th><th>Lisenziya</th><th>Qiymət</th><th></th></tr></thead><tbody>
<?php foreach($movies as $m):$l=license_types()[(string)($m['license']??'unknown')]??null;?><tr><td><?php if(!empty($m['poster'])):?><img src="<?=h($m['poster'])?>" style="width:46px;border-radius:8px"><?php endif;?></td><td><?=h(localized($m,'title'))?> <?=!empty($m['is_4k'])?'<span class="kb-quality-badge">4K</span>':''?></td><td><?=h(category_label((string)($m['category']??'')))?></td><td><?=h($l['label']??'')?></td><td><?= (int)($m['coin_price']??0)?:'Pulsuz'?></td><td><a href="/admin-movie.php?id=<?=h($m['id'])?>">Redaktə</a><form method="post" style="display:inline" onsubmit="return confirm('Silinsin?')"><?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=h($m['id'])?>"><button class="kb-link-danger">Sil</button></form></td></tr><?php endforeach;?>
</tbody></table></div><?php require __DIR__.'/includes/footer.php';?>
