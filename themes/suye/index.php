<?php
include __DIR__ . '/_helpers.php';
$cfg = suye_cfg();
$cats = suye_categories();
$all = suye_products(12);
$new = suye_products(8);
$hot = suye_products(4, 0, true);
if (count($hot) < 4) { $hot = array_slice($all, 0, 4); }
$me = suye_member();
$cartCount = suye_cart_count($me);
$total = count($all);
$pageTitle = $cfg['brand'] . ' ' . $cfg['brand_en'] . ' · 把安静的物件，放进日常';
$seoDesc = '素野 SUYE｜天然材料的家居生活选物：香氛、手作器皿、亚麻织物与木作灯具。小批量手作，满 ¥' . suye_money($cfg['free_ship']) . ' 包邮，30 天无理由退换。';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=1280">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($seoDesc) ?>">
<link rel="icon" href="/theme/assets/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/theme/assets/css/base.css">
<link rel="stylesheet" href="/theme/assets/css/pc.css">
<link rel="stylesheet" href="/theme/assets/css/suye.css">
</head>
<body data-member-native class="pc" data-page="home">

<div class="topbar"><div class="wrap">
  <div class="topbar__l">
    <span>满 ¥<?= suye_money($cfg['free_ship']) ?> 顺丰包邮</span>
    <span>30 天无理由退换</span>
    <span>天然材料 · 小批量手作</span>
  </div>
  <div class="topbar__r">
    <a href="#story">品牌故事</a><i class="sep"></i>
    <a href="<?= $me ? '/member/center' : '/member/login' ?>">会员中心</a><i class="sep"></i>
    <a href="tel:<?= e($cfg['phone']) ?>">客服 <?= e($cfg['phone']) ?></a>
  </div>
</div></div>

<header class="head" id="pcHead"><div class="wrap">
  <a class="logo" href="/"><span class="logo__en"><?= e($cfg['brand_en']) ?></span><span class="logo__cn"><?= e($cfg['brand']) ?></span></a>
  <nav class="nav">
    <a href="/shop">全部商品</a>
    <?php foreach ($cats as $c): ?>
      <a href="/shop?category_id=<?= (int) $c['id'] ?>"><?= e($c['name']) ?></a>
    <?php endforeach; ?>
    <a href="#story">关于素野</a>
  </nav>
  <div class="head__acts">
    <button class="iconbtn" id="btnSearch" aria-label="搜索" type="button"><?= suye_svg('search') ?></button>
    <a class="iconbtn" href="<?= $me ? '/member/center' : '/member/login' ?>" aria-label="账户"><?= suye_svg('user') ?></a>
    <a class="iconbtn" href="/shop/cart" aria-label="购物袋"><?= suye_svg('bag') ?>
      <?php if ($cartCount > 0): ?><span class="badge"><?= $cartCount > 99 ? '99+' : $cartCount ?></span><?php endif; ?>
    </a>
  </div>
</div></header>

<div class="searchbar" id="searchBar"><div class="wrap">
  <form action="/shop" method="get">
    <input type="search" name="keyword" placeholder="搜索商品、材质或香调…" aria-label="搜索">
    <button type="submit" class="btn btn--line" style="height:44px">搜索</button>
  </form>
  <div class="hint"><b>热门</b><a href="/shop?keyword=香薰">香薰</a><a href="/shop?keyword=亚麻">亚麻</a><a href="/shop?keyword=黄铜">黄铜</a><a href="/shop?keyword=台灯">台灯</a></div>
</div></div>

