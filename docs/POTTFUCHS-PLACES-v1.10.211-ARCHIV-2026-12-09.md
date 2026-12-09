# Places 1.10.211 (09.12.2026)
Basis: 1.10.210 (live, Hauptdatei SHA-256 174b333b7c3bd214ab4f3d0acba8f924cb74f9f8fd2a265c746c3cf6794b9323).
Aenderung 1: Katalog-Pruefung stuft 'ready' nicht mehr auf 'validation_failed' herab (Ursache fuer stehende Event-Laeufe seit ca. 04.12.).
Aenderung 2: Refresh schaltet keine Orte ab, wenn Ergebnis < 60 % der aktiven Orte (min. 20). Ampel-Hinweis + Option rg_places_missing_guard_v101211.
ZIP SHA-256: 507fa4d9acf4ab351be4c7a7781a533ad19ecc12851c9e5280512be6d755a742
Hauptdatei SHA-256: 668e3e9e44848af46e3a1836bdcc0703799abd2e762b2f4670530693df3a7f69
Geprueft: php -l ohne Fehler; Formel der Schutzregel mit 7 Testfaellen. Kein Live-Test.
Rollback: 1.10.210-ZIP (release-artifacts/pottfuchs-places-v1.10.210).
