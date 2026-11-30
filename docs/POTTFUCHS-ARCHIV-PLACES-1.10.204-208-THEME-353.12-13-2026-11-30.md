# Archiv: Places 1.10.204 bis 1.10.208 und Theme 353.12.0 bis 353.13.0 (Stand 30.11.2026)

Basis: Branch release/places-v1.10.200, vorheriger Stand Places 1.10.203 (Commit 08a7bd5). Installiert vom Nutzer (laut Nutzerangabe): Places 1.10.208, Theme 353.13.0. Keine automatische Live-Prüfung des Installationsstands (siehe Hinweise unten).

## Places-Plugin (ZIP je in release-artifacts/pottfuchs-places-v1.10.<nr>/)
| Version | SHA-256 ZIP | Inhalt | Rollback |
|---|---|---|---|
| 1.10.204 | 377ce18351a00a4d11f39c5c63322a1823193a634729ebfa8a1a07173c49f39b | Büdchen: Weitere Trinkhallen, Angebot, Beschreibung | 1.10.203 |
| 1.10.205 | 368d2121bacfa86918d6f8b15339b719673ba50c9c03a83419bb81979f47a204 | Steckbrief (Fakten aus Schnittstellen) für alle Ortsseiten im Server-HTML | 1.10.204 |
| 1.10.206 | 57048788e65d0cca813f9c30232d4f4ea7a5b0d7ff5e5d7c8183c099e5e78141 | Redirect-Schleife bei Sonderzeichen im Namen behoben (GSC Umleitungsfehler) | 1.10.205 |
| 1.10.207 | 96c67854e5b9bca2632a584f511af4d2c4c329b2a2bb637359cd71a6402a9484 | Weitere Orte (bis 8 Nachbarn) auf allen Ortsseiten außer Büdchen | 1.10.206 |
| 1.10.208 | edaecdd14005045bdfa040685ca036da550a10e8a98ecfea6fe5a1db0208578f | Öffnungszeiten lesbar im Text; neue 404-Seite (PottFuchs, Menü) | 1.10.207 |

SHA-256 Hauptdatei 1.10.208 (wordpress/plugins/ruhrpott-guru-places/ruhrpott-guru-places.php): 0c630b2ef3d21c29b3d0d92c9052dc12dafa88cc6103b8ef32c2fbae4527d310
Quellbasis im Repo: wordpress/plugins/ruhrpott-guru-places ist der Stand 1.10.208. Hinweise je Version: wordpress/plugins/ruhrpott-guru-places/RP_PLACES_V1012xx_*.txt, Tests RP_PLACES_V101206/V101207/V101208_*_TEST.php (php <datei>).

## Theme ruhrpott-guru (ZIP je in release-artifacts/pottfuchs-theme-v<nr>/)
| Version | SHA-256 ZIP | Inhalt | Rollback |
|---|---|---|---|
| 353.12.0 | 6c464f5f3b2d02ddfa17bd8f84d2b97f89bc173e7205365d5ac53542c6f7f6af | Startseite: Laufend-Filter, mobile Chips | 353.11.3 |
| 353.12.1 | c312d672e7cda371d252ef49f2f864b7eb48cdc39870922c42d1147e90e6c00f | Steckbrief sichtbar im Layer (Orte) | 353.12.0 |
| 353.12.2 | 01d777ccc249fe7c50a50435e3c0e5e16a2e5042053dcfad48875c231654f180 | Steckbrief auch in der Büdchen-Ansicht | 353.12.1 |
| 353.13.0 | 0addca8dacca6363e09c8f93c4d6dade0d9e3ad16a7165472ee1b62e5d11abff | Filter-Chips Rollstuhlgerecht, Außenplätze, Lieferung, Kartenzahlung | 353.12.2 |

Quellbasis im Repo: wordpress/themes/ruhrpott-guru ist der Stand 353.13.0 (zuvor stand dort 353.10.3; additiver Abgleich, nichts gelöscht). Theme-Ausgaben 353.11.x lagen bisher nur als ZIP beim Nutzer; ihre Test- und Hinweisdateien sind jetzt im Quellbaum.
Bekannte Umgebungsfehler in Theme-Tests (auch im Stand 353.11.3): place-events, v326-geoapify-address, v329-home-events.

## Prüfungen (tatsächlich durchgeführt)
Plugin: php -l je Version; Standalone-Tests 1.10.206 (32), 1.10.207 (15), 1.10.208 (13), alle grün. Theme: npm run check, Tests siehe Hinweisdateien (20 grün; 3 Umgebungsfehler wie oben). Live nach Installation geprüft: Places 1.10.205, 1.10.207, 1.10.208 und Theme 353.12.2, 353.13.0 (Chips-Daten); Places 1.10.204 und 1.10.206 Wirkung stichprobenartig (Rodi, 9 Sonderzeichen-URLs).

## Hinweise
- docs/release-registry.json ist nicht fortgeschrieben (Stand 2026-10-27 laut Datei) und gilt für diese Versionen nicht als Nachweis.
- Android-App nicht verändert; Theme-/Plugin-Änderungen betreffen die Website.
- GSC-Befunde und Entscheidungen zu diesen Versionen: Projektdokumente claude/places-1.10.20x-*.md und claude/theme-353-1x-*.md im Projekt PottFuchs.
