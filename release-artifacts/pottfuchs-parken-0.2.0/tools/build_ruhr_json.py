#!/usr/bin/env python3
"""PottFuchs Parken: baut aus zwei Overpass-Exporten die Importdatei (Format 2) fuer alle Staedte.

Aufruf:  python3 -I build_ruhr_json.py parkplaetze.json grenzen.json ausgabe.json
  parkplaetze.json = Overpass-Antwort der Parkplatz-Abfrage (out center tags)
  grenzen.json     = Overpass-Antwort der Grenzen-Abfrage (out geom)
Benoetigt shapely. Filter strict-v1 wie im Testlauf Essen (claude/parken-in-der-naehe-testlauf-essen-2026-12-11.md).
"""
import json
import sys
from collections import Counter

from shapely.geometry import LineString, Point
from shapely.ops import linemerge, polygonize, unary_union
from shapely.strtree import STRtree

# OSM-Name (Regex-Anfang, siehe Abfrage) -> (Kuerzel wie rg_places.municipality_slug, Anzeigename)
CITIES = {
    "Alpen": ("alpen", "Alpen"), "Bergkamen": ("bergkamen", "Bergkamen"), "Bochum": ("bochum", "Bochum"),
    "Bönen": ("boenen", "Bönen"), "Bottrop": ("bottrop", "Bottrop"), "Breckerfeld": ("breckerfeld", "Breckerfeld"),
    "Castrop-Rauxel": ("castrop-rauxel", "Castrop-Rauxel"), "Datteln": ("datteln", "Datteln"),
    "Dinslaken": ("dinslaken", "Dinslaken"), "Dorsten": ("dorsten", "Dorsten"), "Dortmund": ("dortmund", "Dortmund"),
    "Duisburg": ("duisburg", "Duisburg"), "Ennepetal": ("ennepetal", "Ennepetal"), "Essen": ("essen", "Essen"),
    "Fröndenberg/Ruhr": ("froendenberg-ruhr", "Fröndenberg/Ruhr"), "Gelsenkirchen": ("gelsenkirchen", "Gelsenkirchen"),
    "Gevelsberg": ("gevelsberg", "Gevelsberg"), "Gladbeck": ("gladbeck", "Gladbeck"), "Hagen": ("hagen", "Hagen"),
    "Haltern am See": ("haltern-am-see", "Haltern am See"), "Hamm": ("hamm", "Hamm"),
    "Hamminkeln": ("hamminkeln", "Hamminkeln"), "Hattingen": ("hattingen", "Hattingen"),
    "Herdecke": ("herdecke", "Herdecke"), "Herne": ("herne", "Herne"), "Herten": ("herten", "Herten"),
    "Holzwickede": ("holzwickede", "Holzwickede"), "Hünxe": ("huenxe", "Hünxe"), "Kamen": ("kamen", "Kamen"),
    "Kamp-Lintfort": ("kamp-lintfort", "Kamp-Lintfort"), "Lünen": ("luenen", "Lünen"), "Marl": ("marl", "Marl"),
    "Moers": ("moers", "Moers"), "Mülheim an der Ruhr": ("muelheim-an-der-ruhr", "Mülheim an der Ruhr"),
    "Neukirchen-Vluyn": ("neukirchen-vluyn", "Neukirchen-Vluyn"), "Oberhausen": ("oberhausen", "Oberhausen"),
    "Oer-Erkenschwick": ("oer-erkenschwick", "Oer-Erkenschwick"), "Recklinghausen": ("recklinghausen", "Recklinghausen"),
    "Rheinberg": ("rheinberg", "Rheinberg"), "Schermbeck": ("schermbeck", "Schermbeck"), "Schwelm": ("schwelm", "Schwelm"),
    "Schwerte": ("schwerte", "Schwerte"), "Selm": ("selm", "Selm"), "Sonsbeck": ("sonsbeck", "Sonsbeck"),
    "Sprockhövel": ("sprockhoevel", "Sprockhövel"), "Unna": ("unna", "Unna"),
    "Voerde": ("voerde-niederrhein", "Voerde"), "Waltrop": ("waltrop", "Waltrop"), "Werne": ("werne", "Werne"),
    "Wesel": ("wesel", "Wesel"), "Wetter": ("wetter-ruhr", "Wetter"), "Witten": ("witten", "Witten"), "Xanten": ("xanten", "Xanten"),
}
assert len(CITIES) == 53, len(CITIES)


