import os, zipfile, hashlib, json

ROOT = r"C:\Users\Laptop\Doubao\modera-cms-market"
SRC = r"D:\Sofeware\phpstudy_pro\WWW\tempqiyecms\themes\prism"
OUT = os.path.join(ROOT, "themes", "theme-prism.zip")
NAME = "prism"
VERSION = "1.0.0"
TITLE = "PRISM 棱镜 · 新闻杂志与深度报道模板"
DESC = ("为媒体、独立杂志与内容团队做的新闻杂志主题：近黑油墨 + 纯白纸面 + 信号红，"
        "衬线标题与细线分隔的编辑部气质。顶部日期栏 + 期号、报头 + 吸顶栏目导航（中英双行、红色下划线）、"
        "大图三帧轮播（缩略图分页 + 计数）、编辑精选侧栏与本期专题、两列文章网格 + 热门榜单/栏目计数/订阅卡、"
        "一大两小的栏目带、继续阅读行列表与深色巨型字页脚；文章页首字下沉、引文块、相关阅读、热门与订阅侧栏、上下篇；"
        "分类页含面包屑、搜索、子栏目筛选、三列网格、分页与继续浏览栏目；关于页带创刊数据，联系页四宫格 + 常见问题。"
        "电脑、平板与手机同一套响应式模板，主题设置可改品牌名、口号、期号、联系方式与代码注入。")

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
    "file": "themes/theme-prism.zip",
    "url": "https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-prism.zip",
    "size": len(data),
    "sha256": digest,
})
json.dump(cat, open(cat_path, "w", encoding="utf-8"), ensure_ascii=False, indent=2)
open(cat_path, "a", encoding="utf-8").write("\n")
print(NAME, len(data), digest[:12], "themes:", sum(1 for i in cat["items"] if i.get("type") == "theme"))