<main>
  <section class="hero">
    <div class="hero__text">
      <div class="eyebrow">AW / 26 &nbsp;·&nbsp; 冬日居所系列</div>
      <h1>把日子过得<br>慢一点，<em>素一点</em></h1>
      <p>天然亚麻、手作粗陶、会氧化的黄铜，还有一盏开了就不想关的台灯。我们只做能用很久的东西。</p>
      <div class="hero__acts">
        <a class="btn btn--dark" href="/shop">进入选物</a>
        <a class="btn btn--line" href="#story">品牌故事</a>
      </div>
      <div class="hero__meta">
        <div><b><?= $total ?></b><span>在售物件</span></div>
        <div><b>4</b><span>合作工坊</span></div>
        <div><b>30<small style="font-size:12px">天</small></b><span>无理由退换</span></div>
      </div>
    </div>
    <div class="hero__media">
      <img src="/theme/assets/img/scene-living.jpg" alt="素野冬日居所：亚麻沙发、羊毛盖毯与亚麻台灯">
      <div class="hero__v">SUYE — WINTER 2026</div>
      <div class="hero__badge">
        <b>冬日居所 · 全 <?= $total ?> 件</b>
        <span><a href="/shop" style="color:inherit">VIEW COLLECTION →</a></span>
      </div>
    </div>
  </section>

  <div class="marquee" id="marquee" aria-hidden="true"></div>

  <section class="section">
    <div class="wrap">
      <div class="sec-head">
        <div><span class="eyebrow">CATEGORIES</span><h2>按房间，慢慢挑</h2></div>
        <a class="link-u" href="/shop">全部商品 <?= suye_svg('arrow') ?></a>
      </div>
      <div class="cats" id="homeCats">
        <?php foreach ($cats as $c): ?>
          <a class="cat" href="/shop?category_id=<?= (int) $c['id'] ?>">
            <div class="cat__img"><img src="/theme/assets/img/<?= e(['suye-aroma'=>'p01-candle.jpg','suye-vessel'=>'p06-kettle.jpg','suye-textile'=>'p07-pillow.jpg','suye-wood'=>'p11-lamp.jpg'][$c['slug']] ?? 'scene-living.jpg') ?>" alt="<?= e($c['name']) ?>"></div>
            <div class="cat__mask"></div>
            <span class="cat__go"><?= suye_svg('arrow') ?></span>
            <div class="cat__txt"><em><?= e(suye_cat_en((string) $c['slug'])) ?></em><b><?= e($c['name']) ?></b><small><?= suye_cat_count((int) $c['id']) ?> 件 · 慢慢挑</small></div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top:0">
    <div class="wrap">
      <div class="sec-head">
        <div><span class="eyebrow">NEW ARRIVAL</span><h2>本季新品</h2><p>每批次不超过 200 件，卖完要等下一炉窑。</p></div>
        <a class="link-u" href="/shop">全部新品 <?= suye_svg('arrow') ?></a>
      </div>
      <div class="grid" id="homeNew">
        <?php foreach ($new as $p): ?><?= suye_card($p, $me, $cats) ?><?php endforeach; ?>
      </div>
      <?php if (!$new): ?><div class="empty" style="padding:60px 0"><h3>商品还在上架</h3><p>去后台商城添加第一件素野选物。</p></div><?php endif; ?>
    </div>
  </section>

  <div class="wrap">
    <section class="story" id="story">
      <div class="story__img">
        <div class="frame"><img src="/theme/assets/img/scene-fabric.jpg" alt="羊毛盖毯与亚麻布的织物肌理"></div>
        <div class="stamp"><div><b>2019</b><span>SINCE</span></div></div>
      </div>
      <div class="story__txt">
        <span class="eyebrow">OUR WAY</span>
        <h2>不追流行，<br>只把材料选对</h2>
        <p>素野从一间在景德镇的小工作室开始。我们和四位匠人合作，做陶、做木、做织物，也用他们的边角料做包装填充。</p>
        <p>没有大 logo，没有季节限定的话术。你买回去的杯子会有手作的纹路，黄铜壶会慢慢氧化成暖褐色——这些变化，我们觉得才是好看的部分。</p>
        <div class="story__stats">
          <div><b>100%</b><span>天然材料</span></div>
          <div><b>4</b><span>合作工坊</span></div>
          <div><b>48h</b><span>出库时间</span></div>
        </div>
      </div>
    </section>
  </div>

  <section class="banner">
    <img src="/theme/assets/img/scene-desk.jpg" alt="木桌上的黄铜手冲壶、玻璃分享壶与香薰蜡烛">
    <div class="banner__in">
      <div class="eyebrow">EDITOR'S PICK · 晨间十分钟</div>
      <h2>给自己冲一杯，<br>再开始这一天</h2>
      <p>黄铜细口壶、耐热分享壶、手作粗陶杯——一套用得越久越顺手的器物。</p>
      <a class="btn btn--white" href="/shop?category_id=<?= (int) ($cats[1]['id'] ?? 0) ?>">看器皿系列</a>
    </div>
  </section>

  <section class="section--tight">
    <div class="wrap"><div class="srv" id="homeSrv">
      <div><em>01</em><b>满 ¥<?= suye_money($cfg['free_ship']) ?> 包邮</b><span>顺丰/京东随机，48 小时内出库</span></div>
      <div><em>02</em><b>30 天无理由</b><span>不影响二次销售即可退换</span></div>
      <div><em>03</em><b>天然材料</b><span>无合成香精、无工业涂层</span></div>
      <div><em>04</em><b>匠人小批量</b><span>每批次不超过 200 件</span></div>
    </div></div>
  </section>

  <section class="news">
    <div class="wrap">
      <h2>每月一封信，只写新品与手工的事</h2>
      <p>不群发促销，一个月最多一封。随时可以退订。</p>
      <form onsubmit="return false">
        <input type="email" placeholder="你的邮箱" aria-label="邮箱">
        <button type="button" id="btnNews">订阅 →</button>
      </form>
      <small>已有 3,842 人订阅 · 我们不会把你的邮箱给别人</small>
    </div>
  </section>
