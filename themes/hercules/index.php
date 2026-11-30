<?php include __DIR__ . '/_top.php'; ?>
<?php
$contactUrl = lang_path('/p/' . ($contactPage['slug'] ?? 'contact'));
$newsCat = null;
foreach ($nav as $c) {
    if (($c['slug'] ?? '') === 'news') { $newsCat = $c; }
}
$newsUrl = lang_path('/c/' . ($newsCat['slug'] ?? 'news'));

$programs = [
    ['num' => '01', 'name' => hc_t('力量训练', 'Strength Training'), 'en' => 'STRENGTH', 'img' => '/theme/gym-program2.jpg', 'desc' => hc_t('从深蹲、硬拉到推举，建立全身力量与稳定。', 'Squat, deadlift and press your way to full-body strength and stability.')],
    ['num' => '02', 'name' => hc_t('团体课程', 'Group Fitness'), 'en' => 'GROUP FITNESS', 'img' => '/theme/gym-program3.jpg', 'desc' => hc_t('跟随节奏一起练，把坚持变成一件快乐的事。', 'Train to the beat and turn consistency into something you enjoy.')],
    ['num' => '03', 'name' => hc_t('私人教练', 'Personal Trainer'), 'en' => 'PERSONAL COACH', 'img' => '/theme/gym-program1.jpg', 'desc' => hc_t('一对一评估与计划，动作、饮食、恢复都有人盯。', 'One-to-one assessment and programming for training, nutrition and recovery.')],
    ['num' => '04', 'name' => hc_t('有氧体能', 'Cardio Program'), 'en' => 'CARDIO', 'img' => '/theme/gym-gallery6.jpg', 'desc' => hc_t('跑步、划船、骑行与间歇训练，提升心肺耐力。', 'Running, rowing, cycling and intervals for a stronger engine.')],
];
$classes = [
    ['img' => '/theme/gym-program1.jpg', 'price' => hc_t('¥199/节', '¥199/class'), 'name' => hc_t('核心塑形', 'Core Sculpt'), 'desc' => hc_t('用稳定的呼吸和精准的控制，唤醒深层核心。', 'Wake up your deep core with steady breath and precise control.')],
    ['img' => '/theme/gym-program2.jpg', 'price' => hc_t('¥299/节', '¥299/class'), 'name' => hc_t('力量进阶', 'Strength Pro'), 'desc' => hc_t('在教练保护下逐步加重，突破平台期。', 'Add load safely with a coach and break through plateaus.')],
    ['img' => '/theme/gym-program3.jpg', 'price' => hc_t('¥159/节', '¥159/class'), 'name' => hc_t('燃脂循环', 'Burn Circuit'), 'desc' => hc_t('短间歇、高心率，让训练后的代谢继续燃烧。', 'Short intervals, high heart rate and an afterburn that keeps working.')],
];
$schedule = [
    'Mon' => [
        ['Fitness', '09:00 – 12:00', 'Marry Smith'],
        ['Strength Training', '10:00 – 12:00', 'Petter Jone'],
        ['Gym', '12:00 – 14:00', 'Jessy Reo'],
        ['Running', '17:00 – 19:00', 'Zara Kerou'],
        ['Weight Lose', '20:00 – 22:00', 'Jack Sparrow'],
    ],
    'Tue' => [
        ['Power Yoga', '08:30 – 10:00', 'Mia Chen'],
        ['Core Sculpt', '10:30 – 12:00', 'Marry Smith'],
        ['Strength Training', '14:00 – 16:00', 'Petter Jone'],
        ['Boxing Fit', '18:00 – 19:30', 'Leo Zhang'],
        ['Stretch & Recovery', '20:00 – 21:00', 'Zara Kerou'],
    ],
    'Wed' => [
        ['Cardio Circuit', '09:00 – 10:30', 'Jack Sparrow'],
        ['Group Fitness', '11:00 – 12:00', 'Mia Chen'],
        ['Gym', '13:00 – 15:00', 'Jessy Reo'],
        ['Strength Pro', '17:30 – 19:00', 'Petter Jone'],
        ['Core Sculpt', '19:30 – 21:00', 'Marry Smith'],
    ],
    'Thu' => [
        ['Fitness', '09:00 – 10:30', 'Marry Smith'],
        ['Power Yoga', '11:00 – 12:30', 'Mia Chen'],
        ['Boxing Fit', '14:00 – 15:30', 'Leo Zhang'],
        ['Running', '17:00 – 18:30', 'Zara Kerou'],
        ['Weight Lose', '19:30 – 21:00', 'Jack Sparrow'],
    ],
    'Fri' => [
        ['Strength Training', '08:30 – 10:30', 'Petter Jone'],
        ['Cardio Circuit', '11:00 – 12:00', 'Jack Sparrow'],
        ['Gym', '13:30 – 15:30', 'Jessy Reo'],
        ['Group Fitness', '17:00 – 18:30', 'Mia Chen'],
        ['Core Sculpt', '19:00 – 20:30', 'Marry Smith'],
    ],
    'Sat' => [
        ['Weekend Bootcamp', '09:00 – 11:00', 'Leo Zhang'],
        ['Power Yoga', '11:30 – 12:30', 'Mia Chen'],
        ['Strength Pro', '14:00 – 16:00', 'Petter Jone'],
        ['Burn Circuit', '17:00 – 18:00', 'Zara Kerou'],
        ['Open Gym', '18:00 – 21:00', 'Coaching team'],
    ],
    'Sun' => [
        ['Mobility Flow', '09:00 – 10:00', 'Mia Chen'],
        ['Beginner Strength', '10:30 – 12:00', 'Marry Smith'],
        ['Open Gym', '13:00 – 17:00', 'Coaching team'],
        ['Recovery Session', '17:30 – 18:30', 'Zara Kerou'],
        ['Mindful Stretch', '19:00 – 20:00', 'Mia Chen'],
    ],
];
$dayNames = ['Mon' => hc_t('周一', 'Monday'), 'Tue' => hc_t('周二', 'Tuesday'), 'Wed' => hc_t('周三', 'Wednesday'), 'Thu' => hc_t('周四', 'Thursday'), 'Fri' => hc_t('周五', 'Friday'), 'Sat' => hc_t('周六', 'Saturday'), 'Sun' => hc_t('周日', 'Sunday')];
$coaches = [
    ['img' => '/theme/gym-trainer1.jpg', 'name' => 'Marry Smith', 'role' => hc_t('体能训练 · 主教练', 'Strength & Conditioning')],
    ['img' => '/theme/gym-trainer2.jpg', 'name' => 'Petter Jone', 'role' => hc_t('力量举 · 私教', 'Powerlifting Coach')],
    ['img' => '/theme/gym-trainer3.jpg', 'name' => 'Jessy Reo', 'role' => hc_t('功能性训练', 'Functional Training')],
    ['img' => '/theme/gym-trainer4.jpg', 'name' => 'Zara Kerou', 'role' => hc_t('有氧与减脂', 'Cardio & Fat Loss')],
];
$plans = [
    ['price' => '199', 'name' => hc_t('基础计划', 'Beginner Plan'), 'img' => '/theme/gym-price1.jpg', 'feats' => [hc_t('全场器械不限时', 'Unlimited gym access'), hc_t('每周 3 节团课', '3 classes per week'), hc_t('训练计划入门指导', 'Starter program'), hc_t('免费体测一次', 'One free assessment')], 'hot' => false],
    ['price' => '399', 'name' => hc_t('进阶计划', 'Premium Plan'), 'img' => '/theme/gym-price2.jpg', 'feats' => [hc_t('全场器械不限时', 'Unlimited gym access'), hc_t('每周 5 节团课', '5 classes per week'), hc_t('每月 2 节私教', '2 PT sessions monthly'), hc_t('饮食与恢复建议', 'Nutrition & recovery'), hc_t('会员商城折扣', 'Member shop discount')], 'hot' => true],
    ['price' => '699', 'name' => hc_t('全能计划', 'Ultimate Plan'), 'img' => '/theme/gym-price3.jpg', 'feats' => [hc_t('全场器械不限时', 'Unlimited gym access'), hc_t('团课不限次', 'Unlimited classes'), hc_t('每周 1 节私教', 'Weekly PT session'), hc_t('专属训练与饮食方案', 'Custom training & diet'), hc_t('体测与恢复跟踪', 'Assessment & recovery tracking')], 'hot' => false],
];
$posts = [
    ['img' => '/theme/gym-blog1.png', 'date' => '2026.11.28', 'cat' => hc_t('训练方法', 'Training'), 'title' => hc_t('训练前，先学会呼吸：一个被忽略的热身细节', 'Learn to breathe before you lift: the warm-up detail you ignore'), 'desc' => hc_t('正确的呼吸能让核心更稳，也能让你在最后一组多顶两次。', 'Better breathing stabilises the core and buys you two more reps on the last set.')],
    ['img' => '/theme/gym-blog2.png', 'date' => '2026.11.22', 'cat' => hc_t('动作库', 'Movement'), 'title' => hc_t('力量训练的 5 个基础动作，练对比练重更重要', 'Five foundations of strength training: form before load'), 'desc' => hc_t('深蹲、硬拉、推举、划船、引体。先把动作做干净，再谈重量。', 'Squat, deadlift, press, row and pull-up. Clean movement first, load second.')],
    ['img' => '/theme/gym-blog3.png', 'date' => '2026.11.16', 'cat' => hc_t('恢复', 'Recovery'), 'title' => hc_t('恢复日，也是训练的一部分', 'Recovery is part of the program'), 'desc' => hc_t('睡够、吃好、走一走。身体是在休息时变强的，不是在硬撑时。', 'Sleep, eat and walk. The body gets stronger while you rest, not while you grind.')],
];
?>
<section class="hc-hero">
  <div class="hc-hero-bg"></div>
  <div class="hc-hero-shape"></div>
  <div class="hc-wrap hc-hero-in">
    <div class="hc-hero-copy">
      <span class="hc-eyebrow">FITNESS FOR LIFE</span>
      <h1><?= e(hc_t('为专注而练，', 'Be ready to focus')) ?><br><?= e(hc_t('练出你的体能。', 'on your fitness.')) ?></h1>
      <p><?= e(hc_t('力量、耐力与更好的身体状态，不是喊出来的。来赫拉克勒斯，让专业教练带你从第一次训练开始，一步一步练出来。', 'Strength, endurance and a better body are not slogans. Train with professional coaches at Hercules and build them one session at a time.')) ?></p>
      <div class="hc-hero-actions">
        <a class="hc-btn hc-btn-solid" href="<?= e($contactUrl) ?>"><?= e(hc_t('立即开始', 'Get started')) ?></a>
        <a class="hc-play" href="#programs"><span>▶</span><?= e(hc_t('了解训练项目', 'Explore programs')) ?></a>
      </div>
    </div>
    <div class="hc-hero-meta">
      <span>OPEN 06:00 — 23:00</span>
      <b>01</b>
      <em>STRENGTH<br>ENDURANCE<br>RECOVERY</em>
    </div>
  </div>
  <a class="hc-hero-scroll" href="#programs"><span><?= e(hc_t('向下滚动', 'Scroll')) ?></span><i></i></a>
