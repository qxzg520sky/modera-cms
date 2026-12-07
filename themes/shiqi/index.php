<?php include __DIR__ . '/_top.php'; ?>
<?php
$works = sq_cases(4);
$news = sq_news(3);
$services = sq_services();
$clients = sq_clients();

function sq_icon(string $name): string {
    $icons = [
        'strategy' => '<path d="M8 30V14h6v16M18 30V8h6v22M28 30V19h6v11" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M5 34h32" stroke="currentColor" stroke-width="1.6"/>',
        'vi' => '<rect x="8" y="8" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M13 28V15l7 13V15M27 15h-4v13h4" fill="none" stroke="currentColor" stroke-width="1.6"/>',
        'logo' => '<circle cx="21" cy="21" r="13" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M14 27c2-6 4-11 7-13 3 4 4 9 5 13" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M11 21h20" stroke="currentColor" stroke-width="1.6"/>',
        'book' => '<path d="M7 10h12a4 4 0 0 1 4 4v20H11a4 4 0 0 1-4-4z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M35 10H23v24h12z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M12 18h6M12 23h6M26 18h6M26 23h6" stroke="currentColor" stroke-width="1.4"/>',
        'pack' => '<path d="M8 15l13-7 13 7v15l-13 6-13-6z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M8 15l13 7 13-7M21 22v14" fill="none" stroke="currentColor" stroke-width="1.6"/>',
        'store' => '<path d="M7 17l3-8h22l3 8" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M7 17h28v6H7zM10 23v12h22V23" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M18 35V27h6v8" fill="none" stroke="currentColor" stroke-width="1.6"/>',
    ];
    return '<svg viewBox="0 0 42 42" aria-hidden="true">' . ($icons[$name] ?? $icons['logo']) . '</svg>';
}
?>

<section class="sq-hero">
  <div class="sq-hero-media"><img src="/theme/hero.webp" alt="<?= sq_t('十七设计工作室', 'SHIQI design studio') ?>"></div>
  <span class="sq-hero-shade"></span>
  <div class="sq-wrap sq-hero-in">
    <p class="sq-kicker sq-kicker--light">SHIQI DESIGN / BRAND &amp; IDENTITY / GUANGZHOU</p>
    <h1><span><?= $sqLang ? 'Make the brand' : '让品牌' ?></span><span class="is-red"><?= $sqLang ? 'seen. Then remembered.' : '先被看见，' ?></span><span><?= $sqLang ? '' : '再被记住。' ?></span></h1>
    <p class="sq-hero-copy"><?= $sqLang ? 'Strategy, identity, packaging and retail spaces for companies that have outgrown their old look. One team from the first workshop to the final artwork.' : '给已经长大、但看起来还没长大的公司做品牌。从第一次策略工作坊，到最后一份完稿，都是同一拨人。' ?></p>
    <div class="sq-hero-actions">
      <a class="sq-btn sq-btn--red" href="<?= sq_e(sq_url('/c/shiqi-works')) ?>"><?= sq_t('看我们的案例', 'View selected work') ?><i>→</i></a>
      <a class="sq-btn sq-btn--line" href="<?= sq_e(sq_url('/p/contact#form')) ?>"><?= sq_t('说说你的项目', 'Start a project') ?><i>↗</i></a>
    </div>
    <ul class="sq-hero-tags"><li><?= sq_t('策略定位', 'Strategy') ?></li><li><?= sq_t('视觉识别', 'Identity') ?></li><li><?= sq_t('包装物料', 'Packaging') ?></li><li><?= sq_t('终端空间', 'Retail') ?></li></ul>
  </div>
  <span class="sq-hero-edge"><?= $sqLang ? 'SCROLL TO EXPLORE' : 'SCROLL / 向下' ?></span>
  <div class="sq-wrap sq-hero-stats">
    <div><b>12<sup>年</sup></b><span><?= sq_t('只做品牌设计', 'Focused on branding') ?></span></div>
    <div><b>300<sup>+</sup></b><span><?= sq_t('家成长型企业', 'Growing companies') ?></span></div>
    <div><b>40<sup>+</sup></b><span><?= sq_t('设计与策略团队', 'Designers &amp; strategists') ?></span></div>
    <div><b>26<sup>省</sup></b><span><?= sq_t('项目落地范围', 'Cities delivered') ?></span></div>
  </div>
</section>

<section class="sq-statement sq-reveal">
  <div class="sq-wrap">
    <p class="sq-kicker">WHAT WE SOLVE / 01</p>
    <h2><?= $sqLang ? 'One team for strategy, design and the last mile of rollout.' : '一站式解决企业<span>品牌营销创意</span>和设计需求' ?></h2>
    <div class="sq-statement-foot">
      <p><?= $sqLang ? 'Efficient design process, precise strategy, execution that actually lands.' : '高效设计服务模式　精准策略执行落地' ?></p>
      <span>BRAND / VI / PACKAGE / SPACE</span>
    </div>
  </div>
