<?php
declare(strict_types=1);
function today_str(): string{return date('Y-m-d');}
function coin_balance(?array $user): int{return $user===null?0:max(0,(int)($user['coins']??0));}
function daily_tasks(): array{return [
'daily_login'=>['coins'=>10,'auto'=>false,'az'=>'Bu gün sayta daxil ol','tr'=>'Bugün siteye giriş yap','en'=>'Log in today'],
'stay_15'=>['coins'=>20,'auto'=>true,'az'=>'Saytda 15 dəqiqə aktiv qal','tr'=>'Sitede 15 dakika kal','en'=>'Stay active for 15 minutes'],
'watch_episode_1'=>['coins'=>15,'auto'=>true,'az'=>'1 bölüm izlə','tr'=>'1 bölüm izle','en'=>'Watch 1 episode'],
'watch_episode_5'=>['coins'=>30,'auto'=>true,'az'=>'5 bölüm izlə','tr'=>'5 bölüm izle','en'=>'Watch 5 episodes'],
'watch_episode_10'=>['coins'=>60,'auto'=>true,'az'=>'10 bölüm izlə','tr'=>'10 bölüm izle','en'=>'Watch 10 episodes'],
'watch_movie'=>['coins'=>25,'auto'=>true,'az'=>'Bir filmi sona qədər izlə','tr'=>'Bir filmi sonuna kadar izle','en'=>'Finish a movie']
];}
function task_label(array $task): string{return $task[lang()]??$task['az'];}
function user_daily_state(?array $user): array{$d=is_array($user['daily']??null)?$user['daily']:[];return ($d['date']??'')!==today_str()?['date'=>today_str(),'tasks'=>[]]:['date'=>$d['date'],'tasks'=>is_array($d['tasks']??null)?$d['tasks']:[]];}
function task_done_today(?array $user,string $id): bool{return !empty(user_daily_state($user)['tasks'][$id]);}
function task_complete(string $userId,string $taskId): bool{
 $tasks=daily_tasks();if($userId===''||!isset($tasks[$taskId]))return false;$done=false;
 $saved=json_update(USERS_FILE,function(array $users)use($userId,$taskId,$tasks,&$done){foreach($users as &$u){if((string)($u['id']??'')!==$userId)continue;$d=is_array($u['daily']??null)?$u['daily']:[];if(($d['date']??'')!==today_str())$d=['date'=>today_str(),'tasks'=>[]];if(!empty($d['tasks'][$taskId]))return $users;$d['tasks'][$taskId]=true;$u['daily']=$d;$u['coins']=max(0,(int)($u['coins']??0))+(int)$tasks[$taskId]['coins'];$done=true;return $users;}unset($u);return $users;});
 return $saved&&$done;
}
function coin_adjust(string $userId,int $amount): bool{if($userId===''||$amount===0)return false;$changed=false;$saved=json_update(USERS_FILE,function(array $users)use($userId,$amount,&$changed){foreach($users as &$u)if((string)($u['id']??'')===$userId){$u['coins']=max(0,(int)($u['coins']??0)+$amount);$changed=true;return $users;}unset($u);return $users;});return $saved&&$changed;}
function user_has_unlocked(?array $user,string $movieId): bool{return $user!==null&&in_array($movieId,(array)($user['unlocked']??[]),true);}
function unlock_movie(string $userId,string $movieId,int $price): array{if($price<=0)return [true,''];$result=[false,'insufficient_balance'];json_update(USERS_FILE,function(array $users)use($userId,$movieId,$price,&$result){foreach($users as &$u){if((string)($u['id']??'')!==$userId)continue;if(in_array($movieId,(array)($u['unlocked']??[]),true)){$result=[true,''];return $users;}$bal=max(0,(int)($u['coins']??0));if($bal<$price)return $users;$u['coins']=$bal-$price;$u['unlocked']=array_values(array_unique(array_merge((array)($u['unlocked']??[]),[$movieId])));$result=[true,''];return $users;}unset($u);return $users;});return $result;}
function watchlist_toggle(string $userId,string $movieId): bool{$inside=false;$saved=json_update(USERS_FILE,function(array $users)use($userId,$movieId,&$inside){foreach($users as &$u){if((string)($u['id']??'')!==$userId)continue;$list=(array)($u['watchlist']??[]);if(in_array($movieId,$list,true))$list=array_values(array_diff($list,[$movieId]));else{$list[]=$movieId;$inside=true;}$u['watchlist']=array_values(array_unique($list));return $users;}unset($u);return $users;});return $saved&&$inside;}
