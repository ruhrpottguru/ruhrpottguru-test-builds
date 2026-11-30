'use strict';
const fs=require('fs'),vm=require('vm'),assert=require('node:assert/strict'),path=require('path');
const root=path.resolve(__dirname,'..');
const views=fs.readFileSync(path.join(root,'src/react-app/views.js'),'utf8');
const a=views.indexOf('  function homeEventDayAccess(');
const b=views.indexOf('  function eventUrgencyCompare(',a);
assert(a>=0&&b>a);
const ctx={Date,console,Set,Number,String,Math,isNaN,Object,Infinity};vm.createContext(ctx);
vm.runInContext(views.slice(a,b)+'\nthis.match=homeEventMatchesTime;this.range=homeEventWeekendRange;this.offered=homeEventWeekendOffered;this.fill=homeEventFallbackFill;this.hint=homeEventTimeHint;this.fb=homeEventFallbackHint;this.cmp=eventPriorityCompare;',ctx);
const D=(d,h=0,m=0)=>new Date(2026,9,d,h,m,0,0);
const ev=(title,s,e,x={})=>Object.assign({title,id:title,start:s,end:e,allDay:false,distanceKm:5},x);

// Wochenende-Fenster
const wed=D(14,12);
let r=ctx.range(wed);assert.equal(+new Date(r.from),+D(16,17));assert.equal(+new Date(r.to),+D(19));
const fri=D(16,19);r=ctx.range(fri);assert.equal(+new Date(r.from),+fri);
const friMorning=D(16,9);r=ctx.range(friMorning);assert.equal(+new Date(r.from),+D(16,17));
const sat=D(17,20);r=ctx.range(sat);assert.equal(+new Date(r.from),+sat);assert.equal(+new Date(r.to),+D(19));
const sun=D(18,10);r=ctx.range(sun);assert.equal(+new Date(r.to),+D(19));
assert(!ctx.offered(D(14,12))&&ctx.offered(D(15,12))&&ctx.offered(D(16,12))&&ctx.offered(D(17,12))&&ctx.offered(D(18,12))&&!ctx.offered(D(19,12)),'Reiter nur Do-So');
assert(ctx.match(ev('Fr-Abend',D(16,20),D(16,23)),'weekend',wed));
assert(!ctx.match(ev('Fr-Mittag',D(16,12),D(16,14)),'weekend',wed),'vor Freitag 17 Uhr nicht');
assert(ctx.match(ev('Sa',D(17,20),D(17,23)),'weekend',wed));
assert(ctx.match(ev('So',D(18,11),D(18,13)),'weekend',wed));
assert(!ctx.match(ev('Mo',D(19,11),D(19,13)),'weekend',wed),'Montag nicht');
assert(!ctx.match(ev('Messe',D(10),D(25),{allDay:true}),'weekend',wed)&&ctx.match(ev('Messe',D(10),D(25),{allDay:true}),'ongoing',wed),'Langläufer nur im Reiter Laufend');
assert.equal(ctx.hint(ev('Sa',D(17,20),D(17,23)),'weekend',wed),'Sa 20:00');

// Auffüllen: konkrete (auch laufende) vor Langläufern, keine Duplikate, nur Zukunft
const now=D(14,22,30); // Mittwoch spät
const pool=[
  ev('Lang1',D(1),D(30),{allDay:true,distanceKm:1}),
  ev('Lang2',D(2),D(31),{allDay:true,distanceKm:2}),
  ev('Morgen',D(15,19),D(15,21),{distanceKm:9}),
  ev('Donnerstag spät',D(15,23),D(16,1),{distanceKm:3}),
  ev('Laeuft',D(14,21),D(15,1),{distanceKm:8}),
  ev('Vorbei',D(14,10),D(14,12),{distanceKm:1}),
  ev('Samstag',D(17,20),D(17,23),{distanceKm:2}),
];
const taken=new Set([pool[0]]);
const fill=ctx.fill(pool,taken,3,now);
assert.equal(JSON.stringify(fill.map(x=>x.title)),JSON.stringify(['Laeuft','Morgen','Donnerstag spät']),'laufend zuerst, dann nach Start; Langläufer zuletzt');
assert(fill.every(x=>x._rpgFallback===true));
assert(!fill.some(x=>x.title==='Vorbei'),'Vergangenes nie');
const big=ctx.fill(pool,new Set(),10,now).map(x=>x.title);
assert.equal(JSON.stringify(big),JSON.stringify(['Laeuft','Morgen','Donnerstag spät','Samstag','Lang1','Lang2']),'Langläufer immer nach allen konkreten Terminen');
assert.equal(ctx.fb(fill[0],now),'Als Nächstes · läuft gerade');
assert.equal(ctx.fb(fill[1],now),'Als Nächstes · Morgen 19:00');
assert.equal(ctx.fb(pool.find(x=>x.title==='Samstag'),now),'Als Nächstes · Sa 17.10. 20:00');
assert.equal(ctx.fb(pool[0],now),'Als Nächstes · laufende Veranstaltung');

// Bestehende Regel: in jedem Fenster konkrete Treffer vor Langläufern
const today=D(14,12);
const items=[ev('Lang',D(1),D(30),{allDay:true,distanceKm:0.5}),ev('Konkret',D(14,20),D(14,22),{distanceKm:12})];
const sorted=items.slice().sort(ctx.cmp(items,'today',null,today));
assert.equal(sorted[0].title,'Konkret','Konkreter Termin vor Langläufer trotz größerer Entfernung');
// Quelltext-Kontrolle: Mindestzahl 4 und Reiterlogik vorhanden
assert(/visible\.length<4/.test(views)&&/homeEventFallbackFill\(pool/.test(views));
assert(/eventTabs\.length>1/.test(views)&&/Am Wochenende/.test(views));
console.log('PASS v353.11.2: Wochenende, Auffüllen auf 4, konkrete vor Langläufern, Hinweise');
assert(views.includes('_rpgRunning:true')&&views.indexOf('concrete.concat(running)')>0,'Laufende konkrete Termine vor Langläufern im Fenster');
console.log('PASS 11.3 laufend vor Langläufer (Quelltext)');
