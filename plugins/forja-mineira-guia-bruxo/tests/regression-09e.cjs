// Reconstructed regression against frozen projections; NOT the historical H3/H5/H6 scripts.
const fs=require('node:fs'), path=require('node:path'), http=require('node:http');
const {execFileSync}=require('node:child_process');
const {chromium}=require('playwright');
const root=path.resolve(__dirname,'..');
const data=n=>JSON.parse(fs.readFileSync(path.join(root,'data/projection-h'+n+'.json'),'utf8'));
const H3=data(3),H5=data(5),H6=data(6);
const widths=[1440,1100,1099,768,600,599,390,360,320];
const php=String.raw`define('ABSPATH',getcwd()); define('FMWLK_PATH',getcwd().'/'); define('FMWLK_URL',$argv[1].'/'); function esc_attr($v){return htmlspecialchars($v,ENT_QUOTES,'UTF-8');} function esc_url($v){return esc_attr($v);} function esc_html($v){return esc_attr($v);} require FMWLK_PATH.'includes/class-data.php'; $contract=FMWLK_Data::load(); if(!$contract){exit(1);} require FMWLK_PATH.'templates/guide.php';`;
let html;
const server=http.createServer((req,res)=>{
  const u=new URL(req.url,'http://localhost');
  if(u.pathname==='/'){res.setHeader('Content-Type','text/html; charset=utf-8');return res.end(html);}
  if(!/^\/assets\/(?:css\/guide\.css|js\/guide\.js|images\/[\w.-]+\.webp)$/.test(u.pathname)){res.statusCode=404;return res.end();}
  const p=path.join(root,u.pathname.slice(1));if(!fs.existsSync(p)){res.statusCode=404;return res.end();}
  res.setHeader('Content-Type',p.endsWith('.css')?'text/css':p.endsWith('.js')?'text/javascript':'image/webp');
  fs.createReadStream(p).pipe(res);
});
(async()=>{
 await new Promise(r=>server.listen(0,'127.0.0.1',r));
 const origin='http://127.0.0.1:'+server.address().port;
 const fragment=execFileSync('php',['-r',php,origin],{cwd:root,encoding:'utf8',maxBuffer:8*1024*1024});
 html='<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="/assets/css/guide.css"><script defer src="/assets/js/guide.js"></script></head><body><button id="host-control" aria-pressed="false" data-style="1">Host</button>'+fragment+'</body></html>';
 const browser=await chromium.launch({headless:true});
 try{
 const report={mode:'reconstructed-09E',widths:[],noJS:[],counts:{H3:0,H5:0,H6:0,fallback:0,host:0}};
 for(const width of widths){
   const opts={viewport:{width,height:900}};
   const no=await browser.newPage({...opts,javaScriptEnabled:false});
   await no.route('**/*',r=>r.request().url().startsWith(origin+'/')?r.continue():r.abort());
   await no.goto(origin,{waitUntil:'load'});
   const stat=await no.evaluate(({H3,H5,H6})=>{
     const root=document.querySelector('[data-fmwlk-root]'),q=s=>root.querySelector(s),qa=s=>[...root.querySelectorAll(s)];
     let n=0;function eq(a,b,m){if(JSON.stringify(a)!==JSON.stringify(b))throw Error(m+': '+JSON.stringify(a)+' != '+JSON.stringify(b));n++;}
     eq(root.hasAttribute('data-fmwlk-ready'),false,'JS off');eq(qa('.chapter').length,15,'chapter count');
     eq(qa('[data-row]').length,20,'static level rows');eq(qa('[data-bp-state]').length,120,'static blueprint states');
     eq(qa('[data-faq]').length,H6.faq.length,'static faq');eq(qa('[data-gloss]').length,H6.glossario.length,'static glossary');
     eq(qa('[data-source-ref]').length,H6.referencias.length,'static references');
     eq(qa('[data-scene-card]').length,H5.scenarios.length,'static scenarios');
     eq(qa('[data-multi-card]').length,H5.multiclass.length,'static multiclass');
     eq(getComputedStyle(q('.h5-js')).display,'none','JS-only controls hidden');
     eq(q('#continue-na-forja'),null,'S14 not emitted');
     const ids=new Set(qa('[id]').map(e=>e.id));for(const a of qa('a[href^="#"]'))eq(ids.has(a.hash.slice(1))||a.hash==='#preview',true,'anchor '+a.hash);
     const cards={};for(const card of qa('[data-bp-state]'))cards[card.dataset.bpState]=card.outerHTML;
     for(const d of [q('#table-details'),q('#bp-fallback'),q('#gloss-details')])eq(d.tagName,'DETAILS','native fallback');
     return {n,cards};
   },{H3,H5,H6});
   // Real native details interaction without page JavaScript.
   await no.locator('#bp-fallback > summary').click();
   await no.locator('#bp-fallback > .h5-detail-body > details').first().locator(':scope > summary').click();
   await no.locator('#bp-fallback > .h5-detail-body > details').first().locator('.h5-detail-body > details').first().locator(':scope > summary').click();
   if(!await no.locator('[data-bp-state="RAJADA-1"]').isVisible())throw Error('no-JS blueprint not visible');
   stat.n++;
   await no.locator('#table-details > summary').click();
   if(!await no.locator('[data-row="20"]').isVisible())throw Error('no-JS progress table');
   stat.n++;
   await no.locator('#faq-list details').first().locator('summary').click();
   if(!await no.locator('#faq-list details').first().locator('.h6-answer').isVisible())throw Error('no-JS FAQ');
   stat.n++;
   await no.locator('#gloss-details > summary').click();
   if(!await no.locator('[data-gloss="01"]').isVisible())throw Error('no-JS glossary');
   stat.n++;
   await no.close();
   report.noJS.push({width,checks:stat.n});report.counts.fallback+=stat.n;
   const page=await browser.newPage(opts);const errors=[],bad=[],requests=[];
   page.on('pageerror',e=>errors.push(e.message));page.on('response',r=>{if(r.status()>=400)bad.push(r.url()+':'+r.status())});page.on('request',r=>requests.push(r.url()));
   await page.route('**/*',r=>r.request().url().startsWith(origin+'/')?r.continue():r.abort());
   await page.goto(origin,{waitUntil:'load'});
   await page.locator('[data-fmwlk-ready="true"]').waitFor({timeout:15000});
   const counts=await page.evaluate(({H3,H5,H6,cards})=>{
     const root=document.querySelector('[data-fmwlk-root]'),q=s=>root.querySelector(s),qa=s=>[...root.querySelectorAll(s)];
     const n={H3:0,H5:0,H6:0,host:0};let suite='H3';
     const eq=(a,b,m)=>{if(JSON.stringify(a)!==JSON.stringify(b))throw Error(suite+' '+m+': '+JSON.stringify(a)+' != '+JSON.stringify(b));n[suite]++};
     const t=s=>q(s).textContent.trim(),click=s=>q(s).click(),change=(s,v)=>{q(s).value=String(v);q(s).dispatchEvent(new Event('change',{bubbles:true}))};
     const pressed=(a,v)=>eq(qa('[data-'+a+'][aria-pressed="true"]').map(e=>e.getAttribute('data-'+a)),[String(v)],a+' pressed');
     for(let l=1;l<=20;l++){
       const r=H3.levels[l-1],p=H3.progress[l-1];click('[data-level="'+l+'"]');pressed('level',l);
       eq(t('#level-label'),String(l),'level');eq(t('#level-emblem'),String(l).padStart(2,'0'),'emblem');
       eq(t('#level-title'),p[2],'title');eq(t('#level-feature'),p[1]||'Ganhos da tabela; nenhuma característica nominal adicional neste nível.','feature');
       eq(t('#level-decision'),p[3],'decision');eq(t('#level-avoid'),p[4],'avoid');
       eq(qa('#level-stats b').map(e=>+e.textContent),r.slice(1),'resources');
       eq(qa('[data-row].current').map(e=>+e.dataset.row),[l],'selected row');
       eq(qa('[data-row] a[aria-current="true"]').length,1,'current link');
       for(let s=0;s<=4;s++){change('#progress-style',s);pressed('style',s);eq(q('#context-note').hidden,s===0,'context visibility');eq(t('#context-text'),s?H3.notes[l-1][s-1]:'','context note');eq(qa('#level-stats b').map(e=>+e.textContent),r.slice(1),'style invariant');}
       for(let rest=0;rest<=4;rest++){change('#rest-count',rest);for(const c of [false,true]){
         q('#cunning').checked=c;q('#cunning').dispatchEvent(new Event('change',{bubbles:true}));
         const bonus=c&&l>1?(l===20?r[4]:Math.ceil(r[4]/2)):0;
         eq(q('#cunning').disabled,l===1,'cunning lock');eq(+t('#sim-base'),r[4],'base');
         eq(+t('#sim-rest'),r[4]*rest,'rests');eq(+t('#sim-cunning'),bonus,'cunning');
         eq(+t('#sim-total'),r[4]*(rest+1)+bonus,'total');eq(+t('#arcana-count'),r[6],'arcana');
         eq(t('#sim-circle'),'Espaços de '+r[5]+'º círculo','circle');
         eq(qa('#sim-segments span').map(e=>e.hidden),[false,rest===0,bonus===0],'segments');
       }}
     }
     click('#sim-reset');eq(q('#rest-count').value,'0','rest reset');eq(q('#cunning').checked,false,'cunning reset');
     click('#load-example');eq(t('#level-label'),'5','example level');eq(t('#sim-total'),'7','example total');
     suite='H5';eq(q('#bp-panel [data-bp-state]'),null,'initial no selection');
     for(const route of H5.routes){
       click('[data-bp="'+route+'"]');pressed('bp',route);
       for(const row of H5.rows[route]){
         const l=row.l;change('#bp-level',l);const a=q('#bp-panel [data-bp-state]');
         eq(a.dataset.bpState,route+'-'+l,'state');eq(a.dataset.bpKey,route,'route');eq(+a.dataset.bpLevel,l,'level');
         eq(+a.dataset.alts,row.alt.length,'alternatives');eq([...a.querySelectorAll('.h5-six b')].map(e=>+e.textContent),row.ab,'attributes');
         eq([...a.querySelectorAll('.h5-four-stats b')].map(e=>+e.textContent),row.st,'stats');
         eq(a.outerHTML,cards[route+'-'+l],'complete static card clone');
         eq(q('#bp-prev').disabled,l===1,'prev bound');eq(q('#bp-next').disabled,l===20,'next bound');
         eq(t('#level-label'),'5','independence');
         for(const detail of a.querySelectorAll('details')){detail.open=true;eq(detail.open,true,'expand panel');detail.open=false;}
       }
     }
     click('#bp-prev');eq(q('#bp-level').value,'19','prev');click('#bp-next');eq(q('#bp-level').value,'20','next');
     click('#bp-sync');eq(q('#bp-level').value,'5','sync');click('[data-level="6"]');eq(q('#bp-level').value,'5','one-shot sync');
     click('#bp-reset');eq(q('#bp-panel [data-bp-state]'),null,'reset blueprint');eq(t('#level-label'),'6','reset preserves progression');
     for(const sc of H5.scenarios){const [style,mode]=sc[0].split('-');click('[data-scene-style="'+style+'"]');click('[data-scene-mode="'+mode+'"]');const a=q('#scene-view [data-scene-card]');eq(a.dataset.sceneCard,sc[0],'scene key');eq(a.outerHTML,q('#scene-fallback [data-scene-card="'+sc[0]+'"]').outerHTML,'scene clone');}
     click('#scene-reset');eq(q('#scene-view [data-scene-card]').dataset.sceneCard,'RC-C','scene reset');
     for(const m of H5.multiclass){change('#multi-route',m[0]);eq(q('#multi-view [data-multi-card]').dataset.multiCard,m[0],'multiclass key');eq(q('#multi-view [data-multi-card]').outerHTML,q('#multi-fallback [data-multi-card="'+m[0]+'"]').outerHTML,'multiclass clone');}
     click('#multi-reset');eq(q('#multi-view [data-multi-card]'),null,'multi reset');
     suite='H6';const norm=s=>s.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().trim();
     for(const [key,records,sel] of [['faq',H6.faq,'[data-faq]'],['gloss',H6.glossario,'[data-gloss]']]){
       const items=qa(sel),input=q('#'+key+'-search');eq(items.length,records.length,'records');
       items.forEach((e,i)=>{const a=key==='faq'?e.querySelector('summary span:last-child'):e.querySelector('dt');const b=key==='faq'?e.querySelector('.h6-answer p').textContent:e.querySelector('dd').firstChild.textContent;eq(a.textContent.trim(),records[i][0],'term');eq(b.trim(),records[i][1],'definition');eq(e.querySelector('a').getAttribute('href'),records[i][2],'anchor');});
       const search=v=>{input.value=v;input.dispatchEvent(new Event('input',{bubbles:true}));const terms=norm(v).split(/\s+/).filter(Boolean);const expected=records.map(r=>terms.every(x=>norm(r[0]+' '+r[1]).includes(x)));eq(items.map(e=>!e.hidden),expected,'matches '+v);const total=expected.filter(Boolean).length;eq(t('#'+key+'-count'),total+' de '+records.length+' resultados','count');eq(q('#'+key+'-empty').hidden,total!==0,'empty')};
       for(const rec of records){const word=norm(rec[0]).split(/[\s()?,]+/).filter(Boolean).sort((a,b)=>b.length-a.length)[0];search(word);search(word.toUpperCase());}
       search('zzzz09e-no-match');click('[data-h6-clear="'+key+'"]');eq(input.value,'','empty reset');eq(items.every(e=>!e.hidden),true,'all restored');search('pacto');click('#'+key+'-reset');eq(input.value,'','regular reset');
     }
     eq(qa('[data-source-ref]').map(e=>e.querySelector('a').getAttribute('href')),H6.referencias.map(r=>r[1]),'reference links');
     suite='host';eq(document.querySelector('#host-control').getAttribute('aria-pressed'),'false','host untouched');eq(typeof window.H3,'undefined','no global H3');eq(q('#continue-na-forja'),null,'S14 absent');eq(qa('[data-width],#h6-show-cluster').length,0,'QA absent');
     return n;
   },{H3,H5,H6,cards:stat.cards});
   if(errors.length||bad.length||requests.some(u=>/\/(?:magias|invocacoes|talentos)-s14-/.test(u)))throw Error(JSON.stringify({width,errors,bad,requests}));
   report.widths.push({width,counts,errors:0,failedRequests:0});for(const [k,v] of Object.entries(counts))report.counts[k]+=v;
   console.log('PASS',width,JSON.stringify(counts),'fallback',stat.n);
   await page.close();
 }
 fs.writeFileSync(path.join(root,'tests','report-09e.json'),JSON.stringify(report,null,2));
 console.log('PASS reconstructed 09E',JSON.stringify(report.counts));
 } finally{await browser.close();}
})().catch(e=>{console.error(e);process.exitCode=1;}).finally(()=>server.close());
