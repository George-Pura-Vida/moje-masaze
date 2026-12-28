function mmApply(v){
 const fonts=['"DM Sans",sans-serif','"Playfair Display",serif','Arial,sans-serif','Georgia,serif','Verdana,sans-serif','"Trebuchet MS",sans-serif','Tahoma,sans-serif'];
 const style=document.getElementById('mmOverrides');
 const rules=[];
 const put=(sel,k,val)=>rules.push(sel+'{'+k+':'+val+'!important}');
 for(const key of ['cream','sand','ink'])if(v[key])put(':root','--'+key,v[key]);
 if(v.heading)put('.warm h2,#cenik h2,.about-grid h2,.service-card h3,.price-card:not(.featured) h3','color',v.heading);
 if(v.bodyFont!=null)put(':root','--sans',fonts[v.bodyFont]);
 if(v.titleFont!=null)put(':root','--serif',fonts[v.titleFont]);
 if(v.size)put('html','font-size',v.size+'px');
 for(const [key,sel,prop] of [['primary','.btn-gold','background'],['primaryText','.btn-gold','color'],['secondary','.btn-dark','background'],['secondaryText','.btn-dark','color']])if(v[key])put(sel,prop,v[key]);
 if(v.radius!=null)put('.btn','border-radius',v.radius+'px');
 if(v.cardRadius!=null)put('.price-card','border-radius',v.cardRadius+'px');
 if(v.edgeWidth!=null)put('.btn','border-width',v.edgeWidth+'px');
 if(v.edgeWidth>0)put('.btn-dark','border-color','#b5824d');
 put('.price-card.featured>p:not(.duration)','color','#f3e8d9');
 if(v.pad)put('.btn','padding-block',v.pad+'px');
 if(v.buttonSize)put('.btn','font-size',v.buttonSize+'px');
 if(v.photoRadius!=null)put('.service-card,.about-photo,.booking-side','border-radius',v.photoRadius+'px');
 if(v.shade)put('.hero-shade','background-color','rgba(0,0,0,'+v.shade/100+')');
 if(v.columns)rules.push('@media(min-width:1050px){.services-grid{grid-template-columns:repeat('+v.columns+',1fr)}}');
 if(v.height)rules.push('@media(min-width:760px){.service-card img{height:'+v.height+'px}}');
 for(let i=0;i<11;i++){
  const sel=i===0?'.hero-image':i===9?'.about-photo img':i===10?'.side-image':'.service-card:nth-child('+i+') img';
  const pos=(v['x'+i]??50)+'% '+(v['y'+i]??50)+'%';
  if(v['x'+i]!=null||v['y'+i]!=null)put(sel,i===10?'background-position':'object-position',pos);
  const zoom=v['zoom'+i];
  if(zoom){
   const z=zoom/100;
   put(sel,'transform','scale('+z+')');
   put(sel,'transform-origin',pos);
   const p=(1-1/z);
   const x=(v['x'+i]??50)*p,y=(v['y'+i]??50)*p;
   put(sel,'clip-path','inset('+[y,100*p-x,100*p-y,x].map(n=>n+'%').join(' ')+')');
  }
 }
 style.textContent=rules.join('\n');
}
mmApply(JSON.parse(document.getElementById('mmOverrides').dataset.design));
