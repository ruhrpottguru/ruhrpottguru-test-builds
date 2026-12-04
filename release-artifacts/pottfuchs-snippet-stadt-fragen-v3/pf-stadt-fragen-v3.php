/* PottFuchs Stadtseiten: Fragen und Antworten v3 (01.12.2026)
   v3: handverlesene Ortsnamen fuer die zehn groessten Staedte (Sehenswuerdigkeiten, Kultur, Freizeit). Jeder Name wird gegen die Datenbank geprueft
   (aktiv, richtige Stadt und Kategorie); fehlt er oder bleiben weniger als 2, gilt die bisherige automatische Auswahl. Alle anderen Staedte unveraendert.
   v2 (30.11.2026)
   v2: korrigiert zusaetzlich den Kachelblock "Die naechsten Veranstaltungen in {Stadt}" (aus Snippet #4396): laufende Langzeit-Termine
   (laenger als 3 Tage, schon gestartet) stehen hinten und zeigen "laeuft bis TT.MM.JJJJ" statt des alten Startdatums.
   Fehlen kurze Termine, werden die Plaetze mit Langzeit-Terminen aufgefuellt (der Block verschwindet nie). Snippet #4396 bleibt unveraendert.
   Haengt an jede der 53 Stadtseiten (Kinder von Seite 3355) einen sichtbaren Block "Haeufige Fragen zu {Stadt}" an,
   plus passendes FAQPage-Schema. Jede Antwort wird aus vorhandenen Daten gebaut (Tabellen rg_places und rg_events).
   Gibt es zu einer Frage keine Daten, entfaellt die Frage. Gibt es weniger als zwei Fragen, erscheint nichts.
   Nur lesende Datenbankabfragen, Zwischenspeicher (3 Std.), kein REST, kein Cron, keine Aenderung von Seiteninhalten.
   Laufende Langzeit-Ausstellungen (laenger als 3 Tage) zaehlen nicht als "naechste Termine".
   Zum Abschalten: Snippet deaktivieren. */

