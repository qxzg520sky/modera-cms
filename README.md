# Modera 模块下载分支

这个分支是 **Modera CMS 的独立模块下载区**，不是主程序分支。主程序 `main` 分支默认只带：

- `themes/default`：默认企业模板
- `plugins/example`：示例插件
- `modules/store/plugin-example.zip`：示例插件包

其余插件和模板不再放进主程序的 `modules/store`，避免克隆或下载主程序时被迫带走全部模块。需要什么，从这个分支单独下载，或者安装“应用市场”插件后在线获取。

## 应用市场插件

应用市场是独立插件，默认不安装。先下载：

- Gitee：[plugin-market.zip](https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-market.zip)
- GitHub：[plugin-market.zip](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/plugins/plugin-market.zip)

然后在后台“模块中心”上传 zip 安装，到“插件扩展”启用，左侧会出现“应用市场”。应用市场会读取本分支的 `catalog.json`，列出可安装模块并支持下载安装。

## 模块目录

目录文件：

- Gitee：[catalog.json](https://gitee.com/51iqx/modera-cms/raw/market/catalog.json)
- GitHub：[catalog.json](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/catalog.json)

目录里的每个条目都带 `file`、`url`、`size`、`sha256`。应用市场下载后会先校验 sha256，再交给模块中心解压安装。

## 单独下载

插件：

| 模块 | 文件 | 下载 |
| --- | --- | --- |
| AI 写作与知识库 `ai` | `plugins/plugin-ai.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-ai.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/plugins/plugin-ai.zip) |
| 缓存优化 `cache` | `plugins/plugin-cache.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-cache.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/plugins/plugin-cache.zip) |
| 数据库备份 `dbbackup` | `plugins/plugin-dbbackup.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-dbbackup.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/plugins/plugin-dbbackup.zip) |
| 在线客服 `kefu` | `plugins/plugin-kefu.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-kefu.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/plugins/plugin-kefu.zip) |
| 企业会员 `member` | `plugins/plugin-member.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-member.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/plugins/plugin-member.zip) |
| 多语言 `multilang` | `plugins/plugin-multilang.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-multilang.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/plugins/plugin-multilang.zip) |
| 企业商城 `shop` | `plugins/plugin-shop.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-shop.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/plugins/plugin-shop.zip) |
| 轮播广告 `slider` | `plugins/plugin-slider.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-slider.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/plugins/plugin-slider.zip) |
| 访问统计 `stats` | `plugins/plugin-stats.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-stats.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/plugins/plugin-stats.zip) |
| 编辑器切换 `editor` | `plugins/plugin-editor.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-editor.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/plugins/plugin-editor.zip) |

> 商城 `shop` 依赖会员 `member`，请先安装并启用会员插件。

> 编辑器切换 `editor` 依赖主程序 `rich_editor()` 的插件分发能力；最新 `main` 已内置。旧版本需先更新 `app/common.php`，否则启用插件后编辑页仍显示内置 WangEditor。

> AI 写作与知识库 `ai` 依赖主程序 `app/service/ArticleService.php`；请先把主程序更新到 `0888b68` 或更新版本，再安装插件。

模板：

| 模板 | 文件 | 下载 |
| --- | --- | --- |
| 钢铁风 `gangtie` | `themes/theme-gangtie.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-gangtie.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/themes/theme-gangtie.zip) |
| 工业橙 `gangtie2` | `themes/theme-gangtie2.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-gangtie2.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/themes/theme-gangtie2.zip) |
| 视维蓝 `shiwei` | `themes/theme-shiwei.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-shiwei.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/themes/theme-shiwei.zip) |
| 投资集团 `touzi` | `themes/theme-touzi.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-touzi.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/themes/theme-touzi.zip) |
| 为科工业 `weike` | `themes/theme-weike.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-weike.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/themes/theme-weike.zip) |
| 象邦自然 `xiangbang` | `themes/theme-xiangbang.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-xiangbang.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/themes/theme-xiangbang.zip) |
| 唯星工业 `weixing` | `themes/theme-weixing.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-weixing.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/themes/theme-weixing.zip) |
| 墨白博客 `ink` | `themes/theme-ink.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-ink.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/themes/theme-ink.zip) |
| 卡士酸奶 `classykiss` | `themes/theme-classykiss.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-classykiss.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/themes/theme-classykiss.zip) |
| 素野商城 `suye` | `themes/theme-suye.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-suye.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/themes/theme-suye.zip) |

