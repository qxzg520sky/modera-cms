<?php include __DIR__ . '/_top.php'; ?>
<?php
$row = $row ?? [];
$pages = $pages ?? [];
$slug = (string) ($row['slug'] ?? '');
$isContact = ($slug === 'contact');
$isAbout = ($slug === 'about');
$title = (string) ($row['title'] ?? '');
$rawContent = (string) ($row['content'] ?? '');
$titleEn = $isAbout ? 'ABOUT / FORGE' : ($isContact ? 'VISIT / FORGE' : strtoupper($slug ?: 'PAGE'));
$heroImg = $isContact ? '/theme/f-class2.jpg' : '/theme/f-about.jpg';
$legacy = preg_match('/工业|制造|加工|设备|车间|工厂|精密|材料|产线/u', strip_tags($rawContent)) === 1;
?>
<section class="fg-page-hero fg-page-hero-sm">
  <img src="<?= e($heroImg) ?>" alt="<?= e($title) ?>">
  <div class="fg-wrap">
    <small><?= e($titleEn) ?></small>
    <h1><?= e(fg_page_title($slug, $title)) ?></h1>
  </div>
</section>

<div class="fg-page-body">
  <div class="fg-wrap">
    <div class="fg-page-grid">
      <aside class="fg-side">
        <h3><?= e(fg_t('关于 FORGE', 'About Forge')) ?></h3>
        <ul>
          <?php foreach ($pages as $p): ?>
            <li class="<?= ($slug === ($p['slug'] ?? '')) ? 'now' : '' ?>">
              <a href="<?= e(lang_path('/p/' . $p['slug'])) ?>"><?= e(fg_page_title((string) $p['slug'], (string) $p['title'])) ?></a>
            </li>
          <?php endforeach; ?>
          <li class="fg-side-contact"><a href="<?= e($contactUrl) ?>"><?= e(fg_t('预约到店', 'Book a visit')) ?> ↗</a></li>
        </ul>
      </aside>

      <div class="fg-list-main">
        <div class="fg-crumb"><a href="<?= e(lang_path('/')) ?>"><?= e(fg_t('首页', 'Home')) ?></a><span>/</span><?= e(fg_page_title($slug, $title)) ?></div>

        <div class="fg-page-content <?= $isContact ? 'fg-page-contact' : '' ?>">
          <?php if ($isAbout): ?>
            <p style="font-family:'Barlow Condensed',sans-serif;font-size:26px;line-height:1.3;color:#000;font-weight:700"><?= e(fg_t('FORGE 是一个训练场，不是一个拍照背景。', 'FORGE is a training floor, not a backdrop for photos.')) ?></p>
            <h2><?= e(fg_t('从一间车库，到一套训练系统', 'From a garage to a system')) ?></h2>
            <p><?= e(fg_t('2014 年，三个教练在一间 80 平米的库房里放了两副杠铃和一台划船机。2026 年，场馆扩大到 1,200 平米，但训练逻辑没变：先评估，再计划，然后重复。', 'In 2014, three coaches put two barbells and a rower in an 80-square-metre garage. In 2026 the floor is 1,200 square metres, but the logic has not changed: assess, plan, repeat.')) ?></p>
            <p><?= e(fg_t('我们不承诺“一个月瘦十斤”。我们承诺的是：每一次训练都有记录，每六周有一次复测，每一个动作都有人看。', 'We do not promise ten kilos in a month. We promise every session is logged, every six weeks is re-tested and every rep is watched.')) ?></p>
            <img src="/theme/f-about.jpg" alt="<?= e(fg_t('FORGE 训练现场', 'Forge training floor')) ?>">
            <h2><?= e(fg_t('场馆里有什么', 'What is on the floor')) ?></h2>
            <p><?= e(fg_t('自由重量区、深蹲架、硬拉台、划船机、单车、雪橇跑道、活动度与恢复角。没有镜子墙，只有计时器和白板。', 'Free weights, squat racks, deadlift platforms, rowers, bikes, a sled track and a mobility corner. No mirror wall — just timers and a whiteboard.')) ?></p>
          <?php elseif ($isContact): ?>
            <h2 style="margin-top:0"><?= e(fg_t('先来练一次，再决定要不要办卡。', 'Train once before you decide on a membership.')) ?></h2>
            <p><?= e(fg_t('首次到店包含 60 分钟一对一体验：动作评估、目标沟通、一节完整训练。穿能活动的衣服，带水。', 'Your first visit includes a 60-minute one-to-one trial: movement screen, goal chat and a full session. Wear something you can move in, and bring water.')) ?></p>
            <div class="fg-contact-cards">
              <a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><span><?= e(fg_t('前台电话', 'FRONT DESK')) ?></span><b><?= e($phone) ?></b></a>
              <a href="mailto:<?= e($email) ?>"><span><?= e(fg_t('邮箱', 'EMAIL')) ?></span><b><?= e($email) ?></b></a>
              <p><span><?= e(fg_t('场馆地址', 'LOCATION')) ?></span><b><?= e($address) ?></b></p>
            </div>
            <h2><?= e(fg_t('到店时间', 'When to come')) ?></h2>
            <p><?= e(fg_t('周一至周日 06:30–23:00。团课请提前 15 分钟到前台签到；第一次体验建议避开 18:30–20:00 的高峰。', 'Mon–Sun 06:30–23:00. Arrive 15 minutes before class. For a first trial, avoid the 18:30–20:00 peak.')) ?></p>
            <h2><?= e(fg_t('停车与更衣', 'Parking and lockers')) ?></h2>
            <p><?= e(fg_t('门口有 20 个免费车位。更衣柜免费使用，需自带锁。淋浴间提供洗发沐浴，毛巾请自备。', 'Twenty free parking spaces at the entrance. Lockers are free; bring a padlock. Showers have soap; bring your own towel.')) ?></p>
          <?php else: ?>
            <?php if ($legacy): ?>
              <h2 style="margin-top:0"><?= e(fg_t('训练方法：四个模块，一个方向', 'The method: four modules, one direction')) ?></h2>
              <p><?= e(fg_t('力量、体能、活动度、恢复。每个模块都有可执行的最低标准，也有退阶版本。先把动作做对，再把重量加上去。', 'Strength, conditioning, mobility, recovery. Each module has a minimum standard and a regression. Movement first, load second.')) ?></p>
              <p><?= e(fg_t('不追求短期极限，追求长期可用。训练计划随生活变化，但训练这件事不中断。', 'Not a short-term peak, but long-term usability. The plan adapts to life; the habit does not stop.')) ?></p>
              <img src="/theme/f-class3.jpg" alt="<?= e(fg_t('训练课', 'Training session')) ?>">
            <?php else: ?>
              <?= $rawContent ?>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
