const fs=require('fs'),vm=require('vm'),assert=require('assert'),path=require('path');
const dir=path.join(__dirname,'../src/react-app/');
const data={};const document={getElementById:id=>data[id]?{textContent:JSON.stringify(data[id])}:null};
const window={wp:{element:{createElement:(type,props,...children)=>({type,props:props||{},children}),Fragment:'fragment'}},ruhrpottSettings:{homeUrl:'https://www.ruhrpottguru.de/',root:'https://www.ruhrpottguru.de/wp-json/'},location:{origin:'https://www.ruhrpottguru.de',pathname:'/',search:''}};
const context=vm.createContext({window,document,URL,URLSearchParams,Date,Intl,console,Set,Map,setTimeout,clearTimeout,navigator:{},fetch:()=>{throw Error('Unexpected HTTP')}});
for(const file of ['runtime.js','api.js'])vm.runInContext(fs.readFileSync(dir+file,'utf8'),context);
const RPG=window.RPGReact;let checks=0;const ok=(v,m)=>{assert(v,m);checks++;};
const place=(name,tags,cat)=>RPG.normalizePlace({type:'node',id:1,lat:51.4,lon:6.7,tags:Object.assign({name},tags)},cat||'food',null);
const PEX='https://images.pexels.com/photos/1/x.jpeg?auto=compress';
// 1 Pexels-Hauptbild bei Food: kein Bild, Symbolkarte, Eintrag bleibt
let it=place('Limos',{image:PEX,'rg:image_source':'pexels','rg:image_credit':'Symbolfoto · Pexels · Foto: X',cuisine:'turkish'});
ok(it&&it.title==='Limos','Eintrag bleibt erhalten');
ok(it.imageUrl==='','Pexels-Hauptbild entfernt');
ok(it.displayImageSuppressed===true&&it.foodSymbolOnly===true,'Unterdrueckung markiert (kein Nachladen)');
ok(it.galleryImages.length===0,'keine Pexels-Galerie');
// 2 Erkennung nur ueber Credit-Text oder Adresse
it=place('X',{image:PEX,'rg:image_credit':'Symbolfoto · Pexels'}); ok(it.imageUrl==='','per Credit erkannt');
it=place('X',{image:PEX}); ok(it.imageUrl==='','per Pexels-Adresse erkannt');
// 3 echtes Foto bleibt unveraendert
const REAL='https://upload.wikimedia.org/wikipedia/commons/8/86/Foto.jpg';
it=place('Cafe',{image:REAL,'rg:image_source':'official-source','rg:image_credit':'Betreiber'});
ok(it.imageUrl===REAL&&it.displayImageSuppressed===false&&it.galleryImages.length===1,'echtes Foto unveraendert');
// 3b Umgebungs-/Strassenfotos bei Food nicht zeigen, eigene Quellen und Bild ohne Quelle schon
['wikimedia-commons','kartaview','panoramax','mapillary'].forEach(src=>{const q=place('Imbiss',{image:REAL,'rg:image_source':src});ok(q.imageUrl===''&&q.displayImageSuppressed===true&&q.title==='Imbiss','blockiert: '+src);});
['official-source','regional-tourism','regional-open-data','community_upload'].forEach(src=>{const q=place('Imbiss',{image:REAL,'rg:image_source':src});ok(q.imageUrl===REAL&&q.displayImageSuppressed===false,'erlaubt: '+src);});
ok(place('Imbiss',{image:REAL}).imageUrl===REAL,'Bild ohne Quellenangabe bleibt');
ok(place('Schloss',{image:REAL,'rg:image_source':'wikimedia-commons'},'highlights').imageUrl===REAL,'Commons bei Highlights unveraendert');
// 4 Pexels primaer, aber echte Galerie: echtes Foto rueckt nach
it=place('Y',{image:PEX,'rg:image_source':'pexels','rg:media_gallery':JSON.stringify([{url:PEX,source:'pexels',credit:'Symbolfoto'},{url:REAL,source:'official-source',credit:'Betreiber'}])});
ok(it.imageUrl===REAL&&it.galleryImages.length===1&&it.displayImageSuppressed===false,'echte Galerie behaelt Foto, Pexels raus');
// 5 andere Kategorien unberuehrt
it=place('Burg',{image:PEX,'rg:image_source':'pexels'},'highlights'); ok(it.imageUrl===PEX&&!it.displayImageSuppressed,'nur Food betroffen');
it=place('Ohne',{}); ok(it.imageUrl===''&&!it.displayImageSuppressed,'Food ohne Bild: wie bisher');
// 6 Symbol je Art
const sym=(name,tags)=>RPG.foodSymbol({title:name,tags:tags||{}}).key;
ok(sym('Limos',{cuisine:'turkish'})==='doener','Tuerkisch -> Doener');
ok(sym('Burger Me',{cuisine:'burger'})==='burger','Burger');
ok(sym('La Strada',{amenity:'fast_food',cuisine:'pizza'})==='pizza','Pizza');
ok(sym('Dunkin',{amenity:'cafe'})==='cafe','Cafe');
ok(sym('Eiscafe Colosseum',{})==='eis','Eiscafe -> Eis');
ok(sym('Niehaves',{shop:'bakery'})==='baeckerei','Baeckerei');
ok(sym('Food Brother',{})==='standard','Food Brother ist keine Baeckerei');
ok(sym('Sakura',{cuisine:'sushi;japanese'})==='sushi','Sushi');
ok(sym('Pho 1',{cuisine:'vietnamese'})==='asia','Vietnamesisch -> Asia');
ok(sym('Kneipe am Eck',{amenity:'pub'})==='bar','Bar');
ok(sym('Artischocke',{amenity:'restaurant',cuisine:'italian'})==='pasta','Italiener -> Pasta');
ok(sym('Gaststaette Kraemer',{amenity:'restaurant'})==='standard','Gaststaette -> Besteck');
ok(sym('Veganland',{cuisine:'turkish'})==='vegan','Vegan-Name vor Kueche');
ok(sym('',null)==='standard'&&sym(undefined,undefined)==='standard','leer/undefiniert sicher');
// 7 Verdrahtung
const comp=fs.readFileSync(dir+'components.js','utf8');
ok(/function FoodFallback\(item\)/.test(comp)&&comp.includes('FoodFallback(props.item)')&&comp.includes('FoodFallback(item)'),'Karten und Media nutzen FoodFallback');
ok(!/category==='food'\?'🍴'/.test(comp),'altes Besteck-Fallback ersetzt');
const css=fs.readFileSync(path.join(__dirname,'../css/rpg-react-source.css'),'utf8');
['doener','pizza','burger','cafe','eis','vegan','baeckerei','asia','sushi','huhn','fisch','grill','bar','pasta','standard'].forEach(k=>ok(css.includes('.rpgx-fs-'+k),'CSS fuer '+k));
console.log('v353-11 food symbol: '+checks+' checks ok');
