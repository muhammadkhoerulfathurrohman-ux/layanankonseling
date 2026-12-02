<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin - Jurnal Layanan Responsif')</title>
    <meta name="theme-color" content="#0F5C59">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        /* Palet sama dengan landing & login: teal/emerald/slate/gray/yellow dipetakan ke teal gelap + emas */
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
        :root {
            --teal-700: #16827D;
            --teal-900: #0F5C59;
            --surface: #F3F8F8;
            --border: #D3E0DF;
            --navy: #0B2F2D;
            --text-muted: #4A6665;
            --shadow-soft: 0 10px 30px rgba(15, 92, 89, 0.07);
            --shadow-hover: 0 18px 38px rgba(15, 92, 89, 0.12);
        }
        body { font-family: 'Manrope', sans-serif; color: var(--navy); background: var(--surface); }
        .admin-sidebar { background: radial-gradient(120% 55% at 0% 0%, rgba(22,130,125,.55), transparent 60%), linear-gradient(180deg, #073836 0%, #0B4744 50%, #0F5C59 100%) !important; border-right: 1px solid rgba(255,255,255,0.08); }
        .admin-sidebar a { transition: transform 180ms ease, background-color 180ms ease, color 180ms ease; }
        .admin-sidebar a:hover { transform: translateX(2px); }
        .admin-sidebar a[aria-current="page"] { background: linear-gradient(90deg, #16827D, #12706B) !important; box-shadow: inset 3px 0 0 #E8BF52, 0 8px 20px rgba(0,0,0,0.14); }
        .admin-sidebar-backdrop { background: rgba(5, 47, 45, 0.5); backdrop-filter: blur(2px); }
        :focus-visible { outline: 3px solid #D99A2B; outline-offset: 3px; }
        .admin-menu-toggle { display: none; }
        .admin-sidebar-backdrop { display: none; }
        .admin-content { background-image: radial-gradient(60% 40% at 100% 0%, rgba(22, 130, 125, 0.09), transparent 70%), radial-gradient(45% 35% at 0% 100%, rgba(232, 191, 82, 0.09), transparent 70%), linear-gradient(rgba(22, 130, 125, 0.035) 1px, transparent 1px), linear-gradient(90deg, rgba(22, 130, 125, 0.035) 1px, transparent 1px); background-size: 100% 100%, 100% 100%, 32px 32px, 32px 32px; }
        .admin-content .rounded-2xl, .admin-content .rounded-xl { border-color: var(--border) !important; box-shadow: var(--shadow-soft); transition: transform 220ms ease, box-shadow 220ms ease, border-color 220ms ease; }
        .admin-content .rounded-2xl:hover, .admin-content .rounded-xl:hover { box-shadow: var(--shadow-hover); border-color: rgba(22, 130, 125, .32) !important; }
        .admin-content table thead { letter-spacing: .01em; }
        .admin-content table thead th { font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; }
        .admin-content table tbody tr { transition: background-color 180ms ease; }
        .admin-content table tbody tr:hover { background-color: #f3f8f6; }
        .admin-content input, .admin-content select, .admin-content textarea { border-radius: 12px; }
        .admin-content button[type="submit"], .admin-content a[href] { transition: transform 180ms ease, box-shadow 180ms ease, background-color 180ms ease; }
        .admin-content button[type="submit"]:hover, .admin-content a[href]:not(.admin-sidebar a):hover { box-shadow: 0 8px 18px rgba(15, 92, 89, 0.12); }
        .admin-header-inner { box-shadow: 0 5px 18px rgba(15, 92, 89, 0.04); }
        .admin-content { animation: portalPageIn 680ms cubic-bezier(.2,.75,.25,1) both; }
        .admin-content > * { animation: portalSectionIn 560ms cubic-bezier(.2,.75,.25,1) both; }
        .admin-content > *:nth-child(2) { animation-delay: 80ms; }
        .admin-content > *:nth-child(3) { animation-delay: 150ms; }
        .admin-content > *:nth-child(4) { animation-delay: 220ms; }
        .admin-sidebar > div:first-child > div:first-child svg { transition: transform 240ms ease; }
        .admin-sidebar > div:first-child > div:first-child:hover svg { transform: rotate(-8deg) scale(1.08); }
        button, a { -webkit-tap-highlight-color: transparent; }
        button:active, a.inline-flex:active { transform: translateY(1px) scale(0.985); }
        @keyframes portalPageIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes portalSectionIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
        @media (max-width: 919px) {
            .admin-sidebar { transform: translateX(-100%); transition: transform 180ms ease; z-index: 50; }
            .admin-sidebar.is-open { transform: translateX(0); }
            .admin-sidebar-backdrop.is-open { display: block; }
            .admin-main { margin-left: 0; }
            .admin-header-inner, .admin-content { padding-left: 1rem; padding-right: 1rem; }
            .admin-menu-toggle { display: inline-flex; }
            .admin-content { padding-top: 1.5rem; padding-bottom: 1.5rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            .admin-sidebar a, .admin-content .rounded-2xl, .admin-content .rounded-xl, .admin-content, .admin-content > * { transition: none !important; animation: none !important; }
            .admin-sidebar a:hover, .admin-content .rounded-2xl:hover, .admin-content .rounded-xl:hover { transform: none; }
            .admin-sidebar > div:first-child > div:first-child:hover svg { transform: none; }
        }
    </style>

    <style id="portal-polish">
        ::selection { background: #B3D9D4; color: #0B2624; }
        * { scrollbar-width: thin; scrollbar-color: #B3D9D4 transparent; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb { background: #B3D9D4; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #85BFB8; }
        .admin-sidebar { scrollbar-color: rgba(255,255,255,.25) transparent; }
        .admin-sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.25); }
        .admin-sidebar > div:first-child > div:first-child > div:first-child { border-color: rgba(232,191,82,.45); box-shadow: 0 0 0 4px rgba(232,191,82,.08); }
        .admin-sidebar a:not([aria-current="page"]):hover { background: rgba(255,255,255,.09); }
        .admin-sidebar a svg { transition: transform 220ms ease; }
        .admin-sidebar a:hover svg { transform: scale(1.12); }
        .admin-sidebar li { animation: portalSideIn 520ms cubic-bezier(.2,.75,.25,1) backwards; }
        .admin-sidebar li:nth-child(1) { animation-delay: 80ms; } .admin-sidebar li:nth-child(2) { animation-delay: 140ms; }
        .admin-sidebar li:nth-child(3) { animation-delay: 200ms; } .admin-sidebar li:nth-child(4) { animation-delay: 260ms; }
        .admin-sidebar li:nth-child(5) { animation-delay: 320ms; } .admin-sidebar li:nth-child(6) { animation-delay: 380ms; }
        .admin-sidebar li:nth-child(7) { animation-delay: 440ms; }
        .admin-header { background: rgba(255,255,255,.82) !important; -webkit-backdrop-filter: saturate(1.5) blur(14px); backdrop-filter: saturate(1.5) blur(14px); }
        .admin-header::after { content: ""; position: absolute; left: 0; right: 0; bottom: -1px; height: 1px; background: linear-gradient(90deg, transparent, rgba(232,191,82,.65), transparent); pointer-events: none; }
        .admin-header h1 { animation: portalSectionIn 600ms cubic-bezier(.2,.75,.25,1) backwards; }
        .admin-header p { animation: portalSectionIn 600ms 90ms cubic-bezier(.2,.75,.25,1) backwards; }
        .admin-header-inner .rounded-full { background: linear-gradient(135deg, #0F5C59, #16827D) !important; box-shadow: 0 0 0 3px #E4F1EF; }
        .admin-content > div.mb-6.flex.items-start { animation: portalAlertIn 520ms cubic-bezier(.2,.75,.25,1) backwards; }
        @keyframes portalSideIn { from { opacity: 0; transform: translateX(-12px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes portalAlertIn { from { opacity: 0; transform: translateY(-10px) scale(.985); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @media (prefers-reduced-motion: reduce) {
            .admin-sidebar li, .admin-header h1, .admin-header p, .admin-content > div.mb-6.flex.items-start { animation: none !important; }
            .admin-sidebar a svg { transition: none !important; }
        }
    </style>

    <style id="portal-refine">
        /* Satu urutan masuk saja: konten yang punya animasi sendiri (mis. dashboard) tidak dianimasikan dua kali */
        .admin-content > .admin-dashboard { animation: none; }

        /* Sidebar: penanda menu aktif meluncur masuk, label bagian lebih tenang */
        .admin-sidebar nav > p { letter-spacing: .02em; color: #85BFB8; }
        .admin-sidebar a[aria-current="page"] { animation: portalActiveIn 420ms cubic-bezier(.2,.75,.25,1) both; }
        .admin-sidebar a:not([aria-current="page"]):hover { box-shadow: inset 2px 0 0 rgba(232,191,82,.55); }
        .admin-sidebar > div:first-child > div:first-child > div:first-child { transition: box-shadow 300ms ease; }
        .admin-sidebar > div:first-child > div:first-child:hover > div:first-child { box-shadow: 0 0 0 6px rgba(232,191,82,.14); }

        /* Header: chip pengguna */
        .admin-user-chip { transition: border-color 220ms ease, box-shadow 220ms ease; }
        .admin-user-chip:hover { border-color: #B3D9D4 !important; box-shadow: 0 8px 20px -10px rgba(15,92,89,.35); }

        @keyframes portalActiveIn { from { opacity: .6; transform: translateX(-6px); } to { opacity: 1; transform: translateX(0); } }
        @media (prefers-reduced-motion: reduce) {
            .admin-sidebar a[aria-current="page"] { animation: none !important; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
</head>
<body class="bg-[#F3F8F8]">
<div class="flex min-h-screen">

    <!-- ===== SIDEBAR ADMIN ===== -->
    <aside id="admin-sidebar" class="admin-sidebar w-64 bg-teal-900 text-white fixed h-full overflow-y-auto">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-white/10 border border-white/15 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286Z"/></svg>
                </div>
                <div>
                    <h2 class="font-bold leading-tight">Layanan BK</h2>
                    <p class="text-[11px] text-teal-300">Panel admin</p>
                </div>
            </div>

            <nav aria-label="Menu utama">
                <p class="text-xs font-medium text-teal-400 mb-2 px-4">Menu utama</p>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50 {{ request()->routeIs('admin.dashboard') ? 'bg-[#0F5C59] text-white font-semibold' : 'text-teal-100/80 hover:bg-white/5 hover:text-white' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/></svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.siswa.index') }}" @if(request()->routeIs('admin.siswa.*')) aria-current="page" @endif
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50 {{ request()->routeIs('admin.siswa.*') ? 'bg-[#0F5C59] text-white font-semibold' : 'text-teal-100/80 hover:bg-white/5 hover:text-white' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                            <span>Data Siswa</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.gurubk.index') }}" @if(request()->routeIs('admin.gurubk.*')) aria-current="page" @endif
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50 {{ request()->routeIs('admin.gurubk.*') ? 'bg-[#0F5C59] text-white font-semibold' : 'text-teal-100/80 hover:bg-white/5 hover:text-white' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347M4.26 10.147a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814M4.26 10.147A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443"/></svg>
                            <span>Data Guru BK</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.kelas.index') }}" @if(request()->routeIs('admin.kelas.*')) aria-current="page" @endif
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50 {{ request()->routeIs('admin.kelas.*') ? 'bg-[#0F5C59] text-white font-semibold' : 'text-teal-100/80 hover:bg-white/5 hover:text-white' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                            <span>Data Kelas</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.jurusan.index') }}" @if(request()->routeIs('admin.jurusan.*')) aria-current="page" @endif
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50 {{ request()->routeIs('admin.jurusan.*') ? 'bg-[#0F5C59] text-white font-semibold' : 'text-teal-100/80 hover:bg-white/5 hover:text-white' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h16v16H4zM8 8h8M8 12h8M8 16h5"/></svg>
                            <span>Data Jurusan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.guru-bk-kelas.index') }}" @if(request()->routeIs('admin.guru-bk-kelas.*')) aria-current="page" @endif
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50 {{ request()->routeIs('admin.guru-bk-kelas.*') ? 'bg-[#0F5C59] text-white font-semibold' : 'text-teal-100/80 hover:bg-white/5 hover:text-white' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"/></svg>
                            <span>Pembagian Guru BK</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.tahun-ajaran.index') }}" @if(request()->routeIs('admin.tahun-ajaran.*')) aria-current="page" @endif
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50 {{ request()->routeIs('admin.tahun-ajaran.*') ? 'bg-[#0F5C59] text-white font-semibold' : 'text-teal-100/80 hover:bg-white/5 hover:text-white' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                            <span>Tahun Ajaran</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.akun.index') }}" @if(request()->routeIs('admin.akun.*')) aria-current="page" @endif
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50 {{ request()->routeIs('admin.akun.*') ? 'bg-[#0F5C59] text-white font-semibold' : 'text-teal-100/80 hover:bg-white/5 hover:text-white' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z"/></svg>
                            <span>Akun Terdaftar</span>
                        </a>
                    </li>
                </ul>

                <p class="text-xs font-medium text-teal-400 mb-2 mt-6 px-4">Akun</p>
                <ul class="space-y-2">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm text-teal-100/80 hover:bg-red-700/80 hover:text-white active:bg-red-800 text-left transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15"/></svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- ===== MAIN ===== -->
    <div id="admin-sidebar-backdrop" class="admin-sidebar-backdrop fixed inset-0 bg-slate-950/40 z-40" aria-hidden="true"></div>
    <main class="admin-main flex-1 ml-64">

        <!-- HEADER -->
        <header class="admin-header sticky top-0 z-40 border-b border-[#DCE8E8] bg-white">
            <div class="admin-header-inner flex items-center justify-between px-8 py-4">
                <div class="flex min-w-0 items-center gap-3">
                    <button id="admin-sidebar-toggle" type="button" class="admin-menu-toggle items-center justify-center rounded-lg text-[#0B2624] hover:bg-[#E8F2F2]" aria-label="Buka menu navigasi" aria-controls="admin-sidebar" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75h16M4 12h16M4 17.25h16"/></svg>
                    </button>
                    <div class="min-w-0">
                        <p class="truncate text-xs font-semibold" style="color:#4A6665;">Administrasi <span aria-hidden="true">/</span> <span style="color:#16827D;">@yield('page-title', 'Dashboard')</span></p>
                        <h1 class="truncate text-2xl font-extrabold tracking-tight leading-tight" style="color:#0B2624;">@yield('page-title', 'Dashboard')</h1>
                        <p class="truncate text-sm" style="color:#4A6665;">@yield('page-description', 'Ringkasan layanan bimbingan konseling')</p>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <div class="admin-user-chip flex items-center gap-3 rounded-lg border bg-white px-3 py-2" style="border-color:#DCE8E8;">
                        <div class="text-right leading-tight">
                            <p class="text-sm font-semibold" style="color:#0B2624;">{{ session('name', 'admin') }}</p>
                            <p class="text-xs" style="color:#4A6665;">Administrator</p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-full text-sm font-semibold text-white" style="background:#16827D;">{{ strtoupper(substr(session('name', 'A'), 0, 1)) }}</div>
                    </div>
                </div>
            </div>
        </header>

        <div class="admin-content p-8">
            @if(session('success'))
                <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 text-sm font-medium">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 flex-shrink-0 mt-0.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-red-50 text-red-800 border border-red-200 text-sm font-medium">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 flex-shrink-0 mt-0.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 text-sm font-medium">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 flex-shrink-0 mt-0.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
<script>
    (() => {
        const toggle = document.getElementById('admin-sidebar-toggle');
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('admin-sidebar-backdrop');
        const setOpen = (open) => {
            sidebar.classList.toggle('is-open', open);
            backdrop.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', String(open));
        };
        toggle?.addEventListener('click', () => setOpen(!sidebar.classList.contains('is-open')));
        backdrop?.addEventListener('click', () => setOpen(false));
        window.addEventListener('resize', () => { if (window.innerWidth >= 920) setOpen(false); });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && sidebar.classList.contains('is-open')) { setOpen(false); toggle?.focus(); }
        });
    })();
</script>
</body>
</html>
