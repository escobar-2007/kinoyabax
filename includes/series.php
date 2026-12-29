<?php
declare(strict_types=1);
define('SERIES_FILE',DATA_DIR.'/series.json');
function series_all(): array{return array_values(array_filter(load_json(SERIES_FILE,[]),'is_array'));}
function series_find(string $id): ?array{foreach(series_all() as $s)if((string)($s['id']??'')===$id)return $s;return null;}
function series_save(array $entry): bool{return json_update(SERIES_FILE,function(array $all)use($entry){foreach($all as $i=>$s)if((string)($s['id']??'')===(string)$entry['id']){$all[$i]=$entry;return $all;}$all[]=$entry;return $all;});}
function series_episode_count(array $s): int{$n=0;foreach((array)($s['seasons']??[]) as $season)$n+=count((array)($season['episodes']??[]));return $n;}
function series_add_episode(string $id,int $season,string $title,int $duration,string $url,string $description): bool{
 if($season<1||$season>50||trim($title)===''||$duration<1||$duration>600||!preg_match('~^https://~i',$url))return false;
 $saved=false;json_update(SERIES_FILE,function(array $all)use($id,$season,$title,$duration,$url,$description,&$saved){foreach($all as &$s){if((string)($s['id']??'')!==$id)continue;$s['seasons']=is_array($s['seasons']??null)?$s['seasons']:[];$key=(string)$season;if(!isset($s['seasons'][$key]))$s['seasons'][$key]=['number'=>$season,'episodes'=>[]];$eps=(array)($s['seasons'][$key]['episodes']??[]);$eps[]=['id'=>bin2hex(random_bytes(6)),'number'=>count($eps)+1,'title'=>trim($title),'duration'=>$duration,'video_url'=>$url,'description'=>trim($description)];$s['seasons'][$key]['episodes']=$eps;$saved=true;break;}unset($s);return $all;});return $saved;
}
