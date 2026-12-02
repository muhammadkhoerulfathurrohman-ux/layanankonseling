<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Siswa') - Jurnal Layanan Responsif</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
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
        aside a.bg-green-700 { background: var(--teal) !important; }
        aside a { transition: transform 180ms ease, background-color 180ms ease, color 180ms ease; }
        aside a:hover { background: rgba(22, 130, 125, 0.28) !important; transform: translateX(2px); }
        aside a.bg-green-700 { box-shadow: inset 3px 0 0 #E8BF52, 0 8px 20px rgba(0,0,0,0.08); }
        .bg-green-900, .bg-green-950 { background-color: var(--teal-deep) !important; }
        .bg-green-800, .bg-green-700 { background-color: var(--teal) !important; }
        .text-green-900, .text-green-950 { color: var(--teal-deep) !important; }
        .text-green-800, .text-green-700, .text-green-600 { color: var(--teal) !important; }
        .border-green-600, .border-green-700 { border-color: var(--teal) !important; }
        .border-green-800 { border-color: var(--teal-deep) !important; }
        .focus\:border-green-600:focus, .focus\:border-green-500:focus { border-color: var(--teal) !important; }
        .focus\:ring-green-100:focus, .focus\:ring-green-600:focus { --tw-ring-color: #D8EEEE !important; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: rgba(15,92,89,0.35); border-radius: 999px; }
        :focus-visible { outline: 3px solid #16827D; outline-offset: 3px; }
        .siswa-content { background-image: linear-gradient(rgba(22, 130, 125, 0.035) 1px, transparent 1px), linear-gradient(90deg, rgba(22, 130, 125, 0.035) 1px, transparent 1px); background-size: 32px 32px; }
        .siswa-content .rounded-2xl, .siswa-content .rounded-xl { transition: transform 220ms ease, box-shadow 220ms ease, border-color 220ms ease; }
        .siswa-content .rounded-2xl:hover, .siswa-content .rounded-xl:hover { transform: translateY(-2px); box-shadow: 0 16px 32px rgba(15, 92, 89, 0.09); }
        .siswa-header { border-color: var(--border) !important; box-shadow: 0 5px 18px rgba(15, 92, 89, 0.04); }
        .siswa-content { animation: portalPageIn 680ms cubic-bezier(.2,.75,.25,1) both; }
        .siswa-content > * { animation: portalSectionIn 560ms cubic-bezier(.2,.75,.25,1) both; }
        .siswa-content > *:nth-child(2) { animation-delay: 80ms; }
        .siswa-content > *:nth-child(3) { animation-delay: 150ms; }
        .siswa-content > *:nth-child(4) { animation-delay: 220ms; }
        .siswa-content .w-16.shrink-0, .siswa-content .w-12.h-12 { transition: transform 240ms ease, box-shadow 240ms ease; }
        .siswa-content .w-16.shrink-0:hover, .siswa-content .w-12.h-12:hover { transform: translateY(-3px) rotate(-2deg); box-shadow: 0 10px 20px rgba(15, 92, 89, 0.18); }
        .siswa-content table thead th { font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; }
        .siswa-content table tbody tr { transition: background-color 180ms ease; }
        .siswa-content table tbody tr:hover { background-color: rgba(22, 130, 125, 0.045); }
        .siswa-content input, .siswa-content select, .siswa-content textarea { border-radius: 12px; }
        .siswa-content button, .siswa-content a.inline-flex { transition: transform 180ms ease, box-shadow 180ms ease, background-color 180ms ease; }
        .siswa-content button:hover, .siswa-content a.inline-flex:hover { box-shadow: 0 8px 18px rgba(15, 92, 89, 0.12); }
        .siswa-content table { border-collapse: separate; border-spacing: 0; }
        .siswa-menu-toggle, .siswa-sidebar-backdrop { display: none; }
        button, a { -webkit-tap-highlight-color: transparent; }
        button:active, a.inline-flex:active { transform: translateY(1px) scale(0.985); }
        @keyframes portalPageIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes portalSectionIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
        @media (max-width: 919px) {
            .siswa-menu-toggle { display: inline-flex; }
            .siswa-sidebar { transform: translateX(-100%); transition: transform 220ms ease; z-index: 50; }
            .siswa-sidebar.is-open { transform: translateX(0); }
            .siswa-sidebar-backdrop.is-open { display: block; }
            main.flex-1.ml-64 { margin-left: 0; }
            main.flex-1.ml-64 header > div, main.flex-1.ml-64 > div { padding-left: 20px !important; padding-right: 20px !important; }
        }
        @media (prefers-reduced-motion: reduce) {
            aside a, .siswa-content .rounded-2xl, .siswa-content .rounded-xl, .siswa-content, .siswa-content > * { transition: none !important; animation: none !important; }
            aside a:hover, .siswa-content .rounded-2xl:hover, .siswa-content .rounded-xl:hover { transform: none; }
            .siswa-content .w-16.shrink-0:hover, .siswa-content .w-12.h-12:hover { transform: none; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
</head>
<body class="bg-[#F3F8F8]">
<div class="flex min-h-screen">

    {{-- ===== SIDEBAR SISWA ===== --}}
    <aside id="siswa-sidebar" class="siswa-sidebar w-64 bg-green-900 text-white fixed h-full overflow-y-auto flex flex-col">
        <div class="p-6 flex-1">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-yellow-400 rounded-xl flex items-center justify-center shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.42A12.083 12.083 0 0112 21c-2.72 0-5.24-.9-7.16-2.42A12.083 12.083 0 0112 14z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold leading-tight">Layanan BK</h2>
                    <p class="text-[10px] text-green-300 tracking-widest">PORTAL SISWA</p>
                </div>
            </div>

            <p class="text-[11px] font-semibold text-green-400/80 uppercase tracking-wider mb-3">Menu Utama</p>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('siswa.dashboard') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('siswa.dashboard') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-800/60' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('siswa.jadwal') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('siswa.jadwal') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-800/60' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2Z" />
                        </svg>
                        <span>Jadwal Layanan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('siswa.riwayat') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('siswa.riwayat') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-800/60' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 014-4h4m0 0l-3-3m3 3l-3 3M4 6h16M4 12h4m-4 6h10" />
                        </svg>
                        <span>Riwayat Layanan</span>
                    </a>
                </li>
            </ul>

            <p class="text-[11px] font-semibold text-green-400/80 uppercase tracking-wider mb-3 mt-7">Akun</p>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('siswa.profil') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('siswa.profil') ? 'bg-green-700 text-white' : 'text-green-100 hover:bg-green-800/60' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Profil</span>
                    </a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-green-100 hover:bg-red-700/80 hover:text-white active:bg-red-800 transition-colors text-left">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <div class="p-6 border-t border-green-800/60">
            <p class="text-[10px] text-green-400/70 leading-relaxed">© {{ date('Y') }} Jurnal Layanan Responsif<br>Portal Siswa</p>
        </div>
    </aside>

    <div id="siswa-sidebar-backdrop" class="siswa-sidebar-backdrop fixed inset-0 bg-slate-950/40 z-40" aria-hidden="true"></div>

    {{-- ===== MAIN ===== --}}
    <main class="flex-1 ml-64">
        <header class="siswa-header bg-white/90 backdrop-blur shadow-sm sticky top-0 z-40 border-b border-gray-100">
            <div class="flex justify-between items-center px-8 py-4">
                <div class="flex items-center gap-3">
                    <button id="siswa-sidebar-toggle" type="button" class="siswa-menu-toggle items-center justify-center rounded-lg text-[#16324F] hover:bg-[#E8F2F2]" aria-label="Buka menu navigasi" aria-controls="siswa-sidebar" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75h16M4 12h16M4 17.25h16"/></svg>
                    </button>
                    <div>
                    <p class="text-[11px] font-semibold text-gray-400 tracking-wider">SISWA</p>
                    <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="font-semibold text-gray-800 text-sm leading-tight">{{ $siswaHeader?->nama ?? session('name') }}</p>
                        <p class="text-xs text-gray-400">Siswa</p>
                    </div>
                    <a href="{{ route('siswa.profil') }}" class="block rounded-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-700" aria-label="Buka profil siswa" title="Profil">
                        <div class="w-10 h-10 shrink-0 overflow-hidden bg-gradient-to-br from-green-600 to-green-800 text-white rounded-full flex items-center justify-center font-bold shadow-inner">
                            @if($siswaHeader?->foto_profil)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siswaHeader->foto_profil) }}" alt="" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($siswaHeader?->nama ?? session('name', 'S'), 0, 1)) }}
                            @endif
                        </div>
                    </a>
                </div>
            </div>
        </header>

        <div class="siswa-content p-8">
            @if(session('success'))
                <div role="status" aria-live="polite" class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-green-50 text-green-800 border-l-4 border-green-500 text-sm font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('info'))
                <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-blue-50 text-blue-800 border-l-4 border-blue-500 text-sm font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('info') }}</span>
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
        const toggle = document.getElementById('siswa-sidebar-toggle');
        const sidebar = document.getElementById('siswa-sidebar');
        const backdrop = document.getElementById('siswa-sidebar-backdrop');
        const setOpen = (open) => {
            sidebar?.classList.toggle('is-open', open);
            backdrop?.classList.toggle('is-open', open);
            toggle?.setAttribute('aria-expanded', String(open));
        };
        toggle?.addEventListener('click', () => setOpen(!sidebar?.classList.contains('is-open')));
        backdrop?.addEventListener('click', () => setOpen(false));
        window.addEventListener('resize', () => { if (window.innerWidth >= 920) setOpen(false); });
    })();
</script>

@yield('scripts')
</body>
</html>
