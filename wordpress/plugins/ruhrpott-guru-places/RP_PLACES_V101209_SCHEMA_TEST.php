<?php
// Standalone test for Places 1.10.209/1.10.210 (php RP_PLACES_V101209_SCHEMA_TEST.php). Extracts the real methods; no WordPress needed.
$src = file_get_contents(__DIR__."/ruhrpott-guru-places.php");
$out = '';
foreach (array('seo_place_schema_type_v101209','seo_hours_schema_v101209','seo_phone_schema_v101209') as $fn) {
    if (!preg_match('/    private function '.$fn.'\(.*?\n    }\n/s', $src, $m)) { fwrite(STDERR, "Funktion fehlt: $fn\n"); exit(2); }
    $out .= $m[0];
}
eval('class T {'.str_replace('private function','public function',$out).'}');
$t = new T(); $ok = 0; $fail = 0;
function chk($name,$got,$want){global $ok,$fail;if($got===$want){$ok++;}else{$fail++;echo "FEHLER $name: ".json_encode($got)." erwartet ".json_encode($want)."\n";}}
$ty=function($tags,$cat='x')use($t){return $t->seo_place_schema_type_v101209(array(),$tags,$cat);};
chk('restaurant',$ty(array('amenity'=>'restaurant'),'food'),'Restaurant');
chk('cafe',$ty(array('amenity'=>'cafe'),'food'),'CafeOrCoffeeShop');
chk('bar',$ty(array('amenity'=>'bar'),'food'),'BarOrPub');
chk('pub',$ty(array('amenity'=>'pub'),'food'),'BarOrPub');
chk('fastfood',$ty(array('amenity'=>'fast_food'),'food'),'FastFoodRestaurant');
chk('food ohne tag',$ty(array(),'food'),'FoodEstablishment');
chk('museum',$ty(array('tourism'=>'museum'),'culture'),'Museum');
chk('zoo',$ty(array('tourism'=>'zoo'),'highlights'),'Zoo');
chk('theatre',$ty(array('amenity'=>'theatre'),'culture'),'PerformingArtsTheater');
chk('cinema',$ty(array('amenity'=>'cinema'),'culture'),'MovieTheater');
chk('gallery',$ty(array('tourism'=>'gallery'),'culture'),'ArtGallery');
chk('themepark',$ty(array('tourism'=>'theme_park'),'activities'),'AmusementPark');
chk('stadium',$ty(array('leisure'=>'stadium'),'activities'),'StadiumOrArena');
chk('pool',$ty(array('leisure'=>'swimming_pool'),'activities'),'PublicSwimmingPool');
chk('sport swimming',$ty(array('sport'=>'swimming;fitness'),'activities'),'PublicSwimmingPool');
chk('bowling',$ty(array('leisure'=>'bowling_alley'),'activities'),'BowlingAlley');
chk('viewpoint',$ty(array('tourism'=>'viewpoint'),'highlights'),'TouristAttraction');
chk('denkmal',$ty(array('historic'=>'memorial'),'highlights'),'LandmarksOrHistoricalBuildings');
chk('buedchen',$ty(array(),'buedchen'),'Store');
chk('unbekannt',$ty(array('shop'=>'foo'),'activities'),'Place');
chk('kein array',$t->seo_place_schema_type_v101209(array(),null,'activities'),'Place');
chk('gross/klein',$ty(array('amenity'=>' Restaurant '),'food'),'Restaurant');
$h=function($x)use($t){return $t->seo_hours_schema_v101209($x);};
chk('leer',$h(''),array());
chk('einfach',$h('Mo-Fr 09:00-18:00'),array(array('@type'=>'OpeningHoursSpecification','dayOfWeek'=>array('Monday','Tuesday','Wednesday','Thursday','Friday'),'opens'=>'09:00','closes'=>'18:00')));
chk('zwei teile',count($h('Mo-Fr 09:00-18:00; Sa 10:00-14:00')),2);
chk('sa einzel',$h('Sa 10:00-14:00')[0]['dayOfWeek'],'Saturday');
chk('mittagspause',count($h('Mo-Fr 09:00-12:00,14:00-18:00')),2);
chk('mittagspause tage',$h('Mo-Fr 09:00-12:00,14:00-18:00')[1]['opens'],'14:00');
chk('liste',$h('Mo,We,Fr 10:00-12:00')[0]['dayOfWeek'],array('Monday','Wednesday','Friday'));
chk('24/7',$h('24/7')[0]['closes'],'24:00');
chk('24:00',$h('Mo-Su 00:00-24:00')[0]['dayOfWeek'][6],'Sunday');
chk('PH off',$h('Mo-Fr 09:00-18:00; PH off'),array());
chk('off',$h('off'),array());
chk('closed',$h('closed'),array());
chk('kommentar',$h('Mo-Fr 09:00-18:00 "nach Vereinbarung"'),array());
chk('monat',$h('Jan-Mar Mo-Fr 09:00-18:00'),array());
chk('sunrise',$h('Mo-Su sunrise-sunset'),array());
chk('rueckwaerts',$h('Fr-Mo 09:00-18:00'),array());
chk('ende vor start',$h('Mo 18:00-09:00'),array());
chk('unsinnige zeit',$h('Mo 25:00-26:00'),array());
chk('tage ohne zeit',$h('Mo-Fr'),array());
chk('ein kaputter teil macht alles leer',$h('Mo-Fr 09:00-18:00; Sa nach Absprache'),array());
chk('leerzeichen',count($h(' Mo-Fr 09:00-18:00 ;  Sa 10:00-14:00 ')),2);
chk('Mo-Fr 7:00',$h('Mo-Fr 7:00-18:00'),array());
$p=function($x)use($t){return $t->seo_phone_schema_v101209($x);};
chk('tel normal',$p('+49 281 12345'),'+49 281 12345');
chk('tel mehrere',$p('+49 281 12345; +49 281 99999'),'+49 281 12345');
chk('tel komma',$p('0281 12345, 0281 99999'),'0281 12345');
chk('tel kurz',$p('123'),'');
chk('tel text',$p('nach Absprache'),'');
chk('tel leer',$p(''),'');
chk('tel injection',$p('+49 281 12345<script>'),'');
chk('tel klammern',$p('(0281) 12345-0'),'(0281) 12345-0');

