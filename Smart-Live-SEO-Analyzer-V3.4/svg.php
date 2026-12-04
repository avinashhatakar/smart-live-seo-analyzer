<?php
function svgPreview(string $body): string {
 $python=getenv('SMARTSEO_SVG_PYTHON');
 if(!$python || !is_file($python))throw new Exception('SVG conversion disabled: configure SMARTSEO_SVG_PYTHON');
 if(strlen($body)>262144)throw new Exception('SVG input limit exceeded');
 $p=proc_open([$python,__DIR__.'/worker/svg_preview.py'],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes,null,null,['bypass_shell'=>true]);
 if(!is_resource($p))throw new Exception('SVG conversion unavailable');
 // Temporary input is bounded; worker reads it before writing output.
 fwrite($pipes[0],$body);fclose($pipes[0]);stream_set_blocking($pipes[1],false);stream_set_blocking($pipes[2],false);$out='';$deadline=microtime(true)+5;
 try { do { $out.=stream_get_contents($pipes[1]);stream_get_contents($pipes[2]);if(strlen($out)>2000000||microtime(true)>$deadline)throw new Exception('SVG conversion resource limit');$status=proc_get_status($p);if(!$status['running'])break;usleep(10000); }while(true);$out.=stream_get_contents($pipes[1]);if(!str_starts_with($out,"\x89PNG\r\n\x1a\n"))throw new Exception('SVG conversion blocked or unsupported');return $out; }
 finally {proc_terminate($p);fclose($pipes[1]);fclose($pipes[2]);proc_close($p);}
}
