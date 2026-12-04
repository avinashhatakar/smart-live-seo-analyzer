<?php
function transportFail(int $status,string $message): never {http_response_code($status);echo json_encode(['error'=>$message]);exit;}
function transportConfig(): array {return require __DIR__.'/config.php';}
function transportCors(array $cfg): void {
 header('Content-Type: application/json');header('Cache-Control: no-store');header('X-Content-Type-Options: nosniff');header('Vary: Origin');
 $origin=$_SERVER['HTTP_ORIGIN']??'';
 if($origin!==''){
  $allowed=$cfg['frontend_origins'];
  $same=$cfg['backend_origin'];
  if(!in_array($origin,$allowed,true)&&$origin!==$same)transportFail(403,'Origin not allowed');
  header('Access-Control-Allow-Origin: '.$origin);header('Access-Control-Expose-Headers: Retry-After');
 }
 if(($_SERVER['REQUEST_METHOD']??'')==='OPTIONS'){
  if($origin==='')transportFail(403,'Origin required');
  header('Access-Control-Allow-Methods: GET, POST, OPTIONS');header('Access-Control-Allow-Headers: Authorization, Content-Type');header('Access-Control-Max-Age: 600');http_response_code(204);exit;
 }
}
function anonymousToken(array $cfg): string {
 $key=$cfg['session_secret'];if(strlen($key)<32)transportFail(503,'Configure SEO_SESSION_SECRET (at least 32 characters)');
 $payload=bin2hex(random_bytes(32)).'.'.(time()+7200);return $payload.'.'.hash_hmac('sha256',$payload,$key);
}
function tokenOwner(string $token,string $key,?int $now=null): ?string {
 if(strlen($key)<32||!preg_match('/^([a-f0-9]{64})\.([0-9]{1,12})\.([a-f0-9]{64})$/D',$token,$m))return null;
 if((int)$m[2]<=($now??time())||!hash_equals(hash_hmac('sha256',$m[1].'.'.$m[2],$key),$m[3]))return null;
 return hash('sha256',$m[1]);
}
function transportOwner(array $cfg): string {
 $auth=$_SERVER['HTTP_AUTHORIZATION']??$_SERVER['REDIRECT_HTTP_AUTHORIZATION']??'';
 if(!str_starts_with($auth,'Bearer '))transportFail(401,'Start a new audit to obtain a session');
 $owner=tokenOwner(substr($auth,7),$cfg['session_secret']);if($owner===null)transportFail(401,'Session expired or invalid; start a new audit');return $owner;
}
