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
$titleEn = $isAbout ? 'STUDIO / ABOUT' : ($isContact ? 'CONTACT / START A PROJECT' : ($isCulture ? 'CULTURE / HOW WE WORK' : strtoupper($slug ?: 'PAGE')));
?>
<section class="at-page-hero at-page-hero-page">
  <div class="at-wrap at-page-hero-in">
    <div>
      <span class="at-kicker"><?= e($titleEn) ?></span>
      <h1><?= e(at_page_title($slug, $title)) ?></h1>
    </div>
    <div class="at-page-hero-side">
      <p><?= e($isContact ? at_t('告诉我们你正在做什么，以及卡在哪里。', 'Tell us what you are building, and where it is stuck.') : at_t('一间独立工作室的做法与判断。', 'How an independent studio works, and why.')) ?></p>
      <span>ATELIER NORTH / SHANGHAI</span>
    </div>
  </div>
</section>

<div class="at-page-body at-page-body-page">
  <div class="at-wrap">
    <div class="at-page-links">
      <?php foreach ($pages as $p): ?>
      <a class="<?= ($slug === ($p['slug'] ?? '')) ? 'now' : '' ?>" href="<?= e(lang_path('/p/' . $p['slug'])) ?>"><?= e(at_page_title((string) $p['slug'], (string) $p['title'])) ?></a>
      <?php endforeach; ?>
      <a href="<?= e($contactUrl) ?>"><?= e(at_t('发起项目', 'Start a project')) ?> ↗</a>
    </div>

    <div class="at-page-content <?= $isContact ? 'at-page-contact' : '' ?>">
      <?php if ($isAbout): ?>
        <p class="at-lead"><?= e(at_t('我们不把自己当成供应商。我们更像一个外部的工作室合伙人：把问题想清楚，把东西做出来，再把它交回团队。', 'We do not think of ourselves as a vendor. We work more like an outside studio partner: clarify the problem, make the thing, then hand it back to the team.')) ?></p>
        <div class="at-page-image"><img src="/theme/atelier-about.jpg" alt="<?= e(at_t('北岸工作室', 'Atelier North studio')) ?>"><span>STUDIO / 2026</span></div>
        <h2><?= e(at_t('从一间印刷工作室开始', 'It began as a print studio')) ?></h2>
        <p><?= e(at_t('2014 年，北岸从一间做印刷与编辑设计的小工作室开始。后来我们开始做网站、产品和动态，但编辑的判断一直保留下来：信息先于形式，结构先于风格。', 'Atelier North began in 2014 as a small print and editorial studio. We later moved into websites, products and motion, but the editorial judgment stayed: information before form, structure before style.')) ?></p>
        <p><?= e(at_t('今天团队有策略、设计、工程与制作四种角色，仍然保持小规模。我们相信，真正好的项目需要少量的人、长时间的专注，以及一条不被打断的判断链。', 'Today the team covers strategy, design, engineering and production, still deliberately small. Good work needs few people, long focus and an uninterrupted chain of judgment.')) ?></p>
        <div class="at-facts">
          <div><b>2014</b><span><?= e(at_t('成立', 'Founded')) ?></span></div>
          <div><b>13</b><span><?= e(at_t('团队成员', 'Team members')) ?></span></div>
          <div><b>48</b><span><?= e(at_t('上线项目', 'Launched projects')) ?></span></div>
          <div><b>9</b><span><?= e(at_t('长期客户', 'Long-term clients')) ?></span></div>
        </div>
      <?php elseif ($isContact): ?>
        <p class="at-lead"><?= e(at_t('好的项目从一次坦诚的对话开始。先讲清楚目标、限制与真实处境，比一份漂亮的 brief 更有用。', 'Good projects start with an honest conversation. Goals, constraints and the real situation matter more than a beautiful brief.')) ?></p>
        <div class="at-contact-grid">
          <a href="mailto:<?= e($email) ?>"><small><?= e(at_t('项目咨询', 'NEW PROJECTS')) ?></small><b><?= e($email) ?></b><span>↗</span></a>
          <a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><small><?= e(at_t('工作室电话', 'STUDIO')) ?></small><b><?= e($phone) ?></b><span>↗</span></a>
          <p><small><?= e(at_t('地址', 'ADDRESS')) ?></small><b><?= e($address) ?></b></p>
        </div>
        <h2><?= e(at_t('来访之前', 'Before you visit')) ?></h2>
        <p><?= e(at_t('工作室位于静安区一栋老厂房改造的二楼。来访请提前邮件预约。我们通常会在第一次见面时看现有材料、聊业务背景，并给出一个初步的范围判断。', 'The studio is on the second floor of a converted factory building in Jing’an. Please book by email. In the first meeting we usually review existing materials, discuss the business context and give an initial scope estimate.')) ?></p>
        <p><?= e(at_t('如果你已经有 brief，可以直接发来；如果还没有，也没关系，带上问题就够了。', 'If you already have a brief, send it over. If not, bring the questions — that is enough.')) ?></p>
      <?php elseif ($isCulture): ?>
        <p class="at-lead"><?= e(at_t('我们相信，好的工作来自清晰的判断、稳定的节奏，以及愿意对细节负责的人。', 'Good work comes from clear judgment, a steady rhythm and people willing to own the details.')) ?></p>
        <h2><?= e(at_t('工作室的四条习惯', 'Four studio habits')) ?></h2>
        <div class="at-principles">
          <div><b>01</b><h3><?= e(at_t('先问为什么', 'Ask why first')) ?></h3><p><?= e(at_t('不接“把页面做得高级一点”这种 brief。先弄清楚业务要解决什么。', 'We do not take “make it feel premium” as a brief. Start with the business problem.')) ?></p></div>
          <div><b>02</b><h3><?= e(at_t('把草稿拿出来', 'Show the draft')) ?></h3><p><?= e(at_t('周三就给周三的东西，不藏到最后一天才放大招。', 'Show Wednesday work on Wednesday. Do not hide everything for a final reveal.')) ?></p></div>
          <div><b>03</b><h3><?= e(at_t('对细节负责', 'Own the detail')) ?></h3><p><?= e(at_t('行高、断点、加载顺序，都是设计的一部分。', 'Line height, breakpoints and load order are all part of the design.')) ?></p></div>
          <div><b>04</b><h3><?= e(at_t('做完就交回', 'Hand it back')) ?></h3><p><?= e(at_t('项目结束时，团队应该比开始时更有能力，而不是更依赖我们。', 'When a project ends, the team should be more capable, not more dependent on us.')) ?></p></div>
        </div>
      <?php else: ?>
        <?= $rawContent ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
