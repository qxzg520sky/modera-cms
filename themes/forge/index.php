<?php include __DIR__ . '/_top.php'; ?>
<?php
$contact = $contactUrl;
$programs = [
    ['no' => '01', 'tag' => 'STRENGTH', 'name' => fg_t('力量训练', 'Strength'), 'img' => '/theme/f-program1.jpg', 'desc' => fg_t('深蹲、硬拉、推举、划船。用杠铃建立可迁移到生活的力量。', 'Squat, deadlift, press, row. Barbell strength that carries into real life.'), 'big' => true],
    ['no' => '02', 'tag' => 'CONDITIONING', 'name' => fg_t('体能 conditioning', 'Conditioning'), 'desc' => fg_t('划船、单车、雪橇与间歇，把心肺做成能用的引擎。', 'Rowing, bikes, sleds and intervals. Build an engine you can actually use.'), 'acid' => true],
    ['no' => '03', 'tag' => 'MOBILITY', 'name' => fg_t('活动度与恢复', 'Mobility & recovery'), 'img' => '/theme/f-program2.jpg', 'desc' => fg_t('关节活动度、呼吸、软组织放松。练得重，也要动得开。', 'Joint range, breathing and soft tissue work. Lift heavy, move freely.')],
    ['no' => '04', 'tag' => 'ONE-TO-ONE', 'name' => fg_t('私教与评估', 'Personal coaching'), 'img' => '/theme/f-program3.jpg', 'desc' => fg_t('一次完整动作评估，一份能执行的计划，一个盯着你进步的人。', 'A full movement screen, an executable plan and someone watching you progress.')],
];
$method = [
    ['no' => '01', 'title' => fg_t('评估', 'ASSESS'), 'text' => fg_t('先看动作，再谈重量。关节活动度、稳定性、呼吸模式，全部记录。', 'Movement first, load second. Joint range, stability and breathing are all logged.')],
    ['no' => '02', 'title' => fg_t('建档', 'MAP'), 'text' => fg_t('把你的目标拆成 12 周。训练频率、动作选择、强度区间，都写进计划。', 'Turn your goal into 12 weeks: frequency, exercise selection and intensity zones.')],
    ['no' => '03', 'title' => fg_t('执行', 'BUILD'), 'text' => fg_t('每周训练、每周复盘。重量加上去，动作不能散。', 'Train weekly, review weekly. Add load without losing positions.')],
    ['no' => '04', 'title' => fg_t('复测', 'RETAIN'), 'text' => fg_t('每 6 周复测一次，用数据决定下一阶段，而不是靠感觉。', 'Re-test every six weeks. Let data decide the next block, not a feeling.')],
];
$coaches = [
    ['img' => '/theme/f-coach1.jpg', 'name' => 'Marco Lin', 'role' => fg_t('力量举 · 主教练', 'Powerlifting · Head Coach'), 'cert' => 'S&C / L2'],
    ['img' => '/theme/f-coach2.jpg', 'name' => 'Vera Zhou', 'role' => fg_t('功能性训练', 'Functional Training'), 'cert' => 'FMS / L1'],
    ['img' => '/theme/f-coach3.jpg', 'name' => 'Deng Wei', 'role' => fg_t('体能 · 减脂', 'Conditioning · Fat Loss'), 'cert' => 'CF-L2'],
    ['img' => '/theme/f-coach4.jpg', 'name' => 'Noah Chen', 'role' => fg_t('康复与活动度', 'Rehab & Mobility'), 'cert' => 'FRC / L1'],
];
$classes = [
    ['img' => '/theme/f-class1.jpg', 'name' => fg_t('杠铃基础', 'Barbell Basics'), 'time' => '60 MIN', 'level' => fg_t('零基础', 'START')],
    ['img' => '/theme/f-class2.jpg', 'name' => fg_t('全身循环', 'Full Body Circuit'), 'time' => '45 MIN', 'level' => fg_t('全水平', 'ALL')],
    ['img' => '/theme/f-class3.jpg', 'name' => fg_t('呼吸与恢复', 'Breathe & Recover'), 'time' => '40 MIN', 'level' => fg_t('轻负荷', 'LIGHT')],
];
$schedule = [
    'mon' => [['06:30', 'Barbell Basics', 'Marco', '45m'], ['12:10', 'Express Strength', 'Vera', '40m'], ['18:30', 'Full Body Circuit', 'Deng', '45m'], ['20:10', 'Breathe & Recover', 'Noah', '40m']],
    'tue' => [['07:00', 'Conditioning Lab', 'Deng', '50m'], ['12:10', 'Mobility Reset', 'Noah', '35m'], ['18:30', 'Strength Club', 'Marco', '60m'], ['20:10', 'Core & Carry', 'Vera', '40m']],
    'wed' => [['06:30', 'Full Body Circuit', 'Deng', '45m'], ['12:10', 'Barbell Basics', 'Marco', '45m'], ['18:30', 'Power Hour', 'Marco', '60m'], ['20:10', 'Breathe & Recover', 'Noah', '40m']],
    'thu' => [['07:00', 'Mobility Reset', 'Noah', '35m'], ['12:10', 'Express Strength', 'Vera', '40m'], ['18:30', 'Conditioning Lab', 'Deng', '50m'], ['20:10', 'Strength Club', 'Marco', '60m']],
    'fri' => [['06:30', 'Barbell Basics', 'Marco', '45m'], ['12:10', 'Full Body Circuit', 'Deng', '45m'], ['18:30', 'Power Hour', 'Marco', '60m'], ['20:10', 'Open Floor', 'Vera', '90m']],
    'sat' => [['09:00', 'Strength Club', 'Marco', '75m'], ['10:30', 'Conditioning Lab', 'Deng', '50m'], ['14:00', 'Mobility Workshop', 'Noah', '60m'], ['16:00', 'Open Floor', 'Vera', '120m']],
    'sun' => [['09:30', 'Breathe & Recover', 'Noah', '40m'], ['11:00', 'Full Body Circuit', 'Deng', '45m'], ['15:00', 'Open Floor', 'All', '180m'], ['17:30', 'Weekly Review', 'Marco', '30m']],
];
$plans = [
    ['price' => '199', 'name' => fg_t('OPEN', 'OPEN'), 'sub' => fg_t('自助训练', 'Self-guided'), 'feats' => [fg_t('全场器械不限时', 'Unlimited floor access'), fg_t('每周 2 节团课', '2 classes / week'), fg_t('训练模板库', 'Program library'), fg_t('首次动作评估', 'First movement screen')]],
    ['price' => '399', 'name' => 'FORGE', 'sub' => fg_t('系统训练', 'Systematic'), 'hot' => true, 'feats' => [fg_t('全场器械不限时', 'Unlimited floor access'), fg_t('团课不限次', 'Unlimited classes'), fg_t('每月 2 节私教', '2 PT sessions / month'), fg_t('12 周训练计划', '12-week program'), fg_t('每 6 周复测', 'Re-test every 6 weeks')]],
    ['price' => '699', 'name' => fg_t('PRIVATE', 'PRIVATE'), 'sub' => fg_t('一对一', 'One-to-one'), 'feats' => [fg_t('全场器械不限时', 'Unlimited floor access'), fg_t('每周 1 节私教', 'Weekly PT session'), fg_t('专属训练与饮食', 'Custom training & nutrition'), fg_t('随时微信沟通', 'Direct coach messaging'), fg_t('恢复与睡眠建议', 'Recovery & sleep guidance')]],
];
$posts = [
    ['img' => '/theme/f-journal1.png', 'no' => '001', 'cat' => fg_t('动作', 'MOVEMENT'), 'title' => fg_t('训练前，先学会呼吸：一个被忽略的热身细节', 'Learn to breathe before you lift: the warm-up detail you ignore'), 'date' => '2026.11.28'],
    ['img' => '/theme/f-journal2.png', 'no' => '002', 'cat' => fg_t('力量', 'STRENGTH'), 'title' => fg_t('五个基础动作，练对比练重更重要', 'Five foundations: form before load'), 'date' => '2026.11.22'],
    ['img' => '/theme/f-journal3.png', 'no' => '003', 'cat' => fg_t('恢复', 'RECOVERY'), 'title' => fg_t('恢复日，也是训练的一部分', 'Recovery is part of the program'), 'date' => '2026.11.16'],
];
$days = ['mon' => fg_t('周一', 'MON'), 'tue' => fg_t('周二', 'TUE'), 'wed' => fg_t('周三', 'WED'), 'thu' => fg_t('周四', 'THU'), 'fri' => fg_t('周五', 'FRI'), 'sat' => fg_t('周六', 'SAT'), 'sun' => fg_t('周日', 'SUN')];
?>

