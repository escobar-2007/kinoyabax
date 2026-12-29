<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
$user=current_user();
if(!$user||$_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(403);echo json_encode(['ok'=>false]);exit;}
$seconds=max(0,min(120,(int)($_POST['seconds']??0)));
if($seconds>0){
 v2_user_update((string)$user['id'],function(array $u)use($seconds){
  if(($u['watch_day']??'')!==today_str()){$u['watch_day']=today_str();$u['watch_seconds_today']=0;}
  $u['watch_seconds_today']=min(86400,(int)($u['watch_seconds_today']??0)+$seconds);
  return $u;
 });
 $fresh=current_user();
 if((int)($fresh['watch_seconds_today']??0)>=900)task_complete((string)$user['id'],'stay_15');
}
echo json_encode(['ok'=>true]);
