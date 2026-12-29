<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';$user=current_user();if(!$user||$_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(403);exit;}
$s=series_find(input_str($_POST,'series_id'));$eid=input_str($_POST,'episode_id');$valid=false;if($s)foreach((array)($s['seasons']??[]) as $season)foreach((array)($season['episodes']??[]) as $ep)if((string)$ep['id']===$eid)$valid=true;
if(!$valid){http_response_code(404);exit;}
$profile=(string)($user['active_profile']??'main');$newCount=0;
v2_user_update((string)$user['id'],function(array $u)use($eid,$profile,&$newCount){$u['episode_progress']=is_array($u['episode_progress']??null)?$u['episode_progress']:[];$key=$profile.':'.$eid;if(empty($u['episode_progress'][$key])){$u['episode_progress'][$key]=date('c');$newCount=1;}return $u;});
if($newCount){$fresh=current_user();$completed=count(array_filter((array)($fresh['episode_progress']??[]),fn($k)=>str_starts_with((string)$k,$profile.':'),ARRAY_FILTER_USE_KEY));if($completed>=1)task_complete((string)$user['id'],'watch_episode_1');if($completed>=5)task_complete((string)$user['id'],'watch_episode_5');if($completed>=10)task_complete((string)$user['id'],'watch_episode_10');}
header('Content-Type: application/json');echo json_encode(['ok'=>true]);
