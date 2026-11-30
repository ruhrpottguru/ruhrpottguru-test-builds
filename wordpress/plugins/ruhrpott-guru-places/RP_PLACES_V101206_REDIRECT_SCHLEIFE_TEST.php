<?php
// Standalone test for Places 1.10.206 (php RP_PLACES_V101206_REDIRECT_SCHLEIFE_TEST.php)
// Extracts the real helper from the plugin file. sanitize_title() is emulated as WordPress does it:
// non-ASCII characters stay in the slug as lowercase percent-encoded UTF-8 octets.
$src=file_get_contents(__DIR__.'/ruhrpott-guru-places.php');
if(!preg_match('/private function seo_same_path_v101206\(\$path,\$expected\) \{.*?\n    \}/s',$src,$m)){fwrite(STDERR,"helper not found\n");exit(1);}
eval('class T{'.str_replace('private function','public function',$m[0]).'}');
$t=new T();$n=0;
function ok($c,$msg){global $n;if(!$c){fwrite(STDERR,"FAIL: $msg\n");exit(1);}$n++;}
function slug($s){$s=mb_strtolower($s,'UTF-8');$out='';foreach(preg_split('//u',$s,-1,PREG_SPLIT_NO_EMPTY) as $ch){if(preg_match('/^[a-z0-9]$/',$ch))$out.=$ch;elseif($ch===' '||$ch==='-'||$ch==='·'&&false)$out.='-';else $out.=strtolower(rawurlencode($ch));}return trim(preg_replace('/-+/','-',$out),'-');}
$cases=[
 ['ort/9313/schwelm/', 'Caffe³'],
 ['ort/6192/kamen/', 'Methler⁴'],
 ['ort/21477/bochum/', 'Anaʼs Kiosk'],
 ['ort/20463/hattingen/', 'Bella³Caffe'],
 ['ort/21450/bochum/', 'Diloʼs gelbes Büdchen'],
 ['ort/13639/bochum/', 'Crispyʼs'],
 ['ort/13550/bochum/', 'Kanˈtiːnə'],
 ['ort/7481/muelheim-an-der-ruhr/', 'Pan 富鑫馆'],
 ['veranstaltung/17059/castrop-rauxel/', 'Die Geister die Uschmann rief · Schauerlesung'],
 ['ort/1/essen/', 'Normales Cafe'],
];
foreach($cases as [$prefix,$title]){
  $expected=$prefix.slug($title);                 // from canonical URL path (encoded)
  $requestUri='/'.$expected.'/';                  // what Google requests after the redirect
  $path=trim(rawurldecode(parse_url('https://x.invalid'.$requestUri,PHP_URL_PATH)),'/'); // seo_request_path_v101096
  $requestRaw='/'.$prefix.rawurlencode(rawurldecode(slug($title))).'/'; // uppercase percent-encoding as browsers send it
  $path2=trim(rawurldecode(parse_url('https://x.invalid'.$requestRaw,PHP_URL_PATH)),'/');
  $old=($path!==$expected);                       // old comparison
  ok($t->seo_same_path_v101206($path,$expected),"no redirect for $title (lowercase)");
  ok($t->seo_same_path_v101206($path2,$expected),"no redirect for $title (uppercase percent-encoding)");
  if(preg_match('/%/',$expected))ok($old,"old code would loop for $title");
}
ok(!$t->seo_same_path_v101206('ort/9313/schwelm/falsch','ort/9313/schwelm/caffe%c2%b3'),'wrong slug still redirects');
ok(!$t->seo_same_path_v101206('ort/9313/andere-stadt/caffe³','ort/9313/schwelm/caffe%c2%b3'),'wrong city still redirects');
ok($t->seo_same_path_v101206('ort/1/essen/normales-cafe','ort/1/essen/normales-cafe'),'plain slug unchanged');
echo "PASS 1.10.206 redirect loop: $n checks\n";
