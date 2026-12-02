@extends('layouts.admin')
@section('page-title', 'Dashboard')

@section('content')
@once
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&display=swap">
@endonce
<style>
    /* ============ TOKENS ============ */
    .admin-dashboard {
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

    /* ============ SATU URUTAN MASUK SAAT HALAMAN DIMUAT ============ */
    @keyframes dash-rise {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: none; }
    }
    .admin-dashboard [data-reveal] {
        animation: dash-rise .7s var(--ease-out) backwards;
        animation-delay: calc(var(--i, 0) * 85ms);
    }

    /* ============ KARTU DASAR ============ */
    .admin-dashboard .dash-card {
        position: relative;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--shadow-rest);
    }
    .admin-dashboard .panel { padding: 1.5rem; }
    .admin-dashboard .panel-title { font-size: 1rem; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }
    .admin-dashboard .panel-sub   { font-size: .8125rem; color: var(--muted); }

    .admin-dashboard .link-more {
        display: inline-flex; align-items: center; gap: .25rem;
        font-size: .875rem; font-weight: 600; color: var(--teal-700);
        border-radius: 8px; padding: .25rem .5rem; margin: -.25rem -.5rem;
        transition: background-color .25s ease, color .25s ease;
    }
    .admin-dashboard .link-more svg { transition: transform .35s var(--ease-out); }
    .admin-dashboard .link-more:hover { background: var(--teal-50); color: var(--teal-900); }
    .admin-dashboard .link-more:hover svg { transform: translateX(3px); }

    /* ============ BANNER (SOFT TINT — selaras dengan Dashboard Guru BK) ============ */
    .admin-dashboard .hero {
        isolation: isolate;
        border: 1px solid #C7D8D6;
        color: #0B2624;
        background:
            linear-gradient(90deg, transparent, rgba(232, 191, 82, .65), transparent) top / 100% 1px no-repeat,
            radial-gradient(520px circle at 92% 14%, rgba(22, 130, 125, .10), transparent 66%),
            linear-gradient(135deg, #fff 0%, #F5FBFA 56%, #EAF5F3 100%);
        box-shadow: 0 1px 2px rgba(15, 92, 89, .05), 0 20px 48px -28px rgba(15, 92, 89, .30);
    }
    .admin-dashboard .hero::before { display: none; }
    .admin-dashboard .hero::after {
        content: ''; position: absolute; right: -140px; top: -190px; width: 520px; height: 520px; z-index: -1;
        border-radius: 50%; pointer-events: none;
        background: repeating-radial-gradient(circle, transparent 0 79px, rgba(22, 130, 125, .11) 79px 80px);
    }
    @keyframes orb-drift {
        0%, 100% { transform: translate3d(0,0,0) scale(1); }
        50%      { transform: translate3d(-24px, 14px, 0) scale(1.08); }
    }
    .admin-dashboard .hero-orb {
        position: absolute; right: -60px; top: -80px; width: 260px; height: 260px; z-index: -1;
        border-radius: 50%; pointer-events: none;
        background: radial-gradient(circle at 35% 35%, rgba(232, 191, 82, .16), rgba(232, 191, 82, 0) 70%);
        animation: orb-drift 14s ease-in-out infinite;
    }
    .admin-dashboard .hero h2 {
        font-family: 'Bricolage Grotesque', 'Manrope', ui-sans-serif, system-ui, sans-serif;
        letter-spacing: -.025em;
        color: #0B2624;
    }
    .admin-dashboard .hero-date {
        display: inline-block; padding: .28rem .85rem; border: 1px solid #B3D9D4; border-radius: 999px;
        background: #EEF7F6; color: #0F5C59; font-size: .8125rem; font-weight: 600;
    }
    .admin-dashboard .hero-year {
        border: 1px solid #EBD3A0; background: #FBEFD5; color: #7A4E08;
    }
    .admin-dashboard .hero-btn-primary {
        border: 1px solid transparent; color: #fff;
        background: linear-gradient(135deg, #16827D, #0F5C59);
        box-shadow: 0 12px 24px -14px rgba(15, 92, 89, .85);
    }
    .admin-dashboard .hero-btn-primary:hover { filter: brightness(1.06); }
    .admin-dashboard .hero-btn-ghost {
        border: 1.5px solid #C7D8D6; background: #fff; color: #364F4E;
    }
    .admin-dashboard .hero-btn-ghost:hover {
        border-color: #16827D; background: #EEF7F6; color: #0F5C59;
    }

    @keyframes live-ping {
        0%   { box-shadow: 0 0 0 0 rgba(217,154,43,.55); }
        100% { box-shadow: 0 0 0 8px rgba(217,154,43,0); }
    }
    .admin-dashboard .live-dot { width: 7px; height: 7px; border-radius: 50%; background: #D99A2B; animation: live-ping 2s ease-out infinite; }

    .admin-dashboard .dash-btn {
        transition: transform .3s var(--ease-out), background-color .25s ease, box-shadow .3s ease;
    }
    .admin-dashboard .dash-btn svg { transition: transform .35s var(--ease-out); }
    .admin-dashboard .dash-btn:hover { transform: translateY(-2px); }
    .admin-dashboard .dash-btn:hover svg { transform: scale(1.12) rotate(-6deg); }
    .admin-dashboard .dash-btn:active { transform: translateY(0); }
    .admin-dashboard .dash-btn-solid:hover { box-shadow: 0 10px 22px -8px rgba(0,0,0,.45); }

    /* ============ KARTU STATISTIK ============ */
    .admin-dashboard .stat-card {
        display: block; padding: 1.4rem 1.4rem 1.25rem; overflow: hidden; isolation: isolate;
        transition: transform .45s var(--ease-out), box-shadow .45s var(--ease-out), border-color .3s ease;
    }
    /* sorotan yang mengikuti kursor */
    .admin-dashboard .stat-card::before {
        content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none;
        background: radial-gradient(240px circle at var(--mx, 85%) var(--my, 0%), rgba(22,130,125,.13), transparent 70%);
        opacity: 0; transition: opacity .35s ease;
    }
    /* garis aksen atas */
    .admin-dashboard .stat-card::after {
        content: ''; position: absolute; left: 0; right: 0; top: 0; height: 3px; z-index: 1;
        background: linear-gradient(90deg, var(--teal-700), var(--amber));
        transform: scaleX(0); transform-origin: left; transition: transform .6s var(--ease-out);
    }
    .admin-dashboard .stat-card:hover,
    .admin-dashboard .stat-card:focus-visible { transform: translateY(-5px); box-shadow: var(--shadow-hover); border-color: var(--line-strong); }
    .admin-dashboard .stat-card:hover::before,
    .admin-dashboard .stat-card:focus-visible::before { opacity: 1; }
    .admin-dashboard .stat-card:hover::after,
    .admin-dashboard .stat-card:focus-visible::after { transform: scaleX(1); }
    .admin-dashboard .stat-card:focus-visible { outline: 3px solid #D99A2B; outline-offset: 3px; }

    .admin-dashboard .stat-label { font-size: .875rem; font-weight: 600; color: var(--muted); }
    .admin-dashboard .stat-icon {
        display: flex; height: 2.5rem; width: 2.5rem; align-items: center; justify-content: center;
        border-radius: 12px; background: var(--teal-50); color: var(--teal-900);
        transition: background-color .35s ease, color .35s ease, transform .5s var(--ease-out);
    }
    .admin-dashboard .stat-card:hover .stat-icon { background: var(--teal-900); color: #fff; transform: rotate(-8deg) scale(1.08); }
    .admin-dashboard .stat-value {
        margin-top: 1rem; font-size: 2.5rem; line-height: 1; font-weight: 800; color: var(--ink);
        letter-spacing: -.04em; font-variant-numeric: tabular-nums;
    }
    .admin-dashboard .stat-caption { margin-top: .4rem; font-size: .875rem; color: var(--muted); }
    .admin-dashboard .stat-mark {
        position: absolute; right: -14px; bottom: -18px; z-index: -1; color: var(--teal-700); opacity: .05;
        transition: transform .7s var(--ease-out), opacity .4s ease;
    }
    .admin-dashboard .stat-card:hover .stat-mark { transform: translate(-6px,-6px) rotate(-6deg) scale(1.06); opacity: .09; }

    .admin-dashboard .stat-foot {
        margin-top: 1rem; padding-top: .85rem; border-top: 1px dashed var(--line);
        display: flex; align-items: center; justify-content: space-between; gap: .5rem;
    }
    .admin-dashboard .chip {
        display: inline-flex; align-items: center; gap: .3rem; border-radius: 999px;
        padding: .2rem .6rem; font-size: .75rem; font-weight: 600;
    }
    .admin-dashboard .chip--up   { background: #DFF2EF; color: #0F6B66; }
    .admin-dashboard .chip--down { background: #FBEFD5; color: var(--amber-ink); }
    .admin-dashboard .chip--flat { background: #EEF2F1; color: #4A6665; }
    .admin-dashboard .stat-go {
        display: inline-flex; align-items: center; gap: .2rem; font-size: .75rem; font-weight: 600; color: var(--teal-700);
        opacity: 0; transform: translateX(-6px); transition: opacity .3s ease, transform .4s var(--ease-out);
    }
    .admin-dashboard .stat-card:hover .stat-go,
    .admin-dashboard .stat-card:focus-visible .stat-go { opacity: 1; transform: none; }

    /* ============ BARIS DAFTAR ============ */
    .admin-dashboard .dash-row {
        position: relative; display: flex; align-items: center; gap: .85rem;
        padding: .75rem .6rem; border-radius: 14px;
        transition: background-color .25s ease, transform .35s var(--ease-out);
    }
    .admin-dashboard .dash-row::before {
        content: ''; position: absolute; left: 0; top: 22%; bottom: 22%; width: 3px; border-radius: 3px;
        background: var(--teal-700); transform: scaleY(0); transition: transform .35s var(--ease-out);
    }
    .admin-dashboard .dash-row:hover { background: var(--teal-50); transform: translateX(3px); }
    .admin-dashboard .dash-row:hover::before { transform: scaleY(1); }
    .admin-dashboard .dash-row:focus-visible { outline: 3px solid #D99A2B; outline-offset: -3px; z-index: 1; }
    .admin-dashboard .dash-sep { height: 1px; margin: 0 .6rem; background: linear-gradient(90deg, transparent, var(--line) 20%, var(--line) 80%, transparent); }

    .admin-dashboard .avatar {
        display: flex; height: 2.6rem; width: 2.6rem; flex-shrink: 0; align-items: center; justify-content: center;
        border-radius: 50%; color: #fff; font-size: .875rem; font-weight: 700;
        background: linear-gradient(135deg, #16827D, #0B4B48);
        box-shadow: 0 0 0 3px #fff, 0 0 0 4px var(--teal-100);
        transition: transform .45s var(--ease-out), box-shadow .3s ease;
    }
    .admin-dashboard .dash-row:hover .avatar { transform: scale(1.08) rotate(-4deg); box-shadow: 0 0 0 3px #fff, 0 0 0 5px var(--amber); }
    .admin-dashboard .row-name { font-size: .875rem; font-weight: 700; color: var(--ink); }
    .admin-dashboard .row-meta { font-size: .75rem; color: var(--muted); }
    .admin-dashboard .row-chevron { flex-shrink: 0; color: var(--muted); opacity: .4; transition: transform .35s var(--ease-out), opacity .25s ease; }
    .admin-dashboard .dash-row:hover .row-chevron { opacity: .9; transform: translateX(4px); }

    /* ============ EMPTY STATE ============ */
    @keyframes ring-pulse {
        0%   { box-shadow: 0 0 0 0 rgba(22,130,125,.28); }
        100% { box-shadow: 0 0 0 14px rgba(22,130,125,0); }
    }
    .admin-dashboard .empty-icon {
        display: flex; height: 2.9rem; width: 2.9rem; align-items: center; justify-content: center;
        border-radius: 50%; background: var(--teal-100); color: var(--teal-900); animation: ring-pulse 2.4s ease-out infinite;
    }
    .admin-dashboard .btn-fill {
        display: inline-flex; align-items: center; gap: .4rem; border-radius: 10px; padding: .55rem .9rem;
        font-size: .75rem; font-weight: 700; color: #fff; background: linear-gradient(135deg, #16827D, #0F5C59);
        transition: transform .3s var(--ease-out), box-shadow .3s ease;
    }
    .admin-dashboard .btn-fill:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -8px rgba(15,92,89,.6); }
    .admin-dashboard .btn-fill:focus-visible { outline: 3px solid #D99A2B; outline-offset: 2px; }

    /* ============ GRAFIK SEBARAN ============ */
    .admin-dashboard .bar-item { padding: .5rem .75rem; margin: 0 -.75rem; border-radius: 12px; transition: background-color .25s ease; }
    .admin-dashboard .bar-item:hover { background: var(--teal-50); }
    .admin-dashboard .bar-track { height: 10px; width: 100%; overflow: hidden; border-radius: 999px; background: #E9F0EF; }
    .admin-dashboard .bar-fill {
        position: relative; height: 100%; border-radius: 999px; overflow: hidden;
        background: linear-gradient(90deg, #16827D, #26A69A);
        transform-origin: left center;
    }
    .admin-dashboard .bar-fill--top { background: linear-gradient(90deg, #E0A92A, #F3D775); }
    .admin-dashboard .bar-fill::after {
        content: ''; position: absolute; inset: 0;
        background: linear-gradient(100deg, transparent 30%, rgba(255,255,255,.55) 50%, transparent 70%);
        transform: translateX(-120%);
    }
    .admin-dashboard .top-badge {
        margin-left: .4rem; border-radius: 999px; padding: .1rem .45rem; font-size: .75rem; font-weight: 700;
        background: #FBEFD5; color: var(--amber-ink);
    }

    @keyframes bar-grow { from { transform: scaleX(0); } to { transform: scaleX(1); } }
    @keyframes bar-shine { to { transform: translateX(120%); } }
    /* Bar hanya disembunyikan kalau JS aktif, jadi tetap terlihat tanpa JS */
    .admin-dashboard.dash-js .bar-fill { transform: scaleX(0); }
    .admin-dashboard.dash-js .bars-in .bar-fill {
        animation: bar-grow 1.1s var(--ease-out) forwards;
        animation-delay: calc(var(--b, 0) * 70ms + 150ms);
    }
    .admin-dashboard.dash-js .bars-in .bar-fill::after {
        animation: bar-shine 1.2s ease-out forwards;
        animation-delay: calc(var(--b, 0) * 70ms + 900ms);
    }

    /* ============ BARIS BAWAH: SEBARAN + RASIO ============ */
    .admin-dashboard .dash-split { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
    @media (min-width: 1024px) { .admin-dashboard .dash-split { grid-template-columns: 2fr 1fr; } }
    @keyframes ring-draw { from { stroke-dashoffset: 326.73; } }
    .admin-dashboard .ratio-ring { animation: ring-draw 1.3s var(--ease-out) .35s backwards; }
    .admin-dashboard .ratio-status {
        display: inline-flex; align-items: center; gap: .4rem; border-radius: 999px; padding: .3rem .75rem;
        font-size: .75rem; font-weight: 700;
    }
    .admin-dashboard .ratio-status--ok   { background: #DFF2EF; color: #0F6B66; }
    .admin-dashboard .ratio-status--warn { background: #FBEFD5; color: var(--amber-ink); }

    /* ============ MENANGKAN ATURAN GLOBAL LAYOUT (.admin-content a[href]) ============ */
    .admin-content > .admin-dashboard { animation: none; }
    .admin-content .admin-dashboard a[href].stat-card { transition: transform .45s var(--ease-out), box-shadow .45s var(--ease-out), border-color .3s ease; }
    .admin-content .admin-dashboard a[href].stat-card:hover,
    .admin-content .admin-dashboard a[href].stat-card:focus-visible { box-shadow: var(--shadow-hover); }
    .admin-content .admin-dashboard a[href].dash-row { transition: background-color .25s ease, transform .35s var(--ease-out); }
    .admin-content .admin-dashboard a[href].dash-row:hover,
    .admin-content .admin-dashboard a[href].link-more:hover { box-shadow: none; }
    .admin-content .admin-dashboard a[href].link-more { transition: background-color .25s ease, color .25s ease; }
    .admin-content .admin-dashboard a[href].dash-btn { transition: transform .3s var(--ease-out), background-color .25s ease, box-shadow .3s ease; }
    .admin-content .admin-dashboard a[href].dash-btn:not(.dash-btn-solid):hover { box-shadow: none; }
    .admin-content .admin-dashboard a[href].dash-btn-solid:hover { box-shadow: 0 10px 22px -8px rgba(0,0,0,.45); }
    .admin-content .admin-dashboard a[href].btn-fill { transition: transform .3s var(--ease-out), box-shadow .3s ease; }
    .admin-content .admin-dashboard a[href].btn-fill:hover { box-shadow: 0 10px 20px -8px rgba(15,92,89,.6); }

    /* ============ AKSESIBILITAS: KURANGI GERAK ============ */
    @media (prefers-reduced-motion: reduce) {
        .admin-dashboard *, .admin-dashboard *::before, .admin-dashboard *::after {
            animation: none !important; transition-duration: .01ms !important;
        }
        .admin-dashboard [data-reveal] { opacity: 1; transform: none; }
        .admin-dashboard.dash-js .bar-fill { transform: none; }
    }
</style>

<div class="admin-dashboard">

<!-- ==================== BANNER ==================== -->
<section class="hero relative overflow-hidden rounded-3xl px-6 py-7 md:px-9 mb-8" data-reveal>
    <span class="hero-orb" aria-hidden="true"></span>
    <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <span class="hero-date">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </span>
            <h2 class="mt-3 text-3xl md:text-4xl font-extrabold leading-tight">Selamat datang, {{ session('name', 'Admin') }}</h2>

            <div class="mt-3 flex flex-wrap items-center gap-2 text-sm">
                <span class="text-[#56706E] font-medium">Tahun ajaran aktif</span>

                @if($tahunAktif)
                    <span class="hero-year inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-bold">
                        <span class="live-dot" aria-hidden="true"></span>
                        {{ $tahunAktif->tahun }} &middot; Semester {{ $tahunAktif->semester }}
                    </span>
                @else
                    <span class="hero-year inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        Belum diatur
                    </span>
                    <a href="{{ route('admin.tahun-ajaran.index') }}" class="dash-btn rounded-full px-3 py-1 text-xs font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#16827D]" style="background:#0F5C59; color:#fff;">
                        Atur sekarang
                    </a>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.siswa.index') }}" class="dash-btn hero-btn-primary inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#16827D]">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>
                </svg>
                Kelola siswa
            </a>

            <a href="{{ route('admin.gurubk.create') }}" class="dash-btn hero-btn-ghost inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#16827D]">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>
                </svg>
                Tambah guru BK
            </a>

            <a href="{{ route('admin.guru-bk-kelas.index') }}" class="dash-btn hero-btn-ghost inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#16827D]">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                </svg>
                Pembagian guru BK
            </a>
        </div>
    </div>
</section>

<!-- ==================== STATISTIK ==================== -->
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3 mb-8">
    @php
        $stats = [
            ['label' => 'Total siswa', 'value' => $totalSiswa, 'route' => 'admin.siswa.index', 'caption' => 'Terdaftar aktif', 'trend' => isset($siswaTrend) ? $siswaTrend : 'Tren belum tersedia', 'up' => isset($siswaTrend) ? true : null, 'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
            ['label' => 'Guru BK', 'value' => $totalGuru, 'route' => 'admin.gurubk.index', 'caption' => 'Pembimbing aktif', 'trend' => isset($guruTrend) ? $guruTrend : 'Tren belum tersedia', 'up' => null, 'icon' => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>'],
            ['label' => 'Total kelas', 'value' => $totalKelas, 'route' => 'admin.kelas.index', 'caption' => 'Rombongan belajar', 'trend' => isset($kelasTrend) ? $kelasTrend : 'Tren belum tersedia', 'up' => null, 'icon' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/><path d="M3 9h6"/>'],
        ];
    @endphp

    @foreach($stats as $s)
        <a href="{{ route($s['route']) }}" class="dash-card stat-card" data-reveal style="--i: {{ $loop->iteration }};">
            <svg class="stat-mark" xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $s['icon'] !!}</svg>

            <div class="flex items-start justify-between">
                <span class="stat-label">{{ $s['label'] }}</span>
                <span class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $s['icon'] !!}</svg>
                </span>
            </div>

            <p class="stat-value" data-count="{{ (int) $s['value'] }}">{{ $s['value'] }}</p>
            <p class="stat-caption">{{ $s['caption'] }}</p>

            <div class="stat-foot">
                <span class="chip {{ $s['up'] === true ? 'chip--up' : ($s['up'] === false ? 'chip--down' : 'chip--flat') }}">
                    @if($s['up'] === true)
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7"/><path d="M7 7h10v10"/></svg>
                    @elseif($s['up'] === false)
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7l10 10"/><path d="M17 7v10H7"/></svg>
                    @endif
                    {{ $s['trend'] }}
                </span>
                <span class="stat-go">
                    Buka
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                </span>
            </div>
        </a>
    @endforeach
</div>

<!-- ==================== DATA TERBARU (DINAMIS) ==================== -->
<div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-6">

    <!-- Siswa Terbaru -->
    <div class="dash-card panel" data-reveal style="--i: 4;">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="panel-title">Siswa terbaru</h3>
                <p class="panel-sub">Baru saja didaftarkan</p>
            </div>
            <a href="{{ route('admin.siswa.index') }}" class="link-more focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]">
                Lihat semua
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
            </a>
        </div>
        <div class="flex flex-col">
            @forelse($siswaTerbaru ?? [] as $siswa)
                <a href="{{ route('admin.siswa.edit', $siswa->id ?? 0) }}" class="dash-row">
                    <span class="avatar">{{ strtoupper(substr($siswa->nama ?? 'S', 0, 1)) }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="row-name truncate">{{ $siswa->nama }}</p>
                        <p class="row-meta truncate">NIS {{ $siswa->nis }} · {{ $siswa->kelas->nama ?? 'Belum ada kelas' }}</p>
                    </div>
                    <svg class="row-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                </a>
                @if(!$loop->last)<div class="dash-sep"></div>@endif
            @empty
                <p class="py-6 text-center text-sm" style="color:var(--muted);">Belum ada siswa terdaftar.</p>
            @endforelse
        </div>
    </div>

    <!-- Guru BK -->
    <div class="dash-card panel flex flex-col" data-reveal style="--i: 5;">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="panel-title">Guru BK terdaftar</h3>
                <p class="panel-sub">Pembimbing yang aktif</p>
            </div>
            <a href="{{ route('admin.gurubk.index') }}" class="link-more focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]">
                Lihat semua
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
            </a>
        </div>
        <div class="flex flex-1 flex-col">
            @foreach($guruList ?? [] as $guru)
                <a href="{{ route('admin.gurubk.edit', $guru->id ?? 0) }}" class="dash-row">
                    <span class="avatar">{{ strtoupper(substr($guru->nama ?? 'G', 0, 1)) }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="row-name truncate">{{ $guru->nama }}</p>
                        <p class="row-meta truncate">NIP {{ $guru->nip }} · {{ $guru->email ?? '-' }}</p>
                    </div>
                    <svg class="row-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                </a>
                @if(!$loop->last)<div class="dash-sep"></div>@endif
            @endforeach

            @if(count($guruList ?? []) < 2)
                <div class="mt-auto flex flex-col items-center justify-center rounded-2xl border border-dashed px-4 py-8 text-center" style="border-color:var(--line-strong); background:linear-gradient(180deg,#F7FBFA,#EEF7F6);">
                    <span class="empty-icon mb-3">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                    </span>
                    <p class="text-sm font-bold" style="color:var(--ink);">Butuh guru BK tambahan?</p>
                    <p class="mt-1 text-xs" style="color:var(--muted);">Rasio ideal 1 guru BK : 150 siswa.</p>
                    <a href="{{ route('admin.gurubk.create') }}" class="btn-fill mt-4">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Tambah guru BK
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- ==================== SEBARAN SISWA PER KELAS + RASIO ==================== -->
<div class="dash-split">
<div class="dash-card panel" data-reveal style="--i: 6;">
    <div class="mb-4 flex items-center justify-between gap-4">
        <div>
            <h3 class="panel-title">Sebaran siswa per kelas</h3>
            <p class="panel-sub">Distribusi siswa aktif tiap rombongan belajar</p>
        </div>
        <a href="{{ route('admin.kelas.index') }}" class="link-more focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]">
            Kelola kelas
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
        </a>
    </div>

    @php
        $maxSiswa  = max(1, (int) $kelasList->max('siswas_count'));
        $jumlahMax = $kelasList->where('siswas_count', $maxSiswa)->count();
    @endphp
    <div class="grid grid-cols-1 gap-x-10 gap-y-1 md:grid-cols-2" id="bars">
        @forelse($kelasList as $kelas)
            @php
                $jumlahSiswa = (int) $kelas->siswas_count;
                $persen = round(($jumlahSiswa / $maxSiswa) * 100);
                $kosong = $jumlahSiswa === 0;
                $tertinggi = $jumlahMax === 1 && $jumlahSiswa === $maxSiswa;
            @endphp
            <div class="bar-item">
                <div class="mb-2 flex items-center justify-between text-sm">
                    <span class="font-semibold" style="color: {{ $kosong ? 'var(--faint)' : 'var(--ink)' }};">
                        {{ $kelas->nama }}
                        @if($tertinggi)<span class="top-badge">Terbanyak</span>@endif
                    </span>
                    <span class="font-semibold" style="color: {{ $kosong ? 'var(--faint)' : 'var(--teal-700)' }};">{{ $jumlahSiswa }} siswa</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill {{ $tertinggi ? 'bar-fill--top' : '' }}" style="--b: {{ $loop->index }}; width: {{ max($persen, $kosong ? 0 : 4) }}%; {{ $kosong ? 'background:transparent;' : '' }}"></div>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center gap-2 py-10 text-center md:col-span-2">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-8 h-8" style="color:var(--line-strong);" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                <p class="text-sm" style="color:var(--muted);">Belum ada data kelas</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Rasio guru BK : siswa -->
@php
    $rasioIdeal  = 150;
    $rasioRata   = ($totalGuru ?? 0) > 0 ? (int) round(($totalSiswa ?? 0) / $totalGuru) : null;
    $rasioPersen = $rasioRata === null ? 0 : min(100, round($rasioRata / $rasioIdeal * 100));
    $rasioLebih  = $rasioRata !== null && $rasioRata > $rasioIdeal;
@endphp
<div class="dash-card panel flex flex-col" data-reveal style="--i: 7;">
    <h3 class="panel-title">Rasio guru BK</h3>
    <p class="panel-sub">Rata-rata siswa untuk setiap guru BK</p>

    <div class="flex flex-1 flex-col items-center justify-center py-5">
        <div class="relative" style="height: 10rem; width: 10rem;">
            <svg viewBox="0 0 120 120" style="height:100%; width:100%; transform: rotate(-90deg);" role="img" aria-label="Rasio {{ $rasioRata ?? 0 }} siswa per guru BK dari batas ideal {{ $rasioIdeal }}">
                <circle cx="60" cy="60" r="52" fill="none" stroke="#E9F0EF" stroke-width="10"/>
                <circle class="ratio-ring" cx="60" cy="60" r="52" fill="none" stroke="{{ $rasioLebih ? '#D99A2B' : '#16827D' }}" stroke-width="10" stroke-linecap="round" stroke-dasharray="326.73" stroke-dashoffset="{{ round(326.73 * (1 - $rasioPersen / 100), 2) }}"/>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="stat-value" style="margin-top:0; font-size:2.25rem;">{{ $rasioRata ?? '–' }}</span>
                <span class="panel-sub">siswa / guru</span>
            </div>
        </div>

        @if($rasioRata === null)
            <span class="ratio-status ratio-status--warn mt-5">Belum ada guru BK</span>
        @elseif($rasioLebih)
            <span class="ratio-status ratio-status--warn mt-5">Melebihi batas ideal</span>
        @else
            <span class="ratio-status ratio-status--ok mt-5">Dalam batas ideal</span>
        @endif
        <p class="panel-sub mt-2 text-center">Batas ideal 1 guru BK : {{ $rasioIdeal }} siswa</p>
    </div>
</div>
</div><!-- /dash-split -->
</div>

<script>
(function () {
    var root = document.querySelector('.admin-dashboard');
    if (!root) return;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    root.classList.add('dash-js');

    /* 1. Angka statistik naik dari 0 */
    var fmt = new Intl.NumberFormat('id-ID');
    root.querySelectorAll('[data-count]').forEach(function (el, i) {
        var target = parseInt(el.getAttribute('data-count'), 10);
        if (isNaN(target) || reduce) return;
        var start = null, dur = 1300, delay = 250 + i * 90;
        el.textContent = '0';
        function tick(ts) {
            if (start === null) start = ts;
            var p = Math.min((ts - start) / dur, 1);
            el.textContent = fmt.format(Math.round(target * (1 - Math.pow(1 - p, 4))));
            if (p < 1) requestAnimationFrame(tick);
        }
        setTimeout(function () { requestAnimationFrame(tick); }, delay);
    });

    /* 2. Sorotan mengikuti kursor pada kartu statistik */
    if (window.matchMedia('(hover: hover)').matches && !reduce) {
        root.querySelectorAll('.stat-card').forEach(function (card) {
            card.addEventListener('pointermove', function (e) {
                var r = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                card.style.setProperty('--my', (e.clientY - r.top) + 'px');
            });
        });
    }

    /* 3. Grafik batang terisi saat masuk layar */
    var bars = document.getElementById('bars');
    if (bars) {
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) { bars.classList.add('bars-in'); io.disconnect(); }
                });
            }, { threshold: 0.25 });
            io.observe(bars);
        } else {
            bars.classList.add('bars-in');
        }
    }
})();
</script>
@endsection