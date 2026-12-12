import http.client, re, sys
from urllib.parse import urlencode
host='localhost'; port=int(sys.argv[1]) if len(sys.argv)>1 else 8000
count=0
def check(path, status, headers=None, method='GET', body=None, test=None):
    global count
    c=http.client.HTTPConnection(host,port,timeout=10)
    c.request(method,path,body=body,headers=headers or {}); r=c.getresponse(); data=r.read().decode('utf-8','replace'); h=dict(r.getheaders()); c.close()
    assert r.status==status, (path,r.status,status,data[:300])
    if test: assert test(data,h), (path,'content validation')
    count+=1; print('PASS',method,path,status)
    return data,h
for l in ('en','ru','kk'):
    for p in ('','about/','projects/','activities/','plans/','contact/','privacy/'):
        check('/'+l+'/'+p,200,test=lambda s,h: f'<html lang="{l}">' in s and re.search(r'<title>[^<]+</title>',s) and f'hreflang="{l}"' in s)
    check('/'+l+'/404/',404,test=lambda s,h:f'<html lang="{l}">' in s)
    check('/'+l+'/missing/',404,test=lambda s,h:f'<html lang="{l}">' in s)
check('/',302,headers={'Accept-Language':'kk-KZ,ru;q=0.9,en;q=0.8'},test=lambda s,h:h.get('Location')=='/kk/')
check('/',302,headers={'Accept-Language':'de,en;q=0'},test=lambda s,h:h.get('Location')=='/en/')
check('/admin/login.php',200);check('/admin/inbox.php',303,test=lambda s,h:h.get('Location')=='/admin/login.php');check('/admin/logout.php',303);check('/admin/_layout.php',403);check('/app/config.php',403)
check('/assets/css/site.css',200);check('/assets/js/site.js',200)
s,h=check('/en/contact/',200); cookie=h['Set-Cookie'].split(';')[0]; token=re.search(r'name="csrf" value="([a-f0-9]+)"',s)[1]
headers={'Cookie':cookie,'Content-Type':'application/x-www-form-urlencoded'}
check('/en/contact/',403,headers,method='POST',body=urlencode({'csrf':'wrong','website':''}))
check('/en/contact/',422,headers,method='POST',body=urlencode({'csrf':token,'website':'','name':'','email':'bad','message':''}),test=lambda s,h:'Enter a valid email' in s and 'value="bad"' in s)
check('/en/contact/',400,headers,method='POST',body=urlencode({'csrf':token,'website':'bot'}))
print(f'PASS: {count} HTTP checks')
