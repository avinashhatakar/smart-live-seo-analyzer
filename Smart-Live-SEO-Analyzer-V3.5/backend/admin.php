<?php
// Requires web-server authentication; never trust forwarded identity headers.
if(empty($_SERVER['REMOTE_USER'])){http_response_code(403);exit('Configure Apache directory authentication before enabling administration.');}
header('Content-Type: text/plain; charset=utf-8');$cfg=require 'config.php';try{$db=new PDO($cfg['dsn'],$cfg['user'],$cfg['password']);echo 'Stored scans: '.$db->query('SELECT COUNT(*) FROM scans')->fetchColumn();}catch(Throwable $e){http_response_code(503);echo 'Database unavailable';}
