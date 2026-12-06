import json
ours=json.load(open("cat_ours.json",encoding="utf-8")); theirs=json.load(open("cat_theirs.json",encoding="utf-8"))
def key(i): return i.get("name")
om={key(i):i for i in ours["items"]}; tm={key(i):i for i in theirs["items"]}
merged=[]
seen=set()
# theirs order first (newest additions), then ours extras
for i in theirs["items"]:
    n=key(i); merged.append(i); seen.add(n)
for i in ours["items"]:
    n=key(i)
    if n in seen: continue
    merged.append(i); seen.add(n)
out={"items":merged,"updated_at":"2026-12-05"}
json.dump(out,open("catalog.json","w",encoding="utf-8"),ensure_ascii=False,indent=2)
open("catalog.json","a",encoding="utf-8").write("\n")
print(len(merged), [ (i["name"],i["version"]) for i in merged if i["name"] in ("hunsha","classykiss")])
