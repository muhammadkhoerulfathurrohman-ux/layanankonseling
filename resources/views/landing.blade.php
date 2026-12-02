<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Layanan Responsif - SMK Negeri 11 Bandung</title>

    <meta name="description" content="Sistem informasi layanan Bimbingan dan Konseling terpadu SMK Negeri 11 Bandung.">
    <meta name="author" content="SMK Negeri 11 Bandung">
    <meta property="og:title" content="Jurnal Layanan Responsif — SMK Negeri 11 Bandung">
    <meta property="og:description" content="Sistem layanan Bimbingan & Konseling terpadu untuk siswa, Guru BK, dan admin.">
    <meta name="theme-color" content="#0F5C59">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:url" content="{{ url('/') }}">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect x='4' y='4' width='92' height='92' rx='20' fill='%2314532d'/%3E%3Crect x='4' y='4' width='92' height='92' rx='20' fill='none' stroke='%23facc15' stroke-width='4'/%3E%3Ctext x='50' y='63' font-family='Arial' font-size='34' font-weight='800' fill='white' text-anchor='middle'%3EBK%3C/text%3E%3C/svg%3E">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        /* Palet tunggal: seluruh green/gray/yellow dipetakan ke teal gelap + emas */
        tailwind.config = {
            theme: { extend: { colors: {
                green: { 50:'#EEF7F6', 100:'#D8ECE9', 200:'#B3D9D4', 300:'#85BFB8', 400:'#4E9E96', 500:'#16827D', 600:'#12706B', 700:'#0F5C59', 800:'#0B4744', 900:'#073836', 950:'#052F2D' },
                gray:  { 50:'#F4F8F8', 100:'#E8F0EF', 200:'#D3E0DF', 300:'#B5C8C7', 400:'#8AA3A2', 500:'#62807F', 600:'#4A6665', 700:'#364F4E', 800:'#1F3534', 900:'#0B2624', 950:'#061A19' },
                yellow:{ 100:'#FBF1CF', 200:'#F6E3A0', 300:'#F3D775', 400:'#E8BF52', 500:'#D99A2B', 600:'#B87F1E' }
            } } }
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    <style>
        :root { --landing-green: #0F5C59; --landing-lime: #70BDB6; --landing-ink: #0B2F2D; }
        body { font-family: 'Manrope', sans-serif; color: var(--landing-ink); overflow-x: hidden; }
        #beranda h1, #tentang h2, #layanan h2, #informasi h2, #informasi h3 { font-family: 'Bricolage Grotesque', 'Manrope', sans-serif; }
        html { scroll-behavior: smooth; }
        body::before { content: ''; position: fixed; inset: 0; pointer-events: none; z-index: 60; opacity: .035; background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 180 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.45'/%3E%3C/svg%3E"); mix-blend-mode: multiply; }
        .landing-progress { position: fixed; inset: 0 auto auto 0; height: 3px; width: 0; z-index: 100; background: linear-gradient(90deg, #0F5C59, #70BDB6, #D99A2B); box-shadow: 0 0 14px rgba(22,130,125,.4); transition: width 80ms linear; }
        .landing-spotlight { position: fixed; width: 420px; height: 420px; left: 0; top: 0; pointer-events: none; z-index: 1; border-radius: 50%; background: radial-gradient(circle, rgba(22,130,125,.11), transparent 68%); transform: translate(-50%,-50%); opacity: 0; transition: opacity 300ms ease; }
        .landing-spotlight.is-active { opacity: 1; }
        .landing-nav { transition: background-color 260ms ease, box-shadow 260ms ease; }
        .landing-nav.is-scrolled { background-color: rgba(255,255,255,.96); box-shadow: 0 10px 30px rgba(15,92,89,.10); }
        .landing-nav a:not(.landing-login) { position: relative; }
        .landing-nav a:not(.landing-login)::after { content: ''; position: absolute; left: 0; right: 0; bottom: -7px; height: 2px; border-radius: 2px; background: #16827D; transform: scaleX(0); transform-origin: center; transition: transform 220ms ease; }
        .landing-nav a:not(.landing-login):hover::after { transform: scaleX(1); }
        .landing-nav-link.is-active { color: #16827D !important; }
        .landing-nav-link.is-active::after { transform: scaleX(1); }
        .landing-login, .landing-cta { transition: transform 220ms ease, box-shadow 220ms ease, background-color 220ms ease; }
        .landing-login:hover, .landing-cta:hover { transform: translateY(-2px); box-shadow: 0 14px 26px rgba(15,92,89,.18); }
        .landing-hero-content > * { opacity: 0; transform: translateY(22px); animation: landingHeroIn 800ms cubic-bezier(.2,.8,.25,1) forwards; }
        .landing-hero-content > *:nth-child(1) { animation-delay: 120ms; }
        .landing-hero-content > *:nth-child(2) { animation-delay: 220ms; }
        .landing-hero-content > *:nth-child(3) { animation-delay: 300ms; }
        .landing-hero-content > *:nth-child(4) { animation-delay: 390ms; }
        .landing-hero-content > *:nth-child(5) { animation-delay: 480ms; }
        .landing-hero-visual { opacity: 0; animation: heroImageIn 1200ms 200ms cubic-bezier(.2,.75,.25,1) forwards; }
        .landing-orbit { animation: orbitFloat 8s ease-in-out infinite; transform-origin: center; }
        .landing-orbit-delayed { animation-delay: -3s; }
        .landing-reveal { opacity: 0; transform: translateY(30px); transition: opacity 760ms cubic-bezier(.2,.75,.25,1), transform 760ms cubic-bezier(.2,.75,.25,1); }
        .landing-reveal.is-visible { opacity: 1; transform: none; }
        .landing-stagger { opacity: 0; transform: translateY(18px) scale(.98); transition: opacity 620ms cubic-bezier(.2,.75,.25,1), transform 620ms cubic-bezier(.2,.75,.25,1), box-shadow 240ms ease; }
        .landing-stagger.is-visible { opacity: 1; transform: none; }
        .landing-stagger:nth-child(2) { transition-delay: 80ms; }
        .landing-stagger:nth-child(3) { transition-delay: 160ms; }
        .landing-stagger:nth-child(4) { transition-delay: 240ms; }
        .landing-stagger:nth-child(5) { transition-delay: 320ms; }
        .landing-stagger:nth-child(6) { transition-delay: 400ms; }
        .landing-card { transition: transform 260ms cubic-bezier(.2,.75,.25,1), box-shadow 260ms ease, border-color 260ms ease; }
        .landing-card:hover { transform: translateY(-4px); box-shadow: 0 18px 34px rgba(15,92,89,.12); border-color: rgba(22,130,125,.24); }
        .landing-icon { transition: transform 260ms ease; }
        .landing-card:hover .landing-icon { transform: rotate(-6deg) scale(1.08); }
        .landing-tilt { transform-style: preserve-3d; will-change: transform; }
        .landing-tilt::after { content: ''; position: absolute; inset: 0; border-radius: inherit; pointer-events: none; opacity: 0; background: linear-gradient(120deg, rgba(255,255,255,.22), transparent 38%); transition: opacity 240ms ease; }
        .landing-tilt:hover::after { opacity: 1; }
        .landing-hero-line { transform-origin: left; animation: heroLineIn 900ms 520ms cubic-bezier(.2,.75,.25,1) both; }
        .landing-float-card { animation: cardFloat 6s ease-in-out infinite; }
        .landing-about-ringwrap { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; pointer-events: none; }
        .landing-about-ring { animation: ringDrift 18s linear infinite; transform-origin: center; }
        .landing-about-shield { animation: shieldBreathe 5s ease-in-out infinite; transform-origin: center; }
        .landing-about-card { animation: aboutCardFloat 8s ease-in-out infinite; will-change: transform; }
        .landing-about-card:hover { animation-play-state: paused; }
        @keyframes landingHeroIn { to { opacity: 1; transform: none; } }
        @keyframes heroImageIn { to { opacity: 1; transform: none; } }
        @keyframes orbitFloat { 0%, 100% { transform: translateY(0) rotate(0); } 50% { transform: translateY(-12px) rotate(3deg); } }
        @keyframes cardFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        @keyframes aboutCardFloat { 0%, 100% { transform: translate3d(0, 0, 0); box-shadow: 0 12px 18px rgba(15,92,89,.08); } 50% { transform: translate3d(0, -6px, 0); box-shadow: 0 20px 30px rgba(15,92,89,.13); } }
        @keyframes shieldBreathe { 0%, 100% { transform: translateY(0) scale(1); filter: drop-shadow(0 20px 18px rgba(15,92,89,.12)); } 50% { transform: translateY(-4px) scale(1.015); filter: drop-shadow(0 24px 24px rgba(15,92,89,.18)); } }
        @keyframes ringDrift { from { transform: rotate(0deg) scale(1); } 50% { transform: rotate(180deg) scale(1.04); } to { transform: rotate(360deg) scale(1); } }
        @keyframes heroLineIn { from { opacity: 0; transform: scaleX(0); } to { opacity: 1; transform: scaleX(1); } }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            .landing-reveal, .landing-stagger, .landing-hero-content > *, .landing-hero-visual { opacity: 1; transform: none; }
            .landing-spotlight, .landing-progress { display: none; }
        }
    </style>
</head>
<body class="bg-[#F3F8F8] text-gray-800">
<a href="#beranda" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[110] focus:rounded-lg focus:bg-yellow-400 focus:px-4 focus:py-2 focus:font-bold focus:text-green-950">Lewati ke konten utama</a>
<div class="landing-progress" id="landingProgress"></div>
<div class="landing-spotlight" id="landingSpotlight"></div>

<!-- ==================== NAVBAR ==================== -->
<nav class="landing-nav bg-white/90 backdrop-blur sticky top-0 z-50 shadow-sm">
    <div class="relative px-6 md:px-12 xl:px-24 h-20 flex items-center justify-between">
        <a href="#beranda" class="flex items-center gap-3">
            <div class="relative w-12 h-12 flex-shrink-0">
                <svg viewBox="0 0 100 100" class="w-full h-full">
                    <rect x="4" y="4" width="92" height="92" rx="20" fill="#0F5C59"/>
                    <rect x="4" y="4" width="92" height="92" rx="20" fill="none" stroke="#facc15" stroke-width="4"/>
                    <text x="50" y="63" font-family="'Manrope', sans-serif" font-size="34" font-weight="800" fill="white" text-anchor="middle">BK</text>
                </svg>
            </div>
            <div>
                <h1 class="font-extrabold text-lg text-green-900 leading-tight">Jurnal Layanan Responsif</h1>
                <p class="text-xs text-gray-500">SMK Negeri 11 Bandung</p>
            </div>
        </a>

        <div class="hidden lg:flex items-center gap-10 text-sm font-semibold absolute left-1/2 -translate-x-1/2">
            <a href="#beranda" data-section-link="beranda" class="landing-nav-link text-gray-600 hover:text-green-800 transition flex items-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3z"/></svg>
                Beranda
            </a>
            <a href="#tentang" data-section-link="tentang" class="landing-nav-link text-gray-600 hover:text-green-800 transition">Tentang</a>
            <a href="#layanan" data-section-link="layanan" class="landing-nav-link text-gray-600 hover:text-green-800 transition">Layanan</a>
            <a href="#informasi" data-section-link="informasi" class="landing-nav-link text-gray-600 hover:text-green-800 transition">Informasi</a>
            <a href="#kontak" data-section-link="kontak" class="landing-nav-link text-gray-600 hover:text-green-800 transition">Kontak</a>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}"
               class="landing-login bg-green-800 hover:bg-green-900 text-white px-7 py-3 rounded-full text-sm font-semibold flex items-center gap-2 transition shadow">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
                Masuk
            </a>
            <button id="hamburgerBtn" type="button" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition" aria-label="Buka menu" aria-controls="mobileMenu" aria-expanded="false">
                <svg class="w-6 h-6 text-green-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobileMenu" class="lg:hidden hidden bg-white border-t border-gray-100 shadow-lg">
        <div class="px-6 py-4 space-y-1.5">
            <a href="#beranda" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-gray-700 hover:bg-green-50 hover:text-green-800 font-semibold transition">
                <svg class="w-4 h-4 text-green-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
                <span>Beranda</span>
            </a>
            <a href="#tentang" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-gray-700 hover:bg-green-50 hover:text-green-800 font-semibold transition">
                <svg class="w-4 h-4 text-green-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4m0-4h.01"/></svg>
                <span>Tentang</span>
            </a>
            <a href="#layanan" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-gray-700 hover:bg-green-50 hover:text-green-800 font-semibold transition">
                <svg class="w-4 h-4 text-green-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                <span>Layanan</span>
            </a>
            <a href="#informasi" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-gray-700 hover:bg-green-50 hover:text-green-800 font-semibold transition">
                <svg class="w-4 h-4 text-green-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20V10m6 10V4M6 20v-4"/></svg>
                <span>Informasi</span>
            </a>
            <a href="#kontak" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-gray-700 hover:bg-green-50 hover:text-green-800 font-semibold transition">
                <svg class="w-4 h-4 text-green-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/></svg>
                <span>Kontak</span>
            </a>
        </div>
    </div>
</nav>

<!-- ==================== HERO ==================== -->
<section id="beranda" class="relative overflow-hidden bg-green-950 scroll-mt-24"
         style="background-image: radial-gradient(60% 80% at 82% 35%, rgba(22,130,125,.55), transparent 65%), radial-gradient(45% 60% at 0% 100%, rgba(15,92,89,.65), transparent 70%), linear-gradient(135deg, #052F2D 0%, #0A4744 55%, #0F5C59 100%);">

    <!-- dekorasi latar -->
    <div class="absolute inset-0 opacity-[.07] pointer-events-none" aria-hidden="true"
         style="background-image: linear-gradient(rgba(255,255,255,.7) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.7) 1px, transparent 1px); background-size: 64px 64px; -webkit-mask-image: radial-gradient(70% 70% at 70% 40%, #000, transparent); mask-image: radial-gradient(70% 70% at 70% 40%, #000, transparent);"></div>
    <div class="landing-orbit absolute -left-32 top-20 w-80 h-80 rounded-full bg-green-500/25 blur-3xl" aria-hidden="true"></div>
    <div class="absolute -right-44 top-6 w-[560px] h-[560px] rounded-full border border-white/10 pointer-events-none hidden lg:block" aria-hidden="true"></div>
    <div class="absolute -right-16 top-36 w-[360px] h-[360px] rounded-full border border-yellow-500/25 pointer-events-none hidden lg:block" aria-hidden="true"></div>

    <div class="px-6 md:px-12 xl:px-24 pt-16 pb-36 md:pt-24 md:pb-40 grid lg:grid-cols-2 gap-16 items-center relative z-10">
        <div class="landing-hero-content">
            <span class="inline-flex items-center gap-2.5 rounded-full border border-green-300/30 bg-white/5 backdrop-blur px-5 py-2 text-sm font-semibold text-green-200 mb-8">
                <span class="w-2 h-2 rounded-full bg-yellow-400 shadow-[0_0_10px_2px_rgba(232,191,82,.6)]"></span>
                Selamat datang di layanan BK digital
            </span>
            <h1 class="text-4xl md:text-5xl xl:text-[4rem] font-extrabold leading-[1.1] tracking-tight mb-6 text-left">
                <span class="block text-left ml-0 pl-0 text-white">Layanan Responsif</span>
                <span class="block text-left ml-0 pl-0 pb-[0.16em] -mb-[0.16em] bg-gradient-to-r from-[#F8E3A0] via-[#EAC55C] to-[#D99A2B] bg-clip-text text-transparent">Bimbingan&nbsp;Konseling</span>
            </h1>
            <div class="landing-hero-line w-24 h-1 bg-gradient-to-r from-[#F3C94A] to-[#D99A2B] rounded mb-7"></div>
            <p class="text-green-100 text-lg leading-relaxed mb-10 max-w-md">
                Sistem layanan BK yang responsif, aman, dan terintegrasi
                untuk mendukung perkembangan siswa secara optimal.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('login') }}"
                   class="landing-cta bg-gradient-to-r from-[#F6D774] to-[#D99A2B] text-green-950 px-8 py-4 rounded-xl font-bold flex items-center gap-3 shadow-lg shadow-black/25 transition hover:brightness-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-green-950">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                    Mulai Sekarang
                </a>
                <a href="#tentang"
                   class="landing-cta border-2 border-white/60 bg-white/10 backdrop-blur text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/20 hover:border-white flex items-center gap-3 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>
                    </svg>
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>

        <div class="landing-hero-visual relative">
            @if(file_exists(public_path('images/hero-bk.png')))
                <div class="relative max-w-[640px] mx-auto lg:max-w-none">
                    <div class="absolute -bottom-4 -right-4 w-full h-full border border-yellow-500/70 rounded-tl-[2.5rem] rounded-br-[2.5rem] md:rounded-tl-[4rem] md:rounded-br-[4rem] rounded-tr-2xl rounded-bl-2xl" aria-hidden="true"></div>
                    <div class="relative border border-white/20 bg-white/10 backdrop-blur p-2 shadow-2xl shadow-black/40 rounded-tl-[2.5rem] rounded-br-[2.5rem] md:rounded-tl-[4rem] md:rounded-br-[4rem] rounded-tr-2xl rounded-bl-2xl">
                        <img src="{{ asset('images/hero-bk.png') }}" alt="Konseling BK - Siswa dan Guru BK" class="block w-full h-auto rounded-tl-[2rem] rounded-br-[2rem] md:rounded-tl-[3.5rem] md:rounded-br-[3.5rem] rounded-tr-lg rounded-bl-lg">
                    </div>

                    <div class="landing-float-card absolute -top-5 right-3 md:-right-4 flex items-center gap-3 rounded-2xl border border-white/40 bg-white/90 backdrop-blur px-4 py-3 shadow-xl shadow-black/25">
                        <span class="w-10 h-10 rounded-xl bg-green-800 text-yellow-300 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                        </span>
                        <span class="leading-tight">
                            <strong class="block text-sm text-green-800">Kerahasiaan terjaga</strong>
                            <span class="text-xs text-gray-500">Data konseling aman</span>
                        </span>
                    </div>

                    <div class="landing-float-card absolute -bottom-7 left-3 md:-left-8 flex items-center gap-3 rounded-2xl border border-white/40 bg-white/90 backdrop-blur px-4 py-3 shadow-xl shadow-black/25" style="animation-delay: -3s;">
                        <span class="w-10 h-10 rounded-xl bg-green-800 text-yellow-300 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </span>
                        <span class="leading-tight">
                            <strong class="block text-sm text-green-800">Satu sistem terpadu</strong>
                            <span class="text-xs text-gray-500">Siswa &middot; Guru BK &middot; Admin</span>
                        </span>
                    </div>
                </div>
            @else
                <div class="relative max-w-md mx-auto">
                    <div class="absolute -inset-6 bg-green-400/20 blur-3xl rounded-full"></div>
                    <div class="relative bg-white rounded-2xl shadow-2xl shadow-teal-900/20 p-6 border border-white">
                        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded-full bg-red-400"></span>
                                <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                                <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                            </div>
                            <span class="text-[10px] font-extrabold tracking-[0.18em] text-gray-400">PANEL GURU BK</span>
                        </div>
                        <div class="flex items-center gap-3 mt-5">
                            <span class="w-11 h-11 rounded-full bg-teal-700 text-white flex items-center justify-center font-extrabold">DL</span>
                            <div class="flex-1 min-w-0">
                                <p class="font-extrabold text-sm truncate">Dewi Lestari, S.Pd.</p>
                                <p class="text-xs text-gray-500 truncate">Guru BK · Pembina Kelas XII</p>
                            </div>
                            <span class="px-3 py-1.5 rounded-full bg-green-50 border border-green-200 text-green-700 text-[10px] font-extrabold">AKTIF</span>
                        </div>
                        <div class="grid grid-cols-3 gap-3 mt-5">
                            <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-3">
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Siswa</p>
                                <p class="text-xl font-extrabold text-teal-900 mt-1">128</p>
                            </div>
                            <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-3">
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Rencana</p>
                                <p class="text-xl font-extrabold text-green-700 mt-1">14</p>
                            </div>
                            <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-3">
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Kasus</p>
                                <p class="text-xl font-extrabold text-yellow-600 mt-1">3</p>
                            </div>
                        </div>
                        <div class="mt-5 space-y-2.5">
                            <div class="flex items-center gap-3 rounded-xl border border-gray-200 p-3">
                                <span class="w-10 h-10 rounded-lg bg-teal-800 text-white flex flex-col items-center justify-center flex-shrink-0">
                                    <span class="text-sm font-extrabold leading-none">28</span><span class="text-[8px]">SEP</span>
                                </span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-extrabold truncate">Konseling Individu</p>
                                    <p class="text-[11px] text-gray-500 truncate">Senin · 09.00 · Ruang BK 1</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-green-50 text-green-700 text-[10px] font-extrabold">TERJADWAL</span>
                            </div>
                            <div class="flex items-center gap-3 rounded-xl border border-gray-200 p-3">
                                <span class="w-10 h-10 rounded-lg bg-teal-800 text-white flex flex-col items-center justify-center flex-shrink-0">
                                    <span class="text-sm font-extrabold leading-none">27</span><span class="text-[8px]">SEP</span>
                                </span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-extrabold truncate">Mediasi Teman Sekelas</p>
                                    <p class="text-[11px] text-gray-500 truncate">Minggu · 10.30 · Ruang Konseling</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-green-50 text-green-700 text-[10px] font-extrabold">SELESAI</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- ==================== 4 KARTU FITUR ==================== -->
@php
    $highlights = [
        ['title' => 'Aman & Terpercaya', 'desc' => 'Setiap data dan laporan dijaga kerahasiaannya dengan aman.', 'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>'],
        ['title' => 'Responsif', 'desc' => 'Layanan cepat dan tepat sesuai kebutuhan siswa.', 'icon' => '<path d="M13 2 3 14h7l-1 8 10-12h-7z"/>'],
        ['title' => 'Terintegrasi', 'desc' => 'Terhubung dengan Guru BK, dan pihak terkait.', 'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
        ['title' => 'Data & Laporan', 'desc' => 'Informasi dan laporan layanan tersedia secara sistematis.', 'icon' => '<line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/>'],
    ];
@endphp

<section class="landing-reveal relative z-20 -mt-16 pb-16" style="background: linear-gradient(to bottom, transparent 64px, #ffffff 64px);">
    <div class="px-6 md:px-12 xl:px-24 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($highlights as $item)
            <div class="landing-stagger landing-card group h-full bg-white border border-green-100 rounded-2xl p-6 shadow-[0_24px_48px_-20px_rgba(5,47,45,.35)]">
                <div class="landing-icon w-14 h-14 mb-5 rounded-2xl bg-green-800 text-yellow-300 flex items-center justify-center ring-4 ring-green-100">
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                </div>
                <h3 class="font-extrabold text-lg text-green-950 mb-1.5">{{ $item['title'] }}</h3>
                <p class="text-sm leading-relaxed text-gray-600">{{ $item['desc'] }}</p>
                <div class="w-10 h-0.5 bg-yellow-400 rounded mt-4 transition-all duration-300 group-hover:w-16"></div>
            </div>
        @endforeach
    </div>
</section>

<!-- ==================== TENTANG KAMI (KARTU KOMPAK 2 BARIS) ==================== -->
<section id="tentang" class="landing-reveal py-20 bg-[#F3F8F8] relative overflow-hidden scroll-mt-24">
    <div class="absolute -bottom-16 -right-16 w-56 h-56 bg-green-200/60 rounded-full"></div>
    <div class="absolute left-6 bottom-10 w-24 h-24 opacity-60"
         style="background-image: radial-gradient(#8BC9C2 2.5px, transparent 2.5px); background-size: 18px 18px;"></div>

    <div class="px-6 md:px-12 xl:px-24 grid grid-cols-1 xl:grid-cols-2 gap-16 items-center relative">
        <div>
            <span class="inline-flex items-center gap-2 bg-green-100 text-green-800 text-sm font-semibold px-4 py-1.5 rounded-full mb-4"><span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>Tentang kami</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-green-950 mb-6 leading-tight">
                Mendampingi Siswa,<br>Membangun Masa Depan
            </h2>
            <p class="text-gray-700 leading-relaxed mb-8">
                Jurnal Layanan Responsif hadir untuk memberikan kemudahan
                bagi siswa dalam mendapatkan layanan bimbingan dan konseling
                secara lebih terstruktur, efektif, dan terarah.
            </p>
            <a href="#layanan"
               class="inline-flex items-center gap-2 bg-white text-green-800 border-2 border-green-800 px-6 py-3 rounded-xl font-semibold hover:bg-green-50 transition">
                Selengkapnya
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                </svg>
            </a>
        </div>

        <!-- Stage: grid 3 kolom, kartu kompak -->
        <div class="grid grid-cols-1 md:grid-cols-[1fr_auto_1fr] gap-8 md:gap-4 items-center">
            <!-- Kiri: Mendampingi -->
            <div class="order-2 md:order-1 flex justify-center md:justify-end">
                <div class="landing-float-card landing-about-card landing-card w-full max-w-[300px] bg-white rounded-2xl p-4 shadow-[0_18px_40px_-18px_rgba(5,47,45,.30)] border border-green-100 flex items-center gap-3">
                    <div class="w-10 h-10 bg-green-800 text-yellow-300 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-bold text-green-800 text-sm">Mendampingi</h3>
                        <p class="text-xs text-gray-600 leading-snug mt-0.5">Kami siap mendampingi siswa dalam setiap proses perkembangannya.</p>
                    </div>
                </div>
            </div>

            <!-- Tengah: perisai + cincin -->
            <div class="order-1 md:order-2 relative flex items-center justify-center py-6 px-4">
                <div class="landing-about-ringwrap">
                    <div class="landing-about-ring w-64 h-64 md:w-80 md:h-80 border border-green-200 rounded-full"></div>
                </div>
                <div class="landing-about-ringwrap">
                    <div class="w-48 h-48 md:w-60 md:h-60 border border-green-100 rounded-full"></div>
                </div>
                <div class="landing-about-shield relative w-40 h-48 md:w-44 md:h-52 z-10">
                    <svg viewBox="0 0 200 240" class="w-full h-full drop-shadow-2xl">
                        <defs>
                            <linearGradient id="shieldGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#16827D"/>
                                <stop offset="100%" stop-color="#0F5C59"/>
                            </linearGradient>
                        </defs>
                        <path d="M100 8 L188 42 V118 C188 180 148 216 100 236 C52 216 12 180 12 118 V42 Z"
                              fill="url(#shieldGrad)" stroke="#E5B94A" stroke-width="5"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-white pb-6">
                        <span class="text-4xl font-extrabold">BK</span>
                        <span class="text-[11px] tracking-[0.2em] font-semibold mt-1 opacity-90">KONSELING</span>
                    </div>
                </div>
            </div>

            <!-- Kanan: Peduli + Terarah -->
            <div class="order-3 flex flex-col gap-6 items-center md:items-start">
                <div class="landing-float-card landing-about-card landing-card w-full max-w-[300px] bg-white rounded-2xl p-4 shadow-[0_18px_40px_-18px_rgba(5,47,45,.30)] border border-green-100 flex items-center gap-3" style="animation-delay:-2s">
                    <div class="w-10 h-10 bg-green-800 text-yellow-300 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-bold text-green-800 text-sm">Peduli</h3>
                        <p class="text-xs text-gray-600 leading-snug mt-0.5">Kami peduli dengan setiap permasalahan siswa.</p>
                    </div>
                </div>
                <div class="landing-float-card landing-about-card landing-card w-full max-w-[300px] bg-white rounded-2xl p-4 shadow-[0_18px_40px_-18px_rgba(5,47,45,.30)] border border-green-100 flex items-center gap-3" style="animation-delay:-4s">
                    <div class="w-10 h-10 bg-green-800 text-yellow-300 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-bold text-green-800 text-sm">Terarah</h3>
                        <p class="text-xs text-gray-600 leading-snug mt-0.5">Layanan diberikan sesuai kebutuhan dan tujuan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== FITUR SISTEM ==================== -->
@php
    $features = [
        ['title' => 'Data Siswa & Kelas', 'desc' => 'Membantu mengelola data siswa dan pembagian kelas dengan lebih rapi.', 'icon' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>'],
        ['title' => 'Data Kasus', 'desc' => 'Mencatat data kasus siswa agar lebih mudah dicari dan dikelola.', 'icon' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6a1 1 0 0 1 1 1v1H8V4a1 1 0 0 1 1-1z"/><rect x="5" y="5" width="14" height="16" rx="2"/><line x1="9" y1="11" x2="15" y2="11"/><line x1="9" y1="15" x2="15" y2="15"/></svg>'],
        ['title' => 'Perencanaan Layanan Responsif', 'desc' => 'Guru BK merencanakan layanan; siswa melihat jadwal secara mandiri.', 'icon' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>'],
        ['title' => 'Rekap & Statistik', 'desc' => 'Rekapitulasi kasus per jenis, kelas, dan bulan dengan grafik.', 'icon' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>'],
        ['title' => 'Cetak Dokumen', 'desc' => 'Surat panggilan, laporan kasus, dan statistik siap cetak dengan kop resmi.', 'icon' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>'],
    ];
@endphp

<section id="layanan" class="landing-reveal py-20 bg-white scroll-mt-24">
    <div class="px-6 md:px-12 xl:px-24">
        <div class="text-center mb-14">
            <span class="inline-flex items-center gap-2 bg-green-100 text-green-800 text-sm font-semibold px-4 py-1.5 rounded-full mb-4"><span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>Layanan</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-green-950 mb-3">Fitur Sistem</h2>
            <p class="text-gray-600 max-w-xl mx-auto">Beberapa fitur yang membantu sekolah dalam mengelola data siswa, layanan BK, dan kasus siswa.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-6">
            @foreach ($features as $index => $feature)
                <div class="landing-stagger landing-card group relative overflow-hidden h-full bg-gradient-to-b from-white to-green-50 border border-green-100 rounded-2xl p-7 {{ $index < 3 ? 'lg:col-span-2' : ($index === 4 ? 'md:col-span-2 lg:col-span-3' : 'lg:col-span-3') }}">
                    <span class="absolute inset-x-7 top-0 h-px bg-gradient-to-r from-transparent via-yellow-400 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300" aria-hidden="true"></span>
                    <div class="flex items-center justify-between mb-5">
                        <div class="w-14 h-14 bg-green-800 text-yellow-300 rounded-2xl ring-4 ring-green-100 flex items-center justify-center">{!! $feature['icon'] !!}</div>
                        <span class="text-3xl font-extrabold text-green-200/70">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h3 class="font-bold text-lg text-green-950 mb-2">{{ $feature['title'] }}</h3>
                    <p class="text-sm text-gray-600">{{ $feature['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ==================== ALUR SISTEM ==================== -->
@php
    $steps = [
        ['number' => '01', 'title' => 'Login', 'desc' => 'Pengguna masuk ke sistem menggunakan akun yang telah diberikan.'],
        ['number' => '02', 'title' => 'Kelola Data', 'desc' => 'Admin dan Guru BK mengelola data siswa, kelas, dan data yang diperlukan.'],
        ['number' => '03', 'title' => 'Jurnal Layanan Responsif', 'desc' => 'Guru BK mengelola layanan, perencanaan jadwal, dan Jurnal Layanan Responsif sesuai kebutuhan siswa.'],
        ['number' => '04', 'title' => 'Rekap Kasus', 'desc' => 'Data kasus dan layanan yang telah dicatat dapat dilihat kembali sebagai rekap.'],
    ];
@endphp

<section id="informasi" class="landing-reveal relative overflow-hidden py-20 bg-green-900 text-white scroll-mt-24" style="background-image: radial-gradient(50% 60% at 85% 0%, rgba(22,130,125,.35), transparent 70%), radial-gradient(40% 50% at 0% 100%, rgba(22,130,125,.25), transparent 70%);">
    <div class="px-6 md:px-12 xl:px-24">
        <div class="text-center mb-14">
            <span class="inline-flex items-center gap-2 bg-white/10 text-yellow-300 text-sm font-semibold px-4 py-1.5 rounded-full mb-4"><span class="w-1.5 h-1.5 rounded-full bg-yellow-400"></span>Informasi</span>
            <h2 class="text-3xl md:text-4xl font-extrabold mb-3">Alur Sistem</h2>
            <p class="text-green-100 max-w-xl mx-auto">Proses sederhana dari pengguna masuk sampai data layanan dan kasus dapat direkap.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($steps as $step)
                <div class="landing-stagger landing-card h-full bg-white/[.06] border border-white/10 rounded-2xl p-7 hover:bg-white/10 hover:border-yellow-400/40 transition backdrop-blur">
                    <div class="w-12 h-12 bg-gradient-to-br from-yellow-300 to-yellow-500 text-green-950 rounded-full flex items-center justify-center font-extrabold text-lg mb-5 ring-4 ring-yellow-400/20">{{ $step['number'] }}</div>
                    <h3 class="font-bold text-lg mb-2">{{ $step['title'] }}</h3>
                    <p class="text-sm text-green-100">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
        <div class="landing-reveal mt-16 bg-white/[.07] border border-yellow-400/25 rounded-3xl p-10 md:p-14 text-center backdrop-blur">
            <h3 class="text-2xl font-extrabold mb-3">Siap menggunakan Jurnal Layanan Responsif?</h3>
            <p class="text-green-100 mb-8 max-w-xl mx-auto">Masuk ke sistem untuk mengakses layanan sesuai dengan akun yang telah diberikan.</p>
            <a href="{{ route('login') }}"
               class="landing-cta inline-flex items-center gap-2 bg-gradient-to-r from-[#F6D774] to-[#D99A2B] text-green-950 px-8 py-4 rounded-xl font-bold hover:brightness-105 transition shadow-lg shadow-black/25">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                </svg>
                Masuk ke Sistem
            </a>
        </div>
    </div>
</section>

<!-- ==================== FOOTER ==================== -->
<footer id="kontak" class="bg-green-950 text-white pt-16 pb-8 scroll-mt-24 border-t border-yellow-400/20">
    <div class="px-6 md:px-12 xl:px-24 grid grid-cols-1 md:grid-cols-3 gap-10 mb-12">
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="relative w-10 h-10 flex-shrink-0">
                    <svg viewBox="0 0 100 100" class="w-full h-full">
                        <rect x="4" y="4" width="92" height="92" rx="20" fill="#0F5C59"/>
                        <rect x="4" y="4" width="92" height="92" rx="20" fill="none" stroke="#facc15" stroke-width="4"/>
                        <text x="50" y="63" font-family="'Manrope', sans-serif" font-size="34" font-weight="800" fill="white" text-anchor="middle">BK</text>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold">Jurnal Layanan Responsif</h3>
                    <p class="text-xs text-gray-400">SMK Negeri 11 Bandung</p>
                </div>
            </div>
            <p class="text-sm text-gray-400 leading-relaxed">Sistem informasi layanan bimbingan dan konseling yang terstruktur, aman, dan mudah digunakan.</p>
        </div>
        <div>
            <h3 class="font-bold mb-4 text-yellow-400">Kontak Kami</h3>
            <ul class="space-y-3 text-sm text-gray-400">
                <li class="flex items-center gap-3">
                    <svg class="w-4 h-4 flex-shrink-0 text-yellow-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    Jl. SMK Negeri 11, Bandung, Jawa Barat
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-4 h-4 flex-shrink-0 text-yellow-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 6 10-6"/></svg>
                    bk@smkn11bandung.sch.id
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-4 h-4 flex-shrink-0 text-yellow-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/></svg>
                    (022) 123-4567
                </li>
            </ul>
        </div>
        <div>
            <h3 class="font-bold mb-4 text-yellow-400">Tautan Cepat</h3>
            <ul class="space-y-3 text-sm text-gray-400">
                <li><a href="#beranda" class="hover:text-yellow-400 transition">Beranda</a></li>
                <li><a href="#tentang" class="hover:text-yellow-400 transition">Tentang</a></li>
                <li><a href="#layanan" class="hover:text-yellow-400 transition">Layanan</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-yellow-400 transition">Masuk</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10 pt-6 text-center text-xs text-gray-400">
        © {{ date('Y') }} Jurnal Layanan Responsif — SMK Negeri 11 Bandung. Sistem Informasi Layanan BK.
    </div>
</footer>

<!-- ==================== SCRIPTS ==================== -->
<script>
    const landingNav = document.querySelector('.landing-nav');
    const landingProgress = document.getElementById('landingProgress');
    const setLandingNavState = () => {
        landingNav?.classList.toggle('is-scrolled', window.scrollY > 18);
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        if (landingProgress && scrollable > 0) landingProgress.style.width = `${(window.scrollY / scrollable) * 100}%`;
    };
    setLandingNavState();
    window.addEventListener('scroll', setLandingNavState, { passive: true });

    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    hamburgerBtn?.addEventListener('click', function () {
        const isHidden = mobileMenu?.classList.toggle('hidden');
        hamburgerBtn.setAttribute('aria-expanded', String(!isHidden));
    });
    document.querySelectorAll('#mobileMenu a').forEach(function (link) {
        link.addEventListener('click', function () {
            mobileMenu?.classList.add('hidden');
            hamburgerBtn?.setAttribute('aria-expanded', 'false');
        });
    });

    const revealItems = document.querySelectorAll('.landing-reveal, .landing-stagger');
    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.14, rootMargin: '0px 0px -40px' });
        revealItems.forEach((item) => revealObserver.observe(item));
    } else {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    }

    const sectionLinks = document.querySelectorAll('[data-section-link]');
    const observedSections = document.querySelectorAll('section[id], footer[id]');
    if ('IntersectionObserver' in window) {
        const navObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                sectionLinks.forEach((link) => link.classList.toggle('is-active', link.dataset.sectionLink === entry.target.id));
            });
        }, { rootMargin: '-35% 0px -55% 0px', threshold: 0 });
        observedSections.forEach((section) => navObserver.observe(section));
    }

    const spotlight = document.getElementById('landingSpotlight');
    const tiltCards = document.querySelectorAll('.landing-card:not(.landing-about-card)');
    const canHover = window.matchMedia('(hover: hover)').matches;

    if (spotlight && canHover && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        window.addEventListener('pointermove', (event) => {
            spotlight.style.left = `${event.clientX}px`;
            spotlight.style.top = `${event.clientY}px`;
            spotlight.classList.add('is-active');
        }, { passive: true });
        document.body.addEventListener('mouseleave', () => spotlight.classList.remove('is-active'));
    }

    if (canHover && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        tiltCards.forEach((card) => {
            card.classList.add('landing-tilt');
            card.addEventListener('pointermove', (event) => {
                const bounds = card.getBoundingClientRect();
                const x = (event.clientX - bounds.left) / bounds.width - 0.5;
                const y = (event.clientY - bounds.top) / bounds.height - 0.5;
                card.style.transform = `perspective(900px) rotateX(${y * -3}deg) rotateY(${x * 3}deg) translateY(-4px)`;
            });
            card.addEventListener('pointerleave', () => { card.style.transform = ''; });
        });
    }
</script>

</body>
</html>
