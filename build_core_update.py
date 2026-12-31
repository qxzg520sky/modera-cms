#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
构建主程序在线更新包 dist/modera-update.zip。

版本说明：version.json 的 update.package 指向仓库内这个预打包文件，
后台「系统升级」下载的就是它，而不是整仓压缩包。所以每次改动 app/route/config/
extend/error、default 主题或编辑器等纳入 include 的核心文件后，必须重新跑一遍
本脚本并把新 zip 一并提交，否则线上升级会拿到旧包，出现新旧文件混杂的 500。

用法：
    python build_core_update.py [站点根目录]

默认站点根目录为本脚本所在目录；打包范围严格按 version.json 里的
update.include / update.exclude 执行，不打包 .env、uploads、未纳入 include 的主题插件。
"""
import hashlib
import json
import os
import sys
import zipfile

ROOT = os.path.abspath(sys.argv[1] if len(sys.argv) > 1 else os.path.dirname(os.path.abspath(__file__)))
META = os.path.join(ROOT, "version.json")
OUT = os.path.join(ROOT, "dist", "modera-update.zip")

meta = json.load(open(META, encoding="utf-8"))
include = meta["update"]["include"]
exclude = set(meta["update"].get("exclude", []))

SKIP_DIRS = {"runtime", ".git", "__pycache__", "uploads"}


def collect():
    files = []
    for rel in include:
        if rel in exclude:
            continue
        base = os.path.join(ROOT, rel.replace("/", os.sep))
        if os.path.isfile(base):
            files.append(rel)
            continue
        if not os.path.isdir(base):
            continue
        for dp, dirs, fns in os.walk(base):
            dirs[:] = [d for d in dirs if d not in SKIP_DIRS]
            for fn in fns:
                if fn.endswith((".pyc", ".tmp")):
                    continue
                full = os.path.join(dp, fn)
                relp = os.path.relpath(full, ROOT).replace(os.sep, "/")
                if relp not in exclude:
                    files.append(relp)
    return sorted(set(files))


def main():
    os.makedirs(os.path.dirname(OUT), exist_ok=True)
    files = collect()
    with zipfile.ZipFile(OUT, "w", zipfile.ZIP_DEFLATED, compresslevel=6) as z:
        for rel in files:
            z.write(os.path.join(ROOT, rel.replace("/", os.sep)), rel)
    data = open(OUT, "rb").read()
    digest = hashlib.sha256(data).hexdigest()
    print(f"modera-update.zip  files={len(files)}  size={len(data)}  sha256={digest}")
    print("输出：", OUT)


if __name__ == "__main__":
    main()
