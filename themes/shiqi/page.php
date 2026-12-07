<?php include __DIR__ . '/_top.php'; ?>
<?php
$slug = (string) ($row['slug'] ?? '');
$title = ($sqLang && !empty($row['title_en'])) ? $row['title_en'] : (string) ($row['title'] ?? '');
$content = ($sqLang && !empty($row['content_en'])) ? $row['content_en'] : (string) ($row['content'] ?? '');

$serviceGroups = [
    ['no' => '01', 'zh' => '品牌定位', 'en' => 'Positioning', 'lead_zh' => '先想清楚为谁做、凭什么买。', 'lead_en' => 'Who it is for, and why anyone should care.',
     'items_zh' => ['市场与用户研究', '品牌定位与命名', '品牌口号', '品牌故事', '竞品与品类分析'], 'items_en' => ['Market & user research', 'Positioning & naming', 'Tagline', 'Brand story', 'Category audit']],
    ['no' => '02', 'zh' => '品牌形象', 'en' => 'Identity', 'lead_zh' => '把定位长成一套能重复使用的视觉系统。', 'lead_en' => 'Turn the position into a reusable visual system.',
     'items_zh' => ['LOGO 设计', 'VI 基础系统', 'VI 应用系统', '品牌专属字体', '吉祥物与插画'], 'items_en' => ['Logo design', 'Core VI system', 'Applied VI', 'Custom typeface', 'Mascot & illustration']],
    ['no' => '03', 'zh' => '营销工具', 'en' => 'Sales tools', 'lead_zh' => '让销售拿得出手，让客户看得明白。', 'lead_en' => 'Tools the sales team will actually use.',
     'items_zh' => ['企业画册', '产品手册', 'PPT 提案模板', '包装设计', '电商详情页'], 'items_en' => ['Company brochure', 'Product catalogue', 'Deck templates', 'Packaging', 'E-commerce pages']],
    ['no' => '04', 'zh' => '终端落地', 'en' => 'Retail', 'lead_zh' => '从货架到门店，每一次出现都一致。', 'lead_en' => 'Consistent from the shelf to the store.',
     'items_zh' => ['门头与招牌', '专卖店 SI', '展会展台', '陈列物料', '落地监理'], 'items_en' => ['Facade & signage', 'Retail SI', 'Exhibition booth', 'Display materials', 'Production supervision']],
];
$process = [
    ['01','诊断与访谈','Discovery','看财报、看竞品、看门店，和老板、销售、老客户分别聊一遍。'],
    ['02','策略与命名','Strategy','把生意问题收敛成一句定位，再决定品牌叫什么、说什么。'],
    ['03','设计与测试','Design','三套方向，小范围测试，不靠会议室里谁的嗓门大。'],
    ['04','完稿与落地','Rollout','印前、打样、货架、门头，一直跟到第一家店开出来。'],
];
?>

<?php if ($slug === 'about'): ?>

<section class="sq-subhero sq-subhero--red">
  <div class="sq-wrap sq-subhero-in">
    <div class="sq-crumb"><a href="<?= sq_e(sq_url('/')) ?>"><?= sq_t('首页','Home') ?></a><i>/</i><span><?= sq_t('关于十七','Studio') ?></span></div>
    <h1><?= $sqLang ? 'A brand studio<br>that stays for the <span>rollout.</span>' : '不只做一套稿，<br>陪品牌走到<span>落地</span>。' ?></h1>
    <p class="sq-subhero-sub"><?= $sqLang ? 'Founded in Guangzhou in 2013. Twelve people in strategy and design, plus a production network we have used for a decade.' : '2013 年在广州成立。策略与设计十几个人，背后是一张用了十年的印刷、制作和门店施工网络。' ?></p>
    <div class="sq-subhero-meta"><span>EST. 2013 / GUANGZHOU</span><span>STRATEGY · IDENTITY · PACKAGE · RETAIL</span><span>300+ CLIENTS</span></div>
  </div>
</section>

