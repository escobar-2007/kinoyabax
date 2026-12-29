<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';
$user=require_login('/my-list.php');
$profile=v2_active_profile($user);
$ids=v2_profile_watchlist($user);
$movies=array_values(array_filter(array_map(fn($id)=>movie_find((string)$id),$ids),fn($m)=>$m&&v2_profile_can_view($user,$m)));
$history=(array)($user['profile_data'][$profile['id']]['history']??[]);
$watched=array_values(array_filter(array_map(fn($row)=>movie_find((string)($row['movie_id']??'')),$history),fn($m)=>$m&&v2_profile_can_view($user,$m)));
$pageTitle='Siyahım və tarixçə — '.SITE_NAME;require __DIR__.'/includes/header.php';
?>
<section class="kb-section"><div class="kb-auth-kicker"><?=h($profile['name'])?> PROFİLİ</div><h1>Siyahım</h1>
<?php if(!$movies):?><p class="kb-muted">Bu profilin siyahısı boşdur. <a href="/movies.php">Filmlərə bax</a>.</p><?php else:?><div class="kb-grid"><?php foreach($movies as $movie):?><?=render_movie_card($movie,$user)?><?php endforeach;?></div><?php endif;?>
<div class="kb-divider"></div><h2>İzləmə tarixçəsi</h2>
<?php if(!$watched):?><p class="kb-muted">Hələ tamamlanmış film yoxdur.</p><?php else:?><div class="kb-grid"><?php foreach($watched as $movie):?><?=render_movie_card($movie,$user)?><?php endforeach;?></div><?php endif;?>
</section><?php require __DIR__.'/includes/footer.php';?>
