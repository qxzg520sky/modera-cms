import os, zipfile, hashlib, json
SRC=r"D:\phpstudy_pro\WWW\tempqiyecms\plugins\member"
OUT=r"D:\phpstudy_pro\WWW\tempqiyecms-market\plugins\plugin-member.zip"
with zipfile.ZipFile(OUT,"w",zipfile.ZIP_DEFLATED) as z:
    for root,dirs,files in os.walk(SRC):
        dirs[:]=[d for d in sorted(dirs) if d not in ("runtime","__pycache__")]
        for fn in sorted(files):
            if fn.startswith(".") or fn.endswith((".pyc",".tmp")): continue
            full=os.path.join(root,fn); rel=os.path.relpath(full,SRC).replace("\\","/")
            z.write(full,"member/"+rel)
d=open(OUT,"rb").read()
cat=json.load(open("catalog.json",encoding="utf-8"))
for i in cat["items"]:
    if i["name"]=="member" and i["type"]!="theme":
        i["version"]="1.1.5"; i["size"]=len(d); i["sha256"]=hashlib.sha256(d).hexdigest()
        i["description"]="企业会员管理：会员资料、等级折扣、余额、积分、收货地址、业务员归属、Excel 导入导出、累计消费自动升级。前台入口全部由插件钩子输出，停用即隐藏。（1.1.5：页头内联挂载点支持最美 zuimei 与安曙达 anshuda 主题，登录/注册与头像菜单直接放在导航右侧）"
json.dump(cat,open("catalog.json","w",encoding="utf-8"),ensure_ascii=False,indent=2)
open("catalog.json","a",encoding="utf-8").write("\n")
print("member",len(d),hashlib.sha256(d).hexdigest()[:12])
