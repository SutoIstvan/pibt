const el = id => document.getElementById(id);
const ft = n => n.toLocaleString('hu-HU') + ' Ft';
const gross = n => Math.round(n * 127 / 100);
const amount = n => el('mode').selectedIndex ? gross(n) : n;
const category=el('tabs').dataset.category;
const track=event=>{(window.dataLayer=window.dataLayer||[]).push({event,dimop_category:category,dimop_program:el('program').value})};
const prefs=['program','mode','budget','sort'];
function restore(){
  try{for(const id of prefs){
    const value=sessionStorage.getItem('dimop.'+id);
    if([...el(id).options].some(o=>o.value===value)) el(id).value=value;
  }}catch{}
}
restore();
const key = 'pikft.dimop.cart.v1';
let saved;
try { saved = JSON.parse(localStorage.getItem(key)); } catch {}
const clamp = n => Math.max(0, Math.min(99, Math.trunc(Number(n)) || 0));
const qty = products.map(p=>clamp(saved?.[p.sku]));
const diff = p => p.net - p.limit;
const grossDifference = p => gross(Math.abs(diff(p)));
const labels = {
  price:'Ár (bruttó)',brand:'Márka',form:'Kivitel',cpuBrand:'Processzor gyártója',
  cpu:'Processzor',size:'Kijelző mérete',resolution:'Felbontás',refresh:'Képfrissítés',
  panel:'Panel',ram:'Memória (RAM)',storage:'Tárhely',os:'Operációs rendszer',
  bays:'Meghajtóhelyek',wan:'WAN',lan:'LAN',tech:'Nyomtatási technológia',duplex:'Kétoldalas nyomtatás'
};
const selected = new Map();
const limits = [100000,200000,300000,400000,600000];
function feature(p,key) {
  if(key==='price'){
    const i=limits.findIndex(n=>gross(p.net)<n);
    if(i===-1)return '600 ezer Ft-tól';
    return i===0?'100 ezer Ft alatt':limits[i-1]/1000+'–'+limits[i]/1000+' ezer Ft alatt';
  }
  return p.features[key] || (key==='brand'?'Nincs megadva':null);
}
function accepts(p,except){
  for(const [key,values] of selected){
    if(key!==except && !values.has(feature(p,key)))return false;
  }
  return true;
}
function filters(rows){
  const box=el('facets');
  const focus=box.contains(document.activeElement)?document.activeElement.id:null;
  const scope=products.filter(p=>p.type===category);
  box.replaceChildren();
  for(const [key,title] of Object.entries(labels)){
    const values=[...new Set(scope.map(p=>feature(p,key)).filter(Boolean))];
    if(!values.length)continue;
    const rank=v=>parseFloat(v.replace(',','.'))*(v.endsWith(' TB')?1024:1);
    values.sort((a,b)=>rank(a)-rank(b)||a.localeCompare(b,'hu',{numeric:true}));
    const group=document.createElement('fieldset');
    const legend=document.createElement('legend');
    legend.textContent=title;
    group.append(legend);
    const pool=rows.filter(({p})=>accepts(p,key));
    values.forEach((value,i)=>{
      const count=pool.filter(({p})=>feature(p,key)===value).length;
      const label=document.createElement('label');
      const input=document.createElement('input');
      input.type='checkbox';
      input.id=key+'-'+i;
      input.checked=selected.get(key)?.has(value)??false;
      input.disabled=!count&&!input.checked;
      input.onchange=()=>{
        const set=selected.get(key)||new Set();
        if(input.checked)set.add(value);else set.delete(value);
        if(set.size)selected.set(key,set);else selected.delete(key);
        render();
      };
      const n=document.createElement('small');
      n.textContent=count;
      label.append(input,value,n);
      group.append(label);
    });
    box.append(group);
  }
  if(focus)el(focus)?.focus({preventScroll:true});
  el('clearFeatures').disabled=!selected.size;
}
function render() {
  const term = el('query').value.toLowerCase().trim();
  const budget = el('budget').value;
  const matches = products.map((p,i)=>({p,i})).filter(({p})=>
    (budget==='all'||(budget==='within'?diff(p)<=0:diff(p)>0)) &&
    [p.name,p.sku,p.spec].join(' ').toLowerCase().includes(term)
  );
  const inCategory = t => matches.filter(({p})=>t===p.type);
  el('tabs').querySelectorAll('a').forEach(a=>a.querySelector('span').textContent=inCategory(a.dataset.type).length);
  try{for(const id of prefs)sessionStorage.setItem('dimop.'+id,el(id).value)}catch{}
  const direction = el('sort').value==='desc' ? -1 : 1;
  const rows=inCategory(category);
  filters(rows);
  const list = rows.filter(({p})=>accepts(p)).sort((a,b)=>direction*(a.p.net-b.p.net));
  el('count').textContent = '('+list.length+')';
  el('cards').innerHTML = list.map(({p,i})=>`
    <article>
      <div class="art"><img src="/dimop-images/${p.image}.webp" loading="lazy" alt="${p.name} – ${p.sku}"></div>
      <div class="description ${diff(p)>0?'over':'within'}">
      <div class="line"><small>${p.sku}</small><span class="tag">${diff(p)>0?'Keret felett':diff(p)===0?'Pont a keretben':'Kereten belül'}</span></div>
      <h3>${p.name}</h3><p>${p.spec}</p><p class="muted">${p.text}</p>
      </div>
      <div class="balance ${diff(p)>0?'extra':'remaining'}">
        <span>${diff(p)>0?'Ráfizetés (bruttó):':'Önnél marad (bruttó):'}</span>
        <strong>${ft(grossDifference(p))}</strong>
      </div>
      <b class="price">${ft(amount(p.net))} <small>${el('mode').value.toLowerCase()}</small></b>
      <small>${el('mode').selectedIndex?'Nettó '+ft(p.net):'Bruttó '+ft(gross(p.net))}</small>
      <small>B iránykeret (nettó) · ${ft(p.limit)} / db</small>
      <div class="line"><input type="number" aria-label="${p.name} darabszám" min="1" max="99" value="1" class="units"><button class="add" data-add="${i}">+ Kosárba</button></div>
    </article>`).join('') || '<p>Nincs találat. Próbálj másik szűrőt.</p>';
  cart();
}
function cart() {
  let count=0,net=0,total=0,over=0,left=0;
  el('budgetInfo').textContent=el('program').value==='C-26'?'A C konstrukciónál is a B nettó kereteivel számolunk összehasonlításként. A tényleges keretedet a támogatói okirat alapján egyeztetjük.':'A számítás a B konstrukció nettó egységkeretein alapul.';
  el('items').innerHTML = products.map((p,i)=>{
    const q=qty[i];
    if (!q) return '';
    count+=q; net+=q*p.net; total+=q*gross(p.net);
    if(diff(p)>0) over+=q*grossDifference(p);else left+=q*grossDifference(p);
    return `<div class="item"><b>${p.name}</b> <small>${p.sku}</small><div class="line"><div class="step"><button data-i="${i}" data-d="-1" aria-label="Kevesebb ${p.name}">−</button>${q} db<button data-i="${i}" data-d="1" aria-label="Több ${p.name}" ${q>=99?'disabled':''}>+</button></div><b>${ft(q*amount(p.net))}</b></div></div>`;
  }).join('') || '<p class="muted">Válassz eszközöket a katalógusból. Itt látod majd a költségeket.</p>';
  el('context').textContent = 'DIMOP Plusz 1.2.6/'+el('program').value+' · '+el('mode').value;
  el('counter').textContent = 'Kosár ('+count+')';
  el('openQuote').disabled=!count;
  el('requestInfo').textContent=count+' db · Nettó '+ft(net)+' · Bruttó '+ft(total)+' · Ráfizetés (bruttó) '+ft(over);
  el('mobile').textContent = 'Kosár ('+count+') · '+ft(el('mode').selectedIndex?total:net);
  el('summary').innerHTML = `<div class="line"><span>Nettó</span><b>${ft(net)}</b></div>
    <div class="line"><span>Bruttó</span><b>${ft(total)}</b></div><hr>
    <small>Önnél marad (bruttó)</small><div class="total">${ft(left)}</div><small>Ráfizetés (bruttó)</small><div class="total">${ft(over)}</div>`;
  try {localStorage.setItem(key,JSON.stringify(Object.fromEntries(products.map((p,i)=>[p.sku,qty[i]]))))} catch {}
}
window.addEventListener('pageshow',e=>{
  if(!e.persisted)return;
  restore();
  try{const values=JSON.parse(localStorage.getItem(key));if(values)products.forEach((p,i)=>qty[i]=clamp(values[p.sku]))}catch{}
  render();
});
el('clearFeatures').onclick=()=>{selected.clear();render()};
el('reset').onclick=()=>{
  selected.clear();
  el('query').value='';
  el('budget').value='all';
  render();
};
el('cards').onclick=e=>{
  const b=e.target.closest('[data-add]');
  if(!b)return;
  const input=b.parentElement.querySelector('input');
  if(!input.value || !input.reportValidity())return;
  const i=+b.dataset.add;
  if(qty[i]+Number(input.value)>99){alert('Egy tételből legfeljebb 99 darab választható.');return}
  qty[i]+=Number(input.value);cart();track('add_to_cart');
};
el('items').onclick=e=>{
  const b=e.target.closest('[data-i]');
  if(b){const i=+b.dataset.i;qty[i]=clamp(qty[i]+Number(b.dataset.d));cart()}
};
const quote=el('quote'),form=el('requestForm'),submit=el('submitQuote');
el('openQuote').onclick=()=>{
  form.hidden=false;
  el('feedback').textContent='';
  el('requestProgram').value=el('program').value;
  quote.showModal();track('begin_checkout');
  quote.scrollTop=0;
};
el('requestProgram').onchange=()=>{
  el('program').value=el('requestProgram').value;
  cart();
};
el('closeQuote').onclick=()=>quote.close();
quote.oncancel=e=>{if(submit.disabled)e.preventDefault()};
form.onsubmit=async e=>{
  e.preventDefault();
  if(submit.disabled)return;
  const data=new FormData(form);
  const feedback=el('feedback');
  if(data.get('document')?.size>5242880){
    feedback.textContent='A PDF mérete legfeljebb 5 MB lehet.';
    feedback.focus();return;
  }
  products.filter((p,i)=>qty[i]).forEach((p,i)=>{
    data.set('lines['+i+'][sku]',p.sku);
    data.set('lines['+i+'][unit]',p.net);
    data.set('lines['+i+'][qty]',qty[products.indexOf(p)]);
  });
  submit.disabled=el('closeQuote').disabled=true;
  feedback.textContent='Mentés folyamatban…';
  try{
    const response=await fetch('/dimop',{method:'POST',body:data,headers:{Accept:'application/json'}});
    const result=await response.json().catch(()=>({}));
    if(response.status===201 && result.reference){
      form.reset();form.hidden=true;
      track('generate_lead');qty.fill(0);cart();feedback.textContent='Köszönjük! Az ajánlatkérés azonosítója '+result.reference+'. Munkatársunk ellenőrzi a tételeket és felveszi veled a kapcsolatot.';
    }else if(response.status===409){feedback.textContent='Az árak megváltoztak. Frissítsd az oldalt és ellenőrizd a kosarad.';}else if(response.status===422){
      const field=Object.keys(result.errors||{})[0];
      feedback.textContent=({phone:'Adj meg érvényes telefonszámot legalább 7 számjeggyel.',document:'Csak PDF tölthető fel, legfeljebb 5 MB méretben.',tax:'Ellenőrizd az adószám formátumát.',email:'Ellenőrizd az e-mail-címet.'})[field]||'Ellenőrizd a megadott adatokat és a kosarat.';
    }else if(response.status===419)feedback.textContent='Lejárt a munkamenet. Frissítsd az oldalt.';
    else feedback.textContent='A mentés nem sikerült. Próbáld újra később.';
  }catch{feedback.textContent='A szerver válasza nem érkezett meg. A mentés eredménye bizonytalan.'}
  finally{
    submit.disabled=el('closeQuote').disabled=false;
    feedback.focus();
  }
};
for(const id of ['query','mode','budget','program','sort'])el(id).oninput=render;
render();
