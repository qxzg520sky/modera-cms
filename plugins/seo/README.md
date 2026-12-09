# SEO 优化（seo）

给 Modera CMS 用的一整套搜索优化插件：装上去，站点自带 TDK、canonical、结构化数据、站点地图、robots、图片 alt、相关阅读、关键词内链、百度主动推送和 SEO 体检，模板一行都不用改。

## 它解决什么

以前做站，SEO 是散在各处的：模板里手写 `<title>`、`meta description` 经常忘，站点地图靠插件或者手动导，文章发完还得挨个复制链接去百度提交。这个插件把这些收进一个地方：

- 前台 head 由插件统一接管，缺描述、缺关键词自动补；
- sitemap、robots 动态生成，文章一改就变；
- 站内自动铺内链（相关阅读 + 关键词）；
- 百度推送、IndexNow 推送带配额和日志；
- 后台有个体检页，缺什么一眼看出来。

## 安装

1. 后台 → 插件扩展 → 应用市场安装，或者把 `seo/` 整个目录丢进 `plugins/`；
2. 后台 → 插件扩展里启用「SEO 优化」，启用时会自动建两张表：
   - `tp_seo_push_log`：推送记录
   - `tp_seo_keyword`：关键词内链词库
3. 打开「SEO 概览」，确认评分和入口地址都出来了。

> 需要 CMS 核心带整页输出钩子（`app/service/View.php` 里 `plugin_filter('theme_output', $html)`）。插件检测不到会在概览页红条提示，按提示补两行即可，不影响其它插件。

## 前台会多出什么

| 位置 | 内容 |
| --- | --- |
| `<head>` | `<title>`、description、keywords、robots、canonical、og / twitter 卡片、JSON-LD（WebSite、Organization、Article、CollectionPage、BreadcrumbList） |
| 正文上方 | 面包屑（主题自带面包屑时自动跳过，不重复） |
| 正文下方 | 「相关阅读」（同栏目优先，不足补全站） |
| 正文里 | 关键词第一次出现自动加内链，每篇最多 N 处，跳过 `a`/`h1~h6`/脚本 |
| 正文图片 | 只给文章正文里的图片补 `alt`：空 `alt` 按文章标题补，正文外的 logo、导航、页脚、侧栏图一律不动；懒加载仍作用于整页图片 |

标题、描述、关键词的取值顺序：数据库里手写的 `seo_title` / `seo_description` / `seo_keywords` → 摘要 / 正文首段 → 站点配置 → 插件里填的首页文案。所以「先自动、需要时手改」都能满足。

## 对外地址

| 地址 | 说明 |
| --- | --- |
| `/sitemap.xml` | 站点地图索引（sitemapindex） |
| `/sitemap.xml?t=categories` | 首页 + 全部栏目 |
| `/sitemap.xml?t=articles&p=1` | 文章分片，每片条数可配，默认 2000 |
| `/sitemap.xml?t=pages` | 单页 |
| `/sitemap` | 给人看的站点地图页（可被收录，也可 noindex） |
| `/robots.txt` | 动态生成，支持 `{sitemap}` `{site}` `{host}` 占位符 |
| `/{indexnow_key}.txt` | IndexNow 校验文件，自动生成 |

## 百度主动推送

1. 百度搜索资源平台 → 普通收录 → API 提交，拿到 token；
2. 后台「SEO 设置 → 主动推送」填 token 和站点域名（要和平台里绑定的完全一致，不带 `http://`）；
3. 「推送与日志」里推送未推送的地址，或者单条推送；
4. 想每天自动推，宝塔面板建个「访问 URL」计划任务：

```
http://你的域名/seo/push?key=<cron_key>&n=50
```

`cron_key` 在设置页里，`engine=indexnow` 可以改成 IndexNow 推送。返回 `OK 成功 12 条…` 就是推成功了；百度的每日额度一般单站 5000 条，插件把每次的 `remain` 记在日志的说明里。

## IndexNow（Bing / Yandex / 其它支持方）

key 自动生成，文件地址 `/{key}.txt` 插件自己会输出，无需上传；后台点一次「提交 IndexNow」即可。也可以在计划任务里带 `engine=indexnow`。

## 关键词内链

「关键词内链」页维护：关键词 → 跳转地址。文章正文第一次出现时自动加链接，命中次数会累加。

经验：只放核心业务词（5~10 个），别放「我们」「产品」这种泛词，否则满篇是链接，反而被判堆砌。

## SEO 体检

扫出来的问题：文章缺描述 / 标题超过 40 字 / 标题少于 8 字 / 重复标题 / 没有封面 / 正文少于 300 字 / 正文图片缺 alt / 栏目缺描述 / 单页缺描述。每条问题都列了具体条目，点进去直接到后台编辑页；「一键补全文章描述」会用摘要或正文前 130 字写 `seo_description`。

## 站点验证文件

后台填验证码后，这些地址直接可访问：

- `/baidu_verify_<码>.html`
- `/google<码>.html`
- `/BingSiteAuth.xml`

## 常见问题

**改了设置前台没变化？**
页面缓存插件会缓存整页。插件保存设置、关键词变更、体检补描述时都会自动清缓存；如果还不对，点概览页的「清前台缓存」。

**标题里重复出现站点名？**
主题模板自己拼了 `标题 - 站点名`，插件默认保留主题给的标题不二次拼接。想统一格式，把插件设置里「标题分隔符」和首页文案配好即可；主题里手写的 title 会被插件整条替换。

**插件停用 / 卸载会怎样？**
停用：前台 head 回到主题自己输出，sitemap / robots / 推送地址全部 404，页面与未装插件时一致。卸载：删掉 `tp_seo_push_log`、`tp_seo_keyword` 两张表和配置。

**和统计、客服、多语言插件冲突吗？**
不冲突。它只处理 HTML 字符串，不改数据库结构；多语言站点的标题/描述走控制器已经处理过的语言值。

## 目录

```
seo/
├── plugin.json          # 插件元信息 + 后台菜单
├── install.php          # 建表 + 生成 cron/indexnow key
├── uninstall.php        # 删表
├── route.php            # sitemap / robots / 推送 / 验证文件 / 后台路由
├── controller/
│   ├── Front.php        # 前台输出
│   └── Admin.php        # 后台五个页面
├── service/Seo.php      # 全部逻辑：head 改造、sitemap、robots、推送、体检
├── hook/filter_theme_output.php
└── view/                # 概览 / 设置 / 关键词 / 推送 / 体检
```

版本：1.0.0　作者：Modera CMS
