# Modera CMS 模板与模块市场

Modera CMS 的模板、插件和模块下载区。基于 ThinkPHP 8，模板即装即用，插件按需启用；不需要为了一个功能把整套系统改成“开发框架”。

- **模板演示站**：[https://demo1.modera.webfixer.cn/](https://demo1.modera.webfixer.cn/)
- **作者主站 / 线上实例**：[https://www.webfixer.cn/](https://www.webfixer.cn/)
- **Gitee 仓库**：[51iqx/modera-cms](https://gitee.com/51iqx/modera-cms)
- **GitHub 仓库**：[qxzg520sky/modera-cms](https://github.com/qxzg520sky/modera-cms)

> 这个分支是 **Modera CMS 的独立模块下载区**，不是主程序分支。主程序 `main` 默认只带 `default` 模板和 `example` 插件，其余模块从这里按需下载，或在后台“应用市场”在线安装。

## Pulse 浮光志 · SNS 图片动态博客模板

把博客做成一条可以刷新的动态流：左边是个人资料和栏目，中间是焦点大图、五图拼贴、一周排行榜和微博式动态卡片，右边是热门主题、随机推荐和标签云。冷灰底 + 珊瑚红，不走米色文艺风。

| 项目 | 说明 |
| --- | --- |
| 当前版本 | Pulse `1.0.3` |
| 适配 | Modera CMS 1.3.x / ThinkPHP 8 |
| 布局 | 桌面三栏、平板两栏、手机单栏 |
| 作者 | 转眼天涯 |
| 演示站 | [demo1.modera.webfixer.cn](https://demo1.modera.webfixer.cn/) |

### 三步装上

1. 后台「模板主题」上传 `theme-pulse.zip`，点「启用此模板」。
2. 打开「模板设置」，改站点字标、作者、首页文案、导航和强调色，保存。
3. 需要首页大图轮播就安装并启用 `slider` 插件；不需要就跳过，模板会显示自带静态首屏。

> 换模板、改文案、换头像、换导航都在后台表单里完成，不用改代码。只有改页面结构、加新组件才需要动 `themes/pulse/` 里的 HTML / CSS / PHP。

| 桌面端 | 手机端 |
| --- | --- |
| <img src="docs/images/front-desktop.jpg" alt="Pulse 桌面端"> | <img src="docs/images/front-mobile.jpg" alt="Pulse 手机端" width="240"> |

**前台能看到的：**

- 三栏 SNS 布局：资料栏 / 动态流 / 推荐侧栏，平板两栏、手机单栏。
- 首页焦点大图 + 五图拼贴，下面是“一周排行榜”TOP5 和微博式动态流。
- 动态卡片单图右置，多图自动 1:1 九宫格，最多 9 张。
- 文章页带封面、目录、作者卡、收藏、相关阅读和评论；分类、搜索、单页、资料库同一套版式。
- 轮播插件开启时显示后台配置的轮播；停用后自动回到模板自带静态首屏，不会留空壳。

**文章页实拍：**

![Pulse 文章页](docs/images/front-article.jpg)

### 后台到底复不复杂

结论先说：**日常使用不复杂，深度改版才需要前端能力。**

后台不是一堆代码输入框。换模板、改站点字标、换作者名、改首页文案、调强调色、换导航，都是表单；只有改模板结构、写新组件才需要碰 PHP / CSS。

| 要做的事 | 后台怎么操作 | 难度 | 大概时间 |
| --- | --- | --- | --- |
| 安装并启用模板 | 模板主题 → 上传 zip → 启用 → 清缓存 | 低，不需要代码 | 3–5 分钟 |
| 改品牌名、作者、首页文案 | 模板设置，26 项表单 | 低，照着填 | 10 分钟 |
| 发一篇图文 | 文章管理 → 标题 / 封面 / 分类 / 正文 | 低，和普通 CMS 一样 | 5 分钟 |
| 配首页轮播 | 启用轮播插件 → 填图片、标题、链接 | 低，2–5 条即可 | 5 分钟 |
| 换导航和栏目 | 栏目管理建栏目，模板设置留空自动读取 | 低 | 5 分钟 |
| 改页面结构 / 新组件 | 模板文件里改 HTML、CSS、PHP | 中高，需要前端基础 | 按需求 |

> 一句话：会用 WordPress、织梦或帝国后台的人，基本可以直接上手；不会代码也能把站点跑起来。真正需要技术的是二次开发，不是日常发文和换图。

### 后台实拍

后台仪表盘：文章、栏目、单页、插件和快捷入口都在左侧，常用操作不超过两级。

<table>
<tr>
<td width="50%" valign="top"><img src="docs/images/admin-dashboard.jpg" alt="后台仪表盘"></td>
<td width="50%" valign="top"><img src="docs/images/admin-settings.jpg" alt="Pulse 模板设置"></td>
</tr>
</table>

Pulse 模板设置：品牌、作者、首页文案、栏目、强调色、代码注入都在表单里，改完保存即可，换模板不会丢配置。

应用市场：模板和插件在线浏览、下载、安装、升级，已安装模块会自动比对版本。不需要手工解压、改目录。

<p align="center"><img src="docs/images/admin-market.jpg" alt="应用市场" width="920"></p>

### 更多模板

下面这些模板和 Pulse 在同一个市场里，安装方式完全一致。更多效果直接看模板演示站。

![Modera 模板选览](docs/images/templates-gallery.jpg)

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
| Pulse 浮光志 `pulse` | `themes/theme-pulse.zip` | [Gitee](https://gitee.com/51iqx/modera-cms/raw/market/themes/theme-pulse.zip) · [GitHub](https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/themes/theme-pulse.zip) |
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

这里只列常用模板，完整模板清单（共 41 套）以 [catalog.json](https://gitee.com/51iqx/modera-cms/raw/market/catalog.json) 为准；应用市场会按目录自动展示。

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
