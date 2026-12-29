<?php
declare(strict_types=1);
define('MOVIES_FILE',DATA_DIR.'/movies.json');
function movies_file(): string{return MOVIES_FILE;}
function movie_categories(): array{return [
'drama'=>['az'=>'Drama','tr'=>'Dram','en'=>'Drama'],'komediya'=>['az'=>'Komediya','tr'=>'Komedi','en'=>'Comedy'],'macera'=>['az'=>'Macəra','tr'=>'Macera','en'=>'Adventure'],'qorxu'=>['az'=>'Qorxu','tr'=>'Korku','en'=>'Horror'],'senedli'=>['az'=>'Sənədli','tr'=>'Belgesel','en'=>'Documentary'],'ailə'=>['az'=>'Ailə','tr'=>'Aile','en'=>'Family'],'qisa'=>['az'=>'Qısametrajlı','tr'=>'Kısa film','en'=>'Short film'],'animasiya'=>['az'=>'Animasiya','tr'=>'Animasyon','en'=>'Animation'],'4k'=>['az'=>'4K Ultra HD','tr'=>'4K Ultra HD','en'=>'4K Ultra HD']];}
function category_label(string $key): string{$cat=movie_categories()[$key]??null;return $cat?($cat[lang()]??$cat['az']):$key;}
function license_types(): array{return ['public-domain'=>['label'=>'İctimai sahə (public domain)','risky'=>false],'cc0'=>['label'=>'CC0','risky'=>false],'cc-by'=>['label'=>'CC BY','risky'=>false],'cc-by-sa'=>['label'=>'CC BY-SA','risky'=>false],'cc-by-nc'=>['label'=>'CC BY-NC (QEYRI-KOMMERSİYA)','risky'=>true],'permission'=>['label'=>'Müəllifdən yazılı icazə var','risky'=>false],'unknown'=>['label'=>'Naməlum / yoxlanmayıb','risky'=>true]];}
function movie_all(): array{return array_values(array_filter(load_json(MOVIES_FILE,[]),'is_array'));}
function movie_find(string $id): ?array{foreach(movie_all() as $m)if((string)($m['id']??'')===$id)return $m;return null;}
function movie_by_category(string $cat): array{return array_values(array_filter(movie_all(),fn($m)=>((string)($m['category']??'')===$cat||($cat==='4k'&&!empty($m['is_4k'])))));}
function movie_save(array $entry): bool{return json_update(MOVIES_FILE,function(array $all)use($entry){foreach($all as $i=>$m)if((string)($m['id']??'')===(string)$entry['id']){$all[$i]=$entry;return $all;}$all[]=$entry;return $all;});}
function render_movie_card(array $movie,?array $user): string{
 $id=(string)($movie['id']??'');$title=localized($movie,'title');$poster=(string)($movie['poster']??'');$price=(int)($movie['coin_price']??0);$locked=$price>0&&!user_has_unlocked($user,$id);
 $posterHtml=$poster!==''?'<img src="'.h($poster).'" alt="" loading="lazy">':'<span class="kb-card-fallback">'.h(mb_substr($title,0,1,'UTF-8')).'</span>';
 $lock=$locked?'<span class="kb-card-lock">🔒 '.(int)$price.'</span>':'';
 $quality=!empty($movie['is_4k'])?'<span class="kb-quality-badge">4K</span>':'';
 return '<a class="kb-card" href="/movie.php?id='.h(rawurlencode($id)).'">'.$posterHtml.$lock.$quality.'<span class="kb-card-title">'.h($title).'</span></a>';
}
function movie_delete(string $id): bool{$found=false;$saved=json_update(MOVIES_FILE,function(array $all)use($id,&$found){return array_values(array_filter($all,function($m)use($id,&$found){if((string)($m['id']??'')===$id){$found=true;return false;}return true;}));});return $saved&&$found;}
function archive_http_get(string $url): ?string{$ctx=stream_context_create(['http'=>['method'=>'GET','timeout'=>15,'header'=>"User-Agent: KinoyaBax-Admin/1.0\r\n",'ignore_errors'=>true]]);$body=@file_get_contents($url,false,$ctx);return ($body===false||$body==='')?null:$body;}
function archive_fetch_metadata(string $identifier): ?array{$identifier=trim($identifier);if($identifier===''||!preg_match('/^[a-zA-Z0-9_.\-]{2,120}$/',$identifier))return null;$raw=archive_http_get('https://archive.org/metadata/'.rawurlencode($identifier));if($raw===null)return null;$d=json_decode($raw,true);if(!is_array($d)||empty($d['metadata']))return null;$m=(array)$d['metadata'];$t=is_array($m['title']??null)?(string)reset($m['title']):(string)($m['title']??$identifier);$desc=$m['description']??'';$desc=is_array($desc)?implode(' ',array_map('strval',$desc)):(string)$desc;$desc=trim(strip_tags($desc));return ['identifier'=>$identifier,'title'=>$t!==''?$t:$identifier,'description'=>$desc,'license_url'=>(string)($m['licenseurl']??''),'year'=>(string)($m['year']??substr((string)($m['date']??''),0,4)),'poster'=>'https://archive.org/services/img/'.rawurlencode($identifier),'embed_url'=>'https://archive.org/embed/'.rawurlencode($identifier)];}
