/* PottFuchs Vorschaubild v1 (04.12.2026)
   Setzt auf normalen Seiten (nicht Startseite), die noch kein og:image haben, das Banner der Startseite als Vorschaubild
   (og:image und twitter:image). Hat eine Seite schon eines, bleibt es unveraendert. Keine Aenderung von Seiteninhalten, keine Datenbank, kein REST.
   Zum Abschalten: Snippet deaktivieren. */

if (!function_exists('pf_vorschau_start')) {

    function pf_vorschau_active() {
        return is_page() && !is_front_page() && !is_admin();
    }

    function pf_vorschau_start() {
        if (!pf_vorschau_active()) return;
        ob_start();
    }

    function pf_vorschau_end() {
        if (!pf_vorschau_active()) return;
        $head = ob_get_clean();
        if ($head === false) return;
        echo $head;
        $img = 'https://www.pottfuchs.de/wp-content/uploads/2026/09/aktivitaetsspots-banner-v225.webp';
        if (stripos($head, 'og:image') === false) {
            echo '<meta property="og:image" content="' . esc_url($img) . '" />' . "\n";
        }
        if (stripos($head, 'twitter:image') === false) {
            echo '<meta name="twitter:image" content="' . esc_url($img) . '" />' . "\n";
        }
    }
}

add_action('wp_head', 'pf_vorschau_start', 0);
add_action('wp_head', 'pf_vorschau_end', 99999);
