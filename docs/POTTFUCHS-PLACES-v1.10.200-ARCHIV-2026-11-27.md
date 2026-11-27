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
