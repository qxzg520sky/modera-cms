<style>
.docs-page{max-width:1160px;margin:0 auto;padding:34px 20px 10px}
.docs-hero{position:relative;overflow:hidden;border-radius:20px;padding:38px 40px;color:#eaf2ff;background:
  radial-gradient(700px 300px at 88% -20%,rgba(56,189,248,.25),transparent 60%),
  radial-gradient(520px 260px at 10% 120%,rgba(37,99,235,.35),transparent 60%),
  linear-gradient(135deg,#0f1d33 0%,#16335c 55%,#1d4b7a 100%)}
.docs-hero:after{content:"";position:absolute;right:-80px;bottom:-120px;width:320px;height:320px;border-radius:50%;border:1px solid rgba(255,255,255,.14)}
.docs-hero .kicker{font-size:11px;letter-spacing:.24em;color:#8fc3ff;font-weight:700}
.docs-hero h1{margin:10px 0 10px;font-size:34px;line-height:1.2;letter-spacing:-.5px;color:#fff}
.docs-hero p{margin:0;max-width:680px;font-size:14px;line-height:1.9;color:#c6d8ef}
.docs-hero-meta{display:flex;gap:22px;margin-top:22px;flex-wrap:wrap}
.docs-hero-meta b{display:block;font-size:22px;color:#fff;line-height:1.1}
.docs-hero-meta span{font-size:11px;color:#9fb8d4;letter-spacing:.08em}
.docs-tools{display:flex;gap:12px;align-items:center;margin:24px 0 16px;flex-wrap:wrap}
.docs-search{flex:1;min-width:260px;display:flex;background:#fff;border:1px solid #dce6f2;border-radius:12px;overflow:hidden;box-shadow:0 8px 22px rgba(15,35,64,.05)}
.docs-search input{flex:1;border:0;outline:0;padding:13px 16px;font-size:14px;color:#213247;background:none}
.docs-search button{border:0;background:#1b64d8;color:#fff;padding:0 22px;font-weight:700;cursor:pointer}
.docs-cats{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:22px}
.docs-cats a{border:1px solid #dce6f2;background:#fff;border-radius:999px;padding:7px 14px;font-size:13px;color:#4e6076;transition:.15s}
.docs-cats a:hover{border-color:#9dbbdf;color:#1b64d8}
.docs-cats a.on{background:#14243c;border-color:#14243c;color:#fff;font-weight:700}
.docs-cats em{font-style:normal;opacity:.65;margin-left:5px;font-size:11px}
.docs-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.docs-card{display:flex;flex-direction:column;background:#fff;border:1px solid #e2eaf4;border-radius:14px;padding:20px;transition:.18s;position:relative;overflow:hidden}
.docs-card:hover{transform:translateY(-3px);border-color:#b7cee8;box-shadow:0 16px 34px rgba(20,36,60,.09)}
.docs-card-top{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px}
.docs-ico{width:40px;height:40px;border-radius:11px;display:grid;place-items:center;font-size:19px;background:#eef5ff;border:1px solid #dbe8fa}
.docs-type{font-size:11px;letter-spacing:.06em;color:#7b8fa6;text-transform:uppercase}
.docs-card h3{margin:0 0 8px;font-size:16px;line-height:1.45}
.docs-card h3 a:hover{color:#1b64d8}
.docs-card p{margin:0;color:#7a8a9e;font-size:12.5px;line-height:1.75;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:44px}
.docs-card-foot{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:16px;padding-top:13px;border-top:1px dashed #e8eef6;font-size:11.5px;color:#8b9bb0}
.docs-card-foot .links{display:flex;gap:12px}
.docs-card-foot a{font-weight:700;color:#1b64d8}
.docs-card-foot a.ghost{color:#66798f}
.docs-empty{grid-column:1/-1;background:#fff;border:1px dashed #d5e1f0;border-radius:14px;padding:52px 20px;text-align:center;color:#8b9bb0}
.docs-empty b{display:block;color:#33475b;font-size:16px;margin-bottom:6px}

/* 文档不存在/未公开：不再是裸文字，保持资料库的卡片风格 */
.docs-missing{max-width:760px;margin:0 auto;background:#fff;border:1px solid #e2eaf4;border-radius:22px;padding:64px 48px 58px;text-align:center;box-shadow:0 26px 70px rgba(23,44,74,.10)}
.docs-missing-icon{width:88px;height:88px;margin:0 auto 24px;border-radius:26px;display:grid;place-items:center;color:#2563eb;background:linear-gradient(145deg,#eff6ff,#dbeafe);border:1px solid #cfe0f7}
.docs-missing-icon svg{width:44px;height:44px}
.docs-missing-kicker{font-size:11px;letter-spacing:.24em;font-weight:800;color:#8aa2bd;margin-bottom:12px}
.docs-missing h1{margin:0 0 14px;font-size:32px;line-height:1.3;letter-spacing:-.4px;color:#16283f}
.docs-missing p{margin:0 auto;max-width:520px;font-size:14px;line-height:1.95;color:#6f8096}
.docs-missing-actions{display:flex;justify-content:center;gap:12px;flex-wrap:wrap;margin-top:30px}
.docs-missing-actions .docs-btn{padding:11px 20px;border-radius:10px;text-decoration:none}
.docs-missing-actions .docs-btn.primary{box-shadow:0 10px 24px rgba(27,100,216,.22)}
.docs-pager{display:flex;justify-content:center;gap:8px;margin:28px 0 10px;flex-wrap:wrap}
.docs-pager a,.docs-pager span{display:inline-block;min-width:36px;padding:7px 12px;text-align:center;background:#fff;border:1px solid #e2e9f4;border-radius:6px;color:#4a5a72;font-size:14px}
.docs-pager a:hover{border-color:#2563eb;color:#2563eb}
.docs-pager .cur{background:#1b64d8;border-color:#1b64d8;color:#fff;font-weight:700}
.docs-detail{max-width:1160px;margin:0 auto;padding:28px 20px 10px}
.docs-detail-head{background:#fff;border:1px solid #e2eaf4;border-radius:16px;padding:30px 34px;margin-bottom:16px}
.docs-crumb{font-size:12px;color:#8b9bb0;margin-bottom:14px}
.docs-crumb a:hover{color:#1b64d8}
.docs-detail-head h1{margin:0 0 10px;font-size:28px;line-height:1.35;letter-spacing:-.3px}
.docs-detail-meta{display:flex;gap:16px;flex-wrap:wrap;color:#7f90a4;font-size:12px;margin-bottom:18px}
.docs-detail-actions{display:flex;gap:10px;flex-wrap:wrap}
.docs-btn{display:inline-flex;align-items:center;gap:7px;border:1px solid #dbe5f1;border-radius:9px;padding:9px 15px;font-size:13px;font-weight:700;color:#33475b;background:#fff}
.docs-btn.primary{background:#1b64d8;border-color:#1b64d8;color:#fff}
.docs-detail-body{display:grid;grid-template-columns:minmax(0,1fr) 270px;gap:16px;align-items:start}
.docs-article{background:#fff;border:1px solid #e2eaf4;border-radius:16px;padding:32px 36px;min-width:0}
.docs-content{font-size:15px;line-height:1.95;color:#2d3d50;word-break:break-word}
.docs-content h2,.docs-content h3,.docs-content h4{margin:28px 0 10px;line-height:1.4;color:#14243c}
.docs-content h2{font-size:22px}.docs-content h3{font-size:18px}
.docs-content p{margin:0 0 14px}
.docs-content a{color:#1b64d8;text-decoration:underline;text-underline-offset:2px}
.docs-content ul,.docs-content ol{margin:0 0 16px;padding-left:24px}
.docs-content li{margin:4px 0}
.docs-content blockquote{margin:0 0 16px;padding:12px 16px;border-left:3px solid #75a7e8;background:#f5f9ff;color:#4a5f78;border-radius:0 8px 8px 0}
.docs-content blockquote p:last-child{margin:0}
.docs-content pre{margin:0 0 16px;padding:16px 18px;background:#101b2b;color:#d7e6f8;border-radius:10px;overflow:auto;font-size:13px;line-height:1.7}
.docs-content code{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:.92em;background:#eef4fb;padding:2px 5px;border-radius:4px}
.docs-content pre code{background:none;padding:0;color:inherit}
.docs-content img{max-width:100%;height:auto;border-radius:8px}
.docs-content{font-family:"PingFang SC","Microsoft YaHei",system-ui,sans-serif}
.docs-content h2{font-size:22px;font-weight:700}
.docs-content h3{font-size:17px;font-weight:600}
.docs-content hr{border:0;border-top:1px solid #e6edf6;margin:24px 0}
.docs-content table{width:100%;border-collapse:collapse;margin:0 0 16px;font-size:13px}
.docs-content th,.docs-content td{border:1px solid #e1e9f3;padding:8px 10px;text-align:left}
.docs-content th{background:#f4f8fd}
.md-table-wrap{overflow:auto}
/* 富预览：Word/Excel/PPT 转出来的结构 */
.docs-rich .dr-table-wrap{overflow:auto;margin:0 0 16px;border:1px solid #e4ecf6;border-radius:10px}
.docs-rich .dr-table-wrap table{margin:0}
.docs-rich .dr-fig{margin:16px 0;text-align:center}
.docs-rich .dr-fig img{max-width:100%;height:auto;border-radius:9px;box-shadow:0 6px 20px rgba(30,60,90,.08)}
.docs-rich p.dr-li{position:relative;padding-left:1.2em}
.docs-rich p.dr-li:before{content:"·";position:absolute;left:.4em;color:#5c8fb8;font-weight:700}
.docs-rich p.dr-center{text-align:center}
.docs-rich p.dr-right{text-align:right}
.docs-rich .dr-trunc{margin:0 0 14px;padding:10px 12px;font-size:12.5px;color:#8a6b3a;background:#fdf7ec;border-radius:8px}
.docs-rich h2{scroll-margin-top:90px}
.docs-rich .dr-sheet-title{margin-top:28px}
.docs-rich .dr-slide{border:1px solid #e4ecf6;border-radius:12px;padding:16px 18px;margin:0 0 16px;background:linear-gradient(180deg,#fbfdff,#f6f9fd)}
.docs-rich .dr-slide-no{font-size:11px;letter-spacing:.1em;color:#8ea4be;text-transform:uppercase;margin-bottom:8px}
.docs-rich .dr-slide-text p{margin:0 0 8px}
.docs-rich .dr-slide-text p:first-child{font-size:16px;font-weight:700;color:#14243c}
.docs-rich .dr-slide-imgs{display:flex;flex-wrap:wrap;gap:10px;margin-top:10px}
.docs-rich .dr-slide-imgs .dr-fig{margin:0}
.docs-plain{white-space:pre-wrap;font-family:"PingFang SC","Microsoft YaHei",system-ui,sans-serif;font-size:14px;line-height:2;color:#33475b}
.docs-side{display:flex;flex-direction:column;gap:14px}
.docs-side-card{background:#fff;border:1px solid #e2eaf4;border-radius:14px;padding:18px}
.docs-side-card h4{margin:0 0 12px;font-size:13px;letter-spacing:.05em;color:#5b6d82}
.docs-side-card dl{margin:0;display:grid;grid-template-columns:70px 1fr;gap:8px 10px;font-size:12px}
.docs-side-card dt{color:#8b9bb0}
.docs-side-card dd{margin:0;color:#33475b;word-break:break-all}
.docs-related{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:10px}
.docs-related a{font-size:12.5px;line-height:1.6;color:#3d5168;display:block}
.docs-related a:hover{color:#1b64d8}
.docs-related em{display:block;font-style:normal;color:#96a5b7;font-size:11px;margin-top:2px}
.docs-pdf{width:100%;height:78vh;border:1px solid #e2eaf4;border-radius:10px;background:#f7fafd}
.docs-empty-body{color:#8b9bb0;text-align:center;padding:40px 10px;font-size:13px;line-height:1.9}
/* 独立文档库外壳：不依赖当前主题的 style.css，避免非 default 主题回退时变成裸 HTML */
html,body.docs-body{margin:0;padding:0}
.docs-body{background:#f3f7fc;color:#22344a;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC","Microsoft YaHei",sans-serif;-webkit-font-smoothing:antialiased}
.docs-body *{box-sizing:border-box}
.docs-body a{text-decoration:none;color:inherit}
.docs-shell-head{position:sticky;top:0;z-index:30;background:rgba(255,255,255,.94);backdrop-filter:blur(12px);border-bottom:1px solid #e1eaf5}
.docs-shell-in{max-width:1160px;margin:0 auto;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:22px}
.docs-brand{display:flex;align-items:center;gap:11px;min-width:0}
.docs-brand img{height:38px;width:auto;display:block}
.docs-brand-mark{width:40px;height:40px;border-radius:11px;background:#14243c;color:#fff;display:grid;place-items:center;font-size:18px;font-weight:800;flex:none}
.docs-brand-txt{min-width:0}
.docs-brand-txt b{display:block;font-size:16px;line-height:1.25;color:#14243c;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.docs-brand-txt i{display:block;font-style:normal;font-size:9px;letter-spacing:.22em;color:#8b9bb0;margin-top:4px}
.docs-shell-nav{display:flex;gap:18px;align-items:center;font-size:13px;color:#51647a;flex-wrap:wrap;justify-content:flex-end}
.docs-shell-nav a:hover{color:#1b64d8}
.docs-shell-nav a.on{color:#14243c;font-weight:700}
.docs-shell-main{min-height:70vh}
.docs-shell-foot{border-top:1px solid #e1eaf5;margin-top:40px;padding:22px 20px;text-align:center;font-size:12px;color:#8b9bb0;background:#fff}
@media(max-width:1000px){.docs-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.docs-detail-body{grid-template-columns:1fr}.docs-side{order:2}}
@media(max-width:640px){.docs-page,.docs-detail{padding:16px 12px 4px}.docs-hero{padding:26px 22px;border-radius:16px}.docs-hero h1{font-size:26px}.docs-grid{grid-template-columns:1fr}.docs-article{padding:22px 20px}.docs-detail-head{padding:22px 20px}.docs-detail-head h1{font-size:22px}.docs-shell-in{padding:12px 14px}.docs-shell-nav{gap:12px;font-size:12px}.docs-brand-txt i{display:none}.docs-missing{padding:44px 22px 38px;border-radius:18px}.docs-missing h1{font-size:24px}.docs-missing-icon{width:72px;height:72px;margin-bottom:18px}.docs-missing-icon svg{width:36px;height:36px}}
</style>
