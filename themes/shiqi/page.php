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

<section class="sqx-banner sqx-about-banner">
  <div class="sq-wrap">
    <div class="sq-crumb"><a href="<?= sq_e(sq_url('/')) ?>"><?= sq_t('首页','Home') ?></a><i>/</i><span><?= sq_t('关于十七','Studio') ?></span></div>
    <h1><?= $sqLang ? 'SHIQI — a marketing-driven brand partner.' : '十七设计，营销型品牌解决方案提供者' ?></h1>
    <p><?= $sqLang ? 'Thirteen years of brand design, helping companies stand out.' : '十三年品牌设计积淀　助您的品牌更出众' ?></p>
  </div>
</section>

<section class="sqx-about-main">
  <div class="sq-wrap">
    <div class="sqx-about-intro">
      <div>
        <h2>ABOUT / <?= sq_t('关于','Studio') ?></h2>
        <p class="lead"><?= $sqLang ? 'Thirteen years of staying with one thing.' : '十三年坚持，令品牌深入人心。' ?></p>
      </div>
      <div class="copy">
        <h3><?= $sqLang ? '360° image upgrade for business growth' : '360度形象提升　助力企业营销' ?></h3>
        <p><?= $sqLang ? 'SHIQI has always kept an international design view and a practical working style, providing brand strategy, identity (logo and VI), packaging, brochure, product photography and retail space as one integrated service.' : '广州十七品牌策划设计有限公司始终坚持国际化的设计观和务实的风格；为客户提供品牌策略、品牌定位设计（LOGO设计、VI设计、包装设计、画册设计、产品摄影、商业空间设计等）一体化定位设计推广与策略传播服务。' ?></p>
        <p><?= $sqLang ? 'We start from strategy and original expression, dig out the brand’s temperament and shape a differentiated image. Commercial insight and creative thinking are combined to build a strong brand experience at every touchpoint.' : '为客户提供形象策略设计解决方案，以策略为导向及原创表现力，挖掘品牌独特气质，塑造品牌差异化形象。我们探寻商业洞察与创意思维的完美契合，用“跨界”与“互联”的思维，致力于创造最具个性和实效性的品牌体验，多维度、全方位地为客户塑造强势品牌，并以此为基础建立品牌溢价系统。' ?></p>
      </div>
    </div>

    <div class="sqx-about-values">
      <article>
        <h3><?= sq_t('策略定位','Strategy') ?></h3><i></i>
        <p><?= $sqLang ? 'Consultative brand design. Fast diagnosis of positioning and demand.' : '顾问式品牌设计咨询<br>快速诊断企业定位与需求' ?></p>
        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><circle cx="30" cy="34" r="21"/><circle cx="30" cy="34" r="12"/><circle cx="30" cy="34" r="3"/><path d="M30 13V3m0 62V55M9 34H3m54 0h6"/></svg>
      </article>
      <article>
        <h3><?= sq_t('超级创意','Creative') ?></h3><i></i>
        <p><?= $sqLang ? 'Build a brand super symbol. Make personality visible.' : '打造品牌超级创意符号<br>凸显品牌个性风格' ?></p>
        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><path d="M32 6a19 19 0 0 0-12 34c2 1.6 3 3.4 3 5.6V48h18v-2.4c0-2.2 1-4 3-5.6A19 19 0 0 0 32 6Z"/><path d="M25 54h14M27 60h10M32 1v2M8 18l3 2M56 18l-3 2"/></svg>
      </article>
      <article>
        <h3><?= sq_t('营销落地','Rollout') ?></h3><i></i>
        <p><?= $sqLang ? 'Systematic design execution. Help the business perform.' : '系统推进设计执行落地<br>助力企业业绩提升' ?></p>
        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><circle cx="27" cy="19" r="10"/><path d="M9 57c0-11 8-19 18-19 4 0 7 1 10 3"/><path d="m38 52 5 5 12-14"/></svg>
      </article>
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
    <h1><?= $sqLang ? 'We have served 300+<br>growing companies.' : '我们已经服务过300余家<br>成长型企业' ?></h1>
    <p class="sq-subhero-sub"><?= $sqLang ? 'Helping them upgrade image and brand.' : '帮助他们实现形象与品牌提升' ?></p>
    <div class="sq-subhero-meta"><span>POSITIONING</span><span>IDENTITY</span><span>SALES TOOLS</span><span>RETAIL</span></div>
  </div>
</section>

<section class="sq-service-list">
  <div class="sq-wrap">
    <div class="sq-service-cols">
      <?php foreach ($serviceGroups as $gi => $g): ?>
      <article class="sq-service-col" id="<?= ['strategy','vi','book','store'][$gi] ?? '' ?>">
        <span><?= $g['no'] ?> / <?= strtoupper($g['en']) ?></span>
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
      <h1><?= $sqLang ? 'Start a brand<br><span>transformation with SHIQI.</span>' : '携手十七，<br><span>开启品牌蜕变之旅！</span>' ?></h1>
    </div>
    <p><?= $sqLang ? 'Full-service / full upgrade / systematic build.' : '全方位服务　/　全方位提升　/　系统化构建' ?></p>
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

