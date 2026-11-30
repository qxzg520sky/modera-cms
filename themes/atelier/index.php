<?php include __DIR__ . '/_top.php'; ?>
<?php
$contactUrl = lang_path('/p/' . ($contactPage['slug'] ?? 'contact'));
$newsCat = null;
foreach ($nav as $c) {
    if (($c['slug'] ?? '') === 'news') { $newsCat = $c; }
}
$newsUrl = lang_path('/c/' . ($newsCat['slug'] ?? 'news'));

$works = [
    ['no' => '01', 'img' => '/theme/atelier-work2.jpg', 'client' => 'MERIDIAN', 'name' => at_t('下一代私人银行体验', 'A private bank, rethought'), 'cat' => at_t('数字产品 · 品牌系统', 'DIGITAL PRODUCT · BRAND'), 'year' => '2026'],
    ['no' => '02', 'img' => '/theme/atelier-work1.jpg', 'client' => 'FORM / OBJECT', 'name' => at_t('家居品牌重塑与出版', 'A furniture brand, re-edited'), 'cat' => at_t('品牌策略 · 编辑设计', 'BRAND STRATEGY · EDITORIAL'), 'year' => '2025'],
    ['no' => '03', 'img' => '/theme/atelier-work4.jpg', 'client' => 'SIGNAL', 'name' => at_t('城市美术馆数字导览', 'A museum, in motion'), 'cat' => at_t('体验设计 · 动态视觉', 'EXPERIENCE · MOTION'), 'year' => '2025'],
    ['no' => '04', 'img' => '/theme/atelier-work3.jpg', 'client' => 'KIN', 'name' => at_t('身心护理品牌与包装', 'Care, made tangible'), 'cat' => at_t('品牌识别 · 包装', 'IDENTITY · PACKAGING'), 'year' => '2024'],
];
$services = [
    ['no' => '01', 'name' => at_t('品牌策略', 'Brand strategy'), 'en' => 'POSITIONING / NAMING / ARCHITECTURE', 'desc' => at_t('从市场、人群与业务目标出发，找到一句真正能站住的定位，并把它拆成可执行的品牌系统。', 'From market, audience and business goals, we find a position that holds, then turn it into an executable brand system.')],
    ['no' => '02', 'name' => at_t('视觉识别', 'Identity systems'), 'en' => 'LOGOTYPE / TYPE / COLOUR / MOTION', 'desc' => at_t('不做一套只适合提案的 VI。标志、字体、色彩与动态，都按真实媒介和真实使用场景设计。', 'Not a VI deck that only works in a pitch. Logotype, type, colour and motion are designed for real media and real use.')],
    ['no' => '03', 'name' => at_t('数字产品', 'Digital products'), 'en' => 'UX / UI / DESIGN SYSTEMS', 'desc' => at_t('从信息架构到组件库，把复杂业务收进一个清楚、可维护、能持续迭代的产品界面。', 'From information architecture to component libraries, we turn complex business into a clear, maintainable product interface.')],
    ['no' => '04', 'name' => at_t('网站与体验', 'Web experiences'), 'en' => 'CREATIVE DEVELOPMENT / CMS', 'desc' => at_t('艺术指导与工程实现同一张桌子。动效、响应式与内容结构一起决定，而不是最后再补。', 'Art direction and engineering at the same table. Motion, responsiveness and content structure are decided together, not patched on at the end.')],
    ['no' => '05', 'name' => at_t('动态与内容', 'Motion & content'), 'en' => 'FILM / 3D / ART DIRECTION', 'desc' => at_t('为品牌建立可延展的动态语言与内容模板，让每一次发布都快、准、仍然像你。', 'Extendable motion languages and content templates so every release is fast, sharp and still unmistakably yours.')],
];
$method = [
    ['no' => '01', 'name' => at_t('倾听', 'Listen'), 'desc' => at_t('访谈、审计、走现场。先把真正的问题找出来，而不是急着给答案。', 'Interviews, audits, site visits. Find the real problem before rushing to an answer.')],
    ['no' => '02', 'name' => at_t('定义', 'Frame'), 'desc' => at_t('把目标、边界与取舍写成一句话。所有人对“为什么做”达成一致。', 'Turn goals, boundaries and trade-offs into one sentence. Everyone agrees on why.')],
    ['no' => '03', 'name' => at_t('制作', 'Make'), 'desc' => at_t('策略、设计、代码并行推进。每一轮都拿真实媒介验证，而不是只看效果图。', 'Strategy, design and code move in parallel. Every round is tested in real media, not just mockups.')],
    ['no' => '04', 'name' => at_t('交付', 'Ship'), 'desc' => at_t('上线只是开始。交付系统、规范与培训，让团队能自己继续往前走。', 'Launch is the start. We hand over systems, guidelines and training so the team can keep moving.')],
];
$posts = [
    ['img' => '/theme/atelier-work1.jpg', 'date' => '2026.11.24', 'tag' => at_t('编辑设计', 'EDITORIAL'), 'title' => at_t('一本品牌手册，应该像一本好杂志', 'A brand book should read like a good magazine'), 'desc' => at_t('规范不是用来锁死创意的，它应该让下一个人更容易做出对的判断。', 'Guidelines should not lock creativity down. They should help the next person make better decisions.')],
    ['img' => '/theme/atelier-about.jpg', 'date' => '2026.11.16', 'tag' => at_t('工作室', 'STUDIO'), 'title' => at_t('我们为什么把工程放进设计流程', 'Why engineering sits inside our design process'), 'desc' => at_t('很多体验问题不是视觉问题，而是结构问题。越早让代码进来，越少返工。', 'Many experience problems are structural, not visual. Bring code in earlier and you rework less.')],
    ['img' => '/theme/atelier-work4.jpg', 'date' => '2026.11.06', 'tag' => at_t('动态视觉', 'MOTION'), 'title' => at_t('动效不是装饰，是叙事节奏', 'Motion is pacing, not decoration'), 'desc' => at_t('什么时候停、什么时候转、什么时候让用户自己控制，才是动态设计的核心。', 'When to stop, when to turn and when to hand control back is the core of motion design.')],
];
?>
<section class="at-hero">
  <div class="at-hero-copy">
    <div class="at-hero-top">
      <span class="at-kicker">INDEPENDENT CREATIVE STUDIO / SHANGHAI</span>
      <span class="at-hero-index">01 — 06</span>
    </div>
    <h1><?= e(at_t('数字体验，', 'Digital experiences,')) ?><br><em><?= e(at_t('有意图地发生。', 'built with intent.')) ?></em></h1>
    <p><?= e(at_t('北岸是一家独立的数字创意工作室。我们为品牌、产品与文化机构，做策略、视觉与体验——从第一句定位，到最后一行动效。', 'Atelier North is an independent digital studio. We build strategy, identity and experience for brands, products and cultural institutions — from the first positioning line to the last frame of motion.')) ?></p>
    <div class="at-hero-bottom">
      <a class="at-btn at-btn-ink" href="<?= e($contactUrl) ?>"><?= e(at_t('聊聊你的项目', 'Talk about your project')) ?> ↗</a>
      <div class="at-hero-meta"><b>12</b><span><?= e(at_t('年，持续只做一件事', 'years doing one thing well')) ?></span></div>
    </div>
  </div>
  <div class="at-hero-visual">
    <img src="/theme/atelier-hero.jpg" alt="<?= e(at_t('玻璃与金属构成的工作室装置', 'A studio sculpture in glass and metal')) ?>">
    <div class="at-hero-tag"><span>ART DIRECTION</span><b>FORM / 02</b></div>
    <div class="at-hero-caption"><?= e(at_t('为数字品牌做可以被触摸的视觉。', 'Making visual identity something you can feel.')) ?></div>
  </div>
  <div class="at-hero-edge"><?= e(at_t('向下浏览', 'SCROLL')) ?><i></i></div>
