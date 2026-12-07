# Snippet Specials-Rubrik v1.0 (Startseite) – 07.12.2026

Status: GELIEFERT, NICHT INSTALLIERT (Stand 07.12.2026). Freigabe Nutzer 07.12.2026 ("ok freigabe").

## Zweck
Rubrik "Specials im Pott" auf der Startseite mit Links auf die Special-Seiten aus dem Hauptmenue (Menue-Position `burger`). Eine Quelle: Eintraege werden aus dem WordPress-Menue gelesen, keine zweite Liste.

## Entscheidung Umsetzung
Als WPCode-Snippet statt Theme-ZIP: Die benachbarten Bloecke (Eventliste, Staedtelinks) sind ebenfalls Snippets; keine Theme-Installation noetig; Rueckbau = Snippet deaktivieren. Basis Theme 353.14.0 (ZIP-SHA-256 a8b6a182b44843ad677d94063762af80bf24ddf2e00f0e208cb43b1f40c35807) bleibt unveraendert.

## Verhalten
- Nur Startseite, nur Ausgabe am Seitenende (`wp_footer`, Prioritaet 4).
- Aufgenommen: alle Hauptebene-Menuepunkte ausser Datenschutz, Impressum, Cookie, Kontakt; Dubletten, leere Titel und `#` werden uebersprungen.
- Reihenfolge wie im Menue; "Weihnachten" steht vom 01.11. bis 26.12. ganz vorn.
- Keine Aenderung an Daten, Theme, Plugin, Titeln, Canonicals, Schema, REST, Filtern, Ranking, Radius.

## Datei
`pf-specials-rubrik-v1.php`, SHA-256 `008c4f9824947ecd878bb8eb2099f8670592eb6700e62f5b943d08576751ea96` (Ordner `release-artifacts/pottfuchs-snippet-specials-rubrik-v1/`).

## Geprueft (tatsaechlich ausgefuehrt)
`php -l` (mit vorangestelltem PHP-Tag) ohne Fehler. 15 Pruefungen mit nachgebauten WordPress-Funktionen (PHP 8.3): Hook, 7 Links, Rechtstexte ausgeschlossen, Weihnachten-Vorrang nur 01.11.-26.12., Unterpunkte/Dubletten/leere Titel, Maskierung von Titel und URL, keine Ausgabe ohne Menue/auf Nicht-Startseite/im Admin: alle PASS.
**Nicht geprueft:** Ausgabe auf der echten Seite (Position relativ zu Eventliste und Staedteblock, Darstellung mobil/Desktop), echtes Menue "burger" auf Live (Titel/URLs), Android-App (nicht betroffen, nur Web).

## Installation (Nutzer)
1. wp-admin -> Code Snippets (WPCode) -> Neues Snippet hinzufuegen -> "Eigenen Code verwenden" -> Typ PHP.
2. Titel "PF Startseite Specials v1", Inhalt von `pf-specials-rubrik-v1.php` einfuegen (ohne oeffnendes PHP-Tag), Ort "Nur Frontend", speichern, aktivieren.
3. Startseite oeffnen, ganz nach unten scrollen: Block "Specials im Pott" mit 7 Links.
Position falsch? Zahl `4` in der letzten Code-Zeile aendern: kleiner = weiter oben, groesser = weiter unten (z. B. 3 oder 6).

## Rollback
Snippet deaktivieren.
