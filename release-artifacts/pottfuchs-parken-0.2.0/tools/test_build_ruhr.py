import json, os, subprocess, sys, tempfile
here = os.path.dirname(os.path.abspath(__file__))
def sq(x0, y0, x1, y1):  # lon/lat Quadrat als vier Wege (outer)
    pts = [(x0, y0), (x1, y0), (x1, y1), (x0, y1), (x0, y0)]
    return [{"type": "way", "role": "outer", "geometry": [{"lat": y, "lon": x} for x, y in pts[i:i + 2]]} for i in range(4)]
rels = [
    {"type": "relation", "id": 1, "tags": {"boundary": "administrative", "admin_level": "6", "name": "Essen"}, "members": sq(6.9, 51.3, 7.1, 51.5)},
    {"type": "relation", "id": 2, "tags": {"boundary": "administrative", "admin_level": "8", "name": "Voerde (Niederrhein)"}, "members": sq(6.5, 51.5, 6.7, 51.7)},
    {"type": "relation", "id": 3, "tags": {"boundary": "administrative", "admin_level": "8", "name": "Fremdstadt"}, "members": sq(0, 0, 1, 1)},
]
def pk(i, lat, lon, **tags): return {"type": "way", "id": i, "center": {"lat": lat, "lon": lon}, "tags": dict({"amenity": "parking"}, **tags)}
parks = [
    pk(10, 51.4, 7.0, parking="multi-storey", name="Parkhaus A"),   # Essen, Parkhaus
    pk(11, 51.4, 7.0, parking="surface", access="private"),          # privat -> raus
    pk(12, 51.41, 7.01, parking="surface", name="Platz B"),          # Essen, Flaeche
    pk(13, 51.6, 6.6, parking="underground"),                         # Voerde, Tiefgarage
    pk(14, 52.0, 9.0, parking="surface", name="Weit weg"),            # ausserhalb
    pk(15, 51.4, 7.0, parking="street_side"),                        # Strassenrand -> raus
]
d = tempfile.mkdtemp()
json.dump({"elements": parks}, open(d + "/p.json", "w")); json.dump({"elements": rels}, open(d + "/b.json", "w"))
r = subprocess.run([sys.executable, "-I", here + "/build_ruhr_json.py", d + "/p.json", d + "/b.json", d + "/o.json"], capture_output=True, text=True)
print(r.stdout, r.stderr)
o = json.load(open(d + "/o.json"))
ids = {(i["i"], i["m"], i["k"]) for i in o["items"]}
assert ids == {(10, "essen", "garage"), (12, "essen", "surface"), (13, "voerde-niederrhein", "garage")}, ids
assert o["cities"] == {"essen": "Essen", "voerde-niederrhein": "Voerde"}, o["cities"]
assert "Fremdstadt" in r.stdout
print("OK: Zuordnung, Filter, Format 2")
