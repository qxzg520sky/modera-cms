<?php include __DIR__ . '/_top.php'; ?>
<?php
$contactUrl = lang_path('/p/' . ($contactPage['slug'] ?? 'contact'));
$newsCat = null;
foreach ($nav as $c) {
    if (($c['slug'] ?? '') === 'news') { $newsCat = $c; }
}
$newsUrl = lang_path('/c/' . ($newsCat['slug'] ?? 'news'));

$solutions = [
    ['no' => '01', 'img' => '/theme/aether-sol1.jpg', 'tag' => ae_t('金融科技', 'FINANCIAL TECH'), 'name' => ae_t('实时风控与智能投研', 'Real-time risk & research'), 'desc' => ae_t('把交易、行情与另类数据接入同一套推理管线，让风控和投研共享实时上下文。', 'Bring trading, market and alternative data into one inference pipeline so risk and research share real-time context.')],
    ['no' => '02', 'img' => '/theme/aether-sol2.jpg', 'tag' => ae_t('零售与电商', 'RETAIL & COMMERCE'), 'name' => ae_t('需求预测与个性化', 'Demand & personalisation'), 'desc' => ae_t('从供应链预测到千人千面推荐，用统一特征层减少重复建设。', 'From supply-chain forecasts to one-to-one recommendations, with a shared feature layer instead of duplicated pipelines.')],
    ['no' => '03', 'img' => '/theme/aether-sol3.jpg', 'tag' => ae_t('医疗健康', 'HEALTH & LIFE SCIENCE'), 'name' => ae_t('合规推理与临床辅助', 'Compliant inference & clinical support'), 'desc' => ae_t('数据不出域，模型可审计。在严格合规边界内完成多模态推理。', 'Data stays in-domain and every model call is auditable. Multimodal inference inside strict compliance boundaries.')],
    ['no' => '04', 'img' => '/theme/aether-sol4.jpg', 'tag' => ae_t('智能制造', 'SMART MANUFACTURING'), 'name' => ae_t('边缘推理与设备智能', 'Edge inference & machine intelligence'), 'desc' => ae_t('把模型推到产线边缘，在毫秒级完成质检、预测性维护与工艺优化。', 'Push models to the edge for millisecond inspection, predictive maintenance and process optimisation.')],
];
$plans = [
    ['name' => ae_t('探索版', 'Explore'), 'price' => '0', 'year' => '0', 'unit' => ae_t('永久免费', 'free forever'), 'desc' => ae_t('适合验证想法与个人项目。', 'For prototypes and personal projects.'), 'feats' => [ae_t('每月 50 万次推理', '500K inferences / month'), ae_t('2 个模型端点', '2 model endpoints'), ae_t('共享推理集群', 'Shared inference cluster'), ae_t('社区支持', 'Community support')], 'hot' => false, 'cta' => ae_t('免费开始', 'Start free')],
    ['name' => ae_t('规模版', 'Scale'), 'price' => '2,999', 'year' => '2,399', 'unit' => ae_t('/ 月', '/ month'), 'desc' => ae_t('适合正在增长的产品团队。', 'For product teams in growth mode.'), 'feats' => [ae_t('每月 2,000 万次推理', '20M inferences / month'), ae_t('无限模型端点', 'Unlimited endpoints'), ae_t('专属路由与灰度', 'Dedicated routing & canary'), ae_t('全链路追踪与告警', 'Tracing & alerting'), ae_t('99.95% SLA', '99.95% SLA')], 'hot' => true, 'cta' => ae_t('开始 14 天试用', 'Start 14-day trial')],
    ['name' => ae_t('企业版', 'Enterprise'), 'price' => ae_t('定制', 'Custom'), 'year' => ae_t('定制', 'Custom'), 'unit' => ae_t('按需计价', 'usage based'), 'desc' => ae_t('适合合规、私有化与大规模场景。', 'For compliance, private cloud and massive scale.'), 'feats' => [ae_t('私有集群与专属算力', 'Private cluster & dedicated compute'), ae_t('数据不出域', 'Data residency'), ae_t('审计日志与权限体系', 'Audit logs & RBAC'), ae_t('专属解决方案架构师', 'Dedicated architect'), ae_t('99.99% SLA', '99.99% SLA')], 'hot' => false, 'cta' => ae_t('联系销售', 'Talk to sales')],
];
$posts = [
    ['img' => '/theme/aether-about.jpg', 'date' => '2026.11.26', 'tag' => ae_t('基础设施', 'INFRASTRUCTURE'), 'title' => ae_t('推理成本下降 40%：我们如何重写调度器', 'Cutting inference cost by 40%: rewriting the scheduler'), 'desc' => ae_t('从静态分配到实时编排，一次关于算力利用率的工程复盘。', 'From static allocation to live orchestration — an engineering review of compute utilisation.')],
    ['img' => '/theme/aether-sol2.jpg', 'date' => '2026.11.18', 'tag' => ae_t('产品方法', 'PRODUCT'), 'title' => ae_t('别先做 Agent，先把上下文管好', 'Before agents, get context right'), 'desc' => ae_t('真正决定效果的，往往不是模型，而是你给它看什么。', 'What the model sees matters more than which model you pick.')],
    ['img' => '/theme/aether-sol3.jpg', 'date' => '2026.11.09', 'tag' => ae_t('安全与合规', 'SAFETY'), 'title' => ae_t('可审计的 AI：从日志到决策链', 'Auditable AI: from logs to decision chains'), 'desc' => ae_t('当模型参与关键决策，如何留下一条可解释、可复盘的路径。', 'When models shape critical decisions, how to leave an explainable, replayable trail.')],
];
?>
<section class="ae-hero">
  <div class="ae-hero-bg"><img src="/theme/aether-hero.jpg" alt="" aria-hidden="true"></div>
  <div class="ae-hero-grid" aria-hidden="true"></div>
  <div class="ae-wrap ae-hero-in">
    <div class="ae-hero-copy">
      <span class="ae-eyebrow"><i></i>AI INFRASTRUCTURE / 2026</span>
      <h1><?= e(ae_t('让智能，', 'Intelligence,')) ?><br><span><?= e(ae_t('有序发生。', 'orchestrated.')) ?></span></h1>
      <p><?= e(ae_t('埃瑟把模型、数据与算力收进一个控制面。统一路由、实时可观测、细粒度治理，让 AI 产品从 demo 走到规模。', 'Aether brings models, data and compute into one control plane. Unified routing, live observability and granular governance take AI products from demo to scale.')) ?></p>
      <div class="ae-hero-actions">
        <a class="ae-btn ae-btn-acid" href="<?= e($contactUrl) ?>"><?= e(ae_t('预约演示', 'Book a demo')) ?> <i>↗</i></a>
        <a class="ae-link-light" href="#platform"><?= e(ae_t('查看平台能力', 'Explore the platform')) ?> <i>→</i></a>
      </div>
      <div class="ae-hero-trust">
        <span><?= e(ae_t('已服务 120+ 家技术团队', 'Powering 120+ engineering teams')) ?></span>
        <div><b>4.2B</b><em><?= e(ae_t('月度推理请求', 'inferences / month')) ?></em></div>
      </div>
    </div>

    <div class="ae-console">
      <div class="ae-console-bar"><i></i><i></i><i></i><span>aether / control-plane</span><em>LIVE</em></div>
      <div class="ae-console-body">
        <div class="ae-console-line"><span>01</span><p><b>route</b> "gpt-5.2" → <em>cluster-ap-east</em></p></div>
        <div class="ae-console-line"><span>02</span><p><b>guard</b> pii, prompt-injection <em>pass</em></p></div>
        <div class="ae-console-line"><span>03</span><p><b>trace</b> 38ms · 14.2k ctx · $0.0031</p></div>
        <div class="ae-console-line"><span>04</span><p><b>eval</b> groundedness <em>0.982</em></p></div>
        <div class="ae-console-chart">
          <div class="ae-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
          <div class="ae-chart-meta"><span>P95 LATENCY</span><b>38<small>ms</small></b></div>
        </div>
      </div>
    </div>
  </div>
  <a class="ae-hero-scroll" href="#trust"><?= e(ae_t('向下浏览', 'Scroll to explore')) ?><i></i></a>