</main>

<footer class="foot"><div class="wrap">
  <div class="foot__grid">
    <div class="foot__brand">
      <a class="logo" href="/"><span class="logo__en"><?= e($cfg['brand_en']) ?></span><span class="logo__cn"><?= e($cfg['brand']) ?></span></a>
      <p>把安静的物件，放进日常。我们只做能用很久的东西：天然材料、小批量手工、不加多余装饰。</p>
      <div class="tel"><span>客服热线 9:00–21:00</span><?= e($cfg['phone']) ?></div>
    </div>
    <div><h4>商品分类</h4><ul>
      <?php foreach ($cats as $c): ?><li><a href="/shop?category_id=<?= (int) $c['id'] ?>"><?= e($c['name']) ?></a></li><?php endforeach; ?>
      <li><a href="/shop">全部商品</a></li>
    </ul></div>
    <div><h4>购物帮助</h4><ul>
      <li><a href="/shop/cart">我的购物袋</a></li>
      <li><a href="/shop/orders">我的订单</a></li>
      <li><a href="/shop/after-sales">售后服务</a></li>
      <li><a href="/member/center">会员中心</a></li>
    </ul></div>
    <div><h4>关于我们</h4><ul>
      <li><a href="#story">品牌故事</a></li>
      <li><a href="mailto:<?= e($cfg['mail']) ?>"><?= e($cfg['mail']) ?></a></li>
      <li><a href="tel:<?= e($cfg['phone']) ?>"><?= e($cfg['phone']) ?></a></li>
      <li><a href="/p/about">线下展厅</a></li>
    </ul></div>
  </div>
  <div class="foot__bar"><span>© 2019–2026 <?= e($cfg['brand_en']) ?> <?= e($cfg['brand']) ?> · <?= e($cfg['addr']) ?></span>
    <span class="pay"><span>微信支付</span><span>支付宝</span><span>银联</span><span>顺丰</span></span>
  </div>
</div><?= rss_footer_link() ?>

<div class="modera-powered" style="display:block;width:100%;clear:both;padding:12px 16px 16px;text-align:center;font-size:12px;line-height:1.6;opacity:.75;">Powered by <a href="https://modera.webfixer.cn/" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline">Modera CMS</a></div>
</footer>

<script src="/theme/assets/js/suye.js"></script>
<?= plugin_hook('front_footer') ?>
</body>
</html>


