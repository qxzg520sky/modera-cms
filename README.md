# Modera CMS

基于 **ThinkPHP 8.1.4** 的企业建站系统：原生 PHP 模板、主题一键切换、插件模块中心与应用市场，适合企业官网、工厂展示、产品站和中小型内容站。主仓库只保留默认模板、示例插件和应用市场插件，会员、商城、AI 等模块按需从市场安装。

前台：`/`　后台：`/admin`　默认主题：**default**

## 模板市场

50 套原创模板与 16 个市场插件（以 `market` 分支 `catalog.json` 为准），覆盖企业官网、博客、电商、文旅、工业、教育等方向。每套都有独立的桌面端和手机端整页截图：<https://demo1.modera.webfixer.cn/>

### Pulse 浮光志 · SNS 图片动态博客

珊瑚红 + 冷灰底，三栏 SNS 布局：焦点大图、五图拼贴、一周排行榜、微博式九宫格动态卡片；文章页带目录、作者卡、相关阅读和评论。后台 26 项配置都是表单，换文案、换作者、换导航不用改代码。

![Pulse 浮光志首页](docs/images/pulse-home.jpg)

![Pulse 模板设置](docs/images/pulse-admin.jpg)

不同主题（博客、云智、文旅、食品、教育、工业）：

![Modera 不同主题模板](docs/images/pulse-gallery.jpg)

