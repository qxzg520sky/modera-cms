# 卡士酸奶 CLASSY·KISS · Modera CMS 主题源码说明

模板标识：`classykiss`　版本：`1.1.1`　作者：Modera CMS

按卡士 CLASSY·KISS 原站优化仿制的白底企业官网主题。保留原站白色页头、居中金线标题、产品大图、三图理念/魅力、品牌故事、四条产品线、下午茶与健康双栏、浅色页脚；重做字体、留白、响应式与页面交互。

> 这个主题的所有静态资源都放在**主题根目录**，由 Modera CMS 的 `/theme/{文件名}` 路由统一输出。不要放到 `public/theme/`，也不要改成 `/themes/classykiss/style.css`。绝大多数 `style.css` 404 都是这个路径约定或站点根目录配置错了。

## 1. 安装与启用

1. 把 `theme-classykiss.zip` 解压到：
   ```text
   themes/classykiss/
   ```
   zip 的顶层目录必须叫 `classykiss`，里面直接是 `theme.json`、`index.php`、`style.css` 等文件。
2. 后台进入 **模板主题**，找到「卡士酸奶」并启用。
3. 需要演示内容时，在数据库里执行 `demo-content.sql`；不需要就跳过，前台会用空列表兜底。
4. 清空整页缓存：
   ```text
   runtime/pagecache/
   ```
5. 访问首页，确认页面能拿到 `style.css`：
   ```bash
   curl -I https://你的域名/theme/style.css
   ```
   正常应返回 `200` 和 `Content-Type: text/css`。

主题启用后，`tp_setting` 里应有：

```sql
SELECT value FROM tp_setting WHERE name = 'theme';
-- classykiss
```

演示数据 `demo-content.sql` 会写入页面 `products / charm / food / environment`、分类 `brandnews`、六篇品牌文章，并把 `theme` 设为 `classykiss`。脚本使用固定 ID（页面 15–18、分类 17、文章 53–58），在已有站点的测试库上可重复执行；正式站执行前仍建议先备份数据库。

## 2. 文件结构与职责

```text
classykiss/
├─ theme.json              模板名称、版本、说明、后台缩略图
├─ screenshot.png          后台模板卡片缩略图，1200×800
├─ _top.php                HTML 头、SEO、白色页头、六项导航、移动抽屉、主题辅助函数
├─ _bottom.php             浅色页脚、插件样式收敛、移动菜单/滚动/入场动画 JS
├─ index.php               首页：产品大图、数据条、理念、品牌故事、产品、魅力、下午茶/健康
├─ page.php                单页：产品、魅力、美食健康、环保、关于、联系 + 通用页面
├─ list.php                分类列表与搜索结果
├─ article.php             文章详情、封面、正文、上一篇/下一篇
├─ style.css               全站样式；文件后部是 v2.0 白底原站风覆盖与移动端规则
├─ demo-content.sql        演示页面/分类/文章/主题设置
└─ fix-demo.sql            演示内容的 SEO 标题与文章封面修正记录
```

图片资源全部在主题根目录，常见的有：

- `ck-original-hero.webp`：首页原站两罐原态酪乳主图。
- `ck-product.png`、`ck-hour.png`：产品卡透明罐图与餐后一小时瓶装图。
- `ck-lab.webp`、`ck-factory.webp`、`ck-green.webp`：理念三图。
- `ck-pasture.webp`、`ck-probiotic.webp`、`ck-coldchain.webp`：魅力三图。
- `ck-tea.webp`、`ck-health.webp`：下午茶与健康双栏大图。
- `ck-products-hero.webp`、`ck-farm-hero.webp`、`ck-food-hero.webp`、`ck-cta2.webp`：内页横幅。
- `ck-food1.webp` 至 `ck-food6.webp`：美食页六道食谱图。
- `ck-story.webp`、`ck-heritage.webp`：品牌故事绘画与老照片。

## 3. 前台功能

### 全局页头

- 白色固定页头：左侧红色「卡」字方印 + `CLASSY·KISS` 字标 + 副标。
- 六项主导航：首页、产品系列、魅力、美食与健康、品牌活动、环境保护。
- 当前栏目金色下划线 + 莓红文字高亮。
- 右侧「会员中心 / 联系我们」入口。
- 手机端汉堡菜单：右侧抽屉、遮罩、关闭按钮、点击导航自动收起；打开时锁定页面滚动。
- 首页单独覆盖 SEO 标题、关键词与描述，避免和后台默认 SEO 冲突。

### 首页区块

