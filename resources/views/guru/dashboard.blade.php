@extends('layouts.guru')
@section('title', 'Dashboard Guru BK')
@section('page-title', 'Dashboard Guru BK')

@section('content')
<style>
    .gdash { --ease-out: cubic-bezier(.22, 1, .36, 1); }

    @keyframes gd-rise  { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    @keyframes gd-row   { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    @keyframes gd-back  { from { background: var(--gold-bg, #FBEFD5); } to { background: transparent; } }
    @keyframes gd-bump  { 0% { transform: scale(1); } 40% { transform: scale(1.18); } 100% { transform: scale(1); } }
    @keyframes gd-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }

    /* Satu urutan masuk saat halaman dimuat (fill-mode "backwards" agar hover transform tidak tertahan) */
    .gdash [data-reveal] { animation: gd-rise .7s var(--ease-out) backwards; animation-delay: calc(var(--i, 0) * 85ms); }

    /* Efek kartu: kartu tetap polos, hanya bergerak */
    .gdash .fx, .gdash .fxp { position: relative; isolation: isolate; transition: transform .45s var(--ease-out), box-shadow .45s var(--ease-out), border-color .3s ease; }
    .gdash .fx::before, .gdash .fxp::before {
        content: ''; position: absolute; inset: 0; z-index: -1; border-radius: inherit; pointer-events: none; opacity: 0; transition: opacity .35s ease;
        background: radial-gradient(260px circle at var(--mx, 85%) var(--my, 0%), rgba(22,130,125,.09), transparent 70%);
    }
    .gdash .fx:hover, .gdash .fx:focus-visible { transform: translateY(-4px); box-shadow: 0 2px 4px rgba(15,92,89,.06), 0 24px 42px -20px rgba(15,92,89,.35); }
    .gdash .fxp:hover { border-color: #BFD8D5; box-shadow: 0 18px 40px -26px rgba(15,92,89,.32); }
    .gdash .fx:hover::before, .gdash .fxp:hover::before { opacity: 1; }

    .gdash .stat-tile { transition: transform .5s var(--ease-out); }
    .gdash .fx:hover .stat-tile { transform: rotate(-8deg) scale(1.1); }
    .gdash .stat-num { font-variant-numeric: tabular-nums; }

    /* Baris daftar */
    .gdash .rowfx { transition: transform .35s var(--ease-out); }
    .gdash .rowfx:hover { transform: translateX(4px); }
    .gdash .date-tile { transition: transform .45s var(--ease-out); }
    .gdash .rowfx:hover .date-tile { transform: rotate(-6deg) scale(1.08); }
    .gdash .link-arrow svg { transition: transform .35s var(--ease-out); }
    .gdash .link-arrow:hover svg { transform: translateX(3px); }

    /* Kartu kasus */
    .gdash .case-card { animation: gd-row .5s var(--ease-out) backwards; animation-delay: calc(var(--r, 0) * 45ms + 150ms); transition: transform .35s var(--ease-out), box-shadow .35s ease, border-color .3s ease; }
    .gdash .case-card:hover { transform: translateY(-2px); box-shadow: 0 14px 26px -18px rgba(15,92,89,.4); }

    /* Tabel siswa binaan */
    .gdash .siswa-binaan-row { animation: gd-row .5s var(--ease-out) backwards; animation-delay: calc(var(--r, 0) * 40ms + 200ms); }
    .gdash .siswa-binaan-row td:first-child { transition: box-shadow .3s var(--ease-out); }
    .gdash .siswa-binaan-row:hover td:first-child { box-shadow: inset 3px 0 0 #16827D; }
    .gdash.is-ready .siswa-binaan-row { animation: none; }
    .gdash .siswa-binaan-row.row-back { animation: gd-back 1.1s ease-out; }
    .gdash .bump { display: inline-block; animation: gd-bump .35s var(--ease-out); }

    /* Tombol utama & kolom isian */
    .gdash button[class*="bg-green-"], .gdash a[class*="bg-teal-"] { transition: transform .3s var(--ease-out), box-shadow .3s ease, background-color .2s ease; }
    .gdash button[class*="bg-green-"]:hover, .gdash a[class*="bg-teal-"]:hover { transform: translateY(-2px); box-shadow: 0 12px 20px -10px rgba(15,92,89,.6); }
    .gdash button[class*="bg-green-"]:active, .gdash a[class*="bg-teal-"]:active { transform: translateY(0); }
    .gdash input, .gdash select, .gdash textarea { transition: border-color .25s ease, box-shadow .25s ease; }

    /* Ikon kosong melayang pelan */

    /* ---- Seragam dengan dashboard admin: warna & efek ---- */
    /* ============ TOKENS ============ */
    .gdash {
        --teal-950: #052F2D;
        --teal-900: #0F5C59;
        --teal-700: #16827D;
        --teal-100: #D6ECE9;
        --teal-50:  #EEF7F6;
        --amber:    #E8BF52;
        --amber-ink:#94600D;
        --ink:      #0E3B38;
        --muted:    #56706E;
        --line:     #DCE7E5;
        --line-strong: #B3D9D4;
        --faint:    #8AA3A2;
        --surface:  #FFFFFF;
        --ease-out: cubic-bezier(.22, 1, .36, 1);

        --shadow-rest:  0 1px 2px rgba(15,92,89,.05), 0 10px 30px -14px rgba(15,92,89,.20);
        --shadow-hover: 0 2px 4px rgba(15,92,89,.06), 0 26px 44px -20px rgba(15,92,89,.38);

        font-feature-settings: 'tnum' 1;
    }

    /* Palet dashboard = palet halaman Laporan Layanan (.lpr), supaya antar halaman seragam.
       Padanan nama: --teal-900 di sini = --teal-800 di laporan (#0F5C59); --teal-800 di sini = --teal-900 di laporan (#0A4744);
       --gold-* = --gold-* laporan. Status: plan = terjadwal, done = selesai, wait = menunggu/belum.
       Tab jurnal sengaja tidak ikut (tetap memakai nilai token lama). */
    .gdash:not([data-tab="jurnal"]) {
        --teal-950: #052F2D; --teal-900: #0F5C59; --teal-800: #0A4744; --teal-700: #16827D;
        --teal-200: #B3D9D4; --teal-100: #D8ECE9; --teal-50: #EEF7F6;
        --amber: #E8BF52; --gold-soft: #F3D775; --gold-ink: #7A4E08; --gold-bg: #FBEFD5; --gold-line: #EBD3A0;
        --ink: #0B2624; --ink-2: #364F4E; --muted: #5C7776; --faint: #8AA3A2;
        --line: #DCE7E5; --line-2: #C7D8D6; --line-soft: #E8F0EF; --surface-2: #F7FAF9;
        --plan: #6A8584; --plan-bg: #EEF3F3; --plan-ink: #364F4E; --plan-ring: rgba(106,133,132,.22);
        --done-bg: #DFF2EF; --done-ink: #0F6B66;
        --wait: #D99A2B; --wait-bg: #FBEFD5; --wait-ink: #94600D; --wait-ring: rgba(217,154,43,.26);
        --amber-ink: #7A4E08;
    }

    /* ============ KARTU DASAR ============ */
    .gdash .dash-card {
        position: relative;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--shadow-rest);
    }
    .gdash .panel { padding: 1.5rem; }
    .gdash .panel-title { font-size: 1rem; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }
    .gdash .panel-sub   { font-size: .8125rem; color: var(--muted); }

    .gdash .link-more {
        display: inline-flex; align-items: center; gap: .25rem;
        font-size: .875rem; font-weight: 600; color: var(--teal-700);
        border-radius: 8px; padding: .25rem .5rem; margin: -.25rem -.5rem;
        transition: background-color .25s ease, color .25s ease;
    }
    .gdash .link-more svg { transition: transform .35s var(--ease-out); }
    .gdash .link-more:hover { background: var(--teal-50); color: var(--teal-900); }
    .gdash .link-more:hover svg { transform: translateX(3px); }

    /* ============ BANNER ============ */
    .gdash .hero { isolation: isolate; box-shadow: 0 28px 56px -26px rgba(5,47,45,.65); }
    .gdash .hero::before {
        content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none;
        background:
            linear-gradient(90deg, transparent, rgba(232,191,82,.6), transparent) top / 100% 1px no-repeat,
            radial-gradient(60% 120% at 100% 0%, rgba(232,191,82,.20), transparent 60%),
            radial-gradient(50% 100% at 0% 100%, rgba(22,130,125,.45), transparent 65%),
            linear-gradient(135deg, #052F2D 0%, #0A4744 55%, #0F5C59 100%);
    }
    .gdash .hero::after {
        content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none; opacity: .07;
        background-image: linear-gradient(rgba(255,255,255,.8) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.8) 1px, transparent 1px);
        background-size: 48px 48px;
        -webkit-mask-image: linear-gradient(100deg, transparent 25%, #000 100%);
                mask-image: linear-gradient(100deg, transparent 25%, #000 100%);
    }
    @keyframes orb-drift {
        0%, 100% { transform: translate3d(0,0,0) scale(1); }
        50%      { transform: translate3d(-24px, 14px, 0) scale(1.08); }
    }
    .gdash .hero-orb {
        position: absolute; right: -60px; top: -80px; width: 260px; height: 260px; z-index: -1;
        border-radius: 50%; pointer-events: none;
        background: radial-gradient(circle at 35% 35%, rgba(243,215,117,.35), rgba(243,215,117,0) 70%);
        animation: orb-drift 14s ease-in-out infinite;
    }
    .gdash .hero h2 { letter-spacing: -.02em; }

    @keyframes live-ping {
        0%   { box-shadow: 0 0 0 0 rgba(243,215,117,.65); }
        100% { box-shadow: 0 0 0 8px rgba(243,215,117,0); }
    }
    .gdash .live-dot { width: 7px; height: 7px; border-radius: 50%; background: #F3D775; animation: live-ping 2s ease-out infinite; }

    .gdash .dash-btn {
        transition: transform .3s var(--ease-out), background-color .25s ease, box-shadow .3s ease;
    }
    .gdash .dash-btn svg { transition: transform .35s var(--ease-out); }
    .gdash .dash-btn:hover { transform: translateY(-2px); }
    .gdash .dash-btn:hover svg { transform: scale(1.12) rotate(-6deg); }
    .gdash .dash-btn:active { transform: translateY(0); }
    .gdash .dash-btn-solid:hover { box-shadow: 0 10px 22px -8px rgba(0,0,0,.45); }

    @include('guru.partials.stat-card-styles')


    /* Baris daftar mengikuti gaya baris dashboard admin */
    .gdash .rowfx { border-radius: 14px; transition: background-color .25s ease, transform .35s var(--ease-out); }
    .gdash .rowfx:hover { background-color: var(--teal-50); }
    .gdash .guru-banner .banner-date { background: rgba(255, 255, 255, .2); border-color: rgba(255, 255, 255, .22); color: #fff; }
    .gdash a.fx.guru-shell-card { border-left-width: 1px; background-image: linear-gradient(90deg, var(--card-accent, #0F5C59), var(--card-accent-end, #16827D)); background-size: 100% 3px; background-repeat: no-repeat; background-position: top; }
    .gdash .stat-tile { width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, #EEF7F6, #D8ECE9) !important; color: #0F5C59 !important; }
    .gdash .date-tile { background: linear-gradient(135deg, #0F5C59, #16827D) !important; border-radius: 12px; box-shadow: 0 0 0 3px #E4F1EF; }
    .gdash button[class*="bg-green-"], .gdash a[class*="bg-teal-"] { background-image: linear-gradient(135deg, #0F5C59, #16827D); }
    .gdash button[class*="bg-green-"]:hover, .gdash a[class*="bg-teal-"]:hover { filter: brightness(1.08); }
    .gdash .rounded-full[style*="width"] { transform-origin: left; animation: gd-bar 1s var(--ease-out) .4s backwards; }
    @keyframes gd-bar { from { transform: scaleX(0); } to { transform: scaleX(1); } }

    /* ---- Jembatan palet: slate/green/blue Tailwind -> teal & abu kehijauan ---- */
    .gdash .text-slate-900 { color: #0B2624; }
    .gdash .text-slate-800 { color: #0B2624; }
    .gdash .text-slate-700 { color: #364F4E; }
    .gdash .text-slate-600 { color: #4A6665; }
    .gdash .text-slate-500 { color: #62807F; }
    .gdash .text-slate-400 { color: #8AA3A2; }
    .gdash .text-slate-300 { color: #B5C8C7; }
    .gdash .text-green-950 { color: #052F2D; }
    .gdash .text-green-800 { color: #0B4744; }
    .gdash .text-green-700 { color: #0F5C59; }
    .gdash .text-green-200 { color: #B3D9D4; }
    .gdash .text-green-100 { color: #D8ECE9; }
    .gdash .text-teal-700 { color: #0F5C59; }
    .gdash .text-blue-700 { color: #364F4E; }
    .gdash .bg-slate-50 { background-color: #F4F8F8; }
    .gdash .bg-slate-100 { background-color: #E8F0EF; }
    .gdash .bg-slate-200 { background-color: #D3E0DF; }
    .gdash .bg-green-50 { background-color: #EEF7F6; }
    .gdash .bg-green-100 { background-color: #D8ECE9; }
    .gdash .bg-green-500 { background-color: #16827D; }
    .gdash .bg-green-600 { background-color: #12706B; }
    .gdash .bg-green-700 { background-color: #0F5C59; }
    .gdash .bg-green-800 { background-color: #0B4744; }
    .gdash .bg-green-900 { background-color: #073836; }
    .gdash .bg-teal-50 { background-color: #EEF7F6; }
    .gdash .bg-blue-50 { background-color: #E8F0EF; }
    .gdash .border-slate-100 { border-color: #E8F0EF; }
    .gdash .border-slate-200 { border-color: #DCE7E5; }
    .gdash .border-slate-300 { border-color: #B5C8C7; }
    .gdash .border-green-600 { border-color: #16827D; }
    .gdash .bg-slate-50\/80 { background-color: rgba(244,248,248,.8); }
    .gdash .divide-slate-100 > :not([hidden]) ~ :not([hidden]) { border-color: #E8F0EF; }
    .gdash .border-l-green-600, .gdash .border-l-teal-600, .gdash .border-l-blue-500 { border-left-color: #DCE7E5; }
    .gdash .hover\:bg-green-50:hover, .gdash .hover\:bg-green-50\/40:hover, .gdash .hover\:bg-green-50\/60:hover { background-color: #EEF7F6; }
    .gdash .hover\:bg-green-100:hover { background-color: #D8ECE9; }
    .gdash .hover\:bg-green-800:hover { background-color: #0B4744; } .gdash .hover\:bg-green-900:hover { background-color: #073836; }
    .gdash .hover\:text-green-800:hover { color: #0B4744; } .gdash .hover\:border-green-200:hover { border-color: #B3D9D4; }
    .gdash .focus\:border-green-600:focus { border-color: #16827D; }
    .gdash .focus\:ring-green-100:focus { --tw-ring-color: #D8ECE9; } .gdash .focus\:ring-green-600:focus, .gdash .focus-visible\:ring-green-600:focus-visible, .gdash .focus-visible\:ring-teal-600:focus-visible, .gdash .focus-visible\:ring-blue-500:focus-visible { --tw-ring-color: #16827D; }
    .gdash .from-green-950 { --tw-gradient-from: #052F2D; } .gdash .via-green-900 { --tw-gradient-stops: var(--tw-gradient-from), #0A4744, var(--tw-gradient-to); } .gdash .to-green-800 { --tw-gradient-to: #0F5C59; }
    .gdash .accent-green-700 { accent-color: #0F5C59; }
    .gdash .text-\[11px\] { font-size: .75rem; line-height: 1rem; }
    .gdash .guru-banner.bg-green-900 { background-color: transparent; }

    /* Kelas Tailwind di tab overview/siswa mengikuti palet laporan (tab jurnal tidak terpengaruh) */
    .gdash:not([data-tab="jurnal"]) .text-slate-600 { color: var(--ink-2); }
    .gdash:not([data-tab="jurnal"]) .text-slate-500 { color: var(--muted); }
    .gdash:not([data-tab="jurnal"]) .text-green-800 { color: var(--teal-900); }
    .gdash:not([data-tab="jurnal"]) .bg-slate-50 { background-color: var(--surface-2); }
    .gdash:not([data-tab="jurnal"]) .border-slate-100 { border-color: var(--line); }
    .gdash:not([data-tab="jurnal"]) .border-slate-300 { border-color: var(--line-2); }
    .gdash:not([data-tab="jurnal"]) .divide-slate-100 > :not([hidden]) ~ :not([hidden]) { border-color: var(--line); }

    @media (prefers-reduced-motion: reduce) {
        .gdash *, .gdash *::before, .gdash *::after { animation: none !important; transition-duration: .01ms !important; }
    }

/* =====================================================================
   DASHBOARD F2 — hero gelap + panel 7 hari, kartu ringkasan yang menimpa hero,
   peringatan jurnal, grafik halus + donat kelengkapan, tiga kartu bawah.
   ===================================================================== */
.gh-hero{position:relative;isolation:isolate;overflow:hidden;border:1px solid var(--line-2);border-radius:22px;padding:2rem;color:var(--ink);background:linear-gradient(90deg,transparent,rgba(232,191,82,.65),transparent) top / 100% 1px no-repeat,radial-gradient(520px circle at 92% 14%,rgba(22,130,125,.10),transparent 66%),linear-gradient(135deg,#fff 0%,#F5FBFA 56%,#EAF5F3 100%);box-shadow:0 1px 2px rgba(15,92,89,.05),0 20px 48px -28px rgba(15,92,89,.30)}

.gh-rings{position:absolute;z-index:-1;right:-140px;top:-190px;width:560px;height:560px;border-radius:50%;pointer-events:none;background:repeating-radial-gradient(circle,transparent 0 79px,rgba(22,130,125,.11) 79px 80px)}
.gh-hero-in{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);gap:2rem;align-items:end}
.gh-pill{display:inline-block;padding:.3rem .85rem;border:1px solid var(--teal-200);border-radius:999px;background:var(--teal-50);color:var(--teal-900);font-size:.8125rem;font-weight:600}
.gh-welcome h2{margin:1rem 0 .6rem;font-size:clamp(2rem,4.4vw,3rem);font-weight:800;line-height:1.05;letter-spacing:-.025em}
.gh-welcome p{margin:0;color:var(--ink-2);font-size:.95rem}.gh-welcome p b{color:var(--ink)}
.gh-btns{display:flex;flex-wrap:wrap;gap:.6rem;margin-top:1.4rem}
.gh-btn-primary,.gh-btn{display:inline-flex;align-items:center;min-height:2.9rem;padding:0 1.3rem;border-radius:12px;font-size:.9rem;font-weight:700;text-decoration:none;transition:transform .3s var(--ease-out),background-color .25s,border-color .25s,color .25s,filter .2s}
.gh-btn-primary{color:#fff;border:1px solid transparent;background:linear-gradient(135deg,var(--teal-700),var(--teal-900));box-shadow:0 12px 24px -14px rgba(15,92,89,.85)}.gh-btn-primary:hover{transform:translateY(-2px);filter:brightness(1.08)}
.gh-btn{color:var(--ink-2);border:1.5px solid var(--line-2);background:#fff}.gh-btn:hover{color:var(--teal-900);background:var(--teal-50);border-color:var(--teal-700)}
.gh-btn-primary:focus-visible,.gh-btn:focus-visible,.gh-cta:focus-visible,.gh-k:focus-visible{outline:2px solid var(--teal-700);outline-offset:2px}
.gh-welcome blockquote{margin:1.3rem 0 0;padding-left:1rem;border-left:3px solid var(--amber);color:var(--muted);font-size:.875rem;font-style:italic}
.gh-week{padding:1.1rem 1.25rem 1.25rem;border:1px solid rgba(22,130,125,.16);border-radius:18px;background:rgba(255,255,255,.88);backdrop-filter:blur(6px)}
.gh-week-h{display:flex;justify-content:space-between;align-items:baseline;gap:1rem}.gh-week-h b{font-size:1rem}.gh-week-h span{color:var(--muted);font-size:.75rem}
.gh-days{display:grid;grid-template-columns:repeat(7,1fr);gap:.4rem;margin-top:1rem}
.gh-day{display:flex;flex-direction:column;align-items:center;gap:.3rem;padding:.55rem 0;border:1px solid transparent;border-radius:12px;text-align:center}
.gh-day small{color:var(--muted);font-size:.7rem;font-weight:600}.gh-day strong{font-size:1.2rem;font-weight:800;font-variant-numeric:tabular-nums}
.gh-day.is-today{border-color:var(--teal-700);background:var(--teal-50)}
.gh-none{color:var(--faint);line-height:1.5rem}
.gh-chip{display:inline-grid;place-items:center;min-width:1.6rem;height:1.5rem;padding:0 .4rem;border:1px solid transparent;border-radius:999px;font-size:.75rem;font-weight:800}.gh-chip.is-ok{background:var(--done-bg);color:var(--done-ink);border-color:rgba(22,130,125,.22)}.gh-chip.is-wait{background:var(--wait-bg);color:var(--wait-ink);border-color:var(--wait-ring)}
.gh-kpi{position:relative;z-index:1;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:1rem;margin:1.25rem 0}
.gh-k{display:block;padding:1.1rem 1.3rem 1.2rem;border:1px solid var(--line);border-radius:18px;background:#fff;color:var(--ink);text-decoration:none;box-shadow:0 1px 2px rgba(15,92,89,.05),0 18px 36px -24px rgba(15,92,89,.35);transition:transform .35s var(--ease-out),box-shadow .35s var(--ease-out)}
.gh-k:hover{transform:translateY(-3px);box-shadow:0 20px 40px -18px rgba(15,92,89,.45)}
.gh-k-h{display:flex;justify-content:space-between;align-items:center;color:var(--ink-2);font-size:.9rem}
.gh-ic{display:grid;place-items:center;width:2.5rem;height:2.5rem;border-radius:12px}.gh-ic svg{width:1.15rem;height:1.15rem}
.gh-ic.is-all{background:var(--teal-100);color:var(--teal-900)}.gh-ic.is-teal{background:var(--done-bg);color:var(--teal-700)}.gh-ic.is-plan{background:var(--plan-bg);color:var(--plan)}
.gh-k strong{display:block;margin-top:.9rem;font-size:2.4rem;font-weight:800;line-height:1;letter-spacing:-.03em;font-variant-numeric:tabular-nums}
.gh-k p{margin:.5rem 0 0;padding-bottom:.75rem;border-bottom:1px dotted var(--line);color:var(--muted);font-size:.85rem}
.gh-foot{display:flex;align-items:center;gap:.5rem;margin-top:.8rem;min-height:1.7rem}.gh-foot small{color:var(--muted);font-size:.8rem}
.gh-tag{padding:.2rem .7rem;border-radius:999px;font-size:.75rem;font-weight:700}.gh-tag.is-teal{background:var(--teal-100);color:var(--teal-900)}.gh-tag.is-plan{background:var(--plan-bg);color:var(--plan-ink)}
.gh-split{display:flex;gap:4px;height:7px;margin-top:.9rem}.gh-split i{border-radius:4px;background:var(--teal-700)}.gh-split i.is-plan{background:var(--plan)}
.gh-split-l{display:flex;justify-content:space-between;margin-top:.4rem;color:var(--muted);font-size:.78rem}
.gh-avs{display:inline-flex}.gh-av{display:inline-grid;place-items:center;width:1.9rem;height:1.9rem;margin-right:-.4rem;border:2px solid #fff;border-radius:50%;font-size:.68rem;font-style:normal;font-weight:800;color:#fff;background:var(--teal-700)}
.gh-av2{background:var(--teal-900)}.gh-av3{background:var(--plan)}.gh-av4{background:var(--teal-800)}
.gh-alert{display:flex;flex-wrap:wrap;align-items:center;gap:1rem;margin-bottom:1.25rem;padding:.9rem 1.2rem;border:1px solid var(--gold-line);border-radius:16px;background:var(--gold-bg)}
.gh-alert-ic{display:grid;place-items:center;width:2.8rem;height:2.8rem;border-radius:12px;background:var(--gold-soft);color:var(--gold-ink)}.gh-alert-ic svg{width:1.3rem;height:1.3rem}
.gh-alert div{flex:1;min-width:14rem}.gh-alert b{display:block;color:var(--gold-ink);font-weight:700}.gh-alert span{display:block;color:var(--gold-ink);font-size:.85rem}
.gh-cta{display:inline-flex;align-items:center;min-height:2.7rem;padding:0 1.3rem;border-radius:12px;background:linear-gradient(135deg,var(--teal-700),var(--teal-900));box-shadow:0 12px 24px -14px rgba(15,92,89,.85);color:#fff;font-weight:700;font-size:.9rem;text-decoration:none;transition:filter .2s ease}.gh-cta:hover{filter:brightness(1.08)}
.gh-notice{margin-bottom:1.5rem;padding:.9rem 1.2rem;border:1px solid var(--gold-line);border-radius:16px;background:var(--gold-bg);color:var(--gold-ink);font-size:.875rem;font-weight:600}
.gh-st{display:inline-flex;align-items:center;gap:.45rem;padding:.32rem .85rem;font-size:.75rem;font-weight:700;color:var(--cink);background:var(--cbg);border:1px solid var(--cring);border-radius:999px;white-space:nowrap}.gh-st::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--c)}
.gh-st.st-plan{--c:var(--plan);--cbg:var(--plan-bg);--cink:var(--plan-ink);--cring:var(--plan-ring)}
.gh-st.st-done{--c:var(--teal-700);--cbg:var(--done-bg);--cink:var(--done-ink);--cring:rgba(22,130,125,.22)}
.gh-st.st-wait{--c:var(--wait);--cbg:var(--wait-bg);--cink:var(--wait-ink);--cring:var(--wait-ring)}
.gh-row{display:grid;grid-template-columns:minmax(0,2fr) minmax(0,1fr);gap:1.25rem;margin-bottom:1.25rem}
.gh-card-h{display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;margin-bottom:1rem}.gh-sub{margin:.15rem 0 0;color:var(--muted);font-size:.8rem}
.gh-tools{display:flex;flex-wrap:wrap;align-items:center;gap:.8rem}
.gh-lg{display:inline-flex;gap:1rem;color:var(--muted);font-size:.8rem}.gh-lg span::before,.gh-ring-l span::before{content:"";display:inline-block;width:.55rem;height:.55rem;margin-right:.4rem;border-radius:50%;background:var(--k)}
.gh-tog{display:inline-flex;padding:.2rem;border-radius:12px;background:var(--line-soft)}.gh-tog button{padding:.3rem .8rem;border:0;border-radius:9px;background:none;color:var(--muted);font-size:.8rem;font-weight:700;cursor:pointer}.gh-tog button[aria-pressed=true]{background:#fff;color:var(--ink);box-shadow:0 1px 3px rgba(15,92,89,.14)}
.gh-donut{text-align:center}.gh-donut .gh-sub{margin-bottom:.5rem}
.gh-ring{position:relative;width:11.5rem;height:11.5rem;margin:.5rem auto}.gh-ring canvas{width:100%!important;height:100%!important}
.gh-ring-c{position:absolute;inset:0;display:grid;place-content:center}.gh-ring-c b{font-size:2.2rem;font-weight:800;line-height:1;letter-spacing:-.03em}.gh-ring-c span{color:var(--muted);font-size:.78rem}
.gh-ring-l{display:flex;justify-content:center;gap:1.4rem;color:var(--ink-2);font-size:.85rem}.gh-ring-l b{margin-left:.2rem;color:var(--ink)}
.gh-more{color:var(--teal-900);font-size:.78rem;font-weight:700;text-decoration:none;white-space:nowrap}.gh-more:hover{text-decoration:underline}
.gh-tl{list-style:none;margin:0;padding:0;display:grid;gap:1rem}
.gh-tl li{display:grid;grid-template-columns:2.8rem 1rem minmax(0,1fr);gap:.6rem;align-items:start}
.gh-tl time{font-size:.85rem;font-weight:700;font-variant-numeric:tabular-nums;color:var(--ink)}
.gh-tl li>i{width:.95rem;height:.95rem;margin-top:.2rem;border:2px solid var(--plan);border-radius:50%}.gh-tl li:first-child>i{border-color:var(--teal-700)}
.gh-tl a{color:inherit;text-decoration:none}.gh-tl b{display:block;font-size:.85rem;color:var(--ink)}.gh-tl span{display:block;color:var(--muted);font-size:.78rem}.gh-tl em{margin-left:.35rem;color:var(--wait-ink);font-style:normal;font-weight:700}
.gh-jl{list-style:none;margin:0;padding:0}.gh-jl li{display:flex;align-items:center;gap:.8rem;padding:.7rem 0;border-top:1px solid var(--line)}.gh-jl li:first-child{border-top:0}
.gh-jl .gh-av{width:2.6rem;height:2.6rem;margin:0;border:0;font-size:.8rem;color:var(--teal-900);background:var(--teal-100)}
.gh-jl b{display:block;font-size:.85rem;color:var(--ink)}.gh-jl span{color:var(--muted);font-size:.78rem}
.gh-dist{margin-bottom:1rem}.gh-dist>div:first-child{display:flex;justify-content:space-between;font-size:.85rem;font-weight:700;color:var(--ink)}
.gh-track{height:8px;margin-top:.35rem;overflow:hidden;border-radius:4px;background:var(--line-soft)}.gh-track i{display:block;height:100%;border-radius:4px;background:linear-gradient(90deg,var(--teal-900),var(--teal-700))}
.gh-empty{color:var(--muted);font-size:.85rem;list-style:none}
@media(max-width:1100px){.gh-hero-in{grid-template-columns:1fr}.gh-kpi{grid-template-columns:repeat(2,minmax(0,1fr))}.gh-row{grid-template-columns:1fr}}
@media(max-width:640px){.gh-hero{padding:1.5rem 1.2rem}}
</style>
<div class="gdash" id="gdash" data-tab="{{ request('tab', 'overview') }}">
@php $tab = request('tab', 'overview'); @endphp

<!-- ==================== OVERVIEW ==================== -->
@if($tab === 'overview')
    @php
    $hariIniStr = now('Asia/Jakarta')->toDateString();
    $jurnalPerJadwal = $jurnals->keyBy('jadwal_id');
    $digantikanIds = $jadwals->pluck('revisi_dari_id')->filter()->values();
    $butuhJurnal = $jadwals->filter(fn ($j) => !$jurnalPerJadwal->has($j->id) && $j->status !== 'dibatalkan' && !$digantikanIds->contains($j->id));
    $terlambatList = $butuhJurnal->filter(fn ($j) => $j->tanggal?->toDateString() < $hariIniStr)->sortBy(['tanggal', 'jam'])->values();
    $jmlTerlambat = $terlambatList->count();
    $jmlTerisi = $jadwals->filter(fn ($j) => $jurnalPerJadwal->has($j->id))->count();
    $dasarJurnal = $jmlTerisi + $butuhJurnal->count();
    $persenJurnal = $dasarJurnal > 0 ? (int) round($jmlTerisi / $dasarJurnal * 100) : 0;
    $nTotal = (int) ($stats['total_jadwal'] ?? 0);
    $nSelesai = $jadwals->where('status', 'selesai')->count();
    $nTerjadwal = $jadwals->where('status', 'terjadwal')->count();
    $persenTerjadwal = $nTotal > 0 ? (int) round($nTerjadwal / $nTotal * 100) : 0;
    $daftarKelas = ($kelasList ?? collect())->pluck('nama')->take(2);
    $daftarSiswa = ($siswas ?? collect())->take(4);
    $sisaSiswa = max(0, (int) ($stats['siswa_binaan'] ?? 0) - $daftarSiswa->count());
    $inisial = fn ($nama) => mb_strtoupper(collect(preg_split('/\s+/', trim((string) $nama)))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
    $hari7 = collect(range(6, 0))->map(function ($k) use ($jadwals, $jurnalPerJadwal, $digantikanIds) {
        $tgl = now('Asia/Jakarta')->subDays($k);
        $isi = $jadwals->filter(fn ($j) => $j->tanggal?->toDateString() === $tgl->toDateString() && $j->status !== 'dibatalkan');
        return ['label' => $tgl->locale('id')->translatedFormat('D'), 'tgl' => $tgl->format('j'), 'n' => $isi->count(), 'tunggu' => $isi->filter(fn ($j) => !$jurnalPerJadwal->has($j->id) && !$digantikanIds->contains($j->id))->count(), 'hariIni' => $k === 0];
    });
    $terjadwalUrut = $jadwals->where('status', 'terjadwal')->sortBy(['tanggal', 'jam']);
    $mendatang = $terjadwalUrut->filter(fn ($j) => $j->tanggal?->toDateString() >= $hariIniStr);
    $agendaDekat = ($mendatang->isNotEmpty() ? $mendatang : $terjadwalUrut)->take(4)->values();
    $jenisDistribusi = $jadwals->filter(fn ($j) => $j->status !== 'dibatalkan')->groupBy(fn ($j) => $j->jenis_layanan === 'Lainnya' ? ($j->jenis_layanan_ket ?: 'Lainnya') : $j->jenis_layanan)->map->count()->sortDesc()->take(4);
    $maxJenis = max(1, (int) $jenisDistribusi->max());
@endphp
<section class="gh-hero" data-reveal>
    <span class="gh-rings" aria-hidden="true"></span>
    <div class="gh-hero-in">
        <div class="gh-welcome">
            <span class="gh-pill">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
            <h2>Selamat datang,<br>{{ $guru->nama ?? 'Guru BK' }}</h2>
            <p>Hari ini Anda memiliki <b>{{ $jadwalHariIni }}</b> jadwal bimbingan yang perlu dilaksanakan.</p>
            <div class="gh-btns">
                <a href="{{ route('guru.perencanaan') }}" class="gh-btn-primary">Perencanaan layanan</a>
                <a href="{{ route('guru.dashboard', ['tab' => 'jurnal']) }}" class="gh-btn">Jurnal layanan</a>
            </div>
            <blockquote>Guru BK adalah jembatan antara masalah dan solusi siswa.</blockquote>
        </div>
        <div class="gh-week" aria-label="Layanan per hari, 7 hari terakhir">
            <div class="gh-week-h"><b>7 hari terakhir</b><span>Layanan per hari</span></div>
            <div class="gh-days">
                @foreach($hari7 as $h)
                    <div class="gh-day {{ $h['hariIni'] ? 'is-today' : '' }}">
                        <small>{{ $h['label'] }}</small>
                        <strong>{{ $h['tgl'] }}</strong>
                        @if($h['n'] === 0)<span class="gh-none">-</span>@else<span class="gh-chip {{ $h['tunggu'] > 0 ? 'is-wait' : 'is-ok' }}" title="{{ $h['n'] }} layanan{{ $h['tunggu'] > 0 ? ', '.$h['tunggu'].' belum berjurnal' : '' }}">{{ $h['n'] }}</span>@endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

    @if (!$punyaBinaan)
        <div role="status" class="gh-notice">
            Akun Anda belum dibagikan kelas binaan. Seluruh data ditampilkan 0 sampai admin mengatur pembagian kelas pada menu Pembagian Guru BK.
        </div>
    @endif

    <section class="gh-kpi" aria-label="Ringkasan">
        <a href="{{ route('guru.perencanaan') }}" class="gh-k" data-reveal style="--i: 1;">
            <div class="gh-k-h"><span>Total jadwal</span><i class="gh-ic is-all"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg></i></div>
            <strong data-count="{{ $nTotal }}">{{ $nTotal }}</strong>
            <p>Seluruh jadwal layanan</p>
            <div class="gh-split" role="img" aria-label="{{ $nSelesai }} selesai, {{ $nTerjadwal }} terjadwal"><i style="flex: {{ max($nSelesai, 0.0001) }}"></i><i class="is-plan" style="flex: {{ max($nTerjadwal, 0.0001) }}"></i></div>
            <div class="gh-split-l"><span>{{ $nSelesai }} selesai</span><span>{{ $nTerjadwal }} terjadwal</span></div>
        </a>
        <a href="{{ route('guru.perencanaan') }}" class="gh-k" data-reveal style="--i: 2;">
            <div class="gh-k-h"><span>Terjadwal</span><i class="gh-ic is-plan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></i></div>
            <strong data-count="{{ $nTerjadwal }}">{{ $nTerjadwal }}</strong>
            <p>Menunggu pelaksanaan</p>
            <div class="gh-foot"><span class="gh-tag is-plan">{{ $persenTerjadwal }}% dari total</span></div>
        </a>
        <a href="{{ route('guru.perencanaan') }}" class="gh-k" data-reveal style="--i: 3;">
            <div class="gh-k-h"><span>Kelas binaan</span><i class="gh-ic is-teal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18H7a2 2 0 0 1-2-2zM5 19a2 2 0 0 1 2-2h12"/></svg></i></div>
            <strong data-count="{{ (int) $stats['kelas_binaan'] }}">{{ $stats['kelas_binaan'] }}</strong>
            <p>Kelas yang Anda dampingi</p>
            <div class="gh-foot">@foreach($daftarKelas as $nk)<span class="gh-tag is-teal">{{ $nk }}</span>@endforeach</div>
        </a>
        <a href="{{ route('guru.dashboard', ['tab' => 'siswa']) }}" class="gh-k" data-reveal style="--i: 4;">
            <div class="gh-k-h"><span>Siswa binaan</span><i class="gh-ic is-teal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></i></div>
            <strong data-count="{{ (int) $stats['siswa_binaan'] }}">{{ $stats['siswa_binaan'] }}</strong>
            <p>Siswa yang Anda dampingi</p>
            <div class="gh-foot"><span class="gh-avs">@foreach($daftarSiswa as $sw)<i class="gh-av gh-av{{ $loop->iteration }}" title="{{ $sw->nama }}">{{ $inisial($sw->nama) }}</i>@endforeach</span>@if($sisaSiswa > 0)<small>+{{ $sisaSiswa }} siswa</small>@endif</div>
        </a>
    </section>

    @if($jmlTerlambat > 0)
        <div class="gh-alert" role="status" data-reveal style="--i: 5;">
            <i class="gh-alert-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/></svg></i>
            <div>
                <b>{{ $jmlTerlambat }} jadwal sudah lewat dan belum memiliki jurnal</b>
                <span>Paling lama {{ $terlambatList->first()->tanggal?->locale('id')->translatedFormat('d F') }}. Lengkapi jurnalnya agar rekap dan statistik layanan tetap akurat.</span>
            </div>
            <a href="{{ route('guru.dashboard', ['tab' => 'jurnal']) }}" class="gh-cta">Isi jurnal sekarang</a>
        </div>
    @endif

    @if(count($jadwalHariIniList) > 0)
    <!-- Jadwal Hari Ini -->
    <section data-reveal style="--i: 6;" class="dash-card panel mb-5" aria-labelledby="jadwal-hari-ini-heading">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <h3 id="jadwal-hari-ini-heading" class="panel-title">Jadwal Hari Ini</h3>
            <a href="{{ route('guru.perencanaan') }}" class="link-arrow inline-flex items-center gap-1 text-xs font-semibold text-green-700 hover:text-green-800">
                Kelola
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
            </a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($jadwalHariIniList as $jadwal)
                <div class="guru-list-item guru-activity-row rowfx flex flex-wrap items-center gap-3 py-3.5 first:pt-0 last:pb-0">
                    <span class="min-w-[4.5rem] px-3 py-2 rounded-lg bg-green-50 text-green-800 text-sm font-bold text-center tabular-nums">{{ substr($jadwal->jam, 0, 5) }}</span>
                    <div class="flex-1 min-w-[180px]">
                        <p class="font-semibold text-slate-800 text-sm">{{ $jadwal->siswa->nama ?? '-' }} <span class="text-xs font-normal text-slate-500">({{ $jadwal->siswa->kelas->nama ?? '-' }})</span></p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $jadwal->jenis_layanan === 'Lainnya' ? 'Lainnya: ' . $jadwal->jenis_layanan_ket : $jadwal->jenis_layanan }} · {{ $jadwal->tempat ?? 'Ruang BK' }}</p>
                    </div>
                    <span class="gh-st st-plan">Terjadwal</span>
                    <a href="{{ route('guru.perencanaan.show', $jadwal->id) }}" aria-label="Lihat jadwal {{ $jadwal->siswa->nama ?? 'siswa' }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-green-700 hover:bg-green-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                    </a>
                </div>
            @empty
                <div class="flex min-h-[150px] flex-col items-center justify-center gap-2 text-center">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-9 h-9 text-slate-300"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg>
                    <p class="text-sm text-slate-500">Tidak ada jadwal layanan hari ini.</p>
                </div>
            @endforelse
        </div>
    </section>
    @endif

    <div class="gh-row">
        <section data-reveal style="--i: 6;" class="dash-card panel gh-chart" aria-labelledby="statistik-layanan-heading">
            <div class="gh-card-h">
                <div>
                    <h3 id="statistik-layanan-heading" class="panel-title">Statistik layanan</h3>
                    <p class="gh-sub">Aktivitas jurnal dan jadwal selama <span id="ghRentang">6</span> bulan terakhir</p>
                </div>
                <div class="gh-tools">
                    <span class="gh-lg"><span style="--k:var(--teal-700)">Jurnal</span><span style="--k:var(--plan)">Jadwal</span></span>
                    <span class="gh-tog" id="ghTog" role="group" aria-label="Rentang waktu" hidden>
                        <button type="button" data-rentang="6" aria-pressed="true">6 bulan</button>
                        <button type="button" data-rentang="12" aria-pressed="false">12 bulan</button>
                    </span>
                </div>
            </div>
            <div class="relative h-64 sm:h-72"><canvas id="grafikStatistikLayanan" role="img" aria-label="Grafik jumlah jurnal dan jadwal layanan per bulan"></canvas></div>
        </section>
        <section data-reveal style="--i: 7;" class="dash-card panel gh-donut" aria-labelledby="kelengkapan-heading">
            <h3 id="kelengkapan-heading" class="panel-title">Kelengkapan jurnal</h3>
            <p class="gh-sub">Jadwal yang sudah memiliki jurnal</p>
            <div class="gh-ring"><canvas id="grafikKelengkapan" role="img" aria-label="{{ $persenJurnal }}% jadwal sudah memiliki jurnal"></canvas><div class="gh-ring-c"><b>{{ $persenJurnal }}%</b><span>jurnal terisi</span></div></div>
            <div class="gh-ring-l"><span style="--k:var(--teal-700)">Terisi <b>{{ $jmlTerisi }}</b></span><span style="--k:var(--wait)">Belum <b>{{ $butuhJurnal->count() }}</b></span></div>
        </section>
    </div>

    <div class="grid lg:grid-cols-3 gap-5">
        <section data-reveal style="--i: 8;" class="dash-card panel">
            <div class="gh-card-h"><div><h3 class="panel-title">Agenda terdekat</h3><p class="gh-sub">{{ $agendaDekat->isNotEmpty() ? $agendaDekat->first()->tanggal?->locale('id')->translatedFormat('l, d M Y') : 'Belum ada jadwal' }}</p></div><a href="{{ route('guru.perencanaan') }}" class="gh-more">Kelola</a></div>
            <ol class="gh-tl">
                @forelse($agendaDekat as $j)
                    <li>
                        <time>{{ substr($j->jam, 0, 5) }}</time>
                        <i aria-hidden="true"></i>
                        <a href="{{ route('guru.perencanaan.show', $j->id) }}">
                            <b>{{ $j->siswa->nama ?? '-' }}</b>
                            <span>{{ $j->jenis_layanan === 'Lainnya' ? ($j->jenis_layanan_ket ?: 'Lainnya') : $j->jenis_layanan }}@if($j->tanggal?->toDateString() < $hariIniStr) <em>Lewat {{ $j->tanggal->locale('id')->translatedFormat('d M') }}</em>@endif</span>
                        </a>
                    </li>
                @empty
                    <li class="gh-empty">Belum ada agenda layanan.</li>
                @endforelse
            </ol>
        </section>
        <section data-reveal style="--i: 9;" class="dash-card panel">
            <div class="gh-card-h"><div><h3 class="panel-title">Jurnal terbaru</h3><p class="gh-sub">{{ $jurnals->take(4)->count() }} jurnal terakhir</p></div><a href="{{ route('guru.dashboard', ['tab' => 'jurnal']) }}" class="gh-more">Kelola</a></div>
            <ul class="gh-jl">
                @forelse($jurnals->take(4) as $jurnal)
                    <li>
                        <i class="gh-av gh-av{{ $loop->iteration }}">{{ $inisial($jurnal->siswa->nama ?? '') }}</i>
                        <div><b>{{ $jurnal->siswa->nama ?? '-' }}</b><span>{{ $jurnal->jenis_layanan }} &middot; {{ $jurnal->tanggal->locale('id')->translatedFormat('d M') }}</span></div>
                    </li>
                @empty
                    <li class="gh-empty">Belum ada jurnal penanganan siswa.</li>
                @endforelse
            </ul>
        </section>
        <section data-reveal style="--i: 10;" class="dash-card panel">
            <div class="gh-card-h"><div><h3 class="panel-title">Distribusi layanan</h3><p class="gh-sub">Jenis layanan paling sering</p></div><a href="{{ route('guru.kasus.rekap') }}" class="gh-more">Laporan</a></div>
            @forelse($jenisDistribusi as $namaJenis => $jmlJenis)
                <div class="gh-dist"><div><span>{{ $namaJenis }}</span><b>{{ $jmlJenis }}</b></div><div class="gh-track"><i style="width: {{ round($jmlJenis / $maxJenis * 100) }}%"></i></div></div>
            @empty
                <p class="gh-empty">Belum ada data layanan.</p>
            @endforelse
        </section>
    </div>

<!-- ==================== TAB SISWA BINAAN ==================== -->
@elseif($tab === 'siswa')
<div class="mb-6" data-reveal style="--i: 0;">
    <p class="text-xs font-bold uppercase tracking-[0.18em] text-green-700">Data Siswa</p>
    <h2 class="text-2xl font-extrabold text-slate-900 mt-1">Siswa Binaan</h2>
    <p class="text-sm text-slate-500 mt-1">Daftar siswa yang tersedia dalam pemantauan Guru BK.</p>
</div>

<div data-reveal style="--i: 1;" class="dash-card overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex items-center justify-between gap-3">
            <h3 class="panel-title">Daftar siswa</h3>
            <span id="jumlahSiswaBinaan" class="px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-bold">{{ $siswas->count() }} siswa</span>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <label class="relative">
                <span class="sr-only">Cari nama atau NIS siswa</span>
                <input id="cariSiswaBinaan" type="search" placeholder="Cari nama / NIS..." class="w-full sm:w-64 px-4 py-2.5 rounded-lg border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-green-100 focus:border-green-600">
            </label>
            <label>
                <span class="sr-only">Filter berdasarkan kelas</span>
                <select id="filterKelasBinaan" class="w-full sm:w-48 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm outline-none focus:ring-2 focus:ring-green-100 focus:border-green-600">
                    <option value="">Semua kelas</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}">{{ $kelas->nama }}</option>
                    @endforeach
                </select>
            </label>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-left text-xs uppercase tracking-wider">
                <tr><th class="px-6 py-4 font-bold">Nama</th><th class="px-6 py-4 font-bold">NIS</th><th class="px-6 py-4 font-bold">Kelas</th></tr>
            </thead>
            <tbody>
                @forelse($siswas as $siswa)
                    <tr class="siswa-binaan-row border-t border-slate-100 hover:bg-green-50/40 transition-colors" style="--r: {{ min($loop->index, 12) }};" data-search="{{ strtolower($siswa->nama . ' ' . $siswa->nis) }}" data-kelas-id="{{ $siswa->kelas_id }}">
                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $siswa->nama }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $siswa->nis }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $siswa->kelas->nama ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-6 py-12 text-center text-slate-500">Belum ada data siswa.</td></tr>
                @endforelse
                <tr id="siswaBinaanTidakDitemukan" class="hidden"><td colspan="3" class="px-6 py-12 text-center text-slate-500">Siswa tidak ditemukan.</td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- ==================== TAB JURNAL LAYANAN RESPONSIF ==================== -->
@elseif($tab === 'jurnal')
@include('guru.jurnal')

@endif
</div>

@endsection

@section('scripts')
@if($tab === 'overview')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('grafikStatistikLayanan');
    if (!canvas || typeof Chart === 'undefined') return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const css = getComputedStyle(document.getElementById('gdash') || document.documentElement);
    const tok = (n) => css.getPropertyValue(n).trim();
    const rgbOf = (hex) => { const n = parseInt(hex.slice(1), 16); return [(n >> 16) & 255, (n >> 8) & 255, n & 255].join(', '); };
    const C = { ok: tok('--teal-700'), wait: tok('--wait'), plan: tok('--plan'), tip: tok('--teal-950'), faint: tok('--faint'), grid: tok('--line-soft') };
    const gradient = (rgb, top) => (ctx) => {
        const area = ctx.chart.chartArea;
        if (!area) return 'rgba(' + rgb + ',0.08)';
        const g = ctx.chart.ctx.createLinearGradient(0, area.top, 0, area.bottom);
        g.addColorStop(0, 'rgba(' + rgb + ',' + top + ')');
        g.addColorStop(1, 'rgba(' + rgb + ',0)');
        return g;
    };

    const semua = @json($chartLayanan);
    const seri = (label, warna, fill) => ({ label: label, data: [], borderColor: warna, borderWidth: 2.5, backgroundColor: fill, fill: !!fill, tension: 0.4, pointRadius: 0, pointHoverRadius: 6, pointHoverBackgroundColor: '#fff', pointHoverBorderColor: warna, pointHoverBorderWidth: 2 });
    const grafik = new Chart(canvas, {
        type: 'line',
        data: { labels: [], datasets: [seri('Jurnal', C.ok, gradient(rgbOf(C.ok), 0.22)), Object.assign(seri('Jadwal', C.plan, null), { borderDash: [6, 4] })] },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: reduce ? false : { duration: 1200, easing: 'easeOutQuart' },
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { display: false }, tooltip: { backgroundColor: C.tip, padding: 12, cornerRadius: 10, usePointStyle: true, boxPadding: 4, titleFont: { weight: '700' } } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0, color: C.faint }, grid: { color: C.grid, borderDash: [3, 4] }, border: { display: false } },
                x: { grid: { display: false }, ticks: { color: C.faint } }
            }
        }
    });
    function isiGrafik(n) {
        const d = semua.slice(-n);
        grafik.data.labels = d.map(function (x) { return x.label; });
        grafik.data.datasets[0].data = d.map(function (x) { return x.jurnal; });
        grafik.data.datasets[1].data = d.map(function (x) { return x.jadwal; });
        grafik.update();
        const t = document.getElementById('ghRentang'); if (t) t.textContent = Math.min(n, semua.length);
    }
    isiGrafik(6);
    const tog = document.getElementById('ghTog');
    if (tog && semua.length > 6) {
        tog.hidden = false;
        tog.querySelectorAll('button').forEach(function (b) {
            b.addEventListener('click', function () {
                tog.querySelectorAll('button').forEach(function (o) { o.setAttribute('aria-pressed', o === b ? 'true' : 'false'); });
                isiGrafik(parseInt(b.dataset.rentang, 10));
            });
        });
    }
    const donat = document.getElementById('grafikKelengkapan');
    if (donat) {
        new Chart(donat, {
            type: 'doughnut',
            data: { labels: ['Terisi', 'Belum'], datasets: [{ data: [{{ (int) $jmlTerisi }}, {{ (int) $butuhJurnal->count() }}], backgroundColor: [C.ok, C.wait], borderWidth: 0 }] },
            options: { cutout: '74%', animation: reduce ? false : { duration: 1000 }, plugins: { legend: { display: false }, tooltip: { backgroundColor: C.tip, cornerRadius: 10 } } }
        });
    }
});
</script>
@endif
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pencarianSiswa = document.getElementById('cariSiswaBinaan');
    const filterKelas = document.getElementById('filterKelasBinaan');
    const barisSiswa = [...document.querySelectorAll('.siswa-binaan-row')];
    const siswaTidakDitemukan = document.getElementById('siswaBinaanTidakDitemukan');
    const jumlahSiswa = document.getElementById('jumlahSiswaBinaan');

    function filterSiswaBinaan() {
        if (!pencarianSiswa || !filterKelas) return;

        const query = pencarianSiswa.value.trim().toLowerCase();
        const kelasId = filterKelas.value;
        let jumlahTerlihat = 0;

        barisSiswa.forEach((baris) => {
            const cocokNamaAtauNis = baris.dataset.search.includes(query);
            const cocokKelas = !kelasId || baris.dataset.kelasId === kelasId;
            const terlihat = cocokNamaAtauNis && cocokKelas;
            const tadiTersembunyi = baris.classList.contains('hidden');
            baris.classList.toggle('hidden', !terlihat);
            if (terlihat) {
                jumlahTerlihat += 1;
                if (tadiTersembunyi) { baris.classList.remove('row-back'); void baris.offsetWidth; baris.classList.add('row-back'); }
            }
        });

        siswaTidakDitemukan?.classList.toggle('hidden', jumlahTerlihat !== 0 || barisSiswa.length === 0);
        if (jumlahSiswa) {
            const teksBaru = `${jumlahTerlihat} siswa`;
            if (jumlahSiswa.textContent !== teksBaru) { jumlahSiswa.classList.remove('bump'); void jumlahSiswa.offsetWidth; jumlahSiswa.classList.add('bump'); }
            jumlahSiswa.textContent = teksBaru;
        }
    }

    pencarianSiswa?.addEventListener('input', filterSiswaBinaan);
    filterKelas?.addEventListener('change', filterSiswaBinaan);
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const root = document.getElementById('gdash');
    if (!root) return;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Angka statistik naik dari 0 */
    const fmt = new Intl.NumberFormat('id-ID');
    root.querySelectorAll('[data-count]').forEach(function (el, i) {
        const target = parseInt(el.dataset.count, 10);
        if (isNaN(target) || target === 0 || reduce) return;
        let start = null;
        el.textContent = '0';
        const tick = function (ts) {
            if (start === null) start = ts;
            const p = Math.min((ts - start) / 1300, 1);
            el.textContent = fmt.format(Math.round(target * (1 - Math.pow(1 - p, 4))));
            if (p < 1) requestAnimationFrame(tick);
        };
        setTimeout(function () { requestAnimationFrame(tick); }, 250 + i * 90);
    });

    /* Sorotan lembut mengikuti kursor */
    if (window.matchMedia('(hover: hover)').matches && !reduce) {
        root.querySelectorAll('.fx, .fxp, .stat-card').forEach(function (card) {
            card.addEventListener('pointermove', function (e) {
                const r = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                card.style.setProperty('--my', (e.clientY - r.top) + 'px');
            });
        });
    }

    /* Setelah animasi masuk selesai, baris tabel tidak dianimasikan ulang saat difilter */
    setTimeout(function () { root.classList.add('is-ready'); }, 1400);
});
</script>
@endsection