from pathlib import Path
import json,re,base64,hashlib,zipfile,subprocess,urllib.request,html,sys
root=Path.cwd(); p=root/'plugins/forja-home-b5-votacao-02'; out=root/'dist';out.mkdir(exist_ok=True)
fixture=json.loads(Path('/tmp/home-11e-fixture.json').read_text())
sha=lambda b:hashlib.sha256(b).hexdigest()
def read(f):return Path(f).read_text()
theme=read('tests/home-11d/fixtures/theme-style.css')
build=read('plugins/forja-mineira-builds/assets/css/home.css')
css=read(p/'assets/css/home-b5.css')
nav=read(p/'assets/js/home-navigation.js')
js=read(p/'assets/js/home-b5.js')
legacy=read('tests/home-11d/fixtures/theme-navigation.js')
def old(f):return subprocess.check_output(['git','show','877a7e1cf8f85c205d254a7ce20528561d2cb375:plugins/forja-home-b5-votacao-02/'+f]).decode()
legacycss='\n'.join(old(f) for f in ['assets/css/b4-vencedor.css','assets/css/home-b5.css','assets/home-v2.css'])
legacyjs=legacy+'\n'+old('assets/js/home-b5.js')+'\n'+old('assets/home-v2.js')
site='https://forjamineirad20.com.br'
header='<a class="skip-link" href="#conteudo">Pular para o conteúdo</a><header class="site-header"><div class="wrap header-row"><a class="brand" href="'+site+'/" aria-label="Forja Mineira D20 — início"><img src="'+site+'/wp-content/themes/forja-mineira-d20/assets/marca.png" alt="Forja Mineira" width="1776" height="888"><span>D20</span></a><button type="button" class="menu-toggle" aria-expanded="false" aria-controls="menu-principal">Menu</button><nav class="site-nav" id="menu-principal" aria-label="Menu principal"><ul id="menu-atual" class="menu">'
for url,label in [('/','Inicio'),('/builds/','Builds'),('/guias/','Guias'),('/radar-dnd/','Radar D&amp;D'),('/ferramentas/','Ferramentas de RPG')]:
 header+='<li class="menu-item"><a href="'+site+url+'"'+(' aria-current="page"' if url=='/' else '')+'>'+label+'</a></li>'
header+='</ul></nav></div></header>'
footer='<footer class="site-footer"><div class="wrap">Forja Mineira D20 · RPG com raízes brasileiras</div></footer>'
body=header+'<main class="wrap" id="conteudo"><article class="article"><h1>Inicio</h1><div class="article-content">'+fixture['hero']+fixture['cycle']+fixture['library']+'</div></article></main>'+footer
assets={}
# Embedding exact approved plugin artwork, plus the public theme logo if available.
def embedded(m):
 url=m.group(0); path=url.split('?')[0].split('/wp-content/',1)[1]
 if path in assets:return assets[path]['data']
 if path.startswith('plugins/'):
  f=root/path
  if not f.is_file():raise RuntimeError('Missing approved image '+path)
  b=f.read_bytes()
 else:
  req=urllib.request.Request(url,headers={'User-Agent':'Mozilla/5.0 (Forja Home QA)'})
  with urllib.request.urlopen(req,timeout=15) as response:b=response.read()
  if not b.startswith(b'\x89PNG\r\n\x1a\n'):raise RuntimeError('Public theme logo is not PNG')
 mime='image/png' if path.endswith('.png') else 'image/webp'
 data='data:'+mime+';base64,'+base64.b64encode(b).decode()
 assets[path]={'data':data,'sha256':sha(b),'bytes':len(b)}
 return data
# Only source image URLs are replaced; canonical links remain clickable.
body=re.sub(r'https://forjamineirad20\.com\.br/wp-content/(?:plugins|themes)/[^"\'<>\s]+?\.(?:webp|png)(?:\?ver=[^"\'<>\s]+)?',embedded,body)
# The JSON script uses escaped slashes; localize those sources before the filters re-render.
def localize_data(m):
 guides=json.loads(m.group(2))
 for guide in guides:
  match=re.fullmatch(r'https://forjamineirad20\.com\.br/wp-content/(?:plugins|themes)/[^"\s]+?\.(?:webp|png)(?:\?ver=[^"\s]+)?',guide['src'])
  if not match:raise RuntimeError('Unexpected guide source '+guide['id'])
  guide['src']=embedded(match)
 return m.group(1)+json.dumps(guides,ensure_ascii=False).replace('<','\\u003c')+m.group(3)
