<?php include __DIR__ . '/_top.php'; ?>
<?php
$works = sq_cases(4);
$news = sq_news(3);

$services = [
    ['品牌全案策划', 'Brand strategy', 'service-1.png', '全套形象一站式输出<br>品牌定位 + 品牌视觉<br>营销物料 + 终端落地'],
    ['VI 形象设计', 'Visual identity', 'service-2.png', '我们致力帮您打造<br>迅速提升形象与效益的<br>整体 VI 方案'],
    ['LOGO 设计', 'Logo design', 'service-3.png', '给品牌创造不一样的视觉印象<br>创意层出不穷　设计表现多样'],
    ['画册 / PPT 设计', 'Brochure / deck', 'service-4.png', '打造画册全新的营销方式<br>精准营销效果锁定潜在客户'],
    ['包装设计', 'Packaging', 'service-5.png', '不只是创意，更是销售<br>提升产品销量'],
    ['终端专卖店', 'Retail space', 'service-6.png', '给品牌创造不一样的视觉印象<br>创意层出不穷　设计表现多样'],
    ['网站建设', 'Website', 'service-7.png', '不只是创意，更是销售<br>提升产品销量'],
    ['吉祥物 / 插画', 'Mascot / illustration', 'service-8.png', '打造形象代言人<br>为品牌传播打下良好基础'],
];

$solutions = [
    ['新品牌', '落地孵化系统建设', '01', 'solution-1.png', '从品牌命名、定位、符号到第一批物料，按开业节奏倒排，确保新品牌第一次出现就成立。'],
    ['老品牌', '二次革命创新', '02', 'solution-2.png', '保留消费者已经记住的资产，重做不合时宜的表达，让老品牌重新进入年轻人的货架。'],
    ['新零售', '迅速扩张发力', '03', 'solution-3.png', '把门店、电商、社媒和加盟体系做成一套可复制的传播与陈列标准，扩张不走样。'],
];

$cores = [
    ['01', '深洞察', 'A deep insight into', '全面深入洞察诊断', '深入洞察品牌的过去、现在和未来，针对品牌的竞争力和健康程度作出重要的评估诊断。'],
    ['02', '精策略', 'Pure strategy', '找到品牌增长路径', '把差异翻译成一句能对内统一、对外说清的话，让每一分设计预算都指向同一个目标。'],
    ['03', '塑符号', 'Plastic symbol', '建立超级视觉符号', '标志、字体、色彩、版式长成一套能重复使用的系统，而不是一张只能看一次的稿。'],
    ['04', '重体验', 'Heavy experience', '每一次出现都一致', '从货架到门店，从画册到朋友圈，所有触点的语气、比例和质感保持同一套标准。'],
];

$clientWorks = [
    ['client-1.jpg', '辰天集团', '标志设计 / VI 设计'],
    ['client-2.jpg', '中投装饰', '标志设计 / VI 设计'],
    ['client-3.jpg', '喆华电子', '标志设计 / VI 设计'],
    ['client-4.jpg', '悠路户外', '标志设计 / VI 设计'],
    ['client-5.jpg', 'KOWI 耳机', '品牌全案 / 包装'],
    ['client-6.jpg', '饰之宝', '标志设计 / 终端'],
    ['client-7.jpg', '灵柔跆拳道', '标志设计 / VI'],
    ['client-8.jpg', '民兴电缆', '画册设计 / 物料'],
];

$voices = [
    ['中投', '与广州十七品牌策划合作一年多的时间，让我们的用户从几百个上升到一万多，企业有了长久的发展。整个设计团队也非常专业，希望以后进行更加深度的合作。'],
    ['西奈子胶粘剂', '广州十七公司的品牌策划和产品设计，都有很强的设计感，与广州十七合作的过程也非常愉快，希望以后有机会再次合作。'],
    ['海贤实业', '广州十七在服务过程中对客户的诉求把握非常准确、能力非常强，所以后期的效果也很满意。'],
    ['浙江粤牛实业有限公司', '与广州十七合作已经快一年了，合作期间能够充分感受到，广州十七在品牌营销策划和 VI 设计服务上的专注和专业。'],
    ['鱼粉官人', '与十七合作你不仅收获一款满意的作品，或一组脑洞大开的设计作品，更重要的是你可以收获一套严谨、科学、实用的方法论。'],
];

