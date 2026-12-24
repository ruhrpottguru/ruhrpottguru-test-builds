<?php
// Test: Terminangabe in deutscher Zeit, ohne erfundene Uhrzeit.
function wp_date($f,$ts,$tz){ return (new DateTimeImmutable('@'.$ts))->setTimezone($tz)->format(str_replace('F','m',$f)); }
$src=file_get_contents(__DIR__.'/ruhrpott-guru-places.php');
$a=strpos($src,'private function event_when_berlin_v101192(');$b=strpos($src,'private function event_visitor_datetime_iso(');
eval('class T { public '.substr($src,$a+8,$b-$a-8).'}');
$cases=array(
 array('2026-12-29 13:00:00',array(),'29. 12 2026 · 14:00'),
 array('2026-07-01 09:00:00',array(),'1. 07 2026 · 11:00'),
 array('2026-10-24 09:00:00',array(),'24. 10 2026 · 11:00'),
 array('2026-10-25 10:00:00',array(),'25. 10 2026 · 11:00'),
 array('2026-12-25 23:00:00',array(),'26. 12 2026'),
 array('2026-12-26 00:00:00',array('all_day'=>1),'26. 12 2026'),
 array('2026-12-25 23:00:00',array('all_day'=>1),'26. 12 2026'),
 array('2026-12-26 00:00:00',array(),'26. 12 2026 · 01:00'),
 array('2026-12-29 14:00:00',array('_rpg_visitor_timezone'=>'Europe/Berlin'),'29. 12 2026 · 14:00'),
 array('',array(),''),
);
$t=new T();$f=0;
foreach($cases as $c){$r=$t->event_when_berlin_v101192($c[0],$c[1]);if($r!==$c[2]){$f++;echo "FEHLER {$c[0]}: $r != {$c[2]}\n";}}
echo count($cases)." Faelle, $f Fehler\n";exit($f?1:0);
