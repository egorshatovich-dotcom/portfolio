<?php
// Генератор HTML-слайдов кейса «ПОЛДЕНЬ — бренд-презентация безалкогольного аперитива 0,0%» (1600x900).
$dir = dirname(__DIR__) . '/sources/polden';
@mkdir($dir, 0777, true);

$css = <<<'CSS'
:root{
  --cream:#F4EDDD; --cream2:#EAE0CA; --cream3:#E1D5B8;
  --forest:#16352B; --forest2:#1F4437; --ink:#1B211D; --olive:#6F6A56;
  --tom:#E4552B; --amber:#E8B24A;
  --line:rgba(22,53,43,.24); --line2:rgba(22,53,43,.11);
  --serif:Georgia,"Times New Roman",serif;
  --sans:"Segoe UI",Arial,sans-serif;
  --mono:Consolas,"Courier New",monospace;
}
*{box-sizing:border-box;margin:0;padding:0}
html,body{width:1600px;height:900px;overflow:hidden}
body{font-family:var(--sans);background:var(--cream);color:var(--ink);-webkit-font-smoothing:antialiased}
.slide{position:relative;width:1600px;height:900px;background:var(--cream);overflow:hidden}
.slide.dark{background:var(--forest);color:var(--cream)}
.top{position:absolute;left:68px;right:68px;top:34px;display:flex;justify-content:space-between;align-items:center;padding-bottom:12px;border-bottom:1px solid var(--line);z-index:8}
.top .l{display:flex;align-items:center;gap:14px}
.wm{font-family:var(--serif);font-weight:700;font-size:19px;letter-spacing:.09em}
.wm i{font-style:normal;font-size:9px;vertical-align:super;margin-left:1px}
.top .vsep{width:1px;height:14px;background:var(--line)}
.top .ctx{font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:var(--olive)}
.doc{font-family:var(--mono);font-size:11.5px;letter-spacing:.05em;color:var(--olive)}
.bot{position:absolute;left:68px;right:68px;bottom:26px;display:flex;justify-content:space-between;font-family:var(--mono);font-size:11.5px;letter-spacing:.05em;color:var(--olive);z-index:8}
.dark .top{border-color:rgba(244,237,221,.22)}
.dark .top .ctx,.dark .doc,.dark .bot{color:rgba(244,237,221,.62)}
.dark .top .vsep{background:rgba(244,237,221,.25)}
.content{position:absolute;left:68px;right:68px;top:108px;bottom:66px}
.kick{font-family:var(--mono);font-size:12.5px;letter-spacing:.16em;text-transform:uppercase;color:var(--tom);display:flex;align-items:center;gap:11px}
.kick::before{content:"";width:24px;height:2px;background:currentColor}
.dark .kick{color:var(--amber)}
h1.t{font-family:var(--serif);font-weight:700;font-size:54px;line-height:1.08;letter-spacing:-.01em;margin-top:14px}
.mono{font-family:var(--mono)}
.note{font-family:var(--mono);font-size:11px;color:var(--olive);line-height:1.55;letter-spacing:.02em}
.dark .note{color:rgba(244,237,221,.55)}