<section class="sq-about-story">
  <div class="sq-wrap">
    <div class="sq-about-story-in">
      <div><p class="sq-kicker">ABOUT / 01</p><h2><?= $sqLang ? 'We started because too many good companies looked smaller than they were.' : '很多好公司，<br>看起来比实际小。' ?></h2></div>
      <div class="sq-about-copy">
        <p><?= $sqLang ? 'In 2013 we were three people and one long table. The first client made industrial cables — excellent product, a logo from 1998, and a website that scared buyers away.' : '2013 年，三个人，一张长桌。第一个客户做工业电缆，产品很好，标志还是 1998 年那版，网站一打开就把采购吓跑了。' ?></p>
        <p><?= $sqLang ? 'We redesigned the identity, rewrote the company profile and rebuilt the exhibition booth. A year later they were introduced as “the brand from the trade show”. That was the job: close the gap between what the company really is and what the market sees.' : '我们重做了标志，重写了公司介绍，把展台也重新搭了一遍。一年后，别人介绍他们，会说“就是展会上那个牌子”。这件事说穿了很简单：把公司真正的实力，和外面看到的样子之间的差距补上。' ?></p>
        <p><?= $sqLang ? 'Twelve years later the team is bigger and the projects are larger, but we still work the same way — one strategist and one designer stay with the project from the first interview to the final print proof. No handover to a junior team after the pitch.' : '十二年过去，团队大了，项目也大了，做法没怎么变：一个策略、一个设计，从第一次访谈跟到最后一次打样。不比稿时来一拨人，签约后换一拨人。' ?></p>
        <div class="sq-sign"><b>SHIQI / 17</b><span>GUANGZHOU · SINCE 2013</span></div>
      </div>
    </div>
    <div class="sq-about-stats">
      <div><b>12<sup>年</sup></b><span><?= sq_t('只做品牌设计','Focused on branding') ?></span></div>
      <div><b>300<sup>+</sup></b><span><?= sq_t('家服务客户','Clients served') ?></span></div>
      <div><b>40<sup>+</sup></b><span><?= sq_t('策略与设计','Strategists & designers') ?></span></div>
      <div><b>26<sup>省</sup></b><span><?= sq_t('项目落地范围','Provinces delivered') ?></span></div>
    </div>
  </div>
</section>

<section class="sq-team">
  <div class="sq-wrap">
    <figure>
      <img src="/theme/team.webp" alt="<?= sq_t('十七设计团队','SHIQI design team') ?>">
      <figcaption><b>17</b><span><?= sq_t('广州 · 策略 / 设计 / 制作','Guangzhou · strategy / design / production') ?></span></figcaption>
    </figure>
  </div>
</section>

<section class="sq-values">
  <div class="sq-wrap">
    <div class="sq-sec-head">
      <div><p class="sq-kicker">HOW WE WORK / 02</p><h2><?= $sqLang ? 'Three rules<br>we do not break.' : '三条规矩，<br>一直没破。' ?></h2></div>
      <p class="sq-sec-note"><?= $sqLang ? 'They sound obvious. Most studios still break at least one of them.' : '听起来都是常识。但大部分公司，至少会破其中一条。' ?></p>
    </div>
    <div class="sq-values-grid">
      <article><span>01</span><h3><?= $sqLang ? 'Solve first, style second' : '先解决问题，再谈风格' ?></h3><p><?= $sqLang ? 'A beautiful mark that does not explain the business is decoration. We start from the sales conversation, the shelf and the tender document.' : '一个解释不了生意的漂亮标志，只是装饰。我们从销售话术、货架和投标文件开始想。' ?></p></article>
      <article><span>02</span><h3><?= $sqLang ? 'One team, all the way' : '一个团队，跟到底' ?></h3><p><?= $sqLang ? 'The people in the pitch are the people doing the work. No silent handover to a production pool after signing.' : '提案时是谁，干活就是谁。签完约不会悄悄换成一堆流水线实习生。' ?></p></article>
      <article><span>03</span><h3><?= $sqLang ? 'Made to be used' : '作品要能被使用' ?></h3><p><?= $sqLang ? 'If the sales team cannot open the file, or the printer cannot reproduce the red, it is not finished. We deliver working systems.' : '销售打不开文件、印刷厂追不出那个红，就不叫完稿。我们交付的是能用的系统。' ?></p></article>
    </div>
  </div>
</section>

