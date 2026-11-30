const fs=require('fs'),vm=require('vm'),assert=require('assert');
const dir=require('path').join(__dirname,'../src/react-app/');
const window={wp:{element:{createElement:(type,props,...children)=>({type,props:props||{},children}),Fragment:'fragment'}},ruhrpottSettings:{homeUrl:'https://www.pottfuchs.de/',root:'https://www.pottfuchs.de/wp-json/'},location:{origin:'https://www.pottfuchs.de',search:'',pathname:'/'}};
const document={getElementById:()=>null};
const context=vm.createContext({window,document,URL,URLSearchParams,Date,Intl,console,Set,Map,setTimeout,clearTimeout,navigator:{},fetch:()=>{throw Error('Unexpected HTTP')}});
for(const file of ['runtime.js','api.js'])vm.runInContext(fs.readFileSync(dir+file,'utf8'),context);
const RPG=window.RPGReact;let n=0;const ok=(v,m)=>{assert(v,m);n++};
const place=(cat,title,sub,tags={})=>RPG.normalizePlace({type:'node',id:title,lat:51.4,lon:7.0,tags:{name:title,'addr:city':'Essen','rg:subcategory':sub,...tags}},cat,{lat:51.4,lng:7.0});
const a=place('food','A Imbiss','Imbiss & Streetfood',{amenity:'fast_food',wheelchair:'yes',outdoor_seating:'yes',delivery:'yes','payment:debit_cards':'yes'});
const b=place('food','B Imbiss','Imbiss & Streetfood',{amenity:'fast_food',wheelchair:'limited'});
const c=place('food','C Imbiss','Imbiss & Streetfood',{amenity:'fast_food',wheelchair:'no',outdoor_seating:'no',delivery:'no'});
const d=place('food','D Imbiss','Imbiss & Streetfood',{amenity:'fast_food'});
const e=place('food','E Imbiss','Imbiss & Streetfood',{amenity:'fast_food','payment:credit_cards':'yes'});
ok(JSON.stringify(RPG.placeFeatureTags(a))===JSON.stringify(['Rollstuhlgerecht','Außenplätze','Lieferung','Kartenzahlung']),'all four clear-yes chips');
ok(RPG.placeFeatureTags(b).length===0,'limited gives no chip');
ok(RPG.placeFeatureTags(c).length===0,'no gives no chip');
ok(RPG.placeFeatureTags(d).length===0,'missing gives no chip');
ok(RPG.placeFeatureTags(e).join()==='Kartenzahlung','credit card counts');
ok(RPG.categoryFilterTags(a).includes('Rollstuhlgerecht'),'chip appears in filter tags');
ok(RPG.categoryFilterTags(b).indexOf('Rollstuhlgerecht')===-1,'limited not filterable as Rollstuhlgerecht');
ok(RPG.categoryFilterTags(a).includes('Imbiss & Streetfood'),'type label kept');
// Real category predicate from views.js
const views=fs.readFileSync(dir+'views.js','utf8');
const s0=views.indexOf('const filtered=s.items.filter(x=>{'),e0=views.indexOf('\n    });',s0);
const pred=new Function('RPG','category','q','sub','tagFilter','dateFrom','dateTo','eventOverlapsDateRange','x',views.slice(s0,e0).split('filter(x=>{')[1]);
const run=(items,tag,sub='')=>items.filter(x=>pred(RPG,'food','',sub,RPG.tagSlug(tag),'','',()=>true,x));
const all=[a,b,c,d,e];
ok(run(all,'Rollstuhlgerecht').map(x=>x.title).join()==='A Imbiss','wheelchair filter returns only clear yes');
ok(run(all,'Kartenzahlung').length===2,'card filter');
ok(run(all,'Außenplätze').length===1&&run(all,'Lieferung').length===1,'seating/delivery filter');
ok(run(all,'Rollstuhlgerecht','Imbiss & Streetfood').length===1,'combines with category type');
// other categories unaffected for events
const ev=RPG.normalizeEvent({id:'e1',title:'X',venueName:'Y',city:'Essen',rpg_event_details:{info:{categories:['Theater']}}},null);
ok(RPG.categoryFilterTags(ev).indexOf('Rollstuhlgerecht')===-1,'events unchanged');
// url slug
ok(RPG.tagSlug('Außenplätze')==='aussenplatze','slug stable');
console.log('PASS v353.13 feature filter chips: '+n+' checks');