</section>

<section class="ae-trust" id="trust">
  <div class="ae-wrap ae-trust-in">
    <span><?= e(ae_t('技术团队的选择', 'BUILT FOR TEAMS AT')) ?></span>
    <div class="ae-trust-logos">
      <b>NORTHSTAR</b><b>LUMEN</b><b>ORBIT</b><b>KITE</b><b>MERIDIAN</b><b>HELIX</b>
    </div>
  </div>
</section>

<section class="ae-platform" id="platform">
  <div class="ae-wrap">
    <div class="ae-sec-head">
      <div>
        <span class="ae-kicker">01 / PLATFORM</span>
        <h2><?= e(ae_t('一个控制面，', 'One control plane.')) ?><br><?= e(ae_t('接住所有模型。', 'Every model.')) ?></h2>
      </div>
      <p><?= e(ae_t('不再为每个模型维护一套接入、监控和权限。把路由、评估与治理放在同一层，产品团队只管把体验做好。', 'Stop maintaining a separate integration, monitor and permission model for every provider. Routing, evaluation and governance live in one layer, so product teams can focus on the experience.')) ?></p>
    </div>

    <div class="ae-bento">
      <article class="ae-bento-main">
        <div class="ae-bento-top"><span>MODEL ROUTING</span><b>01</b></div>
        <h3><?= e(ae_t('按成本、延迟与质量实时选路', 'Route by cost, latency and quality — live')) ?></h3>
        <p><?= e(ae_t('同一请求自动在多个模型与区域之间调度，失败即切，灰度可控。', 'One request is scheduled across models and regions automatically, with instant failover and controlled canaries.')) ?></p>
        <div class="ae-route-graph">
          <span class="ae-node">APP</span><i></i><span class="ae-node ae-node-hi">ROUTER</span><i></i>
          <div class="ae-node-stack"><span>M1</span><span>M2</span><span>M3</span></div>
        </div>
      </article>
      <article class="ae-bento-card">
        <div class="ae-bento-top"><span>OBSERVABILITY</span><b>02</b></div>
        <h3><?= e(ae_t('每一次调用都可解释', 'Every call, explainable')) ?></h3>
        <p><?= e(ae_t('从 prompt、上下文到最终输出，全链路留痕。', 'From prompt and context to the final output, the whole chain is traceable.')) ?></p>
        <div class="ae-mini-chart"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
        <span class="ae-mini-meta">TRACE / 38ms</span>
      </article>
      <article class="ae-bento-card ae-bento-acid">
        <div class="ae-bento-top"><span>GUARDRAILS</span><b>03</b></div>
        <h3><?= e(ae_t('把风险挡在输出之前', 'Stop risk before output')) ?></h3>
        <p><?= e(ae_t('敏感信息、注入攻击、越权工具调用，在边缘就被拦下。', 'Sensitive data, injection attacks and unauthorised tool calls are stopped at the edge.')) ?></p>
        <div class="ae-shield"><span>✓</span><em>POLICY ENFORCED</em></div>
      </article>
    </div>
  </div>
