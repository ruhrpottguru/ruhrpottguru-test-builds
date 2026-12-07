/* PottFuchs – Startseite: Rubrik "Specials im Pott" (v1.0, 07.12.2026).
   Zweck: Die Special-Seiten aus dem Hauptmenue (Menue-Position "burger") bekommen auf der Startseite einen sichtbaren Block mit Links.
   Eine Quelle: Die Eintraege werden bei jedem Aufruf aus dem WordPress-Menue gelesen. Neue Menuepunkte erscheinen automatisch, entfernte verschwinden.
   Nicht aufgenommen: Datenschutz, Impressum, Cookie, Kontakt. Reihenfolge wie im Menue; nur "Weihnachten" steht vom 01.11. bis 26.12. ganz vorn.
   Nur Ausgabe am Seitenende der Startseite (wp_footer, Prioritaet 4, direkt vor dem Block mit Priorität 5). Keine Aenderung an Daten, Theme, Plugin, Titeln, Canonicals, Schema, REST.
   Abschalten: Snippet deaktivieren. Prioritaet (Zahl 4 in der letzten Zeile) verschiebt den Block nach oben (kleiner) oder unten (groesser). */
if (!function_exists('pf_specials_render')) {
    function pf_specials_excluded($title, $url) {
        $hay = mb_strtolower((string)$title . ' ' . (string)$url);
        foreach (array('datenschutz', 'impressum', 'cookie', 'kontakt') as $w) {
            if (strpos($hay, $w) !== false) return true;
        }
        return false;
    }
    function pf_specials_items() {
        $locs = get_nav_menu_locations();
        if (empty($locs['burger'])) return array();
        $raw = wp_get_nav_menu_items($locs['burger']);
        if (!is_array($raw)) return array();
        $out = array();
        $seen = array();
        foreach ($raw as $it) {
            if (!empty($it->menu_item_parent)) continue;
            $t = trim(wp_strip_all_tags((string)$it->title));
            $u = (string)$it->url;
            if ($t === '' || $u === '' || $u === '#') continue;
            if (pf_specials_excluded($t, $u)) continue;
            if (isset($seen[$u])) continue;
            $seen[$u] = true;
            $out[] = array('t' => $t, 'u' => $u);
        }
        $m = (int)wp_date('n');
        $d = (int)wp_date('j');
        $xmas = ($m === 11 || ($m === 12 && $d <= 26));
        if ($xmas) {
            usort($out, function ($a, $b) {
                $wa = stripos($a['t'] . $a['u'], 'weihnacht') !== false ? 0 : 1;
                $wb = stripos($b['t'] . $b['u'], 'weihnacht') !== false ? 0 : 1;
                return $wa <=> $wb;
            });
        }
        return $out;
    }
    function pf_specials_render() {
        if (is_admin() || is_feed() || is_404() || !is_front_page()) return;
        $items = pf_specials_items();
        if (!$items) return;
        $h = '<style id="pf-specials-css">.pf-specials{max-width:1248px;margin:32px auto 8px;padding:0 16px;color:#cbd5e1;font:14px/1.6 system-ui,sans-serif}.pf-specials h2{font-size:18px;margin:0 0 10px;color:#f59e0b}.pf-specials ul{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:8px 10px}.pf-specials li{margin:0}.pf-specials a{display:inline-block;padding:8px 14px;border:1px solid #334155;border-radius:12px;color:#f8fafc;text-decoration:none;font-weight:600}.pf-specials a:hover,.pf-specials a:focus{border-color:#f59e0b;color:#fff}</style>';
        $h .= '<section class="pf-specials" aria-label="Specials im Pott"><h2>Specials im Pott</h2><ul>';
        foreach ($items as $i) $h .= '<li><a href="' . esc_url($i['u']) . '">' . esc_html($i['t']) . '</a></li>';
        $h .= '</ul></section>';
        echo $h; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
    add_action('wp_footer', 'pf_specials_render', 4);
}
