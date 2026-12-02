<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#052F2D">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <title>Login - Jurnal Layanan Responsif</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect x='4' y='4' width='92' height='92' rx='20' fill='%230F5C59'/%3E%3Crect x='4' y='4' width='92' height='92' rx='20' fill='none' stroke='%23facc15' stroke-width='4'/%3E%3Ctext x='50' y='63' font-family='Arial' font-size='34' font-weight='800' fill='white' text-anchor='middle'%3EBK%3C/text%3E%3C/svg%3E">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        /* Palet yang sama dengan landing page: green/gray/yellow dipetakan ke teal gelap + emas */
        tailwind.config = {
            theme: { extend: { colors: {
                green: { 50:'#EEF7F6', 100:'#D8ECE9', 200:'#B3D9D4', 300:'#85BFB8', 400:'#4E9E96', 500:'#16827D', 600:'#12706B', 700:'#0F5C59', 800:'#0B4744', 900:'#073836', 950:'#052F2D' },
                gray:  { 50:'#F4F8F8', 100:'#E8F0EF', 200:'#D3E0DF', 300:'#B5C8C7', 400:'#8AA3A2', 500:'#62807F', 600:'#4A6665', 700:'#364F4E', 800:'#1F3534', 900:'#0B2624', 950:'#061A19' },
                yellow:{ 100:'#FBF1CF', 200:'#F6E3A0', 300:'#F3D775', 400:'#E8BF52', 500:'#D99A2B', 600:'#B87F1E' }
            } } }
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Manrope', sans-serif; overflow-x: hidden; }
        h1, h2 { font-family: 'Bricolage Grotesque', 'Manrope', sans-serif; }

        /* Gerak: satu kali saat halaman dibuka, setelah itu diam */
        .login-shell { opacity: 0; transform: translateY(18px) scale(.985); animation: loginShellIn 800ms cubic-bezier(.2,.78,.25,1) forwards; }
        .login-rise { opacity: 0; animation: loginFadeUp 600ms cubic-bezier(.2,.78,.25,1) forwards; }
        .d1 { animation-delay: 300ms; } .d2 { animation-delay: 420ms; } .d3 { animation-delay: 540ms; } .d4 { animation-delay: 660ms; }
        .login-shake { animation: loginShake 420ms 150ms both; }
        .role-indicator { transition: transform 280ms cubic-bezier(.2,.8,.25,1); }

        .input-modern { transition: border-color .25s ease, box-shadow .25s ease; }
        .input-modern:focus-within { border-color: rgba(232,191,82,.85); background-color: rgba(255,255,255,.09); box-shadow: 0 0 0 4px rgba(232,191,82,.14); }

        /* Isian otomatis browser tidak lagi berwarna biru */
        input:-webkit-autofill, input:-webkit-autofill:hover, input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #0B4744 inset !important;
            -webkit-text-fill-color: #ffffff !important;
            caret-color: #ffffff;
            transition: background-color 9999s ease-in-out 0s;
        }

        .login-submit { transition: transform 220ms ease, box-shadow 220ms ease, background-color 220ms ease; }
        .login-submit:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 18px 34px rgba(217,154,43,.38); }
        .login-submit:active:not(:disabled) { transform: translateY(0) scale(.985); }
        .login-submit:disabled { opacity: .85; cursor: wait; }

        @keyframes loginShellIn { to { opacity: 1; transform: none; } }
        @keyframes loginFadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        @keyframes loginShake { 0%, 100% { transform: translateX(0); } 20% { transform: translateX(-6px); } 40% { transform: translateX(5px); } 60% { transform: translateX(-3px); } 80% { transform: translateX(2px); } }
        @keyframes loginSpin { to { transform: rotate(360deg); } }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            .login-shell, .login-rise { opacity: 1; transform: none; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
</head>

<body class="relative min-h-screen overflow-x-hidden text-white" style="background-image: radial-gradient(60% 70% at 85% 20%, rgba(22,130,125,.55), transparent 65%), radial-gradient(45% 60% at 0% 100%, rgba(15,92,89,.65), transparent 70%), linear-gradient(135deg, #052F2D 0%, #0A4744 55%, #0F5C59 100%);">

<!-- Dekorasi latar -->
<div class="pointer-events-none absolute inset-0 opacity-[.07]" aria-hidden="true" style="background-image: linear-gradient(rgba(255,255,255,.7) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.7) 1px, transparent 1px); background-size: 60px 60px; -webkit-mask-image: radial-gradient(75% 75% at 60% 40%, #000, transparent); mask-image: radial-gradient(75% 75% at 60% 40%, #000, transparent);"></div>
<div class="pointer-events-none absolute -right-40 -top-24 hidden h-[640px] w-[640px] rounded-full border border-white/10 lg:block" aria-hidden="true"></div>
<div class="pointer-events-none absolute -right-8 top-24 hidden h-[400px] w-[400px] rounded-full border border-yellow-500/25 lg:block" aria-hidden="true"></div>
<div class="pointer-events-none absolute -left-24 bottom-0 h-80 w-80 rounded-full bg-yellow-500/10 blur-3xl" aria-hidden="true"></div>
<div class="pointer-events-none absolute right-[8%] top-1/2 hidden h-[420px] w-[420px] -translate-y-1/2 rounded-full bg-green-500/25 blur-3xl lg:block" aria-hidden="true"></div>

<main class="relative z-10 mx-auto flex min-h-screen max-w-7xl items-center px-6 py-10 sm:px-12 lg:pb-16">
<div class="grid w-full items-center gap-12 lg:grid-cols-12">

    <!-- ==================== KIRI: MEREK ==================== -->
    <section class="hidden lg:col-span-7 lg:block">
        <a href="{{ url('/') }}" class="login-rise d1 mb-10 inline-flex items-center gap-3 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400">
            <svg viewBox="0 0 100 100" class="w-12 h-12" aria-hidden="true"><rect x="4" y="4" width="92" height="92" rx="20" fill="#0F5C59"/><rect x="4" y="4" width="92" height="92" rx="20" fill="none" stroke="#E8BF52" stroke-width="4"/><text x="50" y="63" font-family="'Manrope', sans-serif" font-size="34" font-weight="800" fill="white" text-anchor="middle">BK</text></svg>
            <span><span class="block font-extrabold leading-tight">Jurnal Layanan Responsif</span><span class="block text-xs text-green-200">SMK Negeri 11 Bandung</span></span>
        </a>

        <div class="login-rise d2">
            <h2 class="text-[3.5rem] font-extrabold leading-[1.06] tracking-tight">
                <span class="block text-white">BK Hadir,</span>
                <span class="block bg-gradient-to-r from-[#F8E3A0] via-[#EAC55C] to-[#D99A2B] bg-clip-text text-transparent">Untukmu, Bersamamu.</span>
            </h2>
            <div class="mb-5 mt-5 h-1 w-20 rounded bg-gradient-to-r from-[#F3C94A] to-[#D99A2B]"></div>
            <p class="mb-10 max-w-lg text-lg leading-relaxed text-green-100">
                Jurnal Layanan Responsif siap mendampingi, mendengarkan, dan membantu menemukan
                <span class="font-semibold text-yellow-300">solusi terbaik</span> atas setiap permasalahanmu.
            </p>
        </div>

        <div class="login-rise d3 flex items-end gap-8">
            <div class="relative h-[260px] w-[420px] flex-shrink-0">
                <div class="absolute -bottom-3 -right-3 h-full w-full border border-yellow-500/70 rounded-tl-[3.5rem] rounded-br-[3.5rem] rounded-tr-xl rounded-bl-xl" aria-hidden="true"></div>
                <div class="relative h-full w-full overflow-hidden rounded-tl-[3.5rem] rounded-br-[3.5rem] rounded-tr-xl rounded-bl-xl bg-gradient-to-b from-[#F4FAF9] to-[#DCEEEB] shadow-2xl shadow-black/40 ring-1 ring-white/30">
                    <img src="{{ asset('images/login-illustration.png') }}" alt="Siswa SMK Negeri 11 Bandung" class="absolute inset-0 h-full w-full object-cover object-[50%_25%]">
                    <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-green-950/40 to-transparent" aria-hidden="true"></div>
                </div>
                <div class="absolute -top-4 right-5 flex items-center gap-2 rounded-full bg-white/95 px-4 py-2 shadow-lg shadow-black/20">
                    <svg class="h-4 w-4 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M12 3l7.5 3v5.25c0 4.5-3.15 8.7-7.5 9.75-4.35-1.05-7.5-5.25-7.5-9.75V6l7.5-3z"/></svg>
                    <span class="text-xs font-semibold text-green-800">Rahasia terjaga</span>
                </div>
            </div>

            <ul class="space-y-5 pb-1">
                <li class="flex gap-4"><span class="pt-0.5 text-xs font-bold text-yellow-400">01</span><div class="border-l border-white/15 pl-4"><p class="font-bold">Mendengar</p><p class="text-sm leading-snug text-green-200">Setiap cerita didengar tanpa dihakimi.</p></div></li>
                <li class="flex gap-4"><span class="pt-0.5 text-xs font-bold text-yellow-400">02</span><div class="border-l border-white/15 pl-4"><p class="font-bold">Memahami</p><p class="text-sm leading-snug text-green-200">Kebutuhan siswa dipahami secara utuh.</p></div></li>
                <li class="flex gap-4"><span class="pt-0.5 text-xs font-bold text-yellow-400">03</span><div class="border-l border-white/15 pl-4"><p class="font-bold">Mendampingi</p><p class="text-sm leading-snug text-green-200">Pendampingan sampai tuntas.</p></div></li>
            </ul>
        </div>
    </section>

    <!-- ==================== KANAN: KARTU KACA ==================== -->
    <section class="login-shell relative z-20 mx-auto w-full max-w-[28rem] lg:col-span-5 lg:mx-0 lg:ml-auto">
        <div class="relative rounded-[2rem] border border-white/15 bg-white/[.07] p-8 shadow-[0_40px_90px_-30px_rgba(0,0,0,.7)] backdrop-blur-2xl sm:p-10">
            <span class="absolute inset-x-10 top-0 h-px bg-gradient-to-r from-transparent via-yellow-400/80 to-transparent" aria-hidden="true"></span>

            <div class="login-rise d1 mb-6 text-center lg:hidden">
                <svg viewBox="0 0 100 100" class="mx-auto mb-3 h-14 w-14" aria-hidden="true"><rect x="4" y="4" width="92" height="92" rx="20" fill="#0F5C59"/><rect x="4" y="4" width="92" height="92" rx="20" fill="none" stroke="#E8BF52" stroke-width="4"/><text x="50" y="63" font-family="'Manrope', sans-serif" font-size="34" font-weight="800" fill="white" text-anchor="middle">BK</text></svg>
                <p class="font-extrabold">Jurnal Layanan Responsif</p>
                <p class="text-xs text-green-200">SMK Negeri 11 Bandung</p>
            </div>

            <div class="login-rise d1 mb-7 text-center">
                <h1 class="text-3xl font-extrabold leading-tight tracking-tight text-white">Selamat datang kembali</h1>
                <div class="mx-auto my-4 flex items-center justify-center gap-3" aria-hidden="true"><span class="h-px w-12 bg-white/25"></span><span class="h-2 w-2 rounded-full bg-yellow-400"></span><span class="h-px w-12 bg-white/25"></span></div>
                <p class="text-green-100">Silakan masuk untuk mengakses sistem</p>
            </div>

            @if ($errors->any())
                <div role="alert" class="login-shake mb-5 flex items-start gap-2.5 rounded-xl border border-red-400/40 bg-red-500/15 px-4 py-3 text-sm text-red-100">
                    <svg class="mt-0.5 h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form id="loginForm" class="login-rise d2" action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label for="username" class="mb-1.5 block text-sm font-semibold text-green-100">Username / NIS / NIP</label>
                    <div class="input-modern flex items-center gap-3 rounded-xl border border-white/15 bg-white/[.06] px-4">
                        <svg class="w-5 h-5 text-green-200 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Username / NIS / NIP" required autofocus autocomplete="username"
                               class="w-full border-0 bg-transparent py-4 text-white outline-none placeholder:text-green-300/60 focus:ring-0">
                    </div>
                </div>

                <div class="mb-2">
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-green-100">Password</label>
                    <div class="input-modern flex items-center gap-3 rounded-xl border border-white/15 bg-white/[.06] px-4">
                        <svg class="w-5 h-5 text-green-200 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        <input type="password" id="password" name="password" placeholder="Password" required autocomplete="current-password"
                               class="w-full border-0 bg-transparent py-4 text-white outline-none placeholder:text-green-300/60 focus:ring-0">
                        <button type="button" id="pwToggle" onclick="togglePassword()" aria-label="Tampilkan password" aria-pressed="false" class="flex-shrink-0 rounded-md p-1 text-green-200 transition-colors hover:text-yellow-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-300">
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>
                    <p id="capsWarn" role="status" class="mt-2 hidden items-center gap-1.5 text-sm text-yellow-300">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        Caps Lock sedang menyala
                    </p>
                </div>

                <button type="submit" id="submitBtn" class="login-submit mt-6 flex w-full items-center justify-center gap-2.5 rounded-xl bg-gradient-to-r from-[#F6D774] to-[#D99A2B] py-4 font-bold text-green-950 shadow-lg shadow-black/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-green-900">
                    <svg id="btnSpinner" class="hidden h-5 w-5" style="animation: loginSpin 800ms linear infinite;" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/><path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    <span id="btnLabel">Masuk</span>
                    <svg id="btnArrow" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
                <p class="mt-4 text-center text-sm text-green-100">Siswa baru? <a href="{{ route('register') }}" class="font-bold text-yellow-300 underline underline-offset-4">Daftar di sini</a></p>
            </form>

            <div class="login-rise d3 mt-6 flex items-start gap-3 rounded-xl border border-white/15 bg-white/[.06] px-4 py-3.5 text-sm leading-relaxed text-green-100">
                <span class="mt-0.5 flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full bg-yellow-400/20 text-yellow-300" aria-hidden="true">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 11v5M12 7.5h.01"/></svg>
                </span>
                <p>Gunakan NIS untuk Siswa, NIP untuk Guru, dan Username untuk Admin</p>
            </div>

            <div class="login-rise d4 mt-6 text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 rounded text-sm font-semibold text-green-100 transition-colors hover:text-yellow-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-300"><span aria-hidden="true">&larr;</span> Kembali ke halaman utama</a>
                <p class="mt-5 flex items-center justify-center gap-2 text-xs text-green-200">
                    <svg class="h-3.5 w-3.5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    Data konseling dijaga kerahasiaannya
                </p>
            </div>
        </div>
    </section>
</div>
</main>

<p class="relative z-10 mx-auto max-w-7xl px-6 pb-6 text-center text-xs text-green-300/70 sm:px-12 lg:absolute lg:bottom-6 lg:left-1/2 lg:w-full lg:-translate-x-1/2 lg:pb-0 lg:text-left">&copy; {{ date('Y') }} SMK Negeri 11 Bandung &middot; Sistem Informasi Layanan Bimbingan Konseling</p>

<script>
    /* ---- Tampilkan / sembunyikan password ---- */
    const EYE_SHOW = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>';
    const EYE_HIDE = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>';
    function togglePassword() {
        const pwd = document.getElementById('password');
        const eye = document.getElementById('eyeIcon');
        const btn = document.getElementById('pwToggle');
        const show = pwd.type === 'password';
        pwd.type = show ? 'text' : 'password';
        eye.innerHTML = show ? EYE_SHOW : EYE_HIDE;
        btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    }

    /* ---- Peringatan Caps Lock ---- */
    const capsWarn = document.getElementById('capsWarn');
    const pwdInput = document.getElementById('password');
    const checkCaps = (event) => {
        if (typeof event.getModifierState !== 'function') return;
        const on = event.getModifierState('CapsLock'); capsWarn.classList.toggle('hidden', !on); capsWarn.classList.toggle('flex', on);
    };
    pwdInput.addEventListener('keydown', checkCaps);
    pwdInput.addEventListener('keyup', checkCaps);
    pwdInput.addEventListener('blur', () => { capsWarn.classList.add('hidden'); capsWarn.classList.remove('flex'); });

    /* ---- Keadaan loading agar tidak terkirim dobel ---- */
    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');
    function resetSubmit() {
        submitBtn.disabled = false;
        document.getElementById('btnLabel').textContent = 'Masuk';
        document.getElementById('btnSpinner').classList.add('hidden');
        document.getElementById('btnArrow').classList.remove('hidden');
    }
    loginForm.addEventListener('submit', () => {
        submitBtn.disabled = true;
        document.getElementById('btnLabel').textContent = 'Memproses…';
        document.getElementById('btnSpinner').classList.remove('hidden');
        document.getElementById('btnArrow').classList.add('hidden');
    });
    window.addEventListener('pageshow', resetSubmit);
</script>

</body>

</html>
