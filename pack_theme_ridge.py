import os, zipfile, hashlib, json

ROOT = r"C:\Users\Laptop\Doubao\modera-cms-market"
SRC = r"D:\Sofeware\phpstudy_pro\WWW\tempqiyecms\themes\ridge"
OUT = os.path.join(ROOT, "themes", "theme-ridge.zip")
NAME = "ridge"
VERSION = "1.0.0"
TITLE = "RIDGE 山脊户外 · 户外装备企业模板"
DESC = ("为户外装备、徒步、露营、骑行与滑雪品牌做的企业主题：深松林绿 #0b1411 + 荧光青柠 #d9ff57，"
        "巨幅山脊首屏、四品类装备矩阵（徒步 / 露营 / 骑行 / 滑雪）、参数优先的产品卡、"
        "暗色「材料与结构」工艺带、实测手记与门店试穿服务区、品牌动态列表。"
        "产品摘要按「参数串｜一句话说明」书写，列表自动拆成参数标签与描述；栏目 slug 支持 "
        "hiking/camping/cycling/ski/field-notes/news，产品类与资讯类自动切换版式。"
        "文章页含参数条、试穿侧栏 CTA、相关阅读与上下篇；单页内置关于（双栏 + 数据）与联系（门店卡 + 坐标图）两套版式。"
        "电脑、平板与手机同一套响应式模板，主题设置可改品牌名、首屏文案、四项数据、电话邮箱地址与代码注入。")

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
    "file": "themes/theme-ridge.zip",
    "url": "https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-ridge.zip",
    "size": len(data),
    "sha256": digest,
})
json.dump(cat, open(cat_path, "w", encoding="utf-8"), ensure_ascii=False, indent=2)
open(cat_path, "a", encoding="utf-8").write("\n")
print(NAME, len(data), digest[:12], "themes:", sum(1 for i in cat["items"] if i.get("type") == "theme"))
