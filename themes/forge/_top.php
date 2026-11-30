<?php
$fgName = current_lang() === 'en' ? 'FORGE ATHLETIC CLUB' : 'FORGE 锻造健身';
$siteName = $fgName;
$phone = '0937-266 8899';
$email = 'train@forgeclub.cn';
$address = current_lang() === 'en' ? 'No. 6 Jiefang Road, Suzhou District, Jiuquan' : '甘肃省酒泉市肃州区解放路 6 号';
$seoTitle = $seoTitle ?? ($fgName . ' · Built, not born');
$oldName = (string) setting('site_name', '');
if ($oldName !== '' && strpos($seoTitle, $oldName) !== false) {
    $seoTitle = str_replace($oldName, $fgName, $seoTitle);
}
$nav = $nav ?? [];
$pages = $pages ?? \think\facade\Db::name('page')->where('status', 1)->order('id asc')->select()->toArray();
$curLang = current_lang();
$isHome = !isset($cat) && !isset($row);
$contactPage = null;
foreach ($pages as $pp) {
    if (($pp['slug'] ?? '') === 'contact') { $contactPage = $pp; }
}

if (!function_exists('fg_t')) {
    function fg_t(string $zh, string $en = ''): string
    {
        if (current_lang() === 'en') {
            return $en !== '' ? $en : $zh;
        }
        return $zh;
    }
}
if (!function_exists('fg_page_title')) {
    function fg_page_title(string $slug, string $title): string
    {
        $map = [
            'about' => fg_t('关于 FORGE', 'About Forge'),
            'contact' => fg_t('到店体验', 'Visit us'),
            'culture' => fg_t('训练方法', 'Our method'),
        ];
        return $map[$slug] ?? $title;
    }
}
$contactUrl = lang_path('/p/' . ($contactPage['slug'] ?? 'contact'));
$shopEnabled = false;
try {
    $shopEnabled = (int) \think\facade\Db::name('plugin')->where('name', 'shop')->value('enabled') === 1;
} catch (\Throwable $e) {
}
$navLinks = [
    ['no' => '01', 'label' => fg_t('训练项目', 'Training'), 'url' => lang_path('/') . '#training'],
    ['no' => '02', 'label' => fg_t('教练团队', 'Coaches'), 'url' => lang_path('/') . '#coaches'],
    ['no' => '03', 'label' => fg_t('训练方法', 'Method'), 'url' => lang_path('/') . '#method'],
    ['no' => '04', 'label' => fg_t('会员价格', 'Membership'), 'url' => lang_path('/') . '#membership'],
    ['no' => '05', 'label' => fg_t('训练日志', 'Journal'), 'url' => lang_path('/c/news')],
];
?>
<!DOCTYPE html>
<html lang="<?= e(str_replace('_', '-', $curLang ?: 'zh-cn')) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= e($seoTitle) ?></title>
<meta name="keywords" content="<?= e($seoKeywords ?? fg_t('健身房,力量训练,私教,体能训练,酒泉健身', 'gym, strength training, personal coaching, conditioning, Jiuquan')) ?>">
<meta name="description" content="<?= e($seoDesc ?? fg_t('FORGE 锻造健身俱乐部：力量、体能、动作质量与恢复的系统训练。提供自由重量、团体课、私教与体测。', 'Forge Athletic Club: systematic training for strength, conditioning, movement quality and recovery, with free weights, group classes, personal coaching and assessments.')) ?>">
<link rel="icon" type="image/svg+xml" href="<?= asset_public_url('favicon.svg') ?>?v=20261130">
<link rel="alternate icon" href="<?= asset_public_url('favicon.ico') ?>?v=20261130">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Barlow+Condensed:wght@600;700;800&family=Space+Mono:wght@400;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/theme/style.css?v=1.0.0">
<?php if (!empty(multilang_config()['langs'])): ?>
<?php foreach (multilang_config()['langs'] as $lc): ?>
<link rel="alternate" hreflang="<?= e($lc) ?>" href="<?= e(lang_url($lc)) ?>">
<?php endforeach; ?>
<?php endif; ?>
</head>
<body class="fg-body<?= $isHome ? ' fg-home' : '' ?>" id="top">

<header class="fg-header" id="fgHeader">
  <div class="fg-header-in">
    <a class="fg-brand" href="<?= e(lang_path('/')) ?>" aria-label="<?= e($fgName) ?>">
      <span class="fg-brand-mark">F/</span>
      <span class="fg-brand-txt">FORGE<small>ATHLETIC CLUB</small></span>
    </a>

    <nav class="fg-nav" id="fgNav" aria-label="<?= e(fg_t('主导航', 'Main navigation')) ?>">
      <div class="fg-nav-head">
        <span>MENU / 目錄</span>
        <button type="button" class="fg-nav-close" aria-label="<?= e(fg_t('关闭菜单', 'Close menu')) ?>">×</button>
      </div>
      <a class="fg-nav-item" href="<?= e(lang_path('/')) ?>"><em>00</em><?= e(fg_t('首页', 'Home')) ?></a>
      <?php foreach ($navLinks as $it): ?>
        <a class="fg-nav-item" href="<?= e($it['url']) ?>"><em><?= e($it['no']) ?></em><?= e($it['label']) ?></a>
      <?php endforeach; ?>
      <a class="fg-nav-item" href="<?= e($contactUrl) ?>"><em>06</em><?= e(fg_t('联系', 'Contact')) ?></a>
      <div class="fg-nav-extra">
        <div class="fg-lang-mobile"><?= lang_switcher('fg-lang-mobile-links') ?></div>
        <?php if ($shopEnabled): ?><a class="fg-shop-mobile" href="/shop"><?= e(fg_t('会员商城', 'Member shop')) ?> ↗</a><?php endif; ?>
        <div class="fg-auth-mobile">
          <a href="/member/login"><?= e(fg_t('登录', 'Sign in')) ?></a>
          <a href="/member/register"><?= e(fg_t('加入', 'Join')) ?></a>
        </div>
        <a class="fg-btn fg-btn-acid" href="<?= e($contactUrl) ?>"><?= e(fg_t('预约体验', 'Book a trial')) ?></a>
      </div>
    </nav>

    <div class="fg-tools">
      <?php if ($shopEnabled): ?><a class="fg-shop-link" href="/shop" aria-label="<?= e(fg_t('商城', 'Shop')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l-1.2 12H7.2L6 8z" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8" fill="none" stroke="currentColor" stroke-width="1.7"/></svg><span><?= e(fg_t('商城', 'Shop')) ?></span></a><?php endif; ?>
      <div class="fg-lang"><?= lang_switcher('fg-lang-links') ?></div>
      <form class="fg-search" action="<?= e(lang_path('/search')) ?>" method="get" role="search">
        <input type="text" name="kw" value="<?= e($kw ?? '') ?>" placeholder="<?= e(fg_t('搜索', 'Search')) ?>" aria-label="<?= e(fg_t('搜索', 'Search')) ?>">
        <button type="submit" aria-label="<?= e(fg_t('搜索', 'Search')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16.5 16.5 5 5"></path></svg></button>
      </form>
      <a class="fg-btn fg-btn-acid fg-head-cta" href="<?= e($contactUrl) ?>"><?= e(fg_t('预约体验', 'Book a trial')) ?> ↗</a>
      <button class="fg-menu-btn" type="button" aria-label="<?= e(fg_t('打开菜单', 'Open menu')) ?>" aria-expanded="false" aria-controls="fgNav"><span></span><span></span></button>
    </div>
  </div>
</header>
<div class="fg-mask" id="fgMask"></div>

<main class="fg-main">
