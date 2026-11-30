<?php
// Standalone test for Places 1.10.208 (php RP_PLACES_V101208_OEFFNUNGSZEITEN_404_TEST.php). Extracts the real methods; WordPress functions are stubbed.
$src=file_get_contents(__DIR__.'/ruhrpott-guru-places.php');
if(!preg_match('/    private function seo_hours_readable_v101208\(.*?\n    \}\n/s',$src,$m)){fwrite(STDERR,"helper not found\n");exit(1);}
eval('class T{'.str_replace('private function','public function',$m[0]).'}');
$t=new T();$n=0;function ok($c,$msg){global $n;if(!$c){fwrite(STDERR,"FAIL: $msg\n");exit(1);}$n++;}
$cases=array(
 'Mo-Su,PH 11:30-22:30'=>'Mo-So,Feiertag 11:30-22:30',
 'Mo-Th 00:00-03:00,07:00-24:00; Fr 00:00-06:00,06:00-08:00; Sa 08:00-07:00; Su 07:00-24:00'=>'Mo-Do 00:00-03:00,07:00-24:00; Fr 00:00-06:00,06:00-08:00; Sa 08:00-07:00; So 07:00-24:00',
 'Tu-We 10:00-18:00; Th off'=>'Di-Mi 10:00-18:00; Do geschlossen',
 'closed "Bis auf Weiteres geschlossen."'=>'geschlossen "Bis auf Weiteres geschlossen."',
 'Mo-Fr 09:00-18:00; PH off'=>'Mo-Fr 09:00-18:00; Feiertag geschlossen',
 '24/7'=>'rund um die Uhr geöffnet',
 'Mo-Fr 18:00-02:00'=>'Mo-Fr 18:00-02:00',
 'Su "Sunday Special Thursday"'=>'So "Sunday Special Thursday"',
 ''=>'',
);
foreach($cases as $in=>$out)ok($t->seo_hours_readable_v101208($in)===$out,"hours: $in => ".$t->seo_hours_readable_v101208($in));
ok(strpos($src,'Nicht gefunden | RuhrpottGuru')===false,'old brand removed from 404 page');
ok(strpos($src,'<title>Seite nicht gefunden | PottFuchs</title>')!==false,'new 404 title');
ok(preg_match('/status_header\(404\);header\(\'X-Robots-Tag: noindex, follow\'/',$src)===1,'404 status and noindex kept');
ok(strpos($src,"Öffnungszeiten: '.\$hours.'.'")===false,'raw hours no longer in description');
echo "PASS 1.10.208 Öffnungszeiten + 404: $n checks\n";