</section>

<section class="ae-metrics">
  <div class="ae-wrap ae-metrics-grid">
    <div><b>99.99<small>%</small></b><span><?= e(ae_t('平台可用性', 'Platform uptime')) ?></span></div>
    <div><b>38<small>ms</small></b><span><?= e(ae_t('P95 推理延迟', 'P95 inference latency')) ?></span></div>
    <div><b>120<small>+</small></b><span><?= e(ae_t('全球边缘节点', 'Global edge regions')) ?></span></div>
    <div><b>4.2<small>B</small></b><span><?= e(ae_t('月度推理请求', 'Monthly inferences')) ?></span></div>
  </div>
</section>

<section class="ae-solutions" id="solutions">
  <div class="ae-wrap">
    <div class="ae-sec-head ae-sec-head-light">
      <div>
        <span class="ae-kicker">02 / SOLUTIONS</span>
        <h2><?= e(ae_t('为真实业务，', 'Built for real')) ?><br><?= e(ae_t('解决真实问题。', 'business problems.')) ?></h2>
      </div>
      <a class="ae-link-light" href="<?= e($contactUrl) ?>"><?= e(ae_t('讨论你的场景', 'Discuss your use case')) ?> ↗</a>
    </div>
    <div class="ae-sol-grid">
      <?php foreach ($solutions as $s): ?>
      <a class="ae-sol" href="<?= e($contactUrl) ?>">
        <div class="ae-sol-img"><img src="<?= e($s['img']) ?>" alt="<?= e($s['name']) ?>" loading="lazy"><span><?= e($s['no']) ?></span></div>
        <small><?= e($s['tag']) ?></small>
        <h3><?= e($s['name']) ?></h3>
        <p><?= e($s['desc']) ?></p>
        <i>↗</i>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="ae-developer">
  <div class="ae-wrap ae-dev-in">
    <div class="ae-dev-copy">
      <span class="ae-kicker">03 / DEVELOPER EXPERIENCE</span>
      <h2><?= e(ae_t('从第一行请求，', 'From the first request')) ?><br><?= e(ae_t('到第一次上线。', 'to the first launch.')) ?></h2>
      <p><?= e(ae_t('一个兼容 OpenAI 的端点，保留完整可观测性与治理能力。SDK 覆盖 Python、Node、Go 与 Java。', 'One OpenAI-compatible endpoint with full observability and governance. SDKs for Python, Node, Go and Java.')) ?></p>
      <ul>
        <li><?= e(ae_t('五分钟接入，零迁移成本', 'Five-minute integration, zero migration cost')) ?></li>
        <li><?= e(ae_t('按 token 与算力透明计费', 'Transparent token and compute billing')) ?></li>
        <li><?= e(ae_t('本地开发与私有化同构', 'Parity between local and private cloud')) ?></li>
      </ul>
      <a class="ae-btn ae-btn-line" href="<?= e($contactUrl) ?>"><?= e(ae_t('获取接入文档', 'Get the docs')) ?> ↗</a>
    </div>
    <div class="ae-code">
      <div class="ae-code-bar"><span>quickstart.py</span><em>COPY</em></div>
      <pre><code><span class="c"># one endpoint, every model</span>
