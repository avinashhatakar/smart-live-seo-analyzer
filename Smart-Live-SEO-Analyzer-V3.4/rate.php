<?php
function imageLimit(array $cfg, array $server): int {
 $local=($cfg['local_development']??false)===true && in_array($server['REMOTE_ADDR']??'', ['127.0.0.1','::1'],true);
 return max(1,min($local?10000:1000,(int)($cfg[$local?'local_image_limit':'public_image_limit']??($local?2000:200))));
}
function imageRetryAfter(int $now): int {return 3600-$now%3600;}
