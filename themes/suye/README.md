# 素野 SUYE 家居选物商城 · Modera CMS 主题

模板标识：`suye`　版本：`1.0.3`　作者：转眼天涯 / Modera CMS

按「素野 SUYE」家居选物静态站仿制的电商主题：暖白纸感、宋体大标题、大图与留白；PC 与手机两套独立版式，首页分类、商品、价格、划线价、库存和 SKU 全部读取商城插件真实数据，登录后可加入购物袋、进购物车、结算并创建订单。

## 1. 依赖

必须先安装并启用两个插件：

- `member` 企业会员：前台会员登录、收货地址、余额与积分
- `shop` 企业商城：分类、商品、SKU、购物车、结算、订单

主题只负责首页与商城页面换肤，不修改商城业务逻辑。商城插件 `_head.php` 会自动加载当前主题根目录的 `shop.css`，所以商品详情、购物车、结算、订单页也会自动套素野配色。

## 2. 安装

1. 把 `theme-suye.zip` 解压到 `themes/suye/`，zip 顶层目录必须叫 `suye`。
2. 后台「模板主题」启用「素野 SUYE 家居商城模板」。
3. 清空 `runtime/pagecache/`，避免首页还吐旧主题缓存。
4. 如需演示商品，导入 `demo-content.sql`：

```bash
mysql -u数据库用户 -p 数据库名 < themes/suye/demo-content.sql
```

SQL 会写入 4 个分类、12 个商品、12 个 SKU，并把 `tp_setting.theme` 设为 `suye`。

> 演示 ID 固定为分类 `101–104`、商品 `116–127`、SKU `120–131`，重复执行前会先删掉这批 ID。正式站执行前先备份数据库。

## 3. 商品与分类约定

首页只读取下面 4 个分类 slug，顺序按 `sort desc`：

| slug | 前台名称 |
| --- | --- |
| `suye-aroma` | 香氛 AROMA |
| `suye-vessel` | 器皿 VESSEL |
| `suye-textile` | 织物 TEXTILE |
| `suye-wood` | 木作与光 WOOD & LIGHT |

商品封面在演示 SQL 里指向 `/theme/assets/img/p01…p12`，这些图已随主题打包；换成自己的商品时，在商城后台改成自己的 `/uploads/...` 路径即可。

## 4. 文件结构

```text
suye/
├─ theme.json              主题名称、版本、后台缩略图、品牌配置
├─ screenshot.png          后台模板缩略图，1440×900
├─ _helpers.php            分类、商品、SKU、会员、购物袋数量、商品卡
├─ index.php               PC 首页
├─ mobile/index.php        手机首页（独立 m.css，不走自适应）
├─ shop.css                商城插件页面素野配色；手机购物车表格变卡片
├─ demo-content.sql        4 分类 / 12 商品 / 12 SKU 演示数据
├─ assets/
│  ├─ css/base.css pc.css m.css suye.css
│  ├─ js/                  data.js suye.js
│  └─ img/                 p01…p12 商品图与场景图
```

## 5. 购买链路

- 首页商品卡：已登录输出 `POST /shop/cart/add` 表单，未登录输出 `/member/login?redirect=/shop/product/{id}`。
- 加购成功 302 到 `/shop/cart`。
- 结算页读取会员默认收货地址，提交 `POST /shop/order/create`。
- 订单创建后进入 `/shop/order/{order_no}`，可用会员余额支付。

页面缓存插件已加会员态绕过：登录会员访问首页时不读也不写 HTML 缓存，避免首页被匿名缓存成「登录后购买」。

## 6. 已知范围

当前版本完整套版的是 PC 首页和手机首页；商品详情、购物车、结算、订单页使用商城插件原生模板 + `shop.css` 换肤。文章、分类列表、单页会回落到 `themes/default`。需要全站素野化时，再补 `list.php`、`article.php`、`page.php`。
