# Places 1.10.200 und Zusatz-Plugin Overpass 1.1.0 – Archiv (27.11.2026)

Ablage nach Ablagepflicht (AGENTS.md). Zweig `release/places-v1.10.200`, abgeleitet von `main` (Places 1.10.196). Der Plugin-Ordner enthaelt den vollstaendigen Stand 1.10.200.

## Herkunft des Quellstands
- Basis: vom Nutzer hochgeladenes ZIP `ruhrpott-guru-places-1.10.199.zip`, SHA-256 `c2b937c166491a649691848401f819f6d3ba2d0e5904f28a77b2794d47715426` (Hauptdatei `108bab21a40e9e611ce1823f74afa7c5e88e8f1614aafff5e81af771eb11dc18`), identisch zum dokumentierten 1.10.199 (Zwischenversionen 1.10.197 bis 1.10.199 waren bis jetzt NICHT im Repository).
- 1.10.200: nur `ruhrpott-guru-places.php` geaendert (Zwischenspeicher fuer Overpass-Teilabfragen, siehe `RP_PLACES_V101200_SYNC_RESUME_CACHE.txt` im Plugin) plus diese eine Textdatei.
- Artefakte: `release-artifacts/pottfuchs-places-v1.10.200/` (ZIP + SHA256SUMS.txt). Places-ZIP SHA-256 `2cb850e2ec13509c9fa78e313bf90f22d02503f106f2c4fe16fc336ac61fd907`; Hauptdatei `006860ede09c95b82abb3c05a27944c5b873db18d322bcb22c736d79edd5da48`.
- Zusatz-Plugin `wordpress/plugins/pottfuchs-overpass-timeout` 1.1.0 (Wartezeit 40 s, Ausweichserver kumi.systems), ZIP SHA-256 `21d9d92c4eb1483768c3a689b9965e14549805d5b99fa35f1d56ec8b6cbeff52`.

## Grenzen (nicht geraten)
- Live laeuft laut WPVibe (26.11.2026) Places **1.10.202**; 1.10.201 und 1.10.202 liegen NICHT in diesem Repository. Dieser Zweig ist deshalb nicht der aktuelle Live-Stand. Nie ueber die Live-Version spielen.
- Nicht in WordPress getestet; Tests mit Attrappen (12 Pruefungen, Details im Projektdokument `places-1.10.200-sync-zwischenspeicher-2026-11-19.md`).
- Quellcode vor Ablage auf Zugangsdaten gescannt (keine Treffer); keine vollstaendige Sicherheitspruefung.

## Nachtrag 27.11.2026: 1.10.201 und 1.10.202 archiviert
- Beide aus vom Nutzer hochgeladenen ZIPs (Original-Artefakte unter `release-artifacts/pottfuchs-places-v1.10.201/` und `...202/`, plus 1.10.199 unter `...199/`), je eigener Commit. Der Plugin-Ordner enthaelt jetzt den Stand **1.10.202** (= laut WPVibe am 26.11.2026 live installierte Version; Hauptdatei-Hash der Live-Datei nicht geprueft).
- 201: SHA-256 ZIP `64a8865310cded044ba2a3977489f7571b524e9182e7ad7259613901e16778b3`, Hauptdatei `efcceec5ce287eccc0d4e7999afc9474ded750868bb2354ddc00a6fd0d419862` (Event-Sitemap/Canonical, Abschnitt „Alle Termine“).
- 202: SHA-256 ZIP `e9617673ad837f3a4c50592bc9d3023eff0de0bd8875dd316c420c67245a9381`, Hauptdatei `e206bd00b3a9086ffeb0ffc544f1f41886a02a57b568824ceefd069946d7cb62` (Orte ohne Inhalt noindex/nicht in Sitemap).
- Geprueft: `php -l` der Hauptdateien; Dateivergleich 200→201→202 (je nur Hauptdatei + eine Textdatei geaendert); Zwischenspeicher aus 1.10.200 ist in beiden enthalten; Geheimnis-Scan ohne Treffer.
- Weiterhin nicht im Repository: 1.10.197 und 1.10.198 als Einzelstaende (in 1.10.199 enthalten).