<section class="fg-hero">
  <div class="fg-hero-grid">
    <div class="fg-hero-copy">
      <div class="fg-hero-meta"><span>JIUQUAN · CN</span><span>EST. 2014</span><span>45.7°N</span></div>
      <h1><span>BUILT,</span><span>NOT BORN<span class="fg-dot">.</span></span></h1>
      <div class="fg-hero-cn"><?= e(fg_t('把身体练成作品，而不是消耗品。', 'Train the body like a piece of work, not something you spend.')) ?></div>
      <p><?= e(fg_t('力量、体能、动作质量、恢复。四个模块，一套系统。FORGE 不做打卡生意，只做能看见进步的长期训练。', 'Strength, conditioning, movement quality, recovery. Four modules, one system. Forge is not a check-in business; it is long-term training you can measure.')) ?></p>
      <div class="fg-hero-actions">
        <a class="fg-btn fg-btn-acid" href="<?= e($contact) ?>"><?= e(fg_t('开始训练', 'Start training')) ?> ↗</a>
        <a class="fg-link" href="#training"><?= e(fg_t('看训练项目', 'See the programs')) ?> <span>↓</span></a>
      </div>
    </div>
    <div class="fg-hero-visual">
      <img src="/theme/f-hero.jpg" alt="<?= e(fg_t('力量训练现场', 'Strength training floor')) ?>">
      <div class="fg-hero-badge"><span>OPEN DAILY</span><b>06:30</b><i>—</i><b>23:00</b></div>
      <div class="fg-hero-stamp">F/001<br>STRENGTH<br>DEPARTMENT</div>
    </div>
  </div>
  <div class="fg-hero-stats">
    <div><small>MEMBERS</small><b>620<sup>+</sup></b></div>
    <div><small>COACHES</small><b>08</b></div>
    <div><small>CLASSES / WEEK</small><b>24</b></div>
    <div><small>SQUARE METRES</small><b>1,200</b></div>
    <a href="#training" class="fg-hero-scroll"><span>SCROLL TO TRAIN</span><i>↓</i></a>
  </div>
