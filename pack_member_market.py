import os, zipfile, hashlib, json

ROOT = os.path.dirname(os.path.abspath(__file__))
SRC = r"D:\Sofeware\phpstudy_pro\WWW\tempqiyecms\plugins\member"
OUT = os.path.join(ROOT, "plugins", "plugin-member.zip")
VERSION = "2.4.0"
DESC = (
    "轻量会员插件：账号、余额、积分、收货地址、订单查询；支持文章/文档会员可见，"
    "文档可按余额或积分单独售卖，会员中心有充值入口，后台人工确认到账，"
    "并可设置微信/支付宝收款说明与收款码。2.4.0 新增充值卡密：后台批量生成并导出 CSV 给淘宝/拼多多自动发卡，买家回站填卡密立即到账；充值页可挂外部商品链接。2.3.0 起可调用支付网关插件在线扫码充值，"
    "付款成功自动到账（不装支付插件时仍走人工审核）；后台“充值审核”菜单带待处理数字角标；"
    "文章只保留会员可见开关，不再出现价格输入框。不做提现，流程保持简单。"
)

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

