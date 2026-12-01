const {chromium}=require('playwright');
const fs=require('node:fs'), cp=require('node:child_process'), assert=require('node:assert/strict');
const root=process.cwd(), p='plugins/forja-home-b5-votacao-02/', old='877a7e1cf8f85c205d254a7ce20528561d2cb375';
const read=f=>fs.readFileSync(f,'utf8'), prev=f=>cp.execFileSync('git',['show',old+':'+f],{encoding:'utf8'});
const data=JSON.parse(read('/tmp/home-11d-fixture.json'));
const theme=read('tests/home-11d/fixtures/theme-style.css'), themeJS=read('tests/home-11d/fixtures/theme-navigation.js');
const build=read('plugins/forja-mineira-builds/assets/css/home.css');
const legacyCSS=['assets/css/b4-vencedor.css','assets/css/home-b5.css','assets/home-v2.css'].map(f=>prev(p+f)).join('\n');
const currentCSS=read(p+'assets/css/home-b5.css'), currentJS=read(p+'assets/js/home-b5.js'), navJS=read(p+'assets/js/home-navigation.js');
const legacyJS=[themeJS,prev(p+'assets/js/home-b5.js'),prev(p+'assets/home-v2.js')].join('\n');
const earlyCSS='@media(max-width:600px){html.fmd20-nav-early .site-header .menu-toggle{display:block}html.fmd20-nav-early .site-header .menu-toggle[aria-expanded="false"] + #menu-principal{display:none}}';
const earlyJS="document.documentElement.classList.add('fmd20-nav-early');";
const headMarkup='<a class="skip-link" href="#conteudo">Pular para o conteúdo</a><header class="site-header"><div class="wrap header-row"><a class="brand" href="/"><img src="/logo.png" alt="Forja" width="1776" height="888"><span>D20</span></a><button type="button" class="menu-toggle" aria-expanded="false" aria-controls="menu-principal">Menu</button><nav class="site-nav" id="menu-principal" aria-label="Menu principal"><ul class="menu"><li><a href="#conteudo" aria-current="page">Início</a></li><li><a href="/builds/">Builds</a></li><li><a href="/guias/">Guias</a></li><li><a href="/radar-dnd/">Radar D&amp;D</a></li><li><a href="/ferramentas/">Ferramentas de RPG</a></li></ul></nav></div></header>';
const firstPaint="window.__firstPaint={nav:getComputedStyle(document.querySelector('#menu-principal')).display,button:getComputedStyle(document.querySelector('.menu-toggle')).display};";
function html(mode){
 const legacy=mode==='legacy', noController=mode==='fallback', broken=mode==='no-controller';
 return '<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><style>'+earlyCSS+'</style><script>'+earlyJS+'</script><style>'+theme+'\n'+(legacy?legacyCSS:currentCSS)+'\n'+build+'\nbody.home #conteudo > article.article > h1{display:none}body.home #conteudo > article.article{margin-top:0}</style>'+(!legacy&&!noController&&!broken?'<script>'+navJS+'</script>':'')+'</head><body class="home page-id-10">'+headMarkup+'<script>'+firstPaint+'</script><main id="conteudo" class="wrap"><article class="article"><h1>Início</h1><div class="article-content">'+(data.hero+data.cycle+data.library).replaceAll('https://forjamineirad20.com.br','https://home11d.invalid')+'</div></article></main><footer class="site-footer">Forja Mineira D20</footer><script>'+(legacy?legacyJS:(noController?themeJS+'\n':'')+currentJS)+'</script></body></html>';
}
const png=Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aUwAAAABJRU5ErkJggg==','base64');
let checks=0, posts=[];
function ok(v,m){assert.ok(v,m);checks++;console.log('PASS '+m);}
async function makePage(browser,width,mode,js=true){
 const ctx=await browser.newContext({viewport:{width,height:1000},javaScriptEnabled:js});
 const page=await ctx.newPage();const errors=[];page.on('pageerror',e=>errors.push(e.message));
 await page.route('**/*',async route=>{
   const q=route.request(),u=new URL(q.url());
   if(u.hostname!=='home11d.invalid')return route.abort();
   if(u.pathname==='/')return route.fulfill({contentType:'text/html; charset=utf-8',body:html(mode)});
   if(u.pathname.includes('/wp-json/forja-home-b5/v1/vote')){
      if(q.method()==='POST'){const body=q.postDataJSON();posts.push(body);return route.fulfill({json:{registered:true,poll_id:2,candidate:body.candidate}});}
      return route.fulfill({json:{poll_id:2,open:true,has_voted:false}});
   }
   if(q.resourceType()==='image')return route.fulfill({contentType:'image/png',body:png});
   return route.abort();
 });
 await page.goto('https://home11d.invalid/',{waitUntil:'load'});
 if(js)await page.waitForFunction(()=>document.querySelector('#fv2-reset')?.disabled===true);
 return {page,ctx,errors};
}
const selectors=['.fmb-home-hero','.fmb-forja-now','.fmb-build-cycle','.fmb-vote02','#radar-noticias-home','#biblioteca','#oficina','.site-header','.site-footer'];
async function geometry(page){return page.evaluate(selectors=>selectors.map(s=>{const e=document.querySelector(s),r=e.getBoundingClientRect(),c=getComputedStyle(e);return {s,x:Math.round(r.x*10)/10,y:Math.round(r.y*10)/10,w:Math.round(r.width*10)/10,h:Math.round(r.height*10)/10,display:c.display,color:c.color,background:c.backgroundColor,font:c.fontFamily};}),selectors);}
(async()=>{
 const browser=await chromium.launch({headless:true,channel:'chrome'});
 const widths=[320,390,599,600,601,768,899,900,901,1024,1440];
 try {
  for(const w of widths){
   const a=await makePage(browser,w,'legacy'),b=await makePage(browser,w,'candidate');
   const page=b.page,m=page.locator('.menu-toggle'),n=page.locator('#menu-principal');
   ok(JSON.stringify(await geometry(a.page))===JSON.stringify(await geometry(page)),'baseline geometry and computed styles '+w+'px');
   const paint=await page.evaluate(()=>window.__firstPaint);
   ok(w<=900?paint.nav==='none'&&paint.button!=='none':paint.nav!=='none'&&paint.button==='none','first paint '+w+'px');
   if(w<=900){
      ok(!(await n.isVisible())&&await m.isVisible(),'mobile starts closed '+w);
      await m.click();ok(await n.isVisible()&&(await m.getAttribute('aria-expanded'))==='true'&&(await m.textContent())==='Fechar','single click opens '+w);
      await page.keyboard.press('Escape');ok(!(await n.isVisible())&&(await m.getAttribute('aria-expanded'))==='false'&&await m.evaluate(e=>document.activeElement===e),'Escape and focus '+w);
   }else ok(await n.isVisible()&&!(await m.isVisible())&&(await m.getAttribute('aria-expanded'))==='true','desktop nav '+w);
   ok(b.errors.length===0&&a.errors.length===0,'no uncaught JS errors '+w);
   await a.ctx.close();await b.ctx.close();
  }
  const x=await makePage(browser,768,'candidate'),p=x.page,m=p.locator('.menu-toggle'),n=p.locator('#menu-principal');
  await m.click();await p.setViewportSize({width:901,height:1000});await p.waitForFunction(()=>!document.querySelector('#menu-principal').hidden);await p.setViewportSize({width:900,height:1000});await p.waitForFunction(()=>document.querySelector('#menu-principal').hidden);
  ok(!(await n.isVisible())&&(await m.getAttribute('aria-expanded'))==='false','resize resets at 900/901');
  await m.click();await n.locator('a').first().click();ok(!(await n.isVisible()),'mobile link closes nav');
  await p.locator('.skip-link').focus();await p.keyboard.press('Enter');ok(await p.locator('#conteudo').evaluate(e=>document.activeElement===e),'skip link focuses main');
  await p.locator('[data-fv2-cls="Conjuradores"]').click();ok(await p.locator('#fv2-cards .fv2-guide').count()===1,'library class filter');
  await p.locator('#fv2-reset').click();ok(await p.locator('#fv2-cards .fv2-guide').count()===4,'library reset');
  await p.setViewportSize({width:1440,height:1000});await p.locator('label:has(#vote-link) .v02-choice-surface').click();ok(await p.locator('#vote-link').isChecked(),'vote card selects Link');await p.locator('#v02-submit').click();await p.waitForFunction(()=>document.querySelector('#v02-feedback').textContent.includes('registrado com sucesso'));
  ok(posts.length===1&&posts[0].candidate==='link'&&posts[0].poll_id===2,'mocked vote contract, no production network');
  await x.ctx.close();
  for(const w of [600,768]){
    const f=await makePage(browser,w,'fallback');
    ok(w<=600?!(await f.page.locator('#menu-principal').isVisible()):await f.page.locator('#menu-principal').isVisible(),'theme fallback '+w);
    await f.ctx.close();
    const z=await makePage(browser,w,'candidate',false);
    ok(await z.page.locator('#menu-principal').isVisible(),'no JS keeps menu visible '+w);
    await z.ctx.close();
    const k=await makePage(browser,w,'no-controller');
    ok(await k.page.locator('#menu-principal').isVisible(),'missing initialization keeps links visible '+w);
    await k.ctx.close();
  }
  console.log('BROWSER_TOTAL='+checks);
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exit(1);});
