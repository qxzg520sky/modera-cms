# 模板设置与文件管理

Modera CMS 1.2.0 起，模板可以像 Typecho 一样带自己的设置面板，后台也能直接改模板文件。

## 1. 模板怎么声明设置项

在 `themes/{模板名}/theme.json` 里加 `config` 数组：

```json
"config": [
  {"name": "logo", "label": "站点 Logo", "type": "image", "default": "", "hint": "留空用默认文字 Logo"},
  {"name": "ad_header", "label": "页头广告", "type": "code", "default": "", "hint": "整段 HTML 原样输出"}
]
```

每个字段支持：

| 字段 | 说明 |
| --- | --- |
| `name` | 模板里读取用的键名，只能字母数字下划线短横线 |
| `label` | 后台显示的中文名 |
| `type` | `text` / `textarea` / `code` / `image` / `select` / `switch` / `number` / `color` |
| `default` | 默认值 |
| `hint` | 字段下面的说明 |
| `options` | `select` 用，格式 `{"值":"显示名"}` |

`image` 字段自带“上传图片”按钮，走系统 `/admin/upload/image`，上传后自动填地址。

## 2. 模板里怎么读设置

```php
<?php if (theme_setting('logo')): ?>
  <img src="<?= e(theme_setting('logo')) ?>" alt="">
<?php endif; ?>

<?= theme_setting('ad_header', '') ?>
```

- `theme_setting($key, $default)` 读当前启用模板的配置。
- 配置存在 `tp_setting` 表，键名 `theme_config_{模板名}`，值是 JSON。
- 换模板不会清掉旧模板的值，切回来还在。
- 想一次拿全部：`theme_config_all()`。

## 3. 后台入口

- 外观 → 模板设置：自动根据 `theme.json` 的 `config` 生成表单。
- 外观 → 模板文件：浏览、编辑、新建、删除当前模板下的文本文件。
- 模板主题列表每一张卡片也有“模板设置”“文件管理”两个按钮，可以给没启用的模板预先配置。

## 4. 文件管理的边界

- 只能操作 `themes/{模板名}/` 里面的文件，`../` 会被拒绝。
- 只允许文本类型：php / phtml / html / css / scss / less / js / mjs / json / txt / md / xml / svg / yml / yaml / ini / conf。
- 单文件最大 4MB，图片等二进制只显示大小，不进编辑器。
- 保存 `.php` 会自动跑 `php -l`，语法错误自动还原上一次内容。
- `theme.json` 可以编辑，但不能删除，防止把模板入口删掉。
- 删除只删单个文件，不递归删目录。

## 5. 缓存

模板设置或模板文件保存后，后台 POST 会触发页面缓存清理。如果用了外部 CDN，记得顺手刷新。

## 6. 新模板必带：RSS 页脚入口

RSS 是系统能力，不是插件。新模板开发时，在 PC / 手机页脚的 `</footer>` 前固定加这一行：

```php
<?= rss_footer_link() ?>
```

- 输出的是 10px、低透明度、右对齐的「RSS 订阅」小链接，跟随当前模板页脚样式，不悬浮。
- 页面里的 `<head>` 发现链接由系统统一补，模板不用管。
- 如果新模板忘了加，系统也会兜底把入口放进最后一个 `</footer>`，但新模板仍应显式写这一行，保持模板自身完整。

