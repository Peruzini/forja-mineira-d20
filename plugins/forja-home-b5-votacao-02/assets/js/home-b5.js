/* HOME-11D: voting and editorial filters remain independent on failure. */
try {
(function(){
 'use strict';
 const root=document.querySelector('[data-forja-b5-vote="02"]');
 if(!root)return;
 const form=root.querySelector('#v02-form');
 const radios=[...form.querySelectorAll('input[name="v02-character"]')];
 const button=root.querySelector('#v02-submit');
 const label=root.querySelector('#v02-submit-label');
 const status=root.querySelector('#v02-selection-status');
 const feedback=root.querySelector('#v02-feedback');
 const map={'Link':'link','Sauron':'sauron','Percy Jackson':'percy'};
 let busy=false, closed=false, voted=false;
 const api=root.dataset.v02VoteUrl;
 function picked(){return radios.find(r=>r.checked);}
 function show(msg,success){feedback.textContent=msg;feedback.hidden=false;feedback.style.background=success?'#e7f0df':'#f6e5d9';feedback.style.color=success?'#285335':'#7b3829';}
 function refresh(){
  const selected=picked();
  button.disabled=busy||closed||voted||!selected;
  label.textContent=busy?'REGISTRANDO...':closed?'VOTAÇÃO ENCERRADA':voted?'VOTO REGISTRADO ✓':selected?'VOTAR EM '+selected.value.toLocaleUpperCase('pt-BR'):'CONFIRMAR MEU VOTO';
  status.textContent=closed?'RODADA ENCERRADA':voted?'ESCOLHA CONFIRMADA':selected?'SELECIONADO: '+selected.value.toLocaleUpperCase('pt-BR'):'ESCOLHA UM PERSONAGEM';
  radios.forEach(r=>{r.disabled=voted||closed||busy;});
 }
 async function readStatus(){
  try{const response=await fetch(root.dataset.v02StatusUrl,{credentials:'same-origin',cache:'no-store'});const body=await response.json();
   if(!response.ok)throw Error('Falha ao consultar a votação');
   closed=!body.open;voted=!!body.has_voted;
   if(voted)show('Seu voto nesta rodada já foi registrado. Obrigado por participar!',true);
   else if(closed)show('A Rodada 02 está encerrada. Obrigado pelo interesse!',false);
  }catch(e){show('Não foi possível consultar a votação. Atualize a página antes de votar.',false);closed=true;}
  refresh();
 }
 radios.forEach(r=>r.addEventListener('change',()=>{feedback.hidden=true;refresh();}));
 form.addEventListener('submit',async e=>{
  e.preventDefault();const selected=picked();if(!selected||voted||closed||busy)return;
  busy=true;refresh();
  try{
   const response=await fetch(api,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({candidate:map[selected.value],poll_id:2})});
   const body=await response.json();
   if(response.ok&&body.registered){voted=true;show('Voto em '+selected.value+' registrado com sucesso. Obrigado por ajudar a escolher a próxima build!',true);}
   else if(body.code==='already_voted'){voted=true;show(body.message||'Este navegador já participou da rodada.',true);}
   else if(body.code==='poll_closed'){closed=true;show('Esta votação já foi encerrada.',false);}
   else show(body.message||'Não foi possível registrar o voto. Tente novamente.',false);
  }catch(err){show('Falha de conexão. Seu voto não foi confirmado; tente novamente.',false);}
  finally{busy=false;refresh();}
 });
 const stack=root.querySelector('.v02-action-stack');const anchor=stack.parentElement;
 function updateDock(){const mobile=window.matchMedia('(max-width:720px)').matches;const dock=mobile&&root.dataset.v02Inview==='true';
  if(dock){if(stack.parentElement!==document.body)document.body.appendChild(stack);stack.classList.add('v02-mobile-toolbar');}
  else{if(stack.parentElement!==anchor)anchor.prepend(stack);stack.classList.remove('v02-mobile-toolbar');}
 }
 if('IntersectionObserver' in window){const io=new IntersectionObserver(entries=>{root.dataset.v02Inview=entries[0].isIntersecting?'true':'false';updateDock();},{threshold:0,rootMargin:'-8% 0px -8% 0px'});io.observe(root);}
 window.addEventListener('resize',updateDock,{passive:true});
 closed=true;refresh();readStatus();
})();

} catch (error) { console.error('[Forja Home] Votação:', error); }
try {
(()=>{const node=document.querySelector('#fv2-data');if(!node)return;const guides=JSON.parse(node.textContent),featured=guides[0];let cls='Todos',cat='Todas';const $=s=>document.querySelector(s);const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));const label=x=>x==='Bruxo'?'Bruxo (Warlock)':x;
function art(g){return '<div class="fv2-art"><img src="'+g.src+'" alt="" loading="lazy" decoding="async" width="'+g.w+'" height="'+g.h+'" style="object-position:'+g.pos+'"></div>'}
function card(g){return '<a class="fv2-guide" href="'+esc(g.url)+'">'+art(g)+'<div class="fv2-copy"><div class="fv2-eyebrow">'+esc(g.cat)+' · '+esc(label(g.cls))+'</div><h3>'+esc(g.title)+'</h3><p>'+esc(g.desc)+'</p><span class="fv2-cta">'+esc(g.cta)+' →</span></div></a>'}
$('#fv2-feature').innerHTML='<a class="fv2-feature" href="'+esc(featured.url)+'">'+art(featured)+'<div class="fv2-copy"><div class="fv2-eyebrow">Destaque editorial · Talentos</div><h3>'+esc(featured.title)+'</h3><span class="fv2-meta">Bruxo (Warlock) · D&D 5e 2024</span><p>'+esc(featured.desc)+'</p><span class="fv2-cta">Comparar talentos →</span></div></a>';
function control(el,name,vals,active,kind){el.innerHTML='<strong>'+name+'</strong>'+vals.map(v=>'<button type="button" class="fv2-chip" data-fv2-'+kind+'="'+esc(v)+'" aria-pressed="'+(v===active)+'">'+esc(v)+'</button>').join('')}
function render(){let pool=guides.filter(g=>cls==='Todos'||g.cls===cls),cats=['Todas',...new Set(pool.map(g=>g.cat))];if(!cats.includes(cat))cat='Todas';control($('#fv2-classes'),'Classe',['Todos',...new Set(guides.map(g=>g.cls))],cls,'cls');control($('#fv2-categories'),'Tema',cats,cat,'cat');let subset=pool.filter(g=>cat==='Todas'||g.cat===cat),rest=subset.filter(g=>g.id!==featured.id),match=subset.some(g=>g.id===featured.id);$('#fv2-result').textContent=subset.length+' '+(subset.length===1?'guia encontrado':'guias encontrados')+(match?' · 1 em destaque acima':'');$('#fv2-reset').disabled=cls==='Todos'&&cat==='Todas';$('#fv2-cards').innerHTML=rest.length?rest.map(card).join(''):'<p class="fv2-notice">'+(match?'O guia de Talentos desta seleção está no destaque acima.':'Nenhum guia corresponde à seleção. Use Limpar filtros.')+'</p>'}
document.addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;let focus;if(b.dataset.fv2Cls){cls=b.dataset.fv2Cls;cat='Todas';focus='[data-fv2-cls="'+cls+'"]'}else if(b.dataset.fv2Cat){cat=b.dataset.fv2Cat;focus='[data-fv2-cat="'+cat+'"]'}else if(b.id==='fv2-reset'){cls='Todos';cat='Todas';focus='[data-fv2-cls="Todos"]'}else return;render();$(focus)?.focus({preventScroll:true})});render();
})();

} catch (error) { console.error('[Forja Home] Biblioteca:', error); }
