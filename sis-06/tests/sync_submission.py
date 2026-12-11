"""Sync declaration with actual checker output; do not modify supplied checkers."""
from pathlib import Path
import json, re, subprocess, sys
ROOT=Path(__file__).resolve().parents[1]
def run(script,*args):
    return subprocess.run([sys.executable,str(ROOT/'tests'/script),*args],cwd=ROOT,text=True,capture_output=True)
r=run('check_sis.py','--json'); data=json.loads(r.stdout); counts=data['counts']; measured=data['measured']
failed=[row['id'] for row in data['rows'] if row['verdict']!='PASS']
p=ROOT/'submission.yml'; s=p.read_text()
values={'pass':counts['PASS'],'fail':counts['FAIL'],'error':counts['ERROR'],'commit':subprocess.check_output(['git','-C',str(ROOT),'rev-parse','--short','HEAD'],text=True).strip(),'known_fails':'['+', '.join(failed)+']'}
for k in ('test_cases','code_pass','lowcode_pass','findings','findings_confirmed','fixes','exchanges','selected','release'):
    if k in measured: values[k]=measured[k]
for k,v in values.items(): s=re.sub(r'(?m)^(  '+re.escape(k)+r':).*$',lambda m:m[1]+' '+str(v),s)
p.write_text(s)
# Keep actual remaining checker issues synchronized; use existing specific explanations if available.
report=ROOT/'report.md'; t=report.read_text(); head='### 11.3 Checks I am keeping as FAIL or ERROR'; before,sep,tail=t.partition(head)
if sep:
    old={m.group(1):m.group(2).strip() for m in re.finditer(r'(?m)^\|\s*([A-Z]\d+)\s*\|\s*([^|\n]+)\|',tail)}
    rows=['| Check | Why it stays |','| --- | --- |']
    for row in data['rows']:
        if row['id'] in failed: rows.append('| '+row['id']+' | '+old.get(row['id'],row['message']).replace('|','/')+' |')
    if not failed: rows.append('| none | All checks passed |')
    report.write_text(before+head+'\n\n'+'\n'.join(rows)+'\n')
for script,out in [('check_sis.py','checker.txt'),('validate_submission.py','validator.txt')]:
    result=run(script); (ROOT/'evidence'/out).write_text(result.stdout+result.stderr); print(result.stdout,end='')
