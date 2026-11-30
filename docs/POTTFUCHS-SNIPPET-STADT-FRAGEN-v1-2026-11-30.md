# PottFuchs Snippet Stadtseiten Fragen v1 (WPCode #4716), 30.11.2026

Status: in WPCode angelegt, AUS. Aktivierung nur durch den Nutzer.
Datei: release-artifacts/pottfuchs-snippet-stadt-fragen-v1/pf-stadt-fragen-v1.php
SHA-256: 77643c517162b23e94b81139011a2a335e9b7237773f440a268b394e6d850604

## Was es tut
- Haengt an die 53 Stadtseiten (Kinder von Seite 3355) einen Block "Haeufige Fragen zu {Stadt}" an (the_content, Prioritaet 10000) plus FAQPage-JSON-LD.
- Fuenf moegliche Fragen: essen, Sehenswuerdigkeiten, Termine, Freizeit, Kultur. Antworten nur aus rg_places (active=1, lifecycle_status='active', primary_category food/highlights/activities/culture) und rg_events (status='active').
- Fehlen Daten, entfaellt die Frage; unter zwei Fragen erscheint nichts.
- Termine: start_at in den naechsten 30 Tagen, hoechstens 3 Tage lang (Langzeit-Ausstellungen zaehlen nicht), jeder Titel einmal.
- Fast-Food-Ketten (gleiche Liste wie #4396) werden nie genannt.
- Zwischenspeicher: Transient pf_stfrag_v1_<Seiten-ID>_<Datum>, 3 Std.
- Nur lesende DB-Abfragen, kein REST, kein Cron, keine Aenderung von Seiteninhalten. Abschalten: Snippet deaktivieren.

## Befund bei der Pruefung (Wesel)
Der Kachelblock "Die naechsten Veranstaltungen" (Snippet #4396, pf_kacheln art=termine) zeigt laufende Langzeit-Termine mit altem Startdatum (VESALIA bis 31.12.2027, Klima-Ausstellung bis 06.01.2027). Abfrage: COALESCE(end_at,start_at) >= jetzt, sortiert nach start_at. Das ist kein Datenfehler, wirkt aber veraltet. NICHT geaendert (nicht beauftragt).

## Ungeprueft bis zur Aktivierung
Ausgabe auf der Live-Seite (Block sichtbar, Schema im Quelltext, Reihenfolge nach #4396 und #4714), da das Snippet AUS ist. Syntax mit php -l geprueft. Abfragen fuer Wesel direkt in der Datenbank getestet.
Rollback: Snippet #4716 deaktivieren.
