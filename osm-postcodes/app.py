from fastapi import FastAPI, HTTPException
import subprocess
import tempfile
import os
import requests
import json

app = FastAPI()

# Mapping area names to Geofabrik URLs
AREAS = {
    "centro": {
        "url": "https://download.geofabrik.de/europe/italy/centro-latest.osm.pbf",
        "areaCode": 3
    },
    "isole": {
        "url": "https://download.geofabrik.de/europe/italy/isole-latest.osm.pbf",
        "areaCode": 5
    },
    "nord-est": {
        "url": "https://download.geofabrik.de/europe/italy/nord-est-latest.osm.pbf",
        "areaCode": 2
    },
    "nord-ovest": {
        "url": "https://download.geofabrik.de/europe/italy/nord-ovest-latest.osm.pbf",
        "areaCode": 1
    },
    "sud": {
        "url": "https://download.geofabrik.de/europe/italy/sud-latest.osm.pbf",
        "areaCode": 4
    },
}

@app.get("/regions")
def list_regions():
    return {"areas": list(AREAS.values())}

@app.get("/postcodes/{areaCode}")
def get_postcodes(areaCode: int):
    # Get the area by code
    match = next((name for name, data in AREAS.items() if data["areaCode"] == areaCode), None)
    if not match:
        raise HTTPException(status_code=404, detail="Area code not found")

    url = AREAS[match]["url"]

    with tempfile.TemporaryDirectory() as tmpdir:
        pbf_path = os.path.join(tmpdir, "region.osm.pbf")
        filtered_path = os.path.join(tmpdir, "postcodes.osm.pbf")
        geojson_path = os.path.join(tmpdir, "postcodes.geojson")

        # 1. Download file
        r = requests.get(url, stream=True)
        if r.status_code != 200:
            raise HTTPException(status_code=500, detail="Failed to download PBF")
        with open(pbf_path, "wb") as f:
            for chunk in r.iter_content(chunk_size=8192):
                f.write(chunk)

        # 2. Filter by postcode tags (both common variants)
        subprocess.run([
            "osmium", "tags-filter", pbf_path,
            "n/addr:postcode", "w/addr:postcode", "r/addr:postcode",
            "n/addr:postal_code", "w/addr:postal_code", "r/addr:postal_code",
            "-o", filtered_path
        ], check=True)

        # 3. Export to GeoJSON
        config_path = os.path.join(tmpdir, "config.json")
        config = {
            "format": "geojson",
            "columns": [
                {"name": "id", "type": "id"},
                {"name": "postcode", "type": "tag", "tags": ["addr:postcode", "addr:postal_code"]},
                {"name": "city", "type": "tag", "tags": ["addr:city"]},
                {"name": "district", "type": "tag", "tags": ["addr:district"]},
                {"name": "street", "type": "tag", "tags": ["addr:street"]}
            ]
        }
        with open(config_path, "w") as f:
            json.dump(config, f)

        subprocess.run([
            "osmium", "export", filtered_path,
            "-c", config_path,
            "-f", "geojson",
            "-o", geojson_path
        ], check=True)

        # 4. Parse GeoJSON to JSON dict of unique postcodes
        postcodes = {}
        with open(geojson_path, "r", encoding="utf-8") as f:
            data = json.load(f)
            for feat in data.get("features", []):
                props = feat.get("properties", {})
                pc = props.get("addr:postcode") or props.get("addr:postal_code")
                if pc:
                    if pc not in postcodes:
                        postcodes[pc] = {
                            "cities": set(),
                            "districts": set(),
                            "streets": set()
                        }
                    if props.get("addr:city"):
                        postcodes[pc]["cities"].add(props["addr:city"])
                    if props.get("addr:district"):
                        postcodes[pc]["districts"].add(props["addr:district"])
                    if props.get("addr:street"):
                        postcodes[pc]["streets"].add(props["addr:street"])

        # Convert sets to sorted lists for JSON
        for pc in postcodes:
            postcodes[pc] = {
                "cities": sorted(postcodes[pc]["cities"]),
                "districts": sorted(postcodes[pc]["districts"]),
                "streets": sorted(postcodes[pc]["streets"])
            }

        return {"arae": {"code": areaCode, "tag": match}, "postcodes": postcodes}
