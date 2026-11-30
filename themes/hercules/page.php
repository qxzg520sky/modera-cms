<?php include __DIR__ . '/_top.php'; ?>
<?php
$row = $row ?? [];
$pages = $pages ?? [];
$slug = (string) ($row['slug'] ?? '');
$isContact = ($slug === 'contact');
$isAbout = ($slug === 'about');
$title = (string) ($row['title'] ?? '');
$rawContent = (string) ($row['content'] ?? '');
$titleEn = $isAbout ? 'ABOUT US' : ($isContact ? 'CONTACT US' : strtoupper($slug ?: 'PAGE'));
$heroImg = $isContact ? '/theme/gym-contact.jpg' : ('/theme/gym-about-b.jpg');
$legacy = preg_match('/工业|制造|加工|设备|车间|工厂|精密|材料|产线/u', strip_tags($rawContent)) === 1;
?>
<section class="hc-page-hero hc-page-hero-sm">
  <img src="<?= e($heroImg) ?>" alt="<?= e($title) ?>">
  <div class="hc-wrap">
    <small><?= e($titleEn) ?></small>
    <h1><?= e(hc_page_title($slug, $title)) ?></h1>
  </div>
</section>

<div class="hc-page-body">
  <div class="hc-wrap">
    <div class="hc-page-grid">
      <aside class="hc-side">
        <h3><?= e(hc_t('关于赫拉克勒斯', 'About Hercules')) ?></h3>
        <ul>
          <?php foreach ($pages as $p): ?>
            <li class="<?= ($slug === ($p['slug'] ?? '')) ? 'now' : '' ?>">
              <a href="<?= e(lang_path('/p/' . $p['slug'])) ?>"><?= e(hc_page_title((string) $p['slug'], (string) $p['title'])) ?></a>
            </li>
          <?php endforeach; ?>
          <li class="hc-side-contact"><a href="<?= e($contactUrl) ?>"><?= e(hc_t('预约免费体验', 'Book a free trial')) ?> →</a></li>
        </ul>
      </aside>

      <div class="hc-list-main">
        <div class="hc-crumb"><a href="<?= e(lang_path('/')) ?>"><?= e(hc_t('首页', 'Home')) ?></a><span>/</span><?= e(hc_page_title($slug, $title)) ?></div>

        <div class="hc-page-content <?= $isContact ? 'hc-page-contact' : '' ?>">
          <?php if ($isAbout): ?>
            <p style="font-size:18px;line-height:1.9;color:var(--hc-ink);font-weight:600"><?= e(hc_t('这里没有镜子前的自拍，只有一次次把重量举起来的人。', 'No mirror selfies here. Just people putting weight overhead, one rep at a time.')) ?></p>
            <h2><?= e(hc_t('一座为普通人建的力量场馆', 'A strength gym built for ordinary people')) ?></h2>
            <p><?= e(hc_t('赫拉克勒斯健身俱乐部成立于 2012 年，从一间只有三副杠铃的小库房开始。我们相信训练不是少数人的竞技，而是每个人都能掌握的生活技能。', 'Hercules opened in 2012 in a small garage with three barbells. We believe training is not a sport for the few, but a life skill anyone can learn.')) ?></p>
            <p><?= e(hc_t('场馆里有自由重量区、功能训练区、有氧区和恢复区。教练不做销售式的体测恐吓，而是先看你的动作，再谈计划。', 'The floor has free weights, functional space, cardio and recovery zones. Our coaches watch you move before they write a plan — no scare-tactic sales assessments.')) ?></p>
            <img src="/theme/gym-about-b.jpg" alt="<?= e(hc_t('赫拉克勒斯训练场馆', 'Hercules training floor')) ?>">
            <h2><?= e(hc_t('我们坚持的三件事', 'Three things we stand for')) ?></h2>
            <p><?= e(hc_t('第一，动作质量优先于重量；第二，训练计划必须能被生活容纳；第三，任何人都值得被认真对待。', 'First, movement quality before load. Second, a program has to fit real life. Third, everyone deserves to be coached properly.')) ?></p>
          <?php elseif ($isContact): ?>
            <h2 style="margin-top:0"><?= e(hc_t('来场馆看一眼，比看一百张照片有用', 'Come see the floor — better than a hundred photos')) ?></h2>
            <p><?= e(hc_t('前台每天 06:30–22:30 有人。第一次到店可以领一节免费体验课，教练会带你熟悉器械和动线。', 'The front desk is staffed 06:30–22:30. Your first visit includes a free trial session and a walk-through of the equipment.')) ?></p>
            <div class="hc-contact-cards">
              <a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><span><?= e(hc_t('前台电话', 'Front desk')) ?></span><b><?= e($phone ?: '+86 0937 000 0000') ?></b></a>
              <a href="mailto:<?= e($email) ?>"><span><?= e(hc_t('邮箱', 'Email')) ?></span><b><?= e($email ?: 'hello@herculesgym.cn') ?></b></a>
              <p><span><?= e(hc_t('场馆地址', 'Location')) ?></span><b><?= e($address ?: hc_t('甘肃省酒泉市肃州区东环北路', 'Donghuan North Road, Jiuquan')) ?></b></p>
            </div>
            <h2><?= e(hc_t('第一次来，需要带什么', 'What to bring on your first visit')) ?></h2>
            <p><?= e(hc_t('一双干净的平底训练鞋、毛巾和水。更衣柜免费使用，但需要自带锁。团课请提前 15 分钟到前台签到。', 'Clean flat training shoes, a towel and water. Lockers are free but bring your own padlock. Arrive 15 minutes early to check in for classes.')) ?></p>
          <?php else: ?>
            <?php if ($legacy): ?>
              <h2 style="margin-top:0"><?= e(hc_t('训练不是惩罚，是重新认识身体', 'Training is not punishment — it is getting to know your body')) ?></h2>
              <p><?= e(hc_t('我们把训练拆成力量、心肺、活动度和恢复四块。每一块都有可执行的标准，也有可以退一步的版本。', 'We split training into strength, conditioning, mobility and recovery. Each has standards you can hit and a step-back version when you need it.')) ?></p>
              <p><?= e(hc_t('不追求一周瘦十斤，也不承诺三个月练成模特。我们更在意你明年、后年还愿意走进场馆。', 'We do not promise ten kilos in a week or a cover-model body in three months. We care whether you still want to walk in next year.')) ?></p>
              <img src="/theme/gym-about-b.jpg" alt="<?= e(hc_t('训练现场', 'Training floor')) ?>">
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

