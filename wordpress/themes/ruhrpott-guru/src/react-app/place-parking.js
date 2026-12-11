(function(window){
  'use strict';
  // Block "Parken in der Nähe" auf der Ortsseite (Besucher-Layer).
  // Daten: GET pottfuchs/v1/parken (Plugin PottFuchs Parken). Ohne Plugin oder ohne Treffer: kein Block.
  const RPG=window.RPGReact, h=RPG.h;
  const {useState,useEffect}=RPG.React;
  const cache=new Map();
  const validCoords=c=>c&&Number.isFinite(c.lat)&&Number.isFinite(c.lng)&&Math.abs(c.lat)<=90&&Math.abs(c.lng)<=180&&(c.lat!==0||c.lng!==0);
  RPG.parkingDistanceLabel=function(m){
    m=Number(m)||0;
    if(m>=1000)return 'ca. '+(Math.round(m/100)/10).toLocaleString('de-DE',{minimumFractionDigits:1,maximumFractionDigits:1})+' km';
    return 'ca. '+Math.max(10,Math.round(m/10)*10)+' m';
  };
  RPG.parkingRouteUrl=function(p){return 'https://www.google.com/maps/search/?api=1&query='+encodeURIComponent(p.lat+','+p.lng);};
  RPG.api.parkingForPlace=function(item){
    if(!item||item.category==='events'||!validCoords(item.coords)||!RPG.settings||!RPG.settings.root)return Promise.resolve([]);
    const lat=Number(item.coords.lat).toFixed(4),lng=Number(item.coords.lng).toFixed(4),key=lat+','+lng;
    const hit=cache.get(key);
    if(hit)return hit;
    const url=RPG.settings.root+'pottfuchs/v1/parken?lat='+encodeURIComponent(lat)+'&lng='+encodeURIComponent(lng);
    const promise=fetch(url,{credentials:'same-origin'}).then(r=>r.ok?r.json():{items:[]}).then(d=>Array.isArray(d.items)?d.items:[]).catch(()=>{cache.delete(key);return [];});
    cache.set(key,promise);
    return promise;
  };
  function PlaceParking({item}){
    const [list,setList]=useState([]);
    useEffect(()=>{
      let live=true;setList([]);
      RPG.api.parkingForPlace(item).then(r=>{if(live)setList(r);});
      return ()=>{live=false;};
    },[item&&item.id,item&&item.coords&&item.coords.lat,item&&item.coords&&item.coords.lng]);
    if(!list.length)return null;
    const linkCls='font-bold text-amber-300 underline underline-offset-2';
    return h('div',{className:'rpgx-place-parking p-3.5 bg-slate-950/60 rounded-2xl border border-slate-800'},
      h('h3',{className:'text-xs font-bold text-slate-400 uppercase tracking-wider'},'Parken in der Nähe'),
      h('ul',{className:'flex flex-col gap-2 mt-2'},list.map((p,i)=>h('li',{key:i,className:'text-sm text-slate-200'},
        (p.name?p.name+' · ':'')+(p.kind==='garage'?'Parkhaus/Tiefgarage':'Parkplatz')+' · '+RPG.parkingDistanceLabel(p.distance_m)+' entfernt · ',
        h('a',{href:RPG.parkingRouteUrl(p),target:'_blank',rel:'nofollow noopener noreferrer',className:linkCls},'Route')
      ))),
      h('p',{className:'text-xs text-slate-500 mt-2'},'Parkmöglichkeiten laut OpenStreetMap, ohne Gewähr; Preise, Zeiten und freie Plätze sind nicht angegeben. © ',
        h('a',{href:'https://www.openstreetmap.org/copyright',target:'_blank',rel:'noopener noreferrer',className:linkCls},'OpenStreetMap-Mitwirkende'))
    );
  }
  RPG.Components.PlaceParking=PlaceParking;
})(window);
