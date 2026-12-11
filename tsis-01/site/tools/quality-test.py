"""Local integration and structural checks. No live-host or browser results are implied."""
import http.client, re, sys, json
from html.parser import HTMLParser
from pathlib import Path
from urllib.parse import urlencode
P=int(sys.argv[1]) if len(sys.argv)>1 else 8765
ROOT=Path(__file__).resolve().parents[1]
class HTML(HTMLParser):
 def __init__(self,s):
  super().__init__();self.tags=[];self.feed(s)
 def handle_starttag(self,t,a): self.tags.append((t,dict(a)))
 def get(self,t): return [a for n,a in self.tags if n==t]
def req(path,method='GET',data=None,headers=None):
 c=http.client.HTTPConnection('127.0.0.1',P,timeout=5);c.request(method,path,data,headers or {});r=c.getresponse();b=r.read();h=dict(r.getheaders());code=r.status;c.close();return code,b,h
def html(path):
 c,b,h=req(path);assert c==200,(path,c);return HTML(b.decode()),b.decode(),h
results=[]
def run(i,cat,steps,expected,fn):
 try: observed=fn();status='PASS'
 except Exception as ex: observed=f'{type(ex).__name__}: {ex}';status='FAIL'
 results.append(dict(id=i,category=cat,steps=steps,expected=expected,observed=observed,result=status,environment='Local PHP / Python (HTTP or source)'));print(f'{status} {i}: {observed}')
langs=('en','ru','kk');pages=('', 'about/','projects/','activities/','plans/','contact/','privacy/')
def routes():
 for l in langs:
  for p in pages: html('/'+l+'/'+p)
 return '21 routes returned HTTP 200'
def switch():
 for l in langs:
  for p in pages:
   x,s,h=html('/'+l+'/'+p); assert x.get('html')[0]['lang']==l
   a=[(a.get('hreflang'),a.get('href')) for a in x.get('a')]
   assert all((k,'/'+k+'/'+p) in a for k in langs)
 return '21 pages have correct lang and same-page links to all 3 languages'
def root():
 for l in langs:
  c,b,h=req('/',headers={'Accept-Language':l});assert (c,h.get('Location'))==(302,'/'+l+'/')
 return 'Root redirected to en, ru and kk for corresponding headers'
def links():
 for l in langs:
  for p in pages:
   x,s,h=html('/'+l+'/'+p)
   for a in x.get('a'):
    h=a.get('href','');
    if h.startswith('/'):
     assert req(h)[0] == 200, h
    if h.startswith('https://') and a.get('target')=='_blank': assert {'noopener','noreferrer'}<=set(a.get('rel','').split())
 return 'Internal links returned 200; external new-tab links include noopener and noreferrer; external uptime not checked'
def images():
 for l in langs:
  x,s,h=html('/'+l+'/');assert len(x.get('img'))==1
  a=x.get('img')[0];assert a['alt'] and a['width'] and a['height'];assert a['loading']=='eager'
 for p,magic in [('profile.jpg',b'\xff\xd8'),('profile.webp',b'RIFF')]:
  c,b,h=req('/assets/img/'+p);assert c==200 and b.startswith(magic)
 return 'Three translated alt attributes; JPEG and WebP returned valid signatures'
def metadata():
 for l in langs:
  for p in pages:
   x,s,h=html('/'+l+'/'+p);assert any(a.get('charset','').lower()=='utf-8' for a in x.get('meta'));assert re.search('<title>[^<]+</title>',s);assert any(a.get('name')=='description' and a.get('content') for a in x.get('meta'))
 return '21 pages: UTF-8, title, nonempty description'
def responsive():
 x,s,h=html('/en/');assert any(a.get('name')=='viewport' for a in x.get('meta'));css=req('/assets/css/site.css')[1].decode();assert '@media (max-width:800px)' in css and '@media (max-width:520px)' in css
 return 'Viewport and 800/520px rules present; visual layout not tested'
