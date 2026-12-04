<?php
require __DIR__.'/../rate.php';
$cases=[imageLimit([],['REMOTE_ADDR'=>'127.0.0.1'])===200,imageLimit(['local_development'=>true],['REMOTE_ADDR'=>'127.0.0.1'])===2000,imageLimit(['local_development'=>true],['REMOTE_ADDR'=>'::1'])===2000,imageLimit(['local_development'=>true],['REMOTE_ADDR'=>'8.8.8.8'])===200,imageLimit([],['REMOTE_ADDR'=>'8.8.8.8','HTTP_X_FORWARDED_FOR'=>'127.0.0.1'])===200,imageRetryAfter(3600)===3600,imageRetryAfter(7199)===1];foreach($cases as $i=>$ok){echo ($ok?'PASS':'FAIL').' rate '.($i+1).PHP_EOL;if(!$ok)exit(1);}
