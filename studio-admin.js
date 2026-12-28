(()=>{
 const $=id=>document.getElementById(id),form=$('tariff'),field=k=>form.elements.namedItem(k);
 const val=k=>Number(field(k).value);
 const money=n=>n.toLocaleString('cs-CZ',{maximumFractionDigits:2})+' Kč';
 const rows=[...form.querySelectorAll('.rowPrice')];
 function calc(){
  const prices=rows.map((r,i)=>{
   const p=val('c'+i)*60/Number(r.dataset.min);
   r.querySelector('output').textContent=money(p)+'/h';
   return p;
  }).sort((a,b)=>a-b);
  const mid=prices[2],diff=val('p60')-mid;
  $('median').textContent='Medián '+money(mid)+'/h · průměr '+money(prices.reduce((a,b)=>a+b)/5)+'/h · vaše hodina '+(diff>0?'+':'')+money(diff)+' oproti mediánu';
  for(const m of [60,180]){
   const price=val('p'+m),hours=m/60,fee=val('fee')/100;
   const work=(hours+val('gap')/60)*val('target');
   const cash=val('fixed')*hours/Math.max(1,val('hours'))+val('supply');
   const cost=cash+work+price*fee;
   const floor=(cash+work)/(1-fee-val('margin')/100);
   const suggestion=Math.ceil(Math.max(mid*hours,floor)/10-1e-9)*10;
   const net=price-cost;
   const rep=$('report'+m);
   rep.replaceChildren();
   function line(msg,bad=false){
    const el=document.createElement('div');el.textContent=msg;if(bad)el.className='warn';rep.append(el);
   }
   line('Za hodinu masáže '+money(price/hours));
   line('Provoz '+money(cash)+' · práce '+money(work)+' · poplatek '+money(price*fee));
   line('Celkové náklady '+money(cost));
   line('Zisk '+money(net)+' · marže '+(price?(100*net/price).toFixed(1)+' %':'—'),net<0);
   line('Cena pro cílovou marži '+money(floor));
   for(const n of [2,3]){
    const total=price*n*(n===2?.95:.90);
    const profit=total*(1-fee)-n*(work+cash);
    line(n+'× za '+money(total)+' · zisk '+money(profit),profit<0);
   }
   const btn=form.querySelector('[data-use="'+m+'"]');
   btn.textContent='Použít návrh '+money(suggestion);
   btn.disabled=suggestion>99999;
   btn.onclick=()=>{field('p'+m).value=suggestion;calc()};
  }
 }
 form.oninput=calc;calc();
 form.onsubmit=e=>{
  const changed=['p60','p180'].some(k=>field(k).value!==field(k).defaultValue);
  if(changed&&!confirm('Zveřejnit pro nové objednávky? 60 min za '+money(val('p60'))+', 180 min za '+money(val('p180'))+'.')){e.preventDefault();return}
  if(changed){const flag=document.createElement('input');flag.type='hidden';flag.name='publish';flag.value='yes';form.append(flag)}
 };
 async function check(){
  const btn=$('marketCheck');if(btn.disabled)return;
  btn.disabled=true;
  await Promise.all(rows.map(async(r,i)=>{
   const box=r.querySelector('[role=status]');box.textContent='Kontroluji…';
   try{
    const response=await fetch('admin.php',{method:'POST',body:new URLSearchParams({csrf:field('csrf').value,action:'check_market',source:i})});
    const result=await response.json();
    if(!Number.isInteger(result.price))throw Error();
    box.textContent=money(result.price)+' · '+new Date(result.time*1000).toLocaleString('cs-CZ');
    if(val('c'+i)!==result.price){
     const use=document.createElement('button');use.type='button';use.textContent='Převzít';
     use.onclick=()=>{field('c'+i).value=result.price;use.remove();calc()};box.append(' ',use);
    }
   }catch{box.textContent='Ověřte ručně přes odkaz. Ponechána uložená cena.'}
  }));
  btn.disabled=false;
 }
 $('marketCheck').onclick=check;
 let checked=false;
 $('pricing').ontoggle=()=>{if($('pricing').open&&!checked){checked=true;check()}};
 const manual=$('manualOrder'),el=manual.elements;
 function total(){
  const n=Number(el.count.value);
  const cents=Number(el.duration.selectedOptions[0].dataset.price)*n*[0,100,95,90][n];
  el.expected_amount_cents.disabled=false;el.expected_amount_cents.value=cents;
  $('manualTotal').textContent='Celkem '+money(cents/100);
 }
 manual.oninput=total;total();
 manual.onsubmit=e=>{if(!confirm('Vytvořit objednávku a poslat údaje na '+el.email.value+'?'))e.preventDefault();else manual.querySelector('button').disabled=true};
 const frame=$('preview'),look=$('look'),picker=$('photoPick');
 const sliders=[...look.querySelectorAll('[data-slide]')];
 const presets=[...look.querySelectorAll('[data-radius]')];
 const control=k=>look.elements.namedItem(k);
 const sample=look.querySelector('.shapeDemo');
 let viewingCards=false;
 function showCards(){
  viewingCards=true;
  const doc=frame.contentDocument;
  const target=doc?.querySelector('.price-card .btn');
  if(target)frame.contentWindow.scrollBy(0,target.getBoundingClientRect().top-frame.clientHeight*.65);
 }
 $('showCards').onclick=showCards;
 function drawShapes(){
  for(const s of sliders){
   const num=control(s.dataset.slide);
   if(num.validity.valid)s.value=num.value;
  }
  for(const btn of presets)btn.setAttribute('aria-pressed',String(btn.dataset.radius===control('radius').value));
  sample.querySelectorAll('div').forEach(el=>el.style.borderRadius=control('cardRadius').value+'px');
  sample.querySelectorAll('span').forEach(el=>{
   el.style.borderRadius=control('radius').value+'px';
   el.style.borderWidth=control('edgeWidth').value+'px';
   if(el===sample.querySelector('span'))el.style.borderColor=control('edgeWidth').value==='1'?'transparent':'#b5824d';
  });
 }
 for(const s of sliders)s.oninput=()=>{control(s.dataset.slide).value=s.value};
 for(const btn of presets)btn.onclick=()=>{control('radius').value=btn.dataset.radius;paint();showCards()};
 drawShapes();
 function paint(){
  drawShapes();
  const config={};
  look.querySelectorAll('[data-default]').forEach(x=>{if(x.value!==x.dataset.default&&x.validity.valid)config[x.name]=x.type==='color'?x.value:Number(x.value)});
  frame.contentWindow.mmApply?.(config);
 }
 function selectPhoto(){
  look.querySelectorAll('[data-photo]').forEach(x=>x.style.display=x.dataset.photo===picker.value?'grid':'none');
  const i=Number(picker.value);
  frame.contentDocument.querySelector(i===0?'.hero':i===9?'.about-photo':i===10?'.side-image':'.service-card:nth-child('+i+')')?.scrollIntoView({block:'center'});
 }
 $('appearance').ontoggle=()=>{if($('appearance').open&&!frame.hasAttribute('src'))frame.src='index.php'};
 frame.onload=()=>{
  frame.contentDocument.addEventListener('click',e=>{if(e.target.closest('a,button'))e.preventDefault()},true);
  frame.contentDocument.addEventListener('submit',e=>e.preventDefault());
  paint();if(viewingCards)showCards();else selectPhoto();
 };
 $('desktopView').onclick=()=>frame.style.maxWidth='100%';
 $('phoneView').onclick=()=>frame.style.maxWidth='390px';
 picker.onchange=()=>{viewingCards=false;selectPhoto()};
 look.oninput=e=>{paint();if(e.target.closest('#shapeSettings')&&!viewingCards)showCards()};
 look.onreset=()=>setTimeout(()=>{viewingCards=false;paint();selectPhoto()},0);
 look.onsubmit=e=>{if(!confirm(e.submitter?.name==='restore'?'Vrátit původní vzhled webu?':'Zveřejnit nový vzhled?'))e.preventDefault()};
 const pm=$('photoManager'),slot=$('slot'),file=$('photoFile'),preview=$('photoPreview'),status=$('photoStatus'),savePhoto=pm.querySelector('[value=upload]');
 let large,small,serial=0,localURL;
 function clearPreview(){
  serial++;large=small=null;savePhoto.disabled=true;file.value='';
  if(localURL)URL.revokeObjectURL(localURL);
  const src=slot.selectedOptions[0].dataset.url;
  preview.style.display=src?'block':'none';
  if(src)preview.src=src;else preview.removeAttribute('src');
  status.textContent=src?'Aktuální fotografie':'Bez fotografie';
 }
 slot.onchange=clearPreview;
 $('photos').ontoggle=()=>{if($('photos').open&&!large)clearPreview()};
 async function convert(image,limit){
  const scale=Math.min(1,limit/Math.max(image.width,image.height));
  const canvas=document.createElement('canvas');
  canvas.width=Math.max(1,Math.round(image.width*scale));canvas.height=Math.max(1,Math.round(image.height*scale));
  const ctx=canvas.getContext('2d');ctx.imageSmoothingQuality='high';ctx.drawImage(image,0,0,canvas.width,canvas.height);
  for(const q of [.84,.73,.60]){
   const blob=await new Promise(r=>canvas.toBlob(r,'image/webp',q));
   if(blob?.type==='image/webp'&&blob.size<1500000)return blob;
  }
  throw Error();
 }
 file.onchange=async()=>{
  const f=file.files[0];if(!f)return clearPreview();
  const version=++serial;savePhoto.disabled=true;large=small=null;status.textContent='Převádím do WebP…';
  let bitmap;
  try{
   if(!['image/jpeg','image/webp','image/png'].includes(f.type)||f.size>25*1024*1024)throw Error();
   bitmap=await createImageBitmap(f);
   const id=Number(slot.value);
   const full=await convert(bitmap,id===0?1920:id>=9?1200:960);
   const mini=id===0?await convert(bitmap,800):null;
   if(version!==serial)return;
   large=full;small=mini;
   if(localURL)URL.revokeObjectURL(localURL);
   preview.src=localURL=URL.createObjectURL(large);preview.style.display='block';
   status.textContent='Nový WebP · '+Math.ceil(large.size/1024)+' kB'+(mini?' · mobil '+Math.ceil(mini.size/1024)+' kB':'');
   savePhoto.disabled=false;
  }catch{if(version===serial)status.textContent='Převod se nezdařil. Zkuste menší JPG, PNG nebo WebP.'}
  finally{bitmap?.close()}
 };
 pm.addEventListener('formdata',e=>{
  if(e.formData.get('mode')==='upload'&&large){
   e.formData.set('photo',large,'foto.webp');
   if(small)e.formData.set('mobile',small,'mobil.webp');
  }
 });
 pm.onsubmit=e=>{
  const mode=e.submitter?.value;
  if(!mode||(mode==='upload'&&!large)||!confirm(({upload:'Zveřejnit novou fotku?',hidden:'Odstranit fotografii z webu a smazat vlastní nahraný soubor?',original:'Smazat vlastní fotku a obnovit původní?'})[mode]))e.preventDefault();
 };
 function openSection(){
  const id=location.hash.slice(1);
  if(['pricing','createOrder','appearance','photos'].includes(id)){
   $(id).open=true;
   $(id).scrollIntoView();
  }
 }
 window.addEventListener('hashchange',openSection);
 document.querySelectorAll('.crmnav a').forEach(link=>link.addEventListener('click',()=>{if(link.hash===location.hash)openSection()}));
 openSection();
})();