<section class="sq-timeline">
  <div class="sq-wrap">
    <div class="sq-sec-head">
      <div><p class="sq-kicker">MILESTONES / 03</p><h2><?= $sqLang ? 'A short<br>history.' : '十几年，<br>几步路。' ?></h2></div>
    </div>
    <div class="sq-timeline-list">
      <article><b>2013</b><h3><?= sq_t('十七设计在广州成立','SHIQI founded in Guangzhou') ?></h3><p><?= sq_t('三个人、一张长桌，第一个客户是工业电缆厂。','Three people, one long table, first client an industrial cable maker.') ?></p></article>
      <article><b>2016</b><h3><?= sq_t('形成自己的 VI 工作方法','Our VI method takes shape') ?></h3><p><?= sq_t('从“画标志”转向“建系统”，开始做品牌基础规范。','From drawing marks to building systems and written guidelines.') ?></p></article>
      <article><b>2019</b><h3><?= sq_t('终端落地团队成型','Retail rollout team formed') ?></h3><p><?= sq_t('门头、SI、展台可以自己监理，不用客户在中间传话。','Signage, SI and booths supervised in-house, no client stuck in the middle.') ?></p></article>
      <article><b>2022</b><h3><?= sq_t('服务客户超过 300 家','300+ clients served') ?></h3><p><?= sq_t('从初创到上市公司，行业覆盖 100 多个细分门类。','From startups to listed companies, across more than 100 categories.') ?></p></article>
      <article><b>2025</b><h3><?= sq_t('品牌方法升级为“四步法”','The four-step method') ?></h3><p><?= sq_t('深洞察、精策略、塑符号、重体验，成为固定流程。','Insight, strategy, symbol, experience — now the standard process.') ?></p></article>
    </div>
  </div>
</section>

<section class="sq-cta">
  <div class="sq-wrap sq-cta-in">
    <div><p class="sq-kicker sq-kicker--light">WORK WITH US</p><h2><?= $sqLang ? 'Come see the studio.<br>Bring the messy version.' : '来工作室坐坐，<br>把没整理过的想法带来。' ?></h2><p><?= $sqLang ? 'Coffee is fine, the table is big, and the first conversation is free.' : '咖啡管够，桌子够大，第一次聊不收钱。' ?></p></div>
    <div class="sq-cta-actions"><a class="sq-btn sq-btn--white" href="<?= sq_e(sq_url('/p/contact#form')) ?>"><?= sq_t('预约来访','Book a visit') ?><i>→</i></a><a class="sq-cta-tel" href="tel:<?= sq_e($sqTel) ?>"><?= sq_e($sqPhone) ?></a></div>
  </div>
  <span class="sq-cta-mark" aria-hidden="true">17</span>
</section>

<?php elseif ($slug === 'service'): ?>

<section class="sq-subhero sq-service-hero">
  <div class="sq-wrap sq-subhero-in">
    <div class="sq-crumb"><a href="<?= sq_e(sq_url('/')) ?>"><?= sq_t('首页','Home') ?></a><i>/</i><span><?= sq_t('服务','Services') ?></span></div>
    <h1><?= $sqLang ? 'Full-service brand,<br>one <span>continuous</span> output.' : '全案服务，<br>全案形象<span>一站式</span>输出。' ?></h1>
    <p class="sq-subhero-sub"><?= $sqLang ? 'Four groups of work. Take the whole thing, or start where the bottleneck is. Either way, one team owns the result.' : '四块工作。可以整包，也可以从最卡的那一块开始。无论哪种，结果只有一个团队负责。' ?></p>
    <div class="sq-subhero-meta"><span>POSITIONING</span><span>IDENTITY</span><span>SALES TOOLS</span><span>RETAIL</span></div>
  </div>
</section>

<section class="sq-service-list">
  <div class="sq-wrap">
    <div class="sq-service-cols">
      <?php foreach ($serviceGroups as $gi => $g): ?>
      <article class="sq-service-col" id="<?= ['strategy','vi','book','store'][$gi] ?? '' ?>">
        <span><?= $g['no'] ?> / <?= $sqLang ? strtoupper($g['en']) : '' ?></span>
        <h2><?= sq_e($sqLang ? $g['en'] : $g['zh']) ?></h2>
        <p><?= sq_e($sqLang ? $g['lead_en'] : $g['lead_zh']) ?></p>
        <ul>
          <?php foreach (($sqLang ? $g['items_en'] : $g['items_zh']) as $it): ?><li><?= sq_e($it) ?></li><?php endforeach; ?>
        </ul>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="sq-service-cta">
      <p><?= $sqLang ? 'Not sure which part you need? Start with a one-hour audit.' : '不确定该从哪块开始？先做一次一小时诊断。' ?></p>
      <a class="sq-btn sq-btn--red" href="<?= sq_e(sq_url('/p/contact#form')) ?>"><?= sq_t('预约诊断','Book an audit') ?><i>→</i></a>
    </div>
  </div>
</section>

