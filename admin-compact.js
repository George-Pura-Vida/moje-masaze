(() => {
 'use strict';
 const id = key => document.getElementById(key);
 const calendar = id('calendar');
 if (!calendar) return;
 const sections = [...document.querySelectorAll('main > section[id], #studio > details[id]')];
 const links = [...document.querySelectorAll('.crmnav a')];
 const query = new URLSearchParams(location.search);
 function showPage() {
  const name = location.hash.slice(1) || (query.has('q') || query.has('client') ? 'clients' : 'dashboard');
  const current = sections.find(el => el.id === name) || id('dashboard');
  for (const section of sections) {
   section.hidden = section !== current && !(section === calendar && current === id('dashboard'));
  }
  if (current.tagName === 'DETAILS') current.open = true;
  const item = links.find(a => a.hash === '#' + current.id);
  for (const link of links) {
   if (link === item) link.setAttribute('aria-current', 'page');
   else link.removeAttribute('aria-current');
  }
  id('viewTitle').textContent = current.querySelector('summary')?.textContent ||
   item?.textContent.trim().replace(/\s*\d+$/, '') || 'Přehled';
  if (item && item.parentElement.scrollWidth > item.parentElement.clientWidth)
   item.parentElement.scrollLeft = item.offsetLeft - 12;
  window.scrollTo(0,0);
 }
 window.addEventListener('hashchange', showPage);
 window.addEventListener('load', showPage, {once:true});
 showPage();

 const button = id('syncNow'), state = id('syncState'), stamp = id('syncStamp');
 const month = calendar.dataset.month;
 const cells = [...calendar.querySelectorAll('[data-busy]')];
 let waiting = false, expired = false, lastAttempt = Date.now();
 const normal = 'Google · každých 60 s';
 function message(text,warning){
  state.classList.toggle('warn',warning);
  state.textContent=text;
 }
 async function refresh(){
  if(waiting || expired) return;
  waiting = button.disabled = true;
  lastAttempt = Date.now();
  message('Načítám Google…',false);
  const controller = new AbortController();
  const timeout = setTimeout(()=>controller.abort(),30000);
  try {
   const response = await fetch('admin.php?availability=1&month='+encodeURIComponent(month),{
    credentials:'same-origin',cache:'no-store',headers:{'X-MM-Admin':'calendar'},signal:controller.signal
   });
   if(response.status === 401){
    expired=true;
    message('Přihlášení vypršelo. Přihlaste se znovu.',true);
    return;
   }
   if(!response.ok) throw Error();
   const data=await response.json();
   if(data.month!==month) throw Error();
   id('fio').querySelector('b').textContent=data.fio.label;
   id('fio').classList.toggle('warn',data.fio.stale);
   if(data.state==='offline'){message('Google odpojen · data nejsou aktuální',true);return;}
   if(data.state!=='ok'||!data.stamp||!data.days) throw Error();
   const changes = cells.map(cell => (data.days[cell.dataset.busy] || []).map(range => {
    const span=document.createElement('span');
    span.className='crmevent external';
    span.title='Google · obsazeno';
    span.textContent=range;
    return span;
   }));
   cells.forEach((cell,i)=>cell.replaceChildren(...changes[i]));
   stamp.textContent=data.stamp;
   message(normal,false);
  } catch {
   message('Google nelze načíst · data mohou být zastaralá',true);
  } finally {
   clearTimeout(timeout);
   waiting=false;
   button.disabled=expired;
  }
 }
 button.addEventListener('click',refresh);
 setInterval(refresh,60000);
 document.addEventListener('visibilitychange',()=>{
  if(!document.hidden && Date.now()-lastAttempt>=60000) refresh();
 });
 window.addEventListener('pageshow',e=>{if(e.persisted) refresh();});
})();
