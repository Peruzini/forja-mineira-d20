import http.client,json,sys,re
phase=sys.argv[1]
checks=0
def ok(v,m):
 global checks
 assert v,m
 checks+=1;print('PASS '+phase+': '+m)
def req(path,method='GET',body=None,cookie=None):
 c=http.client.HTTPConnection('127.0.0.1',8080,timeout=15)
 headers={'Host':'forjamineirad20.com.br'}
 if cookie:headers['Cookie']='forja_b5_voter='+cookie
 if body is not None:headers.update({'Content-Type':'application/json','Origin':'https://forjamineirad20.com.br'})
 c.request(method,path,json.dumps(body) if body is not None else None,headers)
 r=c.getresponse(); status=r.status; data=r.read().decode();c.close();return status,data
cookie='a'*48
api='/?rest_route=/forja-home-b5/v1/vote'
s,h=req('/');ok(s==200,'actual WordPress Home HTTP 200')
if phase=='fallback':
 ok('data-forja-b4-vencedor' in h and 'data-forja-b5-vote=' not in h and 'data-fmb-vote' not in h,'historical winner, no open legacy ballot')
 ok('id="qa-original-theme-home"' not in h,'static page template preserved')
elif phase=='guide-fallback':
 ok('id="biblioteca"' not in h and 'fmb-featured-guide' in h,'protected guide activates fallback')
else:
 for k in ['fmb-home-hero-title','biblioteca','oficina','radar-noticias-home','votacao-proxima-build','menu-principal']:
  ok(h.count('id="'+k+'"')==1,'unique '+k)
 ok('Notícia QA mais recente' in h and 'Notícia QA antiga' not in h,'live category query in test DB')
 ok('id="qa-original-theme-home"' not in h,'static page template selected')
 ok('data-forja-b5-vote="02"' in h,'poll 02 active')
 if phase in ['coexist','standalone']:
  # WordPress may emit either quote style for attributes.
  ids=re.findall(r'\bid\s*=\s*["\']([^"\']+)["\']',h)
  print('NAV_IDS='+json.dumps([x for x in ids if 'navigation' in x or 'forja-home' in x]))
  print('NAV_TAGS='+json.dumps([x[:300] for x in re.findall(r'<script\b[^>]*>',h) if 'navigation' in x or 'home-b5' in x]))
  ok(ids.count('forja-home-navigation-js')==1 and ids.count('fmd20-navigation-js')==0,'one Home navigation controller')
  ok('forja-home-v2-candidate-css' not in h and 'forja-home-b4-vencedor-css' not in h,'old CSS handles absent')
  ok(h.count('id="forja-home-b5-css"')+h.count("id='forja-home-b5-css'")==1,'one consolidated stylesheet')
  ok(h.count('id="forja-home-b5-js"')+h.count("id='forja-home-b5-js'")==1,'one consolidated script')
 s,x=req('/pagina-interna-qa/');ok(s==200 and 'forja-home-navigation-js' not in x and 'forja-home-b5-css' not in x and 'fmd20-navigation-js' in x,'internal page isolated')
 s,j=req(api,cookie=cookie);d=json.loads(j);ok(s==200 and d['poll_id']==2 and d['open'] is True and set(d)=={'poll_id','open','has_voted'},'REST public contract no counts')
 if phase=='original':
  ok(d['has_voted'] is False,'fresh synthetic browser')
  s,j=req(api,'POST',{'candidate':'link','poll_id':2},cookie);ok(s==200 and json.loads(j)['registered'] is True,'seed synthetic vote on original plugin')
 else:
  ok(d['has_voted'] is True,'original vote survives')
  s,j=req(api,'POST',{'candidate':'link','poll_id':2},cookie);ok(s==409 and json.loads(j)['code']=='already_voted','duplicate vote blocked')
 s,j=req('/?rest_route=/forja-mineira/v1/vote');d=json.loads(j);ok(s==200 and d['poll_id']==1 and d['open'] is False,'round 01 preserved')
print('PHASE_TOTAL='+str(checks))
