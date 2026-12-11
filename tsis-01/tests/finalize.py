#!/usr/bin/env python3
"""Run from tsis-01. Record actual public HTTP observations and synchronize official checker counts.
No third-party dependencies. Does not create Git commits or screenshots or assert manual checks.
"""
import argparse, datetime, http.cookiejar, json, pathlib, re, subprocess, sys
from html.parser import HTMLParser
from urllib.parse import urljoin, urlsplit, urlencode
from urllib.request import build_opener, HTTPCookieProcessor, Request
from urllib.error import HTTPError

ROOT = pathlib.Path(__file__).resolve().parents[1]
REPORT = ROOT / 'report.md'
SUB = ROOT / 'submission.yml'
EVIDENCE = ROOT / 'evidence' / 'local'
LANGS = ('en', 'ru', 'kk')
PAGES = ('', 'about/', 'projects/', 'activities/', 'plans/', 'contact/', 'privacy/')

class HTML(HTMLParser):
    def __init__(self, data):
        super().__init__(); self.tags = []; self.feed(data.decode('utf-8', 'replace'))
    def handle_starttag(self, tag, attrs): self.tags.append((tag, dict(attrs)))
    def all(self, tag): return [a for t, a in self.tags if t == tag]


def git(*args):
    p = subprocess.run(['git', *args], cwd=ROOT, capture_output=True, text=True)
    return p.stdout.strip() if p.returncode == 0 else ''


def row(text, key, value):
    return re.sub(r'(?m)^\| '+re.escape(key)+r' \|[^\n]*\|$', lambda _: '| '+key+' | '+value+' |', text, count=1)


def field(text, key, value):
    return re.sub(r'(?m)^(  '+re.escape(key)+r':)[^\n]*$', lambda m: m[1]+' '+str(value), text, count=1)


def check_public(base):
    opener = build_opener(HTTPCookieProcessor(http.cookiejar.CookieJar()))
    results = []
    def request(path, payload=None):
        url = urljoin(base, path)
        req = Request(url, data=None if payload is None else urlencode(payload).encode(), headers={'User-Agent':'Mozilla/5.0 TSIS-01 QA'})
        try: response = opener.open(req, timeout=12)
        except HTTPError as e: response = e
        with response:
            if urlsplit(response.geturl()).scheme != 'https' or urlsplit(response.geturl()).netloc != urlsplit(base).netloc:
                raise RuntimeError('Unexpected redirect away from HTTPS origin')
            return response.status, response.read(2_000_000)
    def run(label, fn):
        try: detail = fn(); status = 'PASS'
        except Exception as e: detail = str(e) or type(e).__name__; status = 'FAIL'
        results.append({'check':label,'result':status,'detail':detail}); print(status,label,detail,flush=True)
    def languages():
        for lang in LANGS:
            for page in PAGES:
                path = f'/{lang}/{page}'; status, data = request(path); doc = HTML(data)
                assert status == 200 and any(a.get('lang') == lang for a in doc.all('html')), path+f' HTTP {status} / incorrect language'
                assert re.search(br'<title>[^<]+</title>',data), path+' missing title'
                links = {(a.get('hreflang'), a.get('href')) for a in doc.all('a')}
                assert all((other,f'/{other}/{page}') in links for other in LANGS), path+' missing same-page language link'
        return '21 routes returned HTTP 200 with expected language, title and language switch links'
    def navigation():
        visited = set()
        for lang in LANGS:
            for page in PAGES:
                status, data = request(f'/{lang}/{page}'); assert status == 200, f'{lang}/{page} HTTP {status}'
                for a in HTML(data).all('a'):
                    h = a.get('href','')
                    if h.startswith('/') and not h.startswith('//'):
                        visited.add(h.split('#')[0])
        for h in sorted(visited):
            status,_ = request(h); assert status == 200, h+f' HTTP {status}'
        return f'{len(visited)} distinct internal navigation paths returned 200'
    def assets():
        for name, signature in [('css/site.css',None),('js/site.js',None),('js/theme.js',None),('img/mark.svg',None),('img/profile.jpg',b'\xff\xd8'),('img/profile.webp',b'RIFF')]:
            status,data = request('/assets/'+name); assert status == 200 and len(data)>50, name+f' HTTP {status}'
            if signature: assert data.startswith(signature), name+' invalid signature'
        return '6 local assets accessible; JPEG and WebP signatures verified'
    def forms():
        for lang in LANGS:
            path = f'/{lang}/contact/'; status,data = request(path); assert status == 200, path+f' HTTP {status}'
            token = next((a.get('value') for a in HTML(data).all('input') if a.get('name')=='csrf'),None)
            assert token, path+' missing CSRF token'
            payload = {'csrf':token,'website':'','name':'','email':'invalid','message':''}
            status,_ = request(path,payload); assert status == 422, path+f' invalid submission HTTP {status}'
            status,_ = request(path,dict(payload,csrf='invalid')); assert status == 403, path+f' CSRF HTTP {status}'
        return 'Invalid form and CSRF tested in 3 languages. Successful storage and admin flow require separate manual testing.'
    def privacy():
        for path in ('/app/config.php','/app/config.example.php','/admin/_layout.php','/database/schema.sql'):
            status,_ = request(path); assert status in (403,404), path+f' HTTP {status}'
        return '4 private paths returned 403 or 404'
    for label, fn in [('Every language',languages),('Every navigation path',navigation),('Every asset (images, fonts, styles)',assets),('Form validation and CSRF',forms),('Private paths',privacy)]: run(label,fn)
    return results


