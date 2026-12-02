@extends('layouts.admin')

@section('page-title', 'Data Kelas')
@section('page-description', 'Kelola data kelas dan jumlah siswa secara terpusat.')

@section('content')
@php
    $totalSiswa = $kelas->sum(fn ($item) => $item->siswas->count());
    $tingkatAktif = $kelas->map(fn ($item) => strtoupper(strtok(trim($item->nama), ' ')))->filter()->unique()->sort()->values();
    $tingkatLabel = $tingkatAktif->count() === 1 ? $tingkatAktif->first() : ($tingkatAktif->isNotEmpty() ? $tingkatAktif->implode(', ') : '-');
@endphp

<style>
    /* ============ TOKENS (sama dengan dashboard, siswa, dan guru BK) ============ */
    .kelas-page {
        --teal-900: #0F5C59; --teal-700: #16827D; --teal-100: #D6ECE9; --teal-50: #EEF7F6;
        --amber: #E8BF52; --amber-ink: #94600D;
        --ink: #0E3B38; --muted: #56706E; --line: #DCE7E5;
        --ease-out: cubic-bezier(.22, 1, .36, 1);
        --shadow-rest: 0 1px 2px rgba(15,92,89,.05), 0 10px 30px -14px rgba(15,92,89,.20);
        font-feature-settings: 'tnum' 1;
        display: grid; gap: 1.5rem;
    }
    .admin-content > .kelas-page { animation: none; }

    @keyframes k-rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    @keyframes k-row  { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    @keyframes k-back { from { background: #FBF1CF; } to { background: transparent; } }
    @keyframes k-bump { 0% { transform: scale(1); } 40% { transform: scale(1.18); } 100% { transform: scale(1); } }
    @keyframes k-pop  { from { opacity: 0; transform: translateY(10px) scale(.96); } to { opacity: 1; transform: none; } }

    /* ============ HEADER ============ */
    .kelas-page .page-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; animation: k-rise .7s var(--ease-out) backwards; }
    .kelas-page .page-desc { font-size: 1rem; font-weight: 500; color: var(--muted); }
    .kelas-page .btn-primary {
        display: inline-flex; align-items: center; gap: .5rem; border-radius: 12px; padding: .7rem 1.1rem;
        font-size: .875rem; font-weight: 700; color: #fff; background: linear-gradient(135deg, #16827D, #0F5C59);
        box-shadow: 0 8px 18px -10px rgba(15,92,89,.7);
    }
    .kelas-page .btn-primary svg { transition: transform .4s var(--ease-out); }
    .admin-content .kelas-page a[href].btn-primary { transition: transform .3s var(--ease-out), box-shadow .3s ease; }
    .admin-content .kelas-page a[href].btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 24px -10px rgba(15,92,89,.7); }
    .kelas-page .btn-primary:hover svg { transform: rotate(90deg); }

    /* ============ KARTU RINGKASAN ============ */
    .kelas-page .stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; }
    .kelas-page .stat {
        background: #fff; border: 1px solid var(--line); border-radius: 20px; padding: 1.5rem;
        box-shadow: var(--shadow-rest);
        animation: k-rise .7s var(--ease-out) backwards; animation-delay: calc(var(--i, 0) * 90ms + 100ms);
        transition: transform .35s var(--ease-out), box-shadow .35s ease, border-color .25s ease;
    }
    .kelas-page .stat:hover { transform: translateY(-3px); border-color: #BFD8D4; box-shadow: 0 1px 2px rgba(15,92,89,.05), 0 18px 34px -16px rgba(15,92,89,.35); }
    .kelas-page .stat-top { display: flex; align-items: flex-start; justify-content: space-between; }
    .kelas-page .stat-label { font-size: .9375rem; color: var(--muted); }
    .kelas-page .stat-icon { display: flex; height: 3rem; width: 3rem; align-items: center; justify-content: center; border-radius: 16px; background: var(--teal-50); color: var(--teal-700); transition: transform .45s var(--ease-out), background-color .3s ease; }
    .kelas-page .stat:hover .stat-icon { transform: rotate(-6deg) scale(1.08); background: var(--teal-100); }
    .kelas-page .stat-value { margin-top: 1.25rem; font-size: 2.25rem; font-weight: 800; letter-spacing: -.02em; color: var(--ink); font-variant-numeric: tabular-nums; }
    .kelas-page .stat-value--text { font-size: 1.875rem; }

    /* ============ KARTU DAFTAR ============ */
    .kelas-page .card {
        background: #fff; border: 1px solid var(--line); border-radius: 20px;
        box-shadow: var(--shadow-rest); overflow: hidden;
        animation: k-rise .7s var(--ease-out) backwards; animation-delay: 380ms;
    }
    .kelas-page .card-head { padding: 1.5rem 1.75rem; }
    .kelas-page .card-title { font-size: 1.25rem; font-weight: 800; color: var(--ink); letter-spacing: -.02em; }
    .kelas-page .card-sub { margin-top: .25rem; font-size: .875rem; color: var(--muted); }
    .kelas-page .card-sub strong { color: var(--ink); font-weight: 700; }
    .kelas-page .num { display: inline-block; }
    .kelas-page .num.bump { animation: k-bump .35s var(--ease-out); }

    /* ============ TOOLBAR ============ */
    .kelas-page .toolbar {
        display: flex; flex-wrap: wrap; align-items: center; gap: .75rem;
        padding: 1rem 1.75rem; background: linear-gradient(180deg, #F7FBFA, #F1F8F7);
        border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);
    }
    .kelas-page .field { position: relative; flex: 1 1 260px; max-width: 420px; }
    .kelas-page .control {
        width: 100%; height: 46px; border-radius: 14px; border: 1px solid #C9DAD7; background: #fff;
        font-size: .875rem; color: var(--ink); outline: none; padding: 0 3.2rem 0 2.8rem;
        transition: border-color .25s ease, box-shadow .25s ease;
    }
    .kelas-page .control::placeholder { color: #7F9694; }
    .kelas-page .control:hover { border-color: #A9C6C2; }
    .kelas-page .control:focus { border-color: var(--teal-700); box-shadow: 0 0 0 4px rgba(22,130,125,.15); }
    .kelas-page .control::-webkit-search-cancel-button { display: none; }
    .kelas-page .field-icon { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); pointer-events: none; color: var(--muted); transition: color .25s ease; }
    .kelas-page .field:focus-within .field-icon { color: var(--teal-700); }
    .kelas-page .kbd {
        position: absolute; right: .75rem; top: 50%; transform: translateY(-50%); pointer-events: none;
        min-width: 1.5rem; text-align: center; padding: .1rem .4rem; border-radius: 6px; border: 1px solid #C9DAD7;
        background: #F1F8F7; color: var(--muted); font-size: .75rem; font-weight: 700; opacity: 0; transition: opacity .2s ease;
    }
    .kelas-page .control:placeholder-shown:not(:focus) ~ .kbd { opacity: 1; }
    .kelas-page .clear-btn {
        position: absolute; right: .5rem; top: 50%; transform: translateY(-50%); display: none;
        height: 32px; width: 32px; align-items: center; justify-content: center; border-radius: 10px; color: var(--muted);
        transition: background-color .2s ease, color .2s ease;
    }
    .kelas-page .clear-btn:hover { background: var(--teal-50); color: var(--teal-900); }
    .kelas-page .control:not(:placeholder-shown) ~ .clear-btn { display: inline-flex; }
    .kelas-page .reset-btn {
        display: inline-flex; align-items: center; gap: .4rem; height: 46px; padding: 0 .9rem; border-radius: 14px;
        font-size: .8125rem; font-weight: 700; color: var(--amber-ink); background: #FBF1CF;
        animation: k-pop .3s var(--ease-out) both; transition: background-color .2s ease;
    }
    .kelas-page .reset-btn:hover { background: #F6E3A0; }
    .kelas-page .reset-btn[hidden] { display: none; }

    /* ============ TABEL (desktop) ============ */
    .kelas-page .table-wrap { overflow-x: auto; }
    .kelas-page .kelas-table { display: none; width: 100%; min-width: 760px; text-align: left; font-size: .875rem; border-collapse: collapse; }
    @media (min-width: 768px) { .kelas-page .kelas-table { display: table; } .kelas-page .cards { display: none !important; } }
    .kelas-page .kelas-table thead th { padding: .9rem 1.75rem; font-size: .8125rem; font-weight: 700; color: var(--muted); background: #fff; border-bottom: 1px solid var(--line); }
    .kelas-page .kelas-table tbody td { padding: 1rem 1.75rem; border-bottom: 1px solid #EDF3F2; vertical-align: middle; }
    .kelas-page .kelas-table tbody tr:last-child td { border-bottom: 0; }
    .kelas-page .kelas-table tbody tr.class-row { transition: background-color .25s ease; }
    .kelas-page .kelas-table tbody tr.class-row:hover { background-color: var(--teal-50); }
    .kelas-page .kelas-table tbody tr.class-row td:first-child { box-shadow: inset 0 0 0 0 var(--teal-700); transition: box-shadow .3s var(--ease-out); }
    .kelas-page .kelas-table tbody tr.class-row:hover td:first-child { box-shadow: inset 3px 0 0 0 var(--teal-700); }
    .kelas-page .class-row, .kelas-page .class-card { animation: k-row .55s var(--ease-out) backwards; animation-delay: calc(var(--r, 0) * 40ms + 480ms); }
    .kelas-page.is-ready .class-row, .kelas-page.is-ready .class-card { animation: none; }
    .kelas-page .class-row.row-back, .kelas-page .class-card.row-back { animation: k-back 1.1s ease-out; }

    .kelas-page .no { color: var(--muted); font-variant-numeric: tabular-nums; }
    .kelas-page .name { font-weight: 700; color: var(--ink); }
    .kelas-page .siswa-count { color: var(--muted); font-variant-numeric: tabular-nums; }
    .kelas-page mark { background: #F6E3A0; color: var(--ink); border-radius: 4px; padding: 0 .1rem; }
    .kelas-page .chip { display: inline-flex; align-items: center; gap: .4rem; border-radius: 999px; padding: .25rem .75rem; font-size: .75rem; font-weight: 700; }
    .kelas-page .chip--level { background: #DFF2EF; color: #0F6B66; }
    .kelas-page .chip--active { background: #DCF4E7; color: #198754; }
    .kelas-page .chip--active i { height: .5rem; width: .5rem; border-radius: 50%; background: #198754; }

    /* aksi: redup sampai baris disorot (selalu terlihat di layar sentuh) */
    .kelas-page .actions { display: flex; justify-content: flex-end; gap: .35rem; }
    .kelas-page .icon-btn { display: inline-flex; height: 2.25rem; width: 2.25rem; align-items: center; justify-content: center; border-radius: 10px; color: var(--muted); opacity: .6; }
    .kelas-page .class-row:hover .icon-btn, .kelas-page .icon-btn:focus-visible { opacity: 1; }
    .kelas-page .icon-btn svg { transition: transform .35s var(--ease-out); }
    .kelas-page .icon-btn:hover svg { transform: scale(1.15); }
    .admin-content .kelas-page a[href].icon-btn,
    .admin-content .kelas-page button[type="submit"].icon-btn { transition: background-color .2s ease, color .2s ease, opacity .25s ease; }
    .admin-content .kelas-page a[href].icon-btn:hover,
    .admin-content .kelas-page button[type="submit"].icon-btn:hover { box-shadow: none; }
    .admin-content .kelas-page a[href].icon-btn--edit:hover { background: var(--teal-100); color: var(--teal-900); }
    .admin-content .kelas-page button[type="submit"].icon-btn--del:hover { background: #FDECEC; color: #B42318; }
    @media (hover: none) { .kelas-page .icon-btn { opacity: 1; } }

    /* ============ KARTU KELAS (mobile) ============ */
    .kelas-page .cards { display: grid; gap: .75rem; padding: 1rem; }
    .kelas-page .class-card { border: 1px solid var(--line); border-radius: 16px; padding: 1rem; background: #fff; transition: border-color .25s ease, box-shadow .3s ease; }
    .kelas-page .class-card:hover { border-color: #BFD8D4; box-shadow: var(--shadow-rest); }
    .kelas-page .class-card .row { display: flex; align-items: flex-start; justify-content: space-between; gap: .75rem; }
    .kelas-page .class-card .row + .row { margin-top: .75rem; align-items: center; }
    .kelas-page .class-card .icon-btn { opacity: 1; }

    /* ============ KOSONG ============ */
    .kelas-page .empty { padding: 3.5rem 1.5rem; text-align: center; }
    .kelas-page .empty-icon { display: inline-flex; height: 3.25rem; width: 3.25rem; align-items: center; justify-content: center; border-radius: 50%; background: var(--teal-100); color: var(--teal-900); }
    .kelas-page .empty-title { margin-top: .9rem; font-size: .9375rem; font-weight: 800; color: var(--ink); }
    .kelas-page .empty-sub { margin-top: .25rem; font-size: .8125rem; color: var(--muted); }
    .kelas-page .empty-btn { margin-top: 1rem; display: inline-flex; align-items: center; gap: .4rem; border-radius: 10px; padding: .55rem .9rem; font-size: .8125rem; font-weight: 700; color: var(--teal-900); background: var(--teal-50); border: 1px solid var(--teal-100); transition: background-color .2s ease; }
    .kelas-page .empty-btn:hover { background: var(--teal-100); }

    .kelas-page .card-foot { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: 1rem 1.75rem; border-top: 1px solid var(--line); background: #FAFCFC; font-size: .875rem; color: var(--muted); }
    .kelas-page .card-foot strong { color: var(--ink); }

    /* ============ DIALOG HAPUS ============ */
    .kelas-page dialog.confirm { width: min(92vw, 26rem); padding: 0; border: 1px solid var(--line); border-radius: 22px; color: var(--ink); box-shadow: 0 40px 80px -30px rgba(7,63,61,.55); }
    .kelas-page dialog.confirm[open] { animation: k-pop .32s var(--ease-out) both; }
    .kelas-page dialog.confirm::backdrop { background: rgba(5,47,45,.5); backdrop-filter: blur(3px); }
    .kelas-page .confirm-body { padding: 1.75rem 1.75rem 1.25rem; }
    .kelas-page .confirm-icon { display: inline-flex; height: 3rem; width: 3rem; align-items: center; justify-content: center; border-radius: 50%; background: #FDECEC; color: #B42318; }
    .kelas-page .confirm-title { margin-top: 1rem; font-size: 1.125rem; font-weight: 800; letter-spacing: -.01em; }
    .kelas-page .confirm-desc { margin-top: .4rem; font-size: .875rem; line-height: 1.55; color: var(--muted); }
    .kelas-page .confirm-desc strong { color: var(--ink); }
    .kelas-page .confirm-actions { display: flex; justify-content: flex-end; gap: .6rem; padding: 0 1.75rem 1.5rem; }
    .kelas-page .btn-ghost, .kelas-page .btn-danger { border-radius: 12px; padding: .65rem 1.05rem; font-size: .875rem; font-weight: 700; transition: transform .25s var(--ease-out), background-color .2s ease, box-shadow .25s ease; }
    .kelas-page .btn-ghost { color: var(--ink); background: #EEF4F3; }
    .kelas-page .btn-ghost:hover { background: #E1ECEA; }
    .kelas-page .btn-danger { color: #fff; background: #C8372D; }
    .kelas-page .btn-danger:hover { background: #B42318; transform: translateY(-1px); box-shadow: 0 10px 18px -8px rgba(180,35,24,.6); }
    .kelas-page .btn-danger[disabled] { opacity: .7; pointer-events: none; }

    @media (max-width: 900px) { .kelas-page .stats { grid-template-columns: 1fr; } }
    @media (max-width: 640px) {
        .kelas-page .card-head, .kelas-page .toolbar, .kelas-page .card-foot { padding-left: 1.1rem; padding-right: 1.1rem; }
        .kelas-page .field { flex: 1 1 100%; max-width: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .kelas-page *, .kelas-page *::before, .kelas-page *::after { animation: none !important; transition-duration: .01ms !important; }
    }
</style>
@include('admin.partials.page-head-styles')

<div class="kelas-page" id="kelas-page">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Data Kelas <span class="a-eyebrow-sep">&bull;</span> <time>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</time></span>
            <h2 class="a-head-title">Manajemen Data Kelas</h2>
            <p class="a-head-desc">Kelola data kelas dan jumlah siswa secara terpusat.</p>
        </div>
        <div class="a-head-acts">
            <a href="{{ route('admin.kelas.create') }}" class="a-hbtn a-hbtn--primary" data-add>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Tambah kelas
            </a>
        </div>
    </header>

    <div class="stats">
        <div class="stat" style="--i: 0;">
            <div class="stat-top"><p class="stat-label">Total kelas</p><span class="stat-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 5.5v15A2.5 2.5 0 0 1 6.5 23H20V3H6.5A2.5 2.5 0 0 0 4 5.5Z"/></svg></span></div>
            <p class="stat-value" data-count="{{ $kelas->count() }}">{{ $kelas->count() }}</p>
        </div>
        <div class="stat" style="--i: 1;">
            <div class="stat-top"><p class="stat-label">Total siswa</p><span class="stat-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span></div>
            <p class="stat-value" data-count="{{ $totalSiswa }}">{{ $totalSiswa }}</p>
        </div>
        <div class="stat" style="--i: 2;">
            <div class="stat-top"><p class="stat-label">Tingkat aktif</p><span class="stat-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></span></div>
            <p class="stat-value stat-value--text">{{ $tingkatLabel }}</p>
        </div>
    </div>

    <section class="card" aria-labelledby="daftar-kelas-heading">
        <div class="card-head">
            <h2 id="daftar-kelas-heading" class="card-title">Daftar kelas</h2>
            <p class="card-sub">Menampilkan <strong id="visible-class-count" class="num">{{ $kelas->count() }}</strong> dari <strong>{{ $kelas->count() }}</strong> kelas</p>
        </div>

        <div class="toolbar">
            <div class="field">
                <label for="class-search" class="sr-only">Cari nama kelas</label>
                <svg class="field-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <input id="class-search" type="search" placeholder="Cari nama kelas" autocomplete="off" class="control">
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
            <table class="kelas-table">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama kelas</th>
                        <th scope="col">Tingkat</th>
                        <th scope="col">Jumlah siswa</th>
                        <th scope="col">Status</th>
                        <th scope="col" style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelas as $item)
                        @php $tingkat = strtoupper(strtok(trim($item->nama), ' ')); $jumlahSiswa = $item->siswas->count(); @endphp
                        <tr class="class-row" style="--r: {{ min($loop->index, 12) }};" data-search="{{ mb_strtolower($item->nama) }}">
                            <td><span class="no">{{ $loop->iteration }}</span></td>
                            <td><span class="name" data-hl>{{ $item->nama }}</span></td>
                            <td><span class="chip chip--level">{{ $tingkat }}</span></td>
                            <td><span class="siswa-count">{{ $jumlahSiswa }} siswa</span></td>
                            <td><span class="chip chip--active"><i></i>Aktif</span></td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.kelas.edit', $item) }}" class="icon-btn icon-btn--edit focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]" aria-label="Edit {{ $item->nama }}" title="Edit kelas">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.kelas.destroy', $item) }}" method="POST" data-confirm-delete="{{ $item->nama }}" data-siswa="{{ $jumlahSiswa }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn--del focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]" aria-label="Hapus {{ $item->nama }}" title="Hapus kelas">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <span class="empty-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 5.5v15A2.5 2.5 0 0 1 6.5 23H20V3H6.5A2.5 2.5 0 0 0 4 5.5Z"/></svg></span>
                                    <p class="empty-title">Belum ada data kelas</p>
                                    <p class="empty-sub">Tambahkan kelas pertama untuk mulai mengelola siswa.</p>
                                    <a href="{{ route('admin.kelas.create') }}" class="empty-btn">Tambah kelas</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    <tr id="class-empty-filter" class="hidden">
                        <td colspan="6">
                            <div class="empty">
                                <span class="empty-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg></span>
                                <p class="empty-title">Tidak ada kelas yang cocok</p>
                                <p class="empty-sub">Coba kata kunci lain.</p>
                                <button type="button" class="empty-btn" data-reset>Reset pencarian</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="cards">
                @forelse($kelas as $item)
                    @php $tingkat = strtoupper(strtok(trim($item->nama), ' ')); $jumlahSiswa = $item->siswas->count(); @endphp
                    <article class="class-card" style="--r: {{ min($loop->index, 8) }};" data-search="{{ mb_strtolower($item->nama) }}">
                        <div class="row">
                            <div>
                                <p class="name" data-hl>{{ $item->nama }}</p>
                                <p class="siswa-count" style="margin-top:.25rem; font-size:.875rem;">{{ $jumlahSiswa }} siswa</p>
                            </div>
                            <span class="chip chip--active"><i></i>Aktif</span>
                        </div>
                        <div class="row">
                            <span class="chip chip--level">{{ $tingkat }}</span>
                            <div class="actions">
                                <a href="{{ route('admin.kelas.edit', $item) }}" class="icon-btn icon-btn--edit focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]" aria-label="Edit {{ $item->nama }}">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                </a>
                                <form action="{{ route('admin.kelas.destroy', $item) }}" method="POST" data-confirm-delete="{{ $item->nama }}" data-siswa="{{ $jumlahSiswa }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="icon-btn icon-btn--del focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]" aria-label="Hapus {{ $item->nama }}">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="empty-sub" style="padding:2.5rem 0; text-align:center;">Belum ada data kelas.</p>
                @endforelse
                <p id="class-card-empty-filter" class="hidden empty-sub" style="padding:2.5rem 0; text-align:center;">Tidak ada kelas yang cocok.</p>
            </div>
        </div>

        <div class="card-foot">
            <span>Menampilkan <strong id="footer-class-count">{{ $kelas->count() }}</strong> kelas</span>
            <span class="hidden sm:inline">Tekan <kbd class="kbd" style="position:static; transform:none; opacity:1; display:inline-block;">/</kbd> untuk mencari</span>
        </div>
    </section>

    <!-- Dialog konfirmasi hapus -->
    <dialog id="delete-dialog" class="confirm" aria-labelledby="delete-title" aria-describedby="delete-desc">
        <div class="confirm-body">
            <span class="confirm-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
            </span>
            <h3 id="delete-title" class="confirm-title">Hapus kelas ini?</h3>
            <p id="delete-desc" class="confirm-desc"><strong id="delete-name">Kelas</strong> akan dihapus dari daftar. <span id="delete-note"></span>Tindakan ini tidak bisa dibatalkan.</p>
        </div>
        <div class="confirm-actions">
            <button type="button" id="delete-cancel" class="btn-ghost" autofocus>Batal</button>
            <button type="button" id="delete-confirm" class="btn-danger">Hapus kelas</button>
        </div>
    </dialog>
</div>

<script>
    (() => {
        const page = document.getElementById('kelas-page');
        const search = document.getElementById('class-search');
        const rows = [...document.querySelectorAll('.class-row')];
        const cards = [...document.querySelectorAll('.class-card')];
        const empty = document.getElementById('class-empty-filter');
        const cardEmpty = document.getElementById('class-card-empty-filter');
        const count = document.getElementById('visible-class-count');
        const footerCount = document.getElementById('footer-class-count');
        const clearBtn = document.getElementById('clear-search');
        const resetBtns = [document.getElementById('reset-filters'), ...document.querySelectorAll('[data-reset]')];
        const hlEls = [...document.querySelectorAll('[data-hl]')];
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        /* Angka ringkasan menghitung naik saat halaman dibuka */
        if (!reduceMotion) {
            document.querySelectorAll('[data-count]').forEach((el, i) => {
                const to = parseInt(el.dataset.count, 10) || 0;
                if (to === 0) return;
                el.textContent = 0;
                const duration = 900;
                const begin = performance.now() + 250 + i * 90;
                const tick = (now) => {
                    if (now < begin) return requestAnimationFrame(tick);
                    const p = Math.min((now - begin) / duration, 1);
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

        const applyFilter = (list, query) => {
            let visible = 0;
            list.forEach((item) => {
                const matches = item.dataset.search.includes(query);
                const wasHidden = item.classList.contains('hidden');
                item.classList.toggle('hidden', !matches);
                if (matches) {
                    visible += 1;
                    if (wasHidden) { item.classList.remove('row-back'); void item.offsetWidth; item.classList.add('row-back'); }
                }
            });
            return visible;
        };

        const updateRows = () => {
            const query = search.value.trim().toLowerCase();
            const visible = applyFilter(rows, query);
            const visibleCards = applyFilter(cards, query);
            hlEls.forEach((el) => highlight(el, query));
            empty.classList.toggle('hidden', visible !== 0 || rows.length === 0);
            cardEmpty.classList.toggle('hidden', visibleCards !== 0 || cards.length === 0);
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
                    if (confirm(`Hapus kelas "${name}"? Tindakan ini tidak dapat dibatalkan.`)) { form.dataset.ok = '1'; form.submit(); }
                    return;
                }
                pending = form;
                nameEl.textContent = name;
                const n = parseInt(form.dataset.siswa, 10) || 0;
                noteEl.textContent = n > 0 ? `Kelas ini masih memiliki ${n} siswa. ` : '';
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
        setTimeout(() => page.classList.add('is-ready'), 1500);
    })();
</script>
@endsection