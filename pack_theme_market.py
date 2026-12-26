"""把 themes/<name> 打包成市场主题包，并更新 catalog.json。

用法：
    python pack_theme_market.py sns bkcafe

版本号、标题、描述直接读主题自己的 theme.json，避免脚本里手写版本忘记同步。
"""
import hashlib
import json
import os
import sys
import zipfile

ROOT = os.path.dirname(os.path.abspath(__file__))
SITE = r"D:\Sofeware\phpstudy_pro\WWW\tempqiyecms"
SKIP_DIRS = {"runtime", "__pycache__", ".git", "node_modules"}


def pack(name: str) -> None:
    src = os.path.join(SITE, "themes", name)
    meta_path = os.path.join(src, "theme.json")
    if not os.path.exists(meta_path):
        raise SystemExit(f"找不到 {meta_path}")
    meta = json.load(open(meta_path, encoding="utf-8"))
    version = str(meta.get("version", "")).strip()
    if not version:
        raise SystemExit(f"{name} theme.json 缺 version")

    out = os.path.join(ROOT, "themes", f"theme-{name}.zip")
    with zipfile.ZipFile(out, "w", zipfile.ZIP_DEFLATED) as z:
        for root, dirs, files in os.walk(src):
            dirs[:] = [d for d in sorted(dirs) if d not in SKIP_DIRS]
            for fn in sorted(files):
                if fn.startswith(".") or fn.endswith((".pyc", ".tmp", ".log")):
                    continue
                full = os.path.join(root, fn)
                rel = os.path.relpath(full, src).replace("\\", "/")
                z.write(full, f"{name}/{rel}")

    data = open(out, "rb").read()
    digest = hashlib.sha256(data).hexdigest()

    cat_path = os.path.join(ROOT, "catalog.json")
    cat = json.load(open(cat_path, encoding="utf-8"))
    hit = None
    for item in cat["items"]:
        if item.get("type") == "theme" and item.get("name") == name:
            hit = item
            break
    if hit is None:
        raise SystemExit(f"catalog.json 里没有 theme:{name} 这一项")

    hit["version"] = version
    hit["size"] = len(data)
    hit["sha256"] = digest
    hit["title"] = meta.get("title", hit.get("title", name))
    hit["author"] = meta.get("author", hit.get("author", ""))
    hit["description"] = meta.get("description", hit.get("description", ""))
    hit["file"] = f"themes/theme-{name}.zip"
    cat["updated_at"] = __import__("datetime").datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    with open(cat_path, "w", encoding="utf-8") as fh:
        json.dump(cat, fh, ensure_ascii=False, indent=2)
        fh.write("\n")

    print(f"{name} {version} {len(data)}B sha256={digest[:12]}")


if __name__ == "__main__":
    names = sys.argv[1:] or ["sns"]
    for n in names:
        pack(n)