</section>

<section class="sq-services sq-reveal" id="services">
  <div class="sq-wrap">
    <div class="sq-sec-head">
      <div><p class="sq-kicker">SERVICES / 02</p><h2><?= $sqLang ? 'Six things we do<br>properly.' : '六件事，<br>做到底。' ?></h2></div>
      <p class="sq-sec-note"><?= $sqLang ? 'Not a menu of deliverables. Each project starts with the business problem, then picks the right pieces.' : '不是把报价单拆成六份卖。先看生意问题，再决定做哪几件事。' ?></p>
    </div>
    <div class="sq-svc-grid">
      <?php foreach ($services as $i => $s): ?>
      <a class="sq-svc" href="<?= sq_e(sq_url('/p/service#' . ['strategy','vi','vi','book','book','store'][$i])) ?>">
        <span class="sq-svc-no">0<?= $i + 1 ?></span>
        <span class="sq-svc-ico"><?= sq_icon($s['icon']) ?></span>
        <h3><?= sq_e($sqLang ? $s['en'] : $s['zh']) ?></h3>
        <p><?= sq_e($sqLang ? $s['desc_en'] : $s['desc_zh']) ?></p>
        <i>↗</i>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sq-works sq-reveal" id="work">
  <div class="sq-wrap">
    <div class="sq-sec-head">
      <div><p class="sq-kicker">SELECTED WORK / 03</p><h2><?= $sqLang ? 'Work that had<br>a job to do.' : '不是好看，<br>是要好用。' ?></h2></div>
      <a class="sq-text-link" href="<?= sq_e(sq_url('/c/shiqi-works')) ?>"><?= sq_t('全部案例', 'All work') ?> <i>→</i></a>
    </div>
    <div class="sq-work-grid">
      <?php if ($works): foreach ($works as $idx => $w):
        $wt = ($sqLang && !empty($w['title_en'])) ? $w['title_en'] : $w['title'];
        $wc = sq_cat_name((int) $w['category_id']);
        $cover = sq_cover($w['cover'] ?? '', ['work-brand.webp','work-pack.webp','work-store.webp','work-book.webp'][$idx % 4]);
      ?>
      <a class="sq-work<?= $idx === 0 ? ' is-lead' : '' ?>" href="<?= sq_e(sq_url('/a/' . (int) $w['id'])) ?>">
        <img src="<?= sq_e($cover) ?>" alt="<?= sq_e($wt) ?>" loading="lazy">
        <span class="sq-work-shade"></span>
        <span class="sq-work-cap"><i><?= sq_e($wc) ?></i><b><?= sq_e($wt) ?></b><em>0<?= $idx + 1 ?> / VIEW CASE ↗</em></span>
      </a>
      <?php endforeach; else: ?>
      <?php foreach ([['work-brand.webp','KOWI 耳机','VI 形象'],['work-pack.webp','椰芝吉','包装设计'],['work-store.webp','饰之宝','终端门店'],['work-book.webp','民兴电缆','画册物料']] as $idx => $d): ?>
      <a class="sq-work<?= $idx === 0 ? ' is-lead' : '' ?>" href="<?= sq_e(sq_url('/c/shiqi-works')) ?>">
        <img src="/theme/<?= sq_e($d[0]) ?>" alt="<?= sq_e($d[1]) ?>" loading="lazy">
        <span class="sq-work-shade"></span>
        <span class="sq-work-cap"><i><?= sq_e($d[2]) ?></i><b><?= sq_e($d[1]) ?></b><em>0<?= $idx + 1 ?> / VIEW CASE ↗</em></span>
      </a>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<section class="sq-method sq-reveal" id="method">
  <div class="sq-wrap sq-method-grid">
    <div class="sq-method-intro">
      <p class="sq-kicker sq-kicker--light">HOW WE THINK / 04</p>
      <h2><?= $sqLang ? 'Effective, not<br>decorative.' : '有效出击，<br>才是制胜之道。' ?></h2>
      <p><?= $sqLang ? 'Four moves, in this order. Skipping one usually means paying for it later.' : '四步，按顺序来。跳一步，后面通常要补学费。' ?></p>
      <span class="sq-method-stamp">17<small>DESIGN<br>METHOD</small></span>
    </div>
    <div class="sq-method-list">
      <?php $ms = [
        ['01','深洞察','A deep insight','把品牌过去、现在和未来翻一遍，找到真正能成立的差异点。','Audit the brand, the category and the customer before drawing anything.'],
        ['02','精策略','Pure strategy','把差异翻译成一句能对内统一、对外说清的话。','Turn the difference into one sentence the whole company can use.'],
        ['03','塑符号','Plastic symbol','标志、字体、色彩、版式，长成一套能重复使用的系统。','Build a flexible identity system, not a one-off logo.'],
        ['04','重体验','Heavy experience','从货架到门店，从画册到朋友圈，每一次出现都一致。','Make every touchpoint — shelf, store, print, feed — feel the same.'],
      ]; foreach ($ms as $m): ?>
      <article><b><?= $m[0] ?></b><div><h3><?= $sqLang ? $m[2] : $m[1] ?></h3><p><?= sq_e($sqLang ? $m[4] : $m[3]) ?></p></div><i>＋</i></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sq-clients sq-reveal" id="clients">
  <div class="sq-wrap">
    <div class="sq-sec-head">
      <div><p class="sq-kicker">CLIENTS / 05</p><h2><?= $sqLang ? '300+ companies<br>have trusted us.' : '已经服务过<br>300 余家成长型企业。' ?></h2></div>
      <p class="sq-sec-note"><?= $sqLang ? 'Different industries, same job: make the brand look as good as the company actually is.' : '行业不同，事情一样：让品牌看起来，配得上这家公司真正的实力。' ?></p>
    </div>
    <div class="sq-client-tabs" role="tablist">
      <?php $cts = [['all','全部','All'],['brand','品牌全案','Brand'],['vi','VI 形象','Identity'],['pack','包装设计','Packaging'],['store','终端门店','Retail'],['book','画册物料','Print']]; foreach ($cts as $ct): ?>
      <button type="button" class="sq-client-tab<?= $ct[0] === 'all' ? ' is-active' : '' ?>" data-filter="<?= $ct[0] ?>"><?= $sqLang ? $ct[2] : $ct[1] ?></button>
      <?php endforeach; ?>
    </div>
    <div class="sq-client-wall">
      <?php foreach ($clients as $c): ?>
      <div class="sq-client sq-client--<?= sq_e($c['style']) ?>" data-cat="<?= sq_e($c['cat']) ?>"><b><?= sq_e($sqLang ? $c['en'] : $c['name']) ?></b><span><?= sq_e($sqLang ? $c['name'] : $c['en']) ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sq-voices sq-reveal">
  <div class="sq-wrap">
    <div class="sq-sec-head">
      <div><p class="sq-kicker">CLIENT VOICES / 06</p><h2><?= $sqLang ? 'They said it<br>better than us.' : '客户怎么说，<br>比我们自己说可信。' ?></h2></div>
      <p class="sq-sec-note"><?= $sqLang ? 'Long-term clients, not one-off projects. Most of them came back for the second and third round.' : '多数不是一锤子买卖。第二轮、第三轮还找过来，才算数。' ?></p>
    </div>
    <div class="sq-voice-track">
      <?php $vs = [
        ['中投','与十七合作一年多，从几百个用户做到一万多。设计团队专业，沟通不绕弯。'],
        ['西奈子胶粘剂','品牌策划和产品设计都很有设计感，诉求把握准确，合作过程很愉快。'],
        ['海贤实业','服务过程对客户诉求把握非常准确，能力强、响应快，后期效果很满意。'],
        ['浙江粤牛实业','合作快一年，品牌营销策划和 VI 设计服务都很专业，能感受到用心。'],
        ['鱼粉官人','不只是拿到一套满意的设计，还学到一套严谨、科学、实用的品牌方法。'],
      ]; foreach ($vs as $v): ?>
      <article><div class="sq-stars">★★★★★</div><p>“<?= sq_e($v[1]) ?>”</p><footer><b><?= sq_e($v[0]) ?></b><span><?= sq_t('品牌负责人', 'Brand lead') ?></span></footer></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sq-why sq-reveal">
  <div class="sq-wrap">
    <div class="sq-sec-head">
      <div><p class="sq-kicker">WHY SHIQI / 07</p><h2><?= $sqLang ? 'Why clients<br>stay.' : '为什么选择我们。' ?></h2></div>
      <p class="sq-sec-note"><?= $sqLang ? 'Integrated creative, but judged by business results.' : '整合创意的设计模式，懂创意，更懂营销。' ?></p>
    </div>
    <div class="sq-why-grid">
      <article><span>01</span><h3><?= $sqLang ? 'Sharp strategy' : '策略精准' ?></h3><b><?= $sqLang ? 'Straight to the real problem.' : '剑走偏锋，出奇制胜' ?></b><p><?= $sqLang ? 'We ask the uncomfortable questions first, so the design does not solve the wrong problem.' : '顾问式品牌设计咨询，快速诊断企业定位与真实需求。' ?></p><i>◎</i></article>
      <article><span>02</span><h3><?= $sqLang ? 'Original thinking' : '创意独到' ?></h3><b><?= $sqLang ? 'Not another template.' : '不落俗套，脱颖而出' ?></b><p><?= $sqLang ? 'Category experience, but no recycled layouts. The idea has to belong to you.' : '多行业服务经验积累，精准洞察设计表现的方向。' ?></p><i>✦</i></article>
      <article><span>03</span><h3><?= $sqLang ? 'Execution that lands' : '执行高效' ?></h3><b><?= $sqLang ? 'One team, all the way down.' : '专属服务，落地快捷' ?></b><p><?= $sqLang ? 'A dedicated team follows the artwork through print, production and store rollout.' : '一对一量身定制方案，专属服务团队定制化输出。' ?></p><i>↗</i></article>
    </div>
  </div>