</section>

<div class="fg-ticker" aria-hidden="true">
  <div class="fg-ticker-track">
    <span>STRENGTH</span><em>✳</em><span>CONDITIONING</span><em>✳</em><span>MOBILITY</span><em>✳</em><span>RECOVERY</span><em>✳</em>
    <span>STRENGTH</span><em>✳</em><span>CONDITIONING</span><em>✳</em><span>MOBILITY</span><em>✳</em><span>RECOVERY</span><em>✳</em>
  </div>
</div>

<section class="fg-intro" id="about">
  <div class="fg-wrap fg-intro-grid">
    <div class="fg-intro-lead">
      <span class="fg-index">MANIFESTO / 01</span>
      <h2><?= e(fg_t('练得清楚，', 'Train with')) ?><br><?= e(fg_t('才练得长久。', 'a clear plan.')) ?></h2>
      <p><?= e(fg_t('我们见过太多人办了卡、跑了两次、然后消失。问题不在意志力，而在计划从一开始就不可执行。FORGE 把训练拆成能完成的小块，让进步变成一件可重复的事。', 'We have seen too many memberships end after two visits. The problem is rarely willpower; the plan was unworkable from day one. Forge breaks training into blocks you can finish, so progress becomes repeatable.')) ?></p>
      <a class="fg-link fg-link-dark" href="#method"><?= e(fg_t('了解训练方法', 'See the method')) ?> <span>↗</span></a>
    </div>
    <div class="fg-intro-photo">
      <img src="/theme/f-about.jpg" alt="<?= e(fg_t('教练带练', 'Coaching on the floor')) ?>" loading="lazy">
      <span class="fg-photo-tag">ON THE FLOOR / 2026</span>
    </div>
    <div class="fg-intro-stat">
      <small>AVG. MEMBER STAY</small><b>2.4<em>年 / yrs</em></b>
      <p><?= e(fg_t('不是三个月热度，是能一直练下去的关系。', 'Not a three-month fling — a relationship that keeps training.')) ?></p>
    </div>
    <div class="fg-intro-stat fg-intro-acid">
      <small>COACH : MEMBER</small><b>1:8</b>
      <p><?= e(fg_t('团课最多 8 人，每个人都看得到动作。', 'Maximum eight per class. Every rep is seen.')) ?></p>
    </div>
  </div>
