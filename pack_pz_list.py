import os, zipfile, hashlib, json

ROOT = os.path.dirname(os.path.abspath(__file__))
BASE = r"D:\Sofeware\phpstudy_pro\WWW\tempqiyecms"
CAT_PATH = os.path.join(ROOT, "catalog.json")

PLUGINS = [{"name": "personalize", "requires": ["member"]}]
THEMES = ["ink", "shuzhai", "pulse", "prism", "xichuang", "webnotes", "modu",
          "aeroblog", "chaoxi", "qiuyu", "suye"]

cat = json.load(open(CAT_PATH, encoding="utf-8"))


def pack(src, out, prefix):
    with zipfile.ZipFile(out, "w", zipfile.ZIP_DEFLATED) as z:
        for root, dirs, files in os.walk(src):
            dirs[:] = [d for d in sorted(dirs) if d not in ("runtime", "__pycache__", "tests", ".git")]
            for fn in sorted(files):
                if fn.startswith(".") or fn.endswith((".pyc", ".tmp", ".pem", ".log")):
                    continue
                full = os.path.join(root, fn)
                rel = os.path.relpath(full, src).replace("\\", "/")
                z.write(full, prefix + "/" + rel)
    data = open(out, "rb").read()
    return data, len(data), hashlib.sha256(data).hexdigest()


def upsert(kind, name, version, size, sha, desc, requires=None):
    item = None
    for it in cat["items"]:
        if it.get("type") == kind and it.get("name") == name:
            item = it
            break
    if item is None:
        item = {"type": kind, "name": name}
        cat["items"].append(item)
    item["version"] = version
    item["size"] = size
    item["sha256"] = sha
    if not item.get("description"):
        item["description"] = desc
    if requires:
        item["requires"] = requires
    return item


for p in PLUGINS:
    name = p["name"]
    src = os.path.join(BASE, "plugins", name)
    manifest = json.load(open(os.path.join(src, "plugin.json"), encoding="utf-8"))
    out = os.path.join(ROOT, "plugins", "plugin-%s.zip" % name)
    data, size, sha = pack(src, out, name)
    upsert("plugin", name, manifest["version"], size, sha, manifest["description"], p.get("requires"))
    print("plugin", name, manifest["version"], size, sha[:12])

for name in THEMES:
    src = os.path.join(BASE, "themes", name)
    manifest = json.load(open(os.path.join(src, "theme.json"), encoding="utf-8"))
    out = os.path.join(ROOT, "themes", "theme-%s.zip" % name)
    data, size, sha = pack(src, out, name)
    desc = manifest.get("description", "")
    upsert("theme", name, manifest["version"], size, sha, desc)
    print("theme", name, manifest["version"], size, sha[:12])

with open(CAT_PATH, "w", encoding="utf-8") as f:
    json.dump(cat, f, ensure_ascii=False, indent=2)
    f.write("\n")
print("items", len(cat["items"]))
