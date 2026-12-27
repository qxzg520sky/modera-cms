import os, zipfile, hashlib, json

ROOT = os.path.dirname(os.path.abspath(__file__))
SRC = r"D:\Sofeware\phpstudy_pro\WWW\tempqiyecms\plugins\member"
OUT = os.path.join(ROOT, "plugins", "plugin-member.zip")
_pj = json.load(open(os.path.join(SRC, "plugin.json"), encoding="utf-8"))
VERSION = _pj.get("version", "0.0.0")
DESC = _pj.get("description", "")

with zipfile.ZipFile(OUT, "w", zipfile.ZIP_DEFLATED) as z:
    for root, dirs, files in os.walk(SRC):
        dirs[:] = [d for d in sorted(dirs) if d not in ("runtime", "__pycache__")]
        for fn in sorted(files):
            if fn.startswith(".") or fn.endswith((".pyc", ".tmp")):
                continue
            full = os.path.join(root, fn)
            rel = os.path.relpath(full, SRC).replace("\\", "/")
            z.write(full, "member/" + rel)

data = open(OUT, "rb").read()
cat_path = os.path.join(ROOT, "catalog.json")
cat = json.load(open(cat_path, encoding="utf-8"))
for item in cat["items"]:
    if item["type"] == "plugin" and item["name"] == "member":
        item["version"] = VERSION
        item["size"] = len(data)
        item["sha256"] = hashlib.sha256(data).hexdigest()
        item["description"] = DESC
json.dump(cat, open(cat_path, "w", encoding="utf-8"), ensure_ascii=False, indent=2)
open(cat_path, "a", encoding="utf-8").write("\n")
print("member", len(data), hashlib.sha256(data).hexdigest()[:12])