</section>

<section class="fg-programs" id="training">
  <div class="fg-wrap">
    <div class="fg-sec-head">
      <span class="fg-index">PROGRAMS / 02</span>
      <div class="fg-sec-title">
        <h2><?= e(fg_t('四块拼图，', 'Four pieces,')) ?><br><?= e(fg_t('拼成一个能用的身体。', 'one working body.')) ?></h2>
        <p><?= e(fg_t('不是四个互不相干的课程，而是一套互相补位的训练结构。', 'Not four unrelated classes — one structure where each piece supports the others.')) ?></p>
      </div>
    </div>

    <div class="fg-prog-grid">
      <article class="fg-prog fg-prog-big">
        <img src="/theme/f-program1.jpg" alt="<?= e(fg_t('力量训练', 'Strength training')) ?>" loading="lazy">
        <div class="fg-prog-overlay">
          <span><?= e($programs[0]['no']) ?> / <?= e($programs[0]['tag']) ?></span>
          <h3><?= e($programs[0]['name']) ?></h3>
          <p><?= e($programs[0]['desc']) ?></p>
          <a href="<?= e($contact) ?>" aria-label="<?= e(fg_t('了解力量训练', 'Strength details')) ?>">↗</a>
        </div>
      </article>

      <article class="fg-prog fg-prog-dark">
        <div class="fg-prog-head"><span><?= e($programs[1]['no']) ?> / <?= e($programs[1]['tag']) ?></span><i>02</i></div>
        <div>
          <h3><?= e($programs[1]['name']) ?></h3>
          <p><?= e($programs[1]['desc']) ?></p>
          <ul class="fg-chips"><li>ROW</li><li>BIKE</li><li>SLED</li><li>INTERVALS</li></ul>
        </div>
        <a class="fg-circle-link" href="<?= e($contact) ?>">↗</a>
      </article>

      <article class="fg-prog fg-prog-photo">
        <img src="/theme/f-program2.jpg" alt="<?= e(fg_t('活动度训练', 'Mobility training')) ?>" loading="lazy">
        <div class="fg-prog-caption"><span><?= e($programs[2]['no']) ?> / <?= e($programs[2]['tag']) ?></span><h3><?= e($programs[2]['name']) ?></h3></div>
      </article>

      <article class="fg-prog fg-prog-wide">
        <div class="fg-prog-wide-text">
          <span><?= e($programs[3]['no']) ?> / <?= e($programs[3]['tag']) ?></span>
          <h3><?= e($programs[3]['name']) ?></h3>
          <p><?= e($programs[3]['desc']) ?></p>
          <a class="fg-btn fg-btn-black" href="<?= e($contact) ?>"><?= e(fg_t('预约评估', 'Book a screen')) ?> ↗</a>
        </div>
        <div class="fg-prog-wide-img"><img src="/theme/f-program3.jpg" alt="<?= e(fg_t('私教课程', 'Personal coaching')) ?>" loading="lazy"></div>
      </article>
    </div>
  </div>
</section>

<div class="fg-marquee fg-marquee-dark" aria-hidden="true"><div>NO CONTRACT ✳ NO LOCK-IN ✳ NO SALES PITCH ✳ NO CONTRACT ✳ NO LOCK-IN ✳ NO SALES PITCH ✳</div></div>

<section class="fg-method" id="method">
  <div class="fg-wrap">
    <div class="fg-method-head">
      <span class="fg-index fg-index-light">METHOD / 03</span>
      <h2><?= e(fg_t('训练不是感觉，', 'Training is not a feeling.')) ?><br><?= e(fg_t('是一套可复盘的流程。', 'It is a process you can review.')) ?></h2>
    </div>
    <div class="fg-method-grid">
      <?php foreach ($method as $m): ?>
      <article class="fg-step">
        <span class="fg-step-no"><?= e($m['no']) ?></span>
        <div>
          <h3><?= e($m['title']) ?></h3>
          <p><?= e($m['text']) ?></p>
        </div>
        <i class="fg-step-arrow">→</i>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="fg-method-foot">
      <p><?= e(fg_t('每周复盘一次，每 6 周复测一次。计划会变，方向不会。', 'Review weekly. Re-test every six weeks. The plan changes; the direction does not.')) ?></p>
      <a class="fg-btn fg-btn-acid" href="<?= e($contact) ?>"><?= e(fg_t('从一次评估开始', 'Start with an assessment')) ?> ↗</a>
    </div>
  </div>
</section>

<section class="fg-coaches" id="coaches">
  <div class="fg-wrap">
    <div class="fg-sec-head fg-sec-head-row">
      <div>
        <span class="fg-index">COACHES / 04</span>
        <h2><?= e(fg_t('教练不是陪练，', 'Not cheerleaders.')) ?><br><?= e(fg_t('是训练的设计者。', 'Program designers.')) ?></h2>
      </div>
      <p><?= e(fg_t('四个人，四种专长。所有教练都经过内部动作标准考核，不用销售话术。', 'Four people, four specialties. Every coach passes our internal movement standard. No sales scripts.')) ?></p>
    </div>
    <div class="fg-coach-wall">
      <?php foreach ($coaches as $i => $c): $n = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT); ?>
      <article class="fg-coach fg-hover">
        <div class="fg-coach-img"><img src="<?= e($c['img']) ?>" alt="<?= e($c['name']) ?>" loading="lazy"><span class="fg-coach-no"><?= $n ?></span><span class="fg-coach-special"><?= e($c['cert']) ?></span></div>
        <div class="fg-coach-info"><h3><?= e($c['name']) ?></h3><p><?= e($c['role']) ?></p><i>↗</i></div>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="fg-class-strip">
      <?php foreach ($classes as $cl): ?>
      <div class="fg-class-card">
        <img src="<?= e($cl['img']) ?>" alt="<?= e($cl['name']) ?>" loading="lazy">
        <div><span><?= e($cl['time']) ?> · <?= e($cl['level']) ?></span><h4><?= e($cl['name']) ?></h4></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="fg-schedule" id="schedule">
  <div class="fg-wrap">
    <div class="fg-schedule-head">
      <span class="fg-index">WEEKLY / 05</span>
      <h2><?= e(fg_t('一周训练表', 'This week at Forge')) ?></h2>
      <p><?= e(fg_t('团课最多 8 人，会员可提前 7 天预约。空白时段为自由训练。', 'Eight spots per class. Members book seven days ahead. Empty slots are open floor.')) ?></p>
    </div>
    <div class="fg-sched-tabs">
      <?php $first = true; foreach ($days as $k => $d): ?>
      <button class="fg-sched-tab<?= $first ? ' on' : '' ?>" data-day="<?= e($k) ?>"><?= e($d) ?></button>
      <?php $first = false; endforeach; ?>
    </div>
    <div class="fg-sched-panes">
      <?php $first = true; foreach ($schedule as $k => $rows): ?>
      <div class="fg-sched-pane<?= $first ? ' on' : '' ?>" data-day="<?= e($k) ?>">
        <table>
          <thead><tr><th><?= e(fg_t('时间', 'TIME')) ?></th><th><?= e(fg_t('课程', 'CLASS')) ?></th><th><?= e(fg_t('教练', 'COACH')) ?></th><th><?= e(fg_t('时长', 'LENGTH')) ?></th><th></th></tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
            <tr><td><?= e($r[0]) ?></td><td><?= e($r[1]) ?></td><td><?= e($r[2]) ?></td><td><?= e($r[3]) ?></td><td><a href="<?= e($contact) ?>"><?= e(fg_t('预约', 'BOOK')) ?> ↗</a></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php $first = false; endforeach; ?>
    </div>
  </div>