</section>

<section class="sq-promise sq-reveal">
  <div class="sq-wrap">
    <div class="sq-sec-head">
      <div><p class="sq-kicker">OUR PROMISE / 08</p><h2><?= $sqLang ? 'A service model<br>you can hold us to.' : '更好也更靠谱的<br>服务模式。' ?></h2></div>
      <p class="sq-sec-note"><?= $sqLang ? 'Clear scope, clear ownership, clear consequences. No surprises at the end.' : '在十七，全面无忧的服务是客户最后的保障。' ?></p>
    </div>
    <div class="sq-promise-grid">
      <article><span><?= sq_t('交易保障', 'TRANSACTION') ?><i>SECURITY</i></span><h3>100% 全款委托</h3><ul><li>100% 全责承担</li><li>不满意退款保障</li><li>商标注册失败免费修改</li></ul><b>01</b></article>
      <article><span><?= sq_t('专业保障', 'PROFESSIONAL') ?><i>SECURITY</i></span><h3>1:3 设计服务</h3><ul><li>100% 实力原创作品</li><li>32 位专科设计师平均 6 年经验</li><li>4A 设计团队支持</li></ul><b>02</b></article>
      <article><span><?= sq_t('经验保障', 'EXPERIENCE') ?><i>IN SECURITY</i></span><h3>累计 8000+ 项目</h3><ul><li>100 多个细分行业</li><li>50 家知名客户</li><li>10 家上市公司服务经验</li></ul><b>03</b></article>
    </div>
  </div>