if (!function_exists('pf_stfrag_render')) {

    function pf_stfrag_blocked($name) {
        $n = preg_replace('/[^a-z0-9]/', '', strtolower(remove_accents((string) $name)));
        foreach (array('mcdonalds', 'burgerking', 'kfc', 'kentuckyfriedchicken', 'subway', 'dominos', 'pizzahut') as $b) {
            if (strpos($n, $b) === 0) return true;
        }
        return false;
    }

    function pf_stfrag_lower($s) {
        return function_exists('mb_strtolower') ? mb_strtolower((string) $s) : strtolower((string) $s);
    }


    // Handverlesene Namen (Datenbankname => Anzeigename; Anzeigename leer = unveraendert). Reihenfolge = Anzeigereihenfolge.
    function pf_stfrag_hand() {
        return array(
            'Bochum' => array(
                'highlights' => array('Tierpark und Fossilium Bochum' => '', 'Haus Laer' => ''),
                'culture' => array('Deutsches Bergbau-Museum' => '', 'Zeiss Planetarium Bochum' => '', 'Kunstmuseum Bochum' => ''),
                'activities' => array('Hallenbad Querenburg' => '', 'Boda Borg' => '', 'Bochumer Bowling Treff' => ''),
            ),
            'Dortmund' => array(
                'highlights' => array('Zoo Dortmund' => '', 'Sankt Reinoldi-Kirche' => '', 'Petrikirche' => ''),
                'culture' => array('Deutsches Fußballmuseum' => '', 'DASA Arbeitswelt Ausstellung' => '', 'LWL-Industriemuseum Zeche Zollern' => ''),
                'activities' => array('Freibad Froschloch' => '', 'Galopprennbahn Dortmund' => '', 'Südbad' => ''),
            ),
            'Duisburg' => array(
                'highlights' => array('Zoo Duisburg' => '', 'Salvatorkirche' => '', 'Botanischer Garten' => ''),
                'culture' => array('Museum Küppersmühle für moderne Kunst (MKM)' => '', 'Wilhelm Lehmbruck Museum' => '', 'Museum der Deutschen Binnenschifffahrt' => ''),
                'activities' => array('Niederrhein-Therme' => '', 'Adventure Minigolf Duisburg' => ''),
            ),
            'Essen' => array(
                'highlights' => array('Zeche Zollverein' => '', 'Schönebecker Schlucht' => '', 'Untere Kettwiger Ruhraue' => ''),
                'culture' => array('Philharmonie/ Saalbau' => 'Philharmonie Essen', 'Colosseum Theater' => ''),
                'activities' => array('Miniaturgolf am Stadtwald' => '', 'Stuntwerk Essen' => ''),
            ),
            'Gelsenkirchen' => array(
                'highlights' => array('ZOOM Erlebniswelt Gelsenkirchen' => '', 'Nordsternpark (GmbH)' => 'Nordsternpark', 'Wasserburg Lüttinghof' => ''),
                'culture' => array('Musiktheater im Revier' => '', 'Kunstmuseum Gelsenkirchen' => '', 'Schalke-Museum' => ''),
                'activities' => array('VELTINS-Arena' => '', 'Neoliet Boulderbar' => '', 'Stölting Marina' => ''),
            ),
            'Hagen' => array(
                'highlights' => array('Schloss Hohenlimburg' => '', 'LWL-Freilichtmuseum Hagen' => ''),
                'culture' => array('Emil Schumacher Museum' => '', 'Osthaus Museum Hagen Hohenhof' => '', 'Kulturzentrum Pelmke' => ''),
                'activities' => array('Freibad Südufer Hengstey' => '', 'Peakz Padel Hagen' => ''),
            ),
            'Hamm' => array(
                'highlights' => array('Maximilianpark' => '', 'Tierpark Hamm' => ''),
                'culture' => array('Gustav-Lübcke-Museum' => '', 'Waldbühne Heessen' => ''),
                'activities' => array('Maximare' => '', 'MaxiStrike GmbH & Co. KG' => 'MaxiStrike'),
            ),
            'Herne' => array(
                'highlights' => array('Cranger Kirmes' => '', 'Resser Wäldchen' => ''),
                'culture' => array('Flottmannhallen' => '', 'LWL-Museum für Archäologie und Kultur' => ''),
                'activities' => array('LAGO – Die Therme' => '', 'Blaze Lasertag Herne' => ''),
            ),
            'Mülheim an der Ruhr' => array(
                'highlights' => array('Schloss Broich' => '', 'Kloster Saarn' => '', 'Witthausbusch' => ''),
                'culture' => array('Kunstmuseum Mülheim' => '', 'Camera Obscura' => '', 'Haus Ruhrnatur (Naturkundemuseum)' => 'Haus Ruhrnatur'),
                'activities' => array('Naturbad Styrum' => '', 'Neoliet Kletterhalle' => ''),
            ),
            'Oberhausen' => array(
                'highlights' => array('LEGOLAND Discovery Centre' => '', 'Karls Erlebnis-Dorf' => '', 'Sterkrader Wald' => ''),
                'culture' => array('Gasometer Oberhausen' => '', 'Ludwiggalerie Schloss Oberhausen' => '', 'Theater Oberhausen' => ''),
                'activities' => array('Aquapark Oberhausen' => '', 'Klettergarten Tree2Tree' => '', 'Topgolf' => ''),
            ),
        );
    }

    function pf_stfrag_hand_names($city, $cat) {
        global $wpdb;
        $all = pf_stfrag_hand();
        if (!isset($all[$city][$cat])) return array();
        $t = $wpdb->prefix . 'rg_places';
        $out = array();
        foreach ($all[$city][$cat] as $db => $show) {
            $ok = $wpdb->get_var($wpdb->prepare(
                "SELECT id FROM {$t} WHERE active = 1 AND lifecycle_status = 'active' AND city = %s AND primary_category = %s AND name = %s LIMIT 1",
                $city, $cat, $db
            ));
            if ($ok) $out[] = ($show !== '' ? $show : $db);
        }
        return count($out) >= 2 ? $out : array();
    }

    // Anzahl und bis zu 3 Namen (nach quality_score) einer Kategorie in einer Stadt.
    function pf_stfrag_places($city, $cat) {
        global $wpdb;
        $t = $wpdb->prefix . 'rg_places';
        $n = (int) $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$t} WHERE active = 1 AND lifecycle_status = 'active' AND city = %s AND primary_category = %s AND name <> ''",
            $city, $cat
        ));
        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT id, name FROM {$t}
             WHERE active = 1 AND lifecycle_status = 'active' AND city = %s AND primary_category = %s AND name <> ''
             ORDER BY quality_score DESC, id ASC LIMIT 40",
            $city, $cat
        ));
        $hand = pf_stfrag_hand_names($city, $cat);
        if ($hand) return array('n' => $n, 'names' => $hand);
        $names = array();
        $seen = array();
        foreach ((array) $rows as $r) {
            $name = trim((string) $r->name);
            $k = pf_stfrag_lower($name);
            if ($name === '' || strlen($name) > 80 || isset($seen[$k]) || pf_stfrag_blocked($name)) continue;
            $seen[$k] = true;
            $names[] = $name;
            if (count($names) >= 3) break;
        }
        return array('n' => $n, 'names' => $names);
    }

    // Bis zu 3 kommende Termine (naechste 30 Tage, hoechstens 3 Tage lang, jeder Titel nur einmal).
    function pf_stfrag_events($city) {
        global $wpdb;
        $t = $wpdb->prefix . 'rg_events';
        $now = current_time('mysql');
        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT id, title, start_at FROM {$t}
             WHERE status = 'active' AND city = %s AND title <> ''
               AND start_at >= %s AND start_at <= DATE_ADD(%s, INTERVAL 30 DAY)
               AND (end_at IS NULL OR end_at <= DATE_ADD(start_at, INTERVAL 3 DAY))
             ORDER BY start_at ASC, id ASC LIMIT 60",
            $city, $now, $now
        ));
        $out = array();
        $seen = array();
        foreach ((array) $rows as $r) {
            $title = trim((string) $r->title);
            $k = pf_stfrag_lower($title);
            $ts = strtotime((string) $r->start_at);
            if ($title === '' || strlen($title) > 80 || isset($seen[$k]) || !$ts) continue;
            $seen[$k] = true;
            $out[] = array('title' => $title, 'date' => date('d.m.Y', $ts));
            if (count($out) >= 3) break;
        }
        return $out;
    }

    function pf_stfrag_join($names) {
        $names = array_values($names);
        $c = count($names);
        if ($c === 0) return '';
        if ($c === 1) return $names[0];
        return implode(', ', array_slice($names, 0, $c - 1)) . ' und ' . $names[$c - 1];
    }

    // Link auf die Unterseite einer Stadt (restaurants, sehenswuerdigkeiten, kultur, freizeit, veranstaltungen); '' wenn nicht vorhanden.
    function pf_stfrag_child_url($page_id, $slug) {
        $ids = get_posts(array(
            'post_type' => 'page', 'post_status' => 'publish', 'post_parent' => (int) $page_id,
            'name' => $slug, 'numberposts' => 1, 'fields' => 'ids', 'no_found_rows' => true,
        ));
        return $ids ? get_permalink((int) $ids[0]) : '';
    }

    // Liefert array von array('q' => Frage, 'a_html' => Antwort mit Link, 'a_text' => Antwort ohne Link).
    function pf_stfrag_build($page_id, $slug, $city) {
        $items = array();
        $link = function ($url, $label) {
            return $url !== '' ? ' <a href="' . esc_url($url) . '">' . esc_html($label) . '</a>.' : '';
        };

        $d = pf_stfrag_places($city, 'food');
        if ($d['n'] > 0 && $d['names']) {
            $txt = 'Bei PottFuchs sind ' . $d['n'] . ' Orte zu Essen und Trinken in ' . $city . ' eingetragen, darunter ' . pf_stfrag_join($d['names']) . '.';
            $items[] = array('q' => 'Wo kann man in ' . $city . ' essen gehen?', 'text' => $txt,
                'html' => esc_html($txt) . $link(pf_stfrag_child_url($page_id, 'restaurants'), 'Alle Restaurants & Food in ' . $city));
        }
        $d = pf_stfrag_places($city, 'highlights');
        if ($d['n'] > 0 && $d['names']) {
            $txt = 'In ' . $city . ' sind ' . $d['n'] . ' Sehenswürdigkeiten und besondere Orte eingetragen, darunter ' . pf_stfrag_join($d['names']) . '.';
            $items[] = array('q' => 'Welche Sehenswürdigkeiten gibt es in ' . $city . '?', 'text' => $txt,
                'html' => esc_html($txt) . $link(pf_stfrag_child_url($page_id, 'sehenswuerdigkeiten'), 'Alle Sehenswürdigkeiten in ' . $city));
        }
        $ev = pf_stfrag_events($city);
        if ($ev) {
            $parts = array();
            foreach ($ev as $e) $parts[] = $e['title'] . ' (' . $e['date'] . ')';
            $txt = 'In den nächsten Wochen stehen in ' . $city . ' zum Beispiel ' . pf_stfrag_join($parts) . ' an.';
            $items[] = array('q' => 'Was ist in ' . $city . ' los?', 'text' => $txt,
                'html' => esc_html($txt) . $link(pf_stfrag_child_url($page_id, 'veranstaltungen'), 'Alle Veranstaltungen in ' . $city));
        }
        $d = pf_stfrag_places($city, 'activities');
        if ($d['n'] > 0 && $d['names']) {
            $txt = 'Für die Freizeit sind in ' . $city . ' ' . $d['n'] . ' Orte eingetragen, darunter ' . pf_stfrag_join($d['names']) . '.';
            $items[] = array('q' => 'Was kann man in ' . $city . ' in der Freizeit unternehmen?', 'text' => $txt,
                'html' => esc_html($txt) . $link(pf_stfrag_child_url($page_id, 'freizeit'), 'Alle Freizeitaktivitäten in ' . $city));
        }
        $d = pf_stfrag_places($city, 'culture');
        if ($d['n'] > 0 && $d['names']) {
            $txt = 'In ' . $city . ' sind ' . $d['n'] . ' Kulturorte eingetragen, darunter ' . pf_stfrag_join($d['names']) . '.';
            $items[] = array('q' => 'Gibt es Kultur in ' . $city . '?', 'text' => $txt,
                'html' => esc_html($txt) . $link(pf_stfrag_child_url($page_id, 'kultur'), 'Alle Kultur in ' . $city));
        }
        return $items;
    }

    // Ersetzt den Kachelblock "Die naechsten Veranstaltungen in {Stadt}" durch eine Version, die Langzeit-Termine hinten einreiht.
    function pf_stfrag_fix_events($content, $page_id) {
        if (strpos($content, 'data-kind="event"') === false) return $content;
        $post = get_post($page_id);
        if (!$post) return $content;
        global $wpdb;
        $slug = $post->post_name;
        $city = (string) $wpdb->get_var($wpdb->prepare(
            "SELECT city FROM {$wpdb->prefix}rg_places WHERE municipality_slug = %s AND city <> '' LIMIT 1", $slug
        ));
        if ($city === '') return $content;
        $key = 'pf_stfrag_ev_v2_' . $page_id . '_' . current_time('YmdH');
        $tiles = get_transient($key);
        if (!is_string($tiles)) {
            $t = $wpdb->prefix . 'rg_events';
            $now = current_time('mysql');
            $rows = $wpdb->get_results($wpdb->prepare(
                "SELECT id, title, start_at, end_at FROM {$t}
                 WHERE status = 'active' AND city = %s AND title <> '' AND COALESCE(end_at, start_at) >= %s
                 ORDER BY (CASE WHEN start_at < %s AND end_at IS NOT NULL AND end_at > DATE_ADD(start_at, INTERVAL 3 DAY) THEN 1 ELSE 0 END) ASC,
                          start_at ASC, id ASC
                 LIMIT 80",
                $city, $now, $now
            ));
            $tiles = '';
            $seen = array();
            $n = 0;
            foreach ((array) $rows as $r) {
                $title = trim((string) $r->title);
                $ts_slug = sanitize_title($title);
                $k = pf_stfrag_lower($title);
                $ts = strtotime((string) $r->start_at);
                if ($ts_slug === '' || strlen($title) > 80 || isset($seen[$k]) || !$ts) continue;
                $seen[$k] = true;
                $long_running = $r->end_at && strtotime((string) $r->end_at) > $ts + 3 * DAY_IN_SECONDS && $ts < strtotime($now);
                $meta = $long_running ? 'läuft bis ' . date('d.m.Y', strtotime((string) $r->end_at)) : date('d.m.Y', $ts);
                $url = home_url('/veranstaltung/' . (int) $r->id . '/' . $slug . '/' . $ts_slug . '/');
                $tiles .= '<a class="pf-sl-tile" data-kind="event" href="' . esc_url($url) . '"><span class="pf-sl-kind">Termin</span><strong>'
                    . esc_html($title) . '</strong><span class="pf-sl-meta">' . esc_html($meta) . '</span></a>';
                if (++$n >= 3) break;
            }
            set_transient($key, $tiles, HOUR_IN_SECONDS);
        }
        if ($tiles === '') return $content;
        $new = '<div class="pf-sl-block"><h3>Die nächsten Veranstaltungen in ' . esc_html($city) . '</h3><div class="pf-sl-grid">' . $tiles . '</div></div>';
        $out = preg_replace('#<div class="pf-sl-block"><h3>Die nächsten Veranstaltungen in [^<]*</h3>.*?</div></div>#su', $new, $content, 1);
        return is_string($out) ? $out : $content;
    }

    function pf_stfrag_render($page_id) {
        $post = get_post($page_id);
        if (!$post) return '';
        $slug = $post->post_name;
        $key = 'pf_stfrag_v3_' . $page_id . '_' . current_time('Ymd');
        $cached = get_transient($key);
        if (is_string($cached)) return $cached;

        global $wpdb;
        $city = (string) $wpdb->get_var($wpdb->prepare(
            "SELECT city FROM {$wpdb->prefix}rg_places WHERE municipality_slug = %s AND city <> '' LIMIT 1", $slug
        ));
        $html = '';
        if ($city !== '') {
            $items = pf_stfrag_build($page_id, $slug, $city);
            if (count($items) >= 2) {
                $faq = array();
                $out = '<section class="pf-qa" aria-labelledby="pf-qa-h"><h2 id="pf-qa-h">Häufige Fragen zu ' . esc_html($city) . '</h2>';
                foreach ($items as $it) {
                    $out .= '<div class="pf-qa-item"><h3>' . esc_html($it['q']) . '</h3><p>' . $it['html'] . '</p></div>';
                    $faq[] = array('@type' => 'Question', 'name' => $it['q'],
                        'acceptedAnswer' => array('@type' => 'Answer', 'text' => $it['text']));
                }
                $out .= '</section>';
                $schema = array('@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faq);
                $out .= '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
                $html = $out;
            }
        }
        set_transient($key, $html, 3 * HOUR_IN_SECONDS);
        return $html;
    }
}

