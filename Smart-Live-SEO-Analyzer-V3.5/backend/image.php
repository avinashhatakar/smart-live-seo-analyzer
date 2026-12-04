<?php
require __DIR__.'/image_lib.php';
require __DIR__.'/rate.php';
require __DIR__.'/transport.php';$cfg=transportConfig();transportCors($cfg);
try{
 if($_SERVER['REQUEST_METHOD']!=='POST')transportFail(405,'POST required');
 $owner=transportOwner($cfg);
 $id=(string)($_POST['id']??'');$url=(string)($_POST['url']??'');if(!preg_match('/^[a-f0-9]{32}$/D',$id)||strlen($url)>2048)throw new Exception('Invalid image request');
 $cfg=require 'config.php';$db=new PDO($cfg['dsn'],$cfg['user'],$cfg['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $q=$db->prepare('SELECT state FROM scans WHERE id=? AND owner=?');$q->execute([$id,$owner]);$s=json_decode($q->fetchColumn()?:'null',true);$found=false;
 foreach($s['pages']??[] as $p)foreach($p['images']??[] as $im)if($im['url']===$url&&!trackingImage($im))$found=true;
 if(!$found)throw new Exception('Image not in your audit or excluded as tracking');
 $now=time();$limit=imageLimit($cfg,$_SERVER);$bucket=hash('sha256','image'.($_SERVER['REMOTE_ADDR']??'unknown').gmdate('YmdH',$now));$db->prepare('INSERT INTO rate_limits(bucket,hits) VALUES(?,1) ON DUPLICATE KEY UPDATE hits=hits+1')->execute([$bucket]);$q=$db->prepare('SELECT hits FROM rate_limits WHERE bucket=?');$q->execute([$bucket]);if((int)$q->fetchColumn()>$limit){$retry=imageRetryAfter($now);http_response_code(429);header('Retry-After: '.$retry);echo json_encode(['error'=>'Hourly image limit reached ('.$limit.')','code'=>'image_rate_limit','retry_after'=>$retry]);exit;}
 [$meta,$body]=fetchImage($url);echo json_encode($meta+['data'=>base64_encode($body)]);
}catch(Throwable $e){http_response_code(400);echo json_encode(['error'=>$e instanceof PDOException?'Database unavailable':($e instanceof Error?'Image service unavailable':$e->getMessage())]);}