完整的前台手机端、文章页截图、安装步骤和上手难度：[market 分支 README（GitHub）](https://github.com/qxzg520sky/modera-cms/blob/market/README.md) · [Gitee](https://gitee.com/51iqx/modera-cms/blob/market/README.md)

## 为什么用它

- **不依赖第三方模板引擎**：主题就是一组 PHP 文件，复制目录、改 `theme.json` 就能开发新模板。
- **插件即模块包**：插件以 zip 模块包分发，核心示例放在 `modules/store/`，其余通过后台“应用市场”按需安装。
- **自带核心功能**：文章、无限级栏目、单页、SEO、主题切换、插件启停、模块中心、应用市场与在线更新。
- **前台后台同一套数据**：栏目、文章、单页、导航、设置和插件数据全部来自后台，不写死页面。
- **响应式默认主题**：PC、平板、手机共用一套模板；企业主题、博客主题与行业模板从应用市场按需安装。
- **可离线部署**：`vendor/` 已随仓库提供，不装 Composer 也能跑；安装向导自动建表。

## 环境要求

| 项目 | 要求 |
| --- | --- |
| PHP | 8.1 及以上，推荐 8.2 / 8.3（已在 PHP 8.2.9 NTS 实测） |
| 数据库 | MySQL 5.7 / 8.0，字符集 `utf8mb4` |
| Web 服务 | Apache / Nginx / phpStudy 均可 |
| PHP 扩展 | `pdo_mysql`、`mbstring`、`fileinfo`、`zip`、`gd`（图片处理） |
| 目录权限 | `runtime/`、`public/uploads/`、`modules/store/` 可写 |

> 站点根目录必须指向 **`public/`**，不要直接指向项目根目录。

## 快速安装

### 1. 克隆仓库

```bash
git clone https://github.com/qxzg520sky/modera-cms.git
# 或
git clone https://gitee.com/51iqx/modera-cms.git
```

### 2. 配置站点

Apache 直接把网站根目录设为 `public/`，项目自带 `.htaccess`。规则用 ThinkPHP 官方兼容写法 `index.php?s=/$1`，直接读 `$_GET['s']` 取路由，不依赖服务器透传 PATH_INFO，在 mod_php、mod_fcgid/php-cgi、Apache+php-fpm 下都能跑。Nginx 使用：

```nginx
root /path/to/modera-cms/public;
index index.php;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass 127.0.0.1:9000;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
```

### 宝塔 Nginx：静态文件规则截胡动态资源怎么办

宝塔默认生成的站点配置里，通常自带两段静态文件缓存规则：

```nginx
location ~ .*\.(gif|jpg|jpeg|png|bmp|swf)$ {
    expires 30d;
    error_log /dev/null;
    access_log /dev/null;
}

location ~ .*\.(js|css)?$ {
    expires 12h;
    error_log /dev/null;
    access_log /dev/null;
}
```

这两段是**正则 location**，优先级高于普通的 `location /`。主题的 CSS、JS、图片由程序的 `/theme/:file` 路由动态输出，磁盘上并不存在 `public/theme/...`；请求被这两段当成静态文件直接去磁盘找，找不到就返回 404，表现为「首页能打开但没有样式」「部分链接 404」。

判断方法：直接访问 `/theme/style.css` 是 404，而访问 `/index.php?s=/theme/style.css` 能正常返回 CSS，就是这两段静态规则截胡了，不是程序或主题文件损坏。

处理办法二选一：

1. **推荐：保留静态缓存块，给动态资源目录加前缀规则**。在宝塔「网站 → 设置 → 伪静态」里补一条 `^~` 前缀 location，匹配到后不再走后面的正则静态规则（插件动态资源目录按 `/shop/asset/`、`/kefu/asset/`、`/member/asset/` 同补）：

    ```nginx
    location ^~ /theme/ {
        try_files $uri /index.php?s=$uri&$args;
    }

    location / {
        try_files $uri $uri/ /index.php?s=$uri&$args;
    }
    ```

2. **兜底：把这两段静态规则注释或删除**，重载 Nginx。它们只负责设置 `expires` 缓存头和静默日志，删掉不影响网站功能；代价是真实静态文件少了缓存响应头。配置冲突一时难以排查时，用这个办法能先恢复访问。

详细排障过程见 `doc-src/nginx-theme-404.md`。

### 3. 建库并配置 `.env`

```sql
CREATE DATABASE modera_cms DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

复制 `.env.example` 为 `.env`，填写数据库信息：

```ini
APP_DEBUG = false

DB_TYPE = mysql
DB_HOST = 127.0.0.1
DB_NAME = modera_cms
DB_USER = root
DB_PASS = 你的数据库密码
DB_PORT = 3306
DB_CHARSET = utf8mb4
DB_PREFIX = tp_

DEFAULT_LANG = zh-cn
DEFAULT_TIMEZONE = Asia/Shanghai
```

### 4. 打开安装向导

访问：

```text
http://你的域名/admin
```

按提示填写站点名称、管理员账号和密码。安装器会创建数据表、默认栏目、单页和示例文章，然后跳转登录页。

安装完成后建议：

1. 把 `.env` 里的 `APP_DEBUG` 改为 `false`。
2. 在后台“管理员”里修改初始密码。
3. 不要重复访问安装页；已有数据时再次安装不会清空数据，但也没有必要。
4. 生产环境关闭目录列表，定期备份数据库。

## 插件与主题下载

主仓库的 `modules/store/` 只保留两个核心包，避免克隆主程序时一次带走全部模块：

- `plugin-example.zip`：示例插件，安装后用于开发参考。
- `theme-default.zip`：默认企业主题。

其余插件和主题统一放在独立的 `market` 分支，由后台“应用市场”按需下载安装：

- 模块目录：<https://gitee.com/51iqx/modera-cms/raw/market/catalog.json>
- 下载与安装说明：<https://gitee.com/51iqx/modera-cms/blob/market/README.md>

### 安装模块

**方式一：后台应用市场（推荐）**

1. 下载并安装 `plugin-market.zip`（Gitee：<https://gitee.com/51iqx/modera-cms/raw/market/plugins/plugin-market.zip>）。
2. 后台“模块中心”上传安装，再到“插件扩展”启用。
3. 左侧进入“应用市场”，选择插件或主题在线安装。

**方式二：后台上传 zip**

1. 后台打开“模块中心”。
2. 上传 `.zip` 模块包。
3. 上传后会自动解压安装，再到“插件扩展”启用。

> 安装插件时，插件自己的 `install.php` 会建表或加字段；停用/卸载时会按插件声明清理。生产环境操作前先备份数据库。

> AI 写作与知识库 `ai` 依赖主程序 `app/service/ArticleService.php`，请先把主程序更新到 `1.0.4` 或更新版本，再从应用市场安装。

## 主题下载

默认主题 `default` 保留在主仓库；其余响应式主题统一在 `market` 分支，通过应用市场在线安装。插件同理：主仓库只带「示例 example」与「应用市场 market」，SEO 优化 `seo`、会员 `member`、千人千面 `personalize`、缓存 `cache` 等一律从应用市场安装，装完在后台启用。

安装主题和安装插件一样：在应用市场安装，或把 zip 上传到“模块中心”，再到“模板主题”启用。

## 主题源码与静态资源（避免 `style.css` 404）

主题就是 `themes/{name}/` 下的一组 PHP 模板和静态文件，目录名必须与 `theme.json` 的 `name` 一致。静态资源不在 `public/` 下，而是由前台路由 `/theme/{file}` 读取**当前启用主题的根目录**：

```text
themes/classykiss/
├── theme.json
├── style.css
├── index.php
├── page.php
├── list.php
├── article.php
├── _top.php
├── _bottom.php
├── screenshot.png
└── ck-original-hero.webp ...
```

`_top.php` 里的写法是：

```php
<link rel="stylesheet" href="/theme/style.css?v=2.0.0">
```

对应路由为 `route/app.php` 的 `theme/:file`，控制器 `app/controller/Index.php::asset()` 会取当前主题并拼出 `themes/{theme}/{file}`。因此必须遵守三条：

1. `style.css` 放在主题根目录，文件名不能改；应用市场安装主题时会校验 `index.php`、`list.php`、`article.php`、`page.php`、`style.css` 齐全，避免残缺包导致前台裸 HTML。
2. 访问地址是 `/theme/style.css`，不是 `/themes/classykiss/style.css`，也不是 `/public/theme/style.css`。
3. 资源路由支持子目录（如 `/theme/assets/css/base.css`，正则 `[\w\.\-\/]+`），禁止 `..` 穿越；当前主题缺失某个文件时会自动回退到 `themes/default/` 下的同名文件，保证回退模板仍有配套样式。

`style.css` 404 的排查顺序：

- `SELECT value FROM tp_setting WHERE name='theme';` 确认当前主题是目标主题。
- 确认 `themes/{当前主题}/style.css` 存在，且 zip 没有解压成 `classykiss/classykiss/style.css`。
- 确认站点根目录指向 `public/`；指到项目根目录会让 `/theme/style.css` 落到不存在的 `theme/`。
- `/theme/style.css` 404、`/index.php/theme/style.css` 或 `/index.php?s=/theme/style.css` 200，说明 Apache/Nginx 的 rewrite 没把请求交给 `index.php`，补 `try_files $uri $uri/ /index.php?$query_string;` 或 `.htaccess`。
- 清空 `runtime/pagecache/` 并强制刷新，避免整页缓存仍输出旧模板。
- 文件权限 `644`、目录 `755`，PHP 进程必须有读权限。

市场里的「卡士酸奶 `classykiss`」是完整示例：白色页头、六导航、产品大图首屏、三图理念、品牌故事、四产品、倾斜三图魅力、下午茶/健康双栏、六类单页、列表与文章详情，演示数据在 `demo-content.sql`。完整说明见市场包内 `classykiss/README.md`。



## 目录结构

```text
app/
  controller/          前台控制器
  controller/admin/    后台控制器（文章、栏目、单页、主题、插件、模块中心、会员等）
  service/             ThemeManager、PluginManager、ModuleMarket、Installer、View
  view/                后台原生 PHP 模板
config/                数据库、缓存、会话、路由等配置
public/                Web 入口，站点根目录指向这里
  static/              后台与公共静态资源
  uploads/             后台上传文件（运行数据，默认不纳入版本库）
route/                 前台与后台路由
themes/                主题源码（仅默认主题 default）
plugins/               插件源码（示例插件 example、应用市场插件 market）
modules/store/         主仓库只放核心模块包（示例插件、默认主题）
runtime/               运行缓存、日志、备份（默认不纳入版本库）
vendor/                ThinkPHP 框架与依赖
```

## 插件包格式

一个合法的插件包结构如下，顶层目录名必须和插件名一致：

```text
plugin-shop.zip
└── shop/
    ├── plugin.json      # 名称、标题、版本、作者、说明、后台菜单
    ├── install.php      # 安装/启用时执行：建表、加字段
    ├── uninstall.php    # 卸载时执行：删表、清数据
    ├── disable.php      # 停用时执行：撤销运行时改动
    ├── route.php        # 插件路由
    ├── controller/      # 前台/后台控制器
    ├── view/            # 插件模板
    └── ...
```

`plugin.json` 最少包含：

```json
{
  "name": "shop",
  "title": "企业商城",
  "version": "1.0.0",
  "author": "Modera CMS",
  "description": "独立商城插件"
}
```

主题包同理，顶层目录下放 `theme.json`、`_top.php`、`_bottom.php`、`index.php`、`list.php`、`article.php`、`page.php` 和 `style.css`。

## 已验证范围

本仓库只保留示例插件与应用市场插件；市场分支中的会员、商城、AI、客服、统计、备份、缓存等模块均已在 PHP 8.2 + MySQL 5.7 环境完成安装与核心流程测试，包括：

- 后台插件入口、配置项、启停与卸载；
- 文章/栏目/单页/轮播/多语言前台联动；
- 会员注册登录、等级折扣、余额、积分、地址与导入导出；
- 商城商品、SKU、购物车、下单、余额支付、积分抵扣、发货、售后与退款；
- 客服会话、留言、后台回复；
- 统计 UV/PV、来路与排行；
- 数据库备份、下载、还原与定时任务；
- 缓存命中、清理与停用还原。

商城“售后审核同意退款”已补写管理员备注，并把补丁包含在 `plugin-shop.zip` 中。

## 开发一个插件

1. 复制 `plugins/example/` 为新目录，例如 `plugins/demo/`。
2. 修改 `plugin.json` 的 `name`、`title`、`version`。
3. 在 `route.php`、`controller/`、`view/` 里写自己的页面。
4. 如需建表，在 `install.php` 里执行 SQL；在 `uninstall.php` 里清理。
5. 后台“模块中心”刷新即可看到；打包时保持“demo/plugin.json”的顶层结构。

## 在线更新

后台 **系统 → 在线更新**（`/admin/update`）可以从 GitHub 或 Gitee 拉取主程序核心更新，不用再登录服务器解压覆盖。

更新范围固定为 `app`、`route`、`config`、`extend`、`error`、`public/static/admin` 和 `version.json`。不会覆盖 `.env`、`uploads/`、`themes/`、`plugins/`、`modules/`、`vendor/`、数据库和运行时数据。

**发布一次新版本**

1. 改完代码后修改 `version.json`：`version` 递增，`release` 写成当天日期（如 `2026-11-28`）。
2. 同时推送到 GitHub 和 Gitee 的 `main` 分支，确认远端 `version.json` 能访问。
3. 后台进入“在线更新”，选更新源和分支，点 **检查更新**。
4. 先点 **试运行差异**，确认“待更新文件”清单没有意外文件。
5. 再点 **立即更新**。系统会先把旧文件打包到 `runtime/update/backup-日期-时间.zip`，然后逐个替换；失败会自动回滚。
6. 页面有异常时，在同一页点 **回滚上次更新** 恢复。

**安全限制**

- 远端提交日期早于本地 `version.json` 的 `release` 时会拒绝更新，防止远端分支落后把本地新功能覆盖掉。
- 远端 `version` 低于本地版本时拒绝更新。
- ZIP 路径穿越、超大包（120MB 上限）、并发更新都会被拒绝；更新过程使用 `flock` 锁。
- 下载支持内置 Mozilla CA（`app/service/cacert.pem`），Windows PHP 没有配置 `curl.cainfo` 也能访问 GitHub。

**注意**

在线更新只适合更新程序核心。主题、插件、模块请继续走“模板主题 / 模块中心”安装；本地二次开发过的 `app`、`route` 文件会被远端同名文件覆盖，更新前先看试运行清单，必要时先提交到 Git。

- 不要提交 `.env`、数据库密码、后台账号密码、`runtime/` 日志和 `uploads/` 用户文件。
- 上线后把 `APP_DEBUG` 设为 `false`。
- 安装完立即修改后台初始密码，并限制 `/admin` 访问来源。
- 定期使用“数据库备份”插件做异地备份。
- 主题中的演示图片仅用于版式展示，商用前请替换为自有素材。

## 许可证

本仓库的业务代码采用 **MIT License**，见 [LICENSE](LICENSE)。

`vendor/` 下的 ThinkPHP 框架及其依赖遵循各自的开源许可证（ThinkPHP 为 Apache-2.0），见 [LICENSE.txt](LICENSE.txt) 与各依赖包内的许可证文件。主题模板仅用于学习与建站参考，模板中涉及的图片、商标和版式素材版权归原权利人，不在 MIT 授权范围内；商用请自行取得授权或替换素材。

## 链接

- GitHub：<https://github.com/qxzg520sky/modera-cms>
- Gitee：<https://gitee.com/51iqx/modera-cms>
- 模块包目录：[GitHub](https://github.com/qxzg520sky/modera-cms/tree/main/modules/store) · [Gitee](https://gitee.com/51iqx/modera-cms/tree/main/modules/store)

