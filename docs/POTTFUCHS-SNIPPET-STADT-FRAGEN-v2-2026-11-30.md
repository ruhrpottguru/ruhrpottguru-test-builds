# PottFuchs Snippet Stadtseiten Fragen v2 (WPCode #4716), 30.11.2026

Status: AKTIV (vom Nutzer am 30.11.2026 aktiviert, 23:24).
Datei: release-artifacts/pottfuchs-snippet-stadt-fragen-v2/pf-stadt-fragen-v2.php
SHA-256: 28b9f56b6553613e2164dfa6d9556a6bd8b4d3433b223680634c36795a233032
Ersetzt v1 (SHA 77643c51...0604). Snippet #4396 (Stadtlinks) blieb unveraendert.

## Neu gegenueber v1
Funktion pf_stfrag_fix_events() ersetzt auf den Stadtseiten (Kinder von 3355) den Kachelblock "Die naechsten Veranstaltungen in {Stadt}":
- Langzeit-Termine (laenger als 3 Tage, schon gestartet) stehen hinten und zeigen "laeuft bis TT.MM.JJJJ" statt des alten Startdatums.
- Fehlen kurze Termine, fuellen Langzeit-Termine die Plaetze auf; der Block verschwindet nie.
- Transient pf_stfrag_ev_v2_<Seiten-ID>_<Datum+Stunde>, 1 Std.
- Greift auch auf Essen (3356), da Kind von 3355; Seiten 3416/3419 sind nicht betroffen.

## Pruefungen
- php -l ohne Fehler. Abfrage fuer Selm direkt in der Datenbank getestet. Regex an Beispieltext getestet.
- Live (Selm, nach Aktivierung): Kachelblock zeigt 04.12., 05.12., 05.12. (vorher 28.10., 31.10., 15.11.); Frage-Antwort-Block unveraendert vorhanden; WPCode-Eintrag enthaelt pf_stfrag_fix_events.
- Nicht geprueft: Wesel nach v2, die uebrigen Stadtseiten, Essen (3356), Mobilansicht. Der Code in WPCode wurde nicht per Hash mit der Archivdatei verglichen (WPCode speichert Zeilenenden evtl. anders).

## Rollback
Snippet #4716 deaktivieren (Frage-Block und Termin-Korrektur fallen weg, #4396 zeigt wieder den alten Block).
