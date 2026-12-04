# Strict subset: no external references, CSS, scripts, filters or embedded images.
import sys, io, re
from defusedxml import ElementTree as ET
import cairosvg
from PIL import Image
raw=sys.stdin.buffer.read(262145)
if len(raw)>262144: raise ValueError('SVG input limit')
root=ET.fromstring(raw)
ns='{http://www.w3.org/2000/svg}'
allowed={'svg','g','path','rect','circle','ellipse','line','polyline','polygon','title','desc'}
attrs={'width','height','viewBox','x','y','x1','x2','y1','y2','cx','cy','r','rx','ry','d','points','fill','stroke','stroke-width','stroke-linecap','stroke-linejoin','fill-rule','clip-rule','opacity','fill-opacity','stroke-opacity','transform','preserveAspectRatio'}
if root.tag!=ns+'svg': raise ValueError('Not SVG')
for i,e in enumerate(root.iter()):
 if i>=1000 or e.tag not in {ns+t for t in allowed}: raise ValueError('Unsupported SVG element')
 for k,v in e.attrib.items():
  if k not in attrs or len(v)>20000 or re.search(r'url\s*\(|[<>:&\\]',v,re.I): raise ValueError('Unsupported SVG attribute')
  if k in {'fill','stroke'} and not re.fullmatch(r'#[0-9a-fA-F]{3,8}|[a-zA-Z]+',v): raise ValueError('Unsupported paint')
# Fixed output size; no external resource resolution even if validation misses something.
from cairosvg.surface import PNGSurface
png=PNGSurface.convert(bytestring=ET.tostring(root),output_width=512,output_height=512,unsafe=False,url_fetcher=lambda *a,**k: (_ for _ in ()).throw(ValueError('External resource blocked')))
Image.open(io.BytesIO(png)).verify()
sys.stdout.buffer.write(png)
