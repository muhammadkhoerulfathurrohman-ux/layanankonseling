@extends('layouts.admin')

@section('page-title', 'Tahun Ajaran')

@section('content')
@php
    $periodeAktif = $tahunAjaran->firstWhere('status', 'aktif');
    $semesterAktif = $periodeAktif ? ($periodeAktif->semester == '1' ? 'Ganjil' : 'Genap') : '-';
@endphp

<style>
    /* ============ TOKENS (sama dengan dashboard, siswa, guru BK, dan kelas) ============ */
    .tahun-page {
        --teal-900: #0F5C59; --teal-700: #16827D; --teal-100: #D6ECE9; --teal-50: #EEF7F6;
        --amber: #E8BF52; --amber-ink: #94600D;
        --ink: #0E3B38; --muted: #56706E; --line: #DCE7E5;
        --ease-out: cubic-bezier(.22, 1, .36, 1);
        --shadow-rest: 0 1px 2px rgba(15,92,89,.05), 0 10px 30px -14px rgba(15,92,89,.20);
        font-feature-settings: 'tnum' 1;
        display: grid; gap: 1.5rem;
    }
    .admin-content > .tahun-page { animation: none; }

    @keyframes t-rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    @keyframes t-row  { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    @keyframes t-back { from { background: #FBF1CF; } to { background: transparent; } }
    @keyframes t-bump { 0% { transform: scale(1); } 40% { transform: scale(1.18); } 100% { transform: scale(1); } }
    @keyframes t-pop  { from { opacity: 0; transform: translateY(10px) scale(.96); } to { opacity: 1; transform: none; } }

    /* ============ HEADER ============ */
    .tahun-page .page-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; animation: t-rise .7s var(--ease-out) backwards; }
    .tahun-page .page-desc { font-size: 1rem; font-weight: 500; color: var(--muted); }
    .tahun-page .head-actions { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
    .tahun-page .btn-primary, .tahun-page .btn-soft {
        display: inline-flex; align-items: center; gap: .5rem; border-radius: 12px; padding: .7rem 1.1rem;
        font-size: .875rem; font-weight: 700;
    }
    .tahun-page .btn-primary { color: #fff; background: linear-gradient(135deg, #16827D, #0F5C59); box-shadow: 0 8px 18px -10px rgba(15,92,89,.7); }
    .tahun-page .btn-soft { color: var(--ink); background: var(--teal-50); border: 1px solid var(--teal-100); }
    .tahun-page .btn-primary svg { transition: transform .4s var(--ease-out); }
    .admin-content .tahun-page a[href].btn-primary, .admin-content .tahun-page a[href].btn-soft { transition: transform .3s var(--ease-out), box-shadow .3s ease, background-color .2s ease; }
    .admin-content .tahun-page a[href].btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 24px -10px rgba(15,92,89,.7); }
    .admin-content .tahun-page a[href].btn-soft:hover { transform: translateY(-2px); background: var(--teal-100); }
    .tahun-page .btn-primary:hover svg { transform: rotate(90deg); }

    /* ============ KARTU RINGKASAN ============ */
    .tahun-page .stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; }
    .tahun-page .stat {
        background: #fff; border: 1px solid var(--line); border-radius: 20px; padding: 1.5rem;
        box-shadow: var(--shadow-rest);
        animation: t-rise .7s var(--ease-out) backwards; animation-delay: calc(var(--i, 0) * 90ms + 100ms);
        transition: transform .35s var(--ease-out), box-shadow .35s ease, border-color .25s ease;
    }
    .tahun-page .stat:hover { transform: translateY(-3px); border-color: #BFD8D4; box-shadow: 0 1px 2px rgba(15,92,89,.05), 0 18px 34px -16px rgba(15,92,89,.35); }
    .tahun-page .stat-top { display: flex; align-items: flex-start; justify-content: space-between; }
    .tahun-page .stat-label { font-size: .9375rem; color: var(--muted); }
    .tahun-page .stat-icon { display: flex; height: 3rem; width: 3rem; align-items: center; justify-content: center; border-radius: 16px; background: var(--teal-50); color: var(--teal-700); transition: transform .45s var(--ease-out), background-color .3s ease; }
    .tahun-page .stat:hover .stat-icon { transform: rotate(-6deg) scale(1.08); background: var(--teal-100); }
    .tahun-page .stat-value { margin-top: 1.25rem; font-size: 2.25rem; font-weight: 800; letter-spacing: -.02em; color: var(--ink); font-variant-numeric: tabular-nums; }
    .tahun-page .stat-value--text { font-size: 1.875rem; }

    /* ============ KARTU ============ */
    .tahun-page .card {
        background: #fff; border: 1px solid var(--line); border-radius: 20px;
        box-shadow: var(--shadow-rest); overflow: hidden;
        animation: t-rise .7s var(--ease-out) backwards; animation-delay: 340ms;
    }
    .tahun-page .card--chart { padding: 1.5rem 1.75rem; }
    .tahun-page .card--list { animation-delay: 460ms; }
    .tahun-page .card-head { padding: 1.5rem 1.75rem; }
    .tahun-page .chart-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: .5rem; margin-bottom: 1.25rem; }
    .tahun-page .card-title { font-size: 1.25rem; font-weight: 800; color: var(--ink); letter-spacing: -.02em; }
    .tahun-page .card-sub { margin-top: .25rem; font-size: .875rem; color: var(--muted); }
    .tahun-page .card-sub strong { color: var(--ink); font-weight: 700; }
    .tahun-page .chart-note { font-size: .75rem; font-weight: 600; color: var(--muted); }
    .tahun-page .chart-box { position: relative; height: 20rem; }
    .tahun-page .chart-empty { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: .875rem; color: var(--muted); }
    .tahun-page .num { display: inline-block; }
    .tahun-page .num.bump { animation: t-bump .35s var(--ease-out); }

    /* ============ TOOLBAR ============ */
    .tahun-page .toolbar {
        display: flex; flex-wrap: wrap; align-items: center; gap: .75rem;
        padding: 1rem 1.75rem; background: linear-gradient(180deg, #F7FBFA, #F1F8F7);
        border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);
    }
    .tahun-page .field { position: relative; flex: 1 1 260px; max-width: 420px; }
    .tahun-page .control {
        width: 100%; height: 46px; border-radius: 14px; border: 1px solid #C9DAD7; background: #fff;
        font-size: .875rem; color: var(--ink); outline: none; padding: 0 3.2rem 0 2.8rem;
        transition: border-color .25s ease, box-shadow .25s ease;
    }
    .tahun-page .control::placeholder { color: #7F9694; }
    .tahun-page .control:hover { border-color: #A9C6C2; }
    .tahun-page .control:focus { border-color: var(--teal-700); box-shadow: 0 0 0 4px rgba(22,130,125,.15); }
    .tahun-page .control::-webkit-search-cancel-button { display: none; }
    .tahun-page .field-icon { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); pointer-events: none; color: var(--muted); transition: color .25s ease; }
    .tahun-page .field:focus-within .field-icon { color: var(--teal-700); }
    .tahun-page .kbd {
        position: absolute; right: .75rem; top: 50%; transform: translateY(-50%); pointer-events: none;
        min-width: 1.5rem; text-align: center; padding: .1rem .4rem; border-radius: 6px; border: 1px solid #C9DAD7;
        background: #F1F8F7; color: var(--muted); font-size: .75rem; font-weight: 700; opacity: 0; transition: opacity .2s ease;
    }
    .tahun-page .control:placeholder-shown:not(:focus) ~ .kbd { opacity: 1; }
    .tahun-page .clear-btn {
        position: absolute; right: .5rem; top: 50%; transform: translateY(-50%); display: none;
        height: 32px; width: 32px; align-items: center; justify-content: center; border-radius: 10px; color: var(--muted);
        transition: background-color .2s ease, color .2s ease;
    }
    .tahun-page .clear-btn:hover { background: var(--teal-50); color: var(--teal-900); }
    .tahun-page .control:not(:placeholder-shown) ~ .clear-btn { display: inline-flex; }
    .tahun-page .reset-btn {
        display: inline-flex; align-items: center; gap: .4rem; height: 46px; padding: 0 .9rem; border-radius: 14px;
        font-size: .8125rem; font-weight: 700; color: var(--amber-ink); background: #FBF1CF;
        animation: t-pop .3s var(--ease-out) both; transition: background-color .2s ease;
    }
    .tahun-page .reset-btn:hover { background: #F6E3A0; }
    .tahun-page .reset-btn[hidden] { display: none; }

    /* ============ TABEL ============ */
    .tahun-page .table-wrap { overflow-x: auto; }
    .tahun-page .tahun-table { width: 100%; min-width: 920px; text-align: left; font-size: .875rem; border-collapse: collapse; }
    .tahun-page .tahun-table thead th { padding: .9rem 1.75rem; font-size: .8125rem; font-weight: 700; color: var(--muted); background: #fff; border-bottom: 1px solid var(--line); }
    .tahun-page .tahun-table tbody td { padding: 1rem 1.75rem; border-bottom: 1px solid #EDF3F2; vertical-align: middle; }
    .tahun-page .tahun-table tbody tr:last-child td { border-bottom: 0; }
    .tahun-page .tahun-table tbody tr.period-row { transition: background-color .25s ease; }
    .tahun-page .tahun-table tbody tr.period-row:hover { background-color: var(--teal-50); }
    .tahun-page .tahun-table tbody tr.period-row td:first-child { box-shadow: inset 0 0 0 0 var(--teal-700); transition: box-shadow .3s var(--ease-out); }
    .tahun-page .tahun-table tbody tr.period-row:hover td:first-child,
    .tahun-page .tahun-table tbody tr.period-row.is-active td:first-child { box-shadow: inset 3px 0 0 0 var(--teal-700); }
    .tahun-page .period-row { animation: t-row .55s var(--ease-out) backwards; animation-delay: calc(var(--r, 0) * 40ms + 560ms); }
    .tahun-page.is-ready .period-row { animation: none; }
    .tahun-page .period-row.row-back { animation: t-back 1.1s ease-out; }

    .tahun-page .no, .tahun-page .date { color: var(--muted); font-variant-numeric: tabular-nums; }
    .tahun-page .name { font-weight: 700; color: var(--ink); }
    .tahun-page mark { background: #F6E3A0; color: var(--ink); border-radius: 4px; padding: 0 .1rem; }
    .tahun-page .chip { display: inline-flex; align-items: center; gap: .4rem; border-radius: 999px; padding: .25rem .75rem; font-size: .75rem; font-weight: 700; }
    .tahun-page .chip--sem { background: #DFF2EF; color: #0F6B66; }
    .tahun-page .chip--active { background: #DCF4E7; color: #198754; }
    .tahun-page .chip--archive { background: #EAF0F0; color: var(--muted); }
    .tahun-page .chip i { height: .5rem; width: .5rem; border-radius: 50%; background: #12B77A; }
    .tahun-page .chip--archive i { background: #8DA5A3; }

    /* aksi: redup sampai baris disorot (selalu terlihat di layar sentuh) */
    .tahun-page .actions { display: flex; justify-content: flex-end; gap: .35rem; }
    .tahun-page .icon-btn { display: inline-flex; height: 2.25rem; width: 2.25rem; align-items: center; justify-content: center; border-radius: 10px; color: var(--muted); opacity: .6; }
    .tahun-page .period-row:hover .icon-btn, .tahun-page .icon-btn:focus-visible { opacity: 1; }
    .tahun-page .icon-btn svg { transition: transform .35s var(--ease-out); }
    .tahun-page .icon-btn:hover svg { transform: scale(1.15); }
    .admin-content .tahun-page a[href].icon-btn,
    .admin-content .tahun-page button[type="submit"].icon-btn { transition: background-color .2s ease, color .2s ease, opacity .25s ease; }
    .admin-content .tahun-page a[href].icon-btn:hover,
    .admin-content .tahun-page button[type="submit"].icon-btn:hover { box-shadow: none; }
    .admin-content .tahun-page a[href].icon-btn--edit:hover { background: var(--teal-100); color: var(--teal-900); }
    .admin-content .tahun-page button[type="submit"].icon-btn--del:hover { background: #FDECEC; color: #B42318; }
    @media (hover: none) { .tahun-page .icon-btn { opacity: 1; } }

    /* ============ KOSONG ============ */
    .tahun-page .empty { padding: 3.5rem 1.5rem; text-align: center; }
    .tahun-page .empty-icon { display: inline-flex; height: 3.25rem; width: 3.25rem; align-items: center; justify-content: center; border-radius: 50%; background: var(--teal-100); color: var(--teal-900); }
    .tahun-page .empty-title { margin-top: .9rem; font-size: .9375rem; font-weight: 800; color: var(--ink); }
    .tahun-page .empty-sub { margin-top: .25rem; font-size: .8125rem; color: var(--muted); }
    .tahun-page .empty-btn { margin-top: 1rem; display: inline-flex; align-items: center; gap: .4rem; border-radius: 10px; padding: .55rem .9rem; font-size: .8125rem; font-weight: 700; color: var(--teal-900); background: var(--teal-50); border: 1px solid var(--teal-100); transition: background-color .2s ease; }
    .tahun-page .empty-btn:hover { background: var(--teal-100); }

    .tahun-page .card-foot { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: 1rem 1.75rem; border-top: 1px solid var(--line); background: #FAFCFC; font-size: .875rem; color: var(--muted); }
    .tahun-page .card-foot strong { color: var(--ink); }

    /* ============ DIALOG HAPUS ============ */
    .tahun-page dialog.confirm { width: min(92vw, 26rem); padding: 0; border: 1px solid var(--line); border-radius: 22px; color: var(--ink); box-shadow: 0 40px 80px -30px rgba(7,63,61,.55); }
    .tahun-page dialog.confirm[open] { animation: t-pop .32s var(--ease-out) both; }
    .tahun-page dialog.confirm::backdrop { background: rgba(5,47,45,.5); backdrop-filter: blur(3px); }
    .tahun-page .confirm-body { padding: 1.75rem 1.75rem 1.25rem; }
    .tahun-page .confirm-icon { display: inline-flex; height: 3rem; width: 3rem; align-items: center; justify-content: center; border-radius: 50%; background: #FDECEC; color: #B42318; }
    .tahun-page .confirm-title { margin-top: 1rem; font-size: 1.125rem; font-weight: 800; letter-spacing: -.01em; }
    .tahun-page .confirm-desc { margin-top: .4rem; font-size: .875rem; line-height: 1.55; color: var(--muted); }
    .tahun-page .confirm-desc strong { color: var(--ink); }
    .tahun-page .confirm-actions { display: flex; justify-content: flex-end; gap: .6rem; padding: 0 1.75rem 1.5rem; }
    .tahun-page .btn-ghost, .tahun-page .btn-danger { border-radius: 12px; padding: .65rem 1.05rem; font-size: .875rem; font-weight: 700; transition: transform .25s var(--ease-out), background-color .2s ease, box-shadow .25s ease; }
    .tahun-page .btn-ghost { color: var(--ink); background: #EEF4F3; }
    .tahun-page .btn-ghost:hover { background: #E1ECEA; }
    .tahun-page .btn-danger { color: #fff; background: #C8372D; }
    .tahun-page .btn-danger:hover { background: #B42318; transform: translateY(-1px); box-shadow: 0 10px 18px -8px rgba(180,35,24,.6); }
    .tahun-page .btn-danger[disabled] { opacity: .7; pointer-events: none; }

    @media (max-width: 900px) { .tahun-page .stats { grid-template-columns: 1fr; } }
    @media (max-width: 640px) {
        .tahun-page .card-head, .tahun-page .toolbar, .tahun-page .card-foot { padding-left: 1.1rem; padding-right: 1.1rem; }
        .tahun-page .card--chart { padding: 1.25rem 1.1rem; }
        .tahun-page .field { flex: 1 1 100%; max-width: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .tahun-page *, .tahun-page *::before, .tahun-page *::after { animation: none !important; transition-duration: .01ms !important; }
    }
</style>
@include('admin.partials.page-head-styles')

<div class="tahun-page" id="tahun-page">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Periode Akademik <span class="a-eyebrow-sep">&bull;</span> <time>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</time></span>
            <h2 class="a-head-title">Manajemen Tahun Ajaran</h2>
            <p class="a-head-desc">Kelola periode akademik dan status semester sekolah.</p>
        </div>
        <div class="a-head-acts">
            <a href="{{ route('admin.tahun-ajaran.print') }}" class="a-hbtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V3h12v6"/><path d="M6 18h12a2 2 0 0 0 2-2v-5a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2Z"/><path d="M9 14h6"/></svg>
                Cetak tahun ajaran
            </a>
            <a href="{{ route('admin.tahun-ajaran.create') }}" class="a-hbtn a-hbtn--primary" data-add>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Tambah tahun ajaran
            </a>
        </div>
    </header>

    <div class="stats">
        <div class="stat" style="--i: 0;">
            <div class="stat-top"><p class="stat-label">Total periode</p><span class="stat-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span></div>
            <p class="stat-value" data-count="{{ $tahunAjaran->count() }}">{{ $tahunAjaran->count() }}</p>
        </div>
        <div class="stat" style="--i: 1;">
            <div class="stat-top"><p class="stat-label">Periode aktif</p><span class="stat-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg></span></div>
            <p class="stat-value stat-value--text">{{ $periodeAktif->tahun ?? '-' }}</p>
        </div>
        <div class="stat" style="--i: 2;">
            <div class="stat-top"><p class="stat-label">Semester aktif</p><span class="stat-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 5.5v15A2.5 2.5 0 0 1 6.5 23H20V3H6.5A2.5 2.5 0 0 0 4 5.5Z"/></svg></span></div>
            <p class="stat-value stat-value--text">{{ $semesterAktif }}</p>
        </div>
    </div>

    <section class="card card--chart" aria-labelledby="statistik-tahun-heading">
        <div class="chart-head">
            <div>
                <h2 id="statistik-tahun-heading" class="card-title">Statistik data per tahun ajaran</h2>
                <p class="card-sub">Jumlah data siswa, guru BK, dan kelas yang ditambahkan dalam rentang periode masing-masing.</p>
            </div>
            <span class="chart-note">Berdasarkan tanggal data dibuat</span>
        </div>
        <div class="chart-box">
            <canvas id="grafikStatistikTahunAjaran"></canvas>
            @if($statistikTahunAjaran->isEmpty())
                <p class="chart-empty">Belum ada data tahun ajaran.</p>
            @endif
        </div>
    </section>

    <section class="card card--list" aria-labelledby="daftar-tahun-heading">
        <div class="card-head">
            <h3 id="daftar-tahun-heading" class="card-title">Daftar tahun ajaran</h3>
            <p class="card-sub">Menampilkan <strong id="visible-period-count" class="num">{{ $tahunAjaran->count() }}</strong> dari <strong>{{ $tahunAjaran->count() }}</strong> periode</p>
        </div>

        <div class="toolbar">
            <div class="field">
                <label for="period-search" class="sr-only">Cari periode</label>
                <svg class="field-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <input id="period-search" type="search" placeholder="Cari tahun, semester, atau status" autocomplete="off" class="control">
                <kbd class="kbd" aria-hidden="true">/</kbd>
                <button type="button" id="clear-search" class="clear-btn" aria-label="Hapus pencarian">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <button type="button" id="reset-filters" class="reset-btn" hidden>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                Reset pencarian
            </button>
        </div>

        <div class="table-wrap">
            <table class="tahun-table">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Tahun ajaran</th>
                        <th scope="col">Semester</th>
                        <th scope="col">Tanggal mulai</th>
                        <th scope="col">Tanggal selesai</th>
                        <th scope="col">Status</th>
                        <th scope="col" style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="period-table-body">
                    @forelse($tahunAjaran as $item)
                        @php
                            $semesterLabel = $item->semester == '1' ? 'Ganjil' : 'Genap';
                            $aktif = $item->status == 'aktif';
                            $statusLabel = $item->status == 'nonaktif' ? 'Arsip' : ucfirst($item->status);
                        @endphp
                        <tr class="period-row {{ $aktif ? 'is-active' : '' }}" style="--r: {{ min($loop->index, 12) }};" data-search="{{ mb_strtolower($item->tahun . ' ' . $semesterLabel . ' ' . $item->status . ' ' . $statusLabel) }}">
                            <td><span class="no">{{ $loop->iteration }}</span></td>
                            <td><span class="name" data-hl>{{ $item->tahun }}</span></td>
                            <td><span class="chip chip--sem">{{ $semesterLabel }}</span></td>
                            <td><span class="date">{{ $item->tanggal_mulai->format('d/m/Y') }}</span></td>
                            <td><span class="date">{{ $item->tanggal_selesai->format('d/m/Y') }}</span></td>
                            <td><span class="chip {{ $aktif ? 'chip--active' : 'chip--archive' }}"><i></i>{{ $statusLabel }}</span></td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.tahun-ajaran.edit', $item) }}" class="icon-btn icon-btn--edit focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]" aria-label="Edit {{ $item->tahun }}" title="Edit">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.tahun-ajaran.destroy', $item) }}" method="POST" data-confirm-delete="{{ $item->tahun }} ({{ $semesterLabel }})" data-aktif="{{ $aktif ? '1' : '0' }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn--del focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]" aria-label="Hapus {{ $item->tahun }}" title="Hapus">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    <span class="empty-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span>
                                    <p class="empty-title">Belum ada data tahun ajaran</p>
                                    <p class="empty-sub">Tambahkan periode pertama untuk mulai mengatur semester.</p>
                                    <a href="{{ route('admin.tahun-ajaran.create') }}" class="empty-btn">Tambah tahun ajaran</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    <tr id="period-empty-filter" class="hidden">
                        <td colspan="7">
                            <div class="empty">
                                <span class="empty-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg></span>
                                <p class="empty-title">Tidak ada periode yang cocok</p>
                                <p class="empty-sub">Coba kata kunci lain.</p>
                                <button type="button" class="empty-btn" data-reset>Reset pencarian</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card-foot">
            <span>Menampilkan <strong id="footer-period-count">{{ $tahunAjaran->count() }}</strong> periode</span>
            <span class="hidden sm:inline">Tekan <kbd class="kbd" style="position:static; transform:none; opacity:1; display:inline-block;">/</kbd> untuk mencari</span>
        </div>
    </section>

    <!-- Dialog konfirmasi hapus -->
    <dialog id="delete-dialog" class="confirm" aria-labelledby="delete-title" aria-describedby="delete-desc">
        <div class="confirm-body">
            <span class="confirm-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
            </span>
            <h3 id="delete-title" class="confirm-title">Hapus tahun ajaran ini?</h3>
            <p id="delete-desc" class="confirm-desc"><strong id="delete-name">Periode</strong> akan dihapus dari daftar. <span id="delete-note"></span>Tindakan ini tidak bisa dibatalkan.</p>
        </div>
        <div class="confirm-actions">
            <button type="button" id="delete-cancel" class="btn-ghost" autofocus>Batal</button>
            <button type="button" id="delete-confirm" class="btn-danger">Hapus tahun ajaran</button>
        </div>
    </dialog>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (() => {
        const data = @json($statistikTahunAjaran);
        const canvas = document.getElementById('grafikStatistikTahunAjaran');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!canvas || !data.length || typeof Chart === 'undefined') return;

        /* Grafik mulai menggambar setelah kartunya selesai naik */
        setTimeout(() => {
            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: data.map((p) => p.label),
                    datasets: [
                        { label: 'Siswa', data: data.map((p) => p.siswa), backgroundColor: '#16827D', borderRadius: 6, maxBarThickness: 34 },
                        { label: 'Guru BK', data: data.map((p) => p.guru), backgroundColor: '#D99A2B', borderRadius: 6, maxBarThickness: 34 },
                        { label: 'Kelas', data: data.map((p) => p.kelas), backgroundColor: '#70BDB6', borderRadius: 6, maxBarThickness: 34 },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: reduceMotion ? false : { duration: 900, easing: 'easeOutQuart', delay: (ctx) => (ctx.type === 'data' ? ctx.dataIndex * 90 + ctx.datasetIndex * 60 : 0) },
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, padding: 16, color: '#4A6665', font: { family: 'Manrope', size: 11, weight: '600' } } },
                        tooltip: { backgroundColor: '#0F5C59', padding: 12, cornerRadius: 10 },
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#4A6665', font: { family: 'Manrope', size: 11 } } },
                        y: { beginAtZero: true, ticks: { precision: 0, color: '#4A6665', font: { family: 'Manrope', size: 11 } }, grid: { color: 'rgba(15, 92, 89, .08)' } },
                    },
                },
            });
        }, reduceMotion ? 0 : 400);
    })();
</script>

<script>
    (() => {
        const page = document.getElementById('tahun-page');
        const search = document.getElementById('period-search');
        const rows = [...document.querySelectorAll('.period-row')];
        const empty = document.getElementById('period-empty-filter');
        const count = document.getElementById('visible-period-count');
        const footerCount = document.getElementById('footer-period-count');
        const clearBtn = document.getElementById('clear-search');
        const resetBtns = [document.getElementById('reset-filters'), ...document.querySelectorAll('[data-reset]')];
        const hlEls = [...document.querySelectorAll('[data-hl]')];
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        /* Angka ringkasan menghitung naik saat halaman dibuka */
        if (!reduceMotion) {
            document.querySelectorAll('[data-count]').forEach((el) => {
                const to = parseInt(el.dataset.count, 10) || 0;
                if (to === 0) return;
                el.textContent = 0;
                const begin = performance.now() + 250;
                const tick = (now) => {
                    if (now < begin) return requestAnimationFrame(tick);
                    const p = Math.min((now - begin) / 900, 1);
                    el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(tick);
                };
                requestAnimationFrame(tick);
            });
        }

        hlEls.forEach((el) => { el.dataset.orig = el.textContent.trim(); });

        /* Sorot kata yang dicari */
        const highlight = (el, q) => {
            const t = el.dataset.orig;
            el.textContent = t;
            if (!q) return;
            const i = t.toLowerCase().indexOf(q);
            if (i < 0) return;
            const mark = document.createElement('mark');
            mark.textContent = t.slice(i, i + q.length);
            el.textContent = '';
            el.append(t.slice(0, i), mark, t.slice(i + q.length));
        };

        const bump = (el) => { el.classList.remove('bump'); void el.offsetWidth; el.classList.add('bump'); };

        const updateRows = () => {
            const query = search.value.trim().toLowerCase();
            let visible = 0;
            rows.forEach((row) => {
                const matches = row.dataset.search.includes(query);
                const wasHidden = row.classList.contains('hidden');
                row.classList.toggle('hidden', !matches);
                if (matches) {
                    visible += 1;
                    if (wasHidden) { row.classList.remove('row-back'); void row.offsetWidth; row.classList.add('row-back'); }
                }
            });
            hlEls.forEach((el) => highlight(el, query));
            empty.classList.toggle('hidden', visible !== 0 || rows.length === 0);
            if (String(visible) !== count.textContent) bump(count);
            count.textContent = visible;
            footerCount.textContent = visible;
            resetBtns[0].hidden = query === '';
        };

        const reset = () => { search.value = ''; updateRows(); search.focus(); };

        search.addEventListener('input', updateRows);
        clearBtn.addEventListener('click', reset);
        resetBtns.forEach((b) => b && b.addEventListener('click', reset));

        /* Pintasan keyboard: "/" untuk mencari, Esc menghapus pencarian */
        document.addEventListener('keydown', (e) => {
            const tag = (e.target.tagName || '').toLowerCase();
            if (e.key === '/' && !['input', 'textarea', 'select'].includes(tag) && !e.metaKey && !e.ctrlKey) {
                e.preventDefault(); search.focus(); search.select();
            }
        });
        search.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && search.value) { e.stopPropagation(); search.value = ''; updateRows(); }
        });

        /* Konfirmasi hapus lewat dialog (cadangan: confirm() bawaan browser) */
        const dialog = document.getElementById('delete-dialog');
        const nameEl = document.getElementById('delete-name');
        const noteEl = document.getElementById('delete-note');
        const okBtn = document.getElementById('delete-confirm');
        const cancelBtn = document.getElementById('delete-cancel');
        let pending = null;

        document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
            form.addEventListener('submit', (e) => {
                if (form.dataset.ok === '1') return;
                e.preventDefault();
                const name = form.dataset.confirmDelete;
                if (typeof dialog.showModal !== 'function') {
                    if (confirm('Hapus tahun ajaran ini?')) { form.dataset.ok = '1'; form.submit(); }
                    return;
                }
                pending = form;
                nameEl.textContent = name;
                noteEl.textContent = form.dataset.aktif === '1' ? 'Periode ini sedang aktif. ' : '';
                dialog.showModal();
            });
        });
        cancelBtn.addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
        dialog.addEventListener('close', () => { pending = null; });
        okBtn.addEventListener('click', () => {
            if (!pending) return;
            okBtn.disabled = true;
            okBtn.textContent = 'Menghapus...';
            pending.dataset.ok = '1';
            pending.submit();
        });

        /* Setelah animasi masuk selesai, baris tidak dianimasikan ulang saat difilter */
        setTimeout(() => page.classList.add('is-ready'), 1600);
    })();
</script>
@endsection