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
