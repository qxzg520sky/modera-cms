<?php include __DIR__ . '/_top.php'; ?>
<?php
$catSlug = (string) ($cat['slug'] ?? '');
$workSlugs = ['shiqi-works', 'sq-brand', 'sq-vi', 'sq-pack', 'sq-store'];
$isWork = in_array($catSlug, $workSlugs, true);
$title = ($sqLang && !empty($row['title_en'])) ? $row['title_en'] : (string) ($row['title'] ?? '');
$content = ($sqLang && !empty($row['content_en'])) ? $row['content_en'] : (string) ($row['content'] ?? '');
$summary = ($sqLang && !empty($row['summary_en'])) ? $row['summary_en'] : (string) ($row['summary'] ?? '');
$catName = ($sqLang && !empty($cat['name_en'])) ? $cat['name_en'] : (string) ($cat['name'] ?? '');
$date = strtotime((string) ($row['create_time'] ?? 'now'));
$cover = sq_cover($row['cover'] ?? '', $isWork ? 'work-brand.webp' : 'work-book.webp');
$author = (string) ($row['author'] ?? '');
$tags = trim((string) ($row['tags'] ?? ''));

$groupSlugs = $isWork ? $workSlugs : ['shiqi-news', 'sq-company', 'sq-insight'];
$prev = $next = null;
try {
    $groupCatIds = \think\facade\Db::name('category')->whereIn('slug', $groupSlugs)->column('id');
    if ($groupCatIds) {
        $groupRows = \think\facade\Db::name('article')->whereIn('category_id', $groupCatIds)->where('status', 1)
            ->order('create_time desc, id desc')->field('id,title,title_en')->select()->toArray();
        $pos = null;
        foreach ($groupRows as $gi => $gr) { if ((int) $gr['id'] === (int) ($row['id'] ?? 0)) { $pos = $gi; break; } }
        if ($pos !== null) {
            $next = $groupRows[$pos - 1] ?? null;
            $prev = $groupRows[$pos + 1] ?? null;
        }
    }
} catch (\Throwable $e) {}
?>

<nav class="sq-article-crumb" aria-label="<?= sq_t('面包屑','Breadcrumb') ?>">
  <div class="sq-wrap">
    <div class="sq-crumb">
      <a href="<?= sq_e(sq_url('/')) ?>"><?= sq_t('首页','Home') ?></a><i>/</i>
      <a href="<?= sq_e(sq_url($isWork ? '/c/shiqi-works' : '/c/shiqi-news')) ?>"><?= $isWork ? sq_t('案例','Work') : sq_t('动态','Journal') ?></a><i>/</i>
      <?php if ($catName): ?><a href="<?= sq_e(sq_url('/c/' . $catSlug)) ?>"><?= sq_e($catName) ?></a><i>/</i><?php endif; ?>
      <span><?= sq_e(mb_substr($title, 0, 18)) ?></span>
    </div>
  </div>
</nav>

<?php if ($isWork): ?>

<article class="sq-case">
  <header class="sq-article-head sq-case-head">
    <div class="sq-wrap">
      <p class="sq-kicker">CASE STUDY / <?= sq_e(strtoupper($catSlug)) ?></p>
      <h1><?= sq_e($title) ?></h1>
      <?php if ($summary): ?><p class="sq-case-summary"><?= sq_e($summary) ?></p><?php endif; ?>
      <div class="sq-article-meta">
        <span><i></i><?= sq_e($catName) ?></span>
        <span><i></i><?= date('Y', $date) ?></span>
        <span><i></i><?= sq_t('品牌 / 设计 / 落地','Brand / design / rollout') ?></span>
      </div>
    </div>
  </header>

  <div class="sq-case-cover"><img src="<?= sq_e($cover) ?>" alt="<?= sq_e($title) ?>"></div>

  <div class="sq-case-body">
    <div class="sq-wrap sq-case-grid">
      <aside class="sq-case-side">
        <h3><?= sq_t('项目信息','Project facts') ?></h3>
        <dl>
          <div><dt><?= sq_t('客户','Client') ?></dt><dd><?= sq_e($title) ?></dd></div>
          <div><dt><?= sq_t('服务','Scope') ?></dt><dd><?= sq_e($catName) ?></dd></div>
          <div><dt><?= sq_t('年份','Year') ?></dt><dd><?= date('Y', $date) ?></dd></div>
          <div><dt><?= sq_t('团队','Team') ?></dt><dd><?= sq_e($author ?: 'SHIQI / 17') ?></dd></div>
        </dl>
        <a class="sq-btn sq-btn--ink" href="<?= sq_e(sq_url('/p/contact#form')) ?>"><?= sq_t('做类似的项目','Start a similar project') ?><i>→</i></a>
      </aside>
      <div class="sq-article-body sq-case-content">
        <?= $content ?: '<p>' . sq_e($summary) . '</p>' ?>
        <?= article_comments($row) ?>
      </div>
    </div>
  </div>

  <div class="sq-article-nav">
    <div class="sq-wrap sq-article-nav-in">
      <?php if (!empty($prev)): ?><a href="<?= sq_e(sq_url('/a/' . (int) $prev['id'])) ?>"><span>← PREVIOUS CASE</span><b><?= sq_e(($sqLang && !empty($prev['title_en'])) ? $prev['title_en'] : $prev['title']) ?></b></a><?php else: ?><a href="<?= sq_e(sq_url('/c/shiqi-works')) ?>"><span>← ALL WORK</span><b><?= sq_t('查看全部案例','Back to selected work') ?></b></a><?php endif; ?>
      <?php if (!empty($next)): ?><a href="<?= sq_e(sq_url('/a/' . (int) $next['id'])) ?>"><span>NEXT CASE →</span><b><?= sq_e(($sqLang && !empty($next['title_en'])) ? $next['title_en'] : $next['title']) ?></b></a><?php else: ?><a href="<?= sq_e(sq_url('/p/contact#form')) ?>"><span>NEXT →</span><b><?= sq_t('下一个，是你的品牌','Your brand could be next') ?></b></a><?php endif; ?>
    </div>
  </div>
