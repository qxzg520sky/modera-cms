import os, zipfile, hashlib, json

ROOT = r"C:\Users\Laptop\Doubao\modera-cms-market"
SRC = r"D:\Sofeware\phpstudy_pro\WWW\tempqiyecms\themes\modu"
OUT = os.path.join(ROOT, "themes", "theme-modu.zip")
NAME = "modu"
VERSION = "1.1.0"
TITLE = "墨读小说 · MODU 小说书城模板"
DESC = ("书籍直接来自文档库的小说主题：一本小说就是一份可在线阅读、可下载的 TXT 文档，"
        "后台文档库发布即上架。纸白底、墨黑字、朱红 #d83a2e，桌面三栏首页（作品分类 / 主推轮播与"
        "网站公告 / 新书推荐），站长强推六卡、七个分类书籍块、点击榜与篇幅榜侧栏。书库按分类、"
        "连载状态、人气/最新/篇幅筛选并支持搜索；书页把文档正文里的「第X章」解析成章节目录，"
        "支持上一章/下一章、字号调节、夜间模式、阅读进度、阅读位置记忆与本地书架，整本文档可下载。"
        "已与会员插件打通：会员专享书锁定正文并显示会员墙，充值/卡密/余额入口在站头。"
        "电脑与手机同一套响应式模板，主题设置可改站名、副标题、Logo、公告、页脚与代码注入。")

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
    "file": "themes/theme-modu.zip",
    "url": "https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-modu.zip",
    "size": len(data),
    "sha256": digest,
})
json.dump(cat, open(cat_path, "w", encoding="utf-8"), ensure_ascii=False, indent=2)
open(cat_path, "a", encoding="utf-8").write("\n")
print(NAME, len(data), digest[:12], "themes:", sum(1 for i in cat["items"] if i.get("type")=="theme"))
