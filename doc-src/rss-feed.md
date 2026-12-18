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

## 模板页脚入口

RSS 是系统功能，不是插件。所有模板都在自己的页脚文件里显式调用了一行 helper：

```php
<?= rss_footer_link() ?>
```

- PC / 手机页脚都有：常规主题放 `_bottom.php` / `mobile/_bottom.php` 的 `</footer>` 前。
- `xichuang` 的页脚在 `_pc_top.php` / `mobile/_m_top.php`，同样已加。
- `weike` 没有 `<footer>` 标签，加在 `.foot` 容器内。
- `suye` 没有独立 bottom 文件，加在 `index.php` / `mobile/index.php` 的页脚里。
- 以后开发新模板，在 `</footer>` 前加这一行即可；忘了加也不会缺入口，系统仍会兜底注入。

模板 helper 输出的是 10px、低透明度、右对齐的小链接「RSS 订阅」，跟随模板页脚背景和文字颜色，不悬浮、不抢眼。

## 系统兜底

系统核心 `App\Service\RssService::inject()` 在 `View::theme()` 渲染完页面后统一处理：

- `<head>` 里补 `<link rel="alternate" type="application/rss+xml">`，阅读器和浏览器能自动发现订阅源。
- 检查页面里是否已有 `modera-rss-foot`；模板已经调用 helper 就不再重复插页脚，但 `<head>` 始终会补。
- 页面没有 footer 标签时，兜底放到 `</body>` 前。
- 后台、接口、RSS 自身不经过这段逻辑。

## 文件

- `app/service/RssService.php`：RSS XML、HTML 注入、绝对地址处理。
- `app/controller/Index.php`：`feed()` 输出。
- `route/app.php`：四个 RSS 路由，并把 `rss` 加入单页 slug 保留字。
- `app/service/View.php`：所有前台模板渲染后调用注入。
