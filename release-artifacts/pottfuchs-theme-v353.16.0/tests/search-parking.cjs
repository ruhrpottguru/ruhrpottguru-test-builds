const fs=require('fs');global.window={};
window.RPGReact={h:(t,p,...c)=>({t,p,c}),React:{useState:v=>[v,()=>{}],useEffect:()=>{}},api:{},Components:{},settings:{root:'https://x/wp-json/'}};
eval(fs.readFileSync(process.argv[2],'utf8'));
const R=window.RPGReact;let f=0;const ok=(c,m)=>{console.log(c?'OK   ':'FAIL ',m);if(!c)f++;};
for(const q of ['parken','Parkplatz','parkhaus essen','Parkplätze Zeche Zollverein','tiefgarage','Parken in Bochum','wo parken in Essen'])ok(R.isParkingQuery(q),'ja: '+q);
for(const q of ['Westpark','Park Zollverein','Parkour','Parkett','Nordsternpark','Parker','Skatepark','Currywurst','Parkbank'])ok(!R.isParkingQuery(q),'nein: '+q);
ok(R.Components.SearchParking({query:'Westpark',location:{lat:51.4,lng:7}})===null,'kein Treffer fuer Westpark: keine Karte');
ok(R.Components.SearchParking({query:'parken',location:null})===null,'ohne Standort: keine Karte');
console.log(f?'FEHLER':'alle bestanden');process.exit(f?1:0);
