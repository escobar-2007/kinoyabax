<?php
declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors','0');
define('ROOT',dirname(__DIR__));define('DATA_DIR',ROOT.'/storage');define('UPLOAD_DIR',ROOT.'/uploads');
require_once __DIR__.'/db.php';
if(session_status()!==PHP_SESSION_ACTIVE){if(getenv('DATABASE_URL'))session_set_save_handler(new DbSessions(),true);session_start();}
$configFile=ROOT.'/config.php';$config=is_file($configFile)?require $configFile:[];
const SUPPORTED_LANGS=['az','tr','en'];const SITE_NAME='Kinoya Bax';
function h($value): string{return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}
function input_str(array $source,string $key,string $default=''): string{return is_string($source[$key]??null)?trim($source[$key]):$default;}
function text_length(string $text): int{return function_exists('mb_strlen')?mb_strlen($text,'UTF-8'):strlen($text);}
function lang(): string{$r=input_str($_GET,'lang');if(in_array($r,SUPPORTED_LANGS,true))$_SESSION['lang']=$r;$c=(string)($_SESSION['lang']??'az');return in_array($c,SUPPORTED_LANGS,true)?$c:'az';}
function localized(array $item,string $field): string{$v=$item[$field]??'';if(is_array($v)){$c=lang();return (string)($v[$c]??$v['az']??(reset($v)?:''));}return (string)$v;}
function load_json(string $path,array $default=[]): array{
 if($pdo=db()){$q=$pdo->prepare('SELECT data FROM kv WHERE name = ?');$q->execute([basename($path)]);$d=json_decode((string)($q->fetchColumn()?:''),true);return is_array($d)?$d:$default;}
 if(!is_file($path))return $default;$raw=@file_get_contents($path);if($raw===false||trim($raw)==='')return $default;$d=json_decode($raw,true);return is_array($d)?$d:$default;
}
function json_update(string $path,callable $mutator): bool{
 if($pdo=db()){$name=basename($path);$pdo->beginTransaction();try{$pdo->prepare("INSERT INTO kv VALUES (?, '[]') ON CONFLICT DO NOTHING")->execute([$name]);$q=$pdo->prepare('SELECT data FROM kv WHERE name = ? FOR UPDATE');$q->execute([$name]);$d=json_decode((string)$q->fetchColumn(),true);$d=$mutator(is_array($d)?$d:[]);$pdo->prepare('UPDATE kv SET data = ? WHERE name = ?')->execute([json_encode($d,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),$name]);$pdo->commit();}catch(Throwable $e){$pdo->rollBack();error_log($e->getMessage());return false;}return true;}
 $dir=dirname($path);if(!is_dir($dir)&&!mkdir($dir,0755,true)&&!is_dir($dir))return false;$fp=fopen($path,'c+');if(!$fp)return false;if(!flock($fp,LOCK_EX)){fclose($fp);return false;}$size=filesize($path)?:0;$raw=$size>0?fread($fp,$size):'';$d=json_decode((string)$raw!==''?(string)$raw:'[]',true);if(!is_array($d))$d=[];$d=$mutator($d);rewind($fp);ftruncate($fp,0);fwrite($fp,(string)json_encode($d,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));fflush($fp);flock($fp,LOCK_UN);fclose($fp);return true;
}
function csrf_token(): string{if(empty($_SESSION['csrf_token'])||!is_string($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));return $_SESSION['csrf_token'];}
function csrf_field(): string{return '<input type="hidden" name="csrf_token" value="'.h(csrf_token()).'">';}
function csrf_verify(?string $token=null): bool{$token??=input_str($_POST,'csrf_token');return $token!==''&&hash_equals(csrf_token(),$token);}
function safe_external_url(string $url): bool{return (bool)preg_match('~^https://~i',$url);}
require_once __DIR__.'/auth.php';
require_once __DIR__.'/coins.php';
require_once __DIR__.'/v2.php';
require_once __DIR__.'/movies.php';
require_once __DIR__.'/series.php';
require_once __DIR__.'/banners.php';
require_once __DIR__.'/icons.php';