// 1.10.210: deutsche Kuerzel und Ruhetage
$de=$h('Mo 08:00-22:00; Di 08:00-22:00; Mi 08:00-22:00; Do 08:00-22:00; Fr 08:00-23:00; Sa 09:30-23:00; So 09:30-22:00');
chk('deutsch 7 specs',count($de),7);
chk('deutsch Di',$de[1]['dayOfWeek'],'Tuesday');
chk('deutsch Do',$de[3]['dayOfWeek'],'Thursday');
chk('deutsch So',$de[6]['dayOfWeek'],'Sunday');
chk('deutsch So zeit',$de[6]['opens'].'-'.$de[6]['closes'],'09:30-22:00');
chk('deutsch Bereich',$h('Mo-Do 09:00-17:00')[0]['dayOfWeek'],array('Monday','Tuesday','Wednesday','Thursday'));
chk('su off',count($h('Mo-Fr 08:00-18:00; Sa 08:00-13:30; Su off')),2);
chk('su off tage',$h('Mo-Fr 08:00-18:00; Sa 08:00-13:30; Su off')[1]['dayOfWeek'],'Saturday');
chk('so geschlossen',count($h('Mo-Fr 08:00-18:00; So geschlossen')),1);
chk('nur ruhetag',$h('Su off'),array());
chk('PH off bleibt leer',$h('Mo-Fr 09:00-18:00; PH off'),array());
chk('Feiertag bleibt leer',$h('Mo-Fr 09:00-18:00; Feiertag geschlossen'),array());
chk('Text mit Do im Wort',$h('Donnerstag 09:00-17:00'),array());
echo "Ergebnis: $ok bestanden, $fail fehlgeschlagen\n";
exit($fail?1:0);