</section>

<section class="sq-journal sq-reveal">
  <div class="sq-wrap">
    <div class="sq-sec-head">
      <div><p class="sq-kicker">JOURNAL / 09</p><h2><?= $sqLang ? 'Notes from<br>the studio.' : '十七动态。' ?></h2></div>
      <a class="sq-text-link" href="<?= sq_e(sq_url('/c/shiqi-news')) ?>"><?= sq_t('全部动态', 'All notes') ?> <i>→</i></a>
    </div>
    <div class="sq-journal-list">
      <?php if ($news): foreach ($news as $n):
        $nt = ($sqLang && !empty($n['title_en'])) ? $n['title_en'] : $n['title'];
        $ns = ($sqLang && !empty($n['summary_en'])) ? $n['summary_en'] : ($n['summary'] ?? '');
        $nd = strtotime((string) ($n['create_time'] ?? 'now'));
      ?>
      <a href="<?= sq_e(sq_url('/a/' . (int) $n['id'])) ?>">
        <time><b><?= date('m-d', $nd) ?></b><span><?= date('Y', $nd) ?></span></time>
        <div><h3><?= sq_e($nt) ?></h3><p><?= sq_e(mb_substr(strip_tags($ns), 0, 90)) ?></p></div>
        <i>↗</i>
      </a>
      <?php endforeach; else: ?>
      <a href="<?= sq_e(sq_url('/p/contact')) ?>"><time><b>12-07</b><span>2026</span></time><div><h3>品牌设计到底能给公司带来什么好处？</h3><p>很多时候，品牌设计对一家公司的影响是无形的……</p></div><i>↗</i></a>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="sq-cta">
  <div class="sq-wrap sq-cta-in">
    <div>
      <p class="sq-kicker sq-kicker--light">START A PROJECT / 10</p>
      <h2><?= $sqLang ? 'Your next brand upgrade<br>starts with one call.' : '下一次品牌升级，<br>从一个电话开始。' ?></h2>
      <p><?= $sqLang ? 'Tell us what the company does and where you want it to go. We will tell you what we would do first.' : '说说公司现在做什么、接下来想去哪。我们先告诉你，第一步该做什么。' ?></p>
    </div>
    <div class="sq-cta-actions">
      <a class="sq-btn sq-btn--white" href="<?= sq_e(sq_url('/p/contact#form')) ?>"><?= sq_t('预约品牌诊断', 'Book a brand audit') ?><i>→</i></a>
      <a class="sq-cta-tel" href="tel:<?= sq_e($sqTel) ?>"><?= sq_e($sqPhone) ?></a>
    </div>
  </div>
  <span class="sq-cta-mark" aria-hidden="true">17</span>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>