</section>

<div class="at-ticker" aria-hidden="true">
  <div class="at-ticker-track">
    <span>BRAND STRATEGY</span><i>✳</i><span>IDENTITY SYSTEMS</span><i>✳</i><span>DIGITAL PRODUCTS</span><i>✳</i><span>WEB EXPERIENCES</span><i>✳</i><span>MOTION & CONTENT</span><i>✳</i>
    <span>BRAND STRATEGY</span><i>✳</i><span>IDENTITY SYSTEMS</span><i>✳</i><span>DIGITAL PRODUCTS</span><i>✳</i><span>WEB EXPERIENCES</span><i>✳</i><span>MOTION & CONTENT</span><i>✳</i>
  </div>
</div>

<section class="at-manifesto">
  <div class="at-wrap at-manifesto-grid">
    <div class="at-manifesto-label"><span class="at-kicker">01 / APPROACH</span><p><?= e(at_t('我们相信', 'WE BELIEVE')) ?></p></div>
    <div class="at-manifesto-copy">
      <h2><?= e(at_t('好的设计，不是让页面更热闹，而是让', 'Good design does not make a page louder. It makes the')) ?> <em><?= e(at_t('判断更清楚。', 'decision clearer.')) ?></em></h2>
      <p><?= e(at_t('在一个所有品牌都在争抢注意力的时代，我们更关心你希望被记住什么。策略先于形式，内容先于装饰，系统先于单页。', 'In a market where every brand fights for attention, we care about what you want to be remembered for. Strategy before form, content before decoration, systems before single pages.')) ?></p>
      <div class="at-stats">
        <div><b>48</b><span><?= e(at_t('个已上线项目', 'launched projects')) ?></span></div>
        <div><b>9</b><span><?= e(at_t('个长期合作品牌', 'long-term partners')) ?></span></div>
        <div><b>4</b><span><?= e(at_t('项设计奖项', 'design awards')) ?></span></div>
        <div><b>12</b><span><?= e(at_t('年工作室经验', 'years in practice')) ?></span></div>
      </div>
    </div>
  </div>
