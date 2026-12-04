# Places 1.10.210: Öffnungszeiten im Schema mit deutschen Kürzeln (04.12.2026)

Korrekturversion zu 1.10.209 (installiert und live geprüft am 04.12.2026: Ortstypen und Telefon laufen, Öffnungszeiten fehlten).
Paket: ruhrpott-guru-places-1.10.210.zip
SHA-256 ZIP: ac6eba86add2799e4b7b918f8d26da3e1b7a5f92483eca31bb32fa0b362a5912
SHA-256 Hauptdatei: 174b333b7c3bd214ab4f3d0acba8f924cb74f9f8fd2a265c746c3cf6794b9323

## Ursache
Die angezeigten, geprüften Zeiten stammen aus rg_place_schedules und sind deutsch gespeichert ("Mo 08:00-22:00; Di …; So …"). Der Umwandler aus 1.10.209 kannte nur englische Kürzel. Live-Messung: Döbbe (16753), Unperfekthaus (17574), WestLotto (21990) ohne openingHoursSpecification.

## Änderung (nur seo_hours_schema_v101209 plus Versionsnummer)
Deutsche Kürzel Di, Mi, Do, So werden auf Tu, We, Th, Su abgebildet. Ruhetage ("Su off", "So geschlossen") werden übersprungen. PH, Feiertag, Kommentare, Monate: weiterhin keine Angabe (alles oder nichts).

## Prüfungen
php -l; RP_PLACES_V101209_SCHEMA_TEST.php 65 Prüfungen; Tests 1.10.206/207/208 laufen weiter. Nicht geprüft: echte Seite nach Installation.

## Installation / Rollback
ZIP installieren (ersetzt 1.10.209). Rollback: 1.10.209 oder 1.10.208.
