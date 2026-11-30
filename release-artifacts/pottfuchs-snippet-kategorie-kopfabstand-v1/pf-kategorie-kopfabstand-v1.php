/* PottFuchs Stadt-Kategorieseiten: Kopfabstand v1 (01.12.2026)
   Problem: Auf Seiten wie /stadt/wesel/restaurants/ ist die Ueberschrift halb unter der festen Kopfleiste verdeckt.
   Ursache: Snippet #3421 (Stadt-Kategorie Landingpage Layout Fix) setzt per "#ruhrpott-guru-root > * { height:auto !important }"
   auch den Platzhalter unter der Kopfleiste (.rpgx-header-spacer) auf Hoehe 0.
   Dieses Snippet gibt dem Platzhalter seine Hoehe zurueck: feste Ersatzwerte per CSS (134/120/102 px, wie im Theme)
   und danach die tatsaechlich gemessene Hoehe der Kopfleiste per Skript (auch beim Drehen oder Verkleinern des Fensters).
   Wirkt nur auf Seiten, die #3421 als Stadt-Kategorieseite erkennt (Klasse rpg-city-category-landing am body).
   Snippet #3421 und das Theme bleiben unveraendert. Zum Abschalten: Snippet deaktivieren. */

add_action('wp_head', function () {
    if (!function_exists('rpg_is_city_category_landing_page') || !rpg_is_city_category_landing_page()) return;
    echo '<style id="pf-cat-spacer-css">'
        . 'body.rpg-city-category-landing #ruhrpott-guru-root > .rpgx-header-spacer{height:134px!important;min-height:134px!important}'
        . '@media(max-width:820px){body.rpg-city-category-landing #ruhrpott-guru-root > .rpgx-header-spacer{height:102px!important;min-height:102px!important}}'
        . '@media(max-width:430px){body.rpg-city-category-landing #ruhrpott-guru-root > .rpgx-header-spacer{height:120px!important;min-height:120px!important}}'
        . '</style>';
}, 30);

add_action('wp_footer', function () {
    if (!function_exists('rpg_is_city_category_landing_page') || !rpg_is_city_category_landing_page()) return;
    ?>
<script id="pf-cat-spacer-js">
(function () {
    var root = document.getElementById('ruhrpott-guru-root');
    if (!root) return;
    function fix() {
        var h = root.querySelector(':scope > header.rpgx-header');
        var s = root.querySelector(':scope > .rpgx-header-spacer');
        if (!h || !s) return;
        var px = h.offsetHeight;
        if (px > 0) s.style.setProperty('height', px + 'px', 'important');
    }
    fix();
    window.addEventListener('load', fix);
    window.addEventListener('resize', fix);
    window.setTimeout(fix, 1500);
    if (window.MutationObserver) {
        var mo = new MutationObserver(fix);
        mo.observe(root, { childList: true });
        window.setTimeout(function () { mo.disconnect(); }, 10000);
    }
    if (window.ResizeObserver) {
        var h0 = root.querySelector(':scope > header.rpgx-header');
        if (h0) new ResizeObserver(fix).observe(h0);
    }
})();
</script>
    <?php
}, 30);