</section>

<section class="hc-programs" id="programs">
  <div class="hc-wrap">
    <div class="hc-sec-head">
      <span class="hc-kicker">CHOOSE YOUR PROGRAMME</span>
      <h2><?= e(hc_t('选择你的训练项目', 'Choose your programme')) ?></h2>
      <span class="hc-dumbbell"><i></i></span>
      <p><?= e(hc_t('从力量、团课、私教到有氧，先明确目标，再选对训练方式。', 'Strength, group classes, personal coaching or cardio. Set the goal, then choose the right way to train.')) ?></p>
    </div>
    <div class="hc-program-grid">
      <?php foreach ($programs as $p): ?>
      <a class="hc-program" href="<?= e($contactUrl) ?>">
        <span class="hc-program-img"><img src="<?= e($p['img']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"></span>
        <small><?= e($p['en']) ?></small>
        <h3><?= e($p['name']) ?></h3>
        <p><?= e($p['desc']) ?></p>
        <i class="hc-arrow">→</i>
        <b><?= e($p['num']) ?></b>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="hc-about">
  <div class="hc-wrap hc-about-in">
    <div class="hc-about-media">
      <img class="hc-about-main" src="/theme/gym-gallery1.jpg" alt="<?= e(hc_t('训练现场', 'Training floor')) ?>" loading="lazy">
      <img class="hc-about-small" src="/theme/gym-about-b.jpg" alt="<?= e(hc_t('私教课程', 'Personal coaching')) ?>" loading="lazy">
      <span class="hc-about-badge"><b>15</b> YEARS OF COACHING</span>
    </div>
    <div class="hc-about-copy">
      <span class="hc-kicker light">ABOUT HERCULES</span>
      <h2><?= e(hc_t('不只是健身房，', 'More than a gym.')) ?><br><?= e(hc_t('是你的训练主场。', 'Your training home.')) ?></h2>
      <p><?= e(hc_t('我们相信，好的训练不是把每个人练成同一个样子，而是让每个人找到适合自己的节奏。这里的器械、课程和教练，都围绕一个目标：让你安全、持续地变强。', 'Good training does not make everyone look the same. It helps each person find their own rhythm. Our equipment, classes and coaches serve one goal: helping you get stronger, safely and consistently.')) ?></p>
      <p><?= e(hc_t('从第一次体测，到第一次完成标准硬拉，再到第一次站上比赛台，我们都在场边。', 'From your first assessment to your first clean deadlift and your first competition, we are on the floor with you.')) ?></p>
      <a class="hc-btn hc-btn-orange" href="<?= e(lang_path('/p/about')) ?>"><?= e(hc_t('了解更多', 'Find out more')) ?></a>
      <div class="hc-about-stats">
        <div><b>800<small>+</small></b><span><?= e(hc_t('活跃会员', 'Active members')) ?></span></div>
        <div><b>24</b><span><?= e(hc_t('每周团课', 'Classes weekly')) ?></span></div>
        <div><b>12</b><span><?= e(hc_t('认证教练', 'Certified coaches')) ?></span></div>
      </div>
    </div>
  </div>
