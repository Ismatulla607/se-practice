#!/usr/bin/env python3
"""Refresh real official-checker counts, failure explanations and evidence logs."""
from pathlib import Path
import subprocess, sys, json, re
p=Path(__file__).resolve().parents[1]
def run(args): return subprocess.run(args,cwd=p,text=True,stdout=subprocess.PIPE,stderr=subprocess.STDOUT)
r=run([sys.executable,'tests/check_workflow.py','--json']); data=json.loads(r.stdout)
report=p/'lab-report.md'; text=report.read_text(); fails=[x for x in data['rows'] if x['verdict']!='PASS']
rows='\n'.join(f"| {x['id']} | {x['message'].replace('|','/')} |" for x in fails) or '| none | No failing checks. |'
text,n=re.subn(r'(?ms)(^### 9\.5[^\n]*\n).*?(?=^---\s*$\n\s*## 10\.)',lambda m:m[1]+'\n| Check | Why it stays |\n| --- | --- |\n'+rows+'\n\n',text)
if n!=1: raise SystemExit('Section 9.5 not found')
report.write_text(text)
s=p/'submission.yml'; text=s.read_text(); measured=data['measured']; c=data['counts']; commit=run(['git','rev-parse','--short','HEAD']).stdout.strip()
def setval(k,v):
 global text
 text=re.sub(r'(?m)^(  '+re.escape(k)+r':).*$',lambda m:m[1]+' '+str(v),text,count=1)
for k in ['pass','fail','error']:setval(k,c[k.upper()])
setval('commit',commit);setval('known_fails','['+', '.join(x['id'] for x in fails)+']')
for k in ['cases_pass','findings','findings_confirmed']:setval(k,measured.get(k) or 0)
for k,m in [('reviewer','reviewer'),('reviewed_pr','reviewed_pr'),('pull_request','pull_request'),('decision','decision')]:
 if measured.get(m):setval(k,measured[m])
if measured.get('issues'):setval('issues','['+', '.join(map(str,measured['issues']))+']')
s.write_text(text)
for name,cmd in [('checker','tests/check_workflow.py'),('validator','tests/validate_submission.py')]:
 out=run([sys.executable,cmd]).stdout;(p/'evidence'/f'{name}.txt').write_text(out);print(out)
