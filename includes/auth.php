<?php
declare(strict_types=1);

define('USERS_FILE', DATA_DIR . '/users.json');
function users_file(): string { return USERS_FILE; }

function user_find(string $id): ?array {
    if($id==='') return null;
    foreach(load_json(USERS_FILE,[]) as $user) if(is_array($user)&&(string)($user['id']??'')===$id) return $user;
    return null;
}
function user_find_by_username(string $username): ?array {
    $username=mb_strtolower(trim($username),'UTF-8'); if($username==='')return null;
    foreach(load_json(USERS_FILE,[]) as $user) if(is_array($user)&&mb_strtolower((string)($user['username']??''),'UTF-8')===$username)return $user;
    return null;
}
function current_user(): ?array {
    $id=$_SESSION['user_id']??null;
    return is_string($id)&&$id!==''?user_find($id):null;
}
function admin_ids(): array { global $config; return array_map('strval',(array)($config['admin_ids']??[])); }
function is_admin(?array $user=null): bool { $user??=current_user(); return $user!==null&&in_array((string)$user['id'],admin_ids(),true); }
function require_admin(): void { if(!is_admin()){http_response_code(404);echo '404';exit;} }
function require_login(string $redirectTo): array {
    $user=current_user(); if($user===null){header('Location: /login.php?redirect='.rawurlencode($redirectTo));exit;} return $user;
}
/** @return array{0: bool, 1: string} */
function register_user(string $username,string $password,string $referralCode=''): array {
    $username=trim($username);
    if(text_length($username)<3||text_length($username)>30||!preg_match('/^[\p{L}\p{N}_.\- ]+$/u',$username))return [false,'invalid_username'];
    if(strlen($password)<8)return [false,'invalid_password'];
    if(user_find_by_username($username)!==null)return [false,'taken'];
    $id=bin2hex(random_bytes(8));
    $saved=json_update(USERS_FILE,function(array $users)use($id,$username,$password,$referralCode){
        foreach($users as $u)if(mb_strtolower((string)($u['username']??''),'UTF-8')===mb_strtolower($username,'UTF-8'))return $users;
        $user=[
            'id'=>$id,'username'=>$username,'password_hash'=>password_hash($password,PASSWORD_DEFAULT),
            'coins'=>50,'watchlist'=>[],'unlocked'=>[],'daily'=>['date'=>'','tasks'=>[]],'created_at'=>date('c')
        ];
        $user=array_merge($user,v2_default_user_fields($username));
        $users=v2_apply_referral_to_users($users,$id,$referralCode);
        $users[]=$user;
        return $users;
    });
    if(!$saved)return [false,'error'];
    $_SESSION['user_id']=$id;
    return [true,$id];
}
function attempt_login(string $username,string $password): bool {
    $user=user_find_by_username($username);
    if($user===null||!password_verify($password,(string)($user['password_hash']??'')))return false;
    $_SESSION['user_id']=(string)$user['id'];return true;
}