</section>

<section class="hc-classes">
  <div class="hc-wrap">
    <div class="hc-sec-head">
      <span class="hc-kicker">OUR CLASSES</span>
      <h2><?= e(hc_t('我们的课程', 'Our classes')) ?></h2>
      <span class="hc-dumbbell"><i></i></span>
      <p><?= e(hc_t('小班教学，教练能看清每个人的动作。选一节感兴趣的，先来上一节体验课。', 'Small groups so every coach can see every rep. Pick a class and try your first session.')) ?></p>
    </div>
    <div class="hc-class-grid">
      <?php foreach ($classes as $c): ?>
      <article class="hc-class">
        <div class="hc-class-img">
          <img src="<?= e($c['img']) ?>" alt="<?= e($c['name']) ?>" loading="lazy">
          <span><?= e($c['price']) ?></span>
        </div>
        <div class="hc-class-txt">
          <h3><?= e($c['name']) ?></h3>
          <p><?= e($c['desc']) ?></p>
          <a href="<?= e($contactUrl) ?>"><i>→</i><?= e(hc_t('了解更多', 'Learn more')) ?></a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="hc-schedule" id="schedule">
  <div class="hc-schedule-bg"></div>
  <div class="hc-wrap">
    <div class="hc-sec-head hc-sec-head-light">
      <span class="hc-kicker">WEEKLY PLAN</span>
      <h2><?= e(hc_t('课程表', 'Class schedule')) ?></h2>
      <span class="hc-dumbbell"><i></i></span>
      <p><?= e(hc_t('按你的时间，选一节合适的课。课程表每周更新，会员可提前 7 天预约。', 'Pick a class that fits your week. The timetable updates weekly and members can book seven days ahead.')) ?></p>
    </div>
    <div class="hc-sched-tabs">
      <?php $first = true; foreach ($dayNames as $k => $label): ?>
      <button type="button" class="hc-sched-tab<?= $first ? ' on' : '' ?>" data-day="<?= e($k) ?>"><?= e($label) ?></button>
      <?php $first = false; endforeach; ?>
    </div>
    <div class="hc-sched-panes">
      <?php $first = true; foreach ($schedule as $key => $rows): ?>
      <div class="hc-sched-pane<?= $first ? ' on' : '' ?>" data-day="<?= e($key) ?>">
        <table>
          <thead><tr><th><?= e(hc_t('课程', 'Class')) ?></th><th><?= e(hc_t('时间', 'Time')) ?></th><th><?= e(hc_t('教练', 'Coach')) ?></th><th></th></tr></thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr><td><?= e($r[0]) ?></td><td><?= e($r[1]) ?></td><td><?= e($r[2]) ?></td><td><a href="<?= e($contactUrl) ?>"><?= e(hc_t('立即预约', 'Join now')) ?></a></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php $first = false; endforeach; ?>
    </div>
  </div>
