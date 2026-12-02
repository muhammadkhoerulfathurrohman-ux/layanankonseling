<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Guru BK') - Jurnal Layanan Responsif</title>
    <meta name="theme-color" content="#0F5C59">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        /* Palet sama dengan landing, login & admin: green/teal/emerald/slate/gray/yellow dipetakan ke teal gelap + emas */
        (() => {
            const teal = { 50:'#EEF7F6', 100:'#D8ECE9', 200:'#B3D9D4', 300:'#85BFB8', 400:'#4E9E96', 500:'#16827D', 600:'#12706B', 700:'#0F5C59', 800:'#0B4744', 900:'#073836', 950:'#052F2D' };
            const gray = { 50:'#F4F8F8', 100:'#E8F0EF', 200:'#D3E0DF', 300:'#B5C8C7', 400:'#8AA3A2', 500:'#62807F', 600:'#4A6665', 700:'#364F4E', 800:'#1F3534', 900:'#0B2624', 950:'#061A19' };
            tailwind.config = { theme: { extend: { colors: {
                teal: teal, green: teal, emerald: teal, gray: gray, slate: gray,
                yellow: { 100:'#FBF1CF', 200:'#F6E3A0', 300:'#F3D775', 400:'#E8BF52', 500:'#D99A2B', 600:'#B87F1E' }
            } } } };
        })();
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --teal-deep: #0F5C59; --teal: #16827D; --surface: #F3F8F8; --navy: #0B2F2D; --border: #D3E0DF; }
        body { font-family: 'Manrope', sans-serif; background: var(--surface) !important; color: var(--navy); }
        aside.bg-green-900 { background: radial-gradient(120% 55% at 0% 0%, rgba(22,130,125,.55), transparent 60%), linear-gradient(180deg, #073836 0%, #0B4744 50%, #0F5C59 100%) !important; border-right: 1px solid rgba(255,255,255,0.08); }
        aside a.bg-green-700 { background: linear-gradient(90deg, #16827D, #12706B) !important; }
        aside a { letter-spacing: -0.01em; }
        aside a:hover { background: rgba(22, 130, 125, 0.28) !important; transform: translateX(2px); }
        aside a.bg-green-700 { box-shadow: inset 3px 0 0 #E8BF52, 0 8px 20px rgba(0,0,0,0.14); }
        .bg-green-900, .bg-green-950 { background-color: var(--teal-deep) !important; }
        .bg-green-800 { background-color: var(--teal) !important; }
        .bg-green-700 { background-color: var(--teal) !important; }
        .text-green-900, .text-green-950 { color: var(--teal-deep) !important; }
        .text-green-800, .text-green-700, .text-green-600 { color: var(--teal) !important; }
        .guru-return-button { background: #fff !important; border: 1px solid var(--border); color: var(--teal-deep) !important; }
        .guru-return-button:hover { background: var(--surface) !important; border-color: var(--teal) !important; color: var(--teal-deep) !important; }
        .border-green-600, .border-green-700 { border-color: var(--teal) !important; }
        .border-green-800 { border-color: var(--teal-deep) !important; }
        .focus\:border-green-600:focus, .focus\:border-green-500:focus { border-color: var(--teal) !important; }
        .focus\:ring-green-100:focus, .focus\:ring-green-600:focus { --tw-ring-color: #D8ECE9 !important; }
        .guru-shell-card { border-color: var(--border) !important; border-radius: 20px !important; box-shadow: 0 1px 2px rgba(15,92,89,.05), 0 10px 30px -14px rgba(15,92,89,.20) !important; }
        .guru-shell-card { transition: transform 220ms ease, box-shadow 220ms ease, border-color 220ms ease; }
        .guru-shell-card:hover { box-shadow: 0 2px 4px rgba(15,92,89,.06), 0 26px 44px -20px rgba(15,92,89,.38) !important; border-color: rgba(22,130,125,.32) !important; }
        .guru-header { border-color: var(--border) !important; box-shadow: 0 5px 18px rgba(15, 92, 89, 0.04) !important; }
        .guru-avatar { background: linear-gradient(135deg, #0F5C59, #16827D) !important; box-shadow: 0 0 0 3px #E4F1EF; }
        .guru-brand-mark { background: rgba(255,255,255,.1) !important; color: #F3D775 !important; border: 1px solid rgba(232,191,82,.45); box-shadow: 0 0 0 4px rgba(232,191,82,.08); }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: rgba(15,92,89,0.35); border-radius: 999px; }
        :focus-visible { outline: 3px solid #D99A2B; outline-offset: 3px; }
        .guru-reveal { animation: guruReveal 620ms cubic-bezier(.2,.75,.25,1) both; }
        .guru-reveal-delay-1 { animation-delay: 80ms; }
        .guru-reveal-delay-2 { animation-delay: 150ms; }
        .guru-reveal-delay-3 { animation-delay: 220ms; }
        .guru-reveal-delay-4 { animation-delay: 290ms; }
        .guru-list-item { animation: guruReveal 520ms cubic-bezier(.2,.75,.25,1) both; }
        .guru-list-item:nth-child(2) { animation-delay: 70ms; }
        .guru-list-item:nth-child(3) { animation-delay: 140ms; }
        .guru-list-item:nth-child(4) { animation-delay: 210ms; }
        @keyframes guruReveal {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .guru-banner { isolation: isolate; box-shadow: 0 28px 56px -26px rgba(5,47,45,.65); }
        .guru-banner::before {
            content: ''; position: absolute; inset: 0; z-index: 0; pointer-events: none;
            background:
                linear-gradient(90deg, transparent, rgba(232,191,82,.6), transparent) top / 100% 1px no-repeat,
                radial-gradient(60% 120% at 100% 0%, rgba(232,191,82,.20), transparent 60%),
                radial-gradient(50% 100% at 0% 100%, rgba(22,130,125,.45), transparent 65%),
                linear-gradient(135deg, #052F2D 0%, #0A4744 55%, #0F5C59 100%);
        }
        .guru-banner::after { content: ''; position: absolute; inset: 0; z-index: 0; pointer-events: none; opacity: .07;
            background-image: linear-gradient(rgba(255,255,255,.8) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.8) 1px, transparent 1px);
            background-size: 48px 48px; -webkit-mask-image: linear-gradient(100deg, transparent 25%, #000 100%); mask-image: linear-gradient(100deg, transparent 25%, #000 100%);
        }
        .guru-banner > * { z-index: 1; }
        .guru-dashboard-bg { background-image: radial-gradient(60% 40% at 100% 0%, rgba(22, 130, 125, 0.09), transparent 70%), radial-gradient(45% 35% at 0% 100%, rgba(232, 191, 82, 0.09), transparent 70%), linear-gradient(rgba(22, 130, 125, 0.035) 1px, transparent 1px), linear-gradient(90deg, rgba(22, 130, 125, 0.035) 1px, transparent 1px); background-size: 100% 100%, 100% 100%, 32px 32px, 32px 32px; }
        .guru-action { transition: transform 180ms ease, box-shadow 180ms ease, background-color 180ms ease; }
        .guru-action:hover { transform: translateY(-2px); box-shadow: 0 10px 22px rgba(6, 78, 73, 0.18); }
        .guru-stat-number { letter-spacing: -0.05em; }
        .guru-dashboard-bg table thead th { font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; }
        .guru-dashboard-bg table tbody tr { transition: background-color 180ms ease; }
        .guru-dashboard-bg table tbody tr:hover { background-color: rgba(22, 130, 125, 0.045); }
        .guru-dashboard-bg input, .guru-dashboard-bg select, .guru-dashboard-bg textarea { border-radius: 12px; }
        .guru-dashboard-bg button, .guru-dashboard-bg a.inline-flex { transition: transform 180ms ease, box-shadow 180ms ease, background-color 180ms ease; }
        .guru-dashboard-bg button:hover, .guru-dashboard-bg a.inline-flex:hover { box-shadow: 0 8px 18px rgba(15, 92, 89, 0.12); }
        .guru-dashboard-bg table { border-collapse: separate; border-spacing: 0; }
        .guru-menu-toggle, .guru-sidebar-backdrop { display: none; }
        .guru-activity-row { transition: background-color 180ms ease, padding-left 180ms ease; }
        .guru-activity-row:hover { background-color: rgba(22, 130, 125, 0.045); padding-left: 8px; }
        .guru-page-content { animation: portalPageIn 680ms cubic-bezier(.2,.75,.25,1) both; }
        .guru-page-content > * { animation: portalSectionIn 560ms cubic-bezier(.2,.75,.25,1) both; }
        .guru-page-content > *:nth-child(2) { animation-delay: 80ms; }
        .guru-page-content > *:nth-child(3) { animation-delay: 150ms; }
        .guru-page-content > *:nth-child(4) { animation-delay: 220ms; }
        .guru-brand-mark { transition: transform 240ms ease, box-shadow 240ms ease; }
        .guru-brand-mark:hover { transform: rotate(-6deg) scale(1.06); box-shadow: 0 10px 22px rgba(0,0,0,0.16); }
        button, a { -webkit-tap-highlight-color: transparent; }
        button:active, a.inline-flex:active { transform: translateY(1px) scale(0.985); }
        @keyframes portalPageIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes portalSectionIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
        @media (prefers-reduced-motion: reduce) {
            .guru-shell-card, .guru-reveal, .guru-list-item, .guru-page-content, .guru-page-content > * { animation: none !important; transition: none !important; }
            .guru-shell-card:hover { transform: none; }
            .guru-brand-mark:hover { transform: none; }
        }
        @media (max-width: 1023px) {
            .guru-menu-toggle { display: inline-flex; }
            .guru-sidebar { transform: translateX(-100%); transition: transform 220ms ease; z-index: 50; }
            .guru-sidebar.is-open { transform: translateX(0); }
            .guru-sidebar-backdrop.is-open { display: block; }
            main.flex-1.ml-64 { margin-left: 0; }
            main.flex-1.ml-64 header > div, main.flex-1.ml-64 > div { padding-left: 20px !important; padding-right: 20px !important; }
        }
    </style>

    <style id="portal-polish">
        ::selection { background: #B3D9D4; color: #0B2624; }
        * { scrollbar-width: thin; scrollbar-color: #B3D9D4 transparent; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb { background: #B3D9D4; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #85BFB8; }
        .guru-sidebar { scrollbar-color: rgba(255,255,255,.25) transparent; }
        .guru-sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.25); }
        .guru-brand-mark svg { color: #F3D775 !important; }
        .guru-sidebar a svg { transition: transform 220ms ease; }
        .guru-sidebar a:hover svg { transform: scale(1.12); }
        .guru-sidebar li { animation: guruSideIn 520ms cubic-bezier(.2,.75,.25,1) backwards; }
        .guru-sidebar li:nth-child(1) { animation-delay: 80ms; } .guru-sidebar li:nth-child(2) { animation-delay: 140ms; }
        .guru-sidebar li:nth-child(3) { animation-delay: 200ms; } .guru-sidebar li:nth-child(4) { animation-delay: 260ms; }
        .guru-sidebar li:nth-child(5) { animation-delay: 320ms; } .guru-sidebar li:nth-child(6) { animation-delay: 380ms; }
        .guru-sidebar-backdrop { background: rgba(5, 47, 45, .5) !important; backdrop-filter: blur(2px); }
        .guru-header { background: rgba(255,255,255,.82) !important; -webkit-backdrop-filter: saturate(1.5) blur(14px); backdrop-filter: saturate(1.5) blur(14px); }
        .guru-header::after { content: ""; position: absolute; left: 0; right: 0; bottom: -1px; height: 1px; background: linear-gradient(90deg, transparent, rgba(232,191,82,.65), transparent); pointer-events: none; }
        .guru-header h1 { color: #0B2624; animation: portalSectionIn 600ms cubic-bezier(.2,.75,.25,1) backwards; }
        .guru-header p { animation: portalSectionIn 600ms 90ms cubic-bezier(.2,.75,.25,1) backwards; }
        .guru-header .text-gray-400 { color: #4A6665; }
        .guru-banner::before { content: ''; position: absolute; width: 210px; height: 210px; right: -30px; top: -95px; border: 1px solid rgba(232, 191, 82, .38); border-radius: 50%; pointer-events: none; animation: guruFloat 9s ease-in-out -3s infinite reverse; }
        .guru-banner::after { animation: guruFloat 12s ease-in-out infinite; }
        a.guru-shell-card { position: relative; overflow: hidden; }
        a.guru-shell-card:hover { transform: translateY(-3px); }
        a.guru-shell-card::after { content: ""; position: absolute; top: 0; left: -70%; width: 45%; height: 100%; background: linear-gradient(105deg, transparent, rgba(255,255,255,.65), transparent); transform: skewX(-18deg); transition: left 800ms ease; pointer-events: none; }
        a.guru-shell-card:hover::after { left: 130%; }
        .guru-page-content > div.mb-6.flex.items-start { animation: guruAlertIn 520ms cubic-bezier(.2,.75,.25,1) backwards; }
        @keyframes guruSideIn { from { opacity: 0; transform: translateX(-12px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes guruAlertIn { from { opacity: 0; transform: translateY(-10px) scale(.985); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @keyframes guruFloat { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-10px, 12px); } }
        @media (prefers-reduced-motion: reduce) {
            .guru-sidebar li, .guru-header h1, .guru-header p, .guru-banner::before, .guru-banner::after, .guru-page-content > div.mb-6.flex.items-start { animation: none !important; }
            .guru-sidebar a svg, a.guru-shell-card::after { transition: none !important; }
            a.guru-shell-card:hover { transform: none; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    <style id="guru-sidebar-responsive">
        @media (min-width:1024px) {
            #guru-sidebar {
                position:sticky!important; top:0!important; height:100vh!important; width:256px!important;
                flex:0 0 256px; align-self:flex-start; overflow-y:auto!important; overflow-x:hidden; z-index:50;
                transform:none!important;
            }
            #guru-sidebar .guru-sidebar-close { display:none!important; }
            main.flex-1.ml-64 { margin-left:0!important; position:relative; z-index:1; min-width:0; }
            main.flex-1.ml-64>.guru-header>div { padding-inline:28px; }
        }
        @media (max-width:1023px) {
            #guru-sidebar {
                position:fixed!important; inset:0 auto 0 0; width:18rem!important; max-width:85vw;
                height:100vh!important; overflow-x:hidden; overflow-y:auto; z-index:50;
                transform:translateX(-105%); transition:transform 220ms ease;
            }
            #guru-sidebar.is-open { transform:translateX(0); }
            #guru-sidebar>div:first-child { padding:20px 16px!important; }
            #guru-sidebar .guru-sidebar-close { display:inline-flex; flex:none; }
            #guru-sidebar ul { display:flex; flex-direction:column; gap:4px!important; }
            #guru-sidebar a,
            #guru-sidebar li form button {
                display:flex; width:100%; height:44px; align-items:center; justify-content:flex-start;
                gap:.75rem; padding:0 .75rem!important; border-radius:12px; text-align:left; white-space:nowrap;
            }
            #guru-sidebar a svg,
            #guru-sidebar li form button svg { display:block!important; visibility:visible!important; width:20px!important; height:20px!important; flex:none; }
            #guru-sidebar a.bg-green-700 { background:rgba(255,255,255,.1)!important; color:#fff!important; border-left-color:#D9B45A!important; box-shadow:none!important; }
            #guru-sidebar a.bg-green-700 svg { color:#fff!important; }
            main.flex-1.ml-64 { margin-left:0!important; min-width:0; }
            main.flex-1.ml-64 header>div,
            main.flex-1.ml-64>.guru-dashboard-bg { padding-left:20px!important; padding-right:20px!important; }
            .guru-sidebar-backdrop.is-open { position:fixed; inset:0; z-index:45; display:block; background:rgba(3,20,19,.62)!important; -webkit-backdrop-filter:blur(2px); backdrop-filter:blur(2px); }
        }
        #guru-sidebar ul { gap:4px; }
        #guru-sidebar a,
        #guru-sidebar li form button { border-left:3px solid transparent!important; }
        #guru-sidebar a.bg-green-700 { background:rgba(255,255,255,.1)!important; color:#fff!important; border-left-color:#D9B45A!important; box-shadow:none!important; }
        #guru-sidebar a.bg-green-700 svg { color:#fff!important; }
        #guru-sidebar .guru-sidebar-label { display:block; min-width:0; flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .guru-sidebar-backdrop { z-index:45; }
        .guru-header input[type="search"] { border-radius:9999px!important; }
        @media(max-width:400px){
            main.flex-1.ml-64 header>div { gap:6px!important; padding-left:12px!important; padding-right:12px!important; }
            main.flex-1.ml-64 header>div>div:first-child { min-width:0; }
            main.flex-1.ml-64 header form { width:7rem!important; flex:none; }
            main.flex-1.ml-64 header input[type="search"] { padding-right:7px!important; font-size:10px!important; }
        }
        @media (prefers-reduced-motion:reduce) { #guru-sidebar,.guru-sidebar-backdrop { transition:none!important; } }
    </style>
</head>
<body class="bg-[#F3F8F8]">
<div class="flex min-h-screen">

    {{-- ===== SIDEBAR GURU BK ===== --}}
    <aside id="guru-sidebar" class="guru-sidebar fixed inset-y-0 left-0 z-50 flex h-screen w-72 max-w-[85vw] flex-col overflow-y-auto bg-green-900 text-white" aria-hidden="true">
        <div class="min-h-0 flex-1 p-4">
            <div class="mb-7 flex items-center justify-between gap-3">
                <div class="guru-brand-mark w-10 h-10 rounded-xl flex items-center justify-center shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 class="truncate font-bold leading-tight">Layanan BK</h2>
                    <p class="text-[10px] text-green-300 tracking-widest">Panel Guru BK</p>
                </div>
                <button id="guru-sidebar-close" type="button" class="guru-sidebar-close inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 text-white hover:bg-white/10" aria-label="Tutup menu navigasi">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5" aria-hidden="true"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </div>

            <p class="guru-mobile-section mt-2 mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-green-300/80">Menu utama</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('guru.dashboard') }}"
                       class="flex h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium transition-colors {{ request()->routeIs('guru.dashboard') && !request('tab') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-800/60' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="guru-sidebar-label truncate">Dashboard</span>
                    </a>
                </li>
                <li>
                          <a href="{{ route('guru.perencanaan') }}"
                              class="flex h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium transition-colors {{ request()->routeIs('guru.perencanaan') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-800/60' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="guru-sidebar-label truncate">Perencanaan</span>
                    </a>
                </li>
                <li>
                          <a href="{{ route('guru.dashboard', ['tab' => 'jurnal']) }}"
                              class="flex h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium transition-colors {{ request('tab') === 'jurnal' ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-800/60' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m-7 5h8a2 2 0 002-2V7.414a1 1 0 00-.293-.707l-3.414-3.414A1 1 0 0013.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span class="guru-sidebar-label truncate">Jurnal layanan</span>
                    </a>
                </li>
                <li>
                          <a href="{{ route('guru.kasus.rekap') }}"
                              class="flex h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium transition-colors {{ request()->routeIs('guru.kasus.rekap') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-800/60' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M8 17V9m4 8V5m4 12v-6" />
                        </svg>
                        <span class="guru-sidebar-label truncate">Rekap statistik</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('guru.laporan-layanan') }}"
                       class="flex h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium transition-colors {{ request()->routeIs('guru.laporan-layanan') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-800/60' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z" />
                        </svg>
                        <span class="guru-sidebar-label truncate">Laporan</span>
                    </a>
                </li>
            </ul>

            <p class="guru-mobile-section guru-mobile-account mt-6 mb-2 border-t border-white/15 px-3 pt-4 text-[11px] font-semibold uppercase tracking-wider text-green-300/80">Akun</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('guru.profil') }}"
                       class="flex h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium transition-colors {{ request()->routeIs('guru.profil') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-800/60' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="guru-sidebar-label truncate">Profil saya</span>
                    </a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex h-11 w-full items-center gap-3 rounded-xl px-3 text-sm font-medium text-green-100 hover:bg-red-700/80 hover:text-white active:bg-red-800 transition-colors text-left">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span class="guru-sidebar-label truncate">Keluar</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <div class="mt-auto border-t border-green-800/60 p-4">
            <p class="text-xs text-teal-100/70 leading-relaxed">© {{ date('Y') }} Jurnal Layanan Responsif<br>Panel Guru BK</p>
        </div>
    </aside>

    <div id="guru-sidebar-backdrop" class="guru-sidebar-backdrop fixed inset-0 bg-slate-950/40 z-40" aria-hidden="true"></div>

    {{-- ===== MAIN ===== --}}
    <main class="flex-1 ml-64">
        <header class="guru-header bg-white/95 backdrop-blur shadow-sm sticky top-0 z-40 border-b">
            <div class="flex justify-between items-center px-8 py-4">
                <div class="flex items-center gap-3">
                    <button id="guru-sidebar-toggle" type="button" class="guru-menu-toggle items-center justify-center rounded-lg text-[#0B2624] hover:bg-[#E4F1EF]" aria-label="Buka menu navigasi" aria-controls="guru-sidebar" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75h16M4 12h16M4 17.25h16"/></svg>
                    </button>
                    <div>
                    <p class="text-[11px] font-semibold text-gray-400 tracking-wider">Dashboard <span class="px-1 text-gray-300">/</span> {{ request('tab') === 'jurnal' ? 'Jurnal' : trim($__env->yieldContent('page-title', 'Dashboard')) }}</p>
                    <h1 class="text-lg font-extrabold text-gray-800">{{ request('tab') === 'jurnal' ? 'Jurnal' : trim($__env->yieldContent('page-title', 'Dashboard')) }}</h1>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @if(request()->routeIs('guru.dashboard') && request('tab') === 'jurnal')
                        <form action="{{ route('guru.dashboard') }}" method="GET" class="relative block w-44 sm:w-64">
                            <input type="hidden" name="tab" value="jurnal"><input type="hidden" name="status_jurnal" value="{{ request('status_jurnal', 'belum') }}">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#6b8882]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                            <input type="search" name="q" value="{{ request('q') }}" aria-label="Cari siswa, kelas, atau layanan" placeholder="Cari siswa atau layanan..." class="h-10 w-full rounded-full border border-[#dce7e5] bg-[#f5f8f7] pl-9 pr-4 text-xs outline-none transition focus:border-[#0B3D38] focus:bg-white">
                        </form>
                    @endif
                    <a href="{{ route('guru.profil') }}" class="block rounded-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-700" aria-label="Buka profil Guru BK" title="Profil">
                        <div class="guru-avatar w-10 h-10 shrink-0 overflow-hidden text-white rounded-full flex items-center justify-center font-bold shadow-inner">
                            @if(session('foto_profil'))
                                <img src="{{ asset('storage/' . session('foto_profil')) }}" alt="" class="w-full h-full object-cover">
                            @else
                                {{ collect(explode(' ', trim(session('name', 'G'))))->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('') }}
                            @endif
                        </div>
                    </a>
                </div>
            </div>
        </header>

        <div class="guru-dashboard-bg guru-page-content p-8">
            @if(session('success'))
                <div role="status" aria-live="polite" class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-green-50 text-green-800 border-l-4 border-green-500 text-sm font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-red-50 text-red-700 border-l-4 border-red-500 text-sm font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script>
    (() => {
        const toggle = document.getElementById('guru-sidebar-toggle');
        const sidebar = document.getElementById('guru-sidebar');
        const backdrop = document.getElementById('guru-sidebar-backdrop');
        const closeButton = document.getElementById('guru-sidebar-close');
        const setOpen = (open) => {
            sidebar?.classList.toggle('is-open', open);
            backdrop?.classList.toggle('is-open', open);
            toggle?.setAttribute('aria-expanded', String(open));
            sidebar?.setAttribute('aria-hidden', String(!open && window.innerWidth < 1024));
            backdrop?.setAttribute('aria-hidden', String(!open));
            document.body.classList.toggle('overflow-hidden', open && window.innerWidth < 1024);
        };
        toggle?.addEventListener('click', () => setOpen(!sidebar?.classList.contains('is-open')));
        closeButton?.addEventListener('click', () => setOpen(false));
        backdrop?.addEventListener('click', () => setOpen(false));
        sidebar?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
            if (window.innerWidth < 1024) setOpen(false);
        }));
        sidebar?.querySelector('form')?.addEventListener('submit', () => setOpen(false));
        setOpen(false);
        window.addEventListener('resize', () => { if (window.innerWidth >= 1024) setOpen(false); });
    })();
    document.querySelectorAll('.guru-dashboard-bg [role="status"]').forEach((message) => {
        window.setTimeout(() => {
            message.style.transition = 'opacity 250ms ease, transform 250ms ease';
            message.style.opacity = '0';
            message.style.transform = 'translateY(-4px)';
            window.setTimeout(() => message.remove(), 260);
        }, 4000);
    });
</script>

@yield('scripts')
</body>
</html>