1. **产品大图首屏**：原站 `20160621104700470.jpg` 转换的 `ck-original-hero.webp`，白色页头下全宽展示；左下产品小卡，右下 `SCROLL` 细线。
2. **数据条**：100% 供港标准生牛乳、5 种欧洲进口益生菌、2–6°C 全程冷链、20+ 年只做酸奶。
3. **理念**：浅灰底、居中金线标题，三张图卡（研发、生产线、绿雪工厂）配金棕色标题与说明。
4. **品牌故事**：白底居中标题、两段叙事、四格数字（1999 / 1 / 20+ / 100%）、三张混排照片、居中引语与「读完整品牌故事」按钮。
5. **产品系列**：四张白卡，淡色底、大号产品图、编号、中英名、规格、短说明与「了解详情」；第四张使用原站白色瓶装图。
6. **魅力**：三张照片错落倾斜（实验室 -5°、牧场居中放大、品控 +5°），下方三条金编号说明与入口按钮。
7. **下午茶时光 / 健康贴士**：两等分布局，各自有居中金线标题、英文副题、说明、按钮与大图。
8. **页脚**：浅灰居中，圆形社交图标、金色服务热线、关于/联系/品牌活动/环保链接、地址邮箱、语言切换、版权与备案。

### `page.php` 单页

按 `tp_page.slug` 匹配：

| slug | 页面 | 主要内容 |
| --- | --- | --- |
| `products` | 产品系列 | 四条左右交替产品行：原态酪乳、活菌酸奶、鲜酪乳、餐后一小时；每条含大图、卖点、四格规格表与说明。 |
| `charm` | 魅力 | 四段图文：供港生牛乳、5 种欧洲益生菌、HACCP + ISO9001、2–6°C 全程冷链；底部四格数据条。 |
| `food` | 酸奶美食与健康 | 六道酸奶食谱三列卡片；下方五条健康贴士五列排布。 |
| `environment` | 环境保护 | 环境数据、三段环保行动与工厂/牧场图片。 |
| `about` | 关于卡士 | 大段品牌叙述、1999—2026 时间线、三条信念、工厂图与「看一杯酸奶的完整来处」。 |
| `contact` | 联系我们 | 电话/邮箱/地址/时间列表，深蓝坐标卡（深圳 22.54°N / 114.06°E）与写邮件按钮。 |
| 其他 | 通用页面 | 使用页面标题与正文，自动套同一套页头、面包屑与页脚。 |

每个单页都有独立大图页头、面包屑、英文 kicker；页面 slug 决定 hero 图和文案，找不到时回落到通用页头。

### `list.php` 列表 / 搜索

- 用于「品牌活动」分类、其他栏目列表与 `?kw=` 搜索结果。
- 三列卡片：封面、日期、分类、标题、摘要。
- 空结果提示与分页器；分页由 CMS 的 `pager` 变量输出。
- 列表页统一使用 `ck-products-hero.webp` 作为页头图。

### `article.php` 文章详情

- 文章封面作页头大图；正文内已插入同图时不重复显示封面。
- 正文支持后台富文本 HTML。
- 底部上一篇 / 下一篇，无内容时置灰。
- 文章封面缺省时回落到 `ck-brand1.webp`。

### 交互与兼容

- `data-reveal` 元素进入视口后淡入上移；页脚脚本统一监听，滚动时触发一次。
- 移动菜单、遮罩点击关闭、`Esc` 关闭、打开时 `body.ck-lock` 禁止背景滚动。
- 隐藏 ThinkPHP 右下角调试耗时徽标 `#think_page_trace_open`。
- 收敛客服、登录悬浮块等插件默认皮肤，避免破坏白底版式。
- 桌面 1440、手机 390 双端验收；无横向溢出。

## 4. `style.css` 404 排查

先区分「文件不存在」和「路由/站点根目录不对」：

1. **确认主题已启用**
   ```sql
   SELECT value FROM tp_setting WHERE name = 'theme';
   ```
   必须是 `classykiss`。如果还是 `default`，`/theme/style.css` 会去读默认主题的 CSS，看起来像主题样式没生效。

2. **确认文件真的在主题根目录**
   ```text
   themes/classykiss/style.css
   ```
   不是：
   ```text
   public/theme/style.css
   public/themes/classykiss/style.css
   themes/classykiss/assets/style.css
   ```
   主题静态资源只认主题根目录的平面文件名；`/theme/style.css` 路由会用 `basename()` 取文件名，不支持子目录。

3. **确认站点根目录指向 `public/`**
   Modera CMS 的入口在 `public/index.php`。如果 Apache/Nginx 的 root 指到项目根目录，请求 `/theme/style.css` 会落到项目根下的 `theme/`，直接 404。
   - Apache：站点根目录设为 `.../public`。
   - Nginx：`root .../public;`，并保留 `try_files $uri $uri/ /index.php?$query_string;`。