<span class="k">from</span> aether <span class="k">import</span> Client

client = Client(api_key=os.environ[<span class="s">"AETHER_KEY"</span>])

res = client.chat.create(
    model=<span class="s">"auto"</span>,
    messages=[{<span class="s">"role"</span>: <span class="s">"user"</span>,
              <span class="s">"content"</span>: <span class="s">"Summarise this brief."</span>}],
    route={<span class="s">"latency"</span>: <span class="s">"p95"</span>,
           <span class="s">"max_cost"</span>: <span class="n">0.004</span>}
)

<span class="k">print</span>(res.trace_id, res.latency_ms)</code></pre>
      <div class="ae-code-foot"><span>38ms</span><span>14.2k ctx</span><span>$0.0031</span><em>TRACE OPEN ↗</em></div>
    </div>
  </div>
</section>

<section class="ae-pricing" id="pricing">
  <div class="ae-wrap">
    <div class="ae-price-head">
      <div>
        <span class="ae-kicker">04 / PRICING</span>
        <h2><?= e(ae_t('按阶段选择，', 'Pricing that')) ?><br><?= e(ae_t('不为冗余买单。', 'scales with you.')) ?></h2>
      </div>
      <div class="ae-price-switch" role="group" aria-label="<?= e(ae_t('计费周期', 'Billing period')) ?>">
        <button type="button" class="on" data-cycle="month"><?= e(ae_t('按月', 'Monthly')) ?></button>
        <button type="button" data-cycle="year"><?= e(ae_t('按年 · 省 20%', 'Annual · save 20%')) ?></button>
      </div>
    </div>
    <div class="ae-plan-grid">
      <?php foreach ($plans as $p): ?>
      <article class="ae-plan<?= $p['hot'] ? ' is-hot' : '' ?>">
        <?php if ($p['hot']): ?><span class="ae-plan-flag"><?= e(ae_t('最受欢迎', 'MOST POPULAR')) ?></span><?php endif; ?>
        <h3><?= e($p['name']) ?></h3>
        <p><?= e($p['desc']) ?></p>
        <div class="ae-plan-price">
          <?php if (is_numeric(str_replace(',', '', $p['price']))): ?><small>¥</small><?php endif; ?>
          <b data-month="<?= e($p['price']) ?>" data-year="<?= e($p['year']) ?>"><?= e($p['price']) ?></b>
          <em><?= e($p['unit']) ?></em>
        </div>
        <ul><?php foreach ($p['feats'] as $f): ?><li><i>✓</i><?= e($f) ?></li><?php endforeach; ?></ul>
        <a class="ae-btn <?= $p['hot'] ? 'ae-btn-acid' : 'ae-btn-line-dark' ?>" href="<?= e($contactUrl) ?>"><?= e($p['cta']) ?></a>
      </article>
      <?php endforeach; ?>
    </div>
    <p class="ae-price-note"><?= e(ae_t('所有价格不含税。企业版支持私有化、专属算力与数据驻留。', 'Prices exclude tax. Enterprise supports private cloud, dedicated compute and data residency.')) ?></p>
  </div>
