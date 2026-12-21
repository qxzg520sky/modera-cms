import os, zipfile, hashlib, json

ROOT = os.path.dirname(os.path.abspath(__file__))
SRC = r"D:\Sofeware\phpstudy_pro\WWW\tempqiyecms\plugins\payment"
OUT = os.path.join(ROOT, "plugins", "plugin-payment.zip")
VERSION = "1.0.0"
DESC = (
    "支付网关插件：微信支付 V3 Native 扫码、支付宝当面付扫码，统一支付订单、回调验签与业务通知。"
    "会员插件充值页检测到可用通道后自动出现“微信在线支付 / 支付宝在线支付”，用户扫码付款成功即自动加余额或积分，"
    "不用站长再点审核；已支付但业务未入账的订单后台一键补通知。需要企业/个体户商户号与对应密钥，"
    "不配置密钥时不影响会员插件原有线下转账人工审核流程。"
)

with zipfile.ZipFile(OUT, "w", zipfile.ZIP_DEFLATED) as z:
    for root, dirs, files in os.walk(SRC):
        dirs[:] = [d for d in sorted(dirs) if d not in ("runtime", "__pycache__")]
        for fn in sorted(files):
            if fn.startswith(".") or fn.endswith((".pyc", ".tmp", ".pem")):
                continue
            full = os.path.join(root, fn)
            rel = os.path.relpath(full, SRC).replace("\\", "/")
            z.write(full, "payment/" + rel)

data = open(OUT, "rb").read()
cat_path = os.path.join(ROOT, "catalog.json")
cat = json.load(open(cat_path, encoding="utf-8"))
found = False
for item in cat["items"]:
    if item["type"] == "plugin" and item["name"] == "payment":
        found = True
        item["version"] = VERSION
        item["size"] = len(data)
        item["sha256"] = hashlib.sha256(data).hexdigest()
        item["description"] = DESC
        item.setdefault("requires", ["member"])
if not found:
    cat["items"].append({
        "type": "plugin",
        "name": "payment",
        "title": "支付网关（微信支付 V3 + 支付宝当面付）",
        "version": VERSION,
        "author": "Modera CMS",
        "description": DESC,
        "file": "plugins/plugin-payment.zip",
        "url": "https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-payment.zip",
        "size": len(data),
        "sha256": hashlib.sha256(data).hexdigest(),
        "requires": ["member"],
    })
json.dump(cat, open(cat_path, "w", encoding="utf-8"), ensure_ascii=False, indent=2)
open(cat_path, "a", encoding="utf-8").write("\n")
print("payment", len(data), hashlib.sha256(data).hexdigest()[:12])