def sync():
    p = subprocess.run([sys.executable,'tests/check_tsis.py','--json'],cwd=ROOT,capture_output=True,text=True)
    data = json.loads(p.stdout); counts=data['counts']; measured=data['measured']; bad=[r for r in data['rows'] if r['verdict']!='PASS']
    s = SUB.read_text(); s=re.sub(r'(?m)^  pass:.*$',f'  pass: {counts["PASS"]}',s); s=re.sub(r'(?m)^  fail:.*$',f'  fail: {counts["FAIL"]}',s); s=re.sub(r'(?m)^  error:.*$',f'  error: {counts["ERROR"]}',s)
    s=field(s,'known_fails','['+', '.join(r['id'] for r in bad)+']')
    head=git('rev-parse','--short','HEAD')
    if head: s=field(s,'commit',head)
    for k in ('functional_requirements','nonfunctional_requirements','user_stories','acceptance_criteria','tests','tests_passed','exchanges'):
        if k in measured: s=field(s,k,measured[k])
    SUB.write_text(s)
    report=REPORT.read_text(); start=report.index('### 9.3 '); end=report.index('## 10.',start)
    old=report[start:end]; explanations={m[1]:m[2].strip() for m in re.finditer(r'(?m)^\| ([A-Z]\d+) \| (.*?) \|$',old)}
    table='### 9.3 Checks I am keeping as FAIL or ERROR\n\n| Check | Why it stays |\n| --- | --- |\n'
    for r in bad: table+='| '+r['id']+' | '+explanations.get(r['id'],r['message']).replace('|','/')+' |\n'
    if not bad: table+='\nAll official structural checks passed on this run.\n'
    REPORT.write_text(report[:start]+table+'\n'+report[end:])
    EVIDENCE.mkdir(parents=True,exist_ok=True)
    for filename, script in [('checker-final.txt','check_tsis.py'),('validator-final.txt','validate_submission.py')]:
        p=subprocess.run([sys.executable,'tests/'+script],cwd=ROOT,capture_output=True,text=True); (EVIDENCE/filename).write_text(p.stdout+p.stderr); print(p.stdout)


def main():
    parser=argparse.ArgumentParser(description=__doc__); parser.add_argument('--url',help='actual deployed HTTPS site origin'); parser.add_argument('--launch-date',help='actual YYYY-MM-DD launch date, only if confirmed'); parser.add_argument('--source-commit',help='actual released source commit, verified in local Git'); parser.add_argument('--sync-only',action='store_true'); args=parser.parse_args()
    if args.url and not args.sync_only:
        base=args.url.rstrip('/')+'/'; u=urlsplit(base)
        if u.scheme!='https' or not u.hostname or u.path!='/' or u.query or u.fragment or u.username or u.password: parser.error('Supply the actual HTTPS origin only')
        if args.launch_date: datetime.date.fromisoformat(args.launch_date)
        if args.source_commit and (not re.fullmatch(r'[a-fA-F0-9]{7,40}',args.source_commit) or not git('rev-parse','--verify',args.source_commit+'^{commit}')): parser.error('Source commit not verified in local Git')
        results=check_public(base); EVIDENCE.mkdir(parents=True,exist_ok=True); (EVIDENCE/'public-http.json').write_text(json.dumps({'url':base,'checked_at':datetime.datetime.now(datetime.timezone.utc).isoformat(),'results':results},indent=2))
        report=REPORT.read_text(); sub=SUB.read_text()
        if results[0]['result']=='PASS':
            report=row(report,'Public URL (https://…)',base); sub=field(sub,'url',base)
            if args.launch_date: report=row(report,'Launch date',args.launch_date); sub=field(sub,'launch_date',args.launch_date)
            if args.source_commit: report=row(report,'Final commit',args.source_commit); sub=field(sub,'final_commit',args.source_commit)
        for r in results[:3]: report=row(report,r['check'],r['result']+' | '+r['detail'].replace('|','/'))
        report=row(report,'Every form','FAIL | '+results[3]['result']+': '+results[3]['detail'].replace('|','/')+' Full success flow not yet verified by this script.')
        status='PASS' if all(r['result']=='PASS' for r in results) else 'FAIL'
        line='| T-15 | deployed-site | Public HTTPS HTTP checks | Routes, assets, negative forms and private paths | '+('; '.join(r['check']+': '+r['result'] for r in results))+' | '+status+' | Python HTTPS client |\n'
        if re.search(r'(?m)^\| T-15 \|',report): report=re.sub(r'(?m)^\| T-15 \|[^\n]*\n',lambda _:line,report)
        else: report=report.replace('### 7.3 Automated checks',line+'\n### 7.3 Automated checks')
        REPORT.write_text(report); SUB.write_text(sub)
    sync()
if __name__=='__main__': main()