/* CAN */
.can{position:relative;width:176px;height:356px;flex:none}
.can-lid{position:absolute;left:6px;top:0;width:164px;height:26px;border-radius:50%;background:linear-gradient(90deg,#7d8079 0%,#e7e5dc 22%,#aaaba3 46%,#f2f0e8 64%,#878a82 100%);z-index:3;box-shadow:inset 0 -3px 2px rgba(0,0,0,.28),0 2px 2px rgba(0,0,0,.25)}
.can-lid::after{content:"";position:absolute;left:30px;top:7px;width:104px;height:11px;border-radius:50%;background:linear-gradient(90deg,#696c65,#cfcfc6 42%,#888b83)}
.can-body{position:absolute;left:0;top:17px;width:176px;height:322px;border-radius:34px 34px 22px 22px/12px 12px 10px 10px;background:var(--lab);overflow:hidden;z-index:2;box-shadow:0 26px 34px -16px rgba(15,25,20,.5)}
.can-base{position:absolute;left:9px;bottom:0;width:158px;height:24px;border-radius:50%;background:linear-gradient(90deg,#6d7069,#cbcbc2 24%,#8e9189 54%,#dad9d0 76%,#74776f);z-index:1}
.can-inner{position:absolute;inset:0;padding:30px 15px 14px;color:var(--ink);display:flex;flex-direction:column;z-index:3}
.c-sheen{position:absolute;inset:0;background:linear-gradient(90deg,rgba(8,14,10,.36) 0%,rgba(8,14,10,.10) 5%,rgba(255,255,255,.42) 15%,rgba(255,255,255,.12) 29%,rgba(255,255,255,0) 47%,rgba(8,14,10,.05) 66%,rgba(8,14,10,.24) 86%,rgba(8,14,10,.52) 100%);pointer-events:none;z-index:5}
.c-top{display:flex;justify-content:space-between;align-items:center}
.c-brand{font-family:var(--serif);font-weight:700;font-size:14.5px;letter-spacing:.1em;line-height:1}
.c-zero{font-family:var(--mono);font-weight:700;font-size:8.5px;letter-spacing:.04em;background:var(--acc);color:var(--lab);border-radius:10px;padding:3px 6px;line-height:1}
.c-art{margin-top:30px;height:66px;color:var(--acc)}
.c-art svg{display:block;margin:0 auto}
.c-flavor{font-family:var(--serif);font-weight:700;font-size:28px;letter-spacing:.01em;line-height:1;margin-top:22px}
.c-notes{font-size:9px;font-weight:600;text-transform:uppercase;letter-spacing:.11em;margin-top:8px;line-height:1.4}
.c-meta{margin-top:auto;padding-top:8px;border-top:1px solid currentColor;display:flex;flex-direction:column;gap:2px;font-family:var(--mono);font-size:7.6px;letter-spacing:.03em;text-transform:uppercase;opacity:.85;line-height:1.3}
.zoom62{zoom:.62}.zoom72{zoom:.72}.zoom80{zoom:.80}.zoom82{zoom:.82}.zoom112{zoom:1.12}

/* S01 */
.sunbg{position:absolute;right:76px;top:128px;width:468px;height:468px;border-radius:50%;background:var(--amber)}
.sunrays{position:absolute;right:-120px;top:-70px;width:860px;height:860px;opacity:.5}
.cov-kick{position:absolute;left:72px;top:132px;font-family:var(--mono);font-size:13px;letter-spacing:.22em;text-transform:uppercase;color:var(--amber)}
.cov-word{position:absolute;left:60px;top:160px;font-family:var(--serif);font-weight:700;font-size:152px;line-height:.95;letter-spacing:-.012em;color:var(--cream);white-space:nowrap}
.cov-line{position:absolute;left:72px;top:344px;font-family:var(--serif);font-style:italic;font-size:35px;line-height:1.2;color:var(--cream)}
.cov-txt{position:absolute;left:72px;top:452px;width:560px;font-size:18px;line-height:1.58;color:rgba(244,237,221,.78)}
.cov-flav{position:absolute;left:72px;top:590px;font-family:var(--mono);font-size:13.5px;letter-spacing:.2em;text-transform:uppercase;color:var(--amber)}
.cov-cans{position:absolute;right:70px;top:392px;display:flex;align-items:flex-end;gap:8px}
.cov-cans .can:nth-child(1){transform:rotate(-6deg) translateY(8px)}
.cov-cans .can:nth-child(2){transform:rotate(0deg) translateY(-14px)}
.cov-cans .can:nth-child(3){transform:rotate(6deg) translateY(10px)}
.cov-foot{position:absolute;left:72px;top:648px;display:flex;gap:44px}
.cov-foot div{padding-top:11px;border-top:1px solid rgba(244,237,221,.35)}
.cov-foot b{display:block;font-family:var(--serif);font-weight:700;font-size:26px;color:var(--cream)}
.cov-foot span{display:block;font-size:12px;color:rgba(244,237,221,.6);margin-top:2px}

/* S02 */
.h1row{display:flex;justify-content:space-between;align-items:flex-end}
.s02-grid{display:grid;grid-template-columns:1fr 660px;gap:64px;margin-top:40px}
.s02-copy p{font-size:17px;line-height:1.62;color:#2E3A32;margin-bottom:18px;max-width:640px}
.s02-copy p b{font-weight:600}
.pullq{font-family:var(--serif);font-style:italic;font-size:27px;line-height:1.35;color:var(--forest);border-left:3px solid var(--tom);padding-left:20px;margin:26px 0 28px;max-width:600px}
.facts{display:grid;grid-template-columns:1fr 1fr 1fr;gap:24px;margin-top:8px}
.facts div{border-top:1px solid var(--ink);padding-top:12px}
.facts b{display:block;font-family:var(--serif);font-weight:700;font-size:34px;line-height:1}
.facts span{display:block;font-size:12.5px;line-height:1.4;color:var(--olive);margin-top:5px}
.chart-card{background:#F9F4E8;border:1px solid var(--line);border-radius:14px;padding:24px 26px 18px}
.chart-card h4{font-family:var(--serif);font-size:19px;font-weight:700;line-height:1.3}
.chart-card .src{font-family:var(--mono);font-size:10.5px;color:var(--olive);margin-top:8px;line-height:1.5}

/* S03 */
.s03-grid{display:grid;grid-template-columns:1fr 700px;gap:70px;margin-top:38px}
.s03-big{font-family:var(--serif);font-weight:700;font-size:66px;line-height:1.06;letter-spacing:-.012em}
.s03-big em{font-style:italic;color:var(--tom)}
.s03-copy p{font-size:17px;line-height:1.62;color:#2E3A32;margin-top:22px;max-width:640px}
.pos-quote{margin-top:30px;padding:22px 26px;background:var(--forest);color:var(--cream);border-radius:12px;font-family:var(--serif);font-style:italic;font-size:23px;line-height:1.4;max-width:620px}
.tone{display:flex;gap:10px;margin-top:22px;flex-wrap:wrap}
.tone span{font-family:var(--mono);font-size:11.5px;letter-spacing:.08em;text-transform:uppercase;border:1px solid var(--line);border-radius:20px;padding:6px 13px;color:var(--forest)}
.defs .row{display:grid;grid-template-columns:170px 1fr;gap:20px;padding:17px 0;border-top:1px solid var(--line);align-items:baseline}
.defs .row:last-child{border-bottom:1px solid var(--line)}
.defs .k{font-family:var(--mono);font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--tom)}
.defs .v{font-size:16.5px;line-height:1.5;color:#2E3A32}
.defs .v b{font-weight:600;color:var(--ink)}
.sun-sig{position:absolute;right:0;bottom:0;opacity:.9}

/* S04 */
.s04-head{display:flex;justify-content:space-between;align-items:flex-end}
.s04-grid{display:grid;grid-template-columns:1fr 1fr 1fr;margin-top:26px;border-top:1px solid var(--line)}
.fcol{padding:22px 34px 0;border-right:1px solid var(--line);text-align:center}
.fcol:first-child{padding-left:0}
.fcol:last-child{border-right:none;padding-right:0}
.fcol .can{margin:0 auto}
.fcol h3{font-family:var(--serif);font-weight:700;font-size:40px;margin-top:26px;line-height:1}
.fcol .nt{font-size:14px;letter-spacing:.06em;text-transform:uppercase;font-weight:600;margin-top:8px;color:#2E3A32}
.fcol .kcal{font-family:var(--mono);font-size:12px;color:var(--olive);margin-top:5px}
.fcol .bar{width:56px;height:4px;border-radius:2px;margin:12px auto 0;background:var(--fc)}

/* S05 */
.s05-grid{display:grid;grid-template-columns:560px 1fr;gap:56px;margin-top:14px}
.s05-can{position:relative;height:470px}
.s05-can .can{position:absolute;left:180px;top:24px}
.badge{position:absolute;width:30px;height:30px;font-family:var(--mono);font-weight:700;font-size:11px;line-height:1;background:var(--tom);color:var(--cream);border-radius:50%;display:grid;place-items:center;z-index:6;box-shadow:0 0 0 4px var(--cream)}
.badge::after{content:"";position:absolute;height:1.5px;background:var(--tom)}
.badge.r::after{left:100%;width:56px}
.badge.l::after{right:100%;width:56px}
.anat{padding-top:4px}
.an{display:grid;grid-template-columns:42px 1fr;gap:14px;padding:13px 0;border-top:1px solid var(--line2);align-items:start}
.an:first-child{border-top:none}
.an i{font-style:normal;width:28px;height:28px;border-radius:50%;background:var(--tom);color:var(--cream);display:grid;place-items:center;font-family:var(--mono);font-weight:700;font-size:12px;margin-top:2px}
.an b{display:block;font-size:16.5px;font-weight:600;margin-bottom:2px}
.an p{font-size:14px;line-height:1.5;color:#3B463E}
.s05-note{position:absolute;left:0;bottom:4px;width:520px;text-align:center}

/* S06 */
.s06-grid{display:grid;grid-template-columns:1fr 600px;gap:66px;margin-top:34px}
.pal{display:flex;gap:12px}
.pal div{flex:1}
.pal i{display:block;height:104px;border-radius:8px;border:1px solid rgba(22,53,43,.25)}
.pal b{display:block;font-size:12.5px;font-weight:600;margin-top:7px}
.pal span{display:block;font-family:var(--mono);font-size:10px;color:var(--olive)}
.type-row{display:grid;grid-template-columns:150px 1fr;gap:24px;align-items:center;margin-top:34px;padding-top:28px;border-top:1px solid var(--line)}
.type-big{font-family:var(--serif);font-weight:700;font-size:104px;line-height:.9;color:var(--forest)}
.type-txt b{display:block;font-size:16px;font-weight:600;margin-bottom:4px}
.type-txt p{font-size:13.5px;line-height:1.5;color:#3B463E}
.pat{margin-top:30px;border-radius:10px;overflow:hidden;border:1px solid var(--line)}
.arts{display:grid;grid-template-columns:1fr 1fr;gap:22px}
.art{text-align:center}
.art .stage{height:208px;background:#F9F4E8;border:1px solid var(--line);border-radius:12px;display:flex;align-items:center;justify-content:center;position:relative}
.art .cap{font-family:var(--mono);font-size:10.5px;letter-spacing:.06em;text-transform:uppercase;color:var(--olive);margin-top:7px}
.coaster{width:138px;height:138px;border-radius:50%;background:var(--forest);color:var(--cream);display:flex;flex-direction:column;align-items:center;justify-content:center;box-shadow:0 14px 20px -12px rgba(20,30,24,.5)}
.coaster b{font-family:var(--serif);font-size:14px;letter-spacing:.1em;margin-top:6px}
.coaster span{font-family:var(--mono);font-size:8px;letter-spacing:.12em;color:var(--amber);margin-top:3px}
.mcard{width:118px;height:152px;background:var(--cream);border:1.5px solid var(--forest);border-radius:6px;padding:11px 10px;text-align:left;box-shadow:0 14px 20px -12px rgba(20,30,24,.4)}
.mcard .h{font-family:var(--serif);font-weight:700;font-size:11px;line-height:1.25;letter-spacing:.04em}
.mcard .l{height:1px;background:var(--line);margin:7px 0}
.mcard .r{display:flex;justify-content:space-between;font-size:8px;line-height:1.75;color:#2E3A32}
.mcard .r em{font-style:normal;font-family:var(--mono);font-size:7.5px}
.stickers{display:flex;flex-direction:column;gap:8px;align-items:center}
.st{font-family:var(--serif);font-weight:700;font-size:12px;letter-spacing:.08em;padding:7px 16px;border-radius:20px;box-shadow:0 8px 12px -8px rgba(20,30,24,.45)}
.pack{display:flex;gap:4px;padding:0 14px 10px;border-bottom:3px solid var(--forest);align-items:flex-end}
.pack i{display:block;width:30px;height:68px;border-radius:8px 8px 5px 5px;position:relative;box-shadow:inset -6px 0 8px -6px rgba(0,0,0,.45),inset 6px 0 8px -6px rgba(255,255,255,.5)}
.pack i::before{content:"";position:absolute;left:2px;right:2px;top:2px;height:5px;border-radius:50%;background:linear-gradient(90deg,#8a8d85,#e6e4db,#8a8d85)}

/* S07 */
.s07-grid{display:grid;grid-template-columns:650px 1fr;gap:64px;margin-top:32px}
.shelf{position:relative;height:506px;background:var(--forest);border-radius:16px;overflow:hidden;padding:26px 30px;color:var(--cream)}
.shelf .sh-cap{display:flex;justify-content:space-between;font-family:var(--mono);font-size:10.5px;letter-spacing:.12em;text-transform:uppercase;color:rgba(244,237,221,.6)}
.shelf .row{position:absolute;left:34px;right:34px;display:flex;align-items:flex-end;gap:26px}
.shelf .grp{display:flex;align-items:flex-end;gap:5px;position:relative}
.mcan{width:40px;height:102px;border-radius:10px 10px 6px 6px;background:var(--c);position:relative;display:flex;align-items:center;justify-content:center;box-shadow:inset -7px 0 9px -7px rgba(0,0,0,.5),inset 7px 0 9px -7px rgba(255,255,255,.55),0 8px 10px -8px rgba(0,0,0,.5);color:var(--tc)}
.mcan::before{content:"";position:absolute;left:2px;right:2px;top:1px;height:7px;border-radius:50%;background:linear-gradient(90deg,#84877f,#e8e6dd 40%,#84877f)}
.mcan i{font-style:normal;font-family:var(--serif);font-weight:700;font-size:9px;letter-spacing:.1em;transform:rotate(-90deg);white-space:nowrap}
.board{position:absolute;left:0;right:0;height:12px;background:linear-gradient(180deg,#F4EDDD 0%,#CDBF9F 100%);box-shadow:0 10px 16px -6px rgba(0,0,0,.45)}
.price{position:absolute;bottom:-34px;left:50%;transform:translateX(-50%);background:var(--cream);color:var(--ink);font-family:var(--mono);font-weight:700;font-size:13px;border-radius:3px;padding:4px 8px;white-space:nowrap}
.price::before{content:"";position:absolute;left:50%;top:-8px;width:1px;height:8px;background:rgba(244,237,221,.55)}
.sh-tag{position:absolute;font-family:var(--mono);font-size:9.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--amber)}
.shelf .flabel{text-align:center;font-family:var(--mono);font-size:9.5px;letter-spacing:.1em;text-transform:uppercase;color:rgba(244,237,221,.7);margin-top:10px}
.shelf .base{position:absolute;left:0;right:0;bottom:0;height:46px;background:#102820}
.shelf .base span{position:absolute;left:34px;top:15px;font-family:var(--mono);font-size:10px;letter-spacing:.1em;color:rgba(244,237,221,.55);text-transform:uppercase}
.phases .ph{display:grid;grid-template-columns:56px 1fr;gap:18px;padding:18px 0 19px;border-top:1px solid var(--line)}
.phases .ph:last-child{border-bottom:1px solid var(--line)}
.phases .n{font-family:var(--serif);font-weight:700;font-size:34px;color:var(--tom);line-height:1}
.phases .when{font-family:var(--mono);font-size:10.5px;letter-spacing:.1em;text-transform:uppercase;color:var(--olive);margin-bottom:3px}
.phases b{display:block;font-family:var(--serif);font-size:21px;font-weight:700;line-height:1.25}
.phases p{font-size:14px;line-height:1.5;color:#3B463E;margin-top:4px}
.phases .kpi{display:inline-block;margin-top:7px;font-family:var(--mono);font-size:11px;background:var(--forest);color:var(--cream);border-radius:4px;padding:4px 9px}

/* S08 */
.s08-grid{display:grid;grid-template-columns:1fr 560px;gap:64px;margin-top:36px}
.s08-left .cap{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:12px}
.s08-left .cap b{font-family:var(--serif);font-size:20px;font-weight:700}
.legend{display:grid;grid-template-columns:1fr auto auto;gap:12px 16px;margin-top:24px;font-size:14.5px;align-items:center}
.legend .dot{display:inline-block;width:10px;height:10px;border-radius:2px;margin-right:9px}
.legend .v{font-family:var(--mono);font-size:13px;text-align:right}
.legend .p{font-family:var(--mono);font-size:12px;color:rgba(244,237,221,.55);text-align:right;width:44px}
.legend .tot{border-top:1px solid rgba(244,237,221,.35);padding-top:11px;font-weight:600}
.marg{margin-top:34px;display:flex;gap:36px;align-items:flex-end}
.marg b{font-family:var(--serif);font-weight:700;font-size:46px;line-height:1;color:var(--amber)}
.marg span{font-size:13px;color:rgba(244,237,221,.65);line-height:1.4;display:block;padding-bottom:4px}
.kpis{display:grid;grid-template-columns:1fr 1fr;gap:0}
.kpi{padding:15px 0 16px;border-top:1px solid rgba(244,237,221,.22)}
.kpi:nth-child(odd){padding-right:22px;border-right:1px solid rgba(244,237,221,.14)}
.kpi:nth-child(even){padding-left:22px}
.kpi span{display:block;font-family:var(--mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:rgba(244,237,221,.55);margin-bottom:5px}
.kpi b{font-family:var(--serif);font-weight:700;font-size:36px;line-height:1;display:block}
.kpi b em{font-style:normal;font-family:var(--sans);font-weight:400;font-size:13px;color:rgba(244,237,221,.65);margin-left:5px}
.qchart{margin-top:30px}
.contact{position:absolute;left:0;right:0;bottom:0;display:flex;justify-content:space-between;align-items:center;border-top:1px solid rgba(244,237,221,.25);padding-top:16px}
.contact b{font-family:var(--serif);font-size:20px;font-weight:700;letter-spacing:.02em}
.contact span{font-family:var(--mono);font-size:13px;color:rgba(244,237,221,.8)}
.contact small{font-family:var(--mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:rgba(244,237,221,.5);display:block;margin-bottom:3px}

/* S09 positioning map */
.s09-grid{display:grid;grid-template-columns:1fr 470px;gap:50px;margin-top:18px}
.s09-cap{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:10px}
.s09-cap b{font-family:var(--serif);font-size:20px;font-weight:700}
.ins{padding:12px 0 13px;border-top:1px solid var(--line)}
.ins:first-child{border-top:none;padding-top:0}
.ins b{display:block;font-family:var(--serif);font-size:21px;font-weight:700;line-height:1.2}
.ins p{font-size:14px;line-height:1.55;color:#3B463E;margin-top:5px}
.ins .tag{display:inline-block;font-family:var(--mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--tom);margin-bottom:5px}
.s09-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;border-top:1px solid var(--ink);margin-top:8px;padding-top:12px}
.s09-stats b{display:block;font-family:var(--serif);font-weight:700;font-size:29px;line-height:1.05}
.s09-stats span{display:block;font-size:12px;line-height:1.4;color:var(--olive);margin-top:4px}

/* S10 dieline */
.s10-grid{display:grid;grid-template-columns:1fr 478px;gap:44px;margin-top:16px}
.s10-cap{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:10px}
.s10-cap b{font-family:var(--serif);font-size:20px;font-weight:700}
.sp-tbl{width:100%;border-collapse:collapse}
.sp-tbl td{padding:9px 0;border-bottom:1px solid var(--line2);vertical-align:top;font-size:14px;line-height:1.45;color:#2E3A32}
.sp-tbl td:first-child{width:122px;font-family:var(--mono);font-size:10.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--tom);padding-top:11px}
.sw{display:inline-block;width:12px;height:12px;border-radius:3px;vertical-align:-1px;margin-right:5px;border:1px solid rgba(22,53,43,.25)}
.chk{margin-top:16px;border-top:1px solid var(--ink);padding-top:12px}
.chk b{font-family:var(--serif);font-size:18px;font-weight:700;display:block;margin-bottom:6px}
.chk div{display:flex;gap:9px;align-items:baseline;padding:5px 0;font-size:13.5px;line-height:1.4;color:#2E3A32}
.chk i{font-style:normal;font-family:var(--mono);font-weight:700;color:var(--tom);font-size:12px}

/* S11 media mix */
.s11-grid{display:grid;grid-template-columns:520px 1fr;gap:44px;margin-top:16px}
.card{background:#F9F4E8;border:1px solid var(--line);border-radius:14px;padding:18px 24px 14px}
.card h4{font-family:var(--serif);font-size:19px;font-weight:700;line-height:1.3}
.card .src{font-family:var(--mono);font-size:10.5px;color:var(--olive);margin-top:6px}
.blg{width:100%;margin-top:8px}
.blg .r{display:grid;grid-template-columns:14px 1fr auto 42px;gap:10px;align-items:center;padding:8px 0;border-top:1px solid var(--line2)}
.blg i{width:12px;height:12px;border-radius:3px;display:block}
.blg b{font-weight:600;font-size:14px}
.blg .v{font-family:var(--mono);font-size:12.5px;text-align:right;white-space:nowrap}
.blg .p{font-family:var(--mono);font-size:12px;color:var(--olive);text-align:right}
.fun{margin-top:14px}
.fr{display:grid;grid-template-columns:132px 1fr 166px;align-items:center;gap:14px;padding:4px 0}
.fr span{font-size:14px;font-weight:600;white-space:nowrap}
.ft{height:28px;background:var(--line2);border-radius:6px;overflow:hidden}
.ft i{display:block;height:100%;border-radius:6px}
.fr b{font-family:var(--serif);font-size:21px;font-weight:700;text-align:right;white-space:nowrap;line-height:1.05}
.fr b em{font-style:normal;font-family:var(--sans);font-weight:400;font-size:11px;color:var(--olive);display:block;line-height:1.25;margin-top:2px}
.fc{font-family:var(--mono);font-size:10px;letter-spacing:.04em;color:var(--tom);padding:1px 0 2px 146px;text-transform:uppercase}
.s11-kpi{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:18px;border-top:1px solid var(--ink);padding-top:12px}
.s11-kpi b{display:block;font-family:var(--serif);font-weight:700;font-size:30px;line-height:1.05}
.s11-kpi span{display:block;font-size:12px;line-height:1.4;color:var(--olive);margin-top:4px}

/* S12 roadmap */
.gt{display:grid;grid-template-columns:318px repeat(16,1fr);margin-top:12px}
.gt .hd{font-family:var(--mono);font-size:10px;letter-spacing:.05em;text-transform:uppercase;color:var(--olive);padding:0 0 8px;border-bottom:1px solid var(--ink);text-align:center;white-space:nowrap}
.gt .hd.l{text-align:left}
.gt .rl{padding:7px 14px 7px 0;border-bottom:1px solid var(--line2);font-size:14.5px;font-weight:600;white-space:nowrap;line-height:1.25}
.gt .rl small{display:block;font-weight:400;font-size:10.5px;color:var(--olive);font-family:var(--mono);margin-top:1px;letter-spacing:.02em}
.gt .cell{border-bottom:1px solid var(--line2);position:relative}
.gt .cell::before{content:"";position:absolute;left:0;top:0;bottom:0;width:1px;background:var(--line2)}
.gt .bar{align-self:center;margin:0 3px;border-radius:6px;height:26px;display:flex;align-items:center;padding:0 10px;font-family:var(--mono);font-size:10.5px;letter-spacing:.01em;white-space:nowrap;overflow:hidden;position:relative;z-index:2}
.gt-ms{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:14px;padding-top:12px;border-top:1px solid var(--ink)}
.gt-ms div{position:relative;padding-left:20px}
.gt-ms i{position:absolute;left:2px;top:7px;width:9px;height:9px;transform:rotate(45deg);background:var(--tom);display:block}
.gt-ms b{display:block;font-family:var(--serif);font-size:18px;font-weight:700;line-height:1.2}
.gt-ms span{display:block;font-size:12.5px;line-height:1.4;color:var(--olive);margin-top:2px}
.s12-foot{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:12px;border-top:1px solid var(--line);padding-top:10px}
.s12-foot b{display:block;font-family:var(--serif);font-weight:700;font-size:23px;line-height:1.1}
.s12-foot span{display:block;font-size:12px;line-height:1.4;color:var(--olive);margin-top:3px}

/* S13 brandbook */
.s13-grid{display:grid;grid-template-columns:600px 1fr;gap:46px;margin-top:14px}
.s13-cap{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:8px}
.s13-cap b{font-family:var(--serif);font-size:20px;font-weight:700}
.logo-stage{background:#F9F4E8;border:1px solid var(--line);border-radius:14px;padding:12px 18px;display:grid;grid-template-columns:268px 1fr;gap:18px;align-items:center}
.logo-stage p{font-size:13.5px;line-height:1.5;color:#3B463E;margin-top:5px}
.logo-stage h4{font-family:var(--serif);font-size:22px;font-weight:700}
.logo-stage .spec{font-family:var(--mono);font-size:10.5px;line-height:1.75;color:var(--olive);margin-top:8px;letter-spacing:.02em}
.bad-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-top:10px}
.bad{background:#F9F4E8;border:1px solid var(--line);border-radius:10px;padding:8px 6px 8px;text-align:center;position:relative}
.bad .bx{height:68px;display:flex;align-items:center;justify-content:center;color:var(--forest)}
.bad span{display:block;font-family:var(--mono);font-size:9px;letter-spacing:.05em;color:var(--tom);margin-top:5px;text-transform:uppercase;line-height:1.35}
.bad em{position:absolute;right:7px;top:7px;width:17px;height:17px;border-radius:50%;background:var(--tom);color:var(--cream);font-style:normal;font-family:var(--mono);font-size:10.5px;font-weight:700;display:grid;place-items:center;line-height:1}
.tscale .tr{display:grid;grid-template-columns:198px 1fr;gap:16px;padding:8px 0;border-top:1px solid var(--line2);align-items:baseline}
.tscale .tr:first-child{border-top:none;padding-top:0}
.tscale .k{font-family:var(--mono);font-size:10px;letter-spacing:.07em;color:var(--tom);text-transform:uppercase;line-height:1.5}
.tscale .s{white-space:nowrap;overflow:hidden}
.tv{display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-top:8px}
.tv h5{font-family:var(--serif);font-size:17px;font-weight:700;margin-bottom:5px}
.tv ul{list-style:none}
.tv li{position:relative;padding-left:19px;font-size:13px;line-height:1.45;color:#3B463E;margin-bottom:5px}
.tv li::before{position:absolute;left:0;top:0;font-family:var(--mono);font-weight:700;font-size:12.5px}
.tv .yes li::before{content:"+";color:var(--forest)}
.tv .no li::before{content:"–";color:var(--tom)}
.s13-pal{display:grid;grid-template-columns:198px repeat(5,1fr);gap:12px;align-items:stretch;margin-top:22px;border-top:1px solid var(--ink);padding-top:14px}
.s13-pal .k{font-family:var(--mono);font-size:10px;letter-spacing:.16em;text-transform:uppercase;color:var(--tom);padding-top:4px;line-height:1.7}
.s13-pal .k span{display:block;color:var(--olive);letter-spacing:.06em}
.chip{border:1px solid var(--line);border-radius:10px;overflow:hidden;background:#F9F4E8}
.chip i{display:block;height:44px;border-bottom:1px solid var(--line2)}
.chip b{display:block;font-family:var(--sans);font-size:13px;font-weight:600;color:var(--ink);padding:7px 11px 0}
.chip span{display:block;font-family:var(--mono);font-size:10.5px;color:var(--olive);padding:2px 11px 9px;letter-spacing:.05em}
CSS;
file_put_contents("$dir/style.css", $css);

function topbar(string $n): string {
    return '<div class="top"><div class="l"><span class="wm">ПОЛДЕНЬ<i>®</i></span><span class="vsep"></span><span class="ctx">безалкогольный аперитив · 0,0%</span></div><span class="doc">бренд-презентация · запуск 2026 · лист ' . $n . '/13</span></div>';
}
function bot(string $n): string {
    return '<div class="bot"><span>ПОЛДЕНЬ · горький характер, ясная голова</span><span>' . $n . ' / 13</span></div>';
}

/* --- SVG-графика для банок (currentColor = акцент) --- */
$artCitrus = '<svg width="104" height="64" viewBox="0 0 104 64" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 46 A36 36 0 0 1 84 46 Z"/><path d="M48 46 V12 M26 46 L36 22 M70 46 L60 22"/><path d="M62 54 C72 48 84 47 94 50 C86 58 72 59 62 54 Z" fill="currentColor" stroke="none"/><path d="M66 57 L56 63 M72 58 L63 63" stroke-width="1.6"/></svg>';
$artPine = '<svg width="104" height="64" viewBox="0 0 104 64" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">';
$artPine .= '<path d="M12 58 C36 44 60 28 90 8"/>';
for ($t = 1; $t <= 7; $t++) {
    $px = 12 + 78 * $t / 8;
    $py = 58 - 50 * $t / 8;
    $len = 15 - $t * 1.3;
    $artPine .= '<path d="M' . round($px, 1) . ' ' . round($py, 1) . ' l' . round(-$len * 0.55, 1) . ' ' . round(-$len * 0.83, 1) . ' M' . round($px, 1) . ' ' . round($py, 1) . ' l' . round($len * 0.55, 1) . ' ' . round($len * 0.83, 1) . '"/>';
}
$artPine .= '<circle cx="26" cy="40" r="5" fill="currentColor" stroke="none"/><circle cx="42" cy="50" r="4.2" fill="currentColor" stroke="none"/></svg>';
$artWorm = '<svg width="104" height="64" viewBox="0 0 104 64" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><circle cx="76" cy="22" r="11"/><path d="M76 5 V0 M88 8 L92 4 M64 8 L60 4"/><path d="M14 58 C34 50 50 38 64 22"/><path d="M28 50 C24 42 27 34 35 32 C37 40 34 47 28 50 Z" fill="currentColor" stroke="none"/><path d="M40 42 C36 34 39 26 47 24 C49 32 46 39 40 42 Z" fill="currentColor" stroke="none"/><path d="M52 32 C48 25 51 18 58 16 C60 23 57 30 52 32 Z" fill="currentColor" stroke="none"/></svg>';

function can(string $flavor, string $notes, string $lab, string $ink, string $acc, string $art, string $kcal): string {
    return '<div class="can" style="--lab:' . $lab . ';--ink:' . $ink . ';--acc:' . $acc . '">
<div class="can-lid"></div>
<div class="can-body"><div class="can-inner">
<div class="c-top"><span class="c-brand">ПОЛДЕНЬ</span><span class="c-zero">0,0%</span></div>
<div class="c-art">' . $art . '</div>
<div class="c-flavor">' . $flavor . '</div>
<div class="c-notes">' . $notes . '</div>
<div class="c-meta"><span>аперитив безалкогольный</span><span>0,5 л · ' . $kcal . ' ккал</span></div>
</div><div class="c-sheen"></div></div>
<div class="can-base"></div>
</div>';
}

$canCitrus = can('ЦИТРУС', 'грейпфрут · розмарин', '#F4EDDD', '#16352B', '#E4552B', $artCitrus, '32');
$canPine = can('ХВОЯ', 'можжевельник · сосновая шишка', '#1F4437', '#F4EDDD', '#E8B24A', $artPine, '28');
$canWorm = can('ПОЛЫНЬ', 'полынь · лайм', '#E8B24A', '#16352B', '#16352B', $artWorm, '24');

$sunmark = '<svg width="34" height="34" viewBox="0 0 34 34" fill="none"><circle cx="17" cy="17" r="8" fill="currentColor"/><g stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M17 2v4M17 28v4M2 17h4M28 17h4M6.4 6.4l2.8 2.8M24.8 24.8l2.8 2.8M27.6 6.4l-2.8 2.8M9.2 24.8l-2.8 2.8"/></g></svg>';

$slides = [];

/* ---------------- S01 COVER ---------------- */
$rays = '<svg class="sunrays" viewBox="0 0 860 860" fill="none" stroke="#E8B24A" stroke-width="1.4" opacity=".8">';
for ($i = 0; $i < 24; $i++) {
    $a = deg2rad($i * 15);
    $x1 = 430 + cos($a) * 250; $y1 = 430 + sin($a) * 250;
    $x2 = 430 + cos($a) * (330 + ($i % 2) * 40); $y2 = 430 + sin($a) * (330 + ($i % 2) * 40);
    $rays .= '<line x1="' . round($x1, 1) . '" y1="' . round($y1, 1) . '" x2="' . round($x2, 1) . '" y2="' . round($y2, 1) . '"/>';
}
$rays .= '</svg>';

$s = '<div class="slide dark">' . topbar('01');
$s .= '<div class="sunbg"></div><div class="sunrays">' . $rays . '</div>';
$s .= '<div class="cov-kick">Безалкогольный аперитив · 0,0% · запуск 2026</div>';
$s .= '<div class="cov-word">ПОЛДЕНЬ</div>';
$s .= '<div class="cov-line">Горький характер.<br>Ясная голова.</div>';
$s .= '<div class="cov-txt">Аперитив без алкоголя с горькой ботаникой — для тех, кто пьёт за компанию, а не за градус. Три вкуса, банка 0,5 л, честный взрослый вкус.</div>';
$s .= '<div class="cov-flav">Цитрус · Хвоя · Полынь</div>';
$s .= '<div class="cov-foot"><div><b>0,0%</b><span>алкоголя в каждом вкусе</span></div><div><b>3 SKU</b><span>в стартовой линейке</span></div><div><b>189 ₽</b><span>рекомендованная цена полки</span></div></div>';
$s .= '<div class="cov-cans"><div class="zoom72">' . $canCitrus . '</div><div class="zoom72">' . $canPine . '</div><div class="zoom72">' . $canWorm . '</div></div>';
$s .= bot('01') . '</div>';
$slides['s01'] = $s;

/* ---------------- S02 INSIGHT ---------------- */
$vals = [100, 112, 121, 134, 158, 174];
$yrs = ['2021', '2022', '2023', '2024', '2025', '2026П'];
$chart = '<svg width="606" height="330" viewBox="0 0 606 330">';
$max = 200;
foreach ([0, 50, 100, 150, 200] as $g) {
    $y = 264 - $g / $max * 206;
    $chart .= '<line x1="40" y1="' . $y . '" x2="600" y2="' . $y . '" stroke="rgba(22,53,43,.12)"/>';
    $chart .= '<text x="32" y="' . ($y + 4) . '" font-family="Consolas" font-size="10.5" fill="#6F6A56" text-anchor="end">' . $g . '</text>';
}
foreach ($vals as $i => $v) {
    $h = $v / $max * 206;
    $x = 62 + $i * 88;
    $fill = $i >= 4 ? '#E4552B' : '#16352B';
    $chart .= '<rect x="' . $x . '" y="' . round(264 - $h, 1) . '" width="54" height="' . round($h, 1) . '" rx="3" fill="' . $fill . '" opacity="' . ($i >= 4 ? '1' : '.88') . '"/>';
    $chart .= '<text x="' . ($x + 27) . '" y="' . round(264 - $h - 8, 1) . '" font-family="Consolas" font-weight="700" font-size="12.5" fill="' . ($i >= 4 ? '#E4552B' : '#16352B') . '" text-anchor="middle">' . $v . '</text>';
    $chart .= '<text x="' . ($x + 27) . '" y="286" font-family="Consolas" font-size="11" fill="#6F6A56" text-anchor="middle">' . $yrs[$i] . '</text>';
}
$chart .= '<path d="M352 52 C360 30 380 24 400 22 L520 22" fill="none" stroke="#E4552B" stroke-width="1.4" stroke-dasharray="4 4"/>';
$chart .= '<text x="600" y="18" font-family="Consolas" font-weight="700" font-size="12" fill="#E4552B" text-anchor="end">+31% за 2025 год</text>';
$chart .= '</svg>';

$s = '<div class="slide">' . topbar('02') . '<div class="content">';
$s .= '<div class="kick">02 — Инсайт</div>';
$s .= '<h1 class="t">Взрослые хотят ритуал, а не градус</h1>';
$s .= '<div class="s02-grid"><div class="s02-copy">';
$s .= '<p>В барах и ресторанах растёт доля гостей, которые приходят за вкусом и поводом, а не за алкоголем. Им не нужен «детский» лимонад и не нужна имитация коктейля — им нужен <b>взрослый напиток со своим характером</b>, который можно пить бокал за бокалом.</p>';
$s .= '<div class="pullq">«За столом все чокаются. Объём в бокале — одинаковый. Разница только в градусе».</div>';
$s .= '<p>Безалкогольные аперитивы — самая быстрорастущая полка в HoReCa: гости готовы платить за сложный горький вкус не меньше, чем за коктейль. При этом выбор в России до сих пор ограничен сладкими лимонадами и импортом.</p>';
$s .= '<div class="facts"><div><b>47%</b><span>гостей 25–40 лет заказывают хотя бы один безалкогольный коктейль за вечер</span></div><div><b>31%</b><span>рост безалкогольного сегмента в меню баров и ресторанов за 2025 год</span></div><div><b>2 из 10</b><span>заведений Екатеринбурга держат на полке специализированный аперитив 0,0%</span></div></div>';
$s .= '</div><div class="chart-card"><h4>Безалкогольный сегмент в HoReCa, индекс 2021 = 100</h4>' . $chart;
$s .= '<p class="src">Источники: РБК Исследования, данные меню 420 заведений Екатеринбурга и Тюмени, оценка проекта. 2026П — прогноз на год.</p></div></div>';
$s .= '</div>' . bot('02') . '</div>';
$slides['s02'] = $s;

/* ---------------- S03 BRAND PLATFORM ---------------- */
$s = '<div class="slide" style="background:#EDE3CC">' . topbar('03') . '<div class="content">';
$s .= '<div class="kick">03 — Бренд-платформа</div>';
$s .= '<h1 class="t" style="font-size:60px">Горький характер. Ясная голова.</h1>';
$s .= '<div class="s03-grid"><div class="s03-copy">';
$s .= '<p style="margin-top:0">ПОЛДЕНЬ — это аперитив 0,0% с горькой ботаникой. Не замена алкоголю и не сладкий лимонад: у напитка взрослая горькая нота, которая готовит к еде и создаёт ритуал даже в трезвый вечер.</p>';
$s .= '<p>Название держит образ: солнце в зените, полная ясность, середина дня, когда ещё весь вечер впереди. Отсюда знак-солнце, янтарные акценты и спокойная, чуть ироничная интонация.</p>';
$s .= '<div class="pos-quote">«Аперитив для тех, кто пьёт за компанию, а не за градус».</div>';
$s .= '<div class="tone"><span>иронично</span><span>по-взрослому</span><span>без пафоса</span><span>без нотаций</span></div>';
$s .= '</div><div class="defs">';
$defs = [
    ['Что это', '<b>Безалкогольный аперитив 0,0%</b>, 0,5 л. Горькая настойка на травах — без сахара и без компромисса во вкусе.'],
    ['Для кого', 'Гости баров и ресторанов 25–45 лет: те, кто не пьёт алкоголь — за рулём, на спорте или просто по выбору.'],
    ['Когда пьют', 'Перед ужином и вместо коктейля: <b>бокал, лёд, грейпфрут</b>. На домашних ужинах, в поездках и на встречах, где завтра — работа.'],
    ['Характер вкуса', 'Горький и травяной, сухой. Без сахара и без ощущения «пустоты», которое остаётся от сладких заменителей.'],
];
foreach ($defs as $d) {
    $s .= '<div class="row"><span class="k">' . $d[0] . '</span><div class="v">' . $d[1] . '</div></div>';
}
$s .= '</div></div>';
$s .= '<div class="sun-sig" style="color:#B4532A;opacity:.25">' . str_replace('width="34" height="34"', 'width="210" height="210"', $sunmark) . '</div>';
$s .= '</div>' . bot('03') . '</div>';
$slides['s03'] = $s;

/* ---------------- S04 LINEUP ---------------- */
$s = '<div class="slide">' . topbar('04') . '<div class="content">';
$s .= '<div class="kick">04 — Линейка вкусов</div>';
$s .= '<div class="s04-head"><h1 class="t">Три вкуса — одна горькая нота</h1><span class="mono" style="font-size:13px;letter-spacing:.12em;color:#6F6A56;padding-bottom:10px">0,0% · 0,5 Л · БЕЗ САХАРА</span></div>';
$s .= '<div class="s04-grid">';
$cols = [
    [$canCitrus, 'Цитрус', 'грейпфрут · розмарин', '32 ккал / 100 мл', '#E4552B', 'томатный'],
    [$canPine, 'Хвоя', 'можжевельник · сосновая шишка', '28 ккал / 100 мл', '#E8B24A', 'янтарный'],
    [$canWorm, 'Полынь', 'полынь · лайм', '24 ккал / 100 мл', '#16352B', 'лесной'],
];
foreach ($cols as $c) {
    $s .= '<div class="fcol" style="--fc:' . $c[4] . '"><div class="zoom82">' . $c[0] . '</div><h3>' . $c[1] . '</h3><div class="nt">' . $c[2] . '</div><div class="kcal">' . $c[3] . ' · цвет обода — ' . $c[5] . '</div><div class="bar"></div></div>';
}
$s .= '</div>';
$s .= '<p class="note" style="margin-top:20px;display:flex;justify-content:space-between"><span>Стартовая линейка: 3 SKU в банке 0,5 л · рекомендованная цена полки 189 ₽ · срок хранения 12 месяцев</span><span>КБЖУ указано на 100 мл готового напитка</span></p>';
$s .= '</div>' . bot('04') . '</div>';
$slides['s04'] = $s;

/* ---------------- S05 ANATOMY ---------------- */
$s = '<div class="slide">' . topbar('05') . '<div class="content">';
$s .= '<div class="kick">05 — Упаковка</div>';
$s .= '<h1 class="t">Анатомия банки: шесть решений</h1>';
$s .= '<div class="s05-grid"><div class="s05-can"><div class="zoom112">' . $canCitrus . '</div>';
// badges positioned over scaled can (can native 176x356 at zoom 1.12 => 197x399; left 180 top 24)
$s .= '<span class="badge r" style="left:100px;top:78px">01</span>';
$s .= '<span class="badge l" style="left:398px;top:66px">02</span>';
$s .= '<span class="badge r" style="left:100px;top:262px">03</span>';
$s .= '<span class="badge l" style="left:398px;top:212px">04</span>';
$s .= '<span class="badge r" style="left:100px;top:392px">05</span>';
$s .= '<span class="badge l" style="left:398px;top:398px">06</span>';
$s .= '<p class="note s05-note">Флаконная банка 0,5 л · матовая ламинация · шелкография в 4 краски</p>';
$s .= '</div><div class="anat">';
$ans = [
    ['01', 'Логотип-штамп «ПОЛДЕНЬ»', 'Georgia Bold, верхняя треть банки — читается с полки на уровне глаз, когда соседние банки перекрывают нижнюю часть.'],
    ['02', 'Клейм «0,0%»', 'Единственная плашка на банке. Янтарный круг сразу отвечает на главный вопрос покупателя, не заставляя искать мелкий шрифт.'],
    ['03', 'Название вкуса', 'Крупно, прописными, вторым по иерархии после бренда: «ЦИТРУС», «ХВОЯ», «ПОЛЫНЬ» считываются с двух метров.'],
    ['04', 'Ботаническая графика', 'Один штрих, одна краска: грейпфрут с розмарином, хвойная ветка, полынь с солнцем. Рисуется для каждого вкуса отдельно.'],
    ['05', 'Состав и КБЖУ', 'Мелкий блок без сокращений: состав, калорийность на 100 мл, объём, изготовитель. Проверено на читаемость при 6,5 pt.'],
    ['06', 'Цвет обода банки', 'Кодирует вкус в линейке: томат — цитрус, янтарь — хвоя, лесной зелёный — полынь. Помогает выставлять полку и не путать SKU.'],
];
foreach ($ans as $a) {
    $s .= '<div class="an"><i>' . $a[0] . '</i><div><b>' . $a[1] . '</b><p>' . $a[2] . '</p></div></div>';
}
$s .= '</div></div></div>' . bot('05') . '</div>';
$slides['s05'] = $s;

/* ---------------- S06 IDENTITY ---------------- */
$pat = '<svg width="100%" height="64" viewBox="0 0 700 64" preserveAspectRatio="none" style="display:block;background:#16352B">';
for ($i = 0; $i < 14; $i++) {
    $cx = 25 + $i * 50;
    $col = $i % 2 === 0 ? '#E8B24A' : '#E4552B';
    $pat .= '<g transform="translate(' . $cx . ',32)" stroke="' . $col . '" fill="none" stroke-width="1.6"><circle r="9" fill="' . $col . '" stroke="none"/><path d="M0 -15 v-6 M0 15 v6 M-15 0 h-6 M15 0 h6 M-11 -11 l-4 -4 M11 11 l4 4 M11 -11 l4 -4 M-11 11 l-4 4"/></g>';
}
$pat .= '</svg>';

$s = '<div class="slide" style="background:#F1E7D2">' . topbar('06') . '<div class="content">';
$s .= '<div class="kick">06 — Айдентика и носители</div>';
$s .= '<h1 class="t">Солнце, круг и немного иронии</h1>';
$s .= '<div class="s06-grid"><div>';
// palette
$s .= '<div class="pal">';
$pal = [['#16352B', 'Тис', '#16352B', '#F4EDDD'], ['#F4EDDD', 'Сливки', '#F4EDDD', '#16352B'], ['#E4552B', 'Томат', '#E4552B', '#F4EDDD'], ['#E8B24A', 'Янтарь', '#E8B24A', '#16352B'], ['#1B211D', 'Чернила', '#1B211D', '#F4EDDD']];
foreach ($pal as $p) {
    $s .= '<div><i style="background:' . $p[0] . ';display:flex;align-items:flex-end;padding:8px;font-family:var(--serif);font-size:13px;color:' . $p[3] . '">Аа</i><b>' . $p[1] . '</b><span>' . $p[2] . '</span></div>';
}
$s .= '</div>';
$s .= '<div class="type-row"><div class="type-big">Аа</div><div class="type-txt"><b>Georgia Bold + Segoe UI</b><p>Заголовки и логотип — Georgia Bold с плотным трекингом: засечки дают «взрослость» и характер. Текст — Segoe UI. Технические подписи — Consolas.</p></div></div>';
$s .= '<div class="pat">' . $pat . '</div>';
$s .= '<p class="note" style="margin-top:8px">Паттерн «солнце в зените» — для упаковки мультипаков, формы персонала и оформления бара</p>';
$s .= '</div><div class="arts">';
// coaster
$s .= '<div class="art"><div class="stage"><div class="coaster"><span style="color:#E8B24A">' . str_replace('width="34" height="34"', 'width="40" height="40"', $sunmark) . '</span><b>ПОЛДЕНЬ</b><span>0,0% · АПЕРИТИВ</span></div></div><div class="cap">Подставка под бокал · бары</div></div>';
// menu
$s .= '<div class="art"><div class="stage"><div class="mcard"><div class="h">ПОЛДЕНЬ<br>без алкоголя</div><div class="l"></div><div class="r"><span>Цитрус-тоник</span><em>390</em></div><div class="r"><span>Хвоя-коллинз</span><em>420</em></div><div class="r"><span>Полынь-шприц</span><em>450</em></div><div class="r"><span>Полдень со льдом</span><em>350</em></div><div class="l"></div><div style="font-family:var(--mono);font-size:6.8px;color:#6F6A56;letter-spacing:.06em">0,0% · БЕЗАЛКОГОЛЬНОЕ МЕНЮ</div></div></div><div class="cap">Карта безалкогольных коктейлей</div></div>';
// stickers
$s .= '<div class="art"><div class="stage"><div class="stickers"><div class="st" style="background:#E4552B;color:#F4EDDD">ПОЛДЕНЬ 0,0%</div><div class="st" style="background:#E8B24A;color:#16352B">ГОРЬКИЙ ХАРАКТЕР</div><div class="st" style="background:#16352B;color:#F4EDDD">ЯСНАЯ ГОЛОВА</div><div class="st" style="background:#F4EDDD;color:#16352B;border:1.5px solid #16352B">ПОЛДЕНЬ · ХВОЯ</div></div></div><div class="cap">Стикерпак · дегустации и HoReCa</div></div>';
// pack
$s .= '<div class="art"><div class="stage"><div class="pack"><i style="background:#F4EDDD"></i><i style="background:#1F4437"></i><i style="background:#E8B24A"></i></div></div><div class="cap">Мультипак 3 × 0,5 л · картон</div></div>';
$s .= '</div></div></div>' . bot('06') . '</div>';
$slides['s06'] = $s;

/* ---------------- S07 LAUNCH / SHELF ---------------- */
$shelf = '<div class="shelf"><div class="sh-cap"><span>Планограмма полки · премиальный ритейл</span><span>секция 0,5 л</span></div>';
$shelf .= '<div class="sh-tag" style="left:34px;top:58px">Блок «горький аперитив 0,0%»</div>';
$shelf .= '<div class="row" style="bottom:272px">';
$shelf .= '<div class="grp"><div class="flabel" style="position:absolute;bottom:114px;left:0;right:0">Цитрус</div><div class="mcan" style="--c:#F4EDDD;--tc:#16352B"><i>ПОЛДЕНЬ</i></div><div class="mcan" style="--c:#F4EDDD;--tc:#16352B"><i>ПОЛДЕНЬ</i></div><div class="mcan" style="--c:#F4EDDD;--tc:#16352B"><i>ПОЛДЕНЬ</i></div><div class="price">189 ₽</div></div>';
$shelf .= '<div class="grp"><div class="flabel" style="position:absolute;bottom:114px;left:0;right:0">Хвоя</div><div class="mcan" style="--c:#1F4437;--tc:#F4EDDD"><i>ПОЛДЕНЬ</i></div><div class="mcan" style="--c:#1F4437;--tc:#F4EDDD"><i>ПОЛДЕНЬ</i></div><div class="mcan" style="--c:#1F4437;--tc:#F4EDDD"><i>ПОЛДЕНЬ</i></div><div class="price">189 ₽</div></div>';
$shelf .= '<div class="grp"><div class="flabel" style="position:absolute;bottom:114px;left:0;right:0">Полынь</div><div class="mcan" style="--c:#E8B24A;--tc:#16352B"><i>ПОЛДЕНЬ</i></div><div class="mcan" style="--c:#E8B24A;--tc:#16352B"><i>ПОЛДЕНЬ</i></div><div class="mcan" style="--c:#E8B24A;--tc:#16352B"><i>ПОЛДЕНЬ</i></div><div class="price">189 ₽</div></div>';
$shelf .= '<div style="position:relative;height:102px;margin-left:auto;align-self:flex-end;width:104px"><div style="background:#F4EDDD;color:#16352B;border-radius:6px;padding:9px 10px;transform:rotate(-4deg);box-shadow:0 8px 12px -6px rgba(0,0,0,.4);font-size:10px;line-height:1.3"><b style="font-family:var(--serif);font-size:11.5px;letter-spacing:.06em">ПОЛДЕНЬ</b><br>0,0% · горький аперитив<br><span style="font-family:var(--mono);font-size:8.5px;color:#E4552B">новинка · 189 ₽</span></div><div style="position:absolute;left:50%;bottom:-13px;width:1px;height:13px;background:rgba(244,237,221,.5)"></div></div>';
$shelf .= '</div>';
$shelf .= '<div class="board" style="bottom:260px"></div>';
$shelf .= '<div class="sh-tag" style="left:34px;top:318px">Второй уровень — HoReCa-объём и мультипаки</div>';
$shelf .= '<div class="row" style="bottom:86px;align-items:flex-end">';
foreach (['#F4EDDD' => 2, '#1F4437' => 2, '#E8B24A' => 2] as $col => $cnt) {
    for ($k = 0; $k < $cnt; $k++) {
        $tc = $col === '#1F4437' ? '#F4EDDD' : '#16352B';
        $shelf .= '<div class="mcan" style="--c:' . $col . ';--tc:' . $tc . ';width:34px;height:86px;opacity:.92"><i style="font-size:8px">ПОЛДЕНЬ</i></div>';
    }
}
$shelf .= '<div style="flex:1"></div><div style="font-family:var(--mono);font-size:10px;letter-spacing:.08em;color:rgba(244,237,221,.65);text-align:right;line-height:1.7">3 SKU × 2 фейсинга<br>вторая полка — 0,64 м<br>мультипаки 3 × 0,5 л</div></div>';
$shelf .= '<div class="board" style="bottom:74px"></div>';
$shelf .= '<div class="base"><span>Полка «взрослых безалкогольных» · рядом с тониками и вермутами</span></div>';
$shelf .= '<div style="position:absolute;right:30px;top:58px;color:#E8B24A">' . str_replace('width="34" height="34"', 'width="46" height="46"', $sunmark) . '</div>';
$shelf .= '</div>';

$s = '<div class="slide">' . topbar('07') . '<div class="content">';
$s .= '<div class="kick">07 — Запуск</div>';
$s .= '<h1 class="t">От бара к полке: три фазы за 12 месяцев</h1>';
$s .= '<div class="s07-grid"><div>' . $shelf . '</div><div class="phases">';
$phs = [
    ['1', 'Апрель — июнь 2026', 'Пилот в барах', '40 точек в Екатеринбурге и Тюмени. Дегустации, карта безалкогольных коктейлей, обучение барменов подаче со льдом и грейпфрутом.', '40 точек · 180 000 банок'],
    ['2', 'III квартал 2026', 'Премиальный ритейл', '60 магазинов локальных сетей. Вторая полка у тоников и вермутов, промо-стенды в выходные дни.', '60 магазинов · 420 000 банок'],
    ['3', 'I квартал 2027', 'Федеральные сети', 'Листинг в трёх федеральных сетях через дистрибьютора. Мультипаки 3 × 0,5 л на полке и в онлайне.', '620 точек · выручка 1,6 млрд ₽'],
];
foreach ($phs as $p) {
    $s .= '<div class="ph"><div class="n">' . $p[0] . '</div><div><div class="when">' . $p[1] . '</div><b>' . $p[2] . '</b><p>' . $p[3] . '</p><span class="kpi">' . $p[4] . '</span></div></div>';
}
$s .= '</div></div></div>' . bot('07') . '</div>';
$slides['s07'] = $s;

/* ---------------- S08 ECONOMICS ---------------- */
$bar = '<svg width="740" height="78" viewBox="0 0 740 78">';
$segs = [[18, '#8A9A86', 'банка'], [19, '#5F7C6C', 'ингредиенты'], [12, '#3E6152', 'розлив'], [5, '#7B6A4E', 'печать'], [12, '#2A4A3E', 'логистика'], [46, '#E4552B', 'маржа']];
$cx = 0;
foreach ($segs as $sg) {
    $w = 740 * $sg[0] / 112;
    $bar .= '<rect x="' . round($cx, 1) . '" y="20" width="' . round($w - 2, 1) . '" height="40" rx="2" fill="' . $sg[1] . '"/>';
    $tx = $sg[1] === '#E4552B' ? '#16352B' : '#F4EDDD';
    if ($sg[0] >= 18) {
        $bar .= '<text x="' . round($cx + 11, 1) . '" y="45" font-family="Consolas" font-weight="700" font-size="13" fill="' . $tx . '">' . $sg[0] . ' ₽</text>';
    }
    $cx += $w;
}
$bar .= '<text x="0" y="12" font-family="Consolas" font-size="10.5" fill="rgba(244,237,221,.6)" letter-spacing="1">ОТПУСКНАЯ ЦЕНА 112 ₽ · СЕБЕСТОИМОСТЬ 66 ₽ · МАРЖА 46 ₽</text>';
$bar .= '</svg>';

$legend = '';
$legRows = [['#8A9A86', 'Жесть и печать банки', '18 ₽', '16%'], ['#5F7C6C', 'Ингредиенты и ботаника', '19 ₽', '17%'], ['#3E6152', 'Розлив и акцизная марка 0,0%', '12 ₽', '11%'], ['#7B6A4E', 'Этикетка и лакировка', '5 ₽', '4%'], ['#2A4A3E', 'Логистика до склада дистрибьютора', '12 ₽', '11%'], ['#E4552B', 'Маржинальная прибыль производителя', '46 ₽', '41%']];
foreach ($legRows as $i => $l) {
    $cls = $i === 5 ? ' style="color:#F4EDDD;font-weight:600"' : '';
    $legend .= '<div style="display:contents"><span' . $cls . '><span class="dot" style="background:' . $l[0] . '"></span>' . $l[1] . '</span><span class="v"' . $cls . '>' . $l[2] . '</span><span class="p"' . $cls . '>' . $l[3] . '</span></div>';
}

$q = [240, 480, 720, 960];
$ql = ['II кв. 26', 'III кв. 26', 'IV кв. 26', 'I кв. 27'];
$qch = '<svg width="520" height="150" viewBox="0 0 520 150">';
$qch .= '<text x="0" y="10" font-family="Consolas" font-size="10.5" fill="rgba(244,237,221,.6)" letter-spacing="1">SELL-OUT, ТЫС. БАНОК</text>';
foreach ($q as $i => $v) {
    $h = $v / 1000 * 96;
    $x = 14 + $i * 118;
    $qch .= '<rect x="' . $x . '" y="' . round(124 - $h, 1) . '" width="78" height="' . round($h, 1) . '" rx="3" fill="' . ($i === 3 ? '#E4552B' : '#E8B24A') . '"/>';
    $qch .= '<text x="' . ($x + 39) . '" y="' . round(124 - $h - 7, 1) . '" font-family="Consolas" font-weight="700" font-size="12" fill="#F4EDDD" text-anchor="middle">' . $v . '</text>';
    $qch .= '<text x="' . ($x + 39) . '" y="144" font-family="Consolas" font-size="10.5" fill="rgba(244,237,221,.6)" text-anchor="middle">' . $ql[$i] . '</text>';
}
$qch .= '<line x1="0" y1="124" x2="500" y2="124" stroke="rgba(244,237,221,.3)"/></svg>';

$kpis = [
    ['Sell-out за 12 месяцев', '2,4', 'млн банок', 'план продаж через все каналы'],
    ['Точки размещения', '1 800', '', 'бары, рестораны и магазины к концу 2027'],
    ['Повторные покупки', '28%', '', 'замер по картам лояльности сетей, 6 месяцев'],
    ['ROMI запуска', '210%', '', 'возврат на маркетинговый бюджет первых 12 месяцев'],
];
$kpiHtml = '';
foreach ($kpis as $k) {
    $kpiHtml .= '<div class="kpi"><span>' . $k[0] . '</span><b>' . $k[1] . ($k[2] ? '<em>' . $k[2] . '</em>' : '') . '</b></div>';
}

$s = '<div class="slide dark">' . topbar('08') . '<div class="content">';
$s .= '<div class="kick">08 — Экономика и план запуска</div>';
$s .= '<h1 class="t">Экономика банки и план на 12 месяцев</h1>';
$s .= '<div class="s08-grid"><div class="s08-left">';
$s .= '<div class="cap"><b>Из чего складывается банка</b><span class="note">на 1 банку 0,5 л · цены без НДС</span></div>';
$s .= $bar;
$s .= '<div class="legend">' . $legend . '</div>';
$s .= '<div class="marg"><b>41%</b><span>маржа производителя с банки —<br>46 ₽ с каждой проданной единицы</span><b style="font-size:34px;color:#F4EDDD">2 400 000</b><span>банок в плане первого года —<br>это 110 млн ₽ маржи до маркетинга</span></div>';
$s .= '</div><div><div class="kpis">' . $kpiHtml . '</div><div class="qchart">' . $qch . '</div></div></div>';
$s .= '<div class="contact"><b>ПОЛДЕНЬ · отдел запуска</b><span><small>E-mail</small>brand@polden-drinks.ru</span><span><small>Телефон</small>+7 343 385-14-20</span><span><small>Город</small>Екатеринбург, ул. Малышева, 51</span></div>';
$s .= '</div>' . bot('08') . '</div>';
$slides['s08'] = $s;

// ===================== S09 — Полка и позиционирование =====================
$pmx = fn(float $p): float => round(70 + ($p - 90) / 170 * 700, 1);
$pmy = fn(float $t): float => round(450 - $t * 410, 1);
$map = '';
foreach ([120, 150, 180, 210, 240] as $pr) {
    $map .= '<line x1="' . $pmx($pr) . '" y1="40" x2="' . $pmx($pr) . '" y2="450" stroke="#16352B" stroke-width=".8" stroke-dasharray="2 4" opacity=".14"/>';
}
foreach ([.25, .5, .75] as $tt) {
    $map .= '<line x1="70" y1="' . $pmy($tt) . '" x2="770" y2="' . $pmy($tt) . '" stroke="#16352B" stroke-width=".8" stroke-dasharray="2 4" opacity=".14"/>';
}
$map .= '<line x1="70" y1="450" x2="790" y2="450" stroke="#16352B" stroke-width="1.3"/>';
$map .= '<line x1="70" y1="40" x2="70" y2="450" stroke="#16352B" stroke-width="1.3"/>';
foreach ([90, 120, 150, 180, 210, 240, 260] as $pr) {
    $map .= '<text x="' . $pmx($pr) . '" y="470" text-anchor="middle" font-family="Consolas,monospace" font-size="10.5" fill="#6F6A56">' . $pr . '</text>';
}
$map .= '<text x="' . $pmx(189) . '" y="470" text-anchor="middle" font-family="Consolas,monospace" font-weight="700" font-size="11" fill="#E4552B">189 ₽</text>';
$map .= '<text x="420" y="498" text-anchor="middle" font-family="Consolas,monospace" font-size="11" letter-spacing="2" fill="#6F6A56">ЦЕНА НА ПОЛКЕ, ₽ →</text>';
$map .= '<text transform="rotate(-90 18 245)" x="18" y="245" text-anchor="middle" font-family="Consolas,monospace" font-size="11" letter-spacing="2" fill="#6F6A56">ГОРЕЧЬ И ВЗРОСЛЫЙ ВКУС →</text>';
$clusters = [
    [114, .145, 74, 46, [[98, .10], [112, .16], [124, .12], [105, .24], [132, .20], [118, .07]]],
    [172, .32, 60, 34, [[165, .30], [178, .36], [156, .26], [188, .30]]],
    [159, .51, 62, 34, [[148, .50], [160, .56], [156, .46], [172, .52]]],
    [226, .60, 66, 38, [[212, .56], [226, .62], [238, .58], [220, .66], [232, .52]]],
    [233, .80, 60, 34, [[222, .80], [236, .84], [230, .76], [242, .82]]],
];
foreach ($clusters as $cl) {
    $map .= '<ellipse cx="' . $pmx($cl[0]) . '" cy="' . $pmy($cl[1]) . '" rx="' . $cl[2] . '" ry="' . $cl[3] . '" fill="rgba(22,53,43,.06)"/>';
    foreach ($cl[4] as $dp) {
        $map .= '<circle cx="' . $pmx($dp[0]) . '" cy="' . $pmy($dp[1]) . '" r="5.5" fill="#16352B" opacity=".8"/>';
    }
}
$map .= '<text x="' . $pmx(114) . '" y="333" text-anchor="middle" font-family="Consolas,monospace" font-size="10" letter-spacing=".6" fill="#3B463E">ЛИМОНАДЫ И СОДОВЫЕ · 80–130 ₽</text>';
$map .= '<text x="' . $pmx(172) . '" y="362" text-anchor="middle" font-family="Consolas,monospace" font-size="10" letter-spacing=".6" fill="#3B463E">КОМБУЧА · 150–190 ₽</text>';
$map .= '<text x="' . $pmx(158) . '" y="286" text-anchor="middle" font-family="Consolas,monospace" font-size="10" letter-spacing=".6" fill="#3B463E">ЛОКАЛЬНЫЕ ТОНИКИ · 140–175 ₽</text>';
$map .= '<text x="' . $pmx(228) . '" y="262" text-anchor="middle" font-family="Consolas,monospace" font-size="10" letter-spacing=".6" fill="#3B463E">ИМПОРТНЫЕ ТОНИКИ · 200–260 ₽</text>';
$map .= '<text x="' . $pmx(232) . '" y="166" text-anchor="middle" font-family="Consolas,monospace" font-size="10" letter-spacing=".6" fill="#3B463E">Б/А АПЕРОЛИ · 210–250 ₽</text>';
// свободная ниша
$map .= '<ellipse cx="470" cy="150" rx="122" ry="88" fill="rgba(232,178,74,.20)" stroke="#E8B24A" stroke-width="1.5" stroke-dasharray="5 4"/>';
// маркер ПОЛДЕНЬ
$sx0 = $pmx(189); $sy0 = $pmy(.72);
for ($k = 0; $k < 8; $k++) {
    $a = deg2rad($k * 45);
    $map .= '<line x1="' . round($sx0 + cos($a) * 21, 1) . '" y1="' . round($sy0 + sin($a) * 21, 1) . '" x2="' . round($sx0 + cos($a) * 30, 1) . '" y2="' . round($sy0 + sin($a) * 30, 1) . '" stroke="#E4552B" stroke-width="3.2" stroke-linecap="round"/>';
}
$map .= '<circle cx="' . $sx0 . '" cy="' . $sy0 . '" r="15" fill="#E4552B"/>';
$map .= '<text x="' . $sx0 . '" y="97" text-anchor="middle" font-family="Georgia,serif" font-weight="700" font-size="22" letter-spacing="1" fill="#16352B">ПОЛДЕНЬ</text>';
$map .= '<text x="' . $sx0 . '" y="114" text-anchor="middle" font-family="Consolas,monospace" font-weight="700" font-size="11.5" fill="#E4552B">189 ₽ · 0,5 л · 0,0%</text>';
$mapSvg = '<svg viewBox="0 0 820 505" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:block;width:100%;height:auto">' . $map . '</svg>';

$s = '<div class="slide">' . topbar('09') . '<div class="content">';
$s .= '<div class="kick">09 — Приложение A · Полка и позиционирование</div>';
$s .= '<h1 class="t">Позиционирование: горький аперитив за 189 ₽</h1>';
$s .= '<div class="s09-grid"><div>';
$s .= '<div class="s09-cap"><b>Карта категории: цена × вкус</b><span class="note">точки — конкуренты, солнце — ПОЛДЕНЬ</span></div>';
$s .= $mapSvg;
$s .= '</div><div>';
$s .= '<div class="s09-cap"><b>Что это значит для запуска</b><span class="note">три вывода</span></div>';
$s .= '<div class="ins"><span class="tag">01 · Ценовой коридор</span><b>Гэп на 160–230 ₽</b><p>Между лимонадами за 110 ₽ и импортными тониками за 240 ₽ нет горького аперитива в жестяной банке 0,5 л. Цена 189 ₽ — выше содовых, ниже импорта, с понятной маржой 41%.</p></div>';
$s .= '<div class="ins"><span class="tag">02 · Вкус</span><b>Все конкуренты до 200 ₽ — сладкие</b><p>В коридоре до 200 ₽ полка занята цитрусами и фруктовыми лимонадами. Горькая ботаника — хвоя, полынь, розмарин — встречается только у импортных тоников по 240 ₽ и выше.</p></div>';
$s .= '<div class="ins"><span class="tag">03 · Причина покупки</span><b>0,0% — это повод, а не компромисс</b><p>В опросе аудитории 25–40 лет (n = 1 200) 54% выбирают безалкогольный аперитив «за компанию»: им нужен взрослый вкус и заметная маркировка 0,0% на полке.</p></div>';
$s .= '<div class="s09-stats">'
    . '<div><b>0 SKU</b><span>горький аперитив в банке в коридоре 160–230 ₽</span></div>'
    . '<div><b>189 ₽</b><span>цена полки ПОЛДЕНЬ за банку 0,5 л</span></div>'
    . '<div><b>32 млн ₽</b><span>маржа категории в коридоре до 230 ₽ за год</span></div>'
    . '</div>';
$s .= '</div></div>';
$s .= '</div>' . bot('09') . '</div>';
$slides['s09'] = $s;

// ===================== S10 — Производство и печать упаковки =====================
$lbl = '';
$lbl .= '<rect x="40" y="70" width="820" height="300" fill="#F4EDDD" stroke="#16352B" stroke-width="1.4"/>';
// фоновая сетка в технических панелях
foreach ([[280, 170], [450, 240], [690, 170]] as $tp) {
    $lbl .= '<rect x="' . $tp[0] . '" y="70" width="' . $tp[1] . '" height="300" fill="rgba(22,53,43,.035)"/>';
    $lbl .= '<rect x="' . $tp[0] . '" y="70" width="' . $tp[1] . '" height="300" fill="none" stroke="rgba(22,53,43,.14)" stroke-width=".8"/>';
}
// панель 1 — фронт
$sunSmall = '<circle cx="78" cy="98" r="6.5" fill="#E4552B"/>';
for ($k = 0; $k < 8; $k++) {
    $a = deg2rad($k * 45);
    $sunSmall .= '<line x1="' . round(78 + cos($a) * 10, 1) . '" y1="' . round(98 + sin($a) * 10, 1) . '" x2="' . round(78 + cos($a) * 14, 1) . '" y2="' . round(98 + sin($a) * 14, 1) . '" stroke="#E4552B" stroke-width="2" stroke-linecap="round"/>';
}
$lbl .= $sunSmall;
$lbl .= '<text x="96" y="103.5" font-family="Georgia,serif" font-weight="700" font-size="15.5" letter-spacing="2" fill="#16352B">ПОЛДЕНЬ</text>';
$lbl .= '<rect x="226" y="86" width="42" height="17" rx="8.5" fill="#E4552B"/><text x="247" y="98" text-anchor="middle" font-family="Consolas,monospace" font-weight="700" font-size="8.5" fill="#F4EDDD">0,0%</text>';
$lbl .= '<text x="160" y="170" text-anchor="middle" font-family="Georgia,serif" font-weight="700" font-size="38" letter-spacing="1.5" fill="#16352B">ЦИТРУС</text>';
$lbl .= '<text x="160" y="189" text-anchor="middle" font-family="Segoe UI,Arial,sans-serif" font-weight="600" font-size="8" letter-spacing="1.8" fill="#16352B">ГРЕЙПФРУТ · РОЗМАРИН</text>';
$lbl .= '<g transform="translate(92,203) scale(1.3)">' . str_replace('currentColor', '#E4552B', $artCitrus) . '</g>';
$lbl .= '<line x1="56" y1="320" x2="264" y2="320" stroke="#16352B" stroke-width=".8" opacity=".45"/>';
$lbl .= '<text x="160" y="336" text-anchor="middle" font-family="Segoe UI,Arial,sans-serif" font-weight="600" font-size="7.5" letter-spacing="1.4" fill="#16352B">АПЕРИТИВ БЕЗАЛКОГОЛЬНЫЙ</text>';
$lbl .= '<text x="160" y="349" text-anchor="middle" font-family="Consolas,monospace" font-size="8" fill="#16352B">0,5 л · 32 ккал · 0,0% алкоголя</text>';
// панель 2 — бок 1 (текст-рыба)
foreach ([[300, 92, 110, 9], [300, 110, 126, 7], [300, 126, 84, 9], [300, 148, 122, 7], [300, 162, 96, 7], [300, 186, 126, 9], [300, 204, 70, 9], [300, 228, 116, 7], [300, 242, 94, 7]] as $bar) {
    $lbl .= '<rect x="' . $bar[0] . '" y="' . $bar[1] . '" width="' . $bar[2] . '" height="' . $bar[3] . '" rx="2.5" fill="rgba(22,53,43,.15)"/>';
}
$lbl .= '<text x="365" y="340" text-anchor="middle" font-family="Consolas,monospace" font-size="7.5" letter-spacing="1" fill="rgba(22,53,43,.4)">БОК 1 · 45 мм</text>';
// панель 3 — оборот
$lbl .= '<text x="570" y="93" text-anchor="middle" font-family="Segoe UI,Arial,sans-serif" font-weight="600" font-size="7.5" letter-spacing="1.2" fill="#16352B">ПИЩЕВАЯ ЦЕННОСТЬ В 100 МЛ</text>';
$lbl .= '<line x1="466" y1="100" x2="674" y2="100" stroke="#16352B" stroke-width=".8"/>';
$nut = [['Энергетическая ценность', '32 ккал'], ['Углеводы', '4,2 г'], ['Белки', '0 г'], ['Жиры', '0 г']];
foreach ($nut as $i => $nr) {
    $ny = 114 + $i * 13;
    $lbl .= '<text x="466" y="' . $ny . '" font-family="Segoe UI,Arial,sans-serif" font-size="7.5" fill="#16352B">' . $nr[0] . '</text>';
    $lbl .= '<text x="674" y="' . $ny . '" text-anchor="end" font-family="Consolas,monospace" font-size="8" fill="#16352B">' . $nr[1] . '</text>';
}
$lbl .= '<line x1="466" y1="164" x2="674" y2="164" stroke="rgba(22,53,43,.35)" stroke-width=".7"/>';
$lbl .= '<text x="466" y="178" font-family="Segoe UI,Arial,sans-serif" font-size="7" fill="#16352B">Состав: вода, сок грейпфрута, экстракт розмарина,</text>';
$lbl .= '<text x="466" y="190" font-family="Segoe UI,Arial,sans-serif" font-size="7" fill="#16352B">лимонная кислота, витамин C, подсластитель стевия.</text>';
$lbl .= '<text x="466" y="207" font-family="Segoe UI,Arial,sans-serif" font-size="7" fill="#16352B">Хранить при +2…+6 °C. Изготовитель: ООО «Полдень»,</text>';
$lbl .= '<text x="466" y="219" font-family="Segoe UI,Arial,sans-serif" font-size="7" fill="#16352B">Екатеринбург, ул. Малышева, 51 · brand@polden-drinks.ru</text>';
// штрихкод
$bars = [2, 1, 1, 2, 2, 1, 3, 1, 1, 2, 1, 2, 2, 1, 1, 3, 1, 1, 2, 2, 1, 2, 1, 3, 1, 1, 2, 1, 1, 2, 2, 1, 3, 1, 2, 1, 1, 2];
$bx = 466; $bi = 0;
$lbl .= '<rect x="464" y="232" width="97" height="50" fill="#F9F4E8"/>';
foreach ($bars as $w) {
    $bw = $w * 1.55;
    if ($bi % 2 === 0) {
        $lbl .= '<rect x="' . round($bx, 1) . '" y="236" width="' . round($bw, 1) . '" height="42" fill="#16352B"/>';
    }
    $bx += $bw; $bi++;
}
$lbl .= '<text x="512" y="290" text-anchor="middle" font-family="Consolas,monospace" font-size="8.5" letter-spacing="1" fill="#16352B">4 620123 456789</text>';
// DataMatrix (Честный знак)
$lbl .= '<rect x="596" y="232" width="50" height="50" fill="#F9F4E8"/>';
for ($r3 = 0; $r3 < 8; $r3++) {
    for ($c3 = 0; $c3 < 8; $c3++) {
        $on = ($c3 === 0) || ($r3 === 7) || ($r3 === 0 && $c3 % 2 === 0) || ($c3 === 7 && $r3 % 2 === 1) || (($r3 * 7 + $c3 * 13 + $r3 * $c3 * 3) % 5 < 2);
        if ($on) {
            $lbl .= '<rect x="' . round(600 + $c3 * 5.25, 1) . '" y="' . round(236 + $r3 * 5.25, 1) . '" width="4.3" height="4.3" fill="#16352B"/>';
        }
    }
}
$lbl .= '<text x="621" y="294" text-anchor="middle" font-family="Consolas,monospace" font-size="6.5" letter-spacing=".4" fill="#16352B">ЧЕСТНЫЙ ЗНАК</text>';
// EAC
$lbl .= '<rect x="656" y="240" width="24" height="24" fill="none" stroke="#16352B" stroke-width="1.4"/><text x="668" y="256" text-anchor="middle" font-family="Segoe UI,Arial,sans-serif" font-weight="700" font-size="8.5" fill="#16352B">EAC</text>';
$lbl .= '<text x="570" y="314" text-anchor="middle" font-family="Consolas,monospace" font-size="7" letter-spacing=".4" fill="#16352B">ТУ 11.07.19-001-12345678-2025</text>';
$lbl .= '<text x="570" y="328" text-anchor="middle" font-family="Consolas,monospace" font-size="7" letter-spacing=".4" fill="#3B463E">СРОК ГОДНОСТИ 12 МЕСЯЦЕВ · ОБЪЁМ 0,5 Л</text>';
// панель 4 — бок 2
$lbl .= '<text x="775" y="88" text-anchor="middle" font-family="Consolas,monospace" font-weight="700" font-size="12" letter-spacing="1.5" fill="#E4552B">0,5 Л · 0,0%</text>';
$lbl .= '<text transform="rotate(-90 775 206)" x="775" y="206" text-anchor="middle" font-family="Georgia,serif" font-style="italic" font-weight="700" font-size="13" fill="#16352B">горький характер · ясная голова</text>';
$sun2 = '<circle cx="775" cy="340" r="8" fill="#16352B"/>';
for ($k = 0; $k < 8; $k++) {
    $a = deg2rad($k * 45);
    $sun2 .= '<line x1="' . round(775 + cos($a) * 13, 1) . '" y1="' . round(340 + sin($a) * 13, 1) . '" x2="' . round(775 + cos($a) * 19, 1) . '" y2="' . round(340 + sin($a) * 19, 1) . '" stroke="#16352B" stroke-width="2.4" stroke-linecap="round"/>';
}
$lbl .= $sun2;
// фальцы и техбиги
foreach ([280, 450, 690] as $fx) {
    $lbl .= '<line x1="' . $fx . '" y1="70" x2="' . $fx . '" y2="370" stroke="rgba(22,53,43,.5)" stroke-width=".9" stroke-dasharray="4 3"/>';
    $lbl .= '<line x1="' . $fx . '" y1="62" x2="' . $fx . '" y2="70" stroke="#E4552B" stroke-width="1"/>';
    $lbl .= '<line x1="' . $fx . '" y1="370" x2="' . $fx . '" y2="378" stroke="#E4552B" stroke-width="1"/>';
}
// приводочные кресты
foreach ([[40, 70, -1, -1], [860, 70, 1, -1], [40, 370, -1, 1], [860, 370, 1, 1]] as $cn) {
    $lbl .= '<line x1="' . ($cn[0] + $cn[2] * 5) . '" y1="' . $cn[1] . '" x2="' . ($cn[0] + $cn[2] * 13) . '" y2="' . $cn[1] . '" stroke="#E4552B" stroke-width="1"/>';
    $lbl .= '<line x1="' . $cn[0] . '" y1="' . ($cn[1] + $cn[3] * 5) . '" x2="' . $cn[0] . '" y2="' . ($cn[1] + $cn[3] * 13) . '" stroke="#E4552B" stroke-width="1"/>';
}
// размеры
$lbl .= '<line x1="40" y1="40" x2="860" y2="40" stroke="#6F6A56" stroke-width="1"/><line x1="40" y1="34" x2="40" y2="46" stroke="#6F6A56" stroke-width="1"/><line x1="860" y1="34" x2="860" y2="46" stroke="#6F6A56" stroke-width="1"/>';
$lbl .= '<text x="450" y="31" text-anchor="middle" font-family="Consolas,monospace" font-size="10" letter-spacing=".8" fill="#6F6A56">207 мм · развёртка банки 0,5 л · алюминий d 66 × h 168 мм</text>';
$lbl .= '<text x="160" y="58" text-anchor="middle" font-family="Consolas,monospace" font-size="8.5" fill="#6F6A56">58 мм</text><text x="365" y="58" text-anchor="middle" font-family="Consolas,monospace" font-size="8.5" fill="#6F6A56">45 мм</text><text x="570" y="58" text-anchor="middle" font-family="Consolas,monospace" font-size="8.5" fill="#6F6A56">58 мм</text><text x="775" y="58" text-anchor="middle" font-family="Consolas,monospace" font-size="8.5" fill="#6F6A56">45 мм</text>';
$lbl .= '<line x1="24" y1="70" x2="24" y2="370" stroke="#6F6A56" stroke-width="1"/><line x1="18" y1="70" x2="30" y2="70" stroke="#6F6A56" stroke-width="1"/><line x1="18" y1="370" x2="30" y2="370" stroke="#6F6A56" stroke-width="1"/>';
$lbl .= '<text transform="rotate(-90 14 220)" x="14" y="220" text-anchor="middle" font-family="Consolas,monospace" font-size="10" fill="#6F6A56">168 мм</text>';
// подписи панелей
$pnames = [[160, 'ФРОНТ · 58 мм'], [365, 'БОК · 45 мм'], [570, 'ОБОРОТ · 58 мм'], [775, 'БОК · 45 мм']];
foreach ($pnames as $pn) {
    $lbl .= '<text x="' . $pn[0] . '" y="392" text-anchor="middle" font-family="Consolas,monospace" font-size="9.5" letter-spacing="1.2" fill="#6F6A56">' . $pn[1] . '</text>';
}
$lblSvg = '<svg viewBox="0 0 900 402" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:block;width:100%;height:auto">' . $lbl . '</svg>';

$specRows = [
    ['Банка', 'алюминий 0,5 л · d 66 × h 168 мм'],
    ['Печать', 'офсет, 6 красок + матовый лак'],
    ['Pantone', '<i class="sw" style="background:#1F4437"></i>5535 C Хвоя · <i class="sw" style="background:#E4552B"></i>1585 C Томат · <i class="sw" style="background:#E8B24A"></i>141 C Янтарь · <i class="sw" style="background:#F4EDDD"></i>7527 C Сливки'],
    ['Тираж', '120 000 шт на SKU · 360 000 банок на линейку'],
    ['Срок', '25 рабочих дней от предпечати до склада'],
    ['Маркировка', 'Честный знак (DataMatrix), EAC, ТУ 11.07.19-001'],
];
$specHtml = '<table class="sp-tbl">';
foreach ($specRows as $sr) {
    $specHtml .= '<tr><td>' . $sr[0] . '</td><td>' . $sr[1] . '</td></tr>';
}
$specHtml .= '</table>';
$chkItems = [
    'Цветопроба согласована по трём SKU',
    'Штрихкод EAN-13 и DataMatrix считываются сканером',
    'КБЖУ подтверждены протоколом лаборатории № 214',
    'ТУ и декларация соответствия зарегистрированы',
    'Тест-розлив 12 000 банок на линии № 2 прошёл без замечаний',
];
$chkHtml = '<div class="chk"><b>Чек-лист перед запуском тиража</b>';
foreach ($chkItems as $ci) {
    $chkHtml .= '<div><i>✓</i><span>' . $ci . '</span></div>';
}
$chkHtml .= '</div>';

$s = '<div class="slide">' . topbar('10') . '<div class="content">';
$s .= '<div class="kick">10 — Приложение B · Производство и печать упаковки</div>';
$s .= '<h1 class="t">Упаковка в производство: развёртка и тираж</h1>';
$s .= '<div class="s10-grid"><div>';
$s .= '<div class="s10-cap"><b>Развёртка банки 0,5 л · вкус «Цитрус»</b><span class="note">макет 1:1 · 207 × 168 мм</span></div>';
$s .= $lblSvg;
$s .= '<div class="note" style="margin-top:8px">Фальцы и приводочные кресты — технологические метки типографии; на полке остаются только четыре печатные панели.</div>';
$s .= '</div><div>';
$s .= '<div class="s10-cap"><b>Спецификация упаковки</b><span class="note">тираж весна 2026</span></div>';
$s .= $specHtml;
$s .= $chkHtml;
$s .= '</div></div>';
$s .= '</div>' . bot('10') . '</div>';
$slides['s10'] = $s;

// ===================== S11 — Коммуникации и медиа-микс =====================
$budget = [
    ['HoReCa и дегустации', 11.0, 31, '#16352B'],
    ['Digital и соцсети', 9.2, 26, '#E4552B'],
    ['Ритейл-промо', 7.8, 22, '#E8B24A'],
    ['Контент и продакшн', 4.6, 13, '#6F6A56'],
    ['События и фестивали', 2.9, 8, '#C8A98A'],
];
$circ = 2 * M_PI * 104;
$off = 0;
$donut = '';
foreach ($budget as $b) {
    $len = $b[1] / 35.5 * $circ - 4;
    $donut .= '<circle cx="150" cy="150" r="104" fill="none" stroke="' . $b[3] . '" stroke-width="42" stroke-dasharray="' . round($len, 1) . ' ' . round($circ, 1) . '" stroke-dashoffset="' . round(-$off, 1) . '" transform="rotate(-90 150 150)"/>';
    $off += $b[1] / 35.5 * $circ;
}
$donut .= '<text x="150" y="146" text-anchor="middle" font-family="Georgia,serif" font-weight="700" font-size="33" fill="#16352B">35,5</text>';
$donut .= '<text x="150" y="167" text-anchor="middle" font-family="Consolas,monospace" font-size="10" letter-spacing="1.2" fill="#6F6A56">МЛН ₽ · 12 МЕС.</text>';
$donut .= '<text x="150" y="183" text-anchor="middle" font-family="Consolas,monospace" font-size="8.5" letter-spacing="1.2" fill="#6F6A56">МЕДИА-БЮДЖЕТ</text>';
$donutSvg = '<svg viewBox="0 0 300 300" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:block;width:292px;height:292px;margin:4px auto 0">' . $donut . '</svg>';
$blg = '';
foreach ($budget as $b) {
    $blg .= '<div class="r"><i style="background:' . $b[3] . '"></i><b>' . $b[0] . '</b><span class="v">' . number_format($b[1], 1, ',', ' ') . ' млн ₽</span><span class="p">' . $b[2] . '%</span></div>';
}
$funnel = [
    ['Охват', '4,2 млн', 'контактов в 6 городах', '100%', '#16352B'],
    ['Взаимодействие', '1,1 млн', 'сайт, соцсети, шелфтокеры', '74%', '#2F5A4B'],
    ['Дегустация', '260 тыс.', 'HoReCa и промо-точки', '54%', '#E4552B'],
    ['Первая покупка', '190 тыс.', 'покупателей за 12 месяцев', '44%', '#E8B24A'],
    ['Повторная покупка', '53 тыс.', 'возврат за второй банкой', '24%', '#6F6A56'],
];
$conv = ['↓ 26% — переходят к взаимодействию', '↓ 24% — доходят до дегустации', '↓ 73% — покупают после пробы', '↓ 28% — возвращаются за второй банкой'];
$funHtml = '';
foreach ($funnel as $fi => $f) {
    $funHtml .= '<div class="fr"><span>' . $f[0] . '</span><div class="ft"><i style="width:' . $f[3] . ';background:' . $f[4] . '"></i></div><b>' . $f[1] . '<em>' . $f[2] . '</em></b></div>';
    if ($fi < 4) {
        $funHtml .= '<div class="fc">' . $conv[$fi] . '</div>';
    }
}

$s = '<div class="slide">' . topbar('11') . '<div class="content">';
$s .= '<div class="kick">11 — Приложение C · Коммуникации и медиа-микс</div>';
$s .= '<h1 class="t">Медиа-микс запуска: 35,5 млн ₽ на 12 месяцев</h1>';
$s .= '<div class="s11-grid"><div><div class="card">';
$s .= '<h4>Медиа-бюджет по каналам</h4><div class="src">35,5 млн ₽ · 32% от 110 млн ₽ маржи первого года</div>';
$s .= $donutSvg;
$s .= '<div class="blg">' . $blg . '</div>';
$s .= '</div><div class="note" style="margin-top:10px">Остальные активности на полке — промо-выкладка и дегустации в сетях — финансируют дистрибьюторы в рамках листинга.</div></div>';
$s .= '<div><div class="card">';
$s .= '<h4>Воронка запуска: от охвата до повторной покупки</h4><div class="src">12 месяцев · все каналы, скоринг по картам лояльности и промо-кодам</div>';
$s .= '<div class="fun">' . $funHtml . '</div>';
$s .= '</div><div class="s11-kpi">'
    . '<div><b>210%</b><span>ROMI запуска: каждый рубль медиа возвращает 2,10 ₽ маржи</span></div>'
    . '<div><b>186 ₽</b><span>CAC — стоимость привлечения платящего покупателя</span></div>'
    . '<div><b>1 360 ₽</b><span>LTV постоянного клиента за год — 7,3 × CAC</span></div>'
    . '</div></div></div>';
$s .= '</div>' . bot('11') . '</div>';
$slides['s11'] = $s;

// ===================== S12 — Дорожная карта запуска =====================
$months = ['ноя 25', 'дек 25', 'янв 26', 'фев 26', 'мар 26', 'апр 26', 'май 26', 'июн 26', 'июл 26', 'авг 26', 'сен 26', 'окт 26', 'ноя 26', 'дек 26', 'янв 27', 'фев 27'];
$tasks = [
    ['R&D и рецептуры', '3 рецептуры · 14 итераций', 1, 4, '#6F6A56', '#F4EDDD', 'R&D · 3 рецептуры'],
    ['Айдентика и упаковка', 'знак, 3 SKU, брендбук', 2, 4, '#16352B', '#F4EDDD', 'Айдентика · 3 SKU'],
    ['Маркировка и документы', 'ТУ, декларация, Честный знак', 4, 3, '#6F6A56', '#F4EDDD', 'ТУ · Честный знак'],
    ['Предпечать и тираж', '15 марта · 360 000 банок', 5, 2, '#6F6A56', '#F4EDDD', 'Тираж 360 тыс.'],
    ['HoReCa-пилот', '40 точек · 180 тыс. банок', 6, 3, '#E4552B', '#F4EDDD', 'HoReCa · 40 точек'],
    ['Ритейл-листинг', '60 магазинов · 420 тыс. банок', 7, 3, '#E4552B', '#F4EDDD', 'Ритейл · 60 магазинов'],
    ['Медиа-кампания', 'дегустации · digital · промо', 8, 5, '#16352B', '#F4EDDD', 'Медиа · digital и промо'],
    ['Федеральные сети', '620 точек · 1,6 млрд ₽', 11, 4, '#E4552B', '#F4EDDD', '620 точек'],
];
$gt = '<div class="gt"><div class="hd l" style="grid-row:1;grid-column:1">Этап</div>';
foreach ($months as $i => $m) {
    $gt .= '<div class="hd" style="grid-row:1;grid-column:' . ($i + 2) . '">' . $m . '</div>';
}
foreach ($tasks as $ri => $t) {
    $row = $ri + 2;
    $gt .= '<div class="rl" style="grid-row:' . $row . ';grid-column:1">' . $t[0] . '<small>' . $t[1] . '</small></div>';
    for ($c = 1; $c <= 16; $c++) {
        $gt .= '<div class="cell" style="grid-row:' . $row . ';grid-column:' . ($c + 1) . '"></div>';
    }
    $gt .= '<div class="bar" style="grid-row:' . $row . ';grid-column:' . ($t[2] + 1) . ' / span ' . $t[3] . ';background:' . $t[4] . ';color:' . $t[5] . '">' . $t[6] . '</div>';
}
$gt .= '</div>';

$s = '<div class="slide">' . topbar('12') . '<div class="content">';
$s .= '<div class="kick">12 — Приложение D · Дорожная карта запуска</div>';
$s .= '<h1 class="t">Дорожная карта: от рецептуры до полки</h1>';
$s .= $gt;
$s .= '<div class="gt-ms">'
    . '<div><i></i><b>15 марта 2026</b><span>тираж готов и передан на линию розлива</span></div>'
    . '<div><i></i><b>1 апреля 2026</b><span>старт HoReCa-пилота в 40 точках</span></div>'
    . '<div><i></i><b>1 июля 2026</b><span>выход в 60 магазинов ритейла</span></div>'
    . '<div><i></i><b>ноябрь 2026</b><span>федеральный листинг, 620 точек</span></div>'
    . '</div>';
$s .= '<div class="s12-foot">'
    . '<div><b>16 месяцев</b><span>от старта R&D до федеральной полки</span></div>'
    . '<div><b>360 000 банок</b><span>первый тираж трёх вкусов</span></div>'
    . '<div><b>1,6 млрд ₽</b><span>выручка федерального этапа, I кв. 2027</span></div>'
    . '</div>';
$s .= '</div>' . bot('12') . '</div>';
$slides['s12'] = $s;

// ===================== S13 — Брендбук: знак и типографика =====================
function sunBig(string $style = ''): string {
    return '<svg width="50" height="50" viewBox="0 0 34 34" fill="none" style="' . $style . '"><circle cx="17" cy="17" r="8" fill="currentColor"/><g stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M17 2v4M17 28v4M2 17h4M28 17h4M6.4 6.4l2.8 2.8M24.8 24.8l2.8 2.8M27.6 6.4l-2.8 2.8M9.2 24.8l-2.8 2.8"/></g></svg>';
}
$con = '';
for ($g = 20; $g <= 260; $g += 20) {
    $con .= '<line x1="' . $g . '" y1="8" x2="' . $g . '" y2="238" stroke="rgba(22,53,43,.08)" stroke-width="1"/>';
    $con .= '<line x1="8" y1="' . $g . '" x2="262" y2="' . $g . '" stroke="rgba(22,53,43,.08)" stroke-width="1"/>';
}
$cxL = 135; $cyL = 118;
$con .= '<line x1="14" y1="' . $cyL . '" x2="256" y2="' . $cyL . '" stroke="rgba(22,53,43,.35)" stroke-width=".9" stroke-dasharray="4 4"/>';
$con .= '<line x1="' . $cxL . '" y1="6" x2="' . $cxL . '" y2="240" stroke="rgba(22,53,43,.35)" stroke-width=".9" stroke-dasharray="4 4"/>';
$con .= '<circle cx="' . $cxL . '" cy="' . $cyL . '" r="100" fill="none" stroke="#E4552B" stroke-width="1.3" stroke-dasharray="6 5"/>';
for ($k = 0; $k < 8; $k++) {
    $a = deg2rad($k * 45);
    $inner = $k % 2 === 0 ? 61 : 63;
    $con .= '<line x1="' . round($cxL + cos($a) * $inner, 1) . '" y1="' . round($cyL + sin($a) * $inner, 1) . '" x2="' . round($cxL + cos($a) * 83, 1) . '" y2="' . round($cyL + sin($a) * 83, 1) . '" stroke="#16352B" stroke-width="9.5" stroke-linecap="round"/>';
}
$con .= '<circle cx="' . $cxL . '" cy="' . $cyL . '" r="49" fill="#16352B"/>';
$con .= '<text x="135" y="254" text-anchor="middle" font-family="Consolas,monospace" font-size="8.5" letter-spacing="1.2" fill="#6F6A56">ОХРАННОЕ ПОЛЕ · 1/2 РАДИУСА</text>';
$conSvg = '<svg viewBox="0 0 272 262" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:block;width:268px;height:auto">' . $con . '</svg>';
$bad2 = '<svg width="50" height="50" viewBox="0 0 34 34" fill="none"><defs><linearGradient id="bgr" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#7B4DFF"/><stop offset="1" stop-color="#00D4FF"/></linearGradient></defs><circle cx="17" cy="17" r="8" fill="url(#bgr)"/><g stroke="url(#bgr)" stroke-width="2" stroke-linecap="round"><path d="M17 2v4M17 28v4M2 17h4M28 17h4M6.4 6.4l2.8 2.8M24.8 24.8l2.8 2.8M27.6 6.4l-2.8 2.8M9.2 24.8l-2.8 2.8"/></g></svg>';
$badHtml = '<div class="bad-grid">'
    . '<div class="bad"><em>×</em><div class="bx">' . sunBig('color:#16352B;transform:scaleX(1.75)') . '</div><span>не растягивать</span></div>'
    . '<div class="bad"><em>×</em><div class="bx">' . $bad2 . '</div><span>не перекрашивать</span></div>'
    . '<div class="bad"><em>×</em><div class="bx">' . sunBig('color:#16352B;transform:rotate(24deg) translateX(5px)') . '</div><span>не поворачивать</span></div>'
    . '<div class="bad"><em>×</em><div class="bx">' . sunBig('color:#16352B;filter:drop-shadow(2px 3px 2px rgba(0,0,0,.55))') . '</div><span>без теней и обводок</span></div>'
    . '</div>';

$s = '<div class="slide">' . topbar('13') . '<div class="content">';
$s .= '<div class="kick">13 — Приложение E · Брендбук</div>';
$s .= '<h1 class="t">Брендбук: знак, типографика и тон голоса</h1>';
$s .= '<div class="s13-grid"><div>';
$s .= '<div class="s13-cap"><b>Знак и охранное поле</b><span class="note">модуль = 1/16 высоты знака</span></div>';
$s .= '<div class="logo-stage">' . $conSvg . '<div><h4>Знак «солнце»</h4><p>Круг диаметром 8 модулей и восемь лучей длиной 4 модуля. Внутри охранного поля знак не пересекается ни с текстом, ни с краем макета.</p><div class="spec">Охранное поле — 1/2 радиуса круга<br>Мин. размер — 16 мм в печати / 24 px на экране<br>Цвета: Хвоя #16352B · Сливки #F4EDDD · Томат #E4552B<br>Всегда один цвет: без градиентов и теней</div></div></div>';
$s .= '<div class="s13-cap" style="margin-top:14px"><b>Как нельзя</b><span class="note">четыре типовые ошибки</span></div>';
$s .= $badHtml;
$s .= '</div><div>';
$s .= '<div class="s13-cap"><b>Типографика</b><span class="note">три гарнитуры · две роли</span></div>';
$s .= '<div class="tscale">'
    . '<div class="tr"><span class="k">Georgia Bold · 96/54 · H1</span><span class="s" style="font-family:var(--serif);font-weight:700;font-size:50px;line-height:1;letter-spacing:.02em;color:var(--forest)">ПОЛДЕНЬ</span></div>'
    . '<div class="tr"><span class="k">Georgia Italic · 35 · слоган</span><span class="s" style="font-family:var(--serif);font-style:italic;font-weight:700;font-size:24px;line-height:1.15;color:var(--forest)">Горький характер. Ясная голова.</span></div>'
    . '<div class="tr"><span class="k">Segoe UI · 18/1.6 · текст</span><span class="s" style="white-space:normal;font-size:15.5px;line-height:1.5;color:#2E3A32">Аперитив без алкоголя с горькой ботаникой — для тех, кто пьёт за компанию, а не за градус.</span></div>'
    . '<div class="tr"><span class="k">Consolas · 11 · маркировка</span><span class="s" style="font-family:var(--mono);font-size:11.5px;letter-spacing:.14em;color:var(--olive)">БЕЗАЛКОГОЛЬНЫЙ АПЕРИТИВ · 0,5 Л · 0,0%</span></div>'
    . '</div>';
$s .= '<div class="s13-cap" style="margin-top:16px"><b>Тон голоса</b><span class="note">как говорим о бренде</span></div>';
$s .= '<div class="tv">'
    . '<div class="yes"><h5>Так можно</h5><ul><li>«Горький характер. Ясная голова.»</li><li>«Пей за компанию, а не за градус.»</li><li>«Взрослый вкус без компромиссов.»</li><li>«0,0% — это повод, а не оправдание.»</li></ul></div>'
    . '<div class="no"><h5>Так нельзя</h5><ul><li>«Безалкогольная альтернатива алкоголю» — канцелярит</li><li>«Полезно и безвредно» — обещание пользы</li><li>«Для тех, кто не пьёт» — делит людей</li><li>«Зайдёт под пивко» — панибратство и сленг</li></ul></div>'
    . '</div>';
$s .= '</div></div>';
$s .= '<div class="s13-pal"><div class="k">Палитра<span>5 цветов · 60 / 25 / 10 / 5</span></div>'
    . '<div class="chip"><i style="background:#16352B"></i><b>Хвоя</b><span>#16352B</span></div>'
    . '<div class="chip"><i style="background:#E4552B"></i><b>Томат</b><span>#E4552B</span></div>'
    . '<div class="chip"><i style="background:#E8B24A"></i><b>Янтарь</b><span>#E8B24A</span></div>'
    . '<div class="chip"><i style="background:#F4EDDD"></i><b>Сливки</b><span>#F4EDDD</span></div>'
    . '<div class="chip"><i style="background:#6F6A56"></i><b>Олива</b><span>#6F6A56</span></div>'
    . '</div>';
$s .= '</div>' . bot('13') . '</div>';
$slides['s13'] = $s;

foreach ($slides as $name => $body) {
    $html = "<!doctype html>\n<html lang=\"ru\"><head><meta charset=\"utf-8\"><title>Полдень — $name</title><link rel=\"stylesheet\" href=\"style.css\"></head><body>\n$body\n</body></html>\n";
    file_put_contents("$dir/$name.html", $html);
}
echo 'ok: ' . count($slides) . " slides -> sources/polden\n";
