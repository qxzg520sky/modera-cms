import os, zipfile, hashlib, json

ROOT = r"C:\Users\Laptop\Doubao\modera-cms-market"
SRC = r"D:\Sofeware\phpstudy_pro\WWW\tempqiyecms\themes\wildtrack"
OUT = os.path.join(ROOT, "themes", "theme-wildtrack.zip")
NAME = "wildtrack"
VERSION = "1.0.0"
TITLE = "WILDTRACK 野径户外 · 户外用品企业模板"
DESC = ("为户外装备、徒步、露营、骑行与滑雪品牌做的企业主题：白底 + 薄荷绿 + 装备橙，"
        "全屏三帧主视觉自动读取置顶产品（产品图 + 型号标题 + 价格规格），超大描边英文水印、"
        "双图错位简介、薄荷绿引述块、四宫格装备系列、选购与售后清单、实测手记三卡与深色页脚。"
        "首屏带原生轮播标记，兼容轮播图插件（可被插件接管，也可独立自动切换）；"
        "产品价格从摘要里的「¥1,280」自动读取，规格自动截取；装备与手记两类自动切换版式。"
        "电脑、平板与手机同一套响应式模板，主题设置可改品牌名、首屏文案、引述、电话邮箱地址与代码注入。")

with zipfile.ZipFile(OUT, "w", zipfile.ZIP_DEFLATED) as z:
    for root, dirs, files in os.walk(SRC):
        dirs[:] = [d for d in sorted(dirs) if d not in ("runtime", "__pycache__")]
        for fn in sorted(files):
            if fn.startswith(".") or fn.endswith((".pyc", ".tmp", ".log")):
                continue
            full = os.path.join(root, fn)
            rel = os.path.relpath(full, SRC).replace("\\", "/")
            z.write(full, NAME + "/" + rel)

data = open(OUT, "rb").read()
digest = hashlib.sha256(data).hexdigest()
cat_path = os.path.join(ROOT, "catalog.json")
cat = json.load(open(cat_path, encoding="utf-8"))
item = None
for it in cat["items"]:
    if it.get("type") == "theme" and it.get("name") == NAME:
        item = it
if item is None:
    item = {"type": "theme", "name": NAME}
    cat["items"].append(item)
item.update({
    "type": "theme",
    "name": NAME,
    "title": TITLE,
    "version": VERSION,
    "author": "转眼天涯",
    "description": DESC,
    "file": "themes/theme-wildtrack.zip",
    "url": "https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-wildtrack.zip",
    "size": len(data),
    "sha256": digest,
})
json.dump(cat, open(cat_path, "w", encoding="utf-8"), ensure_ascii=False, indent=2)
open(cat_path, "a", encoding="utf-8").write("\n")
print(NAME, len(data), digest[:12], "themes:", sum(1 for i in cat["items"] if i.get("type") == "theme"))