</article>

<?php else: ?>

<article class="sq-post">
  <header class="sq-article-head">
    <div class="sq-wrap">
      <p class="sq-kicker">JOURNAL / <?= sq_e($catName ?: 'NOTE') ?></p>
      <h1><?= sq_e($title) ?></h1>
      <div class="sq-article-meta">
        <span><i></i><?= date('Y.m.d', $date) ?></span>
        <?php if ($author): ?><span><i></i><?= sq_e($author) ?></span><?php endif; ?>
        <span><i></i><?= sq_e($catName) ?></span>
        <span><i></i><?= (int) ($row['views'] ?? 0) ?> <?= sq_t('次阅读','views') ?></span>
      </div>
    </div>
  </header>

  <div class="sq-article-cover"><img src="<?= sq_e($cover) ?>" alt="<?= sq_e($title) ?>"<?= $cover === '/theme/work-book.webp' ? '' : '' ?>></div>

  <div class="sq-article-body-wrap">
    <div class="sq-wrap">
      <div class="sq-article-body">
        <?= $content ?: '<p>' . sq_e($summary) . '</p>' ?>
        <?= article_comments($row) ?>
      </div>
      <?php if ($tags): ?>
      <div class="sq-article-foot"><?php foreach (preg_split('/[,，\s]+/u', $tags) as $tg): if ($tg !== ''): ?><span>#<?= sq_e($tg) ?></span><?php endif; endforeach; ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="sq-article-nav">
    <div class="sq-wrap sq-article-nav-in">
      <?php if (!empty($prev)): ?><a href="<?= sq_e(sq_url('/a/' . (int) $prev['id'])) ?>"><span>← PREVIOUS</span><b><?= sq_e(($sqLang && !empty($prev['title_en'])) ? $prev['title_en'] : $prev['title']) ?></b></a><?php else: ?><a href="<?= sq_e(sq_url('/c/shiqi-news')) ?>"><span>← JOURNAL</span><b><?= sq_t('返回全部动态','Back to all notes') ?></b></a><?php endif; ?>
      <?php if (!empty($next)): ?><a href="<?= sq_e(sq_url('/a/' . (int) $next['id'])) ?>"><span>NEXT →</span><b><?= sq_e(($sqLang && !empty($next['title_en'])) ? $next['title_en'] : $next['title']) ?></b></a><?php else: ?><a href="<?= sq_e(sq_url('/p/contact#form')) ?>"><span>NEXT →</span><b><?= sq_t('聊聊你的品牌','Talk about your brand') ?></b></a><?php endif; ?>
    </div>
  </div>
</article>

<?php endif; ?>

<section class="sq-article-cta">
  <div class="sq-wrap">
    <div><h3><?= $sqLang ? 'A brand problem worth talking about?' : '手上正好有个品牌问题？' ?></h3><p><?= $sqLang ? 'Send the short version. We reply with the first step, not a brochure.' : '简单说说就行。我们回你第一步该做什么，不发一本画册过来。' ?></p></div>
    <a class="sq-btn sq-btn--white" href="<?= sq_e(sq_url('/p/contact#form')) ?>"><?= sq_t('聊聊项目','Start a conversation') ?><i>→</i></a>
  </div>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>