</section>

<section class="at-work" id="work">
  <div class="at-wrap">
    <div class="at-sec-head">
      <span class="at-kicker">02 / SELECTED WORK</span>
      <h2><?= e(at_t('最近做的事', 'Selected work')) ?></h2>
      <span class="at-sec-note">2024 — 2026</span>
    </div>
    <div class="at-work-grid">
      <?php foreach ($works as $w): ?>
      <a class="at-work-card" href="<?= e($contactUrl) ?>">
        <div class="at-work-img"><img src="<?= e($w['img']) ?>" alt="<?= e($w['name']) ?>" loading="lazy"><span><?= e($w['no']) ?></span></div>
        <div class="at-work-meta">
          <div><small><?= e($w['client']) ?></small><h3><?= e($w['name']) ?></h3></div>
          <div class="at-work-side"><em><?= e($w['cat']) ?></em><b><?= e($w['year']) ?></b><i>↗</i></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="at-work-foot"><span><?= e(at_t('更多项目可在工作室查看', 'More projects available at the studio')) ?></span><a class="at-link" href="<?= e($contactUrl) ?>"><?= e(at_t('预约来访', 'Book a visit')) ?> →</a></div>
  </div>
</section>

<section class="at-services" id="services">
  <div class="at-wrap at-services-grid">
    <div class="at-services-head">
      <span class="at-kicker light">03 / SERVICES</span>
      <h2><?= e(at_t('我们做的五件事', 'Five things we do')) ?></h2>
      <p><?= e(at_t('可以只做一段，也可以从定位一路做到上线。无论范围多大，策略、设计与工程都在同一张桌上。', 'Start with one stage or go from positioning to launch. Whatever the scope, strategy, design and engineering sit at the same table.')) ?></p>
    </div>
    <div class="at-service-list">
      <?php foreach ($services as $s): ?>
      <article class="at-service">
        <span class="at-service-no"><?= e($s['no']) ?></span>
        <div class="at-service-main"><small><?= e($s['en']) ?></small><h3><?= e($s['name']) ?></h3><p><?= e($s['desc']) ?></p></div>
        <i>↗</i>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="at-method" id="method">
  <div class="at-wrap">
    <div class="at-method-head">
      <span class="at-kicker">04 / METHOD</span>
      <h2><?= e(at_t('四步，把复杂做简单', 'Four steps, less noise')) ?></h2>
      <p><?= e(at_t('不是一条流水线，而是一套让判断、设计与实现保持同频的工作方式。', 'Not an assembly line, but a way of working that keeps judgment, design and implementation in the same rhythm.')) ?></p>
    </div>
    <div class="at-method-grid">
      <?php foreach ($method as $m): ?>
      <div class="at-step">
        <b><?= e($m['no']) ?></b>
        <h3><?= e($m['name']) ?></h3>
        <p><?= e($m['desc']) ?></p>
        <span></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="at-studio">
  <div class="at-wrap at-studio-grid">
    <div class="at-studio-img">
      <img src="/theme/atelier-about.jpg" alt="<?= e(at_t('北岸工作室', 'Atelier North studio')) ?>" loading="lazy">
      <span>STUDIO / SHANGHAI</span>
    </div>
    <div class="at-studio-copy">
      <span class="at-kicker">05 / STUDIO</span>
      <h2><?= e(at_t('一间不大的工作室，', 'A small studio,')) ?><br><em><?= e(at_t('只做想清楚的事。', 'with a clear point of view.')) ?></em></h2>
      <p><?= e(at_t('我们只有十几个人：策略、设计、工程与制作坐在一起。没有层层转述，也没有把关键判断交给外包。你见到的人，就是做事的人。', 'We are a team of just over ten: strategy, design, engineering and production in one room. No layers of retelling, no handing key decisions to outside vendors. The people you meet are the people doing the work.')) ?></p>
      <p><?= e(at_t('我们挑项目，不看预算大小，而看这件事是否值得被认真做。长期合作，比一次漂亮的提案更重要。', 'We choose projects by whether the work is worth doing well, not by budget size. A long relationship matters more than one beautiful pitch.')) ?></p>
      <div class="at-awards">
        <div><b>2026</b><span>D&AD Wood Pencil</span></div>
        <div><b>2025</b><span>One Show Merit</span></div>
        <div><b>2024</b><span>Tokyo TDC Selected</span></div>
      </div>
      <a class="at-link" href="<?= e(lang_path('/p/about')) ?>"><?= e(at_t('更多关于工作室', 'More about the studio')) ?> →</a>
    </div>
  </div>
