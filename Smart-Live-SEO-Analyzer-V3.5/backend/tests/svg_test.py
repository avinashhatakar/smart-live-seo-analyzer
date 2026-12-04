import subprocess,sys
base='<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">%s</svg>'
for name,xml,ok in [('basic',base%'<path d="M0 0 L24 24" stroke="black"/>',True),('script',base%'<script/>',False),('external',base%'<image href="http://127.0.0.1/a"/>',False),('css',base%'<rect style="fill:red"/>',False),('entity','<!DOCTYPE svg [<!ENTITY x SYSTEM "file:///etc/passwd">]>'+base%'&x;',False)]:
 r=subprocess.run([sys.executable,'worker/svg_preview.py'],input=xml.encode(),capture_output=True,timeout=5);assert (r.returncode==0 and r.stdout.startswith(b'\x89PNG'))==ok,name;print('PASS SVG',name)
