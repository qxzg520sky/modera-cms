import hashlib
import json
import os
import zipfile

SRC = r'D:\Sofeware\phpstudy_pro\WWW\tempqiyecms\themes\morn'
MARKET = r'D:\Sofeware\phpstudy_pro\WWW\_market_aeroblog'
ZIP = os.path.join(MARKET, 'themes', 'theme-morn.zip')

meta = json.load(open(os.path.join(SRC, 'theme.json'), encoding='utf-8'))
name = meta['name']

with zipfile.ZipFile(ZIP, 'w', zipfile.ZIP_DEFLATED) as z:
    for root, dirs, files in os.walk(SRC):
        dirs.sort()
        for f in sorted(files):
            path = os.path.join(root, f)
            rel = os.path.relpath(path, SRC).replace('\\', '/')
            z.write(path, name + '/' + rel)

size = os.path.getsize(ZIP)
sha = hashlib.sha256(open(ZIP, 'rb').read()).hexdigest()

cat_path = os.path.join(MARKET, 'catalog.json')
cat = json.load(open(cat_path, encoding='utf-8'))
items = cat['items']

entry = {
    'type': 'theme',
    'name': name,
    'title': meta['title'],
    'version': meta['version'],
    'author': meta.get('author', 'Modera CMS'),
    'description': meta.get('description', ''),
    'file': 'themes/theme-%s.zip' % name,
    'url': 'https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-%s.zip' % name,
    'size': size,
    'sha256': sha,
}

found = False
for i, it in enumerate(items):
    if it.get('type') == 'theme' and it.get('name') == name:
        items[i] = entry
        found = True
        break
if not found:
    items.insert(0, entry)

cat['items'] = items
json.dump(cat, open(cat_path, 'w', encoding='utf-8'), ensure_ascii=False, indent=2)
print('zip', size, 'sha', sha, 'updated' if found else 'added')
