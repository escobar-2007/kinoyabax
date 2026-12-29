<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';
$user=current_user();
if(!$user||$_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(403);exit;}
$id=input_str($_POST,'movie_id');$movie=movie_find($id);
if(!$movie||((int)($movie['coin_price']??0)>0&&!user_has_unlocked($user,$id))){http_response_code(404);exit;}
$first=v2_record_movie_completion((string)$user['id'],$id);if($first)task_complete((string)$user['id'],'watch_movie');
header('Content-Type: application/json');echo json_encode(['ok'=>true]);