</section>

<section class="fg-pricing" id="membership">
  <div class="fg-wrap">
    <div class="fg-sec-head">
      <span class="fg-index">MEMBERSHIP / 06</span>
      <h2><?= e(fg_t('按能力付费，', 'Pay for capacity,')) ?><br><?= e(fg_t('不按焦虑付费。', 'not for anxiety.')) ?></h2>
      <p><?= e(fg_t('所有方案都含首次动作评估。随时升级，不绑长期合同。', 'Every plan includes a first movement screen. Upgrade anytime. No long contracts.')) ?></p>
    </div>
    <div class="fg-plan-grid">
      <?php foreach ($plans as $pl): ?>
      <article class="fg-plan<?= !empty($pl['hot']) ? ' is-hot' : '' ?>">
        <div class="fg-plan-top">
          <span><?= e($pl['sub']) ?></span>
          <div class="fg-plan-price"><small>¥</small><?= e($pl['price']) ?><em>/<?= e(fg_t('月', 'mo')) ?></em></div>
          <h3><?= e($pl['name']) ?></h3>
        </div>
        <ul><?php foreach ($pl['feats'] as $f): ?><li><i>+</i><?= e($f) ?></li><?php endforeach; ?></ul>
        <a class="fg-btn <?= !empty($pl['hot']) ? 'fg-btn-black' : 'fg-btn-line' ?>" href="<?= e($contact) ?>"><?= e(fg_t('选择此方案', 'Choose this plan')) ?> ↗</a>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="fg-plan-note">
      <span><?= e(fg_t('学生 / 医护 / 教师 9 折', 'Student, medical and teacher discount 10%')) ?></span>
      <span><?= e(fg_t('首次体验 60 分钟免费', 'First 60-minute session free')) ?></span>
      <span><?= e(fg_t('支持月付，随时暂停', 'Monthly billing, pause anytime')) ?></span>
    </div>
  </div>
</section>

<section class="fg-quote">
  <div class="fg-wrap fg-quote-grid">
    <div class="fg-quote-mark">“</div>
    <blockquote><?= e(fg_t('以前我把训练当成惩罚，现在它是我一天里最清醒的 60 分钟。教练不喊口号，只告诉我下一次该加多少。', 'I used to treat training as punishment. Now it is the clearest 60 minutes of my day. No slogans — my coach just tells me what to add next time.')) ?></blockquote>
    <div class="fg-quote-person">
      <img src="/theme/f-avatar2.png" alt="Member">
      <div><b>Chen Yu</b><span><?= e(fg_t('会员 · 2 年', 'Member · 2 years')) ?></span></div>
    </div>
    <div class="fg-quote-rating"><b>4.9</b><span>/ 5</span><small><?= e(fg_t('来自 186 份会员复测反馈', 'From 186 member reviews')) ?></small></div>
  </div>
</section>

<section class="fg-journal" id="journal">
  <div class="fg-wrap">
    <div class="fg-journal-head">
      <div><span class="fg-index">JOURNAL / 07</span><h2><?= e(fg_t('训练日志', 'Training journal')) ?></h2></div>
      <a class="fg-link fg-link-dark" href="<?= e(lang_path('/c/news')) ?>"><?= e(fg_t('查看全部', 'All entries')) ?> <span>↗</span></a>
    </div>
    <div class="fg-post-list">
      <?php foreach ($posts as $po): ?>
      <a class="fg-post" href="<?= e(lang_path('/c/news')) ?>">
        <span class="fg-post-no"><?= e($po['no']) ?></span>
        <div class="fg-post-img"><img src="<?= e($po['img']) ?>" alt="<?= e($po['title']) ?>" loading="lazy"></div>
        <div class="fg-post-txt">
          <span><?= e($po['cat']) ?> · <?= e($po['date']) ?></span>
          <h3><?= e($po['title']) ?></h3>
        </div>
        <i>↗</i>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>
