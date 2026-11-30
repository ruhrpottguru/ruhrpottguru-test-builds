# PottFuchs Snippet Stadt-Kategorieseiten Kopfabstand v1 (WPCode #4717), 01.12.2026

Status: in WPCode angelegt, AUS. Aktivierung nur durch den Nutzer: https://www.pottfuchs.de/wp-admin/admin.php?page=wpcode-snippet-manager&snippet_id=4717
Datei: release-artifacts/pottfuchs-snippet-kategorie-kopfabstand-v1/pf-kategorie-kopfabstand-v1.php (SHA-256 siehe SHA256SUMS.txt)

## Problem
Auf Stadt-Kategorieseiten (z. B. /stadt/wesel/restaurants/) ist die H1 halb unter der festen Kopfleiste verdeckt und nicht freiscrollbar.

## Ursache (belegt per Messung im Browser)
WPCode-Snippet #3421 "Stadt-Kategorie Landingpage Layout Fix" setzt per body.rpg-city-category-landing #ruhrpott-guru-root > * { height:auto !important; min-height:0 !important } auch .rpgx-header-spacer auf Hoehe 0 (Inline-Hoehe 139px wird ueberstimmt). Das main beginnt dadurch bei y=32 statt y=171 (Kopfleiste 139px hoch).
Die Stadt-Hauptseite /stadt/wesel/ ist nicht betroffen (main bei y=171).

## Loesung
#4717 setzt .rpgx-header-spacer wieder auf feste Ersatzhoehen (134/102/120 px wie im Theme) und danach per Skript auf die gemessene Hoehe der Kopfleiste. Wirkt nur bei body.rpg-city-category-landing und nur wenn rpg_is_city_category_landing_page() aus #3421 existiert. #3421 und Theme unveraendert.

## Pruefungen
- php -l ohne Fehler.
- Im Browser (Desktop 1920 px, Wesel/Restaurants) dieselbe Logik testweise per Skript ausgefuehrt: H1 und Kicker liegen danach unter der Kopfleiste (Kopfleiste Ende y=171, H1 y=270), Abstand 139 px.
- NICHT geprueft: Live-Wirkung des Snippets (es ist aus), Handyansicht (Fenstergroesse liess sich im Test nicht aendern), Veranstaltungen/Sehenswuerdigkeiten/Kultur/Freizeit-Unterseiten, andere Staedte. Dieselbe Ursache gilt nach Code fuer alle Seiten, die #3421 erkennt (Kinder von Stadtseiten unter /stadt/).

## Rollback
Snippet #4717 deaktivieren.

## Hinweis
Dauerhaft sauberer waere eine Korrektur im Theme oder in #3421 (Spacer von der height-Regel ausnehmen). Offen, wartet auf Freigabe.
