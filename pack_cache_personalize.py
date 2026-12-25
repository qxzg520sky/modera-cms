import os, zipfile, hashlib, json, sys

ROOT = os.path.dirname(os.path.abspath(__file__))
SRC_ROOT = r"D:\Sofeware\phpstudy_pro\WWW\tempqiyecms\plugins"
CAT_PATH = os.path.join(ROOT, "catalog.json")

TARGETS = [
    {
        "name": "cache",
        "title": "缓存优化",
        "requires": None,
    },
    {
        "name": "personalize",
        "title": "千人千面 · 兴趣推荐",
        "requires": ["member"],
    },
]

cat = json.load(open(CAT_PATH, encoding="utf-8"))

for t in TARGETS:
    name = t["name"]
    src = os.path.join(SRC_ROOT, name)
    manifest = json.load(open(os.path.join(src, "plugin.json"), encoding="utf-8"))
    version = manifest["version"]
    desc = manifest["description"]
    out = os.path.join(ROOT, "plugins", "plugin-%s.zip" % name)

    with zipfile.ZipFile(out, "w", zipfile.ZIP_DEFLATED) as z:
        for root, dirs, files in os.walk(src):
            dirs[:] = [d for d in sorted(dirs) if d not in ("runtime", "__pycache__", "tests", ".git")]
            for fn in sorted(files):
                if fn.startswith(".") or fn.endswith((".pyc", ".tmp", ".pem", ".log")):
                    continue
                full = os.path.join(root, fn)
                rel = os.path.relpath(full, src).replace("\\", "/")
                z.write(full, name + "/" + rel)

    data = open(out, "rb").read()
    size = len(data)
    sha = hashlib.sha256(data).hexdigest()

    found = False
    for item in cat["items"]:
        if item["type"] == "plugin" and item["name"] == name:
            item["version"] = version
            item["size"] = size
            item["sha256"] = sha
            item["description"] = desc
            if t["requires"]:
                item["requires"] = t["requires"]
            found = True
            break
    if not found:
        entry = {
            "type": "plugin",
            "name": name,
            "title": t["title"],
            "version": version,
            "author": manifest.get("author", "Modera CMS"),
            "description": desc,
            "file": "plugins/plugin-%s.zip" % name,
            "url": "https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-%s.zip" % name,
            "size": size,
            "sha256": sha,
        }
        if t["requires"]:
            entry["requires"] = t["requires"]
        cat["items"].append(entry)
    print(name, version, size, sha[:12])

with open(CAT_PATH, "w", encoding="utf-8") as f:
    json.dump(cat, f, ensure_ascii=False, indent=2)
    f.write("\n")
