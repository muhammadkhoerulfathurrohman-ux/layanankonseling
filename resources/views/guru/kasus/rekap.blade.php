@extends('layouts.guru')
@section('title', 'Rekap dan Statistik Layanan')
@section('page-title', 'Rekap dan Statistik')

@section('content')
@php
    $tab = request('tab', 'overview');
    $filterStatus = request('status', 'terjadwal');
    $filterJenis  = request('jenis', '');
    $filterDari   = request('dari', '');
    $filterSampai = request('sampai', '');
@endphp
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Instrument+Sans:wght@400;500;600&display=swap">
<style>
    @media print {
        aside, .guru-header, .no-print { display: none !important; }
        main { margin-left: 0 !important; padding: 0 !important; }
        body, .guru-dashboard-bg { background: #fff !important; }
        .guru-dashboard-bg { padding: 0 !important; }
        .guru-banner, .guru-banner * { color: #0B2F2D !important; background: #fff !important; box-shadow: none !important; }
        .guru-banner::after { display: none !important; }
        .guru-shell-card, .dash-card { box-shadow: none !important; break-inside: avoid; }
        .rk-hero, .rk-hero * { color: #0B2F2D !important; background: #fff !important; box-shadow: none !important; }
        .rk-hero::before, .rk-hero::after, .rk-orb, .guru-banner::before { display: none !important; }
        [data-reveal], .rk-row { animation: none !important; }
    }

    /* Gaya rekap disamakan dengan perencanaan, jurnal & kasus */
    .rk { --ease-out: cubic-bezier(.22, 1, .36, 1); --teal-50: #EEF7F6; --line: #DCE7E5; --shadow-rest: 0 1px 2px rgba(15,92,89,.05), 0 10px 30px -14px rgba(15,92,89,.20); }
    @keyframes rk-rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    @keyframes rk-row  { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    @keyframes rk-orb  { 0%, 100% { transform: translate3d(0,0,0) scale(1); } 50% { transform: translate3d(-24px,14px,0) scale(1.08); } }
    @keyframes rk-ring { 0% { box-shadow: 0 0 0 0 rgba(22,130,125,.28); } 100% { box-shadow: 0 0 0 14px rgba(22,130,125,0); } }
    .rk [data-reveal] { animation: rk-rise .7s var(--ease-out) backwards; animation-delay: calc(var(--i, 0) * 85ms); }
    .rk .dash-card { position: relative; background: #fff; border: 1px solid var(--line); border-radius: 20px; box-shadow: var(--shadow-rest); transition: transform .35s var(--ease-out), box-shadow .35s var(--ease-out), border-color .3s ease; }
    .rk .dash-card:hover:not(.stat-card) { border-color: rgba(22,130,125,.3); box-shadow: 0 2px 4px rgba(15,92,89,.06), 0 24px 42px -20px rgba(15,92,89,.30); }

    /* Kepala */
    .rk .rk-hero { position: relative; isolation: isolate; overflow: hidden; border-radius: 20px; box-shadow: 0 24px 50px -24px rgba(5,47,45,.65); }
    .rk .rk-hero > div { position: relative; z-index: 1; }
    .rk .rk-hero::before { content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none;
        background: linear-gradient(90deg, transparent, rgba(232,191,82,.6), transparent) top / 100% 1px no-repeat,
            radial-gradient(60% 120% at 100% 0%, rgba(232,191,82,.20), transparent 60%),
            radial-gradient(50% 100% at 0% 100%, rgba(22,130,125,.45), transparent 65%),
            linear-gradient(135deg, #052F2D 0%, #0A4744 55%, #0F5C59 100%); }
    .rk .rk-hero::after { content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none; opacity: .07;
        background-image: linear-gradient(rgba(255,255,255,.8) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.8) 1px, transparent 1px);
        background-size: 48px 48px; -webkit-mask-image: linear-gradient(100deg, transparent 25%, #000 100%); mask-image: linear-gradient(100deg, transparent 25%, #000 100%); }
    .rk .rk-orb { position: absolute; right: -70px; top: -90px; width: 280px; height: 280px; border-radius: 50%; pointer-events: none; z-index: 0;
        background: radial-gradient(circle at 35% 35%, rgba(243,215,117,.32), rgba(243,215,117,0) 70%); animation: rk-orb 14s ease-in-out infinite; }
    .rk .rk-eyebrow { display: inline-flex; align-items: center; gap: .5rem; border-radius: 999px; padding: .25rem .75rem; font-size: .8125rem; font-weight: 600; color: #F3D775; background: rgba(232,191,82,.16); border: 1px solid rgba(232,191,82,.28); }
    .rk .rk-eyebrow i { width: 6px; height: 6px; border-radius: 50%; background: #F3D775; }
    .rk .rk-btn-glass { border-radius: 12px; border: 1px solid rgba(255,255,255,.25); background: rgba(255,255,255,.10); backdrop-filter: blur(4px); transition: transform .3s var(--ease-out), background-color .25s ease; }
    .rk .rk-btn-glass:hover { transform: translateY(-2px); background: rgba(255,255,255,.20); }
    .rk .rk-btn-glass svg { transition: transform .35s var(--ease-out); }
    .rk .rk-btn-glass:hover svg { transform: scale(1.15); }

    /* Filter & tombol */
    .rk label { font-size: .75rem; }
    .rk input, .rk select { transition: border-color .25s ease, box-shadow .25s ease; border-radius: 12px; border-color: #D3E0DF; }
    .rk input:focus, .rk select:focus { border-color: #16827D; box-shadow: 0 0 0 4px rgba(22,130,125,.12); }
    .rk .btn-save { background: linear-gradient(135deg, #16827D, #0F5C59) !important; border-radius: 12px !important; box-shadow: 0 10px 22px -12px rgba(15,92,89,.7); transition: transform .3s var(--ease-out), filter .25s ease; }
    .rk .btn-save:hover { transform: translateY(-2px); filter: brightness(1.08); }
    .rk .rk-btn-soft { border-radius: 12px !important; border: 1px solid #D3E0DF; transition: transform .3s var(--ease-out), border-color .25s ease, color .25s ease; }
    .rk .rk-btn-soft:hover { transform: translateY(-2px); border-color: #16827D; color: #0F5C59; }

    /* Panel dan ikon lain di Rekap */
    .rk .rk-chip { width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, #EEF7F6, #D8ECE9); color: #0F5C59; transition: transform .5s var(--ease-out); }
    .rk .rk-chip--gold { background: linear-gradient(135deg, #FBF1CF, #F6E3A0); color: #8F5F12; }
    .rk .dash-card:hover .rk-chip { transform: rotate(-8deg) scale(1.1); }
    .rk .rk-chartbox { background: linear-gradient(180deg, #F7FBFA, #F1F8F7); border-color: #E3EEEC; border-radius: 16px; }
    .rk .rk-count { display: inline-flex; align-items: center; gap: .4rem; border-radius: 999px; padding: .3rem .8rem; font-size: .8125rem; font-weight: 700; background: #FBEFD5; color: #94600D; }

    /* Tabel */
    .rk .rk-thead { background: linear-gradient(135deg, #052F2D, #0A4744 55%, #0F5C59); box-shadow: inset 0 -2px 0 rgba(232,191,82,.55); }
    .rk .rk-thead th { color: #D8ECE9; border-color: transparent !important; }
    .rk .rk-row { animation: rk-row .5s var(--ease-out) backwards; animation-delay: calc(var(--r, 0) * 50ms + 200ms); transition: background-color .25s ease; }
    .rk .rk-row td:first-child { transition: box-shadow .3s var(--ease-out); }
    .rk .rk-row:hover { background-color: var(--teal-50); }
    .rk .rk-row:hover td:first-child { box-shadow: inset 3px 0 0 #16827D; }
    .rk .rk-st { display: inline-flex; align-items: center; gap: .4rem; border-radius: 999px; border: 1px solid; padding: .3rem .75rem; font-size: .75rem; font-weight: 700; }
    .rk .rk-st::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .rk .rk-st--plan { background: #E6F0F2; color: #24566A; border-color: #BFD8DE; }
    .rk .rk-st--done { background: #DFF2EF; color: #0F6B66; border-color: #B3D9D4; }
    .rk .rk-st--wait { background: #FBEFD5; color: #94600D; border-color: #F1DCA6; }
    .rk .rk-st--stop { background: #FDECEC; color: #B42318; border-color: #F8CACA; }
    .rk .rk-st--none { background: #E8F0EF; color: #364F4E; border-color: #D3E0DF; }
    .rk .rk-empty-icon { display: flex; height: 3.25rem; width: 3.25rem; margin: 0 auto .75rem; align-items: center; justify-content: center; border-radius: 50%; background: #D6ECE9; color: #0F5C59; animation: rk-ring 2.4s ease-out infinite; }

    @include('guru.partials.stat-card-styles')
    @media (prefers-reduced-motion: reduce) { .rk *, .rk *::before, .rk *::after { animation: none !important; transition-duration: .01ms !important; } }

/* =====================================================================
   VERSI 3 — header datar, ringkasan satu strip, grafik tenang, tabel terang
   Hanya tampilan: filter, route, grafik, dan data tidak berubah.
   ===================================================================== */
.rk{--ink:#10201E;--mu:#566663;--ln:#D9E2E0;--br:#0D5C54;font-family:'Instrument Sans',system-ui,-apple-system,'Segoe UI',sans-serif;color:var(--ink)}
.rk h2,.rk h3,.rk .rk-kn{font-family:'Bricolage Grotesque',ui-sans-serif,system-ui,sans-serif;letter-spacing:-.015em}
.rk-head{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:1rem 2rem;margin-bottom:1.5rem}
.rk-head h2{margin:.25rem 0 0;font-size:clamp(1.5rem,2.8vw,2.1rem);font-weight:700;line-height:1.15;color:var(--ink)}
.rk-head p{max-width:60ch;margin:.5rem 0 0;color:var(--mu);font-size:.9rem;line-height:1.55}
.rk-date{display:block;color:var(--mu);font-size:.85rem}
.rk-scope{display:flex;flex-wrap:wrap;gap:.4rem;margin-top:.9rem!important}
.rk-scope span{border:1px solid var(--ln);border-radius:999px;background:#fff;padding:.2rem .75rem;color:var(--mu);font-size:.8rem}.rk-scope b{color:var(--ink);font-weight:600}
.rk-acts{display:flex;flex-wrap:wrap;gap:.5rem}
.rk-b{display:inline-flex;align-items:center;justify-content:center;min-height:2.5rem;padding:0 1rem;border:1px solid var(--ln);border-radius:10px;background:#fff;color:var(--ink);font-size:.875rem;font-weight:600;cursor:pointer}
.rk-b:hover{border-color:var(--br)}.rk-b--p{border-color:var(--br);background:var(--br);color:#fff}.rk-b--p:hover{background:#0A4A44}
.rk-b:focus-visible,.rk-k--link:focus-visible{outline:2px solid #2A9D8F;outline-offset:2px}

.rk .dash-card{border-radius:14px;box-shadow:none}
.rk .dash-card:hover:not(.stat-card){border-color:var(--ln);box-shadow:none}
.rk label{margin-bottom:.35rem;text-transform:none;letter-spacing:0;font-size:.8125rem;font-weight:600;color:var(--mu)}
.rk input,.rk select{min-height:2.6rem;border-radius:10px;border-color:var(--ln);font-size:.875rem}
.rk input:focus,.rk select:focus{border-color:var(--br);box-shadow:0 0 0 3px rgba(13,92,84,.14)}
.rk .btn-save{border:1px solid var(--br);background:var(--br)!important;border-radius:10px!important;box-shadow:none;font-weight:600}
.rk .btn-save:hover{transform:none;filter:none;background:#0A4A44!important}
.rk .rk-btn-soft{background:#fff!important;border:1px solid var(--ln);border-radius:10px!important;color:var(--ink);font-weight:600}.rk .rk-btn-soft:hover{transform:none;border-color:var(--br)}

.rk-kpi{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));margin-bottom:1.5rem;background:#fff;border:1px solid var(--ln);border-radius:14px;overflow:hidden}
.rk-k{display:block;min-width:0;padding:1rem 1.4rem;border-left:1px solid var(--ln);color:var(--ink);text-decoration:none}.rk-k:first-child{border-left:0}
.rk-k--link:hover{background:#F4F7F6}
.rk-kl{display:flex;align-items:center;gap:.45rem;color:var(--mu);font-size:.8125rem}
.rk-kn{display:block;font-size:2rem;font-weight:700;line-height:1.25;font-variant-numeric:tabular-nums}.rk-kn small{font-size:1rem;margin-left:.1rem}
.rk-ks{display:block;color:var(--mu);font-size:.78rem}
.rk-dot{display:inline-block;width:.5rem;height:.5rem;border-radius:50%}.rk-dot--plan{background:#6A8584}.rk-dot--done{background:#17694A}
.rk-bar{height:8px;margin-top:.6rem;overflow:hidden;border-radius:4px;background:#E6EEEC}.rk-bar i{display:block;height:100%;border-radius:4px;background:var(--br)}

.rk .rk-chip{display:none}
.rk .rk-chartbox{min-height:260px;padding:.25rem 0 0!important;border:0;border-radius:0;background:none}
.rk .dash-card h3{font-size:1.1rem;font-weight:700;color:var(--ink)}
.rk .rk-count{background:#EEF3F2;color:var(--ink);font-weight:600}
.rk .rk-thead{background:#F4F7F6;box-shadow:none;border-bottom:1px solid var(--ln)}
.rk .rk-thead th{color:var(--mu);font-size:.8125rem;font-weight:600;text-transform:none;letter-spacing:0}
.rk td{font-variant-numeric:tabular-nums}
.rk .rk-row{animation:none}.rk .rk-row:hover{background:#F4F7F6}.rk .rk-row:hover td:first-child{box-shadow:inset 3px 0 0 var(--br)}
.rk .rk-empty-icon{animation:none}
@media(max-width:900px){.rk-kpi{grid-template-columns:repeat(2,minmax(0,1fr))}.rk-k:nth-child(3){border-left:0}.rk-k:nth-child(n+3){border-top:1px solid var(--ln)}}
@media print{.rk-scope span{border-color:#999}.rk-kpi,.rk .dash-card{border-color:#999}}
</style>
@include('guru.partials.page-head-styles')

<!-- ==================== HEADER ==================== -->
<div class="rk">
@php
    $fmtBulan = fn ($v) => preg_match('/^\d{4}-\d{2}$/', (string) $v) ? \Carbon\Carbon::createFromFormat('Y-m-d', $v.'-01')->locale('id')->translatedFormat('M Y') : null;
    $labelStatus  = in_array($filterStatus, ['', 'all'], true) ? 'Semua status' : ucfirst($filterStatus);
    $labelJenis   = $filterJenis !== '' ? ($filterJenis === 'Lainnya' ? 'Lainnya' : $filterJenis) : 'Semua jenis';
    $labelPeriode = ($fmtBulan($filterDari) || $fmtBulan($filterSampai)) ? ($fmtBulan($filterDari) ?? 'Awal').' sampai '.($fmtBulan($filterSampai) ?? 'sekarang') : 'Semua periode';
@endphp
<header data-reveal style="--i: 0;" class="g-head g-head--spaced">
    <div class="g-head-main">
        <span class="g-eyebrow"><i></i> Layanan BK &middot; Statistik <span class="g-eyebrow-sep">&bull;</span> <time>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</time></span>
        <h2 class="g-head-title">Rekap dan statistik layanan</h2>
        <p class="g-head-desc">Pantau jadwal layanan siswa binaan berdasarkan tanggal, jenis layanan, dan status pelaksanaan.</p>
        <div class="g-chips" aria-label="Filter yang sedang dipakai">
            <span class="g-chip">Status: <b>{{ $labelStatus }}</b></span>
            <span class="g-chip">Jenis: <b>{{ $labelJenis }}</b></span>
            <span class="g-chip">Periode: <b>{{ $labelPeriode }}</b></span>
        </div>
    </div>
    <div class="no-print g-head-acts">
        <a href="{{ route('guru.dashboard') }}" class="g-hbtn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
            Kembali ke Dashboard
        </a>
        <button type="button" onclick="window.print()" class="g-hbtn g-hbtn--primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v8H6z"/></svg>
            Cetak rekap
        </button>
    </div>
</header>

<!-- ==================== FILTER ==================== -->
<div data-reveal style="--i: 1;" class="no-print dash-card p-5 mb-6">
    <form method="GET" action="{{ route('guru.kasus.rekap') }}" class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[160px]">
            <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Dari Bulan</label>
            <input type="month" name="dari" value="{{ $filterDari }}" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-green-100 focus:border-green-600">
        </div>
        <div class="flex-1 min-w-[160px]">
            <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Sampai Bulan</label>
            <input type="month" name="sampai" value="{{ $filterSampai }}" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-green-100 focus:border-green-600">
        </div>
        <div class="flex-1 min-w-[160px]">
            <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Jenis Layanan</label>
            <select name="jenis" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm outline-none focus:ring-2 focus:ring-green-100 focus:border-green-600">
                <option value="">Semua jenis</option>
                @foreach($jenisList as $jenis)
                    <option value="{{ $jenis }}" {{ $filterJenis === $jenis ? 'selected' : '' }}>{{ $jenis === 'Lainnya' ? 'Lainnya...' : $jenis }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[160px]">
            <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Status</label>
            <select name="status" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm outline-none focus:ring-2 focus:ring-green-100 focus:border-green-600">
                <option value="all" {{ in_array($filterStatus, ['', 'all'], true) ? 'selected' : '' }}>Semua status</option>
                <option value="terjadwal" {{ $filterStatus === 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                <option value="selesai" {{ $filterStatus === 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="ditunda" {{ $filterStatus === 'ditunda' ? 'selected' : '' }}>Ditunda</option>
                <option value="dibatalkan" {{ $filterStatus === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-save px-5 py-2.5 bg-green-800 hover:bg-green-900 text-white rounded-lg text-sm font-bold transition shadow-sm">
                Terapkan
            </button>
            <a href="{{ route('guru.kasus.rekap') }}" class="rk-btn-soft px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-bold transition">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- ==================== KARTU STATISTIK ==================== -->
@php
    $kTotal = (int) ($stats['total'] ?? 0);
    $kSelesai = (int) ($stats['selesai'] ?? 0);
    $kPersen = $kTotal > 0 ? (int) round($kSelesai / $kTotal * 100) : 0;
@endphp
<section data-reveal style="--i: 2;" class="rk-kpi" aria-label="Ringkasan statistik">
    <a href="{{ route('guru.perencanaan') }}" class="rk-k rk-k--link">
        <span class="rk-kl">Total perencanaan</span>
        <strong class="rk-kn">{{ $kTotal }}</strong>
        <span class="rk-ks">Sesuai filter aktif. Buka perencanaan</span>
    </a>
    <div class="rk-k">
        <span class="rk-kl"><i class="rk-dot rk-dot--plan"></i>Terjadwal</span>
        <strong class="rk-kn">{{ $stats['terjadwal'] ?? 0 }}</strong>
        <span class="rk-ks">Menunggu pelaksanaan</span>
    </div>
    <div class="rk-k">
        <span class="rk-kl"><i class="rk-dot rk-dot--done"></i>Selesai</span>
        <strong class="rk-kn">{{ $stats['selesai'] ?? 0 }}</strong>
        <span class="rk-ks">Sudah dilaksanakan</span>
    </div>
    <div class="rk-k">
        <span class="rk-kl">Tingkat selesai</span>
        <strong class="rk-kn">{{ $kPersen }}<small>%</small></strong>
        <div class="rk-bar" role="img" aria-label="{{ $kPersen }}% layanan selesai"><i style="width: {{ $kPersen }}%"></i></div>
    </div>
</section>

<!-- ==================== CHART GRID ==================== -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
    {{-- Komposisi Jenis Layanan --}}
    <div data-reveal style="--i: 5;" class="dash-card p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="font-bold text-slate-800 text-lg">Komposisi Jenis Layanan</h3>
                <p class="text-xs text-slate-500 mt-1">Distribusi jadwal menurut kategori layanan.</p>
            </div>
            <span class="rk-chip flex items-center justify-center">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 14l4-4 4 4 5-5"/></svg>
            </span>
        </div>
        <div class="rk-chartbox bg-slate-50 rounded-xl border border-slate-100 p-8 min-h-[280px] flex items-center justify-center">
            @if(isset($chartJenis) && count($chartJenis) > 0)
                <canvas id="chartJenisLayanan"></canvas>
            @else
                <p class="text-sm text-slate-400">Belum ada data pada filter ini.</p>
            @endif
        </div>
    </div>

    {{-- Distribusi Per Kelas --}}
    <div data-reveal style="--i: 6;" class="dash-card p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="font-bold text-slate-800 text-lg">Perencanaan Per Kelas</h3>
                <p class="text-xs text-slate-500 mt-1">Jumlah jadwal pada setiap kelas.</p>
            </div>
            <span class="rk-chip flex items-center justify-center">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/></svg>
            </span>
        </div>
        <div class="rk-chartbox bg-slate-50 rounded-xl border border-slate-100 p-8 min-h-[280px] flex items-center justify-center">
            @if(isset($chartKelas) && count($chartKelas) > 0)
                <canvas id="chartDistribusiKelas"></canvas>
            @else
                <p class="text-sm text-slate-400">Belum ada data pada filter ini.</p>
            @endif
        </div>
    </div>
</div>

<!-- ==================== TREN PERENCANAAN BULANAN ==================== -->
<div data-reveal style="--i: 7;" class="dash-card p-6 mb-6">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h3 class="font-bold text-slate-800 text-lg">Tren Perencanaan Bulanan</h3>
            <p class="text-xs text-slate-500 mt-1">Jumlah jadwal layanan sepanjang periode.</p>
        </div>
        <span class="rk-chip flex items-center justify-center">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 14l4-4 4 4 5-5"/></svg>
        </span>
    </div>
    <div class="rk-chartbox bg-slate-50 rounded-xl border border-slate-100 p-8 min-h-[280px] flex items-center justify-center">
        @if(isset($chartTren) && count($chartTren) > 0)
            <canvas id="chartTrenBulanan"></canvas>
        @else
            <p class="text-sm text-slate-400">Belum ada data pada filter ini.</p>
        @endif
    </div>
</div>

<!-- ==================== TABEL DETAIL PERENCANAAN ==================== -->
<div data-reveal style="--i: 8;" class="dash-card overflow-hidden">
    <div class="px-8 py-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-bold text-slate-800 text-lg">Detail Perencanaan</h3>
            <p class="text-xs text-slate-500 mt-1">Daftar jadwal layanan sesuai filter.</p>
        </div>
        <span class="rk-count">
            {{ $jadwals->count() }} data
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead class="rk-thead text-left">
                <tr>
                    <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider border-b border-slate-200">Tanggal</th>
                    <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider border-b border-slate-200">Siswa</th>
                    <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider border-b border-slate-200">Kelas</th>
                    <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider border-b border-slate-200">Jenis Layanan</th>
                    <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider border-b border-slate-200">Waktu</th>
                    <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider border-b border-slate-200">Tempat</th>
                    <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider border-b border-slate-200">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($jadwals as $jadwal)
                    @php
                        $statusColor = match($jadwal->status) {
                            'terjadwal' => 'rk-st--plan',
                            'ditunda' => 'rk-st--wait',
                            'selesai'  => 'rk-st--done',
                            'dibatalkan' => 'rk-st--stop',
                            default    => 'rk-st--none',
                        };
                    @endphp
                    <tr style="--r: {{ min($loop->index, 10) }};" class="rk-row">
                        <td class="px-6 py-4 text-slate-700 whitespace-nowrap">
                            {{ $jadwal->tanggal?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-800">
                            {{ $jadwal->siswa->nama ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                            {{ $jadwal->siswa->kelas->nama ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-slate-700">
                            {{ $jadwal->jenis_layanan === 'Lainnya' ? ($jadwal->jenis_layanan_ket ?: 'Lainnya') : $jadwal->jenis_layanan }}
                        </td>
                        <td class="px-6 py-4 text-slate-700 whitespace-nowrap">
                            {{ $jadwal->hari ?? $jadwal->tanggal->locale('id')->translatedFormat('l') }} · {{ substr($jadwal->jam, 0, 5) }}
                        </td>
                        <td class="px-6 py-4 text-slate-700 whitespace-nowrap">
                            {{ $jadwal->tempat ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="rk-st {{ $statusColor }}">
                                {{ ucfirst($jadwal->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <span class="rk-empty-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5h6m-7 4h8m-8 4h8m-8 4h5M7 3h10a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/></svg></span>
                            <p class="text-sm text-slate-500">Belum ada perencanaan layanan pada filter ini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const warnaTeal   = '#0D5C54';
    const warnaAmber  = '#D99A2B';
    const warnaMint   = '#70BDB6';
    const warnaSlate  = '#4A6665';

    // Gaya grafik seragam dengan dashboard
    Chart.defaults.font.family = "'Instrument Sans', system-ui, sans-serif";
    Chart.defaults.color = '#4A6665';
    Chart.defaults.scale.grid.color = '#E8F0EF';
    Object.assign(Chart.defaults.plugins.tooltip, { backgroundColor: '#10201E', padding: 10, cornerRadius: 8, usePointStyle: true, boxPadding: 4 });

    // Chart Komposisi Jenis Layanan (Bar horizontal)
    @if(isset($chartJenis) && count($chartJenis) > 0)
    new Chart(document.getElementById('chartJenisLayanan'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($chartJenis)) !!},
            datasets: [{
                label: 'Jumlah Jadwal',
                data: {!! json_encode(array_values($chartJenis)) !!},
                backgroundColor: warnaTeal,
                borderRadius: 4,
                maxBarThickness: 22
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } }, y: { grid: { display: false } } }
        }
    });
    @endif

    // Chart Distribusi Per Kelas (Bar)
    @if(isset($chartKelas) && count($chartKelas) > 0)
    new Chart(document.getElementById('chartDistribusiKelas'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($chartKelas)) !!},
            datasets: [{
                label: 'Jumlah Jadwal',
                data: {!! json_encode(array_values($chartKelas)) !!},
                backgroundColor: warnaTeal,
                borderRadius: 4,
                maxBarThickness: 40
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
    @endif

    // Chart Tren Bulanan (Line)
    @if(isset($chartTren) && count($chartTren) > 0)
    new Chart(document.getElementById('chartTrenBulanan'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($chartTren)) !!},
            datasets: [{
                label: 'Jadwal',
                data: {!! json_encode(array_values($chartTren)) !!},
                borderColor: warnaTeal,
                backgroundColor: 'rgba(13, 92, 84, 0.08)',
                fill: true,
                tension: 0.3,
                borderWidth: 2,
                pointRadius: 3,
                pointBackgroundColor: warnaTeal
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
    @endif
});

</script>
@endsection