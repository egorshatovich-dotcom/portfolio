<?php
// Генератор HTML-слайдов кейса «СЕВЕР — презентация жилого квартала "Северный склон"» (1600x900).
$dir = dirname(__DIR__) . '/sources/sever';
@mkdir($dir, 0777, true);

$css = <<<'CSS'
:root{
  --paper:#EFEBE2; --paper2:#E6E0D3; --card:#F5F2EB;
  --ink:#1D1B17; --mut:#6E695F; --dim:#96907F;
  --line:rgba(29,27,23,.2); --line2:rgba(29,27,23,.1);
  --acc:#B4532A; --pine:#33463B; --glass:#AFC0C2;
  --serif:"Palatino Linotype","Book Antiqua",Georgia,serif;
  --sans:"Segoe UI",Arial,sans-serif;
  --mono:Consolas,"Courier New",monospace;
}
*{box-sizing:border-box;margin:0;padding:0}
html,body{width:1600px;height:900px;overflow:hidden}
body{font-family:var(--sans);background:var(--paper);color:var(--ink);-webkit-font-smoothing:antialiased}
.slide{position:relative;width:1600px;height:900px;background:var(--paper);overflow:hidden}
.top{position:absolute;left:68px;right:68px;top:34px;display:flex;justify-content:space-between;align-items:flex-end;padding-bottom:11px;border-bottom:1px solid var(--line);z-index:6}
.top .l{display:flex;align-items:baseline;gap:14px}
.logo-word{font-weight:600;font-size:14.5px;letter-spacing:.32em;text-transform:uppercase}
.top .bar{width:1px;height:14px;background:var(--line);align-self:center}
.top .sub{font-family:var(--serif);font-style:italic;font-size:16px;color:var(--mut)}
.code{font-family:var(--mono);font-size:11.5px;letter-spacing:.06em;color:var(--mut)}
.bot{position:absolute;left:68px;right:68px;bottom:26px;display:flex;justify-content:space-between;font-family:var(--mono);font-size:11.5px;letter-spacing:.05em;color:var(--dim);z-index:6}
.content{position:absolute;left:68px;right:68px;top:112px;bottom:68px}
.kick{font-family:var(--mono);font-size:12.5px;letter-spacing:.16em;text-transform:uppercase;color:var(--acc);display:flex;align-items:center;gap:12px}
.kick::before{content:"";width:24px;height:1px;background:var(--acc)}
h1.t{font-family:var(--serif);font-weight:700;font-size:52px;line-height:1.08;letter-spacing:-.005em;margin-top:16px}
.lead{font-size:18px;line-height:1.55;color:var(--mut)}
.note{font-family:var(--mono);font-size:11px;letter-spacing:.03em;color:var(--dim);line-height:1.55}

/* S01 */
.sun{position:absolute;right:190px;top:160px;width:172px;height:172px;border-radius:50%;background:var(--acc)}
.cover-ov{position:absolute;left:68px;top:136px;font-family:var(--mono);font-size:12.5px;letter-spacing:.2em;text-transform:uppercase;color:var(--mut)}
.cover-title{position:absolute;left:62px;top:172px;font-family:var(--serif);font-weight:700;font-size:124px;line-height:1;letter-spacing:-.012em;white-space:nowrap}
.cover-sub{position:absolute;left:70px;top:326px;width:590px;font-size:23px;line-height:1.45;color:#3A362F}
.cover-sub i{font-family:var(--serif);font-style:italic;color:var(--ink)}
.cover-elev{position:absolute;right:28px;bottom:82px}
.cover-stats{position:absolute;left:70px;top:690px;display:flex;gap:46px}
.cover-stats div{padding-top:12px;border-top:1px solid var(--ink)}
.cover-stats b{display:block;font-family:var(--serif);font-weight:700;font-size:33px;line-height:1.1}
.cover-stats span{font-size:12.5px;color:var(--mut);letter-spacing:.02em;display:block;margin-top:3px}
.cover-stamp{position:absolute;right:64px;top:86px;transform:rotate(-6deg);border:2px solid var(--acc);color:var(--acc);font-family:var(--mono);font-size:11px;letter-spacing:.14em;text-transform:uppercase;padding:8px 12px;border-radius:4px;line-height:1.5;text-align:center}

/* S02 */
.contours{position:absolute;right:0;top:0}
.nd-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:44px;margin-top:64px}
.nd{border-top:1px solid var(--ink);padding-top:18px;position:relative}
.nd .n{font-family:var(--mono);font-size:12px;letter-spacing:.12em;color:var(--acc);margin-bottom:10px;display:block}
.nd h3{font-family:var(--serif);font-size:27px;font-weight:700;margin-bottom:10px}
.nd p{font-size:15.5px;line-height:1.58;color:var(--mut)}
.manifesto{margin-top:44px;padding-top:24px;border-top:1px solid var(--line);display:grid;grid-template-columns:200px 1fr;gap:40px;align-items:start}
.manifesto .q{font-family:var(--serif);font-style:italic;font-size:22px;line-height:1.4;color:var(--acc)}
.manifesto p{font-size:17px;line-height:1.6;color:#3A362F;max-width:1120px}

/* S03 */
.s03-grid{display:grid;grid-template-columns:640px 1fr;gap:58px;margin-top:30px}
.big-num{display:flex;align-items:flex-end;gap:20px;padding-bottom:18px;border-bottom:1px solid var(--ink)}
.big-num b{font-family:var(--serif);font-weight:700;font-size:104px;line-height:.86}
.big-num span{font-size:15px;color:var(--mut);line-height:1.45;padding-bottom:8px}
.big-num span i{display:block;font-family:var(--serif);font-size:19px;color:var(--ink);font-style:normal;margin-bottom:2px}
.plist{margin-top:6px}
.pl{display:grid;grid-template-columns:230px 1fr;gap:16px;padding:11px 0;border-bottom:1px solid var(--line2);align-items:baseline}
.pl span{font-family:var(--mono);font-size:11.5px;letter-spacing:.06em;text-transform:uppercase;color:var(--mut)}
.pl b{font-size:16.5px;font-weight:600;line-height:1.35}
.pl b small{font-weight:400;color:var(--mut);font-size:13.5px}

/* S04 */
.s04-grid{display:grid;grid-template-columns:430px 1fr;gap:52px;margin-top:26px}
.feat{display:grid;grid-template-columns:44px 1fr;gap:14px;padding:16px 0;border-top:1px solid var(--line)}
.feat .n{width:28px;height:28px;border-radius:50%;background:var(--acc);color:#F6F1E7;display:grid;place-items:center;font-family:var(--mono);font-size:12.5px;font-weight:700;margin-top:2px}
.feat b{display:block;font-family:var(--serif);font-size:21px;font-weight:700;margin-bottom:4px;line-height:1.25}
.feat p{font-size:14.5px;line-height:1.55;color:var(--mut)}
.swatches{display:flex;gap:14px;margin-top:22px}
.sw{width:76px}
.sw i{display:block;height:54px;border-radius:3px;border:1px solid rgba(29,27,23,.25)}
.sw b{display:block;font-size:11px;font-weight:600;margin-top:6px;line-height:1.25}
.sw span{display:block;font-family:var(--mono);font-size:9.5px;color:var(--dim);margin-top:1px}
.s04-cap{display:flex;justify-content:space-between;margin-top:10px;align-items:baseline}

/* S05 */
.s05-grid{display:grid;grid-template-columns:1080px 1fr;gap:44px;margin-top:22px}
.legend-plan{padding-top:6px}
.lg{display:grid;grid-template-columns:34px 1fr;gap:12px;padding:13px 0;border-bottom:1px solid var(--line2);align-items:start}
.lg i{font-style:normal;width:24px;height:24px;border-radius:50%;background:var(--acc);color:#F6F1E7;display:grid;place-items:center;font-family:var(--mono);font-size:11.5px;font-weight:700;margin-top:1px}
.lg b{display:block;font-family:var(--serif);font-size:18px;font-weight:700;line-height:1.25}
.lg span{display:block;font-size:12.5px;color:var(--mut);line-height:1.4;margin-top:2px}

/* S06 */
.s06-grid{display:grid;grid-template-columns:760px 1fr;gap:60px;margin-top:28px}
.tt{display:grid;grid-template-columns:118px 1fr;gap:18px;align-items:baseline;padding:13px 0;border-bottom:1px solid var(--line2)}
.tt b{font-family:var(--serif);font-weight:700;font-size:34px;line-height:1}
.tt b em{font-style:normal;font-family:var(--sans);font-weight:400;font-size:13px;color:var(--mut);margin-left:4px}
.tt div b{font-family:var(--sans);font-weight:600;font-size:16px;display:block}
.tt div span{display:block;font-size:13px;color:var(--mut);line-height:1.4;margin-top:1px}
.tr-note{margin-top:18px;background:var(--paper2);border-radius:6px;padding:16px 18px;font-size:13.5px;line-height:1.55;color:#3A362F}
.tr-note b{font-weight:600}

/* S07 */
.s07-grid{display:grid;grid-template-columns:1fr 470px;gap:58px;margin-top:30px}
.cap-row{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:12px}
.cap-row b{font-family:var(--serif);font-size:20px;font-weight:700}
.erow{display:grid;grid-template-columns:20px 1fr auto auto;gap:12px;align-items:center;padding:10px 0;border-bottom:1px solid var(--line2);font-size:15px}
.erow i{width:11px;height:11px;border-radius:2px;display:block}
.erow .v{font-family:var(--mono);font-size:13.5px;text-align:right}
.erow .p{font-family:var(--mono);font-size:12px;color:var(--dim);text-align:right;width:52px}
.erow.tot{border-bottom:none;border-top:1px solid var(--ink);margin-top:4px;padding-top:13px;font-weight:600}
.summary{margin-top:20px;display:grid;grid-template-columns:1fr 1fr 1fr;gap:26px}
.summary div b{font-family:var(--serif);font-weight:700;font-size:29px;display:block;line-height:1.1}
.summary div span{font-size:12.5px;color:var(--mut);display:block;margin-top:3px;line-height:1.35}
.mgrid{display:grid;grid-template-columns:1fr 1fr;border-top:1px solid var(--ink)}
.mcell{padding:12px 0 13px;border-bottom:1px solid var(--line2)}
.mcell:nth-child(odd){padding-right:24px;border-right:1px solid var(--line2)}
.mcell:nth-child(even){padding-left:24px}
.mcell span{display:block;font-family:var(--mono);font-size:10.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--mut);margin-bottom:5px}
.mcell b{font-family:var(--serif);font-weight:700;font-size:32px;line-height:1;display:block}
.mcell b em{font-style:normal;font-family:var(--sans);font-weight:400;font-size:15px;color:var(--mut);margin-left:4px}
.mcell small{display:block;font-size:12px;color:var(--mut);margin-top:3px;line-height:1.35}

/* S08 */
.gantt-wrap{margin-top:16px}
.s08-bottom{display:grid;grid-template-columns:1fr 470px;gap:56px;margin-top:22px}
.offer{display:grid;grid-template-columns:1fr 1fr 1fr;gap:26px}
.offer div{border-top:1px solid var(--ink);padding-top:12px}
.offer b{display:block;font-family:var(--serif);font-size:19px;font-weight:700;line-height:1.25;margin-bottom:5px}
.offer p{font-size:13.5px;line-height:1.5;color:var(--mut)}
.cbox{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:16px 20px;display:flex;flex-direction:column;justify-content:center}
.cbox .who{font-family:var(--serif);font-weight:700;font-size:20px;line-height:1.2}
.cbox .who span{display:block;font-family:var(--sans);font-weight:400;font-size:12.5px;color:var(--mut);margin-top:2px}
.cbox .ln{display:flex;gap:28px;margin-top:10px;padding-top:10px;border-top:1px solid var(--line2);font-family:var(--mono);font-size:13px}
.cbox .ln span{display:block;font-size:10px;color:var(--dim);letter-spacing:.1em;text-transform:uppercase;margin-bottom:2px}

/* S09 typology */
.s09-grid{display:grid;grid-template-columns:1fr 470px;gap:40px;margin-top:18px}
.plans{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.plan{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:10px 12px 11px}
.plan-svg svg{display:block;width:100%;height:auto}
.plan-meta{display:flex;justify-content:space-between;align-items:flex-end;gap:8px;margin-top:7px;padding-top:8px;border-top:1px solid var(--line2)}
.pm-l b{display:block;font-family:var(--serif);font-weight:700;font-size:17px;line-height:1.1}
.pm-l span{display:block;font-size:11.5px;color:var(--mut);margin-top:2px;line-height:1.3}
.pm-r{text-align:right;flex:none}
.pm-r b{display:block;font-family:var(--mono);font-size:12px;font-weight:700}
.pm-r span{display:block;font-family:var(--mono);font-size:9.5px;color:var(--dim);letter-spacing:.06em;text-transform:uppercase}
.s09-cap{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:9px}
.s09-cap b{font-family:var(--serif);font-size:19px;font-weight:700}
.mixbar{display:flex;height:20px;border-radius:3px;overflow:hidden;gap:2px;margin-bottom:7px}
.mixbar i{display:block;height:100%}
.mixleg{display:flex;flex-wrap:wrap;gap:4px 14px;font-family:var(--mono);font-size:10px;color:var(--mut);letter-spacing:.04em;margin-bottom:13px}
.mixleg i{display:inline-block;width:7px;height:7px;border-radius:1px;margin-right:5px}
.unit-tbl{width:100%;border-collapse:collapse}
.unit-tbl th{font-family:var(--mono);font-size:9.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--mut);font-weight:400;text-align:right;padding:0 0 7px;border-bottom:1px solid var(--ink)}
.unit-tbl th:first-child{text-align:left}
.unit-tbl td{padding:7px 0;border-bottom:1px solid var(--line2);text-align:right;font-family:var(--mono);font-size:11.5px}
.unit-tbl td:first-child{text-align:left;font-family:var(--sans);font-size:13px;color:var(--ink)}
.unit-tbl tr.tot td{border-bottom:none;border-top:1px solid var(--ink);font-weight:700;padding-top:8px}
.unit-tbl tr.tot td:first-child{font-weight:600}
.s09-call{border-left:2px solid var(--acc);padding:2px 0 2px 12px;font-size:13px;line-height:1.5;color:#3A362F;margin-bottom:13px}

/* S10 finance & sensitivity */
.s10-grid{display:grid;grid-template-columns:1fr 486px;gap:44px;margin-top:16px}
.s10-cap{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:10px}
.s10-cap b{font-family:var(--serif);font-size:19px;font-weight:700}
.s10-kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:22px;margin-top:12px;border-top:1px solid var(--ink);padding-top:11px}
.s10-kpis b{display:block;font-family:var(--serif);font-weight:700;font-size:26px;line-height:1.1}
.s10-kpis span{display:block;font-size:11.5px;color:var(--mut);line-height:1.4;margin-top:3px}
.sens{width:100%;border-collapse:separate;border-spacing:4px;margin-top:2px}
.sens th{font-family:var(--mono);font-size:10px;letter-spacing:.08em;text-transform:uppercase;color:var(--mut);font-weight:400;padding:0 0 4px;text-align:center}
.sens th:first-child{text-align:left}
.sens td{text-align:center;font-family:var(--mono);font-size:19px;font-weight:700;padding:13px 0;border-radius:4px;background:var(--paper2)}
.sens td.rowh{text-align:left;background:none;font-family:var(--sans);font-size:12.5px;font-weight:600;padding:0 10px 0 0;line-height:1.3;white-space:nowrap}
.sens td.rowh small{display:block;font-family:var(--mono);font-weight:400;font-size:10px;color:var(--dim);margin-top:1px}
.sens td.lo{background:rgba(180,83,42,.16);color:#8A3B17}
.sens td.mid{background:rgba(180,140,60,.15);color:#6B5320}
.sens td.hi{background:rgba(51,70,59,.15);color:var(--pine)}
.sens td.base{box-shadow:inset 0 0 0 1.5px var(--ink)}
.s10-asm{margin-top:13px;border-top:1px solid var(--line2);padding-top:9px}
.s10-asm div{display:flex;justify-content:space-between;gap:14px;padding:4px 0;font-size:12px;color:var(--mut)}
.s10-asm b{font-family:var(--mono);font-size:11.5px;color:var(--ink);font-weight:400;white-space:nowrap}

/* S11 scenarios */
.s11-grid{display:grid;grid-template-columns:1fr 430px;gap:44px;margin-top:14px}
.s11-leg{display:flex;gap:22px;margin-bottom:4px}
.s11-leg span{display:flex;align-items:center;gap:8px;font-family:var(--mono);font-size:10.5px;letter-spacing:.04em;color:var(--mut)}
.s11-leg i{display:inline-block;width:20px;height:0;border-top:2.5px solid}
.scen{border-top:1px solid var(--line2);padding:11px 0 10px}
.scen:first-child{border-top:none;padding-top:0}
.scen .t{display:flex;justify-content:space-between;align-items:baseline;gap:10px}
.scen .t b{font-family:var(--serif);font-size:20px;font-weight:700}
.scen .t span{font-family:var(--mono);font-size:10.5px;color:var(--mut)}
.scen p{font-size:12.5px;color:var(--mut);line-height:1.45;margin-top:2px}
.scen .m{display:flex;gap:18px;margin-top:7px}
.scen .m b{font-family:var(--mono);font-size:12.5px;font-weight:700}
.scen .m small{display:block;font-family:var(--mono);font-size:9.5px;letter-spacing:.06em;text-transform:uppercase;color:var(--dim);font-weight:400;margin-bottom:1px}
.s11-foot{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:10px;border-top:1px solid var(--ink);padding-top:10px}
.s11-foot b{display:block;font-family:var(--serif);font-weight:700;font-size:19px;line-height:1.15}
.s11-foot span{display:block;font-size:11.5px;color:var(--mut);margin-top:2px;line-height:1.4}

/* S12 risks */
.s12-grid{display:grid;grid-template-columns:560px 1fr;gap:48px;margin-top:16px;align-items:start}
.rk-item{display:grid;grid-template-columns:34px 1fr;gap:12px;padding:7px 0 8px;border-bottom:1px solid var(--line2)}
.rk-item:last-child{border-bottom:none}
.rk-item i{font-style:normal;width:26px;height:26px;border-radius:50%;border:1px solid var(--acc);color:var(--acc);display:grid;place-items:center;font-family:var(--mono);font-size:11.5px;margin-top:1px}
.rk-item b{display:block;font-family:var(--serif);font-size:18px;font-weight:700;line-height:1.25}
.rk-item p{font-size:12.5px;line-height:1.45;color:var(--mut);margin-top:2px}
.rk-item small{display:block;font-family:var(--mono);font-size:10.5px;color:var(--acc);margin-top:3px}

/* S13 team */
.s13-grid{display:grid;grid-template-columns:1fr 420px;gap:44px;margin-top:16px}
.pgrid{display:grid;grid-template-columns:1fr 1fr;gap:12px 14px}
.pcard{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:12px 16px 12px}
.pcard .role{display:block;font-family:var(--mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--acc);margin-bottom:4px}
.pcard b{display:block;font-family:var(--serif);font-size:20px;font-weight:700;line-height:1.15}
.pcard p{font-size:12.5px;line-height:1.45;color:var(--mut);margin-top:4px}
.pcard small{display:block;font-family:var(--mono);font-size:10.5px;color:var(--ink);margin-top:6px;padding-top:6px;border-top:1px solid var(--line2)}
.s13-kpi{display:grid;grid-template-columns:1fr 1fr;gap:0;border-top:1px solid var(--ink);margin-bottom:12px}
.s13-kpi div{padding:9px 0 10px;border-bottom:1px solid var(--line2)}
.s13-kpi div:nth-child(odd){padding-right:14px;border-right:1px solid var(--line2)}
.s13-kpi div:nth-child(even){padding-left:14px}
.s13-kpi span{display:block;font-family:var(--mono);font-size:9.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--mut);margin-bottom:3px}
.s13-kpi b{font-family:var(--serif);font-weight:700;font-size:27px;line-height:1}
.s13-cap{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:7px}
.s13-cap b{font-family:var(--serif);font-size:19px;font-weight:700}
.trk{width:100%;border-collapse:collapse}
.trk th{font-family:var(--mono);font-size:9.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--mut);font-weight:400;text-align:left;padding:0 0 6px;border-bottom:1px solid var(--ink)}
.trk th:last-child{text-align:right}
.trk td{padding:7px 0;border-bottom:1px solid var(--line2);font-size:12.5px;color:#3A362F}
.trk td:first-child{font-family:var(--mono);font-size:11.5px;color:var(--ink);white-space:nowrap;padding-right:10px}
.trk td:last-child{text-align:right;font-family:var(--mono);font-size:10.5px;color:var(--mut);white-space:nowrap;padding-left:8px}
CSS;
file_put_contents("$dir/style.css", $css);

function topbar(string $n): string {
    return '<div class="top"><div class="l"><span class="logo-word">ГК «Север»</span><span class="bar"></span><span class="sub">жилой квартал «Северный склон»</span></div><span class="code">СВ-26/01-ПП · лист ' . $n . '/13</span></div>';
}
function bot(): string {
    return '<div class="bot"><span>Екатеринбург · Верх-Исетский район · участок 2,1 га</span><span>Презентация для партнёров · 2026 · конфиденциально</span></div>';
}

function elev(int $x0, int $w, int $top, int $floors, string $fill = '#E8E2D6'): string {
    $fh = (300 - $top) / $floors;
    $bays = max(3, (int)round($w / 52));
    $bw = $w / $bays;
    $s = '<rect x="' . $x0 . '" y="' . $top . '" width="' . $w . '" height="' . (300 - $top) . '" fill="' . $fill . '" stroke="#1D1B17" stroke-width="1.4"/>';
    $s .= '<rect x="' . ($x0 - 5) . '" y="' . ($top - 8) . '" width="' . ($w + 10) . '" height="9" fill="#1D1B17"/>';
    for ($f = 0; $f < $floors; $f++) {
        $fy = $top + $f * $fh;
        if ($f > 0) {
            $s .= '<line x1="' . $x0 . '" y1="' . round($fy, 1) . '" x2="' . ($x0 + $w) . '" y2="' . round($fy, 1) . '" stroke="#1D1B17" stroke-width=".8" opacity=".5"/>';
        }
        for ($b = 0; $b < $bays; $b++) {
            $bx = $x0 + $b * $bw;
            if (($b + $f * 2) % 5 === 4) {
                continue;
            }
            $s .= '<rect x="' . round($bx + 5, 1) . '" y="' . round($fy + 5, 1) . '" width="' . round($bw - 10, 1) . '" height="' . round($fh - 10, 1) . '" fill="#C7D0CD" opacity=".8"/>';
        }
    }
    for ($b = 1; $b < $bays; $b++) {
        $bx = $x0 + $b * $bw;
        $s .= '<line x1="' . round($bx, 1) . '" y1="' . $top . '" x2="' . round($bx, 1) . '" y2="300" stroke="#1D1B17" stroke-width=".8" opacity=".35"/>';
    }
    return $s;
}
function tree(int $cx, int $h, int $r): string {
    $cy = 300 - $h;
    return '<line x1="' . $cx . '" y1="300" x2="' . $cx . '" y2="' . ($cy + $r - 2) . '" stroke="#1D1B17" stroke-width="1.3"/><circle cx="' . $cx . '" cy="' . $cy . '" r="' . $r . '" fill="#D6DBC9" stroke="#1D1B17" stroke-width="1.2"/><path d="M' . round($cx - $r * 0.45) . ' ' . ($cy + 2) . ' Q' . $cx . ' ' . round($cy - $r * 0.5) . ' ' . round($cx + $r * 0.4) . ' ' . ($cy + 3) . '" fill="none" stroke="#1D1B17" stroke-width=".8" opacity=".5"/>';
}
function person(int $x, int $y = 300, int $h = 26): string {
    $top = $y - $h;
    return '<g stroke="#1D1B17" stroke-width="1.3" fill="none"><circle cx="' . $x . '" cy="' . ($top + 3) . '" r="2.6" fill="#1D1B17" stroke="none"/><line x1="' . $x . '" y1="' . ($top + 6) . '" x2="' . $x . '" y2="' . ($y - 11) . '"/><line x1="' . $x . '" y1="' . ($y - 11) . '" x2="' . ($x - 4) . '" y2="' . $y . '"/><line x1="' . $x . '" y1="' . ($y - 11) . '" x2="' . ($x + 4) . '" y2="' . $y . '"/></g>';
}

$slides = [];

/* ---------------- S01 COVER ---------------- */
$ev = '<svg width="900" height="360" viewBox="0 0 900 360" style="display:block">';
$ev .= '<line x1="0" y1="300" x2="900" y2="300" stroke="#1D1B17" stroke-width="1.6"/>';
$ev .= '<line x1="0" y1="330" x2="900" y2="330" stroke="#1D1B17" stroke-width=".8" opacity=".5"/>';
$ev .= elev(26, 190, 78, 12);
$ev .= elev(240, 200, 140, 9, '#E3DCCF');
$ev .= elev(464, 156, 190, 8, '#EAE4D8');
$ev .= elev(644, 232, 212, 6, '#E6E0D4');
// террасы на крыше корпуса 4
$ev .= '<rect x="744" y="202" width="124" height="10" fill="#D6DBC9" stroke="#1D1B17" stroke-width="1.1"/>';
for ($i = 0; $i < 3; $i++) {
    $tx = 762 + $i * 38;
    $ev .= '<line x1="' . $tx . '" y1="202" x2="' . $tx . '" y2="190" stroke="#1D1B17" stroke-width="1"/><circle cx="' . $tx . '" cy="184" r="8" fill="#C8D1BA" stroke="#1D1B17" stroke-width="1"/>';
}
$ev .= tree(8, 44, 14) . tree(226, 56, 18) . tree(450, 50, 16) . tree(630, 52, 17) . tree(892, 60, 20);
$ev .= person(320, 300, 27) . person(342, 300, 24) . person(560, 300, 25) . person(700, 300, 27) . person(722, 300, 23);
$ev .= '<g font-family="Consolas" font-size="10.5" fill="#6E695F" text-anchor="middle"><text x="121" y="348">корпус 1 · 12 эт.</text><text x="340" y="348">корпус 2 · 9 эт.</text><text x="542" y="348">корпус 3 · 8 эт.</text><text x="760" y="348">корпус 4 · 6 эт.</text></g>';
$ev .= '<g stroke="#1D1B17" stroke-width=".8"><line x1="26" y1="318" x2="26" y2="334"/><line x1="216" y1="318" x2="216" y2="334"/><line x1="240" y1="318" x2="240" y2="334"/><line x1="440" y1="318" x2="440" y2="334"/><line x1="464" y1="318" x2="464" y2="334"/><line x1="620" y1="318" x2="620" y2="334"/><line x1="644" y1="318" x2="644" y2="334"/><line x1="876" y1="318" x2="876" y2="334"/></g>';
$ev .= '</svg>';

$s = '<div class="slide">' . topbar('01');
$s .= '<div class="sun"></div>';
$s .= '<div class="cover-ov">Проектная декларация · жилой квартал бизнес-класса</div>';
$s .= '<div class="cover-title">Северный склон</div>';
$s .= '<div class="cover-sub">504 квартиры на склоне к Исети, <i>в двенадцати минутах от центра Екатеринбурга</i></div>';
$s .= '<div class="cover-stats"><div><b>2,1 га</b><span>площадь участка</span></div><div><b>78 400 м²</b><span>общая площадь</span></div><div><b>2026–2028</b><span>срок реализации</span></div></div>';
$s .= '<div class="cover-stamp">4 корпуса · 6–12 этажей<br>двор без машин</div>';
$s .= '<div class="cover-elev">' . $ev . '</div>';
$s .= bot() . '</div>';
$slides['s01'] = $s;

/* ---------------- S02 IDEA ---------------- */
$cont = '<svg class="contours" width="400" height="230" viewBox="0 0 470 270">';
$cont .= '<g fill="none" stroke="#1D1B17" stroke-width="1.1" opacity=".55">';
$cont .= '<path d="M14 66 C90 40 150 84 236 62 C330 38 392 70 458 52"/>';
$cont .= '<path d="M8 104 C96 78 160 120 250 98 C330 78 396 106 462 92"/>';
$cont .= '<path d="M6 144 C92 122 170 158 256 138 C336 120 402 146 464 134"/>';
$cont .= '<path d="M10 186 C104 166 176 198 268 180 C346 164 408 188 462 178"/>';
$cont .= '<path d="M18 228 C112 210 188 238 282 222 C354 210 414 228 458 220"/>';
$cont .= '</g>';
$cont .= '<g font-family="Consolas" font-size="9.5" fill="#96907F"><text x="460" y="48" text-anchor="end">262,0</text><text x="460" y="88" text-anchor="end">259,2</text><text x="460" y="130" text-anchor="end">256,4</text><text x="460" y="174" text-anchor="end">253,6</text></g>';
$cont .= '<polygon points="150,90 330,76 366,150 310,214 170,206 118,150" fill="rgba(180,83,42,.08)" stroke="#B4532A" stroke-width="1.6" stroke-dasharray="6 4"/>';
$bld = [[178, 106, 44, 18, -8], [262, 100, 46, 18, -8], [250, 160, 48, 18, -6], [168, 158, 42, 16, -6]];
foreach ($bld as $b) {
    $cont .= '<rect x="' . $b[0] . '" y="' . $b[1] . '" width="' . $b[2] . '" height="' . $b[3] . '" fill="#1D1B17" transform="rotate(' . $b[4] . ' ' . ($b[0] + $b[2] / 2) . ' ' . ($b[1] + $b[3] / 2) . ')"/>';
}
$cont .= '<text x="118" y="248" font-family="Consolas" font-size="10.5" fill="#B4532A" letter-spacing="1.5">СХЕМА ПОСАДКИ · ГОРИЗОНТАЛИ 2,8 М</text>';
$cont .= '</svg>';

$s = '<div class="slide">' . topbar('02') . '<div class="content">';
$s .= '<div class="kick">02 — Идея</div>';
$s .= '<h1 class="t" style="max-width:1000px;font-size:56px;margin-top:20px">Дом начинается не с фасада,<br>а с топографии</h1>';
$s .= $cont;
$s .= '<div class="nd-grid">';
$nds = [
    ['01', 'Рельеф', 'Участок спускается к пруду четырьмя террасами с перепадом 8,4 метра. Каждый корпус стоит на своей отметке и получает собственный вид — от двора до воды.'],
    ['02', 'Свет', 'Корпуса развёрнуты веером по склону: юго-западные секции получают солнце до 21:00 в июне, а окна во двор не смотрят в окна соседа.'],
    ['03', 'Двор', 'Машины уходят под землю с первого дня стройки. Наверху — 0,86 га двора без машин: тихие сады, детские площадки и маршрут к школе, не пересекающий проезды.'],
];
foreach ($nds as $n) {
    $s .= '<div class="nd"><span class="n">' . $n[0] . '</span><h3>' . $n[1] . '</h3><p>' . $n[2] . '</p></div>';
}
$s .= '</div>';
$s .= '<div class="manifesto"><div class="q">«Мы не выравнивали склон в плиту — мы поставили на него дома»</div><p>Из этого решения выросла вся планировка: подъезды-галереи вместо тёмных лестничных клеток, видовые террасы на каждом втором этаже и подземный паркинг, въезд в который спрятан за стилобатом коммерции. Проект прошёл государственную экспертизу в марте 2026 года.</p></div>';
$s .= '</div>' . bot() . '</div>';
$slides['s02'] = $s;

/* ---------------- S03 PASSPORT / SECTION ---------------- */
$sec = '<svg width="680" height="560" viewBox="0 0 680 560">';
// terrain
$sec .= '<polygon points="0,230 170,230 190,300 360,300 380,380 540,380 560,470 680,470 680,560 0,560" fill="#E7E0D2"/>';
// terrace hatch ticks
for ($i = 0; $i < 34; $i++) {
    $hx = 8 + $i * 20;
    $hy = 560 - 34 - ($i % 4) * 4;
    $sec .= '<line x1="' . $hx . '" y1="' . $hy . '" x2="' . ($hx - 14) . '" y2="' . ($hy + 22) . '" stroke="#1D1B17" stroke-width=".8" opacity=".3"/>';
}
$sec .= '<polyline points="0,230 170,230 190,300 360,300 380,380 540,380 560,470 680,470" fill="none" stroke="#1D1B17" stroke-width="1.8"/>';
function sect(int $x, int $w, int $top, int $base, int $floors): string {
    $fh = ($base - $top) / $floors;
    $s = '<rect x="' . $x . '" y="' . $top . '" width="' . $w . '" height="' . ($base - $top) . '" fill="#F6F3EC" stroke="#1D1B17" stroke-width="1.6"/>';
    $s .= '<line x1="' . ($x - 4) . '" y1="' . $top . '" x2="' . ($x + $w + 4) . '" y2="' . $top . '" stroke="#1D1B17" stroke-width="3.4"/>';
    for ($f = 1; $f < $floors; $f++) {
        $fy = $top + $f * $fh;
        $s .= '<line x1="' . $x . '" y1="' . round($fy, 1) . '" x2="' . ($x + $w) . '" y2="' . round($fy, 1) . '" stroke="#1D1B17" stroke-width=".7" opacity=".55"/>';
    }
    $bays = max(2, (int)round($w / 34));
    for ($b = 1; $b < $bays; $b++) {
        $bx = $x + $b * $w / $bays;
        $s .= '<line x1="' . round($bx, 1) . '" y1="' . $top . '" x2="' . round($bx, 1) . '" y2="' . $base . '" stroke="#1D1B17" stroke-width=".6" opacity=".22"/>';
    }
    return $s;
}
$sec .= sect(34, 116, 50, 230, 12);
$sec .= sect(216, 108, 170, 300, 9);
$sec .= sect(396, 98, 258, 380, 8);
$sec .= sect(566, 98, 378, 470, 6);
// fill ground inside below buildings (to avoid fill overlap edges) - redraw terrain line segments under buildings
$sec .= '<line x1="0" y1="230" x2="170" y2="230" stroke="#1D1B17" stroke-width="1.8"/><line x1="190" y1="300" x2="360" y2="300" stroke="#1D1B17" stroke-width="1.8"/><line x1="380" y1="380" x2="540" y2="380" stroke="#1D1B17" stroke-width="1.8"/><line x1="560" y1="470" x2="680" y2="470" stroke="#1D1B17" stroke-width="1.8"/>';
// levels
$lv = [[230, '+262,0'], [300, '+259,2'], [380, '+256,4'], [470, '+253,6']];
foreach ($lv as $l) {
    $sec .= '<g stroke="#B4532A" stroke-width="1"><line x1="4" y1="' . $l[0] . '" x2="16" y2="' . $l[0] . '"/><path d="M4 ' . ($l[0] - 4) . ' L4 ' . ($l[0] + 4) . ' L10 ' . $l[0] . ' Z" fill="#B4532A" stroke="none"/></g>';
    $sec .= '<text x="20" y="' . ($l[0] - 5) . '" font-family="Consolas" font-size="10.5" fill="#B4532A">' . $l[1] . '</text>';
}
$sec .= '<g font-family="Consolas" font-size="10.5" fill="#6E695F" text-anchor="middle"><text x="92" y="546">К1 · 12 эт.</text><text x="270" y="546">К2 · 9 эт.</text><text x="445" y="546">К3 · 8 эт.</text><text x="615" y="546">К4 · 6 эт.</text></g>';
$sec .= person(186, 230, 22) . person(378, 300, 22) . person(556, 380, 22) . person(456, 470, 22);
$sec .= '<line x1="34" y1="20" x2="664" y2="20" stroke="#1D1B17" stroke-width=".8" stroke-dasharray="3 4"/><text x="350" y="14" font-family="Consolas" font-size="10" fill="#6E695F" text-anchor="middle" letter-spacing="1">ПЕРЕПАД РЕЛЬЕФА 8,4 М</text>';
$sec .= '</svg>';

$s = '<div class="slide">' . topbar('03') . '<div class="content">';
$s .= '<div class="kick">03 — Паспорт проекта</div>';
$s .= '<h1 class="t">Четыре корпуса на четырёх террасах</h1>';
$s .= '<div class="s03-grid"><div>';
$s .= '<div class="big-num"><b>504</b><span><i>квартиры</i>от студий 24 м² до четырёхкомнатных 112 м²</span></div>';
$s .= '<div class="plist">';
$pls = [
    ['Корпуса', '4 корпуса переменной этажности 6–12 <small>(К1 — 12 эт., К2 — 9 эт., К3 — 8 эт., К4 — 6 эт.)</small>'],
    ['Общая площадь', '78 400 м²'],
    ['Продаваемая площадь', '38 900 м²'],
    ['Структура квартирографии', 'студии — 18% · 1-комн. — 34% · 2-комн. — 31% · 3–4-комн. — 17%'],
    ['Подземный паркинг', '287 машиномест, въезд со стороны бульвара'],
    ['Коммерция на первой линии', '1 800 м²: пекарня, аптека, детский центр'],
    ['Озеленение участка', '41% · 0,86 га двора без машин'],
    ['Срок реализации', 'II квартал 2026 — IV квартал 2028'],
];
foreach ($pls as $p) {
    $s .= '<div class="pl"><span>' . $p[0] . '</span><b>' . $p[1] . '</b></div>';
}
$s .= '</div></div><div>' . $sec . '<div class="s04-cap"><span class="note">Разрез 1–1 · посадка корпусов на рельеф · М 1:500</span><span class="note">отметки в балтийской системе</span></div></div></div>';
$s .= '</div>' . bot() . '</div>';
$slides['s03'] = $s;

/* ---------------- S04 ARCHITECTURE / FACADE ---------------- */
$fa = '<svg width="900" height="560" viewBox="0 0 900 560">';
$fa .= '<defs><pattern id="brick" width="26" height="12" patternUnits="userSpaceOnUse"><rect width="26" height="12" fill="#C0805E"/><path d="M0 12 H26 M0 6 H26 M13 0 V6 M0 6 V12" stroke="#9C5A3A" stroke-width="1" opacity=".55"/></pattern>';
$fa .= '<pattern id="brick2" width="26" height="12" patternUnits="userSpaceOnUse" patternTransform="translate(13,0)"><rect width="26" height="12" fill="#B97757"/><path d="M0 12 H26 M0 6 H26 M13 0 V6 M0 6 V12" stroke="#965537" stroke-width="1" opacity=".5"/></pattern></defs>';
// parapet
$fa .= '<rect x="12" y="86" width="876" height="14" fill="#3A3631"/>';
$fa .= '<line x1="12" y1="86" x2="888" y2="86" stroke="#1D1B17" stroke-width="1.6"/>';
// zone 1 clinker
$fa .= '<rect x="20" y="100" width="286" height="420" fill="url(#brick)"/>';
for ($f = 0; $f < 6; $f++) {
    $fy = 100 + $f * 70;
    for ($b = 0; $b < 3; $b++) {
        $bx = 34 + $b * 90;
        $fa .= '<rect x="' . $bx . '" y="' . ($fy + 18) . '" width="62" height="40" fill="#AEC0C2" stroke="#1D1B17" stroke-width="1.3"/>';
        $fa .= '<line x1="' . ($bx + 31) . '" y1="' . ($fy + 18) . '" x2="' . ($bx + 31) . '" y2="' . ($fy + 58) . '" stroke="#1D1B17" stroke-width="1"/>';
        $fa .= '<line x1="' . ($bx - 4) . '" y1="' . ($fy + 60) . '" x2="' . ($bx + 66) . '" y2="' . ($fy + 60) . '" stroke="#1D1B17" stroke-width="1.6"/>';
        $fa .= '<polygon points="' . ($bx + 4) . ',' . ($fy + 22) . ' ' . ($bx + 26) . ',' . ($fy + 22) . ' ' . ($bx + 10) . ',' . ($fy + 56) . ' ' . ($bx + 4) . ',' . ($fy + 56) . '" fill="#C5D4D4" opacity=".6"/>';
    }
}
// zone 2 fibrocement
$fa .= '<rect x="306" y="100" width="264" height="420" fill="#D6CDBB"/>';
$fa .= '<rect x="306" y="100" width="34" height="420" fill="#45413A"/>';
for ($f = 0; $f < 6; $f++) {
    $fy = 100 + $f * 70;
    $fa .= '<line x1="306" y1="' . ($fy + 70) . '" x2="570" y2="' . ($fy + 70) . '" stroke="#1D1B17" stroke-width="1.2" opacity=".55"/>';
    for ($b = 0; $b < 3; $b++) {
        $bx = 352 + $b * 74;
        if (($b + $f) % 4 === 3) {
            continue;
        }
        $fa .= '<rect x="' . $bx . '" y="' . ($fy + 20) . '" width="56" height="36" fill="#AEC0C2" stroke="#1D1B17" stroke-width="1.3"/>';
        $fa .= '<polygon points="' . ($bx + 4) . ',' . ($fy + 24) . ' ' . ($bx + 24) . ',' . ($fy + 24) . ' ' . ($bx + 10) . ',' . ($fy + 52) . ' ' . ($bx + 4) . ',' . ($fy + 52) . '" fill="#C5D4D4" opacity=".6"/>';
    }
}
for ($x = 340; $x < 570; $x += 46) {
    $fa .= '<line x1="' . $x . '" y1="100" x2="' . $x . '" y2="520" stroke="#1D1B17" stroke-width=".8" opacity=".3"/>';
}
// zone 3 terraces recess
$fa .= '<rect x="570" y="100" width="310" height="420" fill="#4B463E"/>';
for ($f = 0; $f < 6; $f++) {
    $fy = 100 + $f * 70;
    // back wall glazing
    $fa .= '<rect x="590" y="' . ($fy + 8) . '" width="270" height="40" fill="#37414A" stroke="#1D1B17" stroke-width="1"/>';
    $fa .= '<line x1="680" y1="' . ($fy + 8) . '" x2="680" y2="' . ($fy + 48) . '" stroke="#1D1B17" stroke-width="1.2"/>';
    $fa .= '<line x1="770" y1="' . ($fy + 8) . '" x2="770" y2="' . ($fy + 48) . '" stroke="#1D1B17" stroke-width="1.2"/>';
    // deck
    $fa .= '<rect x="570" y="' . ($fy + 52) . '" width="310" height="16" fill="#A97445" stroke="#1D1B17" stroke-width="1"/>';
    for ($i = 0; $i < 15; $i++) {
        $fa .= '<line x1="' . (578 + $i * 21) . '" y1="' . ($fy + 52) . '" x2="' . (578 + $i * 21) . '" y2="' . ($fy + 68) . '" stroke="#7C5330" stroke-width=".8" opacity=".7"/>';
    }
    // balustrade
    $fa .= '<rect x="570" y="' . ($fy + 30) . '" width="310" height="22" fill="rgba(174,192,194,.38)" stroke="#1D1B17" stroke-width="1.1"/>';
    for ($x = 586; $x < 880; $x += 24) {
        $fa .= '<line x1="' . $x . '" y1="' . ($fy + 30) . '" x2="' . $x . '" y2="' . ($fy + 52) . '" stroke="#1D1B17" stroke-width=".7" opacity=".55"/>';
    }
    // plants on some terraces
    if ($f % 2 === 1) {
        $py = $fy + 52;
        $fa .= '<rect x="606" y="' . ($py - 12) . '" width="26" height="12" fill="#8A6A4A" stroke="#1D1B17" stroke-width="1"/>';
        $fa .= '<circle cx="612" cy="' . ($py - 20) . '" r="10" fill="#7D8F6F" stroke="#1D1B17" stroke-width="1"/><circle cx="626" cy="' . ($py - 24) . '" r="11" fill="#8B9C7B" stroke="#1D1B17" stroke-width="1"/>';
        $fa .= '<rect x="836" y="' . ($py - 14) . '" width="24" height="14" fill="#8A6A4A" stroke="#1D1B17" stroke-width="1"/>';
        $fa .= '<circle cx="846" cy="' . ($py - 26) . '" r="12" fill="#7D8F6F" stroke="#1D1B17" stroke-width="1"/><circle cx="860" cy="' . ($py - 22) . '" r="9" fill="#8B9C7B" stroke="#1D1B17" stroke-width="1"/>';
    }
}
// zone dividers
$fa .= '<line x1="306" y1="100" x2="306" y2="520" stroke="#1D1B17" stroke-width="2"/><line x1="570" y1="100" x2="570" y2="520" stroke="#1D1B17" stroke-width="2"/>';
// ground
$fa .= '<line x1="0" y1="520" x2="900" y2="520" stroke="#1D1B17" stroke-width="1.8"/>';
for ($i = 0; $i < 26; $i++) {
    $hx = 14 + $i * 35;
    $fa .= '<line x1="' . $hx . '" y1="" x2="" y2=""/>';
}
$fa = str_replace('<line x1="" y1="" x2="" y2=""/>', '', $fa);
for ($i = 0; $i < 24; $i++) {
    $hx = 16 + $i * 38;
    $fa .= '<line x1="' . $hx . '" y1="528" x2="' . ($hx - 12) . '" y2="548" stroke="#1D1B17" stroke-width=".8" opacity=".35"/>';
}
$fa .= person(64, 520, 26) . person(88, 520, 23) . person(700, 520, 26);
// markers
$mk = [[120, 128, '1'], [322, 128, '2'], [820, 178, '3']];
foreach ($mk as $m) {
    $fa .= '<circle cx="' . $m[0] . '" cy="' . $m[1] . '" r="15" fill="#B4532A" stroke="#F6F1E7" stroke-width="2.5"/><text x="' . $m[0] . '" y="' . ($m[1] + 4.5) . '" font-family="Consolas" font-weight="700" font-size="13.5" fill="#F6F1E7" text-anchor="middle">' . $m[2] . '</text>';
}
$fa .= '</svg>';

$s = '<div class="slide">' . topbar('04') . '<div class="content">';
$s .= '<div class="kick">04 — Архитектура</div>';
$s .= '<h1 class="t">Три материала и одна линия карниза</h1>';
$s .= '<div class="s04-grid"><div>';
$feats = [
    ['1', 'Клинкер ручной формовки', 'Цоколь и первые два этажа. Тёплый красно-коричневый оттенок, который не боится реагентов и через десять лет выглядит только благороднее.'],
    ['2', 'Фиброцементные панели', 'Верхние этажи: песочные и графитовые кассеты чередуются по вертикали. Графитовая вставка подчёркивает лестничный узел.'],
    ['3', 'Террасы-карманы', 'На каждом втором этаже — вырезанные лоджии 3,2 метра с лиственничным настилом, стеклянным ограждением и местом под растения.'],
];
foreach ($feats as $f) {
    $s .= '<div class="feat"><span class="n">' . $f[0] . '</span><div><b>' . $f[1] . '</b><p>' . $f[2] . '</p></div></div>';
}
$sw = [['#B4532A', 'Клинкер', '#B4532A'], ['#D6CDBB', 'Фиброцемент · песок', '#D6CDBB'], ['#45413A', 'Фиброцемент · графит', '#45413A'], ['#A97445', 'Лиственница', '#A97445'], ['#AEC0C2', 'Стекло', '#AEC0C2']];
$s .= '<div class="swatches">';
foreach ($sw as $x) {
    $s .= '<div class="sw"><i style="background:' . $x[0] . '"></i><b>' . $x[1] . '</b><span>' . $x[2] . '</span></div>';
}
$s .= '</div></div><div>' . $fa . '<div class="s04-cap"><span class="note">Фрагмент фасада по оси Б–В · М 1:100</span><span class="note">всего в отделке 5 материалов, 3 — ведущие</span></div></div></div>';
$s .= '</div>' . bot() . '</div>';
$slides['s04'] = $s;

/* ---------------- S05 MASTERPLAN ---------------- */
$plan = '<svg width="1080" height="560" viewBox="0 0 1080 560">';
// site boundary
$plan .= '<polygon points="70,60 900,34 1030,180 986,470 760,530 180,520 44,330" fill="#E8E2D5" stroke="#1D1B17" stroke-width="1.6" stroke-dasharray="9 6"/>';
// green courtyard
$plan .= '<path d="M250,180 C330,150 470,140 600,168 C720,194 780,260 760,340 C740,420 640,470 520,468 C400,466 300,440 250,380 C210,330 200,230 250,180 Z" fill="#D4DAC6" stroke="#33463B" stroke-width="1.1" stroke-dasharray="3 5" opacity=".95"/>';
// green along north
$plan .= '<path d="M90,86 C240,64 620,50 880,58 C890,86 890,100 880,112 C640,96 300,110 110,136 C96,120 88,104 90,86 Z" fill="#D4DAC6" opacity=".8"/>';
// paths
$plan .= '<g fill="none" stroke="#F6F2E9" stroke-width="11" stroke-linecap="round"><path d="M548,540 C552,470 566,400 560,320 C556,260 540,220 520,190"/><path d="M560,320 C640,312 720,300 800,300"/><path d="M560,320 C480,330 400,322 300,330"/><path d="M300,330 C280,270 260,230 240,206"/></g>';
$plan .= '<g fill="none" stroke="#B4532A" stroke-width="1.6" stroke-dasharray="2 6"><path d="M548,540 C552,470 566,400 560,320 C556,260 540,220 520,190"/></g>';
// buildings
$plan .= '<g fill="#26231F" stroke="#1D1B17" stroke-width="1.5">';
$plan .= '<polygon points="118,120 430,100 432,176 196,190 196,300 128,305"/>'; // K1
$plan .= '<polygon points="700,86 918,74 926,152 706,166 700,262 640,266 640,158 700,154"/>'; // K2
$plan .= '<polygon points="372,392 500,384 500,420 716,406 718,470 374,484"/>'; // K3
$plan .= '<polygon points="106,356 262,346 266,462 160,470 156,440 112,444"/>'; // K4
$plan .= '</g>';
// roof lines for style
$plan .= '<g stroke="#5A554C" stroke-width=".8" opacity=".8" fill="none"><line x1="134" y1="140" x2="420" y2="122"/><line x1="134" y1="160" x2="420" y2="142"/><line x1="704" y1="106" x2="906" y2="95"/><line x1="704" y1="126" x2="906" y2="115"/><line x1="392" y1="414" x2="702" y2="398"/><line x1="392" y1="438" x2="702" y2="422"/><line x1="122" y1="380" x2="248" y2="372"/><line x1="122" y1="406" x2="248" y2="398"/></g>';
// playground
$plan .= '<circle cx="600" cy="290" r="36" fill="#EAD9C8" stroke="#B4532A" stroke-width="1.4" stroke-dasharray="4 4"/><circle cx="588" cy="278" r="7" fill="none" stroke="#B4532A" stroke-width="1.2"/><path d="M600 310 L618 286 M618 286 L630 298" stroke="#B4532A" stroke-width="1.4" fill="none"/>';
// sports court
$plan .= '<rect x="420" y="216" width="86" height="52" rx="4" fill="#DCE3E4" stroke="#33463B" stroke-width="1.3"/><line x1="463" y1="216" x2="463" y2="268" stroke="#33463B" stroke-width="1.1"/><circle cx="463" cy="242" r="9" fill="none" stroke="#33463B" stroke-width="1.1"/>';
// trees
$tr = [[270, 220, 12], [320, 190, 10], [300, 300, 11], [360, 250, 9], [680, 210, 12], [720, 300, 13], [660, 360, 11], [470, 350, 10], [380, 440, 12], [720, 440, 11], [270, 420, 10], [760, 140, 10], [150, 80, 9], [450, 70, 10], [830, 60, 9]];
foreach ($tr as $t) {
    $plan .= '<circle cx="' . $t[0] . '" cy="' . $t[1] . '" r="' . $t[2] . '" fill="#B9C4A6" stroke="#33463B" stroke-width="1.1"/><circle cx="' . ($t[0] + 2) . '" cy="' . ($t[1] - 1) . '" r="1.6" fill="#33463B"/>';
}
// parking ramp
$plan .= '<rect x="286" y="466" width="70" height="34" fill="#D9D2C2" stroke="#1D1B17" stroke-width="1.3"/><g stroke="#6E695F" stroke-width="1"><line x1="292" y1="470" x2="304" y2="494"/><line x1="306" y1="470" x2="318" y2="494"/><line x1="320" y1="470" x2="332" y2="494"/><line x1="334" y1="470" x2="346" y2="494"/></g>';
// north arrow
$plan .= '<g transform="translate(1010,84)"><circle r="20" fill="none" stroke="#1D1B17" stroke-width="1.1"/><path d="M0 -16 L6 8 L0 3 L-6 8 Z" fill="#1D1B17"/><text y="34" font-family="Consolas" font-size="10.5" fill="#1D1B17" text-anchor="middle">С</text></g>';
// scale bar
$plan .= '<g transform="translate(70,536)"><rect x="0" y="0" width="80" height="5" fill="#1D1B17"/><rect x="80" y="0" width="80" height="5" fill="none" stroke="#1D1B17" stroke-width="1"/><text x="0" y="-5" font-family="Consolas" font-size="9.5" fill="#6E695F">0</text><text x="80" y="-5" font-family="Consolas" font-size="9.5" fill="#6E695F" text-anchor="middle">20</text><text x="160" y="-5" font-family="Consolas" font-size="9.5" fill="#6E695F" text-anchor="middle">40 м</text></g>';
// street label
$plan .= '<text x="1034" y="300" font-family="Consolas" font-size="10.5" fill="#6E695F" transform="rotate(86 1034 300)" letter-spacing="2">БУЛЬВАР ТИХИЙ · ПРОЕЗД 6 М</text>';
// markers
$marks = [[280, 148, '1'], [806, 126, '2'], [540, 436, '3'], [186, 408, '4'], [632, 286, '5'], [320, 492, '6']];
foreach ($marks as $m) {
    $plan .= '<circle cx="' . $m[0] . '" cy="' . $m[1] . '" r="14" fill="#B4532A" stroke="#F6F1E7" stroke-width="2.5"/><text x="' . $m[0] . '" y="' . ($m[1] + 4.2) . '" font-family="Consolas" font-weight="700" font-size="12.5" fill="#F6F1E7" text-anchor="middle">' . $m[2] . '</text>';
}
$plan .= '</svg>';

$s = '<div class="slide">' . topbar('05') . '<div class="content">';
$s .= '<div class="kick">05 — Мастер-план</div>';
$s .= '<h1 class="t">Двор без машин, машины — в паркинге</h1>';
$s .= '<div class="s05-grid"><div>' . $plan . '</div><div class="legend-plan">';
$lgs = [
    ['1', 'Корпус 1', '12 этажей, 180 квартир, встроенный детский сад на 80 мест'],
    ['2', 'Корпус 2', '9 этажей, 144 квартиры, видовые секции на пруд'],
    ['3', 'Корпус 3', '8 этажей, 108 квартир, галерейные подъезды'],
    ['4', 'Корпус 4', '6 этажей, 72 квартиры, коммерция на первой линии'],
    ['5', 'Двор без машин', '0,86 га: детская и спортивная площадки, тихий сад, маршрут к школе'],
    ['6', 'Въезд в паркинг', '287 машиномест под двором, въезд с бульвара'],
];
foreach ($lgs as $l) {
    $s .= '<div class="lg"><i>' . $l[0] . '</i><div><b>' . $l[1] . '</b><span>' . $l[2] . '</span></div></div>';
}
$s .= '<p class="note" style="margin-top:14px">Посадка корпусов — по результатам инсоляционного расчёта и ветрового моделирования, март 2026.</p>';
$s .= '</div></div></div>' . bot() . '</div>';
$slides['s05'] = $s;

/* ---------------- S06 LOCATION ---------------- */
$map = '<svg width="760" height="520" viewBox="0 0 760 520">';
// river
$map .= '<path d="M-10,70 C120,40 210,110 330,84 C450,58 520,110 770,60 L770,0 L-10,0 Z" fill="#CFDCDD" opacity=".85"/>';
$map .= '<path d="M-10,70 C120,40 210,110 330,84 C450,58 520,110 770,60" fill="none" stroke="#8FA9AE" stroke-width="1.4"/>';
$map .= '<text x="120" y="52" font-family="Consolas" font-size="10.5" fill="#5E7A80" letter-spacing="2">ИСЕТЬ</text>';
// roads: draw outline + fill
$roads = [
    'M60,470 C200,400 300,360 420,330 C560,296 640,200 700,110',
    'M140,520 C230,430 330,380 420,330 C500,286 520,200 540,60',
    'M-10,300 C140,290 280,280 420,330 C560,380 660,400 770,410',
    'M250,520 C300,440 360,370 420,330',
];
foreach ($roads as $r) {
    $map .= '<path d="' . $r . '" fill="none" stroke="#1D1B17" stroke-width="15" opacity=".16"/>';
    $map .= '<path d="' . $r . '" fill="none" stroke="#F7F4EC" stroke-width="11"/>';
}
foreach ($roads as $r) {
    $map .= '<path d="' . $r . '" fill="none" stroke="#1D1B17" stroke-width="1.1" opacity=".35" stroke-dasharray="10 8"/>';
}
// park
$map .= '<path d="M520,300 C580,270 680,270 740,300 C760,340 730,390 660,396 C600,400 540,380 516,344 Z" fill="#D4DAC6" stroke="#33463B" stroke-width="1.1" stroke-dasharray="3 5"/>';
$map .= '<text x="600" y="350" font-family="Consolas" font-size="10.5" fill="#33463B" letter-spacing="1.2">ПАРК</text>';
// blocks (subtle building footprints)
$blocks = [[120, 150, 70, 44], [210, 180, 56, 40], [300, 140, 74, 46], [380, 220, 60, 40], [480, 180, 64, 42], [600, 150, 58, 40], [140, 340, 70, 44], [240, 380, 58, 40], [560, 430, 76, 44], [660, 400, 56, 38], [80, 220, 52, 36], [680, 230, 46, 34]];
foreach ($blocks as $b) {
    $map .= '<rect x="' . $b[0] . '" y="' . $b[1] . '" width="' . $b[2] . '" height="' . $b[3] . '" fill="#DDD6C8" stroke="#B3AB99" stroke-width=".8"/>';
}
// site marker
$map .= '<circle cx="420" cy="318" r="42" fill="rgba(180,83,42,.1)" stroke="#B4532A" stroke-width="1.3" stroke-dasharray="4 5"/>';
$map .= '<circle cx="420" cy="318" r="13" fill="#B4532A" stroke="#F7F4EC" stroke-width="3"/>';
$map .= '<rect x="436" y="290" width="152" height="24" fill="#B4532A" rx="3"/><text x="444" y="306.5" font-family="Segoe UI" font-weight="600" font-size="12.5" fill="#F6F1E7">СЕВЕРНЫЙ СКЛОН</text>';
// landmarks
$lm = [[300, 112, 'Площадь 1905 года', 286, 104, 'end'], [470, 66, 'Набережная Исети', 504, 52, 'start'], [660, 330, 'Парк Зелёная Роща', 660, 420, 'middle'], [250, 282, 'Школа № 14', 250, 268, 'middle'], [120, 396, 'ТРЦ «Западный»', 132, 420, 'start'], [600, 238, 'Верх-Исетский рынок', 600, 228, 'middle'], [690, 120, 'Выезд на ЕКАД', 668, 134, 'end']];
foreach ($lm as $l) {
    $map .= '<circle cx="' . $l[0] . '" cy="' . $l[1] . '" r="6" fill="#1D1B17"/>';
    $map .= '<text x="' . $l[3] . '" y="' . $l[4] . '" font-family="Segoe UI" font-size="12.5" fill="#1D1B17" text-anchor="' . $l[5] . '">' . $l[2] . '</text>';
}
// metro icons
// legend
$map .= '<g transform="translate(20,486)"><circle cx="12" cy="12" r="10" fill="#B4532A"/><text x="30" y="16.5" font-family="Consolas" font-size="10.5" fill="#6E695F">— жилой квартал «Северный склон»</text><circle cx="266" cy="12" r="6" fill="#1D1B17"/><text x="280" y="16.5" font-family="Consolas" font-size="10.5" fill="#6E695F">— ориентиры</text></g>';
$map .= '</svg>';

$tts = [
    ['4 мин', 'Школа № 14 и детский сад', 'пешком через тихий двор, без перехода проезжих улиц'],
    ['6 мин', 'Трамвай и две автобусные остановки', 'маршруты в центр, на Уралмаш и к вокзалу'],
    ['9 мин', 'Выезд на ЕКАД', 'на автомобиле — западный обход города'],
    ['12 мин', 'Центр · площадь 1905 года', 'на автомобиле; 18 минут на трамвае'],
    ['14 мин', 'Набережная Исети и парк', 'пешая доступность городской рекреации'],
    ['28 мин', 'Аэропорт Кольцово', 'без пробок по ЕКАД, с запасом 10 минут'],
];
$ttHtml = '';
foreach ($tts as $t) {
    $ttHtml .= '<div class="tt"><b>' . $t[0] . '</b><div><b>' . $t[1] . '</b><span>' . $t[2] . '</span></div></div>';
}
$s = '<div class="slide">' . topbar('06') . '<div class="content">';
$s .= '<div class="kick">06 — Локация</div>';
$s .= '<h1 class="t">До центра — 12 минут, до парка — пешком</h1>';
$s .= '<div class="s06-grid"><div>' . $map . '</div><div>' . $ttHtml;
$s .= '<div class="tr-note"><b>Транспортная доступность.</b> Участок примыкает к бульвару с существующей трамвайной линией. До 2028 года город планирует реконструкцию улицы с выделенной полосой — время в пути в центр сократится до 9 минут.</div>';
$s .= '</div></div></div>' . bot() . '</div>';
$slides['s06'] = $s;

/* ---------------- S07 ECONOMICS ---------------- */
$costs = [['Земля', 1080, '#8A8272', 15], ['СМР', 4920, '#33463B', 66], ['Сети и инфраструктура', 640, '#7B8A6E', 9], ['Маркетинг и продажи', 280, '#C29B6A', 4], ['Управление и прочее', 500, '#B4532A', 7]];
$eb = '<svg width="900" height="86" viewBox="0 0 900 86">';
$tot = 7420;
$cx = 0;
foreach ($costs as $c) {
    $cw = 900 * $c[1] / $tot;
    $eb .= '<rect x="' . round($cx, 1) . '" y="34" width="' . round($cw - 2, 1) . '" height="34" rx="2" fill="' . $c[2] . '"/>';
    if ($c[1] > 900) {
        $eb .= '<text x="' . round($cx + 12, 1) . '" y="56" font-family="Consolas" font-size="13" font-weight="700" fill="' . ($c[2] === '#C29B6A' ? '#1D1B17' : '#F6F1E7') . '">' . number_format($c[1], 0, ',', ' ') . ' млн</text>';
    }
    $cx += $cw;
}
$eb .= '<g font-family="Consolas" font-size="11" fill="#6E695F"><text x="0" y="22">СТРУКТУРА ЗАТРАТ · 7 420 МЛН ₽</text><text x="900" y="22" text-anchor="end">СЕБЕСТОИМОСТЬ 191 000 ₽/М²</text></g>';
$eb .= '<line x1="0" y1="76" x2="900" y2="76" stroke="#1D1B17" stroke-width="1"/></svg>';

$rows = '';
foreach ($costs as $c) {
    $rows .= '<div class="erow"><i style="background:' . $c[2] . '"></i><span>' . $c[0] . '</span><span class="v">' . number_format($c[1], 0, ',', ' ') . ' млн ₽</span><span class="p">' . $c[3] . '%</span></div>';
}
$rows .= '<div class="erow tot"><i style="background:transparent"></i><span>Итого затраты на проект</span><span class="v">7 420 млн ₽</span><span class="p">100%</span></div>';

$mgrid = '';
$mcells = [
    ['Выручка от продаж', '9,16', 'млрд ₽', '38 900 м² · средняя цена 235 500 ₽/м²'],
    ['EBITDA проекта', '1,74', 'млрд ₽', 'маржа 19,0% от выручки'],
    ['IRR (проектный)', '27%', '', 'при 100% продаж в течение 14 мес. после ввода'],
    ['LTC (доля кредита)', '58%', '', 'проектное финансирование 4,3 млрд ₽, ставка 16,5%'],
    ['Срок реализации', '44', 'мес.', 'от покупки участка до передачи последнего корпуса'],
    ['NPV @ 18%', '1,2', 'млрд ₽', 'с учётом дисконтирования денежного потока'],
];
foreach ($mcells as $m) {
    $mgrid .= '<div class="mcell"><span>' . $m[0] . '</span><b>' . $m[1] . ($m[2] ? '<em>' . $m[2] . '</em>' : '') . '</b><small>' . $m[3] . '</small></div>';
}
$s = '<div class="slide">' . topbar('07') . '<div class="content">';
$s .= '<div class="kick">07 — Экономика проекта</div>';
$s .= '<h1 class="t">Выручка 9,16 млрд ₽ при марже 19%</h1>';
$s .= '<div class="s07-grid"><div><div class="cap-row"><b>Бюджет проекта</b><span class="note">в ценах II квартала 2026 года, с НДС</span></div>' . $eb;
$s .= '<div style="margin-top:16px">' . $rows . '</div>';
$s .= '<div class="summary"><div><b>235 500 ₽</b><span>средняя цена реализации, м²</span></div><div><b>191 000 ₽</b><span>себестоимость строительства, м²</span></div><div><b>44 500 ₽</b><span>девелоперская маржа с квадратного метра</span></div></div>';
$s .= '<p class="note" style="margin-top:26px;max-width:860px">Допущения: продажи стартуют в IV квартале 2026 года; темп реализации — 30–36 квартир в месяц; эскроу-счета и проектное финансирование по ставке 16,5% годовых. Модель согласована с банком-партнёром в апреле 2026 года.</p>';
$s .= '</div><div>' . $mgrid . '</div></div>';
$s .= '</div>' . bot() . '</div>';
$slides['s07'] = $s;

/* ---------------- S08 GANTT & PARTNERS ---------------- */
$gantt = '<svg width="1460" height="350" viewBox="0 0 1460 350">';
$LX = 330; $CW = 92;
// year headers
$gantt .= '<g font-family="Consolas" font-size="11.5" fill="#1D1B17" letter-spacing="1.5">';
foreach (['2026', '2027', '2028'] as $yi => $yr) {
    $xx = $LX + $yi * 4 * $CW;
    $gantt .= '<text x="' . ($xx + 6) . '" y="18">' . $yr . '</text><line x1="' . $xx . '" y1="24" x2="' . ($xx + 4 * $CW) . '" y2="24" stroke="#1D1B17" stroke-width="1.2"/>';
}
$gantt .= '</g><g font-family="Consolas" font-size="10.5" fill="#6E695F">';
$qLabels = ['I', 'II', 'III', 'IV'];
for ($c = 0; $c < 12; $c++) {
    $xx = $LX + $c * $CW;
    $gantt .= '<text x="' . ($xx + 6) . '" y="40">' . $qLabels[$c % 4] . ' кв.</text>';
    $gantt .= '<line x1="' . $xx . '" y1="24" x2="' . $xx . '" y2="316" stroke="#1D1B17" stroke-width=".7" opacity=".16"/>';
}
$gantt .= '<line x1="1460" y1="24" x2="1460" y2="316" stroke="#1D1B17" stroke-width=".7" opacity=".16"/></g>';
$tasks = [
    ['Проектирование и экспертиза', 0, 2, '#7B8A6E'],
    ['Котлован и подземная часть', 1, 4, '#33463B'],
    ['Монолитный каркас · очереди 1–2', 3, 5, '#33463B'],
    ['Фасады и кровля', 5, 5, '#4A5D50'],
    ['Благоустройство двора и паркинга', 9, 3, '#7B8A6E'],
    ['Ввод · передача ключей', 11, 1, '#B4532A'],
];
$gantt .= '<g font-family="Segoe UI" font-size="15" fill="#1D1B17">';
foreach ($tasks as $i => $t) {
    $y = 56 + $i * 42;
    $gantt .= '<text x="0" y="' . ($y + 20) . '" font-weight="' . ($i === 5 ? '600' : '400') . '">' . $t[0] . '</text>';
    $gantt .= '<line x1="0" y1="' . ($y + 32) . '" x2="1460" y2="' . ($y + 32) . '" stroke="#1D1B17" stroke-width=".6" opacity=".14"/>';
    $gx = $LX + $t[1] * $CW + 4;
    $gw = $t[2] * $CW - 8;
    $gantt .= '<rect x="' . $gx . '" y="' . ($y + 6) . '" width="' . $gw . '" height="18" rx="3" fill="' . $t[3] . '"/>';
}
$gantt .= '</g>';
// milestones
$ms = [[3, 'старт продаж', 0], [7, 'фасады 50%', 1], [11, 'ввод, 4 кв. 2028', 2]];
foreach ($ms as $m) {
    $mx = $LX + $m[0] * $CW + $CW;
    $my = 314;
    $gantt .= '<path d="M' . $mx . ' ' . ($my - 8) . ' L' . ($mx + 8) . ' ' . $my . ' L' . $mx . ' ' . ($my + 8) . ' L' . ($mx - 8) . ' ' . $my . ' Z" fill="#B4532A"/>';
    $gantt .= '<text x="' . $mx . '" y="' . ($my + 24) . '" font-family="Consolas" font-size="10.5" fill="#B4532A" text-anchor="' . ($m[2] === 0 ? 'start' : ($m[2] === 2 ? 'end' : 'middle')) . '">' . $m[1] . '</text>';
}
$gantt .= '</svg>';

$s = '<div class="slide">' . topbar('08') . '<div class="content">';
$s .= '<div class="kick">08 — Реализация и партнёрам</div>';
$s .= '<h1 class="t" style="font-size:48px">Стройка очередями: ключи — в IV квартале 2028 года</h1>';
$s .= '<div class="gantt-wrap">' . $gantt . '</div>';
$s .= '<div class="s08-bottom"><div class="offer">';
$offers = [
    ['01', 'Участие в финансировании', '1,8 млрд ₽ в транше, равном нашему взносу в проект. Доля в проектной компании — от 25%.'],
    ['02', 'Доходность', 'Целевая IRR 24–27% годовых на горизонте 44 месяцев с поквартальной отчётностью.'],
    ['03', 'Обеспечение', 'Земельный участок 2,1 га и проектное финансирование банка-партнёра как старший долг.'],
];
foreach ($offers as $o) {
    $s .= '<div><span class="note" style="color:var(--acc);letter-spacing:.12em;display:block;margin-bottom:6px">' . $o[0] . '</span><b>' . $o[1] . '</b><p>' . $o[2] . '</p></div>';
}
$s .= '</div><div class="cbox"><div class="who">Илья Вахрушев<span>директор по развитию ГК «Север»</span></div><div class="ln"><div><span>E-mail</span>partners@sever-development.ru</div><div><span>Телефон</span>+7 343 210-62-10</div></div></div></div>';
$s .= '</div>' . bot() . '</div>';
$slides['s08'] = $s;

// ===================== S09 — Типология и планировки =====================
function pline(string $d, string $w = '2', string $c = '#1D1B17'): string {
    return '<path d="' . $d . '" stroke="' . $c . '" stroke-width="' . $w . '" fill="none" stroke-linecap="square"/>';
}
function ptxt(float $x, float $y, string $t, string $a = 'middle', float $fs = 6.2): string {
    return '<text x="' . $x . '" y="' . $y . '" text-anchor="' . $a . '" font-family="Consolas,monospace" font-size="' . $fs . '" letter-spacing=".15" fill="#6E695F">' . $t . '</text>';
}
function pwin(float $x1, float $y1, float $x2, float $y2): string {
    return '<line x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '" stroke="#FBF8F1" stroke-width="5"/><line x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '" stroke="#8FA6A9" stroke-width="1.5"/>';
}
function pdoor(string $d, string $leaf): string {
    return '<path d="' . $d . '" stroke="#B4532A" stroke-width=".85" fill="none"/><line ' . $leaf . ' stroke="#B4532A" stroke-width=".95"/>';
}
function psvg(string $inner): string {
    return '<svg viewBox="0 0 200 120" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:block;width:100%;height:auto">' . $inner . '</svg>';
}
function pshell(): string {
    return '<rect x="24" y="14" width="152" height="92" fill="#FBF8F1" stroke="#1D1B17" stroke-width="3"/>';
}
function pbed(float $x, float $y, float $w, float $h, string $pillow): string {
    return '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" fill="#EDE7DA" stroke="#B8B1A2" stroke-width=".7"/><line ' . $pillow . ' stroke="#B8B1A2" stroke-width=".7"/>';
}

$p1 = psvg(pshell()
    . pwin(44, 14, 84, 14) . pwin(24, 30, 24, 64) . pwin(54, 106, 98, 106)
    . pline('M124 14 V36') . pline('M124 52 V68') . pline('M124 88 V106') . pline('M124 62 H176')
    . '<line x1="148" y1="106" x2="166" y2="106" stroke="#FBF8F1" stroke-width="5"/>'
    . pdoor('M140 52 A16 16 0 0 0 124 36', 'x1="124" y1="52" x2="140" y2="52"')
    . pdoor('M166 106 A18 18 0 0 0 148 88', 'x1="148" y1="106" x2="148" y2="88"')
    . pbed(42, 22, 32, 24, 'x1="49" y1="22" x2="49" y2="46"')
    . '<rect x="27" y="68" width="10" height="32" fill="#E6E0D3" stroke="#B8B1A2" stroke-width=".7"/><circle cx="32" cy="76" r="2.6" stroke="#B8B1A2" stroke-width="1"/>'
    . '<circle cx="96" cy="74" r="8" stroke="#B8B1A2" stroke-width="1"/>'
    . ptxt(74, 44, 'КОМНАТА 18,6 М²') . ptxt(150, 44, 'С/У') . ptxt(150, 82, 'ХОЛЛ')
);

$p2 = psvg(pshell()
    . pwin(102, 14, 140, 14) . pwin(24, 30, 24, 64) . pwin(40, 106, 70, 106)
    . pline('M88 14 V74') . pline('M88 92 V106') . pline('M88 66 H176') . pline('M140 66 V76') . pline('M140 92 V106')
    . '<line x1="104" y1="106" x2="122" y2="106" stroke="#FBF8F1" stroke-width="5"/>'
    . pdoor('M74 92 A14 14 0 0 1 88 78', 'x1="88" y1="92" x2="74" y2="92"')
    . pdoor('M126 92 A14 14 0 0 1 140 78', 'x1="140" y1="92" x2="126" y2="92"')
    . pdoor('M104 106 A18 18 0 0 1 122 88', 'x1="122" y1="106" x2="122" y2="88"')
    . pbed(32, 24, 34, 28, 'x1="40" y1="24" x2="40" y2="52"')
    . '<rect x="98" y="22" width="34" height="14" fill="#EDE7DA" stroke="#B8B1A2" stroke-width=".7"/>'
    . '<rect x="140" y="17" width="33" height="10" fill="#E6E0D3" stroke="#B8B1A2" stroke-width=".7"/>'
    . '<circle cx="124" cy="49" r="6.5" stroke="#B8B1A2" stroke-width="1"/>'
    . '<rect x="146" y="70" width="24" height="18" fill="#EDE7DA" stroke="#B8B1A2" stroke-width=".7"/>'
    . ptxt(56, 62, 'СПАЛЬНЯ 13,4') . ptxt(112, 62, 'КУХНЯ-ГОСТИНАЯ') . ptxt(158, 100, 'С/У') . ptxt(98, 76, 'ХОЛЛ')
);

$p3 = psvg(pshell()
    . pwin(34, 14, 68, 14) . pwin(96, 14, 126, 14) . pwin(24, 30, 24, 52) . pwin(148, 14, 172, 14) . pwin(94, 106, 124, 106)
    . pline('M86 14 V74') . pline('M86 92 V106')
    . pline('M86 62 H98') . pline('M112 62 H146') . pline('M164 62 H176')
    . pline('M130 62 V106') . pline('M130 82 H140') . pline('M154 82 H176')
    . pdoor('M72 92 A14 14 0 0 1 86 78', 'x1="86" y1="92" x2="72" y2="92"')
    . pdoor('M112 62 A14 14 0 0 0 98 76', 'x1="98" y1="62" x2="98" y2="76"')
    . pdoor('M154 82 A14 14 0 0 0 140 68', 'x1="140" y1="82" x2="140" y2="68"')
    . '<line x1="142" y1="106" x2="160" y2="106" stroke="#FBF8F1" stroke-width="5"/>'
    . pdoor('M142 106 A18 18 0 0 1 160 88', 'x1="160" y1="106" x2="160" y2="88"')
    . pbed(32, 22, 28, 24, 'x1="39" y1="22" x2="39" y2="46"')
    . pbed(92, 68, 26, 28, 'x1="92" y1="76" x2="118" y2="76"')
    . pbed(146, 22, 24, 28, 'x1="154" y1="22" x2="154" y2="50"')
    . '<rect x="96" y="22" width="32" height="14" fill="#EDE7DA" stroke="#B8B1A2" stroke-width=".7"/>'
    . '<rect x="128" y="18" width="10" height="30" fill="#E6E0D3" stroke="#B8B1A2" stroke-width=".7"/>'
    . '<circle cx="100" cy="46" r="6.5" stroke="#B8B1A2" stroke-width="1"/>'
    . '<circle cx="167" cy="70" r="2.5" stroke="#B8B1A2" stroke-width="1"/>'
    . ptxt(58, 55, 'СПАЛЬНЯ 17,8') . ptxt(108, 103, 'СПАЛЬНЯ 12,6') . ptxt(158, 63, 'СПАЛЬНЯ')
    . ptxt(114, 59, 'КУХНЯ-ГОСТИНАЯ') . ptxt(173, 102, 'ХОЛЛ', 'end') . ptxt(157, 78, 'С/У')
);

$p4 = psvg(pshell()
    . pwin(30, 14, 62, 14) . pwin(92, 14, 128, 14) . pwin(24, 72, 24, 96) . pwin(148, 14, 172, 14) . pwin(150, 106, 172, 106)
    . pline('M82 14 V36') . pline('M82 50 V72') . pline('M82 88 V106') . pline('M24 58 H82')
    . pline('M82 66 H96') . pline('M112 66 H140')
    . pline('M140 14 V84') . pline('M140 96 V106') . pline('M140 72 H176')
    . pdoor('M68 50 A14 14 0 0 1 82 36', 'x1="82" y1="50" x2="68" y2="50"')
    . pdoor('M68 88 A14 14 0 0 1 82 74', 'x1="82" y1="88" x2="68" y2="88"')
    . pdoor('M126 96 A14 14 0 0 1 140 82', 'x1="140" y1="96" x2="126" y2="96"')
    . '<line x1="102" y1="106" x2="120" y2="106" stroke="#FBF8F1" stroke-width="5"/>'
    . pdoor('M102 106 A18 18 0 0 1 120 88', 'x1="120" y1="106" x2="120" y2="88"')
    . pbed(30, 22, 28, 24, 'x1="37" y1="22" x2="37" y2="46"')
    . pbed(30, 68, 28, 28, 'x1="30" y1="76" x2="58" y2="76"')
    . pbed(146, 20, 24, 26, 'x1="153" y1="20" x2="153" y2="46"')
    . '<rect x="88" y="22" width="38" height="14" fill="#EDE7DA" stroke="#B8B1A2" stroke-width=".7"/>'
    . '<rect x="128" y="18" width="10" height="32" fill="#E6E0D3" stroke="#B8B1A2" stroke-width=".7"/>'
    . '<circle cx="112" cy="46" r="7" stroke="#B8B1A2" stroke-width="1"/>'
    . '<circle cx="146" cy="78" r="2.5" stroke="#B8B1A2" stroke-width="1"/>'
    . '<rect x="148" y="88" width="24" height="14" fill="#EDE7DA" stroke="#B8B1A2" stroke-width=".7"/>'
    . ptxt(54, 54, 'СПАЛЬНЯ 15,1') . ptxt(54, 103, 'СПАЛЬНЯ 13,8') . ptxt(158, 62, 'СПАЛЬНЯ')
    . ptxt(112, 60, 'КУХНЯ-ГОСТИНАЯ') . ptxt(84, 84, 'ХОЛЛ 8,6', 'start') . ptxt(163, 79, 'С/У')
);

$p5 = psvg(pshell()
    . pwin(30, 14, 58, 14) . pwin(88, 14, 120, 14) . pwin(148, 14, 170, 14) . pwin(150, 106, 170, 106) . pwin(176, 24, 176, 42)
    . pline('M76 14 V34') . pline('M76 48 V70') . pline('M76 86 V106') . pline('M24 60 H76')
    . pline('M76 62 H98') . pline('M114 62 H140')
    . pline('M140 14 V22') . pline('M140 34 V64') . pline('M140 76 V84') . pline('M140 96 V106')
    . pline('M140 52 H176') . pline('M140 76 H176')
    . pdoor('M62 48 A14 14 0 0 1 76 34', 'x1="76" y1="48" x2="62" y2="48"')
    . pdoor('M62 86 A14 14 0 0 1 76 72', 'x1="76" y1="86" x2="62" y2="86"')
    . pdoor('M126 34 A14 14 0 0 1 140 20', 'x1="140" y1="34" x2="126" y2="34"')
    . pdoor('M126 76 A14 14 0 0 1 140 62', 'x1="140" y1="76" x2="126" y2="76"')
    . pdoor('M128 96 A12 12 0 0 1 140 84', 'x1="140" y1="96" x2="128" y2="96"')
    . '<line x1="102" y1="106" x2="120" y2="106" stroke="#FBF8F1" stroke-width="5"/>'
    . pdoor('M102 106 A18 18 0 0 1 120 88', 'x1="120" y1="106" x2="120" y2="88"')
    . pbed(30, 22, 28, 24, 'x1="37" y1="22" x2="37" y2="46"')
    . pbed(30, 70, 28, 26, 'x1="30" y1="78" x2="58" y2="78"')
    . pbed(146, 18, 24, 24, 'x1="153" y1="18" x2="153" y2="42"')
    . '<rect x="82" y="22" width="44" height="14" fill="#EDE7DA" stroke="#B8B1A2" stroke-width=".7"/>'
    . '<rect x="128" y="18" width="10" height="30" fill="#E6E0D3" stroke="#B8B1A2" stroke-width=".7"/>'
    . '<circle cx="94" cy="46" r="6.5" stroke="#B8B1A2" stroke-width="1"/>'
    . '<circle cx="168" cy="60" r="2.5" stroke="#B8B1A2" stroke-width="1"/>'
    . ptxt(54, 56, 'СПАЛЬНЯ 18,2') . ptxt(54, 104, 'СПАЛЬНЯ 17,6') . ptxt(158, 49, 'СПАЛЬНЯ')
    . ptxt(158, 101, 'СПАЛЬНЯ') . ptxt(158, 72, 'С/У')
    . ptxt(112, 59, 'КУХНЯ-ГОСТИНАЯ') . ptxt(84, 84, 'ХОЛЛ 12,4', 'start')
);

$stair = '<rect x="122" y="64" width="16" height="30" fill="#EDE7DA" stroke="#B8B1A2" stroke-width=".7"/>';
for ($st = 1; $st < 7; $st++) {
    $sy = round(64 + $st * 30 / 7, 1);
    $stair .= '<line x1="122" y1="' . $sy . '" x2="138" y2="' . $sy . '" stroke="#B8B1A2" stroke-width=".7"/>';
}
$deck = '';
for ($dy = 22; $dy <= 98; $dy += 8) {
    $deck .= '<line x1="152" y1="' . $dy . '" x2="182" y2="' . $dy . '" stroke="#D8D2C4" stroke-width=".7"/>';
}
$p6 = psvg('<rect x="20" y="14" width="130" height="92" fill="#FBF8F1" stroke="#1D1B17" stroke-width="3"/>'
    . '<rect x="150" y="14" width="34" height="92" fill="none" stroke="#1D1B17" stroke-width="1.2" stroke-dasharray="3 3"/>'
    . $deck
    . pwin(80, 14, 112, 14) . pwin(150, 26, 150, 50) . pwin(20, 24, 20, 44) . pwin(20, 74, 20, 96)
    . pline('M64 14 V40') . pline('M64 54 V66') . pline('M64 82 V106') . pline('M20 56 H64')
    . pline('M64 62 H96') . pline('M110 62 H150') . pline('M96 62 V74') . pline('M96 88 V106')
    . pdoor('M50 54 A14 14 0 0 1 64 40', 'x1="64" y1="54" x2="50" y2="54"')
    . pdoor('M50 82 A14 14 0 0 1 64 68', 'x1="64" y1="82" x2="50" y2="82"')
    . pdoor('M82 88 A14 14 0 0 1 96 74', 'x1="96" y1="88" x2="82" y2="88"')
    . '<line x1="106" y1="106" x2="124" y2="106" stroke="#FBF8F1" stroke-width="5"/>'
    . pdoor('M106 106 A18 18 0 0 1 124 88', 'x1="124" y1="106" x2="124" y2="88"')
    . pbed(26, 20, 28, 24, 'x1="33" y1="20" x2="33" y2="44"')
    . pbed(26, 68, 28, 28, 'x1="26" y1="76" x2="54" y2="76"')
    . '<rect x="72" y="22" width="32" height="14" fill="#EDE7DA" stroke="#B8B1A2" stroke-width=".7"/>'
    . '<rect x="134" y="18" width="11" height="30" fill="#E6E0D3" stroke="#B8B1A2" stroke-width=".7"/>'
    . '<circle cx="88" cy="50" r="6" stroke="#B8B1A2" stroke-width="1"/>'
    . $stair
    . ptxt(42, 53, 'СПАЛЬНЯ 16,4') . ptxt(42, 103, 'СПАЛЬНЯ 15,2')
    . ptxt(96, 59, 'КУХНЯ-ГОСТИНАЯ') . ptxt(80, 84, 'С/У 6,2') . ptxt(107, 72, 'ХОЛЛ')
    . ptxt(167, 57, 'ТЕРРАСА') . ptxt(167, 66, '38 М²')
);

$cards = [
    ['Студия', '31,9 м² · 44 квартиры', '258 000 ₽', 'за м²', $p1],
    ['1-комнатная', '49,9 м² · 108 квартир', '248 000 ₽', 'за м²', $p2],
    ['2-комнатная', '72,4 м² · 180 квартир', '236 000 ₽', 'за м²', $p3],
    ['3-комнатная', '98,6 м² · 128 квартир', '228 000 ₽', 'за м²', $p4],
    ['4-комнатная', '136,5 м² · 32 квартиры', '222 000 ₽', 'за м²', $p5],
    ['Пентхаус', '174,0 м² · 2 уровня · 12 шт', '258 000 ₽', 'за м²', $p6],
];
$plansHtml = '';
foreach ($cards as $c) {
    $plansHtml .= '<div class="plan"><div class="plan-svg">' . $c[4] . '</div><div class="plan-meta"><div class="pm-l"><b>' . $c[0] . '</b><span>' . $c[1] . '</span></div><div class="pm-r"><b>' . $c[2] . '</b><span>' . $c[3] . '</span></div></div></div>';
}
$mix = [['Студии', 44, '#33463B'], ['1-комн.', 108, '#4F6457'], ['2-комн.', 180, '#7C8C7E'], ['3-комн.', 128, '#A9B3A5'], ['4-комн.', 32, '#C9C2B4'], ['Пентхаусы', 12, '#B4532A']];
$mb = ''; $ml = '';
foreach ($mix as $m) {
    $pc = str_replace('.', ',', (string)round($m[1] / 504 * 100, 1));
    $mb .= '<i style="width:' . round($m[1] / 504 * 100, 1) . '%;background:' . $m[2] . '"></i>';
    $ml .= '<span><i style="background:' . $m[2] . '"></i>' . $m[0] . ' · ' . $pc . '%</span>';
}
$units = [
    ['Студия', '44', '1 404', '258 000', '362'],
    ['1-комн.', '108', '5 389', '248 000', '1 337'],
    ['2-комн.', '180', '13 032', '236 000', '3 076'],
    ['3-комн.', '128', '12 621', '228 000', '2 878'],
    ['4-комн.', '32', '4 368', '222 000', '970'],
    ['Пентхаус', '12', '2 088', '258 000', '539'],
];
$ut = '<table class="unit-tbl"><tr><th>Тип</th><th>Кв.</th><th>м²</th><th>₽/м²</th><th>млн ₽</th></tr>';
foreach ($units as $u) {
    $ut .= '<tr><td>' . $u[0] . '</td><td>' . $u[1] . '</td><td>' . $u[2] . '</td><td>' . $u[3] . '</td><td>' . $u[4] . '</td></tr>';
}
$ut .= '<tr class="tot"><td>Итого</td><td>504</td><td>38 902</td><td>235 500</td><td>9 160</td></tr></table>';

$s = '<div class="slide">' . topbar('09') . '<div class="content">';
$s .= '<div class="kick">09 — Приложение A · Типология и планировки</div>';
$s .= '<h1 class="t">Типология: 504 квартиры, шесть форматов</h1>';
$s .= '<div class="s09-grid"><div class="plans">' . $plansHtml . '</div><div>';
$s .= '<div class="s09-call">70% предложения — 2- и 3-комнатные квартиры: это ядро спроса семей с детьми в Верх-Исетском районе. Студии и пентхаусы держат края линейки и задают входной и верхний ценовой сегмент.</div>';
$s .= '<div class="s09-cap"><b>Структура предложения</b><span class="note">по количеству квартир</span></div>';
$s .= '<div class="mixbar">' . $mb . '</div><div class="mixleg">' . $ml . '</div>';
$s .= $ut;
$s .= '<div class="note" style="margin-top:11px">Площади — с летними помещениями по понижающему коэффициенту. Цены фиксируются в ДДУ на дату брони; средневзвешенная — 235 500 ₽/м².</div>';
$s .= '</div></div>';
$s .= '</div>' . bot() . '</div>';
$slides['s09'] = $s;

// ===================== S10 — Финансовая модель и чувствительность =====================
$scF = 244 / 9160;
$ysF = fn(float $v): float => round(292 - $v * $scF, 1);
$gridF = '';
foreach ([2000, 4000, 6000, 8000] as $g) {
    $gy = $ysF($g);
    $gridF .= '<line x1="42" y1="' . $gy . '" x2="842" y2="' . $gy . '" stroke="#1D1B17" stroke-width=".8" stroke-dasharray="2 4" opacity=".22"/>';
    $gridF .= '<text x="34" y="' . ($gy + 3.5) . '" text-anchor="end" font-family="Consolas,monospace" font-size="10" fill="#96907F">' . number_format($g, 0, ',', ' ') . '</text>';
}
$stepsF = [
    ['Выручка', '9 160', 9160, '#33463B', 'tot'],
    ['Земля', '−1 080', -1080, '#C99272', 'dec'],
    ['СМР', '−4 920', -4920, '#C99272', 'dec'],
    ['Сети', '−640', -640, '#C99272', 'dec'],
    ['Маркетинг', '−280', -280, '#C99272', 'dec'],
    ['Управление', '−500', -500, '#C99272', 'dec'],
    ['EBITDA', '+1 740', 1740, '#B4532A', 'tot'],
];
$wfF = ''; $connF = ''; $curF = 0; $nSt = count($stepsF);
$slotF = 800 / $nSt; $bwF = 64; $x0F = 42;
foreach ($stepsF as $i => $st) {
    [$nm, $lbl, $v, $col, $kind] = $st;
    $bx = round($x0F + $i * $slotF + ($slotF - $bwF) / 2, 1);
    if ($kind === 'tot') {
        $top = $ysF((float)$v); $bot = $ysF(0); $curF = $v;
    } else {
        $top = $ysF((float)$curF); $curF += $v; $bot = $ysF((float)$curF);
    }
    $wfF .= '<rect x="' . $bx . '" y="' . $top . '" width="' . $bwF . '" height="' . round($bot - $top, 1) . '" fill="' . $col . '"/>';
    $wfF .= '<text x="' . round($bx + $bwF / 2, 1) . '" y="' . round($top - 7, 1) . '" text-anchor="middle" font-family="Consolas,monospace" font-size="12.5" font-weight="700" fill="#1D1B17">' . $lbl . '</text>';
    $wfF .= '<text x="' . round($bx + $bwF / 2, 1) . '" y="310" text-anchor="middle" font-family="\'Segoe UI\',sans-serif" font-size="11.5" fill="#6E695F">' . $nm . '</text>';
    if ($i < $nSt - 1) {
        $cyF = $ysF((float)$curF);
        $connF .= '<line x1="' . round($bx + $bwF, 1) . '" y1="' . $cyF . '" x2="' . round($bx + $slotF, 1) . '" y2="' . $cyF . '" stroke="#1D1B17" stroke-width="1" stroke-dasharray="3 3" opacity=".45"/>';
    }
}
$wfSvg = '<svg viewBox="0 0 860 330" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:block;width:100%;height:auto">'
    . $gridF . $wfF . $connF
    . '<line x1="42" y1="292" x2="842" y2="292" stroke="#1D1B17" stroke-width="1.2"/></svg>';

$sensRows = [
    ['СМР +8%', '+394 млн ₽ к затратам', [['lo', '3%'], ['mid', '21%'], ['hi', '35%']]],
    ['СМР база', '4 920 млн ₽', [['mid', '12%'], ['base', '27%'], ['hi', '41%']]],
    ['СМР −8%', '−394 млн ₽ к затратам', [['hi', '24%'], ['hi', '33%'], ['hi', '46%']]],
];
$sensHtml = '<table class="sens"><tr><th>СМР ↓ · цена →</th><th>−8%</th><th>база</th><th>+8%</th></tr>';
foreach ($sensRows as $r) {
    $sensHtml .= '<tr><td class="rowh">' . $r[0] . '<small>' . $r[1] . '</small></td>';
    foreach ($r[2] as $c) {
        $sensHtml .= '<td class="' . $c[0] . '">' . $c[1] . '</td>';
    }
    $sensHtml .= '</tr>';
}
$sensHtml .= '</table>';
$asmRows = [
    ['Ставка дисконтирования', '18% годовых'],
    ['Горизонт проекта', '44 месяца · ввод IV кв. 2028'],
    ['Проектное финансирование', '4,3 млрд ₽ · 16,5% · LTC 58%'],
    ['Продажи', '100% по ДДУ через эскроу-счета'],
    ['Налоги', 'НДС и налог на прибыль учтены в модели'],
];
$asmHtml = '';
foreach ($asmRows as $a) {
    $asmHtml .= '<div><span>' . $a[0] . '</span><b>' . $a[1] . '</b></div>';
}

$s = '<div class="slide">' . topbar('10') . '<div class="content">';
$s .= '<div class="kick">10 — Приложение B · Финансовая модель</div>';
$s .= '<h1 class="t">Финансовая модель: NPV 1,2 млрд ₽ при ставке 18%</h1>';
$s .= '<div class="s10-grid"><div>';
$s .= '<div class="s10-cap"><b>От выручки к EBITDA</b><span class="note">млн ₽ · в ценах II кв. 2026</span></div>';
$s .= $wfSvg;
$s .= '<div class="s10-kpis">'
    . '<div><b>1,2 млрд ₽</b><span>NPV при ставке дисконтирования 18%</span></div>'
    . '<div><b>27%</b><span>IRR проекта — запас 9 п.п. к ставке</span></div>'
    . '<div><b>44 мес.</b><span>от сделки по земле до ввода корпусов</span></div>'
    . '<div><b>58%</b><span>LTC · проектное финансирование 4,3 млрд ₽ под 16,5%</span></div>'
    . '</div>';
$s .= '</div><div>';
$s .= '<div class="s10-cap"><b>Чувствительность IRR</b><span class="note">цена за м² × стоимость СМР</span></div>';
$s .= $sensHtml;
$s .= '<div class="s09-call" style="margin-top:14px">Стресс-сценарий (цена −8% и СМР +8% одновременно) даёт IRR 3%: проект не уходит в убыток, но запуск второй очереди в нём откладывается до восстановления спроса.</div>';
$s .= '<div class="s10-asm">' . $asmHtml . '</div>';
$s .= '</div></div>';
$s .= '</div>' . bot() . '</div>';
$slides['s10'] = $s;

// ===================== S11 — Сценарии продаж =====================
$qs = ['IV кв 26', 'I кв 27', 'II кв 27', 'III кв 27', 'IV кв 27', 'I кв 28', 'II кв 28', 'III кв 28', 'IV кв 28', 'I кв 29', 'II кв 29'];
$series = [
    ['opt', [60, 150, 250, 345, 420, 470, 504, 504, 504, 504, 504], '#6E8C7C', '2.2', ''],
    ['base', [42, 118, 210, 302, 378, 440, 486, 504, 504, 504, 504], '#B4532A', '3', ''],
    ['stress', [30, 80, 140, 200, 255, 305, 350, 392, 430, 464, 492], '#96907F', '2', ' stroke-dasharray="6 4"'],
];
$cX = fn(int $i): float => round(52 + $i * 78.8, 1);
$cY = fn(float $v): float => round(300 - $v * (276 / 504), 1);
$chS = '';
foreach ([100, 200, 300, 400, 500] as $g) {
    $gy = $cY((float)$g);
    $chS .= '<line x1="52" y1="' . $gy . '" x2="840" y2="' . $gy . '" stroke="#1D1B17" stroke-width=".8" stroke-dasharray="2 4" opacity=".18"/>';
    $chS .= '<text x="44" y="' . ($gy + 3.5) . '" text-anchor="end" font-family="Consolas,monospace" font-size="10" fill="#96907F">' . $g . '</text>';
}
foreach ($qs as $i => $q) {
    $chS .= '<text x="' . $cX($i) . '" y="322" text-anchor="middle" font-family="Consolas,monospace" font-size="9.5" fill="#96907F">' . $q . '</text>';
}
$x8s = $cX(8);
$chS .= '<line x1="' . $x8s . '" y1="20" x2="' . $x8s . '" y2="300" stroke="#1D1B17" stroke-width="1" stroke-dasharray="4 4" opacity=".4"/>';
$chS .= '<text x="' . ($x8s - 8) . '" y="14" text-anchor="end" font-family="Consolas,monospace" font-size="10.5" fill="#B4532A">ввод корпусов · IV кв. 2028</text>';
foreach ($series as $sr) {
    $pts = [];
    foreach ($sr[1] as $i => $v) {
        $pts[] = $cX($i) . ',' . $cY((float)$v);
    }
    $chS .= '<polyline points="' . implode(' ', $pts) . '" fill="none" stroke="' . $sr[2] . '" stroke-width="' . $sr[3] . '" stroke-linejoin="round" stroke-linecap="round"' . $sr[4] . '/>';
    if ($sr[0] === 'base') {
        foreach ($sr[1] as $i => $v) {
            $chS .= '<circle cx="' . $cX($i) . '" cy="' . $cY((float)$v) . '" r="3.4" fill="#B4532A"/>';
        }
    } else {
        $last = count($sr[1]) - 1;
        $chS .= '<circle cx="' . $cX($last) . '" cy="' . $cY((float)$sr[1][$last]) . '" r="3" fill="#F5F2EB" stroke="' . $sr[2] . '" stroke-width="1.6"/>';
    }
}
$chS .= '<line x1="52" y1="300" x2="840" y2="300" stroke="#1D1B17" stroke-width="1.2"/>';
$chS .= '<line x1="52" y1="24" x2="52" y2="300" stroke="#1D1B17" stroke-width="1.2"/>';
$chSvg = '<svg viewBox="0 0 860 335" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:block;width:100%;height:auto">' . $chS . '</svg>';

$scen = [
    ['Оптимистичный', '#6E8C7C', 'цена +8% · темп 36 кв./мес', 'Высокий спрос на видовые квартиры и льготные ипотечные программы. Продажи закрываются за 20 месяцев от старта.', [['IRR', '41%'], ['NPV', '2,3 млрд ₽'], ['Выручка', '9,89 млрд ₽']]],
    ['Базовый', '#B4532A', 'цена база · темп 30–36 кв./мес', 'Консервативный план: 24 месяца продаж от старта в IV кв. 2026. Заложен в бюджет проекта и в сделку с партнёром.', [['IRR', '27%'], ['NPV', '1,2 млрд ₽'], ['Выручка', '9,16 млрд ₽']]],
    ['Стрессовый', '#96907F', 'цена −8% · темп 22 кв./мес', 'Слабый рынок ипотеки: продажи растягиваются до 34 месяцев, часть квартир уходит в рассрочку.', [['IRR', '12%'], ['NPV', '0,3 млрд ₽'], ['Выручка', '8,43 млрд ₽']]],
];
$scenHtml = '';
foreach ($scen as $scn) {
    $scenHtml .= '<div class="scen"><div class="t"><b><i style="display:inline-block;width:8px;height:8px;border-radius:50%;margin-right:7px;vertical-align:2px;background:' . $scn[1] . '"></i>' . $scn[0] . '</b><span>' . $scn[2] . '</span></div><p>' . $scn[3] . '</p><div class="m">';
    foreach ($scn[4] as $m) {
        $scenHtml .= '<div><small>' . $m[0] . '</small><b>' . $m[1] . '</b></div>';
    }
    $scenHtml .= '</div></div>';
}

$s = '<div class="slide">' . topbar('11') . '<div class="content">';
$s .= '<div class="kick">11 — Приложение C · Сценарии продаж</div>';
$s .= '<h1 class="t">Сценарии продаж: 504 квартиры за 24 месяца от старта</h1>';
$s .= '<div class="s11-grid"><div>';
$s .= '<div class="s11-leg"><span><i style="border-color:#6E8C7C"></i>Оптимистичный</span><span><i style="border-color:#B4532A"></i>Базовый</span><span><i style="border-color:#96907F;border-top-style:dashed"></i>Стрессовый</span></div>';
$s .= $chSvg;
$s .= '<div class="s11-foot">'
    . '<div><b>100% ДДУ через эскроу</b><span>выручка раскрывается после ввода корпуса</span></div>'
    . '<div><b>235 500 ₽/м²</b><span>средневзвешенная цена в базовом сценарии</span></div>'
    . '<div><b>IV кв. 2026</b><span>старт продаж — за 25 месяцев до ввода</span></div>'
    . '</div>';
$s .= '</div><div>' . $scenHtml . '</div></div>';
$s .= '</div>' . bot() . '</div>';
$slides['s11'] = $s;

// ===================== S12 — Риски и митигация =====================
$rk = [[1, .60, .83], [2, .46, .72], [3, .38, .60], [4, .66, .64], [5, .30, .44], [6, .56, .30]];
$mx0 = 52; $mx1 = 584; $my0 = 20; $my1 = 364;
$mxs = fn(float $x): float => round($mx0 + $x * ($mx1 - $mx0), 1);
$mys = fn(float $y): float => round($my1 - $y * ($my1 - $my0), 1);
$rm = '';
$rm .= '<rect x="' . $mxs(.5) . '" y="' . $my0 . '" width="' . round($mx1 - $mxs(.5), 1) . '" height="' . round($mys(.5) - $my0, 1) . '" fill="rgba(180,83,42,.08)"/>';
foreach ([.25, .5, .75] as $t) {
    $rm .= '<line x1="' . $mxs($t) . '" y1="' . $my0 . '" x2="' . $mxs($t) . '" y2="' . $my1 . '" stroke="#1D1B17" stroke-width=".7" stroke-dasharray="2 4" opacity=".18"/>';
    $rm .= '<line x1="' . $mx0 . '" y1="' . $mys($t) . '" x2="' . $mx1 . '" y2="' . $mys($t) . '" stroke="#1D1B17" stroke-width=".7" stroke-dasharray="2 4" opacity=".18"/>';
}
$rm .= '<line x1="' . $mxs(.5) . '" y1="' . $my0 . '" x2="' . $mxs(.5) . '" y2="' . $my1 . '" stroke="#1D1B17" stroke-width="1" opacity=".45"/>';
$rm .= '<line x1="' . $mx0 . '" y1="' . $mys(.5) . '" x2="' . $mx1 . '" y2="' . $mys(.5) . '" stroke="#1D1B17" stroke-width="1" opacity=".45"/>';
$rm .= '<line x1="' . $mx0 . '" y1="' . $my1 . '" x2="' . $mx1 . '" y2="' . $my1 . '" stroke="#1D1B17" stroke-width="1.4"/>';
$rm .= '<line x1="' . $mx0 . '" y1="' . $my0 . '" x2="' . $mx0 . '" y2="' . $my1 . '" stroke="#1D1B17" stroke-width="1.4"/>';
$rm .= '<text x="' . ($mx1 - 10) . '" y="' . ($my0 + 17) . '" text-anchor="end" font-family="Consolas,monospace" font-size="10" letter-spacing="1" fill="#B4532A">ДЕРЖАТЬ В ФОКУСЕ</text>';
$rm .= '<text x="' . ($mx0 + 10) . '" y="' . ($my0 + 17) . '" font-family="Consolas,monospace" font-size="10" letter-spacing="1" fill="#96907F">ПЛАНИРОВАТЬ</text>';
$rm .= '<text x="' . ($mx0 + 10) . '" y="' . ($my1 - 10) . '" font-family="Consolas,monospace" font-size="10" letter-spacing="1" fill="#96907F">ПРИНЯТЬ</text>';
$rm .= '<text x="' . ($mx1 - 10) . '" y="' . ($my1 - 10) . '" text-anchor="end" font-family="Consolas,monospace" font-size="10" letter-spacing="1" fill="#96907F">КОНТРОЛИРОВАТЬ</text>';
foreach ([0, .25, .5, .75, 1] as $t) {
    $rm .= '<text x="' . $mxs($t) . '" y="382" text-anchor="middle" font-family="Consolas,monospace" font-size="9.5" fill="#96907F">' . (int)round($t * 100) . '%</text>';
    $rm .= '<text x="' . ($mx0 - 8) . '" y="' . ($mys($t) + 3.5) . '" text-anchor="end" font-family="Consolas,monospace" font-size="9.5" fill="#96907F">' . (int)round($t * 100) . '%</text>';
}
$rm .= '<text x="' . (($mx0 + $mx1) / 2) . '" y="406" text-anchor="middle" font-family="Consolas,monospace" font-size="10" letter-spacing="1" fill="#6E695F">ВЕРОЯТНОСТЬ →</text>';
$rm .= '<text transform="rotate(-90 12 ' . (($my0 + $my1) / 2) . ')" x="12" y="' . (($my0 + $my1) / 2) . '" text-anchor="middle" font-family="Consolas,monospace" font-size="10" letter-spacing="1" fill="#6E695F">ВЛИЯНИЕ НА ПРОЕКТ →</text>';
foreach ($rk as $b) {
    $px = $mxs($b[1]); $py = $mys($b[2]);
    $rm .= '<circle cx="' . $px . '" cy="' . $py . '" r="17" fill="rgba(180,83,42,.14)" stroke="#B4532A" stroke-width="1.4"/>';
    $rm .= '<text x="' . $px . '" y="' . ($py + 4.5) . '" text-anchor="middle" font-family="Consolas,monospace" font-size="13" font-weight="700" fill="#8A3B17">' . $b[0] . '</text>';
}
$rmSvg = '<svg viewBox="0 0 600 416" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:block;width:100%;height:auto">' . $rm . '</svg>';
$risks = [
    ['Рост стоимости СМР', 'Генподряд с фиксированной ценой; 70% материалов закупается по рамочным договорам до старта; резерв 4% в бюджете.', 'Триггер: индекс строительных цен выше прогноза на 6%'],
    ['Замедление продаж', 'Старт продаж за 25 месяцев до ввода, ипотечные программы с двумя банками, скидка за 100% оплату.', 'Триггер: темп ниже 22 квартир в месяц два квартала подряд'],
    ['Ключевая ставка и финансирование', 'LTC 58%, ставка зафиксирована на 1,8 млрд ₽; выборка кредита идёт очередями под ввод корпусов.', 'Триггер: ключевая ставка выше 19% два заседания подряд'],
    ['Дефицит подрядчика и рабочей силы', 'Два подрядчика на монолите, авансирование по графику, проверка мощности по 14 критериям до старта.', 'Триггер: отставание от графика СМР больше 30 дней'],
    ['Экспертиза и согласования', 'Ключевые согласования закрыты до покупки участка; проектная команда с опытом 14 кварталов.', 'Триггер: срок согласования длиннее плана на 60 дней'],
    ['Конкуренция в локации', 'Своя посадка по рельефу и двор без машин; лимитированная линейка видовых квартир и пентхаусов.', 'Триггер: старт проекта больше 80 тыс. м² в радиусе 2 км'],
];
$rkHtml = '';
foreach ($risks as $i => $r) {
    $rkHtml .= '<div class="rk-item"><i>' . ($i + 1) . '</i><div><b>' . $r[0] . '</b><p>' . $r[1] . '</p><small>' . $r[2] . '</small></div></div>';
}
$s = '<div class="slide">' . topbar('12') . '<div class="content">';
$s .= '<div class="kick">12 — Приложение D · Риски и митигация</div>';
$s .= '<h1 class="t">Шесть рисков проекта и что мы с ними делаем</h1>';
$s .= '<div class="s12-grid"><div>' . $rmSvg . '<div class="note" style="margin-top:8px">Вероятность и влияние — экспертная оценка по шкале 0–100%, пересмотр ежеквартально на инвестиционном комитете.</div></div><div>' . $rkHtml . '</div></div>';
$s .= '</div>' . bot() . '</div>';
$slides['s12'] = $s;

// ===================== S13 — Команда и партнёры =====================
$partners = [
    ['Девелопер', 'ГК «Север»', 'Земля, финансирование, управление проектом и продажи. 14 сданных кварталов в Екатеринбурге, Тюмени и Челябинске.', 'с 2008 года · 610 тыс. м² введено'],
    ['Генпроектировщик', 'Мастерская «С-12»', 'Концепция, стадия «П», рабочая документация и авторский надзор. Авторы посадки корпусов по рельефу и четырём террасам.', '18 архитекторов · 9 реализованных кварталов'],
    ['Генподрядчик', '«Уралмонолитстрой»', 'Монолит, фасады, инженерные системы. Фиксированная цена и график 29 месяцев с ответственностью за срыв сроков.', '240 тыс. м² в год · 21 год на рынке'],
    ['Банк-партнёр', 'Банк «Верх-Исетский»', 'Проектное финансирование, эскроу-агент и ипотечные программы для покупателей. Кредитная линия разбита на транши под очереди.', '4,3 млрд ₽ · ставка 16,5% · LTC 58%'],
    ['Управляющая компания', '«Север Сервис»', 'Управление жилым фондом, коммерческими помещениями и двором без машин. Сервис подключается за 6 месяцев до ввода.', '1 800 квартир в управлении'],
    ['Маркетинг и продажи', '«Агентство Плюс»', 'Стратегия, экспертиза пула, работа с агентствами и корпоративными покупателями. KPI — 100% продаж в базовом графике.', '3 200 сделок за 2025 год'],
];
$pgr = '';
foreach ($partners as $p) {
    $pgr .= '<div class="pcard"><span class="role">' . $p[0] . '</span><b>' . $p[1] . '</b><p>' . $p[2] . '</p><small>' . $p[3] . '</small></div>';
}
$trk = [
    ['2025', 'ЖК «Заречный» · 92 тыс. м²', 'сдан на 2 мес. раньше'],
    ['2024', 'ЖК «Макаров» · 134 тыс. м²', '78% продаж до ввода'],
    ['2022', 'ЖК «Верхний парк» · 86 тыс. м²', 'продано за 11 мес.'],
    ['2021', 'ЖК «Горизонт» · 112 тыс. м²', '100% ДДУ через эскроу'],
];
$trkH = '<table class="trk"><tr><th>Год</th><th>Проект</th><th>Результат</th></tr>';
foreach ($trk as $t) {
    $trkH .= '<tr><td>' . $t[0] . '</td><td>' . $t[1] . '</td><td>' . $t[2] . '</td></tr>';
}
$trkH .= '</table>';

$s = '<div class="slide">' . topbar('13') . '<div class="content">';
$s .= '<div class="kick">13 — Приложение E · Команда и партнёры</div>';
$s .= '<h1 class="t">Команда проекта и зоны ответственности партнёров</h1>';
$s .= '<div class="s13-grid"><div class="pgrid">' . $pgr . '</div><div>';
$s .= '<div class="s13-kpi"><div><span>Сданных проектов</span><b>14</b></div><div><span>Введено, м²</span><b>610 тыс.</b></div><div><span>Лет на рынке Урала</span><b>18</b></div><div><span>Проектов сдано в срок</span><b>100%</b></div></div>';
$s .= '<div class="s13-cap"><b>Реализованные проекты</b><span class="note">выборка 2021–2025</span></div>';
$s .= $trkH;
$s .= '<div class="note" style="margin-top:12px">Проект реализуется на выделенном юрлице ООО «Север-Склон»: земля на балансе, проектное финансирование в банке-партнёре, доля инвестора — от 25%.</div>';
$s .= '</div></div>';
$s .= '</div>' . bot() . '</div>';
$slides['s13'] = $s;

foreach ($slides as $name => $body) {
    $html = "<!doctype html>\n<html lang=\"ru\"><head><meta charset=\"utf-8\"><title>Север — $name</title><link rel=\"stylesheet\" href=\"style.css\"></head><body>\n$body\n</body></html>\n";
    file_put_contents("$dir/$name.html", $html);
}
echo 'ok: ' . count($slides) . " slides -> sources/sever\n";
