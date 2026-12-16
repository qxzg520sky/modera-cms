#!/usr/bin/env python3
"""上架前自检：模板必须带缩略图。

规则：
1. 每个主题包 themes/theme-<name>.zip 必须包含 screenshot.png（市场详情图）；
2. plugins/plugin-market.zip 内必须有 assets/thumbs/<name>.jpg（后台卡片缩略图）；
3. catalog.json 里每个主题都必须能对上以上两项。

缺任何一项直接退出码 1，用来卡住“没缩略图就发布”的情况。
"""
import json, sys, zipfile, pathlib

root = pathlib.Path(__file__).resolve().parent.parent
catalog = json.loads((root / 'catalog.json').read_text(encoding='utf-8'))
market_zip = zipfile.ZipFile(root / 'plugins/plugin-market.zip')
thumbs = {pathlib.PurePosixPath(n).stem for n in market_zip.namelist()
          if n.startswith('market/assets/thumbs/') and n.endswith('.jpg')}

bad = []
for item in catalog['items']:
    if item.get('type') != 'theme':
        continue
    name = item['name']
    zpath = root / 'themes' / f'theme-{name}.zip'
    if not zpath.is_file():
        bad.append(f'{name}: 主题包缺失 {zpath.name}')
        continue
    inside = zipfile.ZipFile(zpath).namelist()
    if not any(n.endswith('screenshot.png') for n in inside):
        bad.append(f'{name}: 主题包内没有 screenshot.png')
    if name not in thumbs:
        bad.append(f'{name}: 市场插件里没有 assets/thumbs/{name}.jpg')

if bad:
    print('✗ 缩略图检查未通过：')
    print('\n'.join('  - ' + b for b in bad))
    sys.exit(1)
print(f'✓ 缩略图检查通过：{len(thumbs)} 张卡片缩略图，主题截图齐全')