def city_for_osm_name(name):
    if name in CITIES:
        return CITIES[name]
    for key in ("Voerde", "Wetter"):  # OSM: "Voerde (Niederrhein)", "Wetter (Ruhr)"
        if name.startswith(key):
            return CITIES[key]
    return None


def relation_polygon(rel):
    lines = []
    for m in rel.get("members", []):
        if m.get("type") != "way" or m.get("role") not in ("outer", ""):
            continue
        g = m.get("geometry")
        if g and len(g) >= 2:
            lines.append(LineString([(p["lon"], p["lat"]) for p in g]))
    if not lines:
        return None
    merged = linemerge(unary_union(lines))
    polys = list(polygonize(merged))
    if not polys:
        return None
    return unary_union(polys).buffer(0)


def keep(tags):
    parking = tags.get("parking")
    if parking in ("street_side", "lane", "layby", "carports", "garage", "garage_boxes", "sheds"):
        return None
    if tags.get("access") not in (None, "yes", "permissive"):
        return None
    cap_raw = tags.get("capacity", "")
    cap = int(cap_raw) if cap_raw.isdigit() else 0
    if cap_raw and cap_raw.isdigit() and cap < 10:
        return None
    if parking in ("underground", "multi-storey", "rooftop"):
        return "garage", cap
    if tags.get("name") or cap >= 30 or tags.get("access") == "yes":
        return "surface", cap
    return None


def main(park_path, bound_path, out_path):
    parks = json.load(open(park_path, encoding="utf-8"))["elements"]
    rels = [e for e in json.load(open(bound_path, encoding="utf-8"))["elements"] if e.get("type") == "relation"]

    polys = {}  # slug -> geometry
    unknown = []
    for r in rels:
        tags = r.get("tags", {})
        if tags.get("boundary") != "administrative" or tags.get("admin_level") not in ("6", "8"):
            continue
        c = city_for_osm_name(tags.get("name", ""))
        if not c:
            unknown.append(tags.get("name", "?"))
            continue
        g = relation_polygon(r)
        if g is None or g.is_empty:
            continue
        polys[c[0]] = unary_union([polys[c[0]], g]) if c[0] in polys else g
    slugs = list(polys)
    geoms = [polys[s] for s in slugs]
    tree = STRtree(geoms)
    missing = sorted(s for s, _ in CITIES.values() if s not in polys)

    items = []
    outside = 0
    for e in parks:
        tags = e.get("tags", {})
        k = keep(tags)
        if not k:
            continue
        lat = e.get("lat") if "lat" in e else e.get("center", {}).get("lat")
        lon = e.get("lon") if "lon" in e else e.get("center", {}).get("lon")
        if lat is None or lon is None:
            continue
        pt = Point(lon, lat)
        best = None
        for i in tree.query(pt, predicate="intersects"):
            a = geoms[int(i)].area
            if best is None or a < best[0]:
                best = (a, slugs[int(i)])
        if best is None:
            outside += 1
            continue
        kind, cap = k
        items.append({"t": e["type"][0], "i": e["id"], "k": kind, "n": (tags.get("name") or "").strip()[:190],
                      "la": round(lat, 7), "lo": round(lon, 7), "c": cap or None, "a": tags.get("access") or "",
                      "m": best[1]})
    items.sort(key=lambda x: (x["m"], x["k"] != "garage", x["i"]))
    names = {s: d for s, d in CITIES.values()}
    used = sorted({i["m"] for i in items})
    out = {"format": 2, "source": "OpenStreetMap (ODbL), (c) OpenStreetMap-Mitwirkende", "filter": "strict-v1",
           "cities": {s: names[s] for s in used}, "items": items}
    json.dump(out, open(out_path, "w", encoding="utf-8"), ensure_ascii=False, separators=(",", ":"))

    per = Counter((i["m"], i["k"]) for i in items)
    print("Eintraege gesamt:", len(items), "| ausserhalb der 53 Staedte (verworfen):", outside)
    print("Staedte mit Grenze:", len(polys), "von 53 | ohne Grenze:", missing or "keine")
    print("Unbekannte Grenzen-Namen (ignoriert):", sorted(set(unknown)) or "keine")
    for s in sorted(names):
        print("  %-22s Parkhaeuser %4d  Parkplaetze %4d" % (s, per[(s, "garage")], per[(s, "surface")]))


if __name__ == "__main__":
    if len(sys.argv) != 4:
        sys.exit(__doc__)
    main(*sys.argv[1:])
