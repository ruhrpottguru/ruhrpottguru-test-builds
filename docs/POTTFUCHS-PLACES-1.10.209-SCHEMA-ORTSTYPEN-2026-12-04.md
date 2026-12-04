# Places 1.10.209: Ortstypen, Öffnungszeiten und Telefon im Schema (04.12.2026)

Freigabe: Nutzer 04.12.2026 14:34. Basis: Places 1.10.208 (installiert laut Nutzer; Hauptdatei im Repo byte-gleich mit dem 1.10.208-Paket).
Paket: ruhrpott-guru-places-1.10.209.zip
SHA-256 ZIP: 4f37de8622d17cca8b54bf9d9ee6e6cd29e2db3ec1e00088df3283d0c3119f2b
SHA-256 Hauptdatei: 7b42732c5660a5f80df8a79c4a051e1d7a7190b281ce4edbb2ddd0b54fc11aa1

## Korrektur zu früheren Aussagen
Das Place-Schema enthielt bis 1.10.208 weder openingHours noch telephone (Code und Live-Ortsseite /ort/17097/essen/leos-casa/ am 04.12.2026: Name, Adresse, Geo, Beschreibung, Bild, sameAs). Die Aussage "openingHours im Schema vorhanden" in der Doku zu 1.10.208 war falsch.

## Änderung (nur Place-JSON-LD der Ortsseiten /ort/…)
1. @type nach Ortsart: Restaurant, CafeOrCoffeeShop, BarOrPub, FastFoodRestaurant, FoodEstablishment (Kategorie food ohne Detail-Tag), Museum, Zoo, PerformingArtsTheater, MovieTheater, ArtGallery, AmusementPark, StadiumOrArena, PublicSwimmingPool, BowlingAlley, TouristAttraction, LandmarksOrHistoricalBuildings, Store (Büdchen). Sonst Place.
2. openingHoursSpecification aus opening_hours, alles oder nichts (PH, off, Monate, Kommentare, Sonnenzeiten: keine Angabe). Die Zeiten sind auch sichtbar auf der Seite.
3. telephone aus phone/contact:phone (wie der sichtbare Steckbrief-Kontakt), erste Nummer, mind. 6 Ziffern.
Neue Methoden: seo_place_schema_type_v101209, seo_hours_schema_v101209, seo_phone_schema_v101209. Sonst nur Versionsnummer und die Schema-Zeile in maybe_render_seo_landing_v101096.

## Unverändert
Daten, Klassifikation, Ranking, Canonicals, Titel, Beschreibung, sichtbare Texte, Event-Schema, REST, Sitemaps, Theme, Android-App.

## Prüfungen tatsächlich durchgeführt
php -l; RP_PLACES_V101209_SCHEMA_TEST.php (52 Prüfungen); Tests 1.10.206 (32), 1.10.207 (15), 1.10.208 (13) laufen weiter. Nicht geprüft: Ausgabe auf der echten Seite, Google Rich-Results-Test, Zeiten-Umwandlung an echten Datensätzen.

## Installation / Rollback
Plugin-ZIP installieren. Rollback: Places 1.10.208 neu installieren.