<section class="sq-service-process">
  <div class="sq-wrap">
    <div class="sq-sec-head">
      <div><p class="sq-kicker">PROCESS / 02</p><h2><?= $sqLang ? 'How a project<br>actually runs.' : '一个项目，<br>大概这么走。' ?></h2></div>
      <p class="sq-sec-note"><?= $sqLang ? 'Eight to twelve weeks for identity; longer if retail rollout is included. Weekly reviews, one shared folder, no mystery.' : '品牌形象通常 8–12 周；带终端落地会更长。每周一次同步，一个共享文件夹，不玩失踪。' ?></p>
    </div>
    <div class="sq-process-grid">
      <?php foreach ($process as $p): ?>
      <article><b><?= $p[0] ?> / <?= $sqLang ? strtoupper($p[2]) : 'STEP' ?></b><h3><?= sq_e($sqLang ? $p[2] : $p[1]) ?></h3><p><?= sq_e($sqLang ? 'Interviews, category review, strategy, design rounds and production support — all scheduled before kick-off.' : $p[3]) ?></p></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sq-cta">
  <div class="sq-wrap sq-cta-in">
    <div><p class="sq-kicker sq-kicker--light">SCOPE &amp; QUOTE</p><h2><?= $sqLang ? 'Tell us the bottleneck.<br>We will scope from there.' : '告诉我们卡在哪，<br>报价从那里开始。' ?></h2><p><?= $sqLang ? 'Send the company profile, current materials and launch date. We reply with a scope, a timeline and a fixed fee.' : '把公司介绍、现有物料和上线时间发过来。我们回一份范围、排期和固定报价。' ?></p></div>
    <div class="sq-cta-actions"><a class="sq-btn sq-btn--white" href="<?= sq_e(sq_url('/p/contact#form')) ?>"><?= sq_t('获取报价','Request a quote') ?><i>→</i></a><a class="sq-cta-tel" href="tel:<?= sq_e($sqTel) ?>"><?= sq_e($sqPhone) ?></a></div>
  </div>
  <span class="sq-cta-mark" aria-hidden="true">17</span>
</section>

<?php elseif ($slug === 'contact'): ?>

<section class="sq-contact-hero">
  <div class="sq-wrap">
    <div>
      <div class="sq-crumb"><a href="<?= sq_e(sq_url('/')) ?>"><?= sq_t('首页','Home') ?></a><i>/</i><span><?= sq_t('联系','Contact') ?></span></div>
      <h1><?= $sqLang ? 'Let’s make it<br><span>unmissable.</span>' : '让下一次出现，<br><span>无法被忽略。</span>' ?></h1>
    </div>
    <p><?= $sqLang ? 'Tell us what the company does, what has changed, and when you need it. We reply within one working day — usually faster.' : '说说公司做什么、最近有什么变化、什么时候要。一个工作日内回复，通常更快。' ?></p>
  </div>
</section>

