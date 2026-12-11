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
    if(!item||!validCoords(item.coords)||!RPG.settings||!RPG.settings.root)return Promise.resolve([]);
    // Events nur mit benanntem Veranstaltungsort (sonst koennten die Koordinaten nur die Stadtmitte sein).
    if(item.category==='events'&&!String(item.subtitle||'').trim())return Promise.resolve([]);
    const lat=Number(item.coords.lat).toFixed(4),lng=Number(item.coords.lng).toFixed(4),key=lat+','+lng;
    const hit=cache.get(key);
    if(hit)return hit;
    const url=RPG.settings.root+'pottfuchs/v1/parken?lat='+encodeURIComponent(lat)+'&lng='+encodeURIComponent(lng);
    const promise=fetch(url,{credentials:'same-origin'}).then(r=>r.ok?r.json():{items:[]}).then(d=>Array.isArray(d.items)?d.items:[]).catch(()=>{cache.delete(key);return [];});
    cache.set(key,promise);
    return promise;
  };
  function renderParking(list,title,extraCls){
    const linkCls='font-bold text-amber-300 underline underline-offset-2';
    return h('div',{className:'rpgx-place-parking '+(extraCls||'')+' p-3.5 bg-slate-950/60 rounded-2xl border border-slate-800'},
      h('h3',{className:'text-xs font-bold text-slate-400 uppercase tracking-wider'},title),
      h('ul',{className:'flex flex-col gap-2 mt-2'},list.map((p,i)=>h('li',{key:i,className:'text-base leading-snug text-slate-100'},
        (p.name?p.name+' · ':'')+(p.kind==='garage'?'Parkhaus/Tiefgarage':'Parkplatz')+' · '+RPG.parkingDistanceLabel(p.distance_m)+' entfernt · ',
        h('a',{href:RPG.parkingRouteUrl(p),target:'_blank',rel:'nofollow noopener noreferrer',className:linkCls},'Route')
      ))),
      h('p',{className:'text-xs text-slate-500 mt-2'},'Parkmöglichkeiten laut OpenStreetMap, ohne Gewähr; Preise, Zeiten und freie Plätze sind nicht angegeben. © ',
        h('a',{href:'https://www.openstreetmap.org/copyright',target:'_blank',rel:'noopener noreferrer',className:linkCls},'OpenStreetMap-Mitwirkende'))
    );
  }
  function useParking(item){
    const [list,setList]=useState([]);
    const lat=item&&item.coords?item.coords.lat:null,lng=item&&item.coords?item.coords.lng:null;
    useEffect(()=>{
      let live=true;setList([]);
      RPG.api.parkingForPlace(item).then(r=>{if(live)setList(r);});
      return ()=>{live=false;};
    },[item&&item.id,lat,lng]);
    return list;
  }
  function PlaceParking({item}){
    const list=useParking(item);
    return list.length?renderParking(list,'Parken in der Nähe',''):null;
  }
  // Suchbegriffe, die ausdrücklich Parken meinen. Das einzelne Wort "Park" (Westpark, Park Zollverein) zählt NICHT.
  const PARK_QUERY=/(^|\s)(parken|parkplatz|parkplätze|parkplaetze|parkhaus|parkhäuser|parkhaeuser|parkmöglichkeit\w*|parkmoeglichkeit\w*|parkgarage\w*|parkdeck\w*|tiefgarage\w*|parkfläche\w*)(\s|$)/i;
  RPG.isParkingQuery=function(q){return PARK_QUERY.test(String(q||'').trim());};
  // Karte über den Suchtreffern; die Treffer selbst bleiben unverändert.
  function SearchParking({query,location}){
    const active=RPG.isParkingQuery(query);
    const place=active&&location&&Number.isFinite(Number(location.lat))&&Number.isFinite(Number(location.lng))?{id:'search',category:'search',coords:{lat:Number(location.lat),lng:Number(location.lng)}}:null;
    const list=useParking(place);
    return place&&list.length?renderParking(list,'Parken in deiner Nähe','rpgx-search-parking mb-4'):null;
  }
  RPG.Components.PlaceParking=PlaceParking;
  RPG.Components.SearchParking=SearchParking;
})(window);
