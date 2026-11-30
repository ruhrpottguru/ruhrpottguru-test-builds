<?php
// Standalone test for Places 1.10.207 (php RP_PLACES_V101207_WEITERE_ORTE_TEST.php). Extracts the real methods from the plugin file; WordPress functions are stubbed.
$src=file_get_contents(__DIR__.'/ruhrpott-guru-places.php');
foreach(array('place_near_v101207','place_near_html_v101207') as $fn){
  if(!preg_match('/    private function '.$fn.'\(.*?\n    \}\n/s',$src,$m)){fwrite(STDERR,"$fn not found\n");exit(1);}
  $code[$fn]=str_replace('private function','public function',$m[0]);
}
define('HOUR_IN_SECONDS',3600);define('ARRAY_A','ARRAY_A');
class WP_Post{public $ID=1;}
$GLOBALS['__t']=array();$GLOBALS['__rows']=array();$GLOBALS['__queries']=0;$GLOBALS['__pages']=array();
function get_transient($k){return $GLOBALS['__t'][$k]??false;}
function set_transient($k,$v,$e){$GLOBALS['__t'][$k]=$v;}
function apply_filters($n,$v){return $GLOBALS['__filter'][$n]??$v;}
function sanitize_key($k){return strtolower(preg_replace('/[^a-z0-9_\-]/i','',(string)$k));}
function sanitize_title($t){return trim(preg_replace('/[^a-z0-9]+/','-',strtolower((string)$t)),'-');}
function esc_url($u){return htmlspecialchars((string)$u);}
function esc_html($u){return htmlspecialchars((string)$u);}
function number_format_i18n($n,$d=0){return number_format($n,$d,',','.');}
function get_page_by_path($p){return $GLOBALS['__pages'][$p]??null;}
function get_permalink($p){return 'https://www.pottfuchs.de/'.$p->path.'/';}
class WPDBX{function prepare($q,...$a){return $q;}function get_results($q,$t=null){$GLOBALS['__queries']++;return $GLOBALS['__rows'];}}
$wpdb=new WPDBX();
eval('class T{public function table($n){return "t_$n";} public $public=array(); public $thin=array();
 public function seo_public_place_category_v101096($r){return $this->public[(int)$r["id"]]??"";}
 public function place_is_thin_v101202($r){return !empty($this->thin[(int)$r["id"]]);}
 public function seo_place_url_v101096($id,$n,$c){return "https://www.pottfuchs.de/ort/$id/".sanitize_title($c)."/".sanitize_title($n)."/";}
 '.$code['place_near_v101207'].$code['place_near_html_v101207'].'}');
$t=new T();$n=0;function ok($c,$m){global $n;if(!$c){fwrite(STDERR,"FAIL: $m\n");exit(1);}$n++;}
$row=array('id'=>100,'municipality_slug'=>'bochum','primary_category'=>'food','lat'=>51.48,'lng'=>7.21);
$mk=function($id,$name,$dist)use(&$mk){return array('id'=>$id,'name'=>$name,'city'=>'Bochum','street'=>'Weg','house_number'=>(string)$id,'dist'=>$dist);};
$GLOBALS['__rows']=array();
for($i=1;$i<=12;$i++)$GLOBALS['__rows'][]=$mk(200+$i,"Lokal $i",$i*0.1);
foreach($GLOBALS['__rows'] as $r)$t->public[$r['id']]='food';
$t->public[203]='';           // not public
$t->thin[205]=true;            // thin
$t->public[207]='highlights';  // other category
$l=$t->place_near_v101207($row,'food');
$names=array_map(function($x){return $x['name'];},$l);
ok(count($l)===8,'max 8 links');
ok(!in_array('Lokal 3',$names)&&!in_array('Lokal 5',$names)&&!in_array('Lokal 7',$names),'non-public, thin and other-category places are excluded');
ok($names[0]==='Lokal 1','order by distance kept');
ok(strpos($l[0]['url'],'/ort/201/bochum/lokal-1/')!==false,'canonical-style url');
$q=$GLOBALS['__queries'];$t->place_near_v101207($row,'food');ok($GLOBALS['__queries']===$q,'second call uses cache');
ok($t->place_near_v101207(array('id'=>1,'municipality_slug'=>'x','primary_category'=>'buedchen','lat'=>1,'lng'=>1),'buedchen')===array(),'Buedchen untouched (own block)');
ok($t->place_near_v101207(array('id'=>2,'municipality_slug'=>'','primary_category'=>'food','lat'=>1,'lng'=>1),'food')===array(),'no city -> nothing');
ok($t->place_near_v101207(array('id'=>3,'municipality_slug'=>'x','primary_category'=>'food','lat'=>null,'lng'=>null),'food')===array(),'no coordinates -> nothing');
$p=new WP_Post();$p->path='stadt/bochum/restaurants';$GLOBALS['__pages']['stadt/bochum/restaurants']=$p;
$h=$t->place_near_html_v101207($row,'food','Bochum');
ok(strpos($h,'<h2>Weitere Orte in Bochum</h2>')!==false,'heading');
ok(substr_count($h,'<li><a href=')===8,'8 list links');
ok(strpos($h,'href="https://www.pottfuchs.de/stadt/bochum/restaurants/">Restaurants &amp; Food in Bochum')!==false,'category page link');
ok(strpos($h,'ca. 100 m entfernt')!==false,'distance text');
$GLOBALS['__filter']['rg_place_near_ssr']=false;ok($t->place_near_html_v101207($row,'food','Bochum')==='','kill switch');
unset($GLOBALS['__filter']);
ok($t->place_near_html_v101207($row,'buedchen','Bochum')==='','Buedchen: no generic block');
$GLOBALS['__t']=array();$GLOBALS['__rows']=array();
$h=$t->place_near_html_v101207(array('id'=>9,'municipality_slug'=>'bochum','primary_category'=>'culture','lat'=>1,'lng'=>1),'culture','Bochum');
ok(strpos($h,'rpgx-ssr-near')===false,'no neighbours -> no empty list');
echo "PASS 1.10.207 Weitere Orte: $n checks\n";
