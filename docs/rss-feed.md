# RSS 订阅（2026-12-11）

## 地址

- `https://站点域名/feed`
- `https://站点域名/feed.xml`
- `https://站点域名/rss`
- `https://站点域名/rss.xml`

四个地址输出同一份 RSS 2.0，`Content-Type: application/rss+xml; charset=utf-8`。

## 输出内容

- 最新 20 篇已发布文章，按 ID 倒序。
- 标题、文章链接、发布时间、摘要、完整正文、栏目名、封面。
- 正文里的 `/uploads/...` 等站内地址自动补成绝对地址，阅读器里图片不会裂。
- 栏目同时包含主栏目和 `tp_article_category` 透视表里的副栏目。
- 阅读器请求带语言前缀时，文章链接按当前永久链接前缀生成。

## 全站入口

RSS 不依赖主题文件，也不是插件，由系统核心 `App\Service\RssService::inject()` 在 `View::theme()` 渲染完页面后统一注入：

- `<head>` 里补 `<link rel="alternate" type="application/rss+xml">`，阅读器和浏览器能自动发现订阅源。
- 在页面最后一个 `</footer>` 内补一条 10px 的页脚小链接「RSS 订阅」，跟随模板页脚背景和文字颜色，右对齐、低透明度、不悬浮。
- 注入做了幂等判断，同一页不会出现两个入口。
- 后台、接口、RSS 自身不经过这段逻辑。
- 所有现有模板、手机模板以及以后新安装的模板都自动生效，不用逐个改主题文件。

## 文件

- `app/service/RssService.php`：RSS XML、HTML 注入、绝对地址处理。
- `app/controller/Index.php`：`feed()` 输出。
- `route/app.php`：四个 RSS 路由，并把 `rss` 加入单页 slug 保留字。
- `app/service/View.php`：所有前台模板渲染后调用注入。