4. **确认 `/theme/style.css` 走的是主题路由**
   浏览器或命令行访问：
   ```bash
   curl -I https://你的域名/theme/style.css
   curl -I "https://你的域名/index.php/theme/style.css"
   # 或：curl -I "https://你的域名/index.php?s=/theme/style.css"
   ```
   - 第一条 404、第二条 200：伪静态/rewrite 没配好，补 `try_files` 或 Apache `.htaccess`。
   - 两条都 404：主题文件不在 `themes/classykiss/`，或当前主题不是 `classykiss`。
   - 返回 200 但类型是 `text/html`：请求被前台路由接管了，检查服务器是否把 `.css` 也重写到 `index.php`。
   - 正常应为 `200` + `text/css`。

5. **清缓存后再判断**
   ```text
   删除 runtime/pagecache/ 下的缓存文件
   浏览器强制刷新，或访问 /theme/style.css?v=2.0.0
   ```
   CMS 有整页 HTML 缓存，换模板后不清缓存可能仍然输出旧 `_top.php` 和旧 CSS 地址。

6. **权限**
   ```bash
   chmod 644 themes/classykiss/style.css
   chmod 755 themes/classykiss
   ```
   PHP 进程需要能读主题目录；Linux 下目录属主通常是 `www`。

7. **不要改文件名**
   `_top.php` 里固定写的是：
   ```php
   <link rel="stylesheet" href="/theme/style.css?v=2.0.0">
   ```
   把 `style.css` 改成 `main.css` 会 404；要改就连同 `_top.php` 一起改。

8. **检查 zip 包结构**
   ```text
   theme-classykiss.zip
   └── classykiss/
       ├── theme.json
       ├── style.css
       ├── index.php
       └── ...
   ```
   如果解压后变成 `classykiss/classykiss/style.css`，后台安装会找不到主题文件。

## 5. 二次开发

### 改配色

`style.css` 顶部根变量：

```css
--ck-ink: #1c2c4a;    /* 海军蓝 */
--ck-gold: #b08d57;   /* 金线/编号 */
--ck-berry: #8c1f2f;  /* 莓红字标/当前导航 */
```

v2.0 的覆盖规则在文件后部，改色优先改根变量；不要在文件前部旧规则里逐条改，容易被后面的覆盖层盖掉。

### 改图片

把新图放进主题根目录，保持原文件名，或同时修改 `index.php` / `page.php` / `_top.php` 里的 `/theme/...` 路径。图片建议 WebP，宽度 1600–2048；产品透明图用 PNG。

### 改文案

- 首页理念、产品卡、品牌故事数字：`index.php` 顶部的 `$products`、`$beliefs` 数组与正文。
- 内页产品/魅力/美食/环保/关于/联系：`page.php` 顶部的 `$products`、`$features`、`$recipes`、`$tips` 数组。
- 页头导航、页脚链接、SEO：`_top.php`。
- 页面标题映射：`_top.php` 的 `ck_page_title()`。

### 改页面结构

`page.php` 用 `$slug` 分支渲染不同单页；新增页面时在 `$heroMap` 加 slug，并在下方加分支。`list.php` / `article.php` 不要随意改掉 `$articles`、`$row`、`$prev`、`$next` 变量名，这些由 CMS 控制器注入。

## 6. 已知边界

- 主题侧重版式展示，产品参数、品牌数字、食谱和健康贴士写在模板数组里，不是后台可编辑字段；要后台维护需改造成文章/单页或自定义字段。
- 原站主图分辨率有限，首屏保留原站质感，不强行放大成 4K。
- `demo-content.sql` 使用固定 ID，适合演示与新库；已有站点请先备份，或按现有 ID 调整脚本。
- 主题图片、商标和原站版式素材版权归原权利人，商用前替换为自有素材或取得授权。

## 7. 上线检查清单

- [ ] 主题目录是 `themes/classykiss/`，`theme.json` 与 `style.css` 同级。
- [ ] 后台已启用 `classykiss`，`tp_setting.theme=classykiss`。
- [ ] `/theme/style.css` 返回 200 `text/css`。
- [ ] 清空 `runtime/pagecache/`。
- [ ] 首页、产品、魅力、美食健康、环保、关于、联系、品牌活动、文章详情均 200。
- [ ] 桌面 1440、手机 390 无横向溢出，移动菜单可开可关。
- [ ] 演示 SQL 已在目标库执行，或已删除不需要的演示文章。
