<?php
define('ABSPATH','/x/');
function plugin_dir_path($f){return __DIR__.'/pottfuchs-parken/';}
function register_activation_hook(){} function add_action($n=null,$cb=null){$GLOBALS['__a'][$n]=$cb;}
$GLOBALS['__f']=array();
function add_filter($n,$cb,$p=10,$a=1){$GLOBALS['__f'][$n]=$cb;}
function apply_filters($n,$v){ if(isset($GLOBALS['__flt'][$n])) return $GLOBALS['__flt'][$n]; return $v; }
function esc_html($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function esc_url($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function number_format_i18n($n,$d=0){return number_format($n,$d,',','.');}
$GLOBALS['__tr']=array(); $GLOBALS['__flt']=array();
function get_transient($k){return $GLOBALS['__tr'][$k]??false;}
function set_transient($k,$v,$t){$GLOBALS['__tr'][$k]=$v;}
function sanitize_title($s){return strtolower(preg_replace('/[^a-z0-9]+/i','-',trim($s)));}
function sanitize_text_field($s){return trim(strip_tags($s));}
function sanitize_key($s){return strtolower(preg_replace('/[^a-z0-9_\-]/i','',$s));}
function get_option(){return '1';}
require '/home/claude/build/pottfuchs-parken/pottfuchs-parken.php';
$fail=0; function ok($c,$m){global $fail; echo ($c?'OK   ':'FAIL ').$m."\n"; if(!$c)$fail++;}
$data=json_decode(file_get_contents(__DIR__.'/pottfuchs-parken/data/essen.json'),true);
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
ok($res[0]['distance_m']<=$res[1]['distance_m'] && $res[1]['distance_m']<=$res[2]['distance_m'],'reine Entfernungssortierung');
ok(pf_parken_rank($rows,51.4513,7.0143,800,3)===$res,'stabil');
ok(count(pf_parken_rank($rows,52.5,13.4,800,3))===0,'weit weg: leer');
ok(abs(pf_parken_haversine_m(51.4513,7.0143,51.4513,7.0143))<0.001,'Distanz 0');
$d=pf_parken_haversine_m(51.0,7.0,51.0,7.01); ok($d>690&&$d<710,'Distanz ~700 m ('.round($d).')');
// Sortierung: Flaeche darf vor Parkhaus stehen, wenn naeher
$mix=array(
 array('id'=>1,'kind'=>'garage','name'=>'G','lat'=>51.0050,'lng'=>7.0,'capacity'=>null),
 array('id'=>2,'kind'=>'surface','name'=>'','lat'=>51.0010,'lng'=>7.0,'capacity'=>null),
 array('id'=>3,'kind'=>'garage','name'=>'','lat'=>51.1,'lng'=>7.0,'capacity'=>null),
);
$mr=pf_parken_rank($mix,51.0,7.0,800,3);
ok(count($mr)===2 && $mr[0]['kind']==='surface' && $mr[1]['kind']==='garage','Flaeche vor Parkhaus, wenn naeher; ausserhalb Radius raus');
// HTML
ok(pf_parken_block_html(array())==='','leer: kein Block');
$h=pf_parken_block_html($mr);
ok(strpos($h,'Parken in der N')!==false && strpos($h,'OpenStreetMap')!==false,'Ueberschrift und OSM-Hinweis');
ok(strpos($h,'<li>Parkplatz ·')!==false,'Ersatztext Parkplatz ohne Namen');
ok(strpos($h,'<li>G · Parkhaus/Tiefgarage')!==false,'Name + Typ');
ok(strpos($h,'query=51.001%2C7')!==false,'Routenlink mit Koordinaten');
ok(strpos($h,'ca. 110 m')!==false,'Entfernung gerundet (110 m)');
ok(strpos($h,'Preis')!==false && strpos($h,'nicht angegeben')!==false,'Hinweis: keine Preise/Zeiten');
ok(isset($GLOBALS['__f']['rg_place_extra_html_v101213']),'Filter registriert');
ok(pf_parken_format_distance(1250)==='ca. 1,3 km' || pf_parken_format_distance(1250)==='ca. 1,2 km','km-Format');
ok(pf_parken_format_distance(4)==='ca. 10 m','Mindestens 10 m');
// Filter-Funktion: Kill-Schalter, ohne Koordinaten
$GLOBALS['__flt']['pf_parken_ssr']=false;
ok(pf_parken_ssr_filter('X',array('id'=>1,'lat'=>51,'lng'=>7),'food','Essen')==='X','Kill-Schalter: unveraendert');
$GLOBALS['__flt']=array();
ok(pf_parken_ssr_filter('X',array('id'=>1,'lat'=>null,'lng'=>null),'food','Essen')==='X','ohne Koordinaten: unveraendert');
ok(pf_parken_ssr_filter('X','kaputt','food','Essen')==='X','kein Array: unveraendert');
ok(isset($GLOBALS['__a']['rest_api_init']),'REST-Route registriert (rest_api_init)');
$GLOBALS['__tr']['pf_parken_rest_v1_'.md5('51.4513,7.0143')]=array(array('kind'=>'garage','name'=>'X','lat'=>51.45,'lng'=>7.01,'distance_m'=>50));
$ri=pf_parken_rest_items(51.45131,7.01429);
ok(is_array($ri)&&$ri[0]['name']==='X','REST: Rundung auf 4 Stellen trifft Zwischenspeicher');
ok(!isset($ri[0]['capacity']),'REST: keine Platzzahl ausgegeben');
// Events: eigener Zwischenspeicher-Schluessel (keine Verwechslung mit Orts-ID)
$GLOBALS['__tr']['pf_parken_blk_v1_e77']='<p>EVENT</p>'; $GLOBALS['__tr']['pf_parken_blk_v1_p77']='<p>ORT</p>';
ok(pf_parken_ssr_filter('',array('id'=>77,'lat'=>51.4,'lng'=>7.0),'events','Essen')==='<p>EVENT</p>','Event nutzt e-Schluessel');
ok(pf_parken_ssr_filter('',array('id'=>77,'lat'=>51.4,'lng'=>7.0),'food','Essen')==='<p>ORT</p>','Ort nutzt p-Schluessel');
echo $fail?"\nFEHLER $fail\n":"\nalle Tests bestanden\n";
exit($fail?1:0);
