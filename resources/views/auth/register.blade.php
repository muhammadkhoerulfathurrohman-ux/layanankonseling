<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#052F2D">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <title>Daftar Siswa | Jurnal Layanan Responsif</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect x='4' y='4' width='92' height='92' rx='20' fill='%230F5C59'/%3E%3Crect x='4' y='4' width='92' height='92' rx='20' fill='none' stroke='%23facc15' stroke-width='4'/%3E%3Ctext x='50' y='63' font-family='Arial' font-size='34' font-weight='800' fill='white' text-anchor='middle'%3EBK%3C/text%3E%3C/svg%3E">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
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

        .reg-shell { opacity: 0; transform: translateY(18px) scale(.985); animation: regShellIn 800ms cubic-bezier(.2,.78,.25,1) forwards; }
        .reg-rise { opacity: 0; animation: regFadeUp 600ms cubic-bezier(.2,.78,.25,1) forwards; }
        .d1 { animation-delay: 250ms; } .d2 { animation-delay: 370ms; } .d3 { animation-delay: 490ms; } .d4 { animation-delay: 610ms; }
        .reg-shake { animation: regShake 420ms 150ms both; }

        .input-modern { transition: border-color .25s ease, box-shadow .25s ease, background-color .25s ease; }
        .input-modern:focus-within { border-color: rgba(232,191,82,.85); background-color: rgba(255,255,255,.09); box-shadow: 0 0 0 4px rgba(232,191,82,.14); }

        input:-webkit-autofill, input:-webkit-autofill:hover, input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #0B4744 inset !important;
            -webkit-text-fill-color: #ffffff !important;
            caret-color: #ffffff;
            transition: background-color 9999s ease-in-out 0s;
        }

        .reg-submit { transition: transform 220ms ease, box-shadow 220ms ease; }
        .reg-submit:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 18px 34px rgba(217,154,43,.38); }
        .reg-submit:active:not(:disabled) { transform: translateY(0) scale(.985); }
        .reg-submit:disabled { opacity: .85; cursor: wait; }

        @keyframes regShellIn { to { opacity: 1; transform: none; } }
        @keyframes regFadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        @keyframes regShake { 0%, 100% { transform: translateX(0); } 20% { transform: translateX(-6px); } 40% { transform: translateX(5px); } 60% { transform: translateX(-3px); } 80% { transform: translateX(2px); } }
        @keyframes regSpin { to { transform: rotate(360deg); } }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            .reg-shell, .reg-rise { opacity: 1; transform: none; }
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
    <section class="hidden lg:col-span-6 lg:block">
        <a href="{{ url('/') }}" class="reg-rise d1 mb-10 inline-flex items-center gap-3 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400">
            <svg viewBox="0 0 100 100" class="h-12 w-12" aria-hidden="true"><rect x="4" y="4" width="92" height="92" rx="20" fill="#0F5C59"/><rect x="4" y="4" width="92" height="92" rx="20" fill="none" stroke="#E8BF52" stroke-width="4"/><text x="50" y="63" font-family="'Manrope', sans-serif" font-size="34" font-weight="800" fill="white" text-anchor="middle">BK</text></svg>
            <span><span class="block font-extrabold leading-tight">Jurnal Layanan Responsif</span><span class="block text-xs text-green-200">SMK Negeri 11 Bandung</span></span>
        </a>

        <div class="reg-rise d2">
            <h1 class="text-5xl font-extrabold leading-[1.08] tracking-tight">
                <span class="block text-white">Mulai langkahmu</span>
                <span class="block bg-gradient-to-r from-[#F8E3A0] via-[#EAC55C] to-[#D99A2B] bg-clip-text text-transparent">bersama layanan BK.</span>
            </h1>
            <div class="mb-5 mt-5 h-1 w-20 rounded bg-gradient-to-r from-[#F3C94A] to-[#D99A2B]"></div>
            <p class="mb-10 max-w-lg text-lg leading-relaxed text-green-100">
                Daftarkan akun siswa menggunakan NIS untuk memantau jadwal, riwayat, dan layanan bimbingan konseling secara aman.
            </p>
        </div>

        <ul class="reg-rise d3 space-y-5 max-w-md">
            <li class="flex gap-4"><span class="pt-0.5 text-xs font-bold text-yellow-400">01</span><div class="border-l border-white/15 pl-4"><p class="font-bold">Registrasi Mandiri dengan NIS</p><p class="text-sm leading-snug text-green-200">Cukup gunakan NIS aktif dan pilih kelas binaanmu.</p></div></li>
            <li class="flex gap-4"><span class="pt-0.5 text-xs font-bold text-yellow-400">02</span><div class="border-l border-white/15 pl-4"><p class="font-bold">Jadwal &amp; Riwayat Terpantau</p><p class="text-sm leading-snug text-green-200">Lihat jadwal bimbingan mendatang dari Guru BK secara langsung.</p></div></li>
            <li class="flex gap-4"><span class="pt-0.5 text-xs font-bold text-yellow-400">03</span><div class="border-l border-white/15 pl-4"><p class="font-bold">Privasi &amp; Kerahasiaan Terjaga</p><p class="text-sm leading-snug text-green-200">Akun dan catatan konseling terlindungi dengan baik.</p></div></li>
        </ul>
    </section>

    <!-- ==================== KANAN: FORM REGISTRASI ==================== -->
    <section class="reg-shell relative z-20 mx-auto w-full max-w-[30rem] lg:col-span-6 lg:mx-0 lg:ml-auto">
        <div class="relative rounded-[2rem] border border-white/15 bg-white/[.07] p-7 shadow-[0_40px_90px_-30px_rgba(0,0,0,.7)] backdrop-blur-2xl sm:p-9">
            <span class="absolute inset-x-10 top-0 h-px bg-gradient-to-r from-transparent via-yellow-400/80 to-transparent" aria-hidden="true"></span>

            <div class="reg-rise d1 mb-5 text-center lg:hidden">
                <svg viewBox="0 0 100 100" class="mx-auto mb-2.5 h-12 w-12" aria-hidden="true"><rect x="4" y="4" width="92" height="92" rx="20" fill="#0F5C59"/><rect x="4" y="4" width="92" height="92" rx="20" fill="none" stroke="#E8BF52" stroke-width="4"/><text x="50" y="63" font-family="'Manrope', sans-serif" font-size="34" font-weight="800" fill="white" text-anchor="middle">BK</text></svg>
                <p class="font-extrabold">Jurnal Layanan Responsif</p>
                <p class="text-xs text-green-200">SMK Negeri 11 Bandung</p>
            </div>

            <div class="reg-rise d1 mb-6 text-center">
                <p class="mb-1.5 text-xs font-extrabold uppercase tracking-[.16em] text-yellow-300">Registrasi Siswa</p>
                <h2 class="text-3xl font-extrabold leading-tight tracking-tight text-white">Buat akun baru</h2>
                <div class="mx-auto my-3.5 flex items-center justify-center gap-3" aria-hidden="true"><span class="h-px w-10 bg-white/25"></span><span class="h-2 w-2 rounded-full bg-yellow-400"></span><span class="h-px w-10 bg-white/25"></span></div>
                <p class="text-sm text-green-100">Lengkapi data diri untuk mendaftar.</p>
            </div>

            @if ($errors->any())
                <div role="alert" class="reg-shake mb-5 flex items-start gap-2.5 rounded-xl border border-red-400/40 bg-red-500/15 px-4 py-3 text-sm text-red-100">
                    <svg class="mt-0.5 h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form id="registerForm" class="reg-rise d2 space-y-4" action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nis" class="mb-1.5 block text-sm font-semibold text-green-100">NIS</label>
                        <div class="input-modern flex items-center gap-2.5 rounded-xl border border-white/15 bg-white/[.06] px-3.5">
                            <svg class="h-4 w-4 flex-shrink-0 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" d="M7 10h4m-4 4h6"/></svg>
                            <input id="nis" name="nis" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="15" required value="{{ old('nis') }}" oninput="this.value = this.value.replace(/\D/g, '')" placeholder="Masukkan NIS"
                                   class="w-full border-0 bg-transparent py-3.5 text-sm text-white outline-none placeholder:text-green-300/60 focus:ring-0">
                        </div>
                    </div>

                    <div>
                        <label for="kelas_id" class="mb-1.5 block text-sm font-semibold text-green-100">Kelas</label>
                        <div class="input-modern rounded-xl border border-white/15 bg-[#0B4744]/90 px-3">
                            <select id="kelas_id" name="kelas_id" required class="w-full border-0 bg-transparent py-3.5 text-sm text-white outline-none focus:ring-0">
                                <option value="" class="bg-[#073836]">Pilih kelas</option>
                                @foreach ($kelas as $item)
                                    <option value="{{ $item->id }}" class="bg-[#073836]" @selected(old('kelas_id') == $item->id)>{{ $item->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="nama" class="mb-1.5 block text-sm font-semibold text-green-100">Nama Lengkap</label>
                    <div class="input-modern flex items-center gap-3 rounded-xl border border-white/15 bg-white/[.06] px-4">
                        <svg class="h-5 w-5 flex-shrink-0 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        <input id="nama" name="nama" type="text" maxlength="255" required value="{{ old('nama') }}" placeholder="Nama sesuai data sekolah"
                               class="w-full border-0 bg-transparent py-3.5 text-sm text-white outline-none placeholder:text-green-300/60 focus:ring-0">
                    </div>
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-green-100">Password</label>
                    <div class="input-modern flex items-center gap-3 rounded-xl border border-white/15 bg-white/[.06] px-4">
                        <svg class="h-5 w-5 flex-shrink-0 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                        <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Minimal 6 karakter"
                               class="w-full border-0 bg-transparent py-3.5 text-sm text-white outline-none placeholder:text-green-300/60 focus:ring-0">
                        <button type="button" data-toggle-pw="password" aria-label="Tampilkan password" aria-pressed="false" class="flex-shrink-0 rounded-md p-1 text-green-200 transition-colors hover:text-yellow-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-300">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-green-100">Konfirmasi Password</label>
                    <div class="input-modern flex items-center gap-3 rounded-xl border border-white/15 bg-white/[.06] px-4">
                        <svg class="h-5 w-5 flex-shrink-0 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286Z"/></svg>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi password"
                               class="w-full border-0 bg-transparent py-3.5 text-sm text-white outline-none placeholder:text-green-300/60 focus:ring-0">
                        <button type="button" data-toggle-pw="password_confirmation" aria-label="Tampilkan konfirmasi password" aria-pressed="false" class="flex-shrink-0 rounded-md p-1 text-green-200 transition-colors hover:text-yellow-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-300">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" id="regSubmitBtn" class="reg-submit mt-2 flex w-full items-center justify-center gap-2.5 rounded-xl bg-gradient-to-r from-[#F6D774] to-[#D99A2B] py-4 font-bold text-green-950 shadow-lg shadow-black/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-green-900">
                    <svg id="regSpinner" class="hidden h-5 w-5" style="animation: regSpin 800ms linear infinite;" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/><path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    <span id="regBtnLabel">Daftar</span>
                    <svg id="regBtnArrow" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </form>

            <div class="reg-rise d3 mt-5 space-y-3 text-center">
                <p class="text-sm text-green-100">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-yellow-300 underline underline-offset-4 hover:text-yellow-200">Masuk di sini</a></p>
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 rounded text-sm font-semibold text-green-100 transition-colors hover:text-yellow-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-300"><span aria-hidden="true">&larr;</span> Kembali ke halaman utama</a>
            </div>
        </div>
    </section>
</div>
</main>

<p class="relative z-10 mx-auto max-w-7xl px-6 pb-6 text-center text-xs text-green-300/70 sm:px-12 lg:absolute lg:bottom-6 lg:left-1/2 lg:w-full lg:-translate-x-1/2 lg:pb-0 lg:text-left">&copy; {{ date('Y') }} SMK Negeri 11 Bandung &middot; Sistem Informasi Layanan Bimbingan Konseling</p>

<script>
    const EYE_SHOW = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>';
    const EYE_HIDE = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>';

    document.querySelectorAll('[data-toggle-pw]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.togglePw);
            const svg = btn.querySelector('svg');
            if (!input || !svg) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            svg.innerHTML = show ? EYE_SHOW : EYE_HIDE;
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        });
    });

    const registerForm = document.getElementById('registerForm');
    const regSubmitBtn = document.getElementById('regSubmitBtn');
    function resetRegSubmit() {
        if (!regSubmitBtn) return;
        regSubmitBtn.disabled = false;
        document.getElementById('regBtnLabel').textContent = 'Daftar';
        document.getElementById('regSpinner').classList.add('hidden');
        document.getElementById('regBtnArrow').classList.remove('hidden');
    }
    registerForm?.addEventListener('submit', () => {
        if (!regSubmitBtn) return;
        regSubmitBtn.disabled = true;
        document.getElementById('regBtnLabel').textContent = 'Mendaftar…';
        document.getElementById('regSpinner').classList.remove('hidden');
        document.getElementById('regBtnArrow').classList.add('hidden');
    });
    window.addEventListener('pageshow', resetRegSubmit);
</script>

</body>
</html>