// Spaet (10000), damit andere Snippets ihre Kacheln und Links vorher einsetzen.
add_filter('the_content', function ($content) {
    if (!is_singular('page') || !in_the_loop() || !is_main_query()) return $content;
    $post = get_post();
    if (!$post || (int) $post->post_parent !== 3355) return $content;
    $content = pf_stfrag_fix_events($content, (int) $post->ID);
    if (strpos($content, 'pf-qa') !== false) return $content;
    return $content . pf_stfrag_render((int) $post->ID);
}, 10000);

add_action('wp_head', function () {
    $post = is_page() ? get_post() : null;
    if (!$post || (int) $post->post_parent !== 3355) return;
    echo '<style id="pf-qa-css">'
        . '.pf-qa{margin:2.5rem 0 2rem}'
        . '.pf-qa h2{font-size:1.4rem;font-weight:800;margin:0 0 1rem}'
        . '.pf-qa-item{margin:0 0 1rem;padding:1rem;border:1px solid rgba(148,163,184,.35);border-left:4px solid #f59e0b;border-radius:12px;background:rgba(30,41,59,.7)}'
        . '.pf-qa-item h3{font-size:1.05rem;font-weight:750;margin:0 0 .4rem;color:#f8fafc}'
        . '.pf-qa-item p{margin:0;line-height:1.55;color:#e2e8f0}'
        . '.pf-qa-item a{color:#fbbf24;text-decoration:underline}'
        . '</style>';
}, 20);
