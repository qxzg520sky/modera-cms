import os, zipfile, hashlib, json

ROOT = r"C:\Users\Laptop\Doubao\modera-cms-market"
SRC = r"D:\Sofeware\phpstudy_pro\WWW\tempqiyecms\themes\modu"
OUT = os.path.join(ROOT, "themes", "theme-modu.zip")
NAME = "modu"
VERSION = "1.0.0"
TITLE = "墨读小说 · MODU 小说书城模板"
DESC = ("面向长篇小说与连载书城的小说模板：纸白底、墨黑字、朱红 #d83a2e，桌面三栏首页"
        "（作品分类 / 主推轮播与网站公告 / 新书推荐），站长强推六卡、七个分类书籍块、"
        "点击榜与推荐榜侧栏。书库支持连载/完结筛选与按人气、最新、篇幅排序；排行榜含"
        "点击总榜 TOP20、新书榜与编辑推荐榜。作品页按正文 h2 自动生成章节目录与锚点，"
        "支持上一章/下一章、字号调节、夜间模式、阅读进度与阅读位置记忆，另有本地书架。"
        "已与会员插件打通：会员专享书锁定正文并显示会员墙，资料库复用文档库样式并换肤，"
        "充值页可挂卡密与外部购买链接。电脑与手机同一套响应式模板，主题设置可改站名、"
        "副标题、Logo、公告、页脚与代码注入。")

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
