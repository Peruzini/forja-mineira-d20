const {chromium}=require('playwright');const fs=require('node:fs');const assert=require('node:assert/strict');
const candidate=fs.readFileSync('dist/index.html','utf8'),baseline=fs.readFileSync('/tmp/home-11e-baseline.html','utf8');
const widths=[320,390,599,600,601,768,899,900,901,1024,1440];let count=0;
const ok=(v,m)=>{assert.ok(v,m);count++;console.log('PASS '+m);};
(async()=>{const browser=await chromium.launch({headless:true,channel:'chrome'});try{
const make=async(w,html,js=true)=>{const ctx=await browser.newContext({viewport:{width:w,height:1000},javaScriptEnabled:js});const page=await ctx.newPage(),errors=[],requests=[];page.on('pageerror',e=>errors.push(e.message));await page.route('**/*',r=>{if(r.request().url()==='https://home11e.invalid/')return r.fulfill({contentType:'text/html; charset=utf-8',body:html});requests.push(r.request().url());return r.abort()});await page.goto('https://home11e.invalid/',{waitUntil:'load'});if(js)await page.waitForFunction(()=>document.querySelector('#fv2-reset')?.disabled===true);await page.evaluate(async()=>{await Promise.all([...document.images].map(i=>{i.loading='eager';return i.decode()}));await document.fonts.ready;});return {ctx,page,errors,requests};};
const rects=p=>p.evaluate(()=>['.site-header','.fmb-home-hero','.fmb-forja-now','.fmb-build-cycle','.fmb-vote02','#radar-noticias-home','#biblioteca','#oficina','.site-footer'].map(s=>{const e=document.querySelector(s),r=e.getBoundingClientRect(),c=getComputedStyle(e);return [s,Math.round(r.x*10),Math.round(r.y*10),Math.round(r.width*10),Math.round(r.height*10),c.color,c.backgroundColor,c.fontFamily]}));
for(const w of widths){const a=await make(w,baseline),b=await make(w,candidate);const p=b.page;
ok(JSON.stringify(await rects(a.page))===JSON.stringify(await rects(p)),'geometry/style equivalence '+w);
ok(await p.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'no horizontal overflow '+w);
ok(await p.evaluate(()=>[...document.images].every(i=>i.complete&&i.naturalWidth>0)),'real artwork decoded '+w);
ok(await p.evaluate(()=>['fmb-home-hero-title','biblioteca','oficina','radar-noticias-home','votacao-proxima-build','menu-principal'].every(i=>document.querySelectorAll('#'+i).length===1)),'unique sections '+w);
if(w<=900){await p.locator('.menu-toggle').click();ok(await p.locator('#menu-principal').isVisible(),'menu opens '+w);await p.keyboard.press('Escape');ok(!(await p.locator('#menu-principal').isVisible()),'menu closes '+w);}else ok(await p.locator('#menu-principal').isVisible(),'desktop nav '+w);
ok(b.errors.length===0&&b.requests.length===0,'no JS errors or external requests '+w);
if([390,768,1440].includes(w)){await p.screenshot({path:'dist/preview-'+w+'.png',fullPage:true,animations:'disabled'});}
await a.ctx.close();await b.ctx.close();}
const b=await make(1440,candidate),p=b.page;await p.locator('[data-fv2-cls="Conjuradores"]').click();ok(await p.locator('.fv2-guide').count()===1,'class filter');await p.locator('#fv2-reset').click();ok(await p.locator('.fv2-guide').count()===4,'reset');await p.locator('label:has(#vote-link) .v02-choice-surface').click();await p.locator('#v02-submit').click();await p.waitForFunction(()=>window.__previewVotes.length===1);ok((await p.evaluate(()=>window.__previewVotes[0])).candidate==='link','mock vote only');ok(b.requests.length===0,'zero external network');await b.ctx.close();
const z=await make(390,candidate,false);ok(await z.page.locator('#menu-principal').isVisible(),'no-JS navigation');ok(await z.page.locator('.fv2-guide').count()===4,'no-JS guide cards');await z.ctx.close();
console.log('HOME11E_BROWSER_TOTAL='+count);fs.writeFileSync('dist/browser-qa.json',JSON.stringify({pass:count,widths,real_images:true,production_writes:0,baseline:'same fixture HTML, original CSS/JS',status:'PASS'},null,2));
}finally{await browser.close()}})().catch(e=>{console.error(e);process.exit(1)});
