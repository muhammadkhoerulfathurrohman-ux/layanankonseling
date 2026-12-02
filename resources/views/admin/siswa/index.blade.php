@extends('layouts.admin')
@section('page-title', 'Data Siswa')

@section('content')
@php
    $kelasOptions = $siswas->map(fn ($siswa) => $siswa->kelas->nama ?? 'Belum ada kelas')->unique()->sort()->values();
@endphp

<style>
    /* ============ TOKENS (sama dengan dashboard) ============ */
    .siswa-page {
        --teal-900: #0F5C59; --teal-700: #16827D; --teal-100: #D6ECE9; --teal-50: #EEF7F6;
        --amber: #E8BF52; --amber-ink: #94600D;
        --ink: #0E3B38; --muted: #56706E; --line: #DCE7E5;
        --ease-out: cubic-bezier(.22, 1, .36, 1);
        --shadow-rest: 0 1px 2px rgba(15,92,89,.05), 0 10px 30px -14px rgba(15,92,89,.20);
        font-feature-settings: 'tnum' 1;
    }
    .admin-content > .siswa-page { animation: none; }

    @keyframes s-rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    @keyframes s-row  { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    @keyframes s-back { from { background: #FBF1CF; } to { background: transparent; } }
    @keyframes s-bump { 0% { transform: scale(1); } 40% { transform: scale(1.18); } 100% { transform: scale(1); } }
    @keyframes s-pop  { from { opacity: 0; transform: translateY(10px) scale(.96); } to { opacity: 1; transform: none; } }

    /* ============ KARTU ============ */
    .siswa-page .card {
        background: #fff; border: 1px solid var(--line); border-radius: 20px;
        box-shadow: var(--shadow-rest); overflow: hidden;
        animation: s-rise .7s var(--ease-out) backwards;
    }
    .siswa-page .card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.5rem 1.75rem; }
    .siswa-page .card-title { font-size: 1.25rem; font-weight: 800; color: var(--ink); letter-spacing: -.02em; }
    .siswa-page .card-sub { margin-top: .25rem; font-size: .875rem; color: var(--muted); }
    .siswa-page .card-sub strong { color: var(--ink); font-weight: 700; }
    .siswa-page .num { display: inline-block; }
    .siswa-page .num.bump { animation: s-bump .35s var(--ease-out); }

    .siswa-page .btn-primary {
        display: inline-flex; align-items: center; gap: .5rem; border-radius: 12px; padding: .7rem 1.1rem;
        font-size: .875rem; font-weight: 700; color: #fff; background: linear-gradient(135deg, #16827D, #0F5C59);
        box-shadow: 0 8px 18px -10px rgba(15,92,89,.7);
    }
    .siswa-page .btn-primary svg { transition: transform .4s var(--ease-out); }
    .admin-content .siswa-page a[href].btn-primary { transition: transform .3s var(--ease-out), box-shadow .3s ease; }
    .admin-content .siswa-page a[href].btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 24px -10px rgba(15,92,89,.7); }
    .siswa-page .btn-primary:hover svg { transform: rotate(90deg); }

    /* ============ TOOLBAR ============ */
    .siswa-page .toolbar {
        display: flex; flex-wrap: wrap; align-items: center; gap: .75rem;
        padding: 1rem 1.75rem; background: linear-gradient(180deg, #F7FBFA, #F1F8F7);
        border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);
    }
    .siswa-page .field { position: relative; }
    .siswa-page .field--search { flex: 1 1 260px; max-width: 420px; }
    .siswa-page .field--select { flex: 0 1 210px; }
    .siswa-page .control {
        width: 100%; height: 46px; border-radius: 14px; border: 1px solid #C9DAD7; background: #fff;
        font-size: .875rem; color: var(--ink); outline: none;
        transition: border-color .25s ease, box-shadow .25s ease;
    }
    .siswa-page .control::placeholder { color: #7F9694; }
    .siswa-page .control:hover { border-color: #A9C6C2; }
    .siswa-page .control:focus { border-color: var(--teal-700); box-shadow: 0 0 0 4px rgba(22,130,125,.15); }
    .siswa-page .control--search { padding: 0 3.2rem 0 2.8rem; }
    .siswa-page .control--select { padding: 0 2.4rem 0 1rem; font-weight: 600; appearance: none; -webkit-appearance: none; }
    .siswa-page .control--search::-webkit-search-cancel-button { display: none; }
    .siswa-page .field-icon { position: absolute; top: 50%; transform: translateY(-50%); pointer-events: none; color: var(--muted); transition: color .25s ease; }
    .siswa-page .field-icon--left { left: 1rem; }
    .siswa-page .field-icon--right { right: 1rem; }
    .siswa-page .field--search:focus-within .field-icon--left { color: var(--teal-700); }

    .siswa-page .kbd {
        position: absolute; right: .75rem; top: 50%; transform: translateY(-50%); pointer-events: none;
        min-width: 1.5rem; text-align: center; padding: .1rem .4rem; border-radius: 6px; border: 1px solid #C9DAD7;
        background: #F1F8F7; color: var(--muted); font-size: .75rem; font-weight: 700; opacity: 0; transition: opacity .2s ease;
    }
    .siswa-page .control--search:placeholder-shown:not(:focus) ~ .kbd { opacity: 1; }
    .siswa-page .clear-btn {
        position: absolute; right: .5rem; top: 50%; transform: translateY(-50%); display: none;
        height: 32px; width: 32px; align-items: center; justify-content: center; border-radius: 10px; color: var(--muted);
        transition: background-color .2s ease, color .2s ease;
    }
    .siswa-page .clear-btn:hover { background: var(--teal-50); color: var(--teal-900); }
    .siswa-page .control--search:not(:placeholder-shown) ~ .clear-btn { display: inline-flex; }

    .siswa-page .reset-btn {
        display: inline-flex; align-items: center; gap: .4rem; height: 46px; padding: 0 .9rem; border-radius: 14px;
        font-size: .8125rem; font-weight: 700; color: var(--amber-ink); background: #FBF1CF;
        animation: s-pop .3s var(--ease-out) both; transition: background-color .2s ease;
    }
    .siswa-page .reset-btn:hover { background: #F6E3A0; }
    .siswa-page .reset-btn[hidden] { display: none; }

    /* ============ TABEL ============ */
    .siswa-page .table-wrap { overflow-x: auto; }
    .siswa-page .siswa-table { width: 100%; min-width: 700px; text-align: left; font-size: .875rem; border-collapse: collapse; }
    .siswa-page .siswa-table thead th {
        padding: .9rem 1.75rem; font-size: .8125rem; font-weight: 700; color: var(--muted);
        text-transform: none; letter-spacing: 0; background: #fff; border-bottom: 1px solid var(--line);
    }
    .siswa-page .siswa-table tbody td { padding: 1rem 1.75rem; border-bottom: 1px solid #EDF3F2; vertical-align: middle; }
    .siswa-page .siswa-table tbody tr:last-child td { border-bottom: 0; }
    .siswa-page .siswa-table tbody tr.student-row { position: relative; transition: background-color .25s ease; }
    .siswa-page .siswa-table tbody tr.student-row:hover { background-color: var(--teal-50); }
    .siswa-page .siswa-table tbody tr.student-row td:first-child { box-shadow: inset 0 0 0 0 var(--teal-700); transition: box-shadow .3s var(--ease-out); }
    .siswa-page .siswa-table tbody tr.student-row:hover td:first-child { box-shadow: inset 3px 0 0 0 var(--teal-700); }
    .siswa-page .student-row { animation: s-row .55s var(--ease-out) backwards; animation-delay: calc(var(--r, 0) * 40ms + 200ms); }
    .siswa-page .student-row { cursor: pointer; }
    .siswa-page.is-ready .student-row { animation: none; }
    .siswa-page .student-row.row-back { animation: s-back 1.1s ease-out; }

    .siswa-page .nis { font-weight: 700; color: var(--teal-900); font-variant-numeric: tabular-nums; }
    .siswa-page .name { font-weight: 700; color: var(--ink); }
    .siswa-page .student-profile-link { display: inline-flex; align-items: center; gap: .75rem; border-radius: 10px; color: inherit; text-decoration: none; }
    .siswa-page .student-profile-link:hover .name { color: var(--teal-700); text-decoration: underline; text-decoration-color: rgba(22,130,125,.45); text-underline-offset: 3px; }
    .siswa-page .student-profile-link:focus-visible { outline: 3px solid #D99A2B; outline-offset: 4px; }
    .siswa-page .avatar {
        display: flex; height: 2.6rem; width: 2.6rem; flex-shrink: 0; align-items: center; justify-content: center;
        border-radius: 50%; color: #fff; font-size: .875rem; font-weight: 700;
        background: linear-gradient(135deg, #16827D, #0B4B48);
        box-shadow: 0 0 0 3px #fff, 0 0 0 4px var(--teal-100);
        transition: transform .45s var(--ease-out), box-shadow .3s ease;
    }
    .siswa-page .student-row:hover .avatar { transform: scale(1.08) rotate(-4deg); box-shadow: 0 0 0 3px #fff, 0 0 0 5px var(--amber); }
    .siswa-page mark { background: #F6E3A0; color: var(--ink); border-radius: 4px; padding: 0 .1rem; }

    .siswa-page .kelas-badge { display: inline-flex; align-items: center; border-radius: 999px; padding: .25rem .75rem; font-size: .75rem; font-weight: 700; background: #DFF2EF; color: #0F6B66; }
    .siswa-page .kelas-badge--none { background: #FBEFD5; color: var(--amber-ink); }

    /* aksi: redup sampai baris disorot (selalu terlihat di layar sentuh) */
    .siswa-page .actions { display: flex; justify-content: flex-end; gap: .35rem; }
    .siswa-page .icon-btn {
        display: inline-flex; height: 2.25rem; width: 2.25rem; align-items: center; justify-content: center;
        border-radius: 10px; color: var(--muted); opacity: .6;
    }
    .siswa-page .student-row:hover .icon-btn, .siswa-page .icon-btn:focus-visible { opacity: 1; }
    .siswa-page .icon-btn svg { transition: transform .35s var(--ease-out); }
    .siswa-page .icon-btn:hover svg { transform: scale(1.15); }
    .admin-content .siswa-page a[href].icon-btn,
    .admin-content .siswa-page button[type="submit"].icon-btn { transition: background-color .2s ease, color .2s ease, opacity .25s ease; }
    .admin-content .siswa-page a[href].icon-btn:hover,
    .admin-content .siswa-page button[type="submit"].icon-btn:hover { box-shadow: none; }
    .admin-content .siswa-page a[href].icon-btn--edit:hover { background: var(--teal-100); color: var(--teal-900); }
    .admin-content .siswa-page button[type="submit"].icon-btn--del:hover { background: #FDECEC; color: #B42318; }
    @media (hover: none) { .siswa-page .icon-btn { opacity: 1; } }

    /* ============ KOSONG ============ */
    .siswa-page .empty { padding: 3.5rem 1.5rem; text-align: center; }
    .siswa-page .empty-icon { display: inline-flex; height: 3.25rem; width: 3.25rem; align-items: center; justify-content: center; border-radius: 50%; background: var(--teal-100); color: var(--teal-900); }
    .siswa-page .empty-title { margin-top: .9rem; font-size: .9375rem; font-weight: 800; color: var(--ink); }
    .siswa-page .empty-sub { margin-top: .25rem; font-size: .8125rem; color: var(--muted); }
    .siswa-page .empty-btn { margin-top: 1rem; display: inline-flex; align-items: center; gap: .4rem; border-radius: 10px; padding: .55rem .9rem; font-size: .8125rem; font-weight: 700; color: var(--teal-900); background: var(--teal-50); border: 1px solid var(--teal-100); transition: background-color .2s ease; }
    .siswa-page .empty-btn:hover { background: var(--teal-100); }

    .siswa-page .card-foot { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: 1rem 1.75rem; border-top: 1px solid var(--line); background: #FAFCFC; font-size: .875rem; color: var(--muted); }
    .siswa-page .card-foot strong { color: var(--ink); }

    /* ============ DIALOG HAPUS ============ */
    .siswa-page dialog.confirm {
        width: min(92vw, 26rem); padding: 0; border: 1px solid var(--line); border-radius: 22px; color: var(--ink);
        box-shadow: 0 40px 80px -30px rgba(7,63,61,.55);
    }
    .siswa-page dialog.confirm[open] { animation: s-pop .32s var(--ease-out) both; }
    .siswa-page dialog.confirm::backdrop { background: rgba(5,47,45,.5); backdrop-filter: blur(3px); }
    .siswa-page .confirm-body { padding: 1.75rem 1.75rem 1.25rem; }
    .siswa-page .confirm-icon { display: inline-flex; height: 3rem; width: 3rem; align-items: center; justify-content: center; border-radius: 50%; background: #FDECEC; color: #B42318; }
    .siswa-page .confirm-title { margin-top: 1rem; font-size: 1.125rem; font-weight: 800; letter-spacing: -.01em; }
    .siswa-page .confirm-desc { margin-top: .4rem; font-size: .875rem; line-height: 1.55; color: var(--muted); }
    .siswa-page .confirm-desc strong { color: var(--ink); }
    .siswa-page .confirm-actions { display: flex; justify-content: flex-end; gap: .6rem; padding: 0 1.75rem 1.5rem; }
    .siswa-page .btn-ghost, .siswa-page .btn-danger { border-radius: 12px; padding: .65rem 1.05rem; font-size: .875rem; font-weight: 700; transition: transform .25s var(--ease-out), background-color .2s ease, box-shadow .25s ease; }
    .siswa-page .btn-ghost { color: var(--ink); background: #EEF4F3; }
    .siswa-page .btn-ghost:hover { background: #E1ECEA; }
    .siswa-page .btn-danger { color: #fff; background: #C8372D; }
    .siswa-page .btn-danger:hover { background: #B42318; transform: translateY(-1px); box-shadow: 0 10px 18px -8px rgba(180,35,24,.6); }
    .siswa-page .btn-danger[disabled] { opacity: .7; pointer-events: none; }

    @media (max-width: 640px) {
        .siswa-page .card-head, .siswa-page .toolbar, .siswa-page .card-foot { padding-left: 1.1rem; padding-right: 1.1rem; }
        .siswa-page .field--search, .siswa-page .field--select { flex: 1 1 100%; max-width: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .siswa-page *, .siswa-page *::before, .siswa-page *::after { animation: none !important; transition-duration: .01ms !important; }
    }
</style>
@include('admin.partials.page-head-styles')

<div class="siswa-page" id="siswa-page">
<header class="a-head a-head--spaced">
    <div class="a-head-main">
        <span class="a-eyebrow"><i></i> Administrasi &middot; Data Siswa <span class="a-eyebrow-sep">&bull;</span> <time>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</time></span>
        <h2 class="a-head-title">Manajemen Data Siswa</h2>
        <p class="a-head-desc">Kelola daftar siswa yang mendaftar mandiri, NIS, penempatan kelas, dan profil akademik.</p>
    </div>
</header>
<section class="card" aria-labelledby="daftar-siswa-heading">
    <div class="card-head">
        <div>
            <h3 id="daftar-siswa-heading" class="card-title">Daftar siswa</h3>
            <p class="card-sub">Menampilkan <strong id="visible-student-count" class="num">{{ $siswas->count() }}</strong> dari <strong>{{ $siswas->count() }}</strong> siswa aktif</p>
        </div>
    </div>

    <div class="toolbar">
        <div class="field field--search">
            <label for="student-search" class="sr-only">Cari siswa</label>
            <svg class="field-icon field-icon--left" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            <input id="student-search" type="search" placeholder="Cari nama atau NIS" autocomplete="off" class="control control--search">
            <kbd class="kbd" aria-hidden="true">/</kbd>
            <button type="button" id="clear-search" class="clear-btn" aria-label="Hapus pencarian">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="field field--select">
            <label for="class-filter" class="sr-only">Filter kelas</label>
            <select id="class-filter" class="control control--select">
                <option value="">Semua kelas</option>
                @foreach($kelasOptions as $kelas)
                    <option value="{{ strtolower($kelas) }}">{{ $kelas }}</option>
                @endforeach
            </select>
            <svg class="field-icon field-icon--right" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
        </div>

        <button type="button" id="reset-filters" class="reset-btn" hidden>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
            Reset filter
        </button>
    </div>

    <div class="table-wrap">
        <table class="siswa-table">
            <thead>
                <tr>
                    <th scope="col">NIS</th>
                    <th scope="col">Nama siswa</th>
                    <th scope="col">Kelas</th>
                    <th scope="col" style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                @forelse($siswas as $s)
                    @php
                        $kelasNama = $s->kelas->nama ?? 'Belum ada kelas';
                        $belumKelas = ($s->kelas->nama ?? null) === null;
                    @endphp
                    <tr class="student-row" style="--r: {{ min($loop->index, 12) }};" data-profile-url="{{ route('admin.siswa.show', $s->id) }}" data-search="{{ strtolower($s->nama . ' ' . $s->nis) }}" data-class="{{ strtolower($kelasNama) }}">
                        <td><span class="nis" data-hl>{{ $s->nis }}</span></td>
                        <td>
                            <a href="{{ route('admin.siswa.show', $s->id) }}" class="student-profile-link" aria-label="Lihat profil {{ $s->nama }}">
                                <span class="avatar">@if($s->foto_profil)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($s->foto_profil) }}" alt="Foto {{ $s->nama }}" class="h-full w-full rounded-full object-cover">@else{{ strtoupper(substr($s->nama, 0, 1)) }}@endif</span>
                                <span class="name" data-hl>{{ $s->nama }}</span>
                            </a>
                        </td>
                        <td><span class="kelas-badge {{ $belumKelas ? 'kelas-badge--none' : '' }}">{{ $kelasNama }}</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.siswa.edit', $s->id) }}" class="icon-btn icon-btn--edit focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]" aria-label="Edit {{ $s->nama }}" title="Edit siswa">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                </a>
                                <form action="{{ route('admin.siswa.destroy', $s->id) }}" method="POST" class="delete-form" data-nama="{{ $s->nama }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="icon-btn icon-btn--del focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]" aria-label="Hapus {{ $s->nama }}" title="Hapus siswa">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty">
                                <span class="empty-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                                </span>
                                <p class="empty-title">Belum ada siswa terdaftar</p>
                                <span class="mt-3 inline-flex rounded-full border border-teal-200 bg-teal-50 px-3 py-2 text-xs font-semibold text-teal-800">Siswa dapat mendaftar mandiri melalui halaman registrasi.</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
                <tr id="student-empty-filter" class="hidden">
                    <td colspan="4">
                        <div class="empty">
                            <span class="empty-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                            </span>
                            <p class="empty-title">Tidak ada siswa yang cocok</p>
                            <p class="empty-sub">Coba kata kunci lain atau pilih kelas yang berbeda.</p>
                            <button type="button" class="empty-btn" data-reset>Reset filter</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card-foot">
        <span>Menampilkan <strong id="footer-student-count">{{ $siswas->count() }}</strong> siswa</span>
        <span class="hidden sm:inline">Tekan <kbd class="kbd" style="position:static; transform:none; opacity:1; display:inline-block;">/</kbd> untuk mencari</span>
    </div>
</section>

<!-- Dialog konfirmasi hapus -->
<dialog id="delete-dialog" class="confirm" aria-labelledby="delete-title" aria-describedby="delete-desc">
    <div class="confirm-body">
        <span class="confirm-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
        </span>
        <h3 id="delete-title" class="confirm-title">Hapus siswa ini?</h3>
        <p id="delete-desc" class="confirm-desc"><strong id="delete-name">Siswa</strong> akan dihapus dari daftar. Tindakan ini tidak bisa dibatalkan.</p>
    </div>
    <div class="confirm-actions">
        <button type="button" id="delete-cancel" class="btn-ghost" autofocus>Batal</button>
        <button type="button" id="delete-confirm" class="btn-danger">Hapus siswa</button>
    </div>
</dialog>
</div>

<script>
    (() => {
        const page = document.getElementById('siswa-page');
        const search = document.getElementById('student-search');
        const filter = document.getElementById('class-filter');
        const rows = [...document.querySelectorAll('.student-row')];
        const tbody = document.getElementById('student-table-body');
        const profileLinks = [...document.querySelectorAll('.student-profile-link')];
        const empty = document.getElementById('student-empty-filter');
        const count = document.getElementById('visible-student-count');
        const footerCount = document.getElementById('footer-student-count');
        const clearBtn = document.getElementById('clear-search');
        const resetBtns = [document.getElementById('reset-filters'), ...document.querySelectorAll('[data-reset]')];
        const hlEls = [...document.querySelectorAll('[data-hl]')];

        const queryParams = new URLSearchParams(window.location.search);
        search.value = queryParams.get('cari') || '';
        filter.value = queryParams.get('kelas') || '';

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
            const selectedClass = filter.value;
            let visible = 0;
            rows.forEach((row) => {
                const matches = row.dataset.search.includes(query) && (!selectedClass || row.dataset.class === selectedClass);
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
            const active = query !== '' || selectedClass !== '';
            resetBtns[0].hidden = !active;

            const currentUrl = new URL(window.location.href);
            if (query) currentUrl.searchParams.set('cari', query); else currentUrl.searchParams.delete('cari');
            if (selectedClass) currentUrl.searchParams.set('kelas', selectedClass); else currentUrl.searchParams.delete('kelas');
            window.history.replaceState(window.history.state, '', currentUrl);
            profileLinks.forEach((link) => {
                const profileUrl = new URL(link.href, window.location.origin);
                profileUrl.searchParams.set('kembali', currentUrl.toString());
                link.href = profileUrl.toString();
            });
            rows.forEach((row) => {
                const profileUrl = new URL(row.dataset.profileUrl, window.location.origin);
                profileUrl.searchParams.set('kembali', currentUrl.toString());
                row.dataset.profileUrl = profileUrl.toString();
            });
        };

        const reset = () => { search.value = ''; filter.value = ''; updateRows(); search.focus(); };

        search.addEventListener('input', updateRows);
        filter.addEventListener('change', updateRows);
        tbody.addEventListener('click', (event) => {
            if (event.target.closest('a, button, form, input, select, textarea, label')) return;
            const row = event.target.closest('tr.student-row');
            if (row?.dataset.profileUrl) window.location.assign(row.dataset.profileUrl);
        });
        clearBtn.addEventListener('click', () => { search.value = ''; updateRows(); search.focus(); });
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
        const okBtn = document.getElementById('delete-confirm');
        const cancelBtn = document.getElementById('delete-cancel');
        let pending = null;

        document.querySelectorAll('.delete-form').forEach((form) => {
            form.addEventListener('submit', (e) => {
                if (form.dataset.ok === '1') return;
                e.preventDefault();
                if (typeof dialog.showModal !== 'function') {
                    if (confirm('Hapus siswa ini?')) { form.dataset.ok = '1'; form.submit(); }
                    return;
                }
                pending = form;
                nameEl.textContent = form.dataset.nama;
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

        updateRows();

        /* Setelah animasi masuk selesai, baris tidak dianimasikan ulang saat difilter */
        setTimeout(() => page.classList.add('is-ready'), 1400);
    })();
</script>
@endsection
