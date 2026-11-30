(()=>{const root=document.querySelector('.fm-sub-guide');if(root)root.classList.add('js');})();


(()=>{
'use strict';
const data=JSON.parse(document.getElementById('base-comparator').textContent);const patrons=[...data.core,...(data.supplements||[])];
const cards=Array.from(document.querySelectorAll('.patron-card'));
const panels=Array.from(document.querySelectorAll('.patron-panel'));
const slugs=new Set(cards.map(x=>x.dataset.select));
const motion=window.matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth';
function selectPatron(slug,{scroll=false,updateHash=false}={}){
 if(!slugs.has(slug))return;
 cards.forEach(card=>{const selected=card.dataset.select===slug;card.classList.toggle('is-selected',selected);card.setAttribute('aria-current',String(selected))});
 panels.forEach(panel=>{const selected=panel.dataset.patron===slug;panel.dataset.active=String(selected);panel.hidden=!selected});
 const panel=document.getElementById('patrono-'+slug);
 if(updateHash){history.pushState(null,'','#patrono-'+slug)}
 if(scroll&&panel){panel.scrollIntoView({behavior:motion,block:'start'});panel.querySelector('h2')?.setAttribute('tabindex','-1');panel.querySelector('h2')?.focus({preventScroll:true})}
}
function selectLevel(panel,level){panel.querySelectorAll('[data-level-button]').forEach(b=>{const sel=b.dataset.levelButton===level;b.classList.toggle('is-current',sel);b.setAttribute('aria-pressed',String(sel))});panel.querySelectorAll('.feature-level').forEach(x=>{const sel=x.dataset.level===level;x.classList.toggle('is-current',sel);x.hidden=!sel})}
function onHash(){const match=location.hash.match(/^#patrono-(arquifada|infero|celestial|grande-antigo|morto-vivo|vestigio)$/);if(match){selectPatron(match[1]);const el=document.getElementById('patrono-'+match[1]);if(el)setTimeout(()=>el.scrollIntoView({behavior:'auto',block:'start'}),0)}}
for(const card of cards){card.addEventListener('click',e=>{e.preventDefault();selectPatron(card.dataset.select,{scroll:true,updateHash:true})})}
for(const panel of panels){panel.querySelectorAll('[data-level-button]').forEach(b=>b.addEventListener('click',()=>selectLevel(panel,b.dataset.levelButton)));selectLevel(panel,'3')}
for(const a of document.querySelectorAll('a[href^="#patrono-"]')){a.addEventListener('click',e=>{const match=a.getAttribute('href').match(/^#patrono-(arquifada|infero|celestial|grande-antigo|morto-vivo|vestigio)$/);if(match){e.preventDefault();selectPatron(match[1],{scroll:true,updateHash:true})}})}
window.addEventListener('popstate',onHash);window.addEventListener('hashchange',onHash);
const selA=document.getElementById('comp-a'),selB=document.getElementById('comp-b'),container=document.getElementById('compare-live');
for(const sel of [selA,selB]){for(const [group,title] of [[data.core,'Livro do Jogador · Core 2024'],[(data.supplements||[]),'Suplementos oficiais · 2026']]){const optgroup=document.createElement('optgroup');optgroup.label=title;group.forEach(x=>{const opt=document.createElement('option');opt.value=x.slug;opt.textContent=x.label;optgroup.appendChild(opt)});sel.appendChild(optgroup)}}
selA.value='arquifada';selB.value='grande-antigo';
const criteria=[['OFENSIVA','Ofensiva','Dano e pressão de combate'],['CONTROLE','Controle','Manipulação de campo e alvos'],['MOBILIDADE','Mobilidade','Reposicionamento e evasão'],['DEFESA','Defesa','Mitigação e sobrevivência'],['SUPORTE','Suporte','Cura e proteção dos aliados'],['COMPLEXIDADE','Complexidade','Custo de gerenciamento, não poder'],['DEPENDENCIA_RECURSOS','Dependência de recursos','Custos e frequência de uso'],['SINERGIA_PACTOS','Sinergia com Pactos','Interações com Lâmina, Tomo e Corrente'],['IMPACTO_PROGRESSAO','Impacto da progressão','O que muda em níveis maiores']];
function el(tag,cls,txt){const n=document.createElement(tag);if(cls)n.className=cls;if(txt!==undefined)n.textContent=txt;return n}
function renderComparator(){if(selA.value===selB.value){let other=patrons.find(x=>x.slug!==selA.value);selB.value=other.slug}const aa=patrons.find(x=>x.slug===selA.value),bb=patrons.find(x=>x.slug===selB.value);const sourceNote=document.getElementById('compare-source-note');if(sourceNote)sourceNote.hidden=!(aa.source==='SUPLEMENTO_2026'||bb.source==='SUPLEMENTO_2026');container.replaceChildren();const body=el('div','comparison-content');const head=el('div','compare-grid-head');for(const t of ['CRITÉRIO',aa.label,bb.label])head.appendChild(el('span','',t));body.appendChild(head);
for(const [key,label,subtitle] of criteria){const r=el('section','comparison-row');const cname=el('div','criterion-name',label);cname.appendChild(el('span','criterion-hint',subtitle));r.appendChild(cname);const columns=el('div','cell-grid');for(const s of [aa.slug,bb.slug]){let val=data.compare[s][key];const c=el('div','comparison-cell');c.appendChild(el('strong','comparison-owner',s===aa.slug?aa.label:bb.label));const isCost=val?.scaleType==='CUSTO_OPERACIONAL';const badge=el('span','assessment'+(isCost?' cost':''),val?.displayLabel||val?.qualitativeAssessment||'Pendente');c.appendChild(badge);c.appendChild(el('p','',val?.justification||'Sem justificativa validada.'));c.appendChild(el('p','compare-limit',val?.limitations||''));columns.appendChild(c)}r.appendChild(columns);body.appendChild(r)}
const foot=el('div','compare-conclusion');for(const sub of [aa,bb]){const wrapper=el('div');wrapper.appendChild(el('h4','',sub.label+' · para quem vale'));const item=data.compare[sub.slug];const strongest=['MOBILIDADE','CONTROLE','DEFESA','SUPORTE','OFENSIVA'].find(k=>item[k]?.qualitativeAssessment==='FORTE');const val=item[strongest||'IMPACTO_PROGRESSAO'];wrapper.appendChild(el('p','',val.justification+' '+val.limitations));foot.appendChild(wrapper)}
container.appendChild(body);container.appendChild(foot)}
selA.addEventListener('change',()=>{if(selA.value===selB.value){selB.value=patrons.find(x=>x.slug!==selA.value).slug}renderComparator()});selB.addEventListener('change',()=>{if(selA.value===selB.value){selA.value=patrons.find(x=>x.slug!==selB.value).slug}renderComparator()});renderComparator();
selectPatron('arquifada');onHash();
})();



(()=>{
 'use strict';
 function wire(id,attr){
  const select=document.getElementById(id);if(!select)return;
  const root=select.closest('.supp-selector-section');if(!root)return;
  const items=Array.from(root.querySelectorAll('['+attr+']'));
  const update=()=>items.forEach(item=>{const active=item.getAttribute(attr)===select.value;item.hidden=!active;item.classList.toggle('is-current',active);});
  select.addEventListener('change',update);update();
 }
 wire('vestige-form-select','data-form-panel');
 wire('vestige-domain-select','data-domain-panel');
})();



/* UX-07 R5-E E3: location-aware four-destination navigation.
   No dependencies on Patron selection state, main comparison, or any illustrations. */
(()=>{
  'use strict';
  const nav=document.getElementById('neste-guia');
  if(!nav)return;
  const ids=['escolha','estilos','comparador','faq'];
  const sections=ids.map(id=>document.getElementById(id));
  const links=Array.from(nav.querySelectorAll('[data-guide-link]'));
  const mobile=nav.querySelector('.ux07-guide-nav-mobile');
  let pending=false;
  const motion=window.matchMedia('(prefers-reduced-motion: reduce)').matches?'instant':'smooth';
  function markActive(id){
    for(const link of links){
      if(link.dataset.guideLink===id){link.setAttribute('aria-current','location')}
      else{link.removeAttribute('aria-current')}
    }
  }
  function refresh(){
    pending=false;
    const sticky=window.innerWidth>768;
    // A seção ativa é identificada na área de leitura, não somente junto ao topo.
    // Isso permite ativar FAQ mesmo quando a página termina antes de ele alcançar a borda sticky.
    const cutoff=Math.max(nav.getBoundingClientRect().bottom+(sticky?24:0),window.innerHeight*0.42);
    let active=ids[0];
    for(let k=0;k<sections.length;k++){
      if(sections[k] && sections[k].getBoundingClientRect().top<=cutoff)active=ids[k];
    }
    markActive(active);
  }
  function schedule(){if(!pending){pending=true;requestAnimationFrame(refresh)}}
  nav.addEventListener('click',ev=>{
    const anchor=ev.target.closest('a[data-guide-link]');
    if(!anchor)return;
    const id=anchor.dataset.guideLink;
    const dest=document.getElementById(id);
    if(!dest)return;
    ev.preventDefault();
    if(mobile&&mobile.open)mobile.open=false;
    markActive(id);
    if(location.hash!=='#'+id){
      try{history.pushState(null,'','#'+id)}catch(_err){/* Navegação offline continua funcional. */}
    }
    dest.scrollIntoView({behavior:motion,block:'start'});
    /* Give keyboard/screen-reader users a focus target without moving scroll. */
    const h=dest.querySelector('h2');
    if(h){h.setAttribute('tabindex','-1');h.focus({preventScroll:true})}
    requestAnimationFrame(schedule);
  });
  window.addEventListener('scroll',schedule,{passive:true});
  window.addEventListener('resize',schedule,{passive:true});
  window.addEventListener('hashchange',()=>requestAnimationFrame(schedule));
  window.addEventListener('load',schedule);
  schedule();
})();