def a11y():
 for l in langs:
  x,s,h=html('/'+l+'/contact/');assert len(x.get('h1'))==1 and len(x.get('main'))==1;assert any(a.get('href')=='#main' for a in x.get('a'));assert {'name','email','message'} <= {a.get('for') for a in x.get('label')}
 css=req('/assets/css/site.css')[1].decode();assert ':focus-visible' in css and 'prefers-reduced-motion' in css
 return 'Contact pages: h1, main, skip link and labels; focus/reduced-motion CSS present (structural check)'
def form():
 for l in langs:
  x,s,h=html('/'+l+'/contact/');cookie=h['Set-Cookie'].split(';')[0];token=re.search(r'name="csrf" value="([a-f0-9]+)"',s)[1];head={'Cookie':cookie,'Content-Type':'application/x-www-form-urlencoded'}
  payload={'csrf':token,'website':'','name':'<script>alert(1)</script>','email':'bad','message':''}
  c,b,h=req('/'+l+'/contact/','POST',urlencode(payload),head);assert c==422 and b'&lt;script&gt;' in b and b'<script>alert(1)</script>' not in b
  c,b,h=req('/'+l+'/contact/','POST',urlencode(dict(payload,csrf='wrong')),head);assert c==403
  c,b,h=req('/'+l+'/contact/','POST',urlencode(dict(payload,website='bot')),head);assert c==400
 return 'All three languages: invalid form 422 with escaped preserved value, CSRF 403, honeypot 400'
def failure():
 x,s,h=html('/en/contact/');cookie=h['Set-Cookie'].split(';')[0];token=re.search(r'name="csrf" value="([a-f0-9]+)"',s)[1];c,b,h=req('/en/contact/','POST',urlencode({'csrf':token,'website':'','name':'Local QA','email':'qa@example.invalid','message':'Synthetic local test'}),{'Cookie':cookie,'Content-Type':'application/x-www-form-urlencoded'});assert c==503 and b'temporarily unavailable' in b and b'SQLSTATE' not in b
 return 'Valid synthetic message with no DB configuration returned 503 and generic error; no persistence tested'
def protected():
 assert req('/admin/inbox.php')[0]==303 and req('/admin/logout.php')[0]==303
 for p in ['/app/config.php','/app/config.example.php','/admin/_layout.php','/database/schema.sql']:
  assert req(p)[0]==403
 return 'Unauthenticated inbox/logout redirected; four private paths denied locally'
def missing():
 for l in langs:
  c,b,h=req('/'+l+'/missing/');assert c==404 and ('<html lang="'+l+'">').encode() in b
 return 'Unknown route returned localized 404 in all three languages'
def assets():
 for p in ['css/site.css','js/site.js','js/theme.js','img/mark.svg']:
  c,b,h=req('/assets/'+p);assert c==200 and len(b)>50
 return 'CSS, two JavaScript files and SVG returned 200'
for args in [
 ('T-01','navigation','GET every public route','21 HTTP 200',routes),('T-02','language switching','Inspect links and language attribute on every page','Same page retained in three languages',switch),('T-03','language switching','Send three Accept-Language headers','Correct 302 redirect',root),('T-04','links','Traverse internal anchors and inspect external link rel','No broken internal links; safe external tab attributes',links),('T-05','accessibility','Inspect profile picture and image bytes','Translated alt and both formats',images),('T-06','accessibility','Inspect metadata in all languages','UTF-8 and translated metadata present',metadata),('T-07','responsive layout','Inspect viewport and stylesheet breakpoints','Responsive rules present (static only)',responsive),('T-08','accessibility','Inspect semantic controls and stylesheet','Labels, skip link, focus and reduced motion rules',a11y),('T-09','forms','POST invalid data, bad token and honeypot in all languages','422, 403, 400; escaped input',form),('T-10','error handling','POST valid synthetic message without DB','Graceful 503 without private error',failure),('T-11','error handling','Try unauthenticated inbox and private paths','Redirect and 403',protected),('T-12','error handling','Request unknown paths','Localized 404',missing),('T-13','links','GET stylesheet, scripts and mark','All assets accessible',assets)]:run(*args)
Path(sys.argv[2] if len(sys.argv)>2 else 'quality-results.json').write_text(json.dumps(results,ensure_ascii=False,indent=2))
print(f'{sum(r["result"]=="PASS" for r in results)}/{len(results)} local checks passed')
