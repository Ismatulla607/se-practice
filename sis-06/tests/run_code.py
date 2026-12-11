from pathlib import Path
import sys, json
sys.path.insert(0, str(Path(__file__).resolve().parents[1] / 'code'))
from logic import decide

cases=json.loads(Path(__file__).with_name('cases.json').read_text())
results=[]
for c in cases:
    try:
        observed=decide(c['request'],c['stock'])
    except Exception as exc:
        observed=f'{type(exc).__name__}: {exc}'
    verdict='PASS' if observed==c['expected'] else 'FAIL'
    results.append(dict(id=c['id'],observed=observed,verdict=verdict))
    print(c['id'], verdict, observed)
print(f'{sum(r["verdict"]=="PASS" for r in results)}/{len(results)} passed')
if len(sys.argv)>1:
    Path(sys.argv[1]).write_text(json.dumps(results,indent=2)+'\n')
sys.exit(any(r['verdict']=='FAIL' for r in results))