</section>

<section class="hc-coaches" id="coaches">
  <div class="hc-wrap">
    <div class="hc-sec-head">
      <span class="hc-kicker">OUR EXPERT TRAINERS</span>
      <h2><?= e(hc_t('我们的教练', 'Our expert coaches')) ?></h2>
      <span class="hc-dumbbell"><i></i></span>
      <p><?= e(hc_t('他们会先问你想要什么，再决定今天练什么。动作、强度、恢复，都有人替你看着。', 'They ask what you want first, then decide what to train today. Form, intensity and recovery are all watched.')) ?></p>
    </div>
    <div class="hc-coach-grid">
      <?php foreach ($coaches as $c): ?>
      <article class="hc-trainer">
        <div class="hc-trainer-img"><img src="<?= e($c['img']) ?>" alt="<?= e($c['name']) ?>" loading="lazy"><span><?= e(hc_t('预约教练', 'Book coach')) ?> →</span></div>
        <h3><?= e($c['name']) ?></h3>
        <p><?= e($c['role']) ?></p>
        <div class="hc-trainer-social"><a href="#">IG</a><a href="#">FB</a><a href="#">IN</a></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="hc-membership" id="membership">
  <div class="hc-wrap">
    <div class="hc-sec-head">
      <span class="hc-kicker">MEMBERSHIP</span>
      <h2><?= e(hc_t('会员计划', 'Our membership')) ?></h2>
      <span class="hc-dumbbell"><i></i></span>
      <p><?= e(hc_t('按月付费，随时升级。先选一个能坚持的方案，剩下的交给训练。', 'Pay monthly, upgrade anytime. Choose a plan you can keep, then let the training do the rest.')) ?></p>
    </div>
    <div class="hc-plan-grid">
      <?php foreach ($plans as $p): ?>
      <article class="hc-plan<?= $p['hot'] ? ' is-hot' : '' ?>">
        <div class="hc-plan-img"><img src="<?= e($p['img']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><span><b>¥<?= e($p['price']) ?></b><small><?= e(hc_t('每月', 'per month')) ?></small></span></div>
        <h3><?= e($p['name']) ?></h3>
        <ul><?php foreach ($p['feats'] as $f): ?><li><?= e($f) ?></li><?php endforeach; ?></ul>
        <a class="hc-btn <?= $p['hot'] ? 'hc-btn-orange' : 'hc-btn-line-dark' ?>" href="<?= e($contactUrl) ?>"><?= e(hc_t('立即加入', 'Join now')) ?></a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="hc-testimonials">
  <div class="hc-wrap">
    <div class="hc-sec-head">
      <span class="hc-kicker">COMMENTS FROM TRAINEE</span>
      <h2><?= e(hc_t('学员怎么说', 'What our members say')) ?></h2>
      <span class="hc-dumbbell"><i></i></span>
    </div>
    <div class="hc-quote-wrap">
      <div class="hc-quote-blob">
        <img src="/theme/gym-avatar2.png" alt="Marry">
        <h4>Marry Chen</h4>
        <span>MEMBER SINCE 2024</span>
        <p>“<?= e(hc_t('以前下班只想躺着，现在一周不来三次就难受。教练不会逼你，但会记得你上次做到哪，下一次该加多少。', 'I used to collapse after work. Now I feel off if I miss three sessions a week. The coaches never push too hard, but they remember where you stopped and what to add next.')) ?>”</p>
        <div class="hc-dots"><i class="on"></i><i></i><i></i></div>
      </div>
      <div class="hc-quote-side">
        <b>4.9<small>/5</small></b>
        <span><?= e(hc_t('来自 260 位会员的真实评分', 'From 260 verified member reviews')) ?></span>
        <div class="hc-avatars">
          <img src="/theme/gym-avatar1.png" alt="Member">
          <img src="/theme/gym-avatar2.png" alt="Member">
          <img src="/theme/gym-avatar3.png" alt="Member">
          <em>+260</em>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="hc-gallery" id="gallery">
  <div class="hc-wrap">
    <div class="hc-sec-head hc-sec-head-left">
      <span class="hc-kicker">INSIDE HERCULES</span>
      <h2><?= e(hc_t('场馆与训练现场', 'Inside the gym')) ?></h2>
      <span class="hc-dumbbell"><i></i></span>
    </div>
    <div class="hc-gallery-grid">
      <?php for ($i = 1; $i <= 6; $i++): ?>
      <a href="<?= e($contactUrl) ?>"><img src="/theme/gym-gallery<?= $i ?>.jpg" alt="Gym <?= $i ?>" loading="lazy"><span>+</span></a>
      <?php endfor; ?>
    </div>
  </div>
</section>

<section class="hc-journal" id="journal">
  <div class="hc-wrap">
    <div class="hc-journal-head">
      <div>
        <span class="hc-kicker">TRAINING JOURNAL</span>
        <h2><?= e(hc_t('健身日志', 'Training journal')) ?></h2>
        <span class="hc-dumbbell"><i></i></span>
      </div>
      <a class="hc-text-link" href="<?= e($newsUrl) ?>"><?= e(hc_t('查看全部文章', 'All articles')) ?> →</a>
    </div>
    <div class="hc-post-grid">
      <?php foreach ($posts as $p): ?>
      <article class="hc-post">
        <a class="hc-post-img" href="<?= e($newsUrl) ?>"><img src="<?= e($p['img']) ?>" alt="<?= e($p['title']) ?>" loading="lazy"><span><?= e($p['cat']) ?></span></a>
        <div class="hc-post-txt">
          <time><?= e($p['date']) ?></time>
          <h3><a href="<?= e($newsUrl) ?>"><?= e($p['title']) ?></a></h3>
          <p><?= e($p['desc']) ?></p>
          <a class="hc-text-link" href="<?= e($newsUrl) ?>"><?= e(hc_t('阅读全文', 'Read more')) ?> →</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>

