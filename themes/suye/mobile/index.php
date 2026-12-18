<?php
include dirname(__DIR__) . '/_helpers.php';
$cfg = suye_cfg();
$cats = suye_categories();
$all = suye_products(12);
$new = suye_products(6);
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
<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#ffffff">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($seoDesc) ?>">
<link rel="icon" href="/theme/assets/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/theme/assets/css/base.css">
<link rel="stylesheet" href="/theme/assets/css/m.css">
<link rel="stylesheet" href="/theme/assets/css/suye.css">
</head>
<body data-member-native class="m" data-page="home">

<header class="mhead"><div class="mhead__in">
  <button class="mhead__btn" id="mMenu" aria-label="菜单" type="button"><?= suye_svg('menu') ?></button>
  <a class="mhead__logo" href="/"><span class="en"><?= e($cfg['brand_en']) ?></span><span class="cn"><?= e($cfg['brand']) ?></span></a>
  <div class="mhead__acts">
    <a class="iconbtn" href="/shop" aria-label="搜索"><?= suye_svg('search') ?></a>
    <a class="iconbtn" href="/shop/cart" aria-label="购物袋"><?= suye_svg('bag') ?>
      <?php if ($cartCount > 0): ?><span class="badge"><?= $cartCount > 99 ? '99+' : $cartCount ?></span><?php endif; ?>
    </a>
  </div>
</div></header>

<div class="mdrawer" id="mDrawer">
  <div class="mdrawer__top">
    <span class="logo"><span class="logo__en" style="font-size:18px;letter-spacing:.28em"><?= e($cfg['brand_en']) ?></span><span class="logo__cn" style="font-size:11px"><?= e($cfg['brand']) ?></span></span>
    <button class="mhead__btn" id="mDrawerClose" aria-label="关闭" type="button"><?= suye_svg('close') ?></button>
  </div>
  <nav class="mdrawer__nav">
    <a href="/">首页<small>HOME</small></a>
    <a href="/shop">全部商品<small>ALL · <?= $total ?></small></a>
    <?php foreach ($cats as $c): ?><a href="/shop?category_id=<?= (int) $c['id'] ?>"><?= e($c['name']) ?><small><?= e(suye_cat_en((string) $c['slug'])) ?></small></a><?php endforeach; ?>
    <a href="/shop/cart">购物袋<small>BAG</small></a>
    <a href="#mStory">关于素野<small>ABOUT</small></a>
  </nav>
  <div class="mdrawer__foot">客服热线 9:00–21:00<b><?= e($cfg['phone']) ?></b><?= e($cfg['mail']) ?> · <?= e($cfg['addr']) ?></div>
</div>