body=re.sub(r'(<script type="application/json" id="fv2-data">)(.*?)(</script>)',localize_data,body,flags=re.S)
# Freeze only the fixture article, never pretend it is the live feed.
body=body.replace('Notícia sintética dinâmica','Notícia de demonstração do Radar').replace(site+'/noticia-sintetica/',site+'/radar-dnd/')
# Ensure preview never sends a request to a production voting endpoint.
body=body.replace(site+'/wp-json/forja-home-b5/v1/vote','https://preview.invalid/vote')
mock=r"""(()=>{const original=window.fetch.bind(window);window.__previewVotes=[];window.fetch=async(input,options={})=>{const url=typeof input==='string'?input:input.url;if(url==='https://preview.invalid/vote'){if((options.method||'GET').toUpperCase()==='POST'){const b=JSON.parse(options.body);window.__previewVotes.push(b);return new Response(JSON.stringify({registered:true,poll_id:2,candidate:b.candidate}),{status:200,headers:{'Content-Type':'application/json'}})}return new Response(JSON.stringify({poll_id:2,open:true,has_voted:false}),{status:200,headers:{'Content-Type':'application/json'}})}throw new Error('Rede bloqueada na prévia isolada');};})();"""
earlycss='@media(max-width:600px){html.fmd20-nav-early .site-header .menu-toggle{display:block}html.fmd20-nav-early .site-header .menu-toggle[aria-expanded="false"] + #menu-principal{display:none}}'
earlyjs="document.documentElement.classList.add('fmd20-nav-early');"
correction='body.home #conteudo > article.article > h1{display:none}body.home #conteudo > article.article{margin-top:0}'
# Use real styles and image bytes for both variants. No tracking or production calls.
def page(candidate):
 return '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Forja Mineira D20 — Home | Prévia isolada 11E</title><style>'+earlycss+'\n'+theme+'\n'+(css if candidate else legacycss)+'\n'+build+'\n'+correction+'</style><script>'+earlyjs+'</script>' + ('<script>'+nav+'</script>' if candidate else '') + '</head><body class="home wp-singular page-template-default page page-id-10 wp-embed-responsive wp-theme-forja-mineira-d20">'+body+'<script>'+mock+'</script><script>'+(js if candidate else legacyjs)+'</script></body></html>'
(out/'index.html').write_text(page(True))
Path('/tmp/home-11e-baseline.html').write_text(page(False))
package=out/'forja-home-2.0.0-rc.2-CANDIDATA.zip'
files=sorted(f for f in p.rglob('*') if f.is_file())
with zipfile.ZipFile(package,'w',zipfile.ZIP_DEFLATED,compresslevel=9) as z:
 for f in files:
  info=zipfile.ZipInfo(p.name+'/'+f.relative_to(p).as_posix(),(2026,12,3,0,0,0));info.compress_type=zipfile.ZIP_DEFLATED;info.external_attr=0o100644<<16
  z.writestr(info,f.read_bytes(),compresslevel=9)
with zipfile.ZipFile(package) as z:
 assert z.testzip() is None and len(z.namelist())==32
 for f in files:assert z.read(p.name+'/'+f.relative_to(p).as_posix())==f.read_bytes()
report={'candidate_commit':'cf5e97c818116146a578b0c7734de357f971a32d','version':'2.0.0-rc.2','package':{'file':package.name,'bytes':package.stat().st_size,'sha256':sha(package.read_bytes()),'files':len(files)},'preview':{'file':'index.html','bytes':(out/'index.html').stat().st_size,'sha256':sha((out/'index.html').read_bytes()),'images':{k:{a:b for a,b in v.items() if a!='data'} for k,v in assets.items()}},'limitations':['Fixture PHP and public theme CSS; header/footer reconstructed from published markup; not a full production clone','Radar demo article, vote mock, no analytics','Comparison uses baseline CSS/JS and same fixture HTML, not a live screenshot']}
(out/'manifesto-11E.json').write_text(json.dumps(report,indent=2,ensure_ascii=False))
print(json.dumps(report,ensure_ascii=False))
