<?php
require_once __DIR__.'/core.php';
require_once __DIR__.'/svg.php';
function trackingImage(array $im): bool {
 $p=parse_url($im['url']??''); $h=strtolower($p['host']??''); $path=strtolower($p['path']??'');
 return ((int)($im['width']??0)===1 && (int)($im['height']??0)===1) || preg_match('/(^|\.)(google-analytics\.com|scorecardresearch\.com|doubleclick\.net|googletagmanager\.com)$/D',$h) || preg_match('~/(pixel|beacon|collect)(\.|/|$)~',$path);
}
function inspectImage(string $body): array {
 $m=@getimagesizefromstring($body); $allowed=['image/jpeg','image/png','image/gif','image/webp','image/avif','image/bmp'];
 if(!$m || !in_array($m['mime']??'', $allowed,true) || $m[0]<1 || $m[1]<1 || $m[0]*$m[1]>40000000) throw new Exception('Unsupported or oversized raster image');
 return ['mime'=>$m['mime'],'width'=>$m[0],'height'=>$m[1],'bytes'=>strlen($body),'hash'=>hash('sha256',$body)];
}
function fetchImage(string $url): array {
 for($i=0;$i<4;$i++){
  [$h,$ip,$port]=target($url); $body='';$location=null;$c=curl_init($url);
  curl_setopt_array($c,[CURLOPT_RESOLVE=>["$h:$port:$ip"],CURLOPT_PROXY=>'',CURLOPT_PROTOCOLS=>CURLPROTO_HTTP|CURLPROTO_HTTPS,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_TIMEOUT=>10,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_USERAGENT=>'SmartSEOImage/3.2',CURLOPT_HEADERFUNCTION=>function($c,$s)use(&$location){if(stripos($s,'Location:')===0)$location=trim(substr($s,9));return strlen($s);},CURLOPT_WRITEFUNCTION=>function($c,$s)use(&$body){if(strlen($body)+strlen($s)>5000000)return 0;$body.=$s;return strlen($s);}]);
  $ok=curl_exec($c);$status=curl_getinfo($c,CURLINFO_HTTP_CODE);curl_close($c);
  if(!$ok)throw new Exception('Image transfer failed or exceeds 5 MB');
  if(in_array($status,[301,302,303,307,308],true)&&$location){$url=absoluteUrl($url,$location);if(!$url)throw new Exception('Invalid redirect');continue;}
  if($status!==200)throw new Exception('Image HTTP '.$status);
  if(preg_match('/<svg(?:\s|>)/i',substr($body,0,4096))){$original=$body;$body=svgPreview($body);$meta=inspectImage($body);$meta['bytes']=strlen($original);$meta['hash']=hash('sha256',$original);$meta['source_format']='SVG';return [$meta,$body];}return [inspectImage($body),$body];
 }throw new Exception('Image redirect limit');
}
