<?php
define('ABSPATH','/x/');
function plugin_dir_path($f){return __DIR__.'/../source/';}
function register_activation_hook(){} function add_action(){}
function sanitize_title($s){return strtolower(preg_replace('/[^a-z0-9]+/i','-',trim($s)));}
function sanitize_text_field($s){return trim(strip_tags($s));}
function sanitize_key($s){return strtolower(preg_replace('/[^a-z0-9_\-]/i','',$s));}
function get_option(){return '1';}
require '' . __DIR__ . '/../source/pottfuchs-parken.php';
$fail=0; function ok($c,$m){global $fail; echo ($c?'OK   ':'FAIL ').$m."\n"; if(!$c)$fail++;}
$data=json_decode(file_get_contents(__DIR__.'/../source/data/essen.json'),true);
$err=''; $n=pf_parken_normalize($data,$err);
ok($n!==null,'Essen-Datei gueltig'); ok($n['total']===566,'566 Zeilen (ist '.$n['total'].')'); ok($n['skipped']===0,'0 uebersprungen');
ok(array_keys($n['groups'])===array('essen') && $n['groups']['essen']['city']==='Essen','Stadt/Kuerzel');
$g=array_filter($n['groups']['essen']['rows'],fn($r)=>$r['kind']==='garage'); ok(count($g)===64,'64 Parkhaeuser');
// Fehlerfaelle
ok(pf_parken_normalize(array(),$e)===null,'leer abgelehnt');
ok(pf_parken_normalize(array('city'=>'X','municipality_slug'=>'','items'=>array(array())),$e)===null,'ohne Kuerzel abgelehnt');
$bad=array('city'=>'Essen','municipality_slug'=>'essen','items'=>array(
 array('t'=>'x','i'=>1,'k'=>'garage','la'=>51.4,'lo'=>7.0),
 array('t'=>'w','i'=>2,'k'=>'garage','la'=>10.0,'lo'=>7.0),
 array('t'=>'w','i'=>3,'k'=>'surface','la'=>51.4,'lo'=>7.0,'n'=>'<b>Test</b>','c'=>'5000000'),
 array('t'=>'w','i'=>3,'k'=>'surface','la'=>51.4,'lo'=>7.0),
));
$r=pf_parken_normalize($bad,$e);
ok($r['total']===1 && $r['skipped']===3,'ungueltige/doppelte uebersprungen');
ok($r['groups']['essen']['rows'][0]['name']==='Test' && $r['groups']['essen']['rows'][0]['cap']===null,'Name bereinigt, unplausible Kapazitaet verworfen');
// Format 2: mehrere Staedte
$m=array('cities'=>array('essen'=>'Essen','muelheim-an-der-ruhr'=>'Mülheim an der Ruhr'),'items'=>array(
 array('t'=>'w','i'=>10,'k'=>'garage','la'=>51.45,'lo'=>7.01,'m'=>'essen'),
 array('t'=>'w','i'=>11,'k'=>'surface','la'=>51.43,'lo'=>6.88,'m'=>'muelheim-an-der-ruhr'),
 array('t'=>'w','i'=>12,'k'=>'surface','la'=>51.40,'lo'=>6.90,'m'=>'unbekannt'),
 array('t'=>'w','i'=>13,'k'=>'surface','la'=>51.40,'lo'=>6.90),
));
$r2=pf_parken_normalize($m,$e);
ok($r2['total']===2 && count($r2['groups'])===2 && $r2['skipped']===2,'Format 2: zwei Staedte, unbekanntes/fehlendes Kuerzel uebersprungen');
ok($r2['groups']['muelheim-an-der-ruhr']['city']==='Mülheim an der Ruhr','Format 2: Stadtname');
// Rangfolge: Hbf Essen
$rows=[]; $i=1; foreach($data['items'] as $it){ $rows[]=array('id'=>$i++,'kind'=>$it['k'],'name'=>$it['n'],'lat'=>$it['la'],'lng'=>$it['lo'],'capacity'=>$it['c']); }
$res=pf_parken_rank($rows,51.4513,7.0143,800,3);
ok(count($res)===3,'3 Treffer am Hbf'); foreach($res as $x) echo '   ',$x['kind'],' ',$x['name'],' ',$x['distance_m'],"m\n";
ok($res[0]['kind']==='garage','Parkhaus zuerst');
ok(pf_parken_rank($rows,51.4513,7.0143,800,3)===$res,'stabil');
ok(count(pf_parken_rank($rows,52.5,13.4,800,3))===0,'weit weg: leer');
ok(abs(pf_parken_haversine_m(51.4513,7.0143,51.4513,7.0143))<0.001,'Distanz 0');
$d=pf_parken_haversine_m(51.0,7.0,51.0,7.01); ok($d>690&&$d<710,'Distanz ~700 m ('.round($d).')');
echo $fail?"\nFEHLER $fail\n":"\nalle Tests bestanden\n";
exit($fail?1:0);
