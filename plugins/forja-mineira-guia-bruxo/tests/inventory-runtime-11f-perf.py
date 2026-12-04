#!/usr/bin/env python3
"""Read-only inventory for the future Block 13 package; does not create a ZIP or remove anything."""
from pathlib import Path
import json, hashlib
root=Path(__file__).resolve().parents[1]
runtime_data={'contract.json',*(f'projection-h{i}.json' for i in (3,4,5,6))}
def classify(p):
    x=p.relative_to(root)
    if x.parts[0] in ('tests','docs'): return 'qa-documentation'
    if x.parts[0]=='data': return 'runtime' if x.name in runtime_data else 'evidence-manifests'
    if x.name=='s14-continue-na-forja.php' or '-s14-' in x.name: return 'deferred-S14'
    if x.as_posix() in ('forja-mineira-guia-bruxo.php','readme.txt'): return 'runtime'
    if x.parts[0] in ('assets','includes','templates'): return 'runtime'
    return 'review-unknown'
rows=[]
for p in sorted(root.rglob('*')):
    if not p.is_file(): continue
    rows.append({'path':p.relative_to(root).as_posix(),'bytes':p.stat().st_size,'group':classify(p),'sha256':hashlib.sha256(p.read_bytes()).hexdigest()})
totals={}
for x in rows:
    t=totals.setdefault(x['group'],{'files':0,'bytes':0})
    t['files']+=1;t['bytes']+=x['bytes']
assert not totals.get('review-unknown'), 'Unclassified package entries: review explicitly'
assert len([x for x in rows if x['group']=='deferred-S14'])==7
assert len([x for x in rows if x['group']=='runtime' and x['path'].startswith('data/')])==5
print(json.dumps({'scope':'planning inventory only; no archive created or files removed; production gates unchanged','totals':totals,'allBytes':sum(x['bytes'] for x in rows),'runtimeFiles':[x for x in rows if x['group']=='runtime'],'retainedOutsideRuntime':[x for x in rows if x['group']!='runtime']},indent=2))
