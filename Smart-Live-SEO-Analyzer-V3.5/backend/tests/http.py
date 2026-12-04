import os, subprocess, time, urllib.request, urllib.error, json
from playwright.sync_api import sync_playwright
from pathlib import Path
base='http://127.0.0.1:18765/'
env=dict(os.environ,SEO_SESSION_SECRET='test-secret-'+'x'*64,SEO_FRONTEND_ORIGINS='http://127.0.0.1:18766')
p=subprocess.Popen(['php','-S','127.0.0.1:18765'],env=env,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)
f=subprocess.Popen(['python','-m','http.server','18766','--bind','127.0.0.1','--directory','../frontend'],stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)
def req(path,origin=None,method='GET',token=None):
 h={} if origin is None else {'Origin':origin}
 if token:h['Authorization']='Bearer '+token
 try:r=urllib.request.urlopen(urllib.request.Request(base+path,headers=h,method=method),timeout=5)
 except urllib.error.HTTPError as e:r=e
 return r.status,r.headers,r.read()
try:
 time.sleep(1); origin='http://127.0.0.1:18766'
 for endpoint in ['api.php','image.php']:
  status,h,_=req(endpoint,origin,'OPTIONS');assert status==204 and h['Access-Control-Allow-Origin']==origin and 'Authorization' in h['Access-Control-Allow-Headers'];print('PASS preflight '+endpoint)
  status,h,_=req(endpoint,'https://evil.example','OPTIONS');assert status==403 and not h.get('Access-Control-Allow-Origin');print('PASS denied origin '+endpoint)
  status,_,_=req(endpoint,origin,'POST');assert status==401;print('PASS missing token '+endpoint)
 status,h,body=req('api.php?action=session',origin);token=json.loads(body)['token'];assert status==200 and not h.get('Set-Cookie');print('PASS anonymous session without cookies')
 assert req('api.php?action=start',origin,'GET',token)[0]==405;print('PASS method enforcement')
 assert req('api.php?action=status',origin,token=token+'x')[0]==401;print('PASS tampered token HTTP')
 status,h,body=req('api.php?action=status',origin,token=token);assert status==400 and 'Database unavailable' in json.loads(body)['error'];print('PASS authenticated HTTP reaches database boundary (driver unavailable)')

finally:
 p.terminate();f.terminate();p.wait();f.wait()
