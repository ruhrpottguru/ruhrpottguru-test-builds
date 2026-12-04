# Snippet Vorschaubild v1 (WPCode #4764), 04.12.2026
Status: angelegt, AUS. Aktivierung nur durch den Nutzer: https://www.pottfuchs.de/wp-admin/admin.php?page=wpcode-snippet-manager&snippet_id=4764
SHA-256 pf-vorschaubild-v1.php: b43901b8a2079cd9f70ac325db21ffe9f712ac3de0ff9aa452a42f954a066314
Zweck: Seiten ohne og:image (Kategorie-, Stadt- und Unterseiten, Stand 04.12.2026 live gemessen an 10 Seiten) bekommen das Startseiten-Banner aktivitaetsspots-banner-v225.webp als og:image und twitter:image. Hat eine Seite schon eins, bleibt es. Nur normale Seiten, nicht Startseite. Puffert den wp_head-Ausgang (Prioritaet 0 bis 99999) und prueft auf vorhandene Tags.
Pruefungen: php -l ohne Fehler (mit <?php-Tag geprueft). NICHT geprueft: Live-Wirkung (Snippet aus), Detailseiten fuer Orte/Events (eigene Routen, nicht Seiten, bewusst nicht erfasst).
Rollback: Snippet deaktivieren.
Hinweis: Frueher gemeldete "php -l ohne Fehler" bei Snippets ohne <?php-Tag pruefte nur Text; Syntax dieser Dateien wurde mit vorangestelltem Tag nicht nachgeholt, ausser hier.
