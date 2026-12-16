<?php
// Генератор HTML-слайдов кейса «МАРШРУТ — питч-дек для инвестора» (1600x900).
// Запуск: php tools/build_deck_marshrut.php  →  sources/marshrut/{style.css,s01..s10.html}
$dir = dirname(__DIR__) . '/sources/marshrut';
@mkdir($dir, 0777, true);

$css = <<<'CSS'
:root{
  --bg:#0C0E11; --panel:#14171D; --panel2:#1A1F27; --panel3:#0F1218;
  --fg:#F1EDE4; --mut:#8B90A0; --dim:#5F6577;
  --line:rgba(241,237,228,.14); --line2:rgba(241,237,228,.07);
  --acc:#FF6A3D; --blue:#93A8FF; --ok:#7BD88F;
  --disp:"Bahnschrift","Segoe UI",Arial,sans-serif;
  --sans:"Segoe UI",Arial,sans-serif;
  --mono:Consolas,"Courier New",monospace;
}
*{box-sizing:border-box;margin:0;padding:0}
html,body{width:1600px;height:900px;overflow:hidden}
body{font-family:var(--sans);background:var(--bg);color:var(--fg);-webkit-font-smoothing:antialiased}
.slide{position:relative;width:1600px;height:900px;background:var(--bg);overflow:hidden}
.top{position:absolute;left:72px;right:72px;top:40px;display:flex;justify-content:space-between;align-items:center;z-index:6}
.top .brand{display:flex;align-items:center;gap:12px;font-family:var(--disp);font-weight:700;font-size:15px;letter-spacing:.2em;text-transform:uppercase}
.logo-m{width:27px;height:27px;border-radius:7px;background:var(--acc);display:grid;place-items:center;flex:none}
.top .vsep{width:1px;height:14px;background:var(--line)}
.top .ctx{font-size:12.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--mut)}
.doc{font-family:var(--mono);font-size:12px;letter-spacing:.05em;color:var(--dim)}
.foot{position:absolute;left:72px;right:72px;bottom:30px;display:flex;justify-content:space-between;font-family:var(--mono);font-size:12px;letter-spacing:.05em;color:var(--dim);z-index:6}
.foot .pg{color:var(--mut)}
.content{position:absolute;left:72px;right:72px;top:114px;bottom:76px}
.kick{font-family:var(--mono);font-size:13px;letter-spacing:.16em;text-transform:uppercase;color:var(--acc);display:flex;align-items:center;gap:12px}
.kick::before{content:"";width:26px;height:1px;background:var(--acc)}
h1.t{font-family:var(--disp);font-weight:600;font-size:56px;line-height:1.04;letter-spacing:.003em;margin-top:16px}
.sub{color:var(--mut);font-size:18px;line-height:1.5}
.note{font-family:var(--mono);font-size:11.5px;letter-spacing:.03em;color:var(--dim)}
.panel{background:var(--panel);border:1px solid var(--line);border-radius:14px}
.glow{position:absolute;width:900px;height:900px;border-radius:50%;background:radial-gradient(circle,rgba(255,106,61,.13),transparent 62%);pointer-events:none}

/* S01 cover */
.cover-wrap{position:absolute;inset:0}
.cover-word{font-family:var(--disp);font-weight:700;font-size:150px;line-height:.86;letter-spacing:.012em;margin-top:112px}
.cover-sub{font-family:var(--disp);font-weight:300;font-size:40px;line-height:1.16;margin-top:30px;color:#DAD5C9}
.cover-txt{font-size:18px;line-height:1.55;color:var(--mut);max-width:520px;margin-top:26px}
.cover-meta{position:absolute;left:72px;top:64px;display:flex;gap:16px;align-items:center}
.cover-meta .tag{font-family:var(--mono);font-size:12.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--acc);border:1px solid rgba(255,106,61,.5);border-radius:6px;padding:6px 11px}
.cover-stats{position:absolute;left:72px;top:668px;display:flex;gap:0;border-top:1px solid var(--line);width:640px}
.cover-stats>div{padding:22px 34px 0 0;margin-right:34px;border-right:1px solid var(--line2)}
.cover-stats>div:last-child{border-right:none;margin-right:0}
.cover-stats b{display:block;font-family:var(--disp);font-weight:600;font-size:34px;letter-spacing:.01em}
.cover-stats span{font-size:13px;color:var(--mut)}
.cover-map{position:absolute;right:14px;top:100px}