这里只列常用模板，完整模板清单（共 34 套）以 [catalog.json](https://gitee.com/51iqx/modera-cms/raw/market/catalog.json) 为准；应用市场会按目录自动展示。

### 主题安装与 `style.css` 404

主题 zip 的顶层目录必须和 `theme.json` 里的 `name` 一致。以卡士酸奶为例：

```text
theme-classykiss.zip
└── classykiss/
    ├── theme.json
    ├── style.css
    ├── index.php
    ├── page.php
    ├── list.php
    ├── article.php
    ├── _top.php
    ├── _bottom.php
    ├── screenshot.png
    ├── demo-content.sql
    └── README.md
```

解压到 `themes/classykiss/` 后，在后台「模板主题」启用，并清空 `runtime/pagecache/`。主题静态资源统一从 `/theme/文件名` 输出，文件必须放在**主题根目录**，不能放到 `public/theme/`，也不能用 `/themes/classykiss/style.css` 访问。

`/theme/style.css` 404 时按顺序检查：

1. `SELECT value FROM tp_setting WHERE name='theme';` 是否为 `classykiss`。
2. `themes/classykiss/style.css` 是否真实存在，且不是 `classykiss/classykiss/style.css`。
3. 站点根目录是否指向 `public/`；指到项目根目录会让 `/theme/style.css` 直接落到不存在的 `theme/`。
4. `/theme/style.css` 404、`/index.php/theme/style.css` 或 `/index.php?s=/theme/style.css` 200，说明 Apache/Nginx 的 rewrite 没配好。
5. 清空 `runtime/pagecache/` 并强制刷新，排除整页缓存仍输出旧模板。
6. 文件权限至少 `644`，主题目录 `755`。

详细功能、文件职责、二次开发和排查步骤见主题包内的 `classykiss/README.md`，也在仓库中单独提供：[themes/classykiss/README.md](themes/classykiss/README.md)。

### 卡士酸奶 `classykiss` 功能

- 白色固定页头 + 红色「卡」字印 + 六项主导航 + 会员/联系入口，手机端右侧抽屉菜单。
- 首页：原站产品大图首屏、数据条、三图理念、品牌故事数字与混排照片、四产品卡、倾斜三图魅力、下午茶/健康双栏、浅色页脚。
- 单页：产品系列四条交替规格行、魅力四段工艺、美食健康六食谱 + 五条贴士、环境保护、关于时间线、联系坐标卡。
- 列表与文章：品牌活动三列卡片、搜索/分页、文章封面页头、富文本正文、上一篇/下一篇。
- 演示数据：页面 `products/charm/food/environment`、分类 `brandnews`、六篇文章，执行 `demo-content.sql` 即可。


## 自建模块源

`catalog.json` 可以放在任意 HTTP 地址，结构如下：

```json
{
  "name": "Modera Module Market",
  "base": "https://example.com/modules/",
  "items": [
    {
      "type": "plugin",
      "name": "shop",
      "title": "企业商城",
      "version": "1.0.0",
      "file": "plugins/plugin-shop.zip",
      "url": "https://example.com/modules/plugins/plugin-shop.zip",
      "sha256": "……",
      "size": 82973,
      "requires": ["member"]
    }
  ]
}
```

在后台“应用市场 → 市场设置”里把目录地址换成自己的地址即可。

## 安全说明

- 所有模块包只从 `catalog.json` 里声明的 `https` 地址下载，并校验 zip 内的 `plugin.json` / `theme.json` 与目录条目一致。
- 有 `sha256` 时会强制校验；校验失败不会安装。
- 应用市场是后台管理员工具，不会在前台暴露安装入口。

## 模板上架必须带缩略图

市场后台的卡片直接显示模板效果图，缩略图随 `plugin-market.zip` 一起发，**不引用任何外部演示站**，断网或 demo1 关站都不影响。

发布新模板的固定流程：

1. 主题目录里放 `screenshot.png`（市场详情图），并在 `themes/` 打出 `theme-<name>.zip`；
2. 把该模板封面压成 `560px` 宽的 JPG，放到插件源目录 `assets/thumbs/<name>.jpg`（后台通过 `/market/thumb/<name>` 输出）；
3. 重新打 `plugin-market.zip`，更新 `catalog.json` 里的 size 与 sha256；
4. 跑自检，缺图直接拦下：

```bash
python3 tools/market_audit.py
# ✓ 缩略图检查通过 / ✗ 列出缺 screenshot.png 或缺 thumb 的模板，退出码 1
```

缺 `screenshot.png` 或缺 `assets/thumbs/<name>.jpg` 的主题不允许发布，`market_audit.py` 会直接报错。
