<?php include __DIR__ . '/_top.php'; ?>
<?php
$row = $row ?? [];
$pages = $pages ?? [];
$slug = (string) ($row['slug'] ?? '');
$isContact = ($slug === 'contact');
$isAbout = ($slug === 'about');
$isCulture = ($slug === 'culture');
$title = (string) ($row['title'] ?? '');
$rawContent = (string) ($row['content'] ?? '');
$titleEn = $isAbout ? 'ABOUT AETHER' : ($isContact ? 'CONTACT' : ($isCulture ? 'CULTURE' : strtoupper($slug ?: 'PAGE')));
$heroImg = $isContact ? '/theme/aether-sol4.jpg' : '/theme/aether-about.jpg';
?>
<section class="ae-page-hero ae-page-hero-sm">
  <div class="ae-page-hero-bg"><img src="<?= e($heroImg) ?>" alt="<?= e($title) ?>"></div>
  <div class="ae-wrap">
    <span class="ae-kicker light"><?= e($titleEn) ?></span>
    <h1><?= e(ae_page_title($slug, $title)) ?></h1>
  </div>
</section>

<div class="ae-page-body">
  <div class="ae-wrap">
    <div class="ae-page-grid">
      <aside class="ae-side">
        <span class="ae-kicker">COMPANY</span>
        <h3><?= e(ae_t('关于埃瑟', 'About Aether')) ?></h3>
        <ul>
          <?php foreach ($pages as $p): ?>
          <li class="<?= ($slug === ($p['slug'] ?? '')) ? 'now' : '' ?>"><a href="<?= e(lang_path('/p/' . $p['slug'])) ?>"><?= e(ae_page_title((string) $p['slug'], (string) $p['title'])) ?><i>→</i></a></li>
          <?php endforeach; ?>
        </ul>
        <a class="ae-side-cta" href="<?= e($contactUrl) ?>"><?= e(ae_t('预约演示', 'Book a demo')) ?> ↗</a>
      </aside>

      <div class="ae-list-main">
        <div class="ae-crumb"><a href="<?= e(lang_path('/')) ?>"><?= e(ae_t('首页', 'Home')) ?></a><span>/</span><?= e(ae_page_title($slug, $title)) ?></div>

        <div class="ae-page-content <?= $isContact ? 'ae-page-contact' : '' ?>">
          <?php if ($isAbout): ?>
            <p class="ae-lead"><?= e(ae_t('我们相信，AI 不应该是一座座孤岛，而应该成为一套可靠、透明、可扩展的基础设施。', 'We believe AI should not be a collection of islands. It should be reliable, transparent and scalable infrastructure.')) ?></p>
            <h2><?= e(ae_t('从一次调度失败开始', 'It started with a scheduling failure')) ?></h2>
            <p><?= e(ae_t('2021 年，创始团队在为一家金融客户做多模型推理时发现：接入不是最难，难的是当流量、成本与合规同时压过来，没有人知道系统正在发生什么。于是我们决定做一层控制面。', 'In 2021, the founding team was building multi-model inference for a financial client. Integration was not the hard part. The hard part was that nobody could see what the system was doing when traffic, cost and compliance hit at once. So we built a control plane.')) ?></p>
            <p><?= e(ae_t('今天的埃瑟连接 120 多个边缘区域，服务从初创团队到大型企业的推理负载。我们仍然坚持同一件事：把复杂性留在平台里，把清晰交给客户。', 'Today Aether connects more than 120 edge regions and serves inference workloads from startups to large enterprises. We still hold to one principle: keep complexity inside the platform and clarity with the customer.')) ?></p>
            <div class="ae-page-figure"><img src="/theme/aether-about.jpg" alt="<?= e(ae_t('埃瑟数据中心', 'Aether data centre')) ?>"><span>SHANGHAI EDGE / 2026</span></div>
            <div class="ae-facts">
              <div><b>2021</b><span><?= e(ae_t('成立', 'Founded')) ?></span></div>
              <div><b>120+</b><span><?= e(ae_t('边缘节点', 'Edge regions')) ?></span></div>
              <div><b>86</b><span><?= e(ae_t('团队成员', 'Team members')) ?></span></div>
              <div><b>4</b><span><?= e(ae_t('全球办公室', 'Global offices')) ?></span></div>
            </div>
          <?php elseif ($isContact): ?>
            <h2 class="ae-first"><?= e(ae_t('先聊清楚问题，再谈方案', 'Start with the problem, then the plan')) ?></h2>
            <p><?= e(ae_t('不管你是要迁移现有推理、构建新产品，还是处理合规与私有化，我们都可以先用 30 分钟把边界谈清楚。', 'Whether you are migrating inference, building a new product or working through compliance and private cloud, we can spend 30 minutes mapping the boundaries first.')) ?></p>
            <div class="ae-contact-cards">
              <a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><span><?= e(ae_t('销售咨询', 'Sales')) ?></span><b><?= e($phone) ?></b></a>
              <a href="mailto:<?= e($email) ?>"><span><?= e(ae_t('邮件', 'Email')) ?></span><b><?= e($email) ?></b></a>
              <p><span><?= e(ae_t('上海总部', 'Shanghai HQ')) ?></span><b><?= e($address) ?></b></p>
            </div>
            <h2><?= e(ae_t('其他办公室', 'Other offices')) ?></h2>
            <div class="ae-office-grid">
              <div><b>Singapore</b><span>One Raffles Quay, 048583</span><em>APAC / EDGE</em></div>
              <div><b>Frankfurt</b><span>Taunusanlage 8, 60329</span><em>EU / DATA RESIDENCY</em></div>
              <div><b>Tokyo</b><span>Marunouchi 1-6-5, Chiyoda</span><em>JP / PARTNERSHIPS</em></div>
            </div>
          <?php elseif ($isCulture): ?>
            <p class="ae-lead"><?= e(ae_t('我们不追求热闹，我们追求系统在压力下仍然清晰。', 'We do not optimise for noise. We optimise for clarity under pressure.')) ?></p>
            <h2><?= e(ae_t('四条工作原则', 'Four working principles')) ?></h2>
            <div class="ae-principles">
              <div><b>01</b><h3><?= e(ae_t('先写清楚，再写代码', 'Write it down before you code')) ?></h3><p><?= e(ae_t('问题、边界与失败路径先落到文档，再进入实现。', 'Problem, boundaries and failure paths go into a document before implementation.')) ?></p></div>
              <div><b>02</b><h3><?= e(ae_t('为凌晨三点设计', 'Design for 3am')) ?></h3><p><?= e(ae_t('值班的人只需要看清状态，而不是重新推理系统。', 'The on-call engineer should see state clearly, not reverse-engineer the system.')) ?></p></div>
              <div><b>03</b><h3><?= e(ae_t('默认可审计', 'Auditable by default')) ?></h3><p><?= e(ae_t('每一次调用、每一次决策，都留下可复盘的证据。', 'Every call and every decision leaves replayable evidence.')) ?></p></div>
              <div><b>04</b><h3><?= e(ae_t('把复杂留给自己', 'Keep complexity inside')) ?></h3><p><?= e(ae_t('客户应该看到清晰的控制面，而不是我们的内部混乱。', 'Customers should see a clear control plane, not our internal chaos.')) ?></p></div>
            </div>
          <?php else: ?>
            <?= $rawContent ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