</section>

<section class="ae-insights" id="insights">
  <div class="ae-wrap">
    <div class="ae-insights-head">
      <div><span class="ae-kicker">05 / INSIGHTS</span><h2><?= e(ae_t('工程笔记', 'Field notes')) ?></h2></div>
      <a class="ae-link" href="<?= e($newsUrl) ?>"><?= e(ae_t('查看全部', 'All insights')) ?> →</a>
    </div>
    <div class="ae-post-grid">
      <?php foreach ($posts as $p): ?>
      <article class="ae-post">
        <a class="ae-post-img" href="<?= e($newsUrl) ?>"><img src="<?= e($p['img']) ?>" alt="<?= e($p['title']) ?>" loading="lazy"><span><?= e($p['tag']) ?></span></a>
        <div class="ae-post-txt">
          <time><?= e($p['date']) ?></time>
          <h3><a href="<?= e($newsUrl) ?>"><?= e($p['title']) ?></a></h3>
          <p><?= e($p['desc']) ?></p>
          <a class="ae-link" href="<?= e($newsUrl) ?>"><?= e(ae_t('阅读', 'Read')) ?> ↗</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="ae-cta">
  <div class="ae-cta-glow" aria-hidden="true"></div>
  <div class="ae-wrap ae-cta-in">
    <span class="ae-kicker light">READY WHEN YOU ARE</span>
    <h2><?= e(ae_t('下一款产品，', 'Your next product,')) ?><br><?= e(ae_t('从埃瑟开始。', 'starts on Aether.')) ?></h2>
    <div class="ae-cta-actions">
      <a class="ae-btn ae-btn-acid" href="<?= e($contactUrl) ?>"><?= e(ae_t('预约 30 分钟演示', 'Book a 30-min demo')) ?> ↗</a>
      <a class="ae-link-light" href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
    </div>
    <div class="ae-cta-meta"><span>SHANGHAI · SINGAPORE · FRANKFURT</span><span>99.99% UPTIME</span><span>SOC 2 TYPE II</span></div>
  </div>
</section>

<script>
(function(){
  var sw=document.querySelector('.ae-price-switch');
  if(!sw) return;
  var numeric=function(v){return /^[0-9,]+$/.test(v)};
  sw.querySelectorAll('button').forEach(function(b){
    b.addEventListener('click',function(){
      var cyc=b.getAttribute('data-cycle');
      sw.querySelectorAll('button').forEach(function(x){x.classList.toggle('on',x===b);});
      document.querySelectorAll('.ae-plan b[data-month]').forEach(function(el){
        var v=el.getAttribute(cyc==='year'?'data-year':'data-month');
        if(numeric(v)) el.textContent=v;
      });
    });
  });
})();
</script>
<?php include __DIR__ . '/_bottom.php'; ?>
