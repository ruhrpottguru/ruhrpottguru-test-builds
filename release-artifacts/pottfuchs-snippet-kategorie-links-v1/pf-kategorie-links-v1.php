/* PottFuchs – Hauptkategorie-Seiten (Food, Highlights, Kultur, Aktiv): sichtbare Links auf die Kategorieseiten aller Staedte (v1.0, 30.11.2026).
   Zweck: Diese Seiten haben im ersten HTML sonst fast keinen Text und keine Links; Google und KI-Suchen finden darueber den Weg zu den Staedten und von dort zu Orten und Events.
   Nur Ausgabe am Seitenende, keine Aenderung an Daten, Theme, Plugin, Titeln, Canonicals oder Schema. Verlinkt wird nur, was als veroeffentlichte Unterseite einer Stadtseite (Kinder von Seite 3355) wirklich existiert.
   Gilt nur fuer /food/, /highlights/, /kultur/ und /aktiv/. Zwischenspeicher 12 Std. Abschalten: Snippet deaktivieren. */
if (!function_exists('pf_katlinks_render')) {
    function pf_katlinks_config() {
        return array(
            'food' => array('slug' => 'restaurants', 'prefix' => 'Restaurants & Food in ', 'h2' => 'Essen und Trinken in deiner Stadt', 'intro' => 'Wähle deine Stadt und finde Restaurants, Cafés, Imbisse und mehr:'),
            'highlights' => array('slug' => 'sehenswuerdigkeiten', 'prefix' => 'Sehenswürdigkeiten in ', 'h2' => 'Sehenswürdigkeiten und Highlights in deiner Stadt', 'intro' => 'Wähle deine Stadt und entdecke Sehenswürdigkeiten und Ausflugsziele:'),
            'kultur' => array('slug' => 'kultur', 'prefix' => 'Kultur in ', 'h2' => 'Kultur in deiner Stadt', 'intro' => 'Wähle deine Stadt und finde Museen, Theater, Konzertorte und mehr:'),
            'aktiv' => array('slug' => 'freizeit', 'prefix' => 'Freizeitaktivitäten in ', 'h2' => 'Freizeit und Aktivitäten in deiner Stadt', 'intro' => 'Wähle deine Stadt und finde Aktivitäten für Freizeit und Sport:'),
        );
    }
    function pf_katlinks_current() {
        $path = wp_parse_url(isset($_SERVER['REQUEST_URI']) ? (string)$_SERVER['REQUEST_URI'] : '', PHP_URL_PATH);
        $path = trim((string)$path, '/');
        $cfg = pf_katlinks_config();
        return isset($cfg[$path]) ? $path : '';
    }
    function pf_katlinks_items($key) {
        $cfg = pf_katlinks_config();
        if (!isset($cfg[$key])) return array();
        $ck = 'pf_katlinks_v1_' . $key;
        $cached = get_transient($ck);
        if (is_array($cached)) return $cached;
        $cities = get_posts(array('post_type' => 'page', 'post_parent' => 3355, 'post_status' => 'publish', 'numberposts' => 120, 'orderby' => 'title', 'order' => 'ASC'));
        $ids = array();
        $names = array();
        foreach ((array)$cities as $c) { $ids[] = (int)$c->ID; $names[(int)$c->ID] = trim((string)$c->post_title); }
        $out = array();
        if ($ids) {
            $kids = get_posts(array('post_type' => 'page', 'post_parent__in' => $ids, 'post_status' => 'publish', 'post_name__in' => array($cfg[$key]['slug']), 'numberposts' => 200));
            $by = array();
            foreach ((array)$kids as $k) { $by[(int)$k->post_parent] = $k; }
            foreach ($ids as $id) {
                if (!isset($by[$id]) || $names[$id] === '') continue;
                $u = get_permalink($by[$id]);
                if ($u) $out[] = array('t' => $cfg[$key]['prefix'] . $names[$id], 'u' => $u);
            }
        }
        set_transient($ck, $out, 12 * HOUR_IN_SECONDS);
        return $out;
    }
    function pf_katlinks_render() {
        if (is_admin() || is_feed() || is_404()) return;
        $key = pf_katlinks_current();
        if ($key === '') return;
        $items = pf_katlinks_items($key);
        if (!$items) return;
        $cfg = pf_katlinks_config();
        $c = $cfg[$key];
        $h = '<style id="pf-katlinks-css">.pf-katlinks{max-width:1248px;margin:32px auto 96px;padding:0 16px;color:#cbd5e1;font:14px/1.6 system-ui,sans-serif}.pf-katlinks h2{font-size:18px;margin:24px 0 10px;color:#f8fafc}.pf-katlinks p{margin:0 0 12px}.pf-katlinks ul{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:8px 10px}.pf-katlinks li{margin:0}.pf-katlinks a{display:inline-block;padding:6px 12px;border:1px solid #334155;border-radius:999px;color:#e2e8f0;text-decoration:none}.pf-katlinks a:hover,.pf-katlinks a:focus{border-color:#f59e0b;color:#fff}</style>';
        $h .= '<section class="pf-katlinks" aria-label="' . esc_attr($c['h2']) . '">';
        $h .= '<h2>' . esc_html($c['h2']) . '</h2><p>' . esc_html($c['intro']) . '</p><ul>';
        foreach ($items as $i) $h .= '<li><a href="' . esc_url($i['u']) . '">' . esc_html($i['t']) . '</a></li>';
        $h .= '</ul>';
        $h .= '<h2>Mehr entdecken</h2><ul>';
        $more = array(
            '/veranstaltungen/' => 'Veranstaltungen im Ruhrgebiet',
            '/food/' => 'Restaurants & Essen im Ruhrgebiet',
            '/highlights/' => 'Sehenswürdigkeiten im Ruhrgebiet',
            '/kultur/' => 'Kultur im Ruhrgebiet',
            '/aktiv/' => 'Freizeitaktivitäten im Ruhrgebiet',
            '/stadt/' => 'Alle Städte im Überblick',
        );
        foreach ($more as $p => $label) {
            if (trim($p, '/') === $key) continue;
            $h .= '<li><a href="' . esc_url(home_url($p)) . '">' . esc_html($label) . '</a></li>';
        }
        $h .= '</ul></section>';
        echo $h;
    }
    add_action('wp_footer', 'pf_katlinks_render', 5);
}