<main>
  <section class="mhero">
    <img src="/theme/assets/img/scene-living.jpg" alt="素野冬日居所：亚麻沙发、羊毛盖毯与台灯">
    <div class="mhero__scroll">WINTER 2026</div>
    <div class="mhero__in">
      <div class="eyebrow">AW / 26 · 冬日居所</div>
      <h1>把日子过得<br>慢一点，<em>素一点</em></h1>
      <p>天然亚麻、手作粗陶、会氧化的黄铜，和一盏开了就不想关的灯。</p>
      <div class="mhero__acts">
        <a class="btn btn--white" href="/shop">进入选物</a>
        <a class="btn btn--ghost" href="#mStory">品牌故事</a>
      </div>
    </div>
  </section>

  <div class="mmarq" id="mMarq" aria-hidden="true"><div class="mmarq__in">
    <span>小批量 · SMALL BATCH</span><span>天然材料 · NATURAL</span><span>手工制作 · HANDMADE</span><span>满 299 包邮 · FREE SHIP</span>
    <span>小批量 · SMALL BATCH</span><span>天然材料 · NATURAL</span><span>手工制作 · HANDMADE</span><span>满 299 包邮 · FREE SHIP</span>
  </div></div>

  <section class="msec">
    <div class="mhead-row"><div><span class="eyebrow">CATEGORIES</span><h2>按房间，慢慢挑</h2></div><a href="/shop">全部</a></div>
    <div class="mcats">
      <?php foreach ($cats as $c): ?>
        <a class="mcat" href="/shop?category_id=<?= (int) $c['id'] ?>">
          <img src="/theme/assets/img/<?= e(['suye-aroma'=>'p01-candle.jpg','suye-vessel'=>'p06-kettle.jpg','suye-textile'=>'p07-pillow.jpg','suye-wood'=>'p11-lamp.jpg'][$c['slug']] ?? 'scene-living.jpg') ?>" alt="<?= e($c['name']) ?>">
          <div class="mcat__t"><em><?= e(suye_cat_en((string) $c['slug'])) ?></em><b><?= e($c['name']) ?></b><small><?= suye_cat_count((int) $c['id']) ?> 件</small></div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="msec" style="padding-top:6px">
    <div class="mhead-row"><div><span class="eyebrow">NEW ARRIVAL</span><h2>本季新品</h2></div><a href="/shop">全部</a></div>
    <div class="mrow">
      <?php foreach ($new as $p): ?><?= suye_card($p, $me, $cats) ?><?php endforeach; ?>
    </div>
  </section>

  <section class="mbanner">
    <img src="/theme/assets/img/scene-desk.jpg" alt="木桌上的手冲器具与香薰蜡烛">
    <div class="mbanner__in">
      <div class="eyebrow">EDITOR'S PICK</div>
      <h2>给自己冲一杯，<br>再开始这一天</h2>
      <p>黄铜细口壶、耐热分享壶、手作粗陶杯。</p>
      <a class="btn btn--white" href="/shop?category_id=<?= (int) ($cats[1]['id'] ?? 0) ?>">看器皿系列</a>
    </div>
  </section>

  <section class="msec">
    <div class="mhead-row"><div><span class="eyebrow">BEST SELLERS</span><h2>大家都在买</h2></div><a href="/shop">去逛逛</a></div>
    <div class="mgrid">
      <?php foreach ($hot as $p): ?><?= suye_card($p, $me, $cats) ?><?php endforeach; ?>
    </div>
  </section>

  <section class="msec" style="padding-top:0" id="mStory">
    <div class="mstory">
      <div class="frame"><img src="/theme/assets/img/scene-fabric.jpg" alt="羊毛盖毯与亚麻布"></div>
      <span class="eyebrow" style="display:block;margin-top:20px">OUR WAY</span>
      <h2>不追流行，只把材料选对</h2>
      <p>素野从景德镇一间 40 平的小工作室开始。我们和四位匠人合作，做陶、做木、做织物，也用他们的边角料做包装填充。没有大 logo，只有会用旧、会变色的材料。</p>
      <div class="mstats"><div><b>100%</b><span>天然材料</span></div><div><b>4</b><span>合作工坊</span></div><div><b>48h</b><span>出库</span></div></div>
    </div>
  </section>

  <section class="msec--tight"><div class="msrv">
    <div><em>01</em><b>满 ¥<?= suye_money($cfg['free_ship']) ?> 包邮</b><span>48 小时内出库</span></div>
    <div><em>02</em><b>30 天无理由</b><span>不影响二次销售</span></div>
    <div><em>03</em><b>天然材料</b><span>无合成香精</span></div>
    <div><em>04</em><b>匠人小批量</b><span>每批不超过 200 件</span></div>
  </div></section>

  <section class="mnews">
    <h2>每月一封信，只写新品与手工的事</h2>
    <p>一个月最多一封，随时退订。</p>
    <form onsubmit="return false"><input type="email" placeholder="你的邮箱" aria-label="邮箱"><button type="button" id="mNewsBtn">订阅 →</button></form>
  </section>
</main>

<footer class="mfoot">
  <a class="logo" href="/"><span class="logo__en"><?= e($cfg['brand_en']) ?></span><span class="logo__cn"><?= e($cfg['brand']) ?></span></a>
  <p>把安静的物件，放进日常。我们只做能用很久的东西：天然材料、小批量手工、不加多余装饰。</p>
  <div class="mfoot__links">
    <a href="/shop">全部商品</a><a href="#mStory">品牌故事</a>
    <a href="/shop/cart">购物袋</a><a href="/shop/orders">我的订单</a>
    <a href="/member/center">会员中心</a><a href="/shop/after-sales">售后服务</a>
    <a href="mailto:<?= e($cfg['mail']) ?>"><?= e($cfg['mail']) ?></a><a href="tel:<?= e($cfg['phone']) ?>"><?= e($cfg['phone']) ?></a>
  </div>
  <div class="mfoot__bar">© 2019–2026 <?= e($cfg['brand_en']) ?> <?= e($cfg['brand']) ?> · <?= e($cfg['addr']) ?></div>
<?= rss_footer_link() ?>

<div class="modera-powered" style="display:block;width:100%;clear:both;padding:12px 16px 16px;text-align:center;font-size:12px;line-height:1.6;opacity:.75;">Powered by <a href="https://modera.webfixer.cn/" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline">Modera CMS</a></div>
</footer>

<nav class="mtab">
  <a href="/" class="is-on"><?= suye_svg('home') ?><span>首页</span></a>
  <a href="/shop"><?= suye_svg('grid') ?><span>分类</span></a>
  <a href="/shop/cart"><?= suye_svg('bag') ?><span>购物袋</span><?php if ($cartCount > 0): ?><span class="badge"><?= $cartCount > 99 ? '99+' : $cartCount ?></span><?php endif; ?></a>
  <a href="<?= $me ? '/member/center' : '/member/login' ?>"><?= suye_svg('user') ?><span>我的</span></a>
</nav>

<script src="/theme/assets/js/suye.js"></script>
<?= plugin_hook('front_footer') ?>
</body>
</html>