<section class="sq-contact-body">
  <div class="sq-wrap">
    <div class="sq-contact-grid">
      <div class="sq-contact-info">
        <p class="sq-kicker">CONTACT / 01</p>
        <h2><?= $sqLang ? 'A real person<br>answers the phone.' : '电话那头，<br>是干活的人。' ?></h2>
        <div class="sq-contact-block"><h3><?= sq_t('电话 / 微信','Phone / WeChat') ?></h3><a class="sq-contact-tel" href="tel:<?= sq_e($sqTel) ?>"><?= sq_e($sqPhone) ?></a></div>
        <div class="sq-contact-block"><h3><?= sq_t('邮箱','Email') ?></h3><a href="mailto:<?= sq_e($sqEmail) ?>"><?= sq_e($sqEmail) ?></a></div>
        <div class="sq-contact-block"><h3><?= sq_t('工作室','Studio') ?></h3><p><?= sq_e($sqAddress) ?></p><div class="sq-contact-hours"><span><?= sq_e($sqHours) ?></span></div></div>
        <div class="sq-contact-block"><h3><?= sq_t('适合找我们的情况','Good fit') ?></h3><p><?= $sqLang ? 'Rebrand, new product line, packaging refresh, retail rollout, or a company that has outgrown its 2015 website.' : '品牌升级、新产品线、包装翻新、终端门店，或者一家公司已经长大了、网站还停在 2015 年。' ?></p></div>
        <div class="sq-contact-note"><b><?= $sqLang ? 'Before you write:' : '发消息前：' ?></b> <?= $sqLang ? 'a rough budget range and a launch date save everyone two rounds of email.' : '大概预算区间和上线时间，能省掉两轮来回。' ?></div>
      </div>

      <div class="sq-form" id="form">
        <div class="sq-form-head"><h2><?= $sqLang ? 'Start a project' : '说说你的项目' ?></h2><span>REPLY IN 1 WORKING DAY</span></div>
        <form id="sqContactForm" method="post" action="#form">
          <div class="sq-field-row">
            <div class="sq-field"><label for="sqName"><?= sq_t('称呼','Your name') ?> <i>*</i></label><input id="sqName" name="name" type="text" placeholder="<?= sq_t('怎么称呼','What should we call you') ?>" required></div>
            <div class="sq-field"><label for="sqPhone"><?= sq_t('手机 / 微信','Phone / WeChat') ?> <i>*</i></label><input id="sqPhone" name="phone" type="text" placeholder="<?= sq_t('方便联系的号码','Reachable number') ?>" required></div>
          </div>
          <div class="sq-field-row">
            <div class="sq-field"><label for="sqCompany"><?= sq_t('公司 / 品牌','Company / brand') ?></label><input id="sqCompany" name="company" type="text" placeholder="<?= sq_t('公司或品牌名','Company or brand') ?>"></div>
            <div class="sq-field"><label for="sqNeed"><?= sq_t('想做什么','What do you need') ?></label>
              <select id="sqNeed" name="need">
                <option value=""><?= sq_t('还没确定','Not sure yet') ?></option>
                <option><?= sq_t('品牌全案','Full rebrand') ?></option>
                <option><?= sq_t('VI / LOGO','VI / logo') ?></option>
                <option><?= sq_t('画册 / PPT','Brochure / deck') ?></option>
                <option><?= sq_t('包装设计','Packaging') ?></option>
                <option><?= sq_t('终端门店','Retail space') ?></option>
              </select>
            </div>
          </div>
          <div class="sq-field"><label for="sqMsg"><?= sq_t('项目情况','Project notes') ?></label><textarea id="sqMsg" name="message" rows="4" placeholder="<?= sq_t('现在做什么、为什么想改、什么时候要上线。','What you do, why you want to change it, and when it needs to launch.') ?>"></textarea></div>
          <button class="sq-btn sq-btn--red" type="submit"><?= sq_t('提交，等我们回电','Send &amp; get a call back') ?><i>→</i></button>
          <p class="sq-form-tip" id="sqFormTip"><?= sq_t('提交后会打开在线客服，也可以直接打电话。','Submitting opens the live chat; you can also call directly.') ?></p>
        </form>
      </div>
    </div>

    <div class="sq-map">
      <div><b><?= $sqLang ? 'SHIQI DESIGN · Haizhu, Guangzhou' : '十七设计 · 广州海珠' ?></b><span><?= sq_e($sqAddress) ?></span></div>
    </div>
  </div>
</section>

<script>
(function(){
  var form = document.getElementById('sqContactForm');
  if (!form) return;
  form.addEventListener('submit', function(e){
    e.preventDefault();
    var name = (form.querySelector('[name=name]') || {}).value || '';
    var phone = (form.querySelector('[name=phone]') || {}).value || '';
    var need = (form.querySelector('[name=need]') || {}).value || '';
    var msg = (form.querySelector('[name=message]') || {}).value || '';
    var text = '品牌咨询：' + name + ' / ' + phone + ' / ' + need + ' / ' + msg;
    if (window.ModeraKefu && typeof window.ModeraKefu.open === 'function') {
      try { window.ModeraKefu.open(text); } catch (err) {}
    }
    var tip = document.getElementById('sqFormTip');
    if (tip) { tip.textContent = '收到了。工作时间内会回电，急件直接拨 <?= sq_e($sqPhone) ?>。'; tip.classList.add('is-ok'); }
  });
})();
</script>

<?php else: ?>

<section class="sq-subhero">
  <div class="sq-wrap sq-subhero-in">
    <div class="sq-crumb"><a href="<?= sq_e(sq_url('/')) ?>"><?= sq_t('首页','Home') ?></a><i>/</i><span><?= sq_e($title) ?></span></div>
    <h1><?= sq_e($title) ?></h1>
  </div>
</section>
<section class="sq-page-simple">
  <div class="sq-wrap"><div class="sq-article-body"><?= $content ?></div></div>
</section>

<?php endif; ?>

<?php include __DIR__ . '/_bottom.php'; ?>