$why = [
    ['策略精准', '剑走偏锋，出奇制胜', '顾问式品牌设计咨询<br>快速诊断企业定位与需求', 'target'],
    ['创意独到', '不落俗套，脱颖而出', '多行业服务经验累积<br>精准洞察设计表现的方向', 'idea'],
    ['执行高效', '专属服务，落地快捷', '一对一量身定制方案<br>专属服务团队定制化输出', 'user'],
];

$promise = [
    ['交易保障', 'TRANSACTION SECURITY', '100% 全款委托<br>100% 全责承担<br>不满意退款保障<br>商标注册失败，免费修改至注册成功'],
    ['专业保障', 'PROFESSIONAL SECURITY', '1:3 设计服务<br>100% 实力原创作品<br>32 枚专科设计师平均 6 年实操经验<br>4A 设计师团队 / 总监团队模式'],
    ['经验保障', 'EXPERIENCE IN SECURITY', '累计超 8000+ 设计服务渗透<br>100 多个细分行业<br>50 家知名客户<br>10 家上市公司'],
];

function sqc_icon(string $name): string {
    $icons = [
        'target' => '<circle cx="21" cy="21" r="13"/><circle cx="21" cy="21" r="7"/><circle cx="21" cy="21" r="2" fill="currentColor"/><path d="M21 21l12-12M29 9h4v4"/>',
        'idea' => '<path d="M21 8a10 10 0 0 0-6 18v4h12v-4a10 10 0 0 0-6-18z"/><path d="M17 34h8M18 28h6"/><path d="M6 14h3M33 14h3M9 6l2 2M33 6l-2 2"/>',
        'user' => '<circle cx="21" cy="15" r="7"/><path d="M8 36c1-8 5-12 13-12s12 4 13 12"/><path d="M30 30l4 4 7-8"/>',
    ];
    return '<svg viewBox="0 0 42 42" aria-hidden="true">' . ($icons[$name] ?? $icons['target']) . '</svg>';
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

<section class="sqc-intro">
  <div class="sqc-wrap">
    <h2><?= $sqLang ? '<b>One-stop</b> brand marketing, creative and design.' : '<b>一站式解决</b>企业品牌营销创意和设计需求' ?></h2>
    <p><?= $sqLang ? 'Efficient design process　Precise strategy, execution that lands.' : '高效设计服务模式　精准策略执行落地' ?></p>
  </div>
</section>

<section class="sqc-services">
  <div class="sqc-wrap">
    <ul class="sqc-svc">
      <?php foreach ($services as $i => $s): ?>
      <li>
        <a href="<?= sq_e(sq_url('/p/service')) ?>">
          <span class="sqc-svc-icon"><img src="/theme/assets/classic/<?= sq_e($s[2]) ?>" alt=""></span>
          <h3><?= $sqLang ? sq_e($s[1]) : sq_e($s[0]) ?></h3>
          <i></i>
          <p><?= $sqLang ? '' : $s[3] ?></p>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="sqc-solutions">
  <div class="sqc-sol-head">
    <h2><?= $sqLang ? 'Build a brand system, not a single piece.' : '系统化构建品牌解决方案' ?></h2>
    <p><?= $sqLang ? 'Custom plan / full upgrade / systematic build' : '定制化方案 / 全方位提升 / 系统化构建' ?></p>
  </div>
  <div class="sqc-sol-body">
    <div class="sqc-wrap sqc-sol-grid">
      <div class="sqc-sol-nav" role="tablist">
        <?php foreach ($solutions as $i => $s): ?>
        <button type="button" class="sqc-sol-tab<?= $i === 0 ? ' is-active' : '' ?>" data-sol="<?= $i ?>" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>">
          <b><?= $sqLang ? ['New brand','Existing brand','New retail'][$i] : $s[0] ?></b>
          <span><?= $sqLang ? ['Launch system','Rebrand','Scale up'][$i] : $s[1] ?></span>
          <i>›</i>
        </button>
        <?php endforeach; ?>
      </div>
      <div class="sqc-sol-panels">
        <?php foreach ($solutions as $i => $s): ?>
        <article class="sqc-sol-panel<?= $i === 0 ? ' is-active' : '' ?>" data-sol-panel="<?= $i ?>">
          <div class="sqc-sol-copy">
            <b><?= $s[2] ?></b>
            <h3><?= $sqLang ? ['New brand','Existing brand','New retail'][$i] : $s[0] ?><small><?= $sqLang ? ['Launch system','Rebrand','Scale up'][$i] : $s[1] ?></small></h3>
            <p><?= $sqLang ? 'A practical system built around the way this brand actually sells, launches and grows.' : $s[4] ?></p>
            <a href="<?= sq_e(sq_url('/p/contact')) ?>"><?= sq_t('聊聊这个方案', 'Talk about this') ?> <i>→</i></a>
          </div>
          <figure><img src="/theme/assets/classic/<?= sq_e($s[3]) ?>" alt="<?= sq_e($s[0]) ?>" loading="lazy"></figure>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="sqc-core">
  <div class="sqc-wrap">
    <div class="sqc-head">
      <h2><?= $sqLang ? 'Effective, not decorative.' : '有效出击　制胜之道' ?></h2>
      <p><?= $sqLang ? 'Four core moves that help a brand break through.' : '四大核心助力品牌突破重围' ?></p>
    </div>
    <div class="sqc-core-grid">
      <?php foreach ($cores as $i => $c): ?>
      <article class="<?= $i === 0 ? 'is-lead' : '' ?>">
        <b><?= $c[0] ?></b>
        <div class="sqc-core-copy">
          <h3><?= $sqLang ? sq_e($c[2]) : sq_e($c[1]) ?></h3>
          <small><?= sq_e($c[2]) ?></small>
          <i></i>
          <h4><?= sq_e($c[3]) ?></h4>
          <p><?= $sqLang ? '' : $c[4] ?></p>
        </div>
        <?php if ($i === 0): ?><img src="/theme/assets/classic/core-1.jpg" alt="" loading="lazy"><?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sqc-clients">
  <div class="sqc-wrap">
    <div class="sqc-head">
      <h2><?= $sqLang ? '300+ growing companies served.' : '我们已经服务过300余家成长型企业' ?></h2>
      <p><?= $sqLang ? 'We help them look as good as the company actually is.' : '帮助他们实现形象与品牌提升' ?></p>
    </div>
    <div class="sqc-filter" role="tablist">
      <button type="button" class="is-active" data-filter="all"><?= sq_t('全部案例','All') ?></button>
      <button type="button" data-filter="vi">LOGO / VI设计</button>
      <button type="button" data-filter="book">画册设计</button>
      <button type="button" data-filter="pack">包装设计</button>
      <button type="button" data-filter="store">终端专卖店</button>
      <button type="button" data-filter="web">网站建设</button>
      <button type="button" data-filter="mascot">吉祥物 / 插画</button>
      <button type="button" data-filter="brand">品牌全案策划</button>
    </div>
    <div class="sqc-client-grid">
      <?php foreach ($clientWorks as $i => $cw):
        $cat = ['vi','vi','vi','vi','pack','store','vi','book'][$i];
      ?>
      <a href="<?= sq_e(sq_url('/c/shiqi-works')) ?>" data-cat="<?= $cat ?>">
        <img src="/theme/assets/classic/<?= sq_e($cw[0]) ?>" alt="<?= sq_e($cw[1]) ?>" loading="lazy">
        <span><b><?= sq_e($cw[1]) ?></b><i><?= sq_e($cw[2]) ?></i></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sqc-voices">
  <div class="sqc-voices-bg"></div>
  <div class="sqc-wrap">
    <div class="sqc-voices-head">
      <h2><?= $sqLang ? 'Client voices' : '客户评价' ?></h2>
      <p><?= $sqLang ? 'For brands that want design quality and commercial sense.' : '对那些追求设计品质并渴求经济的品牌而言，朗橙是最佳伙伴' ?></p>
    </div>
    <div class="sqc-voice-grid">
      <?php foreach ($voices as $v): ?>
      <article>
        <h3><?= sq_e($v[0]) ?></h3>
        <p><?= sq_e($v[1]) ?></p>
        <div class="sqc-stars">★★★★★</div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sqc-why">
  <div class="sqc-wrap">
    <div class="sqc-head">
      <h2><?= $sqLang ? 'Why choose us' : '为什么选择我们' ?></h2>
      <p><?= $sqLang ? 'Integrated creative: we understand design, and we understand selling.' : '整合创意的设计模式　懂创意，更懂营销' ?></p>
    </div>
    <div class="sqc-why-grid">
      <?php foreach ($why as $w): ?>
      <article>
        <h3><?= $sqLang ? '' : $w[0] ?></h3>
        <b><?= $sqLang ? '' : $w[1] ?></b>
        <i></i>
        <p><?= $sqLang ? '' : $w[2] ?></p>
        <span class="sqc-why-icon"><?= sqc_icon($w[3]) ?></span>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sqc-promise">
  <div class="sqc-wrap">
    <div class="sqc-head">
      <h2><?= $sqLang ? 'A service model you can hold us to.' : '更好也更靠谱的服务模式' ?></h2>
      <p><?= $sqLang ? 'At SHIQI, a worry-free process is the last line of protection for the client.' : '在深圳十七，全方面无忧的服务是客户最要的保障' ?></p>
    </div>
    <div class="sqc-promise-grid">
      <?php foreach ($promise as $p): ?>
      <article>
        <div class="sqc-promise-tab"><b><?= $sqLang ? explode(' ', $p[1])[0] : $p[0] ?></b><span><?= sq_e($p[1]) ?></span></div>
        <p><?= $sqLang ? '' : $p[2] ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sqc-news">
  <div class="sqc-wrap sqc-news-grid">
    <div class="sqc-news-intro">
      <h2><?= $sqLang ? 'Journal' : '十七动态' ?></h2>
      <small>A DEEP INSIGHT INTO</small>
      <i></i>
      <b><?= $sqLang ? 'Experience across industries,<br>turned into your brand image.' : '集多行业经验之大成<br>为你定制整体形象' ?></b>
      <p><?= $sqLang ? 'Design and upgrade the whole brand image.' : '设计与升级整体品牌形象<br>欢迎致电咨询' ?></p>
      <a href="tel:<?= sq_e($sqTel) ?>"><?= sq_e($sqPhone) ?></a>
    </div>
    <div class="sqc-news-list">
      <?php if ($news): foreach ($news as $n):
        $nt = ($sqLang && !empty($n['title_en'])) ? $n['title_en'] : $n['title'];
        $ns = ($sqLang && !empty($n['summary_en'])) ? $n['summary_en'] : ($n['summary'] ?? '');
        $nd = strtotime((string) ($n['create_time'] ?? 'now'));
      ?>
      <a href="<?= sq_e(sq_url('/a/' . (int) $n['id'])) ?>">
        <time><span><?= date('Y-m', $nd) ?></span><b><?= date('d', $nd) ?></b></time>
        <div><h3><?= sq_e($nt) ?></h3><p><?= sq_e(mb_substr(strip_tags($ns), 0, 105)) ?></p></div>
      </a>
      <?php endforeach; else: ?>
      <a href="<?= sq_e(sq_url('/p/contact')) ?>"><time><span>2026-12</span><b>07</b></time><div><h3>品牌设计到底能给公司带来什么好处？</h3><p>很多时候，品牌设计对一家公司的影响是无形的，一个好的品牌设计能快速建立起品牌形象……</p></div></a>
      <?php endif; ?>
    </div>
  </div>
</section>

<script>
(function () {
  var tabs = document.querySelectorAll('.sqc-sol-tab');
  var panels = document.querySelectorAll('.sqc-sol-panel');
  Array.prototype.forEach.call(tabs, function (tab) {
    tab.addEventListener('click', function () {
      var i = tab.getAttribute('data-sol');
      Array.prototype.forEach.call(tabs, function (t) { t.classList.remove('is-active'); t.setAttribute('aria-selected', 'false'); });
      Array.prototype.forEach.call(panels, function (p) { p.classList.toggle('is-active', p.getAttribute('data-sol-panel') === i); });
      tab.classList.add('is-active'); tab.setAttribute('aria-selected', 'true');
    });
  });

  var filters = document.querySelectorAll('.sqc-filter button');
  var grid = document.querySelector('.sqc-client-grid');
  Array.prototype.forEach.call(filters, function (btn) {
    btn.addEventListener('click', function () {
      Array.prototype.forEach.call(filters, function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      var f = btn.getAttribute('data-filter');
      Array.prototype.forEach.call(grid.children, function (a) {
        a.classList.toggle('is-hide', f !== 'all' && a.getAttribute('data-cat') !== f);
      });
    });
  });
})();
</script>

<?php include __DIR__ . '/_bottom.php'; ?>
