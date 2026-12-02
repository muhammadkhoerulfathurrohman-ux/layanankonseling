@extends('layouts.admin')
@section('page-title', 'Data guru BK')

@section('content')
<style>
    /* ============ TOKENS (sama dengan dashboard dan halaman siswa) ============ */
    .guru-page {
        --teal-900: #0F5C59; --teal-700: #16827D; --teal-100: #D6ECE9; --teal-50: #EEF7F6;
        --amber: #E8BF52; --amber-ink: #94600D;
        --ink: #0E3B38; --muted: #56706E; --line: #DCE7E5;
        --ease-out: cubic-bezier(.22, 1, .36, 1);
        --shadow-rest: 0 1px 2px rgba(15,92,89,.05), 0 10px 30px -14px rgba(15,92,89,.20);
        font-feature-settings: 'tnum' 1;
    }
    .admin-content > .guru-page { animation: none; }

    @keyframes g-rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    @keyframes g-row  { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    @keyframes g-back { from { background: #FBF1CF; } to { background: transparent; } }
    @keyframes g-bump { 0% { transform: scale(1); } 40% { transform: scale(1.18); } 100% { transform: scale(1); } }
    @keyframes g-pop  { from { opacity: 0; transform: translateY(10px) scale(.96); } to { opacity: 1; transform: none; } }

    /* ============ KARTU ============ */
    .guru-page .card {
        background: #fff; border: 1px solid var(--line); border-radius: 20px;
        box-shadow: var(--shadow-rest); overflow: hidden;
        animation: g-rise .7s var(--ease-out) backwards;
    }
    .guru-page .card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.5rem 1.75rem; }
    .guru-page .card-title { font-size: 1.25rem; font-weight: 800; color: var(--ink); letter-spacing: -.02em; }
    .guru-page .card-sub { margin-top: .25rem; font-size: .875rem; color: var(--muted); }
    .guru-page .card-sub strong { color: var(--ink); font-weight: 700; }
    .guru-page .num { display: inline-block; }
    .guru-page .num.bump { animation: g-bump .35s var(--ease-out); }

    .guru-page .btn-primary {
        display: inline-flex; align-items: center; gap: .5rem; border-radius: 12px; padding: .7rem 1.1rem;
        font-size: .875rem; font-weight: 700; color: #fff; background: linear-gradient(135deg, #16827D, #0F5C59);
        box-shadow: 0 8px 18px -10px rgba(15,92,89,.7);
    }
    .guru-page .btn-primary svg { transition: transform .4s var(--ease-out); }
    .admin-content .guru-page a[href].btn-primary { transition: transform .3s var(--ease-out), box-shadow .3s ease; }
    .admin-content .guru-page a[href].btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 24px -10px rgba(15,92,89,.7); }
    .guru-page .btn-primary:hover svg { transform: rotate(90deg); }

    /* ============ TOOLBAR ============ */
    .guru-page .toolbar {
        display: flex; flex-wrap: wrap; align-items: center; gap: .75rem;
        padding: 1rem 1.75rem; background: linear-gradient(180deg, #F7FBFA, #F1F8F7);
        border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);
    }
    .guru-page .field { position: relative; }
    .guru-page .field--search { flex: 1 1 260px; max-width: 420px; }
    .guru-page .field--select { flex: 0 1 210px; }
    .guru-page .control {
        width: 100%; height: 46px; border-radius: 14px; border: 1px solid #C9DAD7; background: #fff;
        font-size: .875rem; color: var(--ink); outline: none;
        transition: border-color .25s ease, box-shadow .25s ease;
    }
    .guru-page .control::placeholder { color: #7F9694; }
    .guru-page .control:hover { border-color: #A9C6C2; }
    .guru-page .control:focus { border-color: var(--teal-700); box-shadow: 0 0 0 4px rgba(22,130,125,.15); }
    .guru-page .control--search { padding: 0 3.2rem 0 2.8rem; }
    .guru-page .control--select { padding: 0 2.4rem 0 1rem; font-weight: 600; appearance: none; -webkit-appearance: none; }
    .guru-page .control--search::-webkit-search-cancel-button { display: none; }
    .guru-page .field-icon { position: absolute; top: 50%; transform: translateY(-50%); pointer-events: none; color: var(--muted); transition: color .25s ease; }
    .guru-page .field-icon--left { left: 1rem; }
    .guru-page .field-icon--right { right: 1rem; }
    .guru-page .field--search:focus-within .field-icon--left { color: var(--teal-700); }

    .guru-page .kbd {
        position: absolute; right: .75rem; top: 50%; transform: translateY(-50%); pointer-events: none;
        min-width: 1.5rem; text-align: center; padding: .1rem .4rem; border-radius: 6px; border: 1px solid #C9DAD7;
        background: #F1F8F7; color: var(--muted); font-size: .75rem; font-weight: 700; opacity: 0; transition: opacity .2s ease;
    }
    .guru-page .control--search:placeholder-shown:not(:focus) ~ .kbd { opacity: 1; }
    .guru-page .clear-btn {
        position: absolute; right: .5rem; top: 50%; transform: translateY(-50%); display: none;
        height: 32px; width: 32px; align-items: center; justify-content: center; border-radius: 10px; color: var(--muted);
        transition: background-color .2s ease, color .2s ease;
    }
    .guru-page .clear-btn:hover { background: var(--teal-50); color: var(--teal-900); }
    .guru-page .control--search:not(:placeholder-shown) ~ .clear-btn { display: inline-flex; }

    .guru-page .reset-btn {
        display: inline-flex; align-items: center; gap: .4rem; height: 46px; padding: 0 .9rem; border-radius: 14px;
        font-size: .8125rem; font-weight: 700; color: var(--amber-ink); background: #FBF1CF;
        animation: g-pop .3s var(--ease-out) both; transition: background-color .2s ease;
    }
    .guru-page .reset-btn:hover { background: #F6E3A0; }
    .guru-page .reset-btn[hidden] { display: none; }

    /* ============ TABEL ============ */
    .guru-page .table-wrap { overflow-x: auto; }
    .guru-page .guru-table { width: 100%; min-width: 760px; text-align: left; font-size: .875rem; border-collapse: collapse; }
    .guru-page .guru-table thead th {
        padding: .9rem 1.75rem; font-size: .8125rem; font-weight: 700; color: var(--muted);
        text-transform: none; letter-spacing: 0; background: #fff; border-bottom: 1px solid var(--line);
    }
    .guru-page .guru-table tbody td { padding: 1rem 1.75rem; border-bottom: 1px solid #EDF3F2; vertical-align: middle; }
    .guru-page .guru-table tbody tr:last-child td { border-bottom: 0; }
    .guru-page .guru-table tbody tr.teacher-row { position: relative; transition: background-color .25s ease; }
    .guru-page .guru-table tbody tr.teacher-row:hover { background-color: var(--teal-50); }
    .guru-page .guru-table tbody tr.teacher-row td:first-child { box-shadow: inset 0 0 0 0 var(--teal-700); transition: box-shadow .3s var(--ease-out); }
    .guru-page .guru-table tbody tr.teacher-row:hover td:first-child { box-shadow: inset 3px 0 0 0 var(--teal-700); }
    .guru-page .teacher-row { animation: g-row .55s var(--ease-out) backwards; animation-delay: calc(var(--r, 0) * 40ms + 200ms); }
    .guru-page.is-ready .teacher-row { animation: none; }
    .guru-page .teacher-row.row-back { animation: g-back 1.1s ease-out; }

    .guru-page .nip { font-weight: 700; color: var(--teal-900); font-variant-numeric: tabular-nums; }
    .guru-page .name { font-weight: 700; color: var(--ink); }
    .guru-page .email { color: var(--muted); }
    .guru-page .avatar {
        display: flex; height: 2.6rem; width: 2.6rem; flex-shrink: 0; align-items: center; justify-content: center;
        border-radius: 50%; color: #fff; font-size: .875rem; font-weight: 700;
        background: linear-gradient(135deg, #16827D, #0B4B48);
        box-shadow: 0 0 0 3px #fff, 0 0 0 4px var(--teal-100);
        transition: transform .45s var(--ease-out), box-shadow .3s ease;
    }
    .guru-page .teacher-row:hover .avatar { transform: scale(1.08) rotate(-4deg); box-shadow: 0 0 0 3px #fff, 0 0 0 5px var(--amber); }
    .guru-page mark { background: #F6E3A0; color: var(--ink); border-radius: 4px; padding: 0 .1rem; }

    .guru-page .chip { display: inline-flex; align-items: center; border-radius: 999px; padding: .25rem .75rem; font-size: .75rem; font-weight: 700; background: #FBEFD5; color: var(--amber-ink); }

    /* aksi: redup sampai baris disorot (selalu terlihat di layar sentuh) */
    .guru-page .actions { display: flex; justify-content: flex-end; gap: .35rem; }
    .guru-page .icon-btn {
        display: inline-flex; height: 2.25rem; width: 2.25rem; align-items: center; justify-content: center;
        border-radius: 10px; color: var(--muted); opacity: .6;
    }
    .guru-page .teacher-row:hover .icon-btn, .guru-page .icon-btn:focus-visible { opacity: 1; }
    .guru-page .icon-btn svg { transition: transform .35s var(--ease-out); }
    .guru-page .icon-btn:hover svg { transform: scale(1.15); }
    .admin-content .guru-page a[href].icon-btn,
    .admin-content .guru-page button[type="submit"].icon-btn { transition: background-color .2s ease, color .2s ease, opacity .25s ease; }
    .admin-content .guru-page a[href].icon-btn:hover,
    .admin-content .guru-page button[type="submit"].icon-btn:hover { box-shadow: none; }
    .admin-content .guru-page a[href].icon-btn--edit:hover { background: var(--teal-100); color: var(--teal-900); }
    .admin-content .guru-page button[type="submit"].icon-btn--del:hover { background: #FDECEC; color: #B42318; }
    @media (hover: none) { .guru-page .icon-btn { opacity: 1; } }

    /* ============ KOSONG ============ */
    .guru-page .empty { padding: 3.5rem 1.5rem; text-align: center; }
    .guru-page .empty-icon { display: inline-flex; height: 3.25rem; width: 3.25rem; align-items: center; justify-content: center; border-radius: 50%; background: var(--teal-100); color: var(--teal-900); }
    .guru-page .empty-title { margin-top: .9rem; font-size: .9375rem; font-weight: 800; color: var(--ink); }
    .guru-page .empty-sub { margin-top: .25rem; font-size: .8125rem; color: var(--muted); }
    .guru-page .empty-btn { margin-top: 1rem; display: inline-flex; align-items: center; gap: .4rem; border-radius: 10px; padding: .55rem .9rem; font-size: .8125rem; font-weight: 700; color: var(--teal-900); background: var(--teal-50); border: 1px solid var(--teal-100); transition: background-color .2s ease; }
    .guru-page .empty-btn:hover { background: var(--teal-100); }

    .guru-page .card-foot { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: 1rem 1.75rem; border-top: 1px solid var(--line); background: #FAFCFC; font-size: .875rem; color: var(--muted); }
    .guru-page .card-foot strong { color: var(--ink); }

    /* ============ DIALOG HAPUS ============ */
    .guru-page dialog.confirm {
        width: min(92vw, 26rem); padding: 0; border: 1px solid var(--line); border-radius: 22px; color: var(--ink);
        box-shadow: 0 40px 80px -30px rgba(7,63,61,.55);
    }
    .guru-page dialog.confirm[open] { animation: g-pop .32s var(--ease-out) both; }
    .guru-page dialog.confirm::backdrop { background: rgba(5,47,45,.5); backdrop-filter: blur(3px); }
    .guru-page .confirm-body { padding: 1.75rem 1.75rem 1.25rem; }
    .guru-page .confirm-icon { display: inline-flex; height: 3rem; width: 3rem; align-items: center; justify-content: center; border-radius: 50%; background: #FDECEC; color: #B42318; }
    .guru-page .confirm-title { margin-top: 1rem; font-size: 1.125rem; font-weight: 800; letter-spacing: -.01em; }
    .guru-page .confirm-desc { margin-top: .4rem; font-size: .875rem; line-height: 1.55; color: var(--muted); }
    .guru-page .confirm-desc strong { color: var(--ink); }
    .guru-page .confirm-actions { display: flex; justify-content: flex-end; gap: .6rem; padding: 0 1.75rem 1.5rem; }
    .guru-page .btn-ghost, .guru-page .btn-danger { border-radius: 12px; padding: .65rem 1.05rem; font-size: .875rem; font-weight: 700; transition: transform .25s var(--ease-out), background-color .2s ease, box-shadow .25s ease; }
    .guru-page .btn-ghost { color: var(--ink); background: #EEF4F3; }
    .guru-page .btn-ghost:hover { background: #E1ECEA; }
    .guru-page .btn-danger { color: #fff; background: #C8372D; }
    .guru-page .btn-danger:hover { background: #B42318; transform: translateY(-1px); box-shadow: 0 10px 18px -8px rgba(180,35,24,.6); }
    .guru-page .btn-danger[disabled] { opacity: .7; pointer-events: none; }

    @media (max-width: 640px) {
        .guru-page .card-head, .guru-page .toolbar, .guru-page .card-foot { padding-left: 1.1rem; padding-right: 1.1rem; }
        .guru-page .field--search, .guru-page .field--select { flex: 1 1 100%; max-width: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .guru-page *, .guru-page *::before, .guru-page *::after { animation: none !important; transition-duration: .01ms !important; }
    }
</style>
@include('admin.partials.page-head-styles')

<div class="guru-page" id="guru-page">
<header class="a-head a-head--spaced">
    <div class="a-head-main">
        <span class="a-eyebrow"><i></i> Administrasi &middot; Guru BK <span class="a-eyebrow-sep">&bull;</span> <time>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</time></span>
        <h2 class="a-head-title">Manajemen Data Guru BK</h2>
        <p class="a-head-desc">Kelola akun pembimbing bimbingan dan konseling beserta NIP dan email aktif.</p>
    </div>
    <div class="a-head-acts">
        <a href="{{ route('admin.gurubk.create') }}" class="a-hbtn a-hbtn--primary" data-add>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Tambah guru BK
        </a>
    </div>
</header>
<section class="card" aria-labelledby="daftar-guru-heading">
    <div class="card-head">
        <div>
            <h3 id="daftar-guru-heading" class="card-title">Daftar guru BK</h3>
            <p class="card-sub">Menampilkan <strong id="visible-teacher-count" class="num">{{ $guruBks->count() }}</strong> dari <strong>{{ $guruBks->count() }}</strong> guru BK aktif</p>
        </div>
    </div>

    <div class="toolbar">
        <div class="field field--search">
            <label for="teacher-search" class="sr-only">Cari guru BK</label>
            <svg class="field-icon field-icon--left" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            <input id="teacher-search" type="search" placeholder="Cari nama, NIP, atau email" autocomplete="off" class="control control--search">
            <kbd class="kbd" aria-hidden="true">/</kbd>
            <button type="button" id="clear-search" class="clear-btn" aria-label="Hapus pencarian">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="field field--select">
            <label for="teacher-filter" class="sr-only">Filter guru BK</label>
            <select id="teacher-filter" class="control control--select">
                <option value="">Semua data</option>
                <option value="with-email">Email tersedia</option>
                <option value="no-email">Belum ada email</option>
            </select>
            <svg class="field-icon field-icon--right" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
        </div>

        <button type="button" id="reset-filters" class="reset-btn" hidden>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
            Reset filter
        </button>
    </div>

    <div class="table-wrap">
        <table class="guru-table">
            <thead>
                <tr>
                    <th scope="col">NIP</th>
                    <th scope="col">Nama guru BK</th>
                    <th scope="col">Email</th>
                    <th scope="col" style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody id="teacher-table-body">
                @forelse($guruBks as $g)
                    <tr class="teacher-row" style="--r: {{ min($loop->index, 12) }};" data-search="{{ mb_strtolower($g->nip . ' ' . $g->nama . ' ' . ($g->email ?? '')) }}" data-has-email="{{ $g->email ? 'yes' : 'no' }}">
                        <td><span class="nip" data-hl>{{ $g->nip }}</span></td>
                        <td>
                            <div class="flex items-center gap-3">
                                <span class="avatar">@if($g->foto_profil)<img src="{{ asset('storage/'.$g->foto_profil) }}" alt="Foto {{ $g->nama }}" class="h-full w-full rounded-full object-cover">@else{{ strtoupper(substr($g->nama, 0, 1)) }}@endif</span>
                                <span class="name" data-hl>{{ $g->nama }}</span>
                            </div>
                        </td>
                        <td>
                            @if($g->email)
                                <span class="email" data-hl>{{ $g->email }}</span>
                            @else
                                <span class="chip">Belum ada email</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.gurubk.edit', $g->id) }}" class="icon-btn icon-btn--edit focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]" aria-label="Edit {{ $g->nama }}" title="Edit guru BK">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                </a>
                                <form action="{{ route('admin.gurubk.destroy', $g->id) }}" method="POST" class="delete-form" data-nama="{{ $g->nama }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="icon-btn icon-btn--del focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]" aria-label="Hapus {{ $g->nama }}" title="Hapus guru BK">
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
                                <p class="empty-title">Belum ada guru BK terdaftar</p>
                                <p class="empty-sub">Tambahkan guru BK pertama untuk mulai mengelola data.</p>
                                <a href="{{ route('admin.gurubk.create') }}" class="empty-btn">Tambah guru BK</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
                <tr id="teacher-empty-filter" class="hidden">
                    <td colspan="4">
                        <div class="empty">
                            <span class="empty-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                            </span>
                            <p class="empty-title">Tidak ada guru BK yang cocok</p>
                            <p class="empty-sub">Coba kata kunci lain atau ubah filter data.</p>
                            <button type="button" class="empty-btn" data-reset>Reset filter</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card-foot">
        <span>Menampilkan <strong id="footer-teacher-count">{{ $guruBks->count() }}</strong> guru BK</span>
        <span class="hidden sm:inline">Tekan <kbd class="kbd" style="position:static; transform:none; opacity:1; display:inline-block;">/</kbd> untuk mencari</span>
    </div>
</section>

<!-- Dialog konfirmasi hapus -->
<dialog id="delete-dialog" class="confirm" aria-labelledby="delete-title" aria-describedby="delete-desc">
    <div class="confirm-body">
        <span class="confirm-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
        </span>
        <h3 id="delete-title" class="confirm-title">Hapus guru BK ini?</h3>
        <p id="delete-desc" class="confirm-desc"><strong id="delete-name">Guru BK</strong> akan dihapus dari daftar. Tindakan ini tidak bisa dibatalkan.</p>
    </div>
    <div class="confirm-actions">
        <button type="button" id="delete-cancel" class="btn-ghost" autofocus>Batal</button>
        <button type="button" id="delete-confirm" class="btn-danger">Hapus guru BK</button>
    </div>
</dialog>
</div>

<script>
    (() => {
        const page = document.getElementById('guru-page');
        const search = document.getElementById('teacher-search');
        const filter = document.getElementById('teacher-filter');
        const rows = [...document.querySelectorAll('.teacher-row')];
        const empty = document.getElementById('teacher-empty-filter');
        const count = document.getElementById('visible-teacher-count');
        const footerCount = document.getElementById('footer-teacher-count');
        const clearBtn = document.getElementById('clear-search');
        const resetBtns = [document.getElementById('reset-filters'), ...document.querySelectorAll('[data-reset]')];
        const hlEls = [...document.querySelectorAll('[data-hl]')];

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
            const selected = filter.value;
            let visible = 0;
            rows.forEach((row) => {
                const hasEmail = row.dataset.hasEmail === 'yes';
                const passFilter = selected === '' || (selected === 'with-email' && hasEmail) || (selected === 'no-email' && !hasEmail);
                const matches = row.dataset.search.includes(query) && passFilter;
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
            resetBtns[0].hidden = !(query !== '' || selected !== '');
        };

        const reset = () => { search.value = ''; filter.value = ''; updateRows(); search.focus(); };

        search.addEventListener('input', updateRows);
        filter.addEventListener('change', updateRows);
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
                    if (confirm('Hapus guru BK ini?')) { form.dataset.ok = '1'; form.submit(); }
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

        /* Setelah animasi masuk selesai, baris tidak dianimasikan ulang saat difilter */
        setTimeout(() => page.classList.add('is-ready'), 1400);
    })();
</script>
@endsection