/* S02 */
.s02-grid{display:grid;grid-template-columns:1fr 660px;gap:64px;margin-top:44px;align-items:start}
.pain{display:grid;grid-template-columns:172px 1fr;gap:26px;padding:20px 0 22px;border-top:1px solid var(--line)}
.pain-num{font-family:var(--disp);font-weight:600;font-size:54px;line-height:1;color:var(--acc)}
.pain b{display:block;font-size:20px;font-weight:600;margin-bottom:6px}
.pain p{font-size:15.5px;line-height:1.5;color:var(--mut)}
.s02-chat{position:relative;height:590px}
.phone{position:absolute;left:0;top:0;width:352px;height:560px;background:#151920;border:1px solid var(--line);border-radius:26px;padding:18px 16px;z-index:2;box-shadow:0 30px 60px -20px rgba(0,0,0,.55)}
.phone-head{display:flex;align-items:center;gap:10px;padding:4px 6px 12px;border-bottom:1px solid var(--line2)}
.phone-ava{width:32px;height:32px;border-radius:50%;background:#2A3140;display:grid;place-items:center;font-family:var(--disp);font-weight:600;font-size:13px;color:#B9C2D6}
.phone-head b{display:block;font-size:13.5px;font-weight:600}
.phone-head span{display:block;font-size:11.5px;color:var(--dim)}
.bub{max-width:272px;padding:9px 12px;border-radius:12px;font-size:13.5px;line-height:1.38;margin-top:9px;position:relative}
.bub.in{background:#1E242E;border-bottom-left-radius:4px;color:#DDE1EA}
.bub.out{background:var(--acc);color:#17120F;margin-left:auto;border-bottom-right-radius:4px;font-weight:500}
.bub small{display:block;font-family:var(--mono);font-size:10px;margin-top:4px;opacity:.55}
.bub.in small{color:#9AA1B2}
.sheet{position:absolute;right:-6px;top:44px;width:318px;background:#EFECE3;color:#1D2026;border-radius:10px;padding:14px 14px 12px;transform:rotate(3.2deg);z-index:1;box-shadow:0 24px 50px -18px rgba(0,0,0,.5)}
.sheet .xl{display:flex;justify-content:space-between;align-items:center;font-size:11px;color:#6E7480;margin-bottom:8px}
.sheet .xl b{color:#1E7A45;font-weight:600;font-size:11px}
.sheet table{width:100%;border-collapse:collapse;font-size:10.5px;font-family:var(--mono)}
.sheet td,.sheet th{border:1px solid #D5D0C3;padding:4px 5px;text-align:left;white-space:nowrap}
.sheet th{background:#E3DFD3;font-weight:600;color:#4A4F5A}
.sheet .hl{background:#FFE9A8}
.sheet .warn{color:#C03D1E;font-weight:700}
.s02-anno{position:absolute;left:372px;bottom:14px;width:280px;z-index:3}
.s02-anno .arrow{width:110px;height:44px;margin-bottom:6px}
.s02-anno p{font-size:15px;line-height:1.45;color:#D8D3C7}
.s02-anno p b{color:var(--acc);font-family:var(--disp);font-weight:600;font-size:20px;display:block}

/* S03 */
.s03-head{display:grid;grid-template-columns:1.25fr .75fr;gap:60px;align-items:end}
.s03-diagram{margin-top:26px;border-top:1px solid var(--line);border-bottom:1px solid var(--line);padding:8px 0}
.s03-steps{display:grid;grid-template-columns:1fr 1fr 1fr;gap:40px;margin-top:22px}
.s03-steps .st{display:flex;gap:16px;align-items:flex-start}
.s03-steps .st i{font-style:normal;font-family:var(--mono);font-size:12px;letter-spacing:.1em;color:var(--acc);border:1px solid rgba(255,106,61,.45);border-radius:5px;padding:4px 7px;flex:none;margin-top:2px}
.s03-steps b{display:block;font-size:17px;font-weight:600;margin-bottom:3px}
.s03-steps p{font-size:14px;line-height:1.45;color:var(--mut)}

/* S04 */
.ui-window{position:absolute;left:0;top:196px;width:1150px;height:568px;background:#0F1218;border:1px solid var(--line);border-radius:14px;overflow:hidden;box-shadow:0 40px 80px -30px rgba(0,0,0,.6)}
.ui-bar{height:38px;display:flex;align-items:center;gap:8px;padding:0 16px;border-bottom:1px solid var(--line2);background:#12151C}
.ui-bar i{width:9px;height:9px;border-radius:50%;background:#2B3240;display:block}
.ui-bar span{font-family:var(--mono);font-size:11.5px;color:var(--dim);margin-left:10px}
.ui-body{display:grid;grid-template-columns:176px 1fr 212px;height:530px}
.ui-side{background:#0C0F14;border-right:1px solid var(--line2);padding:16px 0}
.ui-side .it{display:flex;align-items:center;gap:9px;padding:9px 16px;font-size:13px;color:#8D93A3}
.ui-side .it.on{color:#F1EDE4;background:#161B23;border-left:2px solid var(--acc);padding-left:14px;font-weight:600}
.ui-side .it svg{opacity:.8}
.ui-side .cap{font-family:var(--mono);font-size:10px;letter-spacing:.12em;color:#4C5263;text-transform:uppercase;padding:14px 16px 6px}
.ui-side .me{margin-top:34px;border-top:1px solid var(--line2);padding:14px 16px 0;display:flex;gap:9px;align-items:center}
.ui-side .me .av{width:26px;height:26px;border-radius:50%;background:#2A3140;display:grid;place-items:center;font-size:10px;font-family:var(--disp);font-weight:600;color:#B9C2D6}
.ui-side .me b{font-size:12px;display:block;font-weight:600}
.ui-side .me span{font-size:10.5px;color:var(--dim)}
.ui-main{padding:18px 20px}
.ui-h{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
.ui-h b{font-family:var(--disp);font-weight:600;font-size:19px}
.ui-h .date{font-family:var(--mono);font-size:10.5px;color:var(--mut);border:1px solid var(--line);border-radius:6px;padding:4px 8px;margin-left:10px}
.ui-h .new{font-size:12px;font-weight:600;background:var(--acc);color:#17120F;border-radius:7px;padding:7px 12px}
.ui-kpis{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:12px}
.ui-kpi{background:#131720;border:1px solid var(--line2);border-radius:9px;padding:9px 12px}
.ui-kpi span{display:block;font-size:10.5px;color:var(--dim);letter-spacing:.04em;text-transform:uppercase;font-family:var(--mono)}
.ui-kpi b{font-family:var(--disp);font-weight:600;font-size:20px}
.ui-kpi b small{font-size:11px;color:var(--mut);font-weight:400;margin-left:4px;font-family:var(--sans)}
table.ui-t{width:100%;border-collapse:collapse}
.ui-t th{font-family:var(--mono);font-size:10px;letter-spacing:.08em;text-transform:uppercase;color:var(--dim);font-weight:400;text-align:left;padding:6px 8px;border-bottom:1px solid var(--line2)}
.ui-t td{font-size:12.5px;padding:9px 8px;border-bottom:1px solid var(--line2);white-space:nowrap;color:#D5D9E2}
.ui-t td.id{font-family:var(--mono);font-size:11px;color:var(--mut)}
.ui-t td.route b{display:block;font-weight:600;font-size:13px;color:#F1EDE4}
.ui-t td.route span{font-size:10.5px;color:var(--dim)}
.stt{display:inline-flex;align-items:center;gap:6px;font-size:11px;font-weight:600;border-radius:6px;padding:3px 8px}
.stt::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
.stt.way{color:#9DB3FF;background:rgba(147,168,255,.12)}
.stt.load{color:#FFB38F;background:rgba(255,106,61,.13)}
.stt.done{color:#8FDFA2;background:rgba(123,216,143,.11)}
.ui-load{border-left:1px solid var(--line2);padding:16px 14px}
.ui-load h5{font-family:var(--mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--dim);font-weight:400;margin-bottom:12px}
.ld{margin-bottom:13px}
.ld .r{display:flex;justify-content:space-between;font-size:11.5px;margin-bottom:5px;color:#C6CBD6}
.ld .r b{font-family:var(--mono);font-weight:400;color:var(--fg)}
.ld .bar{height:5px;border-radius:3px;background:#1C222D;overflow:hidden}
.ld .bar i{display:block;height:100%;background:var(--blue);border-radius:3px}
.ld.hot .bar i{background:var(--acc)}
.ui-load .legend{margin-top:16px;padding-top:11px;border-top:1px solid var(--line2);font-size:11px;color:var(--dim);line-height:1.5}
.ui-side-notes{position:absolute;right:0;top:196px;width:276px}
.call{padding:18px 0 20px;border-top:1px solid var(--line)}
.call .n{font-family:var(--mono);font-size:12px;color:var(--acc);letter-spacing:.1em;display:flex;align-items:center;gap:8px;margin-bottom:7px}
.call .n i{font-style:normal;width:20px;height:20px;border-radius:50%;border:1px solid rgba(255,106,61,.6);display:grid;place-items:center;font-size:10px}
.call b{display:block;font-size:17px;font-weight:600;margin-bottom:5px}
.call p{font-size:14px;line-height:1.48;color:var(--mut)}

/* S05 */
.s05-grid{display:grid;grid-template-columns:1fr 470px;gap:56px;margin-top:60px}
.s05-left .cap{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:16px}
.s05-left .cap b{font-family:var(--disp);font-weight:600;font-size:19px}
.leg{display:grid;grid-template-columns:1fr auto auto;gap:15px 18px;margin-top:30px;font-size:15px;align-items:center}
.leg .dot{display:inline-block;width:9px;height:9px;border-radius:2px;margin-right:9px}
.leg .v{font-family:var(--mono);font-size:13px;color:var(--fg);text-align:right}
.leg .p{font-family:var(--mono);font-size:12px;color:var(--dim);text-align:right;width:52px}
.leg .tot{border-top:1px solid var(--line);padding-top:11px;font-weight:600}
.sens{margin-top:4px}
.sens .row{display:grid;grid-template-columns:64px 1fr 104px;gap:14px;align-items:center;padding:15px 0;border-bottom:1px solid var(--line2)}
.sens .row .q{font-family:var(--mono);font-size:13px;color:var(--mut)}
.sens .row .bar{height:16px;background:#1A1F29;border-radius:4px;position:relative;overflow:hidden}
.sens .row .bar i{position:absolute;left:0;top:0;bottom:0;border-radius:4px;background:#3D4658}
.sens .row.hi .bar i{background:var(--acc)}
.sens .row .v{font-family:var(--mono);font-size:13.5px;text-align:right;color:var(--fg)}
.sens .row.hi .v{color:var(--acc);font-weight:700}
.s05-foot{margin-top:44px;padding-top:24px;border-top:1px solid var(--line);display:grid;grid-template-columns:1fr 1fr 1fr;gap:28px}
.s05-foot b{font-family:var(--disp);font-weight:600;font-size:24px;display:block}
.s05-foot span{font-size:13px;color:var(--mut);line-height:1.4;display:block;margin-top:2px}

/* S06 */
.s06-grid{display:grid;grid-template-columns:1fr 400px;gap:52px;margin-top:30px}
.s06-kpis{display:grid;grid-template-columns:1fr 1fr;gap:0}
.s06-kpi{padding:13px 0 14px;border-top:1px solid var(--line)}
.s06-kpi:nth-child(odd){padding-right:22px}
.s06-kpi span{display:block;font-family:var(--mono);font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:var(--dim);margin-bottom:5px}
.s06-kpi b{font-family:var(--disp);font-weight:600;font-size:36px;line-height:1.05;display:block}
.s06-kpi b em{font-style:normal;font-size:17px;color:var(--mut);font-weight:400;margin-left:4px}
.s06-kpi small{display:block;font-size:12px;color:var(--mut);margin-top:4px}

/* S07 */
.s07-grid{display:grid;grid-template-columns:600px 1fr;gap:64px;margin-top:34px}
.funnel .f-row{padding:16px 0 18px;border-top:1px solid var(--line)}
.funnel .f-top{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:9px}
.funnel .f-top b{font-family:var(--disp);font-weight:600;font-size:20px}
.funnel .f-top .val{font-family:var(--disp);font-weight:600;font-size:28px}
.funnel .f-top .val small{font-size:13px;color:var(--mut);font-weight:400;font-family:var(--sans);margin-left:5px}
.funnel .track{height:22px;border-radius:4px;background:#171B23;position:relative}
.funnel .track i{position:absolute;left:0;top:0;bottom:0;border-radius:4px;background:#39445A}
.funnel .f-row.sam .track i{background:#5C6E96}
.funnel .f-row.som .track i{background:var(--acc)}
.funnel .f-row p{font-size:13px;color:var(--mut);margin-top:8px}
.drivers{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:26px}
.drivers div b{display:block;font-family:var(--disp);font-weight:600;font-size:26px;color:var(--fg)}
.drivers div span{display:block;font-size:13px;color:var(--mut);line-height:1.4;margin-top:3px}

/* S08 */
.s08-grid{display:grid;grid-template-columns:620px 1fr;gap:70px;margin-top:28px;align-items:start}
.adv{padding:17px 0 18px;border-top:1px solid var(--line);display:grid;grid-template-columns:46px 1fr;gap:14px}
.adv i{font-style:normal;font-family:var(--mono);font-size:12px;color:var(--acc);padding-top:3px}
.adv b{display:block;font-size:19px;font-weight:600;margin-bottom:4px}
.adv p{font-size:14.5px;line-height:1.5;color:var(--mut)}

/* S09 */
.s09-grid{display:grid;grid-template-columns:1fr 380px;gap:64px;margin-top:30px}
.person{display:grid;grid-template-columns:86px 1fr;gap:28px;padding:26px 0 28px;border-top:1px solid var(--line);align-items:start}
.mono-av{width:86px;height:86px;border-radius:12px;background:var(--panel2);border:1px solid var(--line);display:grid;place-items:center;font-family:var(--disp);font-weight:600;font-size:30px;color:var(--acc);letter-spacing:.02em}
.person .role{font-family:var(--mono);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--acc);margin-bottom:5px}
.person b.name{display:block;font-family:var(--disp);font-weight:600;font-size:30px;letter-spacing:.01em}
.person p{font-size:15.5px;line-height:1.52;color:var(--mut);margin-top:8px;max-width:760px}
.s09-band{margin-top:22px;border-top:1px solid var(--line);padding-top:18px;display:flex;gap:48px;font-size:14px;color:var(--mut)}
.s09-band b{color:var(--fg);font-weight:600}
.s09-side .panel{padding:22px 24px;margin-bottom:16px}
.s09-side h5{font-family:var(--mono);font-size:10.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--dim);font-weight:400;margin-bottom:10px}
.s09-side .big{font-family:var(--disp);font-weight:600;font-size:40px;line-height:1}
.s09-side p{font-size:13px;color:var(--mut);line-height:1.45;margin-top:5px}
.s09-side ul{list-style:none}
.s09-side li{font-size:13.5px;color:#C9CDD8;line-height:1.45;padding:7px 0;border-bottom:1px solid var(--line2)}
.s09-side li:last-child{border-bottom:none}
.s09-side li span{display:block;font-size:11.5px;color:var(--dim)}

/* S10 */
.s10-grid{display:grid;grid-template-columns:1fr 1fr;gap:64px;margin-top:46px}
.use-row{display:grid;grid-template-columns:1fr auto;gap:16px;padding:16px 0;border-bottom:1px solid var(--line2);align-items:center}
.use-row .l b{font-size:16px;font-weight:600;display:block}
.use-row .l span{font-size:12.5px;color:var(--mut)}
.use-row .r{font-family:var(--mono);font-size:14px;text-align:right}
.use-row .r small{display:block;color:var(--dim);font-size:11.5px}
.mile{position:relative;padding:0 0 30px 34px;border-left:1px solid var(--line);margin-left:6px}
.mile:last-child{border-left-color:transparent;padding-bottom:0}
.mile::before{content:"";position:absolute;left:-5px;top:4px;width:9px;height:9px;border-radius:50%;background:var(--acc)}
.mile .when{font-family:var(--mono);font-size:12px;letter-spacing:.08em;color:var(--acc);text-transform:uppercase}
.mile b{display:block;font-family:var(--disp);font-weight:600;font-size:23px;margin:4px 0 4px}
.mile p{font-size:14.5px;color:var(--mut);line-height:1.45}
.contact-strip{position:absolute;left:0;right:0;bottom:0;display:flex;justify-content:space-between;align-items:center;background:var(--panel);border:1px solid var(--line);border-radius:14px;padding:18px 26px}
.contact-strip .who b{font-family:var(--disp);font-weight:600;font-size:21px;display:block}
.contact-strip .who span{font-size:13px;color:var(--mut)}
.contact-strip .c{font-family:var(--mono);font-size:14px;color:var(--fg)}
.contact-strip .c small{display:block;font-size:10.5px;color:var(--dim);letter-spacing:.1em;text-transform:uppercase;margin-bottom:3px}

/* S11 finance */
.s11-grid{display:grid;grid-template-columns:1fr 600px;gap:48px;margin-top:22px;align-items:start}
.s11-cap{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:12px}
.s11-cap b{font-family:var(--disp);font-weight:600;font-size:19px}
.fin-tbl{width:100%;border-collapse:collapse}
.fin-tbl th{font-family:var(--mono);font-size:10.5px;letter-spacing:.1em;text-transform:uppercase;color:var(--dim);font-weight:400;text-align:right;padding:0 0 9px;border-bottom:1px solid var(--line)}
.fin-tbl th:first-child{text-align:left}
.fin-tbl td{padding:9px 0;border-bottom:1px solid var(--line2);text-align:right;font-family:var(--mono);font-size:13.5px;color:var(--fg);white-space:nowrap}
.fin-tbl td:first-child{text-align:left;font-family:var(--sans);font-size:14px;color:var(--mut)}
.fin-tbl td.n{color:var(--acc)}
.fin-tbl td.p{color:var(--ok)}
.fin-tbl tr.ebitda td{border-top:1px solid var(--line);border-bottom:1px solid var(--line);font-weight:700}
.fin-tbl tr.ebitda td:first-child{color:var(--fg);font-weight:600}
.s11-asm{display:grid;grid-template-columns:repeat(4,1fr);gap:28px;margin-top:18px;border-top:1px solid var(--line);padding-top:14px}
.s11-asm b{display:block;font-family:var(--disp);font-weight:600;font-size:22px;line-height:1.1;margin-bottom:4px}
.s11-asm span{display:block;font-size:12.5px;line-height:1.4;color:var(--mut)}

/* S12 funnel */
.s12-grid{display:grid;grid-template-columns:620px 1fr;gap:56px;margin-top:22px}
.s12-cap{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:12px}
.s12-cap b{font-family:var(--disp);font-weight:600;font-size:19px}
.fun-row{display:grid;grid-template-columns:196px 1fr 96px;gap:14px;align-items:center;height:54px}
.fun-lbl{font-size:13.5px;line-height:1.3;color:#D8D3C7}
.fun-lbl small{display:block;font-family:var(--mono);font-size:10.5px;color:var(--dim);margin-top:2px}
.fun-bar{height:32px;border-radius:4px}
.fun-val{text-align:right}
.fun-val b{display:block;font-family:var(--disp);font-weight:600;font-size:22px;line-height:1}
.fun-val small{display:block;font-family:var(--mono);font-size:10px;color:var(--dim);margin-top:3px}
.ch-tbl{width:100%;border-collapse:collapse}
.ch-tbl th{font-family:var(--mono);font-size:10.5px;letter-spacing:.1em;text-transform:uppercase;color:var(--dim);font-weight:400;text-align:right;padding:0 0 9px;border-bottom:1px solid var(--line)}
.ch-tbl th:first-child{text-align:left}
.ch-tbl td{padding:13px 0;border-bottom:1px solid var(--line2);text-align:right;font-family:var(--mono);font-size:13.5px;white-space:nowrap}
.ch-tbl td:first-child{text-align:left;font-family:var(--sans);font-size:14.5px;color:var(--fg)}
.ch-tbl td:first-child small{display:block;font-family:var(--mono);font-size:10.5px;color:var(--dim);margin-top:2px}
.ch-tbl tr.tot td{border-bottom:none;border-top:1px solid var(--line);font-weight:700;color:var(--fg)}
.ch-tbl tr.tot td:first-child{font-weight:600}
.s12-sum{display:grid;grid-template-columns:repeat(4,1fr);gap:28px;margin-top:16px;border-top:1px solid var(--line);padding-top:14px}
.s12-sum b{display:block;font-family:var(--disp);font-weight:600;font-size:26px;line-height:1.1;margin-bottom:3px}
.s12-sum span{display:block;font-size:12.5px;line-height:1.4;color:var(--mut)}
.s12-ins{display:grid;grid-template-columns:repeat(3,1fr);gap:28px;margin-top:22px}
.s12-ins b{display:block;font-size:14px;font-weight:600;line-height:1.3;color:var(--fg);margin-bottom:4px}
.s12-ins b i{font-style:normal;font-family:var(--mono);font-size:11px;color:var(--acc);margin-right:8px}
.s12-ins p{font-size:12.5px;line-height:1.45;color:var(--mut)}

/* S13 platform */
.s13-grid{display:grid;grid-template-columns:1fr 1.12fr 1fr;margin-top:22px}
.arch-col{padding:0 26px;border-left:1px solid var(--line)}
.arch-col:first-child{padding-left:0;border-left:none}
.arch-col:last-child{padding-right:0}
.arch-h{font-family:var(--mono);font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--dim);padding-bottom:10px;margin-bottom:12px;border-bottom:1px solid var(--line2)}
.arch-card{display:flex;justify-content:space-between;align-items:center;gap:12px;background:var(--panel);border:1px solid var(--line);border-radius:10px;padding:12px 14px;margin-bottom:10px}
.arch-card b{display:block;font-size:14.5px;font-weight:600;line-height:1.25}
.arch-card span{display:block;font-size:12px;color:var(--mut);line-height:1.35;margin-top:2px}
.arch-card i{font-style:normal;font-family:var(--mono);font-size:10px;letter-spacing:.06em;color:var(--dim);white-space:nowrap;flex:none}
.arch-core{background:var(--panel2);border:1px solid var(--line);border-radius:12px;padding:4px 16px 8px}
.arch-mod{display:grid;grid-template-columns:30px 1fr;gap:8px;padding:8px 0;border-bottom:1px solid var(--line2)}
.arch-mod:last-child{border-bottom:none}
.arch-mod i{font-style:normal;font-family:var(--mono);font-size:11px;color:var(--acc);padding-top:3px}
.arch-mod b{display:block;font-size:14.5px;font-weight:600}
.arch-mod span{display:block;font-size:12px;color:var(--mut);line-height:1.35;margin-top:1px}
.arch-int{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.arch-int .arch-card{margin-bottom:0;display:block;padding:10px 12px}
.arch-int .arch-card b{font-size:13.5px}
.arch-int .arch-card span{font-size:11.5px}
.s13-metrics{display:grid;grid-template-columns:repeat(4,1fr);gap:28px;margin-top:16px;border-top:1px solid var(--line);padding-top:13px}
.s13-metrics b{display:block;font-family:var(--disp);font-weight:600;font-size:24px;line-height:1.1}
.s13-metrics span{display:block;font-size:12.5px;color:var(--mut);margin-top:2px}
.s13-stack{margin-top:10px;font-family:var(--mono);font-size:11.5px;letter-spacing:.03em;color:var(--dim)}

/* S14 risks */
.s14-grid{display:grid;grid-template-columns:640px 1fr;gap:52px;margin-top:20px;align-items:start}
.risk-item{display:grid;grid-template-columns:34px 1fr;gap:12px;padding:8px 0 9px;border-bottom:1px solid var(--line2)}
.risk-item:last-child{border-bottom:none}
.risk-item i{font-style:normal;width:26px;height:26px;border-radius:50%;border:1px solid var(--acc);color:var(--acc);display:grid;place-items:center;font-family:var(--mono);font-size:11.5px;margin-top:1px}
.risk-item b{display:block;font-size:15px;font-weight:600;line-height:1.25}
.risk-item p{font-size:12.5px;line-height:1.4;color:var(--mut);margin-top:2px}
.risk-item small{display:block;font-family:var(--mono);font-size:11px;color:var(--acc);margin-top:3px}

/* S15 roadmap */
.road{margin-top:18px}
.road-head{display:grid;grid-template-columns:228px 1fr;gap:22px;align-items:end}
.road-legend{display:grid;grid-template-columns:1fr 1fr;gap:5px 12px;font-family:var(--mono);font-size:10px;letter-spacing:.06em;color:var(--mut);text-transform:uppercase}
.road-legend i{display:inline-block;width:8px;height:8px;border-radius:2px;margin-right:6px}
.road-q{display:grid;grid-template-columns:repeat(10,1fr)}
.road-q span{font-family:var(--mono);font-size:11px;letter-spacing:.05em;color:var(--dim);text-align:center;padding:0 0 8px;border-left:1px solid var(--line2)}
.road-row{display:grid;grid-template-columns:228px 1fr;gap:22px;align-items:center;height:33px;border-top:1px solid var(--line2)}
.road-lbl{font-size:13.5px;color:#D8D3C7;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.road-lbl i{display:inline-block;width:7px;height:7px;border-radius:2px;margin-right:9px;vertical-align:1px}
.road-track{display:grid;grid-template-columns:repeat(10,1fr);height:100%;align-items:center}
.rb{height:20px;border-radius:4px;display:flex;align-items:center;padding:0 8px;font-family:var(--mono);font-size:10px;font-weight:700;letter-spacing:.01em;white-space:nowrap;overflow:hidden;color:#0C0E11}
.rb.out{background:transparent!important;border:1px solid #FFC857;color:#FFC857}
.road-out{display:grid;grid-template-columns:repeat(3,1fr);gap:26px;margin-top:16px;border-top:1px solid var(--line);padding-top:13px}
.road-out small{display:block;font-family:var(--mono);font-size:10.5px;letter-spacing:.1em;text-transform:uppercase;color:var(--acc);margin-bottom:4px}
.road-out b{display:block;font-family:var(--disp);font-weight:600;font-size:20px;line-height:1.15}
.road-out span{display:block;font-size:12.5px;color:var(--mut);margin-top:3px}
CSS;
file_put_contents("$dir/style.css", $css);

$logo = '<span class="logo-m"><svg width="15" height="15" viewBox="0 0 15 15"><path d="M2.5 11.5 C4.5 4.5 8.5 11 12.5 3.5" stroke="#14110E" stroke-width="2.2" fill="none" stroke-linecap="round"/><circle cx="2.5" cy="11.5" r="1.9" fill="#14110E"/><circle cx="12.5" cy="3.5" r="1.9" fill="#14110E"/></svg></span>';

function topbar(string $logo, string $ctx = 'Питч-дек · Раунд A'): string {
    return '<div class="top"><div class="brand">' . $logo . '<span>Маршрут</span><span class="vsep"></span><span class="ctx">' . $ctx . '</span></div><span class="doc">MRT-PD-26 · конфиденциально</span></div>';
}
function foot(string $n): string {
    return '<div class="foot"><span>МАРШРУТ · цифровая магистраль для сборных грузов</span><span class="pg">' . $n . ' / 15</span></div>';
}

$slides = [];

/* ---------------- S01 COVER ---------------- */
$routes = [
    ['140,170', 'Q250,300 140,170', 'Санкт-Петербург', 140, 148, 'middle', ''],
    ['490,250', 'Q450,290 490,250', 'Нижний Новгород', 504, 246, 'start', ''],
    ['560,330', 'Q500,330 560,330', 'Казань', 560, 358, 'middle', ''],
    ['700,260', 'Q590,280 700,260', 'Пермь', 700, 240, 'middle', ''],
    ['720,370', 'Q580,330 720,370', 'Екатеринбург', 704, 380, 'end', '6 рейсов/нед'],
    ['650,460', 'Q540,420 650,460', 'Уфа', 664, 466, 'start', ''],
    ['540,480', 'Q480,430 540,480', 'Самара', 554, 496, 'start', ''],
    ['290,480', 'Q330,420 290,480', 'Воронеж', 276, 476, 'end', ''],
    ['430,590', 'Q430,480 430,590', 'Волгоград', 446, 600, 'start', ''],
    ['240,650', 'Q290,520 240,650', 'Краснодар', 240, 676, 'middle', ''],
];
$map = '<svg class="cover-map" width="820" height="800" viewBox="0 0 820 800">';
$map .= '<g fill="none" stroke="rgba(241,237,228,.07)" stroke-width="1"><circle cx="400" cy="360" r="95"/><circle cx="400" cy="360" r="185"/><circle cx="400" cy="360" r="280"/><circle cx="400" cy="360" r="370"/><line x1="400" y1="0" x2="400" y2="800"/><line x1="0" y1="360" x2="820" y2="360"/></g>';
$map .= '<g fill="none" stroke="#93A8FF" stroke-width="1.3" stroke-dasharray="3 8" opacity=".65"><path d="M140 170 Q380 110 490 250"/><path d="M560 330 Q660 300 720 370"/><path d="M290 480 Q360 560 430 590"/><path d="M650 460 Q620 470 540 480"/></g>';
foreach ($routes as $r) {
    $map .= '<path d="M400 360 ' . $r[1] . '" fill="none" stroke="#FF6A3D" stroke-width="1.9" stroke-linecap="round" opacity=".9"/>';
}
$map .= '<circle cx="400" cy="360" r="44" fill="none" stroke="#FF6A3D" stroke-opacity=".18" stroke-width="10"/><circle cx="400" cy="360" r="22" fill="none" stroke="#FF6A3D" stroke-opacity=".55" stroke-width="1.5"/><circle cx="400" cy="360" r="9" fill="#FF6A3D"/>';
$map .= '<rect x="266" y="326" width="122" height="23" fill="#0C0E11"/> <text x="378" y="344" font-family="Consolas" font-size="12" letter-spacing="1.5" fill="#FF6A3D" text-anchor="end">МОСКВА · ХАБ</text>';
foreach ($routes as $r) {
    [$xy, , $name, $lx, $ly, $anchor, $extra] = $r;
    [$cx, $cy] = explode(',', $xy);
    $map .= '<circle cx="' . $cx . '" cy="' . $cy . '" r="5" fill="#F1EDE4"/>';
    $map .= '<text x="' . $lx . '" y="' . $ly . '" font-family="Segoe UI" font-size="14.5" fill="#C4BFB2" text-anchor="' . $anchor . '">' . $name . '</text>';
    if ($extra) {
        $map .= '<text x="' . $lx . '" y="' . ($ly + 17) . '" font-family="Consolas" font-size="11.5" fill="#FF8B65" text-anchor="' . $anchor . '">' . $extra . '</text>';
    }
}
$map .= '</svg>';

$s = '<div class="slide"><div class="glow" style="right:-240px;top:-260px"></div>' . $map;
$s .= '<div class="cover-meta"><span class="tag">Раунд A</span><span class="note" style="letter-spacing:.14em;text-transform:uppercase">Логистика сборных грузов · 2026</span></div>';
$s .= '<div style="position:absolute;left:72px;top:118px;width:700px">';
$s .= '<div class="cover-word">МАРШРУТ</div>';
$s .= '<div class="cover-sub">Регулярные магистрали<br>для сборных грузов</div>';
$s .= '<p class="cover-txt">Собираем отправления десятков клиентов в один рейс и доставляем по фиксированной ставке — как посылку, только на 12 тонн тяжелее.</p>';
$s .= '</div>';
$s .= '<div class="cover-stats"><div><b>4 380</b><span>рейсов в месяц</span></div><div><b>38</b><span>направлений</span></div><div><b>24,5%</b><span>маржа на рейс</span></div></div>';
$s .= foot('01') . '</div>';
$slides['s01'] = $s;

/* ---------------- S02 PROBLEM ---------------- */
$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">02 — Проблема</div>';
$s .= '<h1 class="t" style="max-width:1340px">Рынок сборных грузов тонет в чатах и Excel</h1>';
$s .= '<div class="s02-grid"><div class="s02-pains">';
$pains = [
    ['38%', 'порожний пробег в LTL', 'Машина возвращается пустой или берёт попутный груз по цене ниже себестоимости — маржа сгорает на обратной дороге.'],
    ['2–4 ч', 'на согласование одной заявки', 'Диспетчер обзванивает перевозчиков вручную, ставка «плывёт» в день погрузки, договорённости живут в переписке.'],
    ['0 из 10', 'крупных игроков дают трек по паллетам', 'Отправитель узнаёт, где груз, только после звонка. Для производителей с штрафами за простой это критично.'],
];
foreach ($pains as $p) {
    $s .= '<div class="pain"><div class="pain-num">' . $p[0] . '</div><div><b>' . $p[1] . '</b><p>' . $p[2] . '</p></div></div>';
}
$s .= '</div><div class="s02-chat">';
$s .= '<div class="sheet"><div class="xl"><span>Заявки_март_финал(2).xlsx</span><b>Excel</b></div><table>';
$s .= '<tr><th>Заявка</th><th>Ставка</th><th>Машина</th><th>Статус</th></tr>';
$s .= '<tr><td>Мск–Кзн</td><td class="hl">54 000</td><td>ИП Ковалёв</td><td>едет</td></tr>';
$s .= '<tr><td>Мск–Екб</td><td>61 000</td><td>—</td><td class="warn">ждём</td></tr>';
$s .= '<tr><td>СПб–Мск</td><td class="hl">39 800</td><td>Смирнов</td><td>—</td></tr>';
$s .= '<tr><td>Мск–Смр</td><td>47 100</td><td>уточнить</td><td class="warn">ждём</td></tr>';
$s .= '<tr><td>Кзн–Уфа</td><td class="hl">28 400</td><td>Галеев</td><td>едет</td></tr>';
$s .= '</table></div>';
$s .= '<div class="phone"><div class="phone-head"><div class="phone-ava">Д</div><div><b>Диспетчер · сборные грузы</b><span>печатает…</span></div></div>';
$bubs = [
    ['in', 'Добрый день! Нужна машина Москва → Казань, 12 паллет, завтра к 9:00', '09:12'],
    ['out', 'Здравствуйте! 54 000 ₽, машина есть. Бронь?', '09:14'],
    ['in', 'Вчера было 47 000. А если послезавтра?', '10:02'],
    ['out', 'Послезавтра 61 000 — загрузка неполная', '10:31'],
    ['in', 'А документы как? ЭДО есть?', '10:33'],
    ['out', 'Пришлём скан, оригиналы — почтой', '11:07'],
];
foreach ($bubs as $b) {
    $s .= '<div class="bub ' . $b[0] . '">' . $b[1] . '<small>' . $b[2] . '</small></div>';
}
$s .= '</div>';
$s .= '<div class="s02-anno"><svg class="arrow" viewBox="0 0 110 44"><path d="M4 4 C30 6 40 22 76 30" fill="none" stroke="#FF6A3D" stroke-width="1.5"/><path d="M68 22 L78 30.5 L66 35" fill="none" stroke="#FF6A3D" stroke-width="1.5"/></svg><p><b>2–4 часа</b>среднее время согласования одной заявки на сборный груз</p></div>';
$s .= '</div></div>' . foot('02') . '</div>';
$slides['s02'] = $s;

/* ---------------- S03 SOLUTION ---------------- */
$diag = '<svg width="1456" height="308" viewBox="0 0 1456 308">';
// left parcels
$leftDots = [[18, 40], [74, 22], [132, 52], [24, 110], [86, 96], [142, 128], [36, 182], [98, 168], [150, 204], [58, 244]];
$cols = ['#93A8FF', '#FF6A3D', '#D8D3C7', '#6D7FA8', '#93A8FF', '#D8D3C7', '#FF6A3D', '#6D7FA8', '#93A8FF', '#D8D3C7'];
foreach ($leftDots as $i => [$x, $y]) {
    $diag .= '<rect x="' . ($x + 10) . '" y="' . ($y + 6) . '" width="46" height="34" rx="6" fill="#1A1F29" stroke="#2A3140"/>';
    $diag .= '<rect x="' . $x . '" y="' . $y . '" width="46" height="34" rx="6" fill="#14171D" stroke="' . $cols[$i] . '" stroke-opacity=".75" stroke-width="1.4"/>';
    $diag .= '<line x1="' . ($x + 8) . '" y1="' . ($y + 13) . '" x2="' . ($x + 30) . '" y2="' . ($y + 13) . '" stroke="#3A4356" stroke-width="2.5" stroke-linecap="round"/>';
    $diag .= '<line x1="' . ($x + 8) . '" y1="' . ($y + 21) . '" x2="' . ($x + 22) . '" y2="' . ($y + 21) . '" stroke="#3A4356" stroke-width="2.5" stroke-linecap="round"/>';
    $diag .= '<path d="M' . ($x + 52) . ' ' . ($y + 17) . ' C' . ($x + 100) . ' ' . ($y + 17) . ' 230 154 268 154" fill="none" stroke="rgba(241,237,228,.16)" stroke-width="1.2"/>';
}
// hub 1
$diag .= '<circle cx="292" cy="154" r="34" fill="#14171D" stroke="#93A8FF" stroke-width="1.5"/><circle cx="292" cy="154" r="22" fill="none" stroke="#93A8FF" stroke-opacity=".35" stroke-width="1.2" stroke-dasharray="3 4"/><circle cx="292" cy="154" r="6" fill="#93A8FF"/>';
$diag .= '<text x="292" y="214" font-family="Consolas" font-size="11.5" fill="#8B90A0" text-anchor="middle" letter-spacing="1">ХАБ · КОНСОЛИДАЦИЯ</text>';
$diag .= '<path d="M330 154 L392 154" stroke="#FF6A3D" stroke-width="1.6" marker-end="url(#arr)"/>';
// trailer
$diag .= '<rect x="392" y="92" width="560" height="124" rx="14" fill="#14171D" stroke="rgba(241,237,228,.28)" stroke-width="1.5"/>';
for ($i = 0; $i < 7; $i++) {
    $px = 404 + $i * 77;
    $diag .= '<rect x="' . $px . '" y="104" width="69" height="100" rx="7" fill="' . (['#1E2634', '#212A3A', '#1B2230'][$i % 3]) . '" stroke="#2E3A50" stroke-width="1"/>';
    $diag .= '<rect x="' . ($px + 10) . '" y="150" width="49" height="44" rx="4" fill="#27324A"/>';
    $diag .= '<line x1="' . ($px + 12) . '" y1="122" x2="' . ($px + 44) . '" y2="122" stroke="#46557A" stroke-width="3" stroke-linecap="round"/>';
    $diag .= '<line x1="' . ($px + 12) . '" y1="132" x2="' . ($px + 32) . '" y2="132" stroke="#37445F" stroke-width="3" stroke-linecap="round"/>';
}
$diag .= '<path d="M952 118 L1002 118 C1018 118 1028 130 1028 146 L1028 196 L952 196 Z" fill="#1A1F29" stroke="rgba(241,237,228,.28)" stroke-width="1.5"/>';
$diag .= '<path d="M966 130 L996 130 L1008 152 L966 152 Z" fill="#2B3752"/>';
$diag .= '<circle cx="454" cy="228" r="15" fill="#0C0E11" stroke="#8B90A0" stroke-width="3"/><circle cx="520" cy="228" r="15" fill="#0C0E11" stroke="#8B90A0" stroke-width="3"/><circle cx="860" cy="228" r="15" fill="#0C0E11" stroke="#8B90A0" stroke-width="3"/><circle cx="926" cy="228" r="15" fill="#0C0E11" stroke="#8B90A0" stroke-width="3"/><circle cx="1000" cy="228" r="15" fill="#0C0E11" stroke="#8B90A0" stroke-width="3"/>';
$diag .= '<text x="672" y="76" font-family="Bahnschrift" font-weight="600" font-size="19" fill="#F1EDE4" text-anchor="middle">Магистраль Москва → Екатеринбург</text>';
$diag .= '<text x="672" y="60" font-family="Consolas" font-size="11.5" fill="#FF6A3D" text-anchor="middle" letter-spacing="1">ЗАГРУЗКА 96% · ОТПРАВЛЕНИЕ КАЖДЫЕ 6 ЧАСОВ · 2 780 КМ</text>';
$diag .= '<path d="M1006 154 L1104 154" stroke="#FF6A3D" stroke-width="1.6"/>';
// hub 2 + right parcels
$diag .= '<circle cx="1134" cy="154" r="28" fill="#14171D" stroke="#FF6A3D" stroke-width="1.5"/><circle cx="1134" cy="154" r="5" fill="#FF6A3D"/>';
$diag .= '<text x="1134" y="206" font-family="Consolas" font-size="11.5" fill="#8B90A0" text-anchor="middle" letter-spacing="1">ХАБ · РАЗВОЗ</text>';
$rightDots = [[1244, 30], [1330, 62], [1400, 26], [1262, 108], [1364, 128], [1416, 96], [1250, 190], [1340, 206], [1410, 178], [1300, 258], [1382, 250]];
$cols2 = ['#93A8FF', '#D8D3C7', '#FF6A3D', '#6D7FA8', '#93A8FF', '#D8D3C7', '#FF6A3D', '#93A8FF', '#6D7FA8', '#D8D3C7', '#93A8FF'];
foreach ($rightDots as $i => [$x, $y]) {
    $diag .= '<path d="M1160 154 C1200 154 ' . ($x - 60) . ' ' . ($y + 17) . ' ' . ($x - 10) . ' ' . ($y + 17) . '" fill="none" stroke="rgba(241,237,228,.16)" stroke-width="1.2"/>';
    $diag .= '<rect x="' . $x . '" y="' . $y . '" width="42" height="32" rx="6" fill="#14171D" stroke="' . $cols2[$i] . '" stroke-opacity=".75" stroke-width="1.4"/>';
    $diag .= '<line x1="' . ($x + 8) . '" y1="' . ($y + 12) . '" x2="' . ($x + 28) . '" y2="' . ($y + 12) . '" stroke="#3A4356" stroke-width="2.5" stroke-linecap="round"/>';
    $diag .= '<line x1="' . ($x + 8) . '" y1="' . ($y + 20) . '" x2="' . ($x + 20) . '" y2="' . ($y + 20) . '" stroke="#3A4356" stroke-width="2.5" stroke-linecap="round"/>';
}
$diag .= '<defs><marker id="arr" markerWidth="8" markerHeight="8" refX="6" refY="4" orient="auto"><path d="M0 0 L8 4 L0 8 Z" fill="#FF6A3D"/></marker></defs></svg>';

$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">03 — Решение</div>';
$s .= '<div class="s03-head"><h1 class="t">Собираем сборные грузы<br>в регулярные магистрали</h1>';
$s .= '<p class="sub">Один рейс вместо восьми недогруженных фур. Отправитель платит меньше, перевозчик едет с полной загрузкой, получатель знает окно доставки.</p></div>';
$s .= '<div class="s03-diagram">' . $diag . '</div>';
$s .= '<div class="s03-steps">';
$steps = [
    ['01', 'Консолидация на хабе', 'Свозим паллеты 10–40 отправителей на ближайший хаб: 1 200 паллетомест в сутки.'],
    ['02', 'Магистраль по расписанию', 'Рейс уходит каждые 6 часов с загрузкой 94–98%. Ставка для клиента фиксируется заранее.'],
    ['03', 'Развоз и трекинг', 'Последняя миля до двери за 24–48 часов. Каждая паллета сканируется трижды за путь.'],
];
foreach ($steps as $st) {
    $s .= '<div class="st"><i>' . $st[0] . '</i><div><b>' . $st[1] . '</b><p>' . $st[2] . '</p></div></div>';
}
$s .= '</div></div>' . foot('03') . '</div>';
$slides['s03'] = $s;

/* ---------------- S04 PRODUCT UI ---------------- */
$menuIcons = '<svg width="13" height="13" viewBox="0 0 13 13"><rect x="1" y="1" width="4.5" height="4.5" rx="1" fill="none" stroke="currentColor"/><rect x="7.5" y="1" width="4.5" height="4.5" rx="1" fill="none" stroke="currentColor"/><rect x="1" y="7.5" width="4.5" height="4.5" rx="1" fill="none" stroke="currentColor"/><rect x="7.5" y="7.5" width="4.5" height="4.5" rx="1" fill="none" stroke="currentColor"/></svg>';
$rows = [
    ['M-2481', 'Москва → Казань', '12 / 14 т', '48 500 ₽', 'ИП Ковалёв А.', 'way', 'В пути · 78%'],
    ['M-2480', 'Москва → Екатеринбург', '19 / 20 т', '61 200 ₽', 'ООО «Транс-Урал»', 'load', 'Погрузка · док 2'],
    ['M-2478', 'Санкт-Петербург → Москва', '9 / 12 т', '39 800 ₽', 'ИП Смирнов Д.', 'done', 'Доставлено · 11:42'],
    ['M-2477', 'Москва → Самара', '14 / 14 т', '47 100 ₽', 'ООО «Вектор»', 'way', 'В пути · 42%'],
    ['M-2475', 'Казань → Уфа', '7 / 10 т', '28 400 ₽', 'ИП Галеев Р.', 'done', 'Завершён · вчера'],
];
$tableRows = '';
foreach ($rows as $r) {
    $tableRows .= '<tr><td class="id">' . $r[0] . '</td><td class="route"><b>' . $r[1] . '</b><span>сборный · 0,5 лот</span></td><td>' . $r[2] . '</td><td>' . $r[3] . '</td><td>' . $r[4] . '</td><td><span class="stt ' . $r[5] . '">' . $r[6] . '</span></td></tr>';
}
$loads = [['Москва → Казань', 91, 0], ['Москва → Екатеринбург', 96, 1], ['СПб → Москва', 88, 0], ['Москва → Самара', 94, 0], ['Казань → Уфа', 73, 0]];
$loadHtml = '';
foreach ($loads as $l) {
    $loadHtml .= '<div class="ld' . ($l[2] ? ' hot' : '') . '"><div class="r"><span>' . $l[0] . '</span><b>' . $l[1] . '%</b></div><div class="bar"><i style="width:' . $l[1] . '%"></i></div></div>';
}
$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">04 — Продукт</div>';
$s .= '<h1 class="t">Один экран вместо десяти чатов</h1>';
$s .= '<div class="ui-window"><div class="ui-bar"><i></i><i></i><i></i><span>app.marshrut.ru/dispatch — доска отгрузок</span></div>';
$s .= '<div class="ui-body"><div class="ui-side">';
$s .= '<div class="cap">Операции</div>';
$items = [['Доска отгрузок', 1], ['Линии и рейсы', 0], ['Перевозчики', 0], ['Тарифы', 0], ['Документы', 0], ['Отчёты', 0]];
foreach ($items as $it) {
    $s .= '<div class="it' . ($it[1] ? ' on' : '') . '">' . $menuIcons . $it[0] . '</div>';
}
$s .= '<div class="cap">Доступ</div><div class="it">' . $menuIcons . 'Компания</div><div class="it">' . $menuIcons . 'Права и роли</div>';
$s .= '<div class="me"><div class="av">АЛ</div><div><b>Алексей К.</b><span>старший диспетчер</span></div></div>';
$s .= '</div><div class="ui-main">';
$s .= '<div class="ui-h"><div style="display:flex;align-items:center"><b>Доска отгрузок</b><span class="date">сегодня, 14 марта</span></div><span class="new">+ Новая заявка</span></div>';
$s .= '<div class="ui-kpis"><div class="ui-kpi"><span>В пути</span><b>14 <small>рейсов</small></b></div><div class="ui-kpi"><span>Ждут погрузки</span><b>6 <small>рейсов</small></b></div><div class="ui-kpi"><span>Свободно</span><b>9 <small>паллетомест</small></b></div></div>';
$s .= '<table class="ui-t"><thead><tr><th>№</th><th>Маршрут</th><th>Груз</th><th>Ставка</th><th>Перевозчик</th><th>Статус</th></tr></thead><tbody>' . $tableRows . '</tbody></table>';
$s .= '</div><div class="ui-load"><h5>Загрузка линий сегодня</h5>' . $loadHtml;
$s .= '<div class="legend">Целевая загрузка — от 92%.<br>Ниже 85% рейс не запускаем: переносим на следующее окно.</div></div>';
$s .= '</div></div>';
$s .= '<div class="ui-side-notes">';
$calls = [
    ['01', 'Фиксированная ставка', 'Ставка закрепляется в момент брони и не меняется в день погрузки — ни для клиента, ни для перевозчика.'],
    ['02', 'Трек по паллетоместам', 'Скан на хабе, подтверждение от водителя, приёмка получателем. Видно каждую паллету, а не «машину целиком».'],
    ['03', 'Закрывающие в один клик', 'УПД, акт и счёт-фактура уходят в ЭДО автоматически. Бухгалтерии не нужно собирать сканы из почты.'],
];
foreach ($calls as $c) {
    $s .= '<div class="call"><div class="n"><i>' . $c[0] . '</i></div><b>' . $c[1] . '</b><p>' . $c[2] . '</p></div>';
}
$s .= '<p class="note" style="margin-top:14px;line-height:1.5">Интерфейс — концепт продукта. Иллюстрация для питч-дека.</p>';
$s .= '</div></div>' . foot('04') . '</div>';
$slides['s04'] = $s;

/* ---------------- S05 UNIT ECONOMICS ---------------- */
// stacked bar
$bar = '<svg width="840" height="118" viewBox="0 0 840 118">';
$bar .= '<g stroke="rgba(241,237,228,.1)" stroke-width="1"><line x1="0" y1="86" x2="820" y2="86"/><line x1="0" y1="86" x2="0" y2="94"/><line x1="205" y1="86" x2="205" y2="94"/><line x1="410" y1="86" x2="410" y2="94"/><line x1="615" y1="86" x2="615" y2="94"/><line x1="820" y1="86" x2="820" y2="94"/></g>';
$ticks = [[0, '0'], [205, '50'], [410, '100'], [615, '150'], [820, '200 тыс. ₽']];
foreach ($ticks as $t) {
    $bar .= '<text x="' . $t[0] . '" y="112" font-family="Consolas" font-size="11" fill="#5F6577" text-anchor="' . ($t[0] == 820 ? 'end' : ($t[0] == 0 ? 'start' : 'middle')) . '">' . $t[1] . '</text>';
}
$segs = [[128000, '#5C6E96', '128 000'], [19000, '#8B90A0', ''], [6400, '#6B7180', ''], [8200, '#3D4658', ''], [52400, '#FF6A3D', '52 400']];
$scale = 820 / 214000;
$x = 0;
foreach ($segs as $sg) {
    $w = $sg[0] * $scale;
    $bar .= '<rect x="' . round($x, 1) . '" y="38" width="' . round($w, 1) . '" height="48" fill="' . $sg[1] . '"/>';
    if ($sg[2]) {
        $bar .= '<text x="' . round($x + $w / 2, 1) . '" y="26" font-family="Consolas" font-size="13" fill="' . ($sg[1] === '#FF6A3D' ? '#FF8B65' : '#D8D3C7') . '" text-anchor="middle">' . $sg[2] . ' ₽</text>';
    }
    $x += $w;
}
$bar .= '<line x1="' . round(214000 * $scale, 1) . '" y1="30" x2="' . round(214000 * $scale, 1) . '" y2="92" stroke="#F1EDE4" stroke-width="1.5"/>';
$bar .= '</svg>';

$sens = '';
$sensRows = [['100%', 57800, 1], ['96%', 52400, 1], ['88%', 33600, 0], ['80%', 14900, 0]];
foreach ($sensRows as $sr) {
    $w = round($sr[1] / 57800 * 100);
    $sens .= '<div class="row' . ($sr[2] ? ' hi' : '') . '"><span class="q">' . $sr[0] . '</span><div class="bar"><i style="width:' . $w . '%"></i></div><span class="v">' . number_format($sr[1], 0, ',', ' ') . ' ₽</span></div>';
}

$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">05 — Экономика</div>';
$s .= '<h1 class="t">Экономика рейса: 52 400 ₽ маржи при загрузке 96%</h1>';
$s .= '<div class="s05-grid"><div class="s05-left">';
$s .= '<div class="cap"><b>Из чего состоит выручка одного рейса</b><span class="note">маршрут Москва → Екатеринбург · 20 т · 96%</span></div>';
$s .= $bar;
$s .= '<div class="leg">';
$legs = [
    ['#5C6E96', 'Оплата перевозчику', '128 000 ₽', '59,8%'],
    ['#8B90A0', 'Хаб, погрузка и доки', '19 000 ₽', '8,9%'],
    ['#6B7180', 'Страхование и эквайринг', '6 400 ₽', '3,0%'],
    ['#3D4658', 'Привлечение клиента (CAC)', '8 200 ₽', '3,8%'],
    ['#FF6A3D', 'Маржинальная прибыль', '52 400 ₽', '24,5%'],
];
foreach ($legs as $i => $lg) {
    $cls = $i === 4 ? ' style="color:#F1EDE4;font-weight:600"' : '';
    $s .= '<div class="' . ($i === 4 ? 'tot' : '') . '" style="display:contents"><span' . $cls . '><span class="dot" style="background:' . $lg[0] . '"></span>' . $lg[1] . '</span><span class="v"' . $cls . '>' . $lg[2] . '</span><span class="p"' . $cls . '>' . $lg[3] . '</span></div>';
}
$s .= '</div>';
$s .= '<div class="s05-foot"><div><b>1,6 рейса</b><span>CAC окупается уже на втором рейсе клиента</span></div><div><b>610 000 ₽</b><span>LTV клиента за 14 месяцев работы</span></div><div><b>7,3×</b><span>отношение LTV к CAC по когорте 2025</span></div></div>';
$s .= '</div><div class="s05-right"><div class="panel" style="padding:28px 28px">';
$s .= '<div class="cap" style="display:flex;justify-content:space-between;align-items:baseline;margin-bottom:6px"><b style="font-family:var(--disp);font-weight:600;font-size:19px">Чувствительность к загрузке</b></div>';
$s .= '<p class="note" style="margin-bottom:14px">маржа на рейс при разной загрузке фуры</p>';
$s .= '<div class="sens">' . $sens . '</div>';
$s .= '<p style="font-size:14px;line-height:1.5;color:var(--mut);margin-top:16px">Каждое недогруженное паллетоместо стоит около <b style="color:var(--fg)">2 300 ₽</b> маржи. Поэтому линии планируются волнами, а свободные места продаются со скидкой до 40%.</p>';
$s .= '</div></div></div></div>' . foot('05') . '</div>';
$slides['s05'] = $s;

/* ---------------- S06 TRACTION ---------------- */
$vals = [64, 92, 130, 178, 236, 310, 402, 520, 660, 830, 1040, 1290, 1620, 2010, 2480, 3010, 3650, 4380];
$labels = ['янв 25', 'фев', 'мар', 'апр', 'май', 'июн', 'июл', 'авг', 'сен', 'окт', 'ноя', 'дек', 'янв 26', 'фев', 'мар', 'апр', 'май', 'июн'];
$chart = '<svg width="926" height="400" viewBox="0 0 926 400">';
// grid
foreach ([0, 1000, 2000, 3000, 4000] as $g) {
    $y = 330 - $g / 4500 * 280;
    $chart .= '<line x1="52" y1="' . $y . '" x2="920" y2="' . $y . '" stroke="rgba(241,237,228,.09)" stroke-width="1"/>';
    $chart .= '<text x="42" y="' . ($y + 4) . '" font-family="Consolas" font-size="11" fill="#5F6577" text-anchor="end">' . ($g === 0 ? '0' : number_format($g, 0, ',', ' ')) . '</text>';
}
$chart .= '<text x="0" y="14" font-family="Consolas" font-size="11" fill="#5F6577" letter-spacing="1">РЕЙСОВ В МЕСЯЦ</text>';
$bw = 27; $gap = 21; $x0 = 62;
foreach ($vals as $i => $v) {
    $h = $v / 4500 * 280;
    $x = $x0 + $i * ($bw + $gap);
    $fill = $i === count($vals) - 1 ? '#FF6A3D' : ($i >= 15 ? '#7A8AA8' : '#39445A');
    $chart .= '<rect x="' . $x . '" y="' . round(330 - $h, 1) . '" width="' . $bw . '" height="' . round($h, 1) . '" rx="3" fill="' . $fill . '"/>';
    if (in_array($i, [0, 3, 6, 9, 12, 15, 17])) {
        $chart .= '<text x="' . ($x + $bw / 2) . '" y="352" font-family="Consolas" font-size="10.5" fill="#8B90A0" text-anchor="' . ($i === 17 ? 'end' : 'middle') . '">' . $labels[$i] . '</text>';
    }
}
$chart .= '<text x="' . ($x0 + 17 * ($bw + $gap) + $bw / 2) . '" y="' . round(330 - 4380 / 4500 * 280 - 10, 1) . '" font-family="Bahnschrift" font-weight="600" font-size="18" fill="#FF6A3D" text-anchor="end">4 380</text>';
$chart .= '<line x1="0" y1="330" x2="920" y2="330" stroke="rgba(241,237,228,.25)" stroke-width="1"/>';
// annotation 1: oct 2025 -> index 9
$ax = $x0 + 9 * ($bw + $gap) + $bw / 2;
$chart .= '<line x1="' . $ax . '" y1="96" x2="' . $ax . '" y2="' . (330 - 830 / 4500 * 280 - 8) . '" stroke="#93A8FF" stroke-width="1" stroke-dasharray="3 3"/>';
$chart .= '<text x="' . ($ax + 8) . '" y="84" font-family="Segoe UI" font-size="12.5" fill="#B9C6FF">Запуск регулярных линий на Урал</text>';
$chart .= '<text x="' . ($ax + 8) . '" y="100" font-family="Consolas" font-size="10.5" fill="#6F7CA8">окт 2025 · 14 направлений</text>';
// annotation 2: feb 2026 -> index 13
$bx = $x0 + 13 * ($bw + $gap) + $bw / 2;
$chart .= '<line x1="' . $bx . '" y1="168" x2="' . $bx . '" y2="' . (330 - 2010 / 4500 * 280 - 8) . '" stroke="#93A8FF" stroke-width="1" stroke-dasharray="3 3"/>';
$chart .= '<text x="' . ($bx - 10) . '" y="152" font-family="Segoe UI" font-size="12.5" fill="#B9C6FF" text-anchor="end">Интеграция 1С:УТ и ЭДО</text>';
$chart .= '<text x="' . ($bx - 10) . '" y="168" font-family="Consolas" font-size="10.5" fill="#6F7CA8" text-anchor="end">фев 2026 · сделки ускорились в 1,7 раза</text>';
$chart .= '</svg>';

$kpis = [
    ['GMV, run-rate', '1,24', 'млрд ₽', 'июнь 2026, факт'],
    ['Рейсов в месяц', '4 380', '', 'рост ×68 за 18 месяцев'],
    ['Активных контрагентов', '214', '', '46 — на годовых контрактах'],
    ['Повторные отгрузки', '86%', '', 'доля выручки от вернувшихся клиентов'],
    ['NPS отправителей', '68', '', 'замер после доставки, март 2026'],
    ['LTV / CAC', '7,3×', '', 'средняя когорта 2025 года'],
];
$kpiHtml = '';
foreach ($kpis as $k) {
    $kpiHtml .= '<div class="s06-kpi"><span>' . $k[0] . '</span><b>' . $k[1] . ($k[2] ? '<em>' . $k[2] . '</em>' : '') . '</b><small>' . $k[3] . '</small></div>';
}
$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">06 — Трекшн</div>';
$s .= '<h1 class="t">18 месяцев: от 64 рейсов до 4 380 в месяц</h1>';
$s .= '<div class="s06-grid"><div>' . $chart . '<p class="note" style="margin-top:10px">Число выполненных рейсов по месяцам. Данные внутренней отчётности на 30 июня 2026.</p></div><div>' . $kpiHtml . '</div></div>';
$s .= '</div>' . foot('06') . '</div>';
$slides['s06'] = $s;

/* ---------------- S07 MARKET ---------------- */
$since = [148, 163, 181, 198, 214, 232, 251];
$years = ['2022', '2023', '2024', '2025', '2026E', '2027E', '2028E'];
$mchart = '<svg width="700" height="340" viewBox="0 0 700 340">';
$mchart .= '<text x="0" y="12" font-family="Consolas" font-size="11" fill="#5F6577" letter-spacing="1">ОБЪЁМ LTL-СЕГМЕНТА, МЛРД ₽</text>';
$maxV = 280;
foreach ([0, 100, 200] as $g) {
    $y = 280 - $g / $maxV * 230;
    $mchart .= '<line x1="34" y1="' . $y . '" x2="690" y2="' . $y . '" stroke="rgba(241,237,228,.09)"/>';
    $mchart .= '<text x="26" y="' . ($y + 4) . '" font-family="Consolas" font-size="10.5" fill="#5F6577" text-anchor="end">' . $g . '</text>';
}
foreach ($since as $i => $v) {
    $h = $v / $maxV * 230;
    $x = 52 + $i * 90;
    $fill = $i < 4 ? '#5C6E96' : ($i === 4 ? '#93A8FF' : '#3B4763');
    $mchart .= '<rect x="' . $x . '" y="' . round(280 - $h, 1) . '" width="52" height="' . round($h, 1) . '" rx="3" fill="' . $fill . '"/>';
    $mchart .= '<text x="' . ($x + 26) . '" y="' . round(280 - $h - 8, 1) . '" font-family="Consolas" font-size="12" fill="' . ($i === 4 ? '#F1EDE4' : '#A6ADBC') . '" text-anchor="middle">' . $v . '</text>';
    $mchart .= '<text x="' . ($x + 26) . '" y="300" font-family="Consolas" font-size="11" fill="#8B90A0" text-anchor="middle">' . $years[$i] . '</text>';
}
// CAGR bracket
$mchart .= '<path d="M100 60 C100 34 200 26 300 26 L520 26" fill="none" stroke="rgba(241,237,228,.3)" stroke-width="1" stroke-dasharray="2 4"/>';
$mchart .= '<path d="M520 26 C620 26 680 34 680 52" fill="none" stroke="#FF6A3D" stroke-width="1.2"/>';
$mchart .= '<text x="580" y="62" font-family="Bahnschrift" font-weight="600" font-size="19" fill="#FF6A3D" text-anchor="end">CAGR 9,2%</text>';
$mchart .= '</svg>';

$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">07 — Рынок</div>';
$s .= '<h1 class="t">SAM — 214 млрд ₽: LTL растёт быстрее рынка</h1>';
$s .= '<div class="s07-grid"><div class="funnel">';
$fr = [
    ['TAM', 'Автомобильные перевозки России', '1 840', 'млрд ₽', 100, '', 'Весь рынок коммерческих автоперевозок, 2026E.'],
    ['SAM', 'Сборные грузы (LTL)', '214', 'млрд ₽', 46, 'sam', '11,6% рынка. Сегмент растёт на 9,2% в год вслед за e-commerce и дроблением поставок.'],
    ['SOM', 'Цель «Маршрута» к 2028 году', '6,4', 'млрд ₽', 15, 'som', '3% SAM. Достигается за счёт 120 регулярных линий в 38 городах.'],
];
foreach ($fr as $f) {
    $s .= '<div class="f-row ' . $f[5] . '"><div class="f-top"><b>' . $f[0] . ' — ' . $f[1] . '</b><span class="val">' . $f[2] . '<small>' . $f[3] . '</small></span></div><div class="track"><i style="width:' . $f[4] . '%"></i></div><p>' . $f[6] . '</p></div>';
}
$s .= '<div class="drivers"><div><b>+24%</b><span>рост e-commerce в 2025 — главный драйвер сборных отправлений</span></div><div><b>−11%</b><span>дефицит водителей к 2024 году толкает перевозчиков к консолидации</span></div><div><b>14%</b><span>доля топ-10 игроков в LTL — рынок фрагментирован и ждёт консолидатора</span></div></div>';
$s .= '</div><div>' . $mchart;
$s .= '<p class="note" style="margin-top:16px;line-height:1.6">Источники: Росстат, АСМАП, Infoline, оценка «Маршрут» на основе данных о 1 100 крупнейших отправителях. 2026–2028 — прогноз.</p>';
$s .= '</div></div></div>' . foot('07') . '</div>';
$slides['s07'] = $s;

/* ---------------- S08 COMPETITION ---------------- */
$matrix = '<svg width="620" height="520" viewBox="0 0 620 520">';
$matrix .= '<rect x="40" y="10" width="530" height="440" fill="none" stroke="rgba(241,237,228,.14)"/>';
$matrix .= '<line x1="305" y1="10" x2="305" y2="450" stroke="rgba(241,237,228,.08)"/><line x1="40" y1="230" x2="570" y2="230" stroke="rgba(241,237,228,.08)"/>';
$matrix .= '<text x="64" y="40" font-family="Consolas" font-size="11" fill="#4E5566" letter-spacing="1">ПРОЕКТНЫЕ ПЕРЕВОЗКИ</text>';
$matrix .= '<text x="328" y="40" font-family="Consolas" font-size="11" fill="#6C7590" letter-spacing="1">ЦИФРОВЫЕ СЕРВИСЫ</text>';
$matrix .= '<text x="64" y="254" font-family="Consolas" font-size="11" fill="#4E5566" letter-spacing="1">БИРЖИ</text>';
$matrix .= '<text x="328" y="254" font-family="Consolas" font-size="11" fill="#6C7590" letter-spacing="1">ПОЛНЫЙ СЕРВИС</text>';
// axis arrows
$matrix .= '<line x1="40" y1="482" x2="572" y2="482" stroke="#8B90A0" stroke-width="1.2"/><path d="M564 477 L573 482 L564 487" fill="none" stroke="#8B90A0" stroke-width="1.2"/>';
$matrix .= '<text x="570" y="504" font-family="Segoe UI" font-size="13" fill="#8B90A0" text-anchor="end">Цифровизация процесса →</text>';
$matrix .= '<line x1="22" y1="450" x2="22" y2="12" stroke="#8B90A0" stroke-width="1.2"/><path d="M17 20 L22 11 L27 20" fill="none" stroke="#8B90A0" stroke-width="1.2"/>';
$matrix .= '<text x="14" y="230" font-family="Segoe UI" font-size="13" fill="#8B90A0" text-anchor="middle" transform="rotate(-90 14 230)">Сервис для отправителя →</text>';
// competitors
$dots = [
    [150, 132, 42, '#3A4558', 'Классические 3PL', 150, 196, 'middle'],
    [168, 352, 34, '#3A4558', 'Крупные автоперевозчики', 168, 404, 'middle'],
    [352, 388, 30, '#3A4558', 'Биржи и агрегаторы', 352, 436, 'middle'],
    [256, 226, 26, '#3A4558', 'Региональные сборщики', 256, 270, 'middle'],
    [470, 282, 34, '#3A4558', 'Цифровые экспедиторы', 470, 334, 'middle'],
];
foreach ($dots as $d) {
    $matrix .= '<circle cx="' . $d[0] . '" cy="' . $d[1] . '" r="' . $d[2] . '" fill="' . $d[3] . '" stroke="#4A5568"/>';
    $matrix .= '<text x="' . $d[5] . '" y="' . $d[6] . '" font-family="Segoe UI" font-size="13" fill="#A9B2C4" text-anchor="' . $d[7] . '">' . $d[4] . '</text>';
}
// marshrut
$matrix .= '<circle cx="492" cy="112" r="52" fill="rgba(255,106,61,.14)"/><circle cx="492" cy="112" r="42" fill="#FF6A3D"/>';
$matrix .= '<text x="492" y="119" font-family="Bahnschrift" font-weight="700" font-size="19" fill="#17120F" text-anchor="middle">М</text>';
$matrix .= '<text x="466" y="60" font-family="Bahnschrift" font-weight="600" font-size="19" fill="#FF8B65" text-anchor="middle">МАРШРУТ</text>';
$matrix .= '<text x="420" y="196" font-family="Consolas" font-size="11" fill="#FF8B65" text-anchor="middle" letter-spacing="1">СТАВКА + ТРЕК + ДОКИ</text>';
$matrix .= '</svg>';

$advs = [
    ['01', 'Фиксированная ставка на 14 дней', 'Клиент видит цену перевозки в момент брони. Разницу с фактической себестоимостью рейса берёт на себя «Маршрут».'],
    ['02', '38 регулярных направлений', 'Отправление каждые 6 часов, включая ночные окна. На топ-10 линиях — два рейса в сутки.'],
    ['03', 'Трек на уровне паллетоместа', 'Не «машина выехала», а скан каждой паллеты на трёх контрольных точках и фотофиксация спорных случаев.'],
    ['04', 'Собственная хабовая инфраструктура', '1 200 паллетомест в сутки в Москве и 420 — в Екатеринбурге. Доки в собственности, а не в аренде у перевозчика.'],
];
$advHtml = '';
foreach ($advs as $a) {
    $advHtml .= '<div class="adv"><i>' . $a[0] . '</i><div><b>' . $a[1] . '</b><p>' . $a[2] . '</p></div></div>';
}
$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">08 — Конкуренция</div>';
$s .= '<h1 class="t">На рынке нет игрока, который закрывает<br>и ставку, и сервис</h1>';
$s .= '<div class="s08-grid"><div>' . $matrix . '<p class="note" style="margin-top:2px">Оценка «Маршрут» по публичным данным и 24 интервью с отправителями, февраль–март 2026. Размер круга — выручка LTL-направления.</p></div><div>' . $advHtml . '</div></div>';
$s .= '</div>' . foot('08') . '</div>';
$slides['s08'] = $s;

/* ---------------- S09 TEAM ---------------- */
$people = [
    ['АЛ', 'CEO', 'Артём Лебедев', '8 лет в логистике. Запускал магистральные направления в федеральном 3PL: 22 линии, 1,1 млрд ₽ выручки. Дважды собирал операционные команды с нуля.'],
    ['КВ', 'COO', 'Ксения Веденеева', '10 лет в операционной логистике: сортировочные хабы, последняя миля, служба доставки региональной розничной сети. В подчинении было до 400 человек.'],
    ['ТА', 'CTO', 'Тимур Асланов', '7 лет в продуктах для маркетплейсов и логистики. Высоконагруженные сервисы, интеграции WMS/TMS/1С, ЭДО. До «Маршрута» — тимлид платформы складской автоматизации.'],
];
$teamHtml = '';
foreach ($people as $p) {
    $teamHtml .= '<div class="person"><div class="mono-av">' . $p[0] . '</div><div><div class="role">' . $p[1] . '</div><b class="name">' . $p[2] . '</b><p>' . $p[3] . '</p></div></div>';
}
$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">09 — Команда</div>';
$s .= '<h1 class="t">Команда, которая уже возила и строила логистику</h1>';
$s .= '<div class="s09-grid"><div>' . $teamHtml . '</div><div class="s09-side">';
$s .= '<div class="panel"><h5>Штат на июнь 2026</h5><div class="big">25</div><p>человек: 11 в продукте и разработке, 9 в операциях, 5 в продажах и партнёрствах</p></div>';
$s .= '<div class="panel"><h5>Советники</h5><ul>';
$s .= '<li>Экс-директор по логистике федеральной розничной сети<span>20 лет в управлении цепями поставок</span></li>';
$s .= '<li>Партнёр логистического венчурного фонда<span>инвестиции в транспорте и складской робототехнике</span></li>';
$s .= '<li>Основатель регионального 3PL-оператора, Урал<span>операционный партнёр по выходу в Сибирь</span></li>';
$s .= '</ul></div></div></div>';
$s .= '<div class="s09-band"><span><b>Основаны</b> в 2024 году, Москва</span><span><b>Офисы</b> Москва · Казань · Екатеринбург</span><span><b>Принцип найма:</b> только люди с операционным опытом в логистике или B2B-продуктах</span></div>';
$s .= '</div>' . foot('09') . '</div>';
$slides['s09'] = $s;

/* ---------------- S10 THE ASK ---------------- */
$fundBar = '<svg width="700" height="40" viewBox="0 0 700 40">';
$fundSegs = [[46, '#FF6A3D'], [27, '#93A8FF'], [17, '#5C6E96'], [10, '#39445A']];
$fx = 0;
foreach ($fundSegs as $fs) {
    $fw = 700 * $fs[0] / 100;
    $fundBar .= '<rect x="' . round($fx, 1) . '" y="4" width="' . round($fw - 3, 1) . '" height="30" rx="3" fill="' . $fs[1] . '"/>';
    if ($fs[0] >= 10) {
        $fundBar .= '<text x="' . round($fx + 12, 1) . '" y="25" font-family="Consolas" font-size="13" font-weight="700" fill="' . ($fs[1] === '#39445A' || $fs[1] === '#5C6E96' ? '#DCE0EA' : '#12151A') . '">' . $fs[0] . '%</text>';
    }
    $fx += $fw;
}
$fundBar .= '</svg>';
$uses = [
    ['#FF6A3D', 'Оборотный капитал линий', '69,0 млн ₽', 'запуск 12 новых направлений и оплата перевозчикам до сбора выручки'],
    ['#93A8FF', 'Продукт и интеграции', '40,5 млн ₽', 'WMS/TMS-коннекторы, мобильное приложение водителя, трекинг паллет'],
    ['#5C6E96', 'Продажи и партнёрства', '25,5 млн ₽', 'отдел отраслевых продаж и пилоты с крупными отправителями'],
    ['#39445A', 'Резерв', '15,0 млн ₽', 'буфер на кассовые разрывы и сезонные пики'],
];
$useHtml = '';
foreach ($uses as $u) {
    $useHtml .= '<div class="use-row"><div class="l"><b><span class="dot" style="display:inline-block;width:9px;height:9px;border-radius:2px;background:' . $u[0] . ';margin-right:10px"></span>' . $u[1] . '</b><span style="padding-left:19px;display:block;margin-top:2px">' . $u[3] . '</span></div><div class="r">' . $u[2] . '<small>' . '' . '</small></div></div>';
}
$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">10 — Раунд A</div>';
$s .= '<h1 class="t">150 млн ₽ на 12 новых линий и выход на Урал</h1>';
$s .= '<div class="s10-grid"><div>';
$s .= '<div style="display:flex;justify-content:space-between;align-items:baseline;margin-bottom:10px"><b style="font-family:var(--disp);font-weight:600;font-size:19px">Структура сделки</b><span class="note">оценка pre-money 900 млн ₽ · 14,3% доли</span></div>';
$s .= $fundBar;
$s .= '<div style="margin-top:14px">' . $useHtml . '</div>';
$s .= '</div><div>';
$s .= '<div style="display:flex;justify-content:space-between;align-items:baseline;margin-bottom:18px"><b style="font-family:var(--disp);font-weight:600;font-size:19px">Куда идём</b><span class="note">целевые показатели</span></div>';
$s .= '<div class="mile"><div class="when">III квартал 2026</div><b>60 линий · GMV 1,8 млрд ₽</b><p>Запуск 12 новых направлений, второй хаб в Екатеринбурге на 420 паллетомест.</p></div>';
$s .= '<div class="mile"><div class="when">II квартал 2027</div><b>Урал и Сибирь · GMV 3,4 млрд ₽</b><p>Хабы в Тюмени и Новосибирске, 90 линий, выход на операционную безубыточность.</p></div>';
$s .= '<div class="mile"><div class="when">2028 год</div><b>120 линий · GMV 6,4 млрд ₽</b><p>EBITDA-маржа +6%, доля 3% SAM, подготовка раунда B на федеральное масштабирование.</p></div>';
$s .= '</div></div>';
$s .= '<div class="contact-strip"><div class="who"><b>Артём Лебедев</b><span>CEO «Маршрут» · Москва, Пресненская наб., 12</span></div><div class="c"><small>E-mail</small>invest@marshrut-logistics.ru</div><div class="c"><small>Телефон</small>+7 495 120-45-90</div><div class="c"><small>Сайт</small>marshrut-logistics.ru</div></div>';
$s .= '</div>' . foot('10') . '</div>';
$slides['s10'] = $s;

/* ---------------- S11 APPENDIX A: FINANCE MODEL ---------------- */
$fin = [
    ['2025A', 105, -58, '#3A4558'],
    ['2026E', 309, -84, '#5C6E96'],
    ['2027E', 612, 25, '#93A8FF'],
    ['2028E', 1152, 69, '#FF6A3D'],
];
$cx = [151.5, 326.5, 501.5, 676.5];
$base = 280; $sc = 256 / 1200;
$ch = '<svg viewBox="0 0 800 440" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:auto;display:block">';
foreach ([0, 300, 600, 900, 1200] as $g) {
    $y = round($base - $g * $sc, 1);
    $ch .= '<line x1="64" y1="' . $y . '" x2="764" y2="' . $y . '" stroke="rgba(241,237,228,' . ($g === 0 ? '.28' : '.09') . ')"' . ($g === 0 ? '' : ' stroke-dasharray="2 5"') . '/>';
    $ch .= '<text x="54" y="' . ($y + 4) . '" text-anchor="end" font-family="Consolas,monospace" font-size="11.5" fill="#5F6577">' . number_format($g, 0, ',', ' ') . '</text>';
}
$ch .= '<text x="64" y="12" font-family="Consolas,monospace" font-size="11" letter-spacing="1.2" fill="#8B90A0">ВЫРУЧКА ПЛАТФОРМЫ, МЛН ₽</text>';
foreach ($fin as $i => $f) {
    $h = $f[1] * $sc; $y = $base - $h;
    $ch .= '<rect x="' . ($cx[$i] - 38) . '" y="' . round($y, 1) . '" width="76" height="' . round($h, 1) . '" rx="4" fill="' . $f[3] . '"/>';
    $ch .= '<text x="' . $cx[$i] . '" y="' . round($y - 11, 1) . '" text-anchor="middle" font-family="Bahnschrift,Segoe UI,sans-serif" font-weight="600" font-size="24" fill="#F1EDE4">' . number_format($f[1], 0, ',', ' ') . '</text>';
    $ch .= '<text x="' . $cx[$i] . '" y="' . ($base + 23) . '" text-anchor="middle" font-family="Consolas,monospace" font-size="13" letter-spacing="1" fill="#8B90A0">' . $f[0] . '</text>';
}
$ch .= '<line x1="239" y1="4" x2="239" y2="' . ($base + 30) . '" stroke="rgba(241,237,228,.22)" stroke-dasharray="3 5"/>';
$ch .= '<text x="64" y="334" font-family="Consolas,monospace" font-size="11" letter-spacing="1.2" fill="#8B90A0">EBITDA, МЛН ₽</text>';
$ez = 374; $esc = 0.38;
$ch .= '<line x1="64" y1="' . $ez . '" x2="764" y2="' . $ez . '" stroke="rgba(241,237,228,.28)"/>';
$pts = [];
foreach ($fin as $i => $f) { $pts[] = $cx[$i] . ',' . round($ez - $f[2] * $esc, 1); }
$ch .= '<polyline points="' . implode(' ', $pts) . '" fill="none" stroke="#8B90A0" stroke-width="1.6"/>';
foreach ($fin as $i => $f) {
    $py = $ez - $f[2] * $esc;
    $col = $f[2] < 0 ? '#FF6A3D' : '#7BD88F';
    $ch .= '<circle cx="' . $cx[$i] . '" cy="' . round($py, 1) . '" r="5.5" fill="' . $col . '" stroke="#0C0E11" stroke-width="2"/>';
    $lb = ($f[2] > 0 ? '+' : '−') . abs($f[2]);
    if ($f[2] < 0) {
        $ch .= '<text x="' . $cx[$i] . '" y="' . round($py + 21, 1) . '" text-anchor="middle" font-family="Consolas,monospace" font-size="14" fill="' . $col . '">' . $lb . '</text>';
    } else {
        $ch .= '<text x="' . ($cx[$i] + 14) . '" y="' . round($py + 4, 1) . '" font-family="Consolas,monospace" font-size="14" fill="' . $col . '">' . $lb . '</text>';
    }
}
$ch .= '</svg>';

$finRows = [
    ['GMV, млрд ₽', ['0,62', '1,82', '3,40', '6,40'], ''],
    ['Take rate', ['17%', '17%', '18%', '18%'], ''],
    ['Выручка, млн ₽', ['105', '309', '612', '1 152'], ''],
    ['OPEX, млн ₽', ['163', '393', '587', '1 083'], ''],
    ['EBITDA, млн ₽', ['−58', '−84', '+25', '+69'], 'ebitda'],
    ['Маржа EBITDA', ['−55%', '−27%', '+4%', '+6%'], ''],
    ['Рейсов в месяц', ['1 600', '4 800', '8 400', '13 200'], ''],
    ['Линий', ['22', '46', '88', '120'], ''],
];
$tbl = '<table class="fin-tbl"><thead><tr><th>Показатель</th><th>2025A</th><th>2026E</th><th>2027E</th><th>2028E</th></tr></thead><tbody>';
foreach ($finRows as $r) {
    $tbl .= '<tr class="' . $r[2] . '"><td>' . $r[0] . '</td>';
    foreach ($r[1] as $v) {
        $cls = '';
        if (mb_substr($v, 0, 1) === '−') $cls = 'n'; elseif (mb_substr($v, 0, 1) === '+') $cls = 'p';
        $tbl .= '<td class="' . $cls . '">' . $v . '</td>';
    }
    $tbl .= '</tr>';
}
$tbl .= '</tbody></table>';

$asm = [
    ['128 млн ₽', 'пик кассового разрыва в IV квартале 2026 — закрывается раундом A, runway 19 месяцев'],
    ['18 400 ₽', 'средняя выручка с активного клиента в месяц при частоте 3,2 рейса'],
    ['5 600 рейсов', 'точка безубыточности в месяц — проходим во II квартале 2027 года'],
    ['94%', 'удержание клиентов месяц к месяцу: отток 6% — вдвое ниже среднего по B2B-логистике'],
];
$asmHtml = '';
foreach ($asm as $a) { $asmHtml .= '<div><b>' . $a[0] . '</b><span>' . $a[1] . '</span></div>'; }

$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">11 — Приложение A · Финансовая модель</div>';
$s .= '<h1 class="t">Финансовая модель: выход на EBITDA +6% в 2028 году</h1>';
$s .= '<div class="s11-grid"><div><div class="s11-cap"><b>Выручка и EBITDA, 2025–2028</b><span class="note">факт 2025 · прогноз 2026–2028</span></div>' . $ch . '</div>';
$s .= '<div><div class="s11-cap"><b>P&L платформы</b><span class="note">без НДС</span></div>' . $tbl . '<p class="note" style="margin-top:11px;line-height:1.55">OPEX включает ФОТ (62%), продажи и маркетинг (21%), ИТ и инфраструктуру (11%), прочее (6%). Прогноз — базовый сценарий без эффекта раунда B.</p></div></div>';
$s .= '<div class="s11-asm">' . $asmHtml . '</div>';
$s .= '</div>' . foot('11') . '</div>';
$slides['s11'] = $s;

/* ---------------- S12 APPENDIX B: FUNNEL & CHANNELS ---------------- */
$funnel = [
    ['Лиды из всех каналов', 'маркетинг, партнёры, события', '1 250', 'база воронки', 100, '#FF6A3D'],
    ['Квалифицированы', 'есть регулярный грузопоток', '420', '34% от лидов', 33.6, '#E07B52'],
    ['Выполнили первый рейс', 'пилотная отправка', '176', '42% от квалиф.', 14.1, '#C58D72'],
    ['Вернулись на второй рейс', 'повторная отправка', '128', '73% от пилотов', 10.2, '#A89E98'],
    ['Постоянные клиенты', '3+ рейса в месяц', '96', '75% от вторых', 7.7, '#93A8FF'],
];
$funHtml = '';
foreach ($funnel as $f) {
    $funHtml .= '<div class="fun-row"><div class="fun-lbl">' . $f[0] . '<small>' . $f[1] . '</small></div>';
    $funHtml .= '<div class="fun-bar" style="width:' . $f[4] . '%;background:' . $f[5] . '"></div>';
    $funHtml .= '<div class="fun-val"><b>' . $f[2] . '</b><small>' . $f[3] . '</small></div></div>';
}
$chans = [
    ['Отраслевой аутрич', '44 клиента · 4 менеджера', '46%', '118 000 ₽', '5,2×', '2,7 мес'],
    ['Реферальная программа', '23 клиента · бонус 5% LTV', '24%', '24 000 ₽', '25,4×', '0,6 мес'],
    ['Партнёры: 3PL, WMS, брокеры', '17 клиентов · ревшара 12%', '18%', '62 000 ₽', '9,8×', '1,4 мес'],
    ['Контент и отраслевые события', '12 клиентов · 2 конференции', '12%', '104 000 ₽', '5,9×', '2,4 мес'],
];
$cht = '<table class="ch-tbl"><thead><tr><th>Канал</th><th>Доля</th><th>CAC</th><th>LTV/CAC</th><th>Окупаемость</th></tr></thead><tbody>';
foreach ($chans as $c) {
    $cht .= '<tr><td>' . $c[0] . '<small>' . $c[1] . '</small></td><td>' . $c[2] . '</td><td>' . $c[3] . '</td><td>' . $c[4] . '</td><td>' . $c[5] . '</td></tr>';
}
$cht .= '<tr class="tot"><td>Blended · все каналы</td><td>100%</td><td>83 600 ₽</td><td>7,3×</td><td>1,9 мес</td></tr></tbody></table>';
$sum12 = [
    ['610 000 ₽', 'LTV клиента за 14 месяцев работы'],
    ['83 600 ₽', 'blended CAC по когорте I квартала 2026'],
    ['7,3×', 'отношение LTV к CAC — окупаемость за 1,9 месяца'],
    ['96', 'новых постоянных клиентов в квартал'],
];
$sumHtml = '';
foreach ($sum12 as $c) { $sumHtml .= '<div><b>' . $c[0] . '</b><span>' . $c[1] . '</span></div>'; }

$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">12 — Приложение B · Воронка и каналы</div>';
$s .= '<h1 class="t">Воронка продаж: 96 постоянных клиентов за квартал</h1>';
$s .= '<div class="s12-grid"><div><div class="s12-cap"><b>Путь клиента от лида до регулярных рейсов</b><span class="note">квартал, 2026</span></div>' . $funHtml . '</div>';
$s .= '<div><div class="s12-cap"><b>Экономика каналов привлечения</b><span class="note">на одного нового клиента</span></div>' . $cht . '</div></div>';
$s .= '<div class="s12-sum">' . $sumHtml . '</div>';
$s .= '<p class="note" style="margin-top:10px">Когорта I квартала 2026 · 192 новых клиента · отток 6% в месяц · средний чек активного клиента 18 400 ₽ в месяц.</p>';
$ins12 = [
    ['Узкое место — квалификация', 'На первом звонке отсеиваются 66% лидов: нет регулярного грузопотока. Скоринг по 9 признакам поднял конверсию с 28% до 34%.'],
    ['Пилот возвращается в 73% случаев', 'Клиент остаётся, если первый рейс пришёл в окно SLA. Поэтому пилот ведёт отдельный менеджер сопровождения.'],
    ['Рефералы — самый дешёвый канал', 'CAC 24 000 ₽ и 25,4× LTV/CAC. Цель 2027 года — 35% новых клиентов по рекомендациям действующих отправителей.'],
];
$insHtml = '';
foreach ($ins12 as $i => $n) { $insHtml .= '<div><b><i>0' . ($i + 1) . '</i>' . $n[0] . '</b><p>' . $n[1] . '</p></div>'; }
$s .= '<div class="s12-ins">' . $insHtml . '</div>';
$s .= '</div>' . foot('12') . '</div>';
$slides['s12'] = $s;

/* ---------------- S13 APPENDIX C: PLATFORM ARCHITECTURE ---------------- */
$contours = [
    ['Личный кабинет отправителя', 'Заявка, тариф, документы, трекинг', 'Web + API'],
    ['Кабинет перевозчика', 'Рейсы, ставки, загрузка, акты', 'Web'],
    ['Приложение водителя', 'Маршрут, сканирование паллет, фото', 'iOS · Android'],
    ['Панель диспетчера хаба', 'Консолидация, погрузка, очередь', 'Web'],
];
$mods = [
    ['01', 'Маршрутизация', 'Сборка консолей из заявок и подбор попутного груза'],
    ['02', 'Тарификация', 'Динамические ставки по 2 400 тарифным правилам и плечу маршрута'],
    ['03', 'Трекинг', 'Позиция каждой паллеты: ГЛОНАСС, QR-сканы, SLA-таймеры'],
    ['04', 'Документы', 'Заявки, транспортные накладные и акты — в одном контуре'],
    ['05', 'Расчёты', 'Оплата клиентов, сверка и выплаты перевозчикам'],
    ['06', 'Данные', 'Витрина событий и BI-отчётность для клиентов и штаба'],
];
$ints = [
    ['1С:Предприятие', 'Бухгалтерия и взаиморасчёты'],
    ['WMS клиентов', 'Остатки и отгрузки со складов'],
    ['TMS перевозчиков', 'Ставки, рейсы и свободный транспорт'],
    ['ЭДО «Диадок»', 'Договоры и закрывающие документы'],
    ['ГИС ЭПД', 'Электронная транспортная накладная'],
    ['ГЛОНАСС', 'Координаты и пробег машин'],
    ['Банк и СБП', 'Платежи и эквайринг'],
    ['Открытый API', 'REST и вебхуки для партнёров'],
];
$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">13 — Приложение C · Технологическая платформа</div>';
$s .= '<h1 class="t">Платформа: три контура, ядро и восемь интеграций</h1>';
$s .= '<div class="s13-grid">';
$s .= '<div class="arch-col"><div class="arch-h">Контуры · 4 интерфейса</div>';
foreach ($contours as $c) {
    $s .= '<div class="arch-card"><div><b>' . $c[0] . '</b><span>' . $c[1] . '</span></div><i>' . $c[2] . '</i></div>';
}
$s .= '<p class="note" style="line-height:1.55;margin-top:6px">Единый вход по ролям: 14 типовых профилей доступа, SSO для корпоративных клиентов и журнал действий по каждой заявке.</p></div>';
$s .= '<div class="arch-col"><div class="arch-h">Ядро платформы · 6 модулей</div><div class="arch-core">';
foreach ($mods as $m) {
    $s .= '<div class="arch-mod"><i>' . $m[0] . '</i><div><b>' . $m[1] . '</b><span>' . $m[2] . '</span></div></div>';
}
$s .= '</div></div>';
$s .= '<div class="arch-col"><div class="arch-h">Интеграции · 8 систем</div><div class="arch-int">';
foreach ($ints as $it) {
    $s .= '<div class="arch-card"><b>' . $it[0] . '</b><span>' . $it[1] . '</span></div>';
}
$s .= '</div></div></div>';
$met = [
    ['99,95%', 'SLA доступности платформы по итогам 2025 года'],
    ['400 мс', 'p95 расчёта ставки на пиковой нагрузке'],
    ['1,4 млн', 'событий трекинга и сканирований в сутки'],
    ['2 недели', 'цикл релиза: 40+ выкладок в год без простоя'],
];
$s .= '<div class="s13-metrics">';
foreach ($met as $m) { $s .= '<div><b>' . $m[0] . '</b><span>' . $m[1] . '</span></div>'; }
$s .= '</div>';
$s .= '<div class="s13-stack">СТЕК · TypeScript · React · Go · PostgreSQL · ClickHouse · Kafka · Kubernetes · CI/CD с автотестами на каждый релиз</div>';
$s .= '</div>' . foot('13') . '</div>';
$slides['s13'] = $s;

/* ---------------- S14 APPENDIX D: RISKS ---------------- */
$mx0 = 52; $mx1 = 584; $my0 = 20; $my1 = 364;
$bps = [
    [1, .68, .82], [2, .42, .72], [3, .30, .58], [4, .22, .44], [5, .52, .30], [6, .80, .26],
];
$riskSvg = '<svg viewBox="0 0 600 420" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:auto;display:block">';
$riskSvg .= '<rect x="' . ($mx0 + ($mx1 - $mx0) / 2) . '" y="' . $my0 . '" width="' . (($mx1 - $mx0) / 2) . '" height="' . (($my1 - $my0) / 2) . '" fill="rgba(255,106,61,.08)"/>';
$riskSvg .= '<rect x="' . $mx0 . '" y="' . $my0 . '" width="' . ($mx1 - $mx0) . '" height="' . ($my1 - $my0) . '" stroke="rgba(241,237,228,.2)"/>';
$riskSvg .= '<line x1="' . (($mx0 + $mx1) / 2) . '" y1="' . $my0 . '" x2="' . (($mx0 + $mx1) / 2) . '" y2="' . $my1 . '" stroke="rgba(241,237,228,.22)" stroke-dasharray="3 5"/>';
$riskSvg .= '<line x1="' . $mx0 . '" y1="' . (($my0 + $my1) / 2) . '" x2="' . $mx1 . '" y2="' . (($my0 + $my1) / 2) . '" stroke="rgba(241,237,228,.22)" stroke-dasharray="3 5"/>';
$riskSvg .= '<text x="' . ($mx0 + 10) . '" y="' . ($my0 + 18) . '" font-family="Consolas,monospace" font-size="10" letter-spacing="1.1" fill="#5F6577">СНИЖАТЬ ВЛИЯНИЕ</text>';
$riskSvg .= '<text x="' . ($mx1 - 10) . '" y="' . ($my0 + 18) . '" text-anchor="end" font-family="Consolas,monospace" font-size="10" letter-spacing="1.1" fill="#FF6A3D">ДЕРЖАТЬ В ФОКУСЕ</text>';
$riskSvg .= '<text x="' . ($mx0 + 10) . '" y="' . ($my1 - 10) . '" font-family="Consolas,monospace" font-size="10" letter-spacing="1.1" fill="#5F6577">НАБЛЮДАТЬ</text>';
$riskSvg .= '<text x="' . ($mx1 - 10) . '" y="' . ($my1 - 10) . '" text-anchor="end" font-family="Consolas,monospace" font-size="10" letter-spacing="1.1" fill="#5F6577">МОНИТОРИТЬ</text>';
$riskSvg .= '<text x="18" y="' . (($my0 + $my1) / 2) . '" text-anchor="middle" transform="rotate(-90 18 ' . (($my0 + $my1) / 2) . ')" font-family="Consolas,monospace" font-size="10.5" letter-spacing="1.2" fill="#8B90A0">ВЛИЯНИЕ НА МОДЕЛЬ</text>';
$riskSvg .= '<text x="' . (($mx0 + $mx1) / 2) . '" y="408" text-anchor="middle" font-family="Consolas,monospace" font-size="10.5" letter-spacing="1.2" fill="#8B90A0">ВЕРОЯТНОСТЬ</text>';
foreach ($bps as $b) {
    $bx = round($mx0 + $b[1] * ($mx1 - $mx0), 1);
    $by = round($my1 - $b[2] * ($my1 - $my0), 1);
    $riskSvg .= '<circle cx="' . $bx . '" cy="' . $by . '" r="21" fill="rgba(255,106,61,.16)" stroke="#FF6A3D" stroke-width="1.4"/>';
    $riskSvg .= '<text x="' . $bx . '" y="' . ($by + 5) . '" text-anchor="middle" font-family="Consolas,monospace" font-size="14" font-weight="700" fill="#F1EDE4">' . $b[0] . '</text>';
}
$riskSvg .= '</svg>';
$risks = [
    ['Демпинг федерального игрока', 'Держим нишу регулярных сборных линий: контракты SLA на 12 месяцев и интеграция в WMS клиента. Не воюем ценой на спотовом рынке.', 'Триггер: средняя ставка ниже плана более чем на 8%'],
    ['Зависимость от перевозчиков', 'Минимум два перевозчика на каждой линии с 2027 года и собственный парк на 30% пиковых рейсов.', 'Триггер: доля одного партнёра выше 35% рейсов'],
    ['Кассовый разрыв при росте', 'Оборотный капитал раунда A, отсрочка платежа перевозчикам 14 дней, 13-недельный прогноз cashflow еженедельно.', 'Триггер: остаток денег на счетах ниже 40 млн ₽'],
    ['Сбой платформы или утечка данных', 'Два ЦОД с горячим резервом, RPO 15 минут, пентесты раз в квартал, страхование киберрисков.', 'Триггер: SLA ниже 99,9% два месяца подряд'],
    ['Регуляторика: тарифы и ЭПД', 'Советник по логистике в совете директоров, модуль ГИС ЭПД в продукте с III квартала 2026 года.', 'Триггер: поправки к правилам сборных перевозок'],
    ['Дефицит водителей и рост ставок', 'Форвардные контракты на 60% объёма перевозок, ежеквартальная индексация ставки в договоре с клиентом.', 'Триггер: закупочная ставка выросла более чем на 10% за квартал'],
];
$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">14 — Приложение D · Риски</div>';
$s .= '<h1 class="t">Шесть рисков, и что мы делаем с каждым уже сейчас</h1>';
$s .= '<div class="s14-grid"><div>' . $riskSvg . '<p class="note" style="margin-top:8px">Оценка совета директоров и операционного штаба, июнь 2026. Порог срабатывания триггера выносится на ежемесячный обзор.</p></div><div>';
foreach ($risks as $i => $r) {
    $s .= '<div class="risk-item"><i>' . ($i + 1) . '</i><div><b>' . $r[0] . '</b><p>' . $r[1] . '</p><small>' . $r[2] . '</small></div></div>';
}
$s .= '</div></div>';
$s .= '</div>' . foot('14') . '</div>';
$slides['s14'] = $s;

/* ---------------- S15 APPENDIX E: ROADMAP ---------------- */
$qs = ['III кв. 26', 'IV кв. 26', 'I кв. 27', 'II кв. 27', 'III кв. 27', 'IV кв. 27', 'I кв. 28', 'II кв. 28', 'III кв. 28', 'IV кв. 28'];
$road = [
    ['Приложение водителя и трекинг', '#93A8FF', 1, 2, 'MVP', ''],
    ['WMS/TMS-коннекторы', '#93A8FF', 2, 3, '6 коннекторов', ''],
    ['BI-кабинет клиента', '#93A8FF', 5, 2, 'BI-отчёты', ''],
    ['12 линий · хаб Екатеринбург', '#FF6A3D', 1, 2, '60 линий к IV кв.', ''],
    ['Хабы Тюмень и Новосибирск', '#FF6A3D', 3, 2, '', ''],
    ['30 линий Урал и Сибирь', '#FF6A3D', 3, 3, '90 линий · безубыточность', ''],
    ['35 линий Поволжье и Юг', '#FF6A3D', 7, 3, '', ''],
    ['Отраслевые пилоты и аутрич', '#7BD88F', 1, 2, '', ''],
    ['Реферальная программа', '#7BD88F', 3, 2, '', ''],
    ['Федеральные отправители', '#7BD88F', 5, 4, '', ''],
    ['Раунд A · 150 млн ₽', '#FFC857', 1, 1, '150 млн', 'out'],
    ['Раунд B · 600 млн ₽', '#FFC857', 10, 1, '600 млн', 'out'],
];
$legend = '<div class="road-legend"><span><i style="background:#93A8FF"></i>Продукт</span><span><i style="background:#FF6A3D"></i>Сеть</span><span><i style="background:#7BD88F"></i>Продажи</span><span><i style="background:#FFC857"></i>Финансы</span></div>';
$roadHtml = '<div class="road-head">' . $legend . '<div class="road-q">';
foreach ($qs as $q) { $roadHtml .= '<span>' . $q . '</span>'; }
$roadHtml .= '</div></div>';
foreach ($road as $r) {
    $roadHtml .= '<div class="road-row"><div class="road-lbl"><i style="background:' . $r[1] . '"></i>' . $r[0] . '</div>';
    $roadHtml .= '<div class="road-track"><div class="rb' . ($r[5] ? ' out' : '') . '" style="grid-column:' . $r[2] . ' / span ' . $r[3] . ';' . ($r[5] ? '' : 'background:' . $r[1]) . '">' . $r[4] . '</div></div></div>';
}
$outcomes = [
    ['III квартал 2026', '60 линий · GMV 1,8 млрд ₽', 'Второй хаб в Екатеринбурге на 420 паллетомест, 12 новых направлений.'],
    ['II квартал 2027', '90 линий · безубыточность', 'Хабы в Тюмени и Новосибирске, выход на операционную безубыточность.'],
    ['IV квартал 2028', '120 линий · EBITDA +6%', 'GMV 6,4 млрд ₽, доля 3% SAM, старт подготовки раунда B.'],
];
$roadOut = '';
foreach ($outcomes as $o) { $roadOut .= '<div><small>' . $o[0] . '</small><b>' . $o[1] . '</b><span>' . $o[2] . '</span></div>'; }
$s = '<div class="slide">' . topbar($logo) . '<div class="content">';
$s .= '<div class="kick">15 — Приложение E · Дорожная карта</div>';
$s .= '<h1 class="t">Дорожная карта: от 38 линий до 120 и раунда B</h1>';
$s .= '<div class="road">' . $roadHtml . '</div>';
$s .= '<div class="road-out">' . $roadOut . '</div>';
$s .= '</div>' . foot('15') . '</div>';
$slides['s15'] = $s;

$footer = fn(string $n) => '';
foreach ($slides as $name => $body) {
    $html = "<!doctype html>\n<html lang=\"ru\"><head><meta charset=\"utf-8\"><title>Маршрут — $name</title><link rel=\"stylesheet\" href=\"style.css\"></head><body>\n$body\n</body></html>\n";
    file_put_contents("$dir/$name.html", $html);
}
echo 'ok: ' . count($slides) . " slides -> sources/marshrut\n";