</section>

<section class="at-journal" id="journal">
  <div class="at-wrap">
    <div class="at-journal-head">
      <div><span class="at-kicker">06 / JOURNAL</span><h2><?= e(at_t('工作笔记', 'Field notes')) ?></h2></div>
      <a class="at-link" href="<?= e($newsUrl) ?>"><?= e(at_t('全部文章', 'All notes')) ?> →</a>
    </div>
    <div class="at-post-grid">
      <?php foreach ($posts as $p): ?>
      <article class="at-post">
        <a class="at-post-img" href="<?= e($newsUrl) ?>"><img src="<?= e($p['img']) ?>" alt="<?= e($p['title']) ?>" loading="lazy"><span><?= e($p['tag']) ?></span></a>
        <time><?= e($p['date']) ?></time>
        <h3><a href="<?= e($newsUrl) ?>"><?= e($p['title']) ?></a></h3>
        <p><?= e($p['desc']) ?></p>
        <a class="at-link" href="<?= e($newsUrl) ?>"><?= e(at_t('阅读', 'Read')) ?> ↗</a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="at-cta">
  <div class="at-wrap">
    <span class="at-kicker light">START A CONVERSATION</span>
    <h2><?= e(at_t('做点值得留下的东西。', 'Make something worth keeping.')) ?></h2>
    <div class="at-cta-bottom">
      <p><?= e(at_t('如果你有一个还没想清楚的品牌、产品或体验，我们可以从一次 45 分钟的对话开始。', 'If you have a brand, product or experience that is not quite clear yet, we can start with a 45-minute conversation.')) ?></p>
      <a class="at-btn at-btn-paper" href="<?= e($contactUrl) ?>"><?= e(at_t('发起项目', 'Start a project')) ?> ↗</a>
    </div>
  </div>
  <div class="at-cta-mark" aria-hidden="true">A/N</div>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>
