@extends('layouts.admin')
@section('page-title', 'Atur penanggung jawab')
@section('page-description', 'Atur penanggung jawab bimbingan konseling untuk setiap kelas.')

@section('content')
@php
    $totalKelas = $kelas->count();
    $kelasDitugaskan = $kelas->filter(fn ($item) => $item->guruBks->isNotEmpty())->count();
    $kelasBelumDitugaskan = $totalKelas - $kelasDitugaskan;
    $persen = $totalKelas > 0 ? (int) round($kelasDitugaskan / $totalKelas * 100) : 0;
@endphp

<style>
    /* ============ TOKENS (sama dengan dashboard) ============ */
    .gbk-page {
        --teal-900: #0F5C59; --teal-700: #16827D; --teal-100: #D6ECE9; --teal-50: #EEF7F6;
        --amber: #E8BF52; --amber-ink: #94600D;
        --ink: #0E3B38; --muted: #56706E; --line: #DCE7E5;
        --ease-out: cubic-bezier(.22, 1, .36, 1);
        --shadow-rest: 0 1px 2px rgba(15,92,89,.05), 0 10px 30px -14px rgba(15,92,89,.20);
        font-feature-settings: 'tnum' 1;
    }
    .admin-content > .gbk-page { animation: none; }

    @keyframes g-rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    @keyframes g-pop  { from { opacity: 0; transform: translateY(10px) scale(.96); } to { opacity: 1; transform: none; } }
    @keyframes g-flash { 0% { box-shadow: 0 0 0 0 rgba(22,130,125,.45), var(--shadow-rest); } 100% { box-shadow: 0 0 0 16px rgba(22,130,125,0), var(--shadow-rest); } }
    @keyframes g-in { from { opacity: 0; transform: scale(.97); } to { opacity: 1; transform: none; } }

    .gbk-page [data-reveal] { animation: g-rise .7s var(--ease-out) backwards; animation-delay: calc(var(--i, 0) * 85ms); }

    .gbk-page .card { background: #fff; border: 1px solid var(--line); border-radius: 20px; box-shadow: var(--shadow-rest); }
    .gbk-page .card-title { font-size: 1.125rem; font-weight: 800; letter-spacing: -.02em; color: var(--ink); }
    .gbk-page .card-sub { margin-top: .2rem; font-size: .875rem; color: var(--muted); }
    .gbk-page .tile { display: flex; height: 2.75rem; width: 2.75rem; flex-shrink: 0; align-items: center; justify-content: center; border-radius: 14px; background: var(--teal-50); color: var(--teal-900); }

    /* ============ STATISTIK ============ */
    .gbk-page .stat { position: relative; overflow: hidden; padding: 1.4rem; isolation: isolate; }
    .gbk-page .stat-label { font-size: .875rem; font-weight: 600; color: var(--muted); }
    .gbk-page .stat-value { margin-top: 1rem; font-size: 2.5rem; line-height: 1; font-weight: 800; letter-spacing: -.04em; color: var(--ink); font-variant-numeric: tabular-nums; }
    .gbk-page .stat-note { margin-top: .45rem; font-size: .8125rem; color: var(--muted); }
    .gbk-page .stat-icon { display: flex; height: 2.75rem; width: 2.75rem; align-items: center; justify-content: center; border-radius: 14px; background: var(--teal-50); color: var(--teal-900); }
    .gbk-page .stat--warn .stat-icon { background: #FBEFD5; color: var(--amber-ink); }
    .gbk-page .stat-link { margin-top: .6rem; display: inline-flex; align-items: center; gap: .3rem; font-size: .8125rem; font-weight: 700; color: var(--amber-ink); border-radius: 8px; padding: .15rem .4rem; margin-left: -.4rem; transition: background-color .2s ease; }
    .gbk-page .stat-link:hover { background: #FBEFD5; }
    .gbk-page .stat-link svg { transition: transform .35s var(--ease-out); }
    .gbk-page .stat-link:hover svg { transform: translateX(3px); }

    /* ============ EFEK KARTU POLOS (hanya gerak, tanpa dekorasi) ============ */
    @keyframes g-ping { 0% { box-shadow: 0 0 0 0 rgba(224,169,42,.55); } 100% { box-shadow: 0 0 0 7px rgba(224,169,42,0); } }
    .gbk-page .kelas-card { padding: 1.5rem; }
    .gbk-page .fx {
        position: relative; overflow: hidden; isolation: isolate;
        transition: transform .45s var(--ease-out), box-shadow .45s var(--ease-out), border-color .3s ease;
    }
    .gbk-page .fx::before {
        content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none; opacity: 0; transition: opacity .35s ease;
        background: radial-gradient(260px circle at var(--mx, 85%) var(--my, 0%), rgba(22,130,125,.10), transparent 70%);
    }
    .gbk-page .fx:hover { transform: translateY(-4px); border-color: #BFD8D5; box-shadow: 0 2px 4px rgba(15,92,89,.06), 0 24px 42px -20px rgba(15,92,89,.35); }
    .gbk-page .fx:hover::before { opacity: 1; }
    .gbk-page .fx .tile, .gbk-page .fx .stat-icon { transition: background-color .35s ease, color .35s ease, transform .5s var(--ease-out); }
    .gbk-page .fx:hover .tile, .gbk-page .fx:hover .stat-icon { background: var(--teal-900); color: #fff; transform: rotate(-8deg) scale(1.08); }
    .gbk-page .badge--warn .dot { animation: g-ping 2s ease-out infinite; }

    .gbk-page .empty-text { font-style: italic; font-size: .9rem; color: var(--muted); }
    .gbk-page .pick-link {
        margin: .55rem 0 0 -.5rem; display: inline-flex; align-items: center; gap: .35rem; border-radius: 8px; padding: .25rem .5rem;
        font-size: .8125rem; font-weight: 700; color: var(--teal-700); transition: background-color .2s ease, color .2s ease;
    }
    .gbk-page .pick-link:hover { background: var(--teal-50); color: var(--teal-900); }
    .gbk-page .pick-link svg { transition: transform .4s var(--ease-out); }
    .gbk-page .pick-link:hover svg { transform: rotate(90deg); }

    /* ============ FORM ============ */
    .gbk-page .form-card { padding: 1.6rem; }
    .gbk-page .form-card.flash { animation: g-flash 1.2s ease-out; }
    .gbk-page .form-grid { display: grid; grid-template-columns: 1fr; gap: 1rem; align-items: end; }
    @media (min-width: 1024px) { .gbk-page .form-grid { grid-template-columns: 1fr 1fr auto; } }
    .gbk-page .label { display: block; margin-bottom: .45rem; font-size: .8125rem; font-weight: 700; color: var(--muted); }
    .gbk-page .select-wrap { position: relative; }
    .gbk-page .control {
        width: 100%; height: 3.1rem; border-radius: 14px; border: 1px solid #C9DAD7; background: #F7FBFA;
        padding: 0 2.5rem 0 1rem; font-size: .9rem; font-weight: 600; color: var(--ink); outline: none;
        appearance: none; -webkit-appearance: none; transition: border-color .25s ease, box-shadow .25s ease, background-color .25s ease;
    }
    .gbk-page .control:hover { border-color: #A9C6C2; }
    .gbk-page .control:focus { border-color: var(--teal-700); box-shadow: 0 0 0 4px rgba(22,130,125,.15); background: #fff; }
    .gbk-page .select-caret { position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); pointer-events: none; color: var(--muted); }
    .gbk-page .btn-primary {
        display: inline-flex; height: 3.1rem; align-items: center; justify-content: center; gap: .5rem; border-radius: 14px; padding: 0 1.6rem;
        font-size: .9rem; font-weight: 800; color: #fff; background: linear-gradient(135deg, #16827D, #0F5C59);
        box-shadow: 0 8px 18px -10px rgba(15,92,89,.7);
    }
    .gbk-page .btn-primary svg { transition: transform .4s var(--ease-out); }
    .admin-content .gbk-page button[type="submit"].btn-primary { transition: transform .3s var(--ease-out), box-shadow .3s ease; }
    .admin-content .gbk-page button[type="submit"].btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 24px -10px rgba(15,92,89,.7); }
    .gbk-page .btn-primary:hover svg { transform: rotate(90deg); }

    .gbk-page .preview { margin-top: 1rem; display: flex; align-items: flex-start; gap: .6rem; border-radius: 14px; padding: .75rem 1rem; font-size: .875rem; background: var(--teal-50); color: var(--muted); transition: background-color .3s ease, color .3s ease; }
    .gbk-page .preview svg { flex-shrink: 0; margin-top: .1rem; }
    .gbk-page .preview strong { color: var(--ink); }
    .gbk-page .preview--ready { background: #DFF2EF; color: #0F5C59; }
    .gbk-page .preview--warn { background: #FBEFD5; color: var(--amber-ink); }
    .gbk-page .preview--warn strong { color: #6E4508; }
    .gbk-page .preview.changed { animation: g-in .3s var(--ease-out); }

    /* ============ DAFTAR ============ */
    .gbk-page .chips { display: flex; flex-wrap: wrap; gap: .5rem; }
    .gbk-page .chip-btn {
        display: inline-flex; align-items: center; gap: .45rem; border-radius: 999px; border: 1px solid var(--line); background: #fff;
        padding: .45rem .9rem; font-size: .8125rem; font-weight: 700; color: var(--muted);
        transition: background-color .25s ease, color .25s ease, border-color .25s ease, transform .25s var(--ease-out);
    }
    .gbk-page .chip-btn:hover { border-color: #A9C6C2; color: var(--ink); }
    .gbk-page .chip-btn[aria-pressed="true"] { background: var(--teal-900); border-color: var(--teal-900); color: #fff; }
    .gbk-page .chip-count { min-width: 1.3rem; border-radius: 999px; padding: 0 .35rem; text-align: center; font-size: .6875rem; background: var(--teal-50); color: var(--teal-900); }
    .gbk-page .chip-btn[aria-pressed="true"] .chip-count { background: rgba(255,255,255,.18); color: #fff; }

    .gbk-page .kelas-card.pop { animation: g-in .35s var(--ease-out); }
    .gbk-page .badge { display: inline-flex; align-items: center; gap: .35rem; border-radius: 999px; padding: .25rem .7rem; font-size: .75rem; font-weight: 700; }
    .gbk-page .badge--ok { background: #DFF2EF; color: #0F6B66; }
    .gbk-page .badge--warn { background: #FBEFD5; color: var(--amber-ink); }
    .gbk-page .dot { height: 6px; width: 6px; border-radius: 50%; background: currentColor; }

    .gbk-page .guru { display: flex; align-items: center; gap: .75rem; padding: .6rem .5rem; border-radius: 14px; transition: background-color .25s ease; }
    .gbk-page .guru:hover { background: var(--teal-50); }
    .gbk-page .guru + .guru { margin-top: .1rem; }
    .gbk-page .avatar {
        display: flex; height: 2.5rem; width: 2.5rem; flex-shrink: 0; align-items: center; justify-content: center; border-radius: 50%;
        color: #fff; font-size: .8125rem; font-weight: 700; background: linear-gradient(135deg, #16827D, #0B4B48);
        box-shadow: 0 0 0 3px #fff, 0 0 0 4px var(--teal-100); transition: transform .45s var(--ease-out), box-shadow .3s ease;
    }
    .gbk-page .guru:hover .avatar { transform: scale(1.08) rotate(-4deg); box-shadow: 0 0 0 3px #fff, 0 0 0 5px var(--amber); }
    .gbk-page .name { font-size: .875rem; font-weight: 700; color: var(--ink); }
    .gbk-page .meta { font-size: .75rem; color: var(--muted); }
    .gbk-page .icon-del { display: inline-flex; height: 2.25rem; width: 2.25rem; align-items: center; justify-content: center; border-radius: 10px; color: var(--muted); opacity: .6; }
    .gbk-page .guru:hover .icon-del, .gbk-page .icon-del:focus-visible { opacity: 1; }
    .gbk-page .icon-del svg { transition: transform .35s var(--ease-out); }
    .gbk-page .icon-del:hover svg { transform: scale(1.15); }
    .admin-content .gbk-page button[type="submit"].icon-del { transition: background-color .2s ease, color .2s ease, opacity .25s ease; }
    .admin-content .gbk-page button[type="submit"].icon-del:hover { background: #FDECEC; color: #B42318; box-shadow: none; }
    @media (hover: none) { .gbk-page .icon-del { opacity: 1; } }

    .gbk-page .no-match { grid-column: 1 / -1; padding: 3rem 1rem; text-align: center; color: var(--muted); font-size: .875rem; }

    /* ============ DIALOG HAPUS ============ */
    .gbk-page dialog.confirm { width: min(92vw, 26rem); padding: 0; border: 1px solid var(--line); border-radius: 22px; color: var(--ink); box-shadow: 0 40px 80px -30px rgba(7,63,61,.55); }
    .gbk-page dialog.confirm[open] { animation: g-pop .32s var(--ease-out) both; }
    .gbk-page dialog.confirm::backdrop { background: rgba(5,47,45,.5); backdrop-filter: blur(3px); }
    .gbk-page .confirm-body { padding: 1.75rem 1.75rem 1.25rem; }
    .gbk-page .confirm-icon { display: inline-flex; height: 3rem; width: 3rem; align-items: center; justify-content: center; border-radius: 50%; background: #FDECEC; color: #B42318; }
    .gbk-page .confirm-title { margin-top: 1rem; font-size: 1.125rem; font-weight: 800; letter-spacing: -.01em; }
    .gbk-page .confirm-desc { margin-top: .4rem; font-size: .875rem; line-height: 1.55; color: var(--muted); }
    .gbk-page .confirm-desc strong { color: var(--ink); }
    .gbk-page .confirm-actions { display: flex; justify-content: flex-end; gap: .6rem; padding: 0 1.75rem 1.5rem; }
    .gbk-page .btn-ghost, .gbk-page .btn-danger { border-radius: 12px; padding: .65rem 1.05rem; font-size: .875rem; font-weight: 700; transition: transform .25s var(--ease-out), background-color .2s ease, box-shadow .25s ease; }
    .gbk-page .btn-ghost { color: var(--ink); background: #EEF4F3; }
    .gbk-page .btn-ghost:hover { background: #E1ECEA; }
    .gbk-page .btn-danger { color: #fff; background: #C8372D; }
    .gbk-page .btn-danger:hover { background: #B42318; transform: translateY(-1px); box-shadow: 0 10px 18px -8px rgba(180,35,24,.6); }
    .gbk-page .btn-danger[disabled] { opacity: .7; pointer-events: none; }

    @media (prefers-reduced-motion: reduce) {
        .gbk-page *, .gbk-page *::before, .gbk-page *::after { animation: none !important; transition-duration: .01ms !important; }
    }
</style>
@include('admin.partials.page-head-styles')

<div class="gbk-page space-y-7" id="gbk-page">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Pembagian Tugas <span class="a-eyebrow-sep">&bull;</span> <time>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</time></span>
            <h2 class="a-head-title">Pembagian Guru BK</h2>
            <p class="a-head-desc">Atur penanggung jawab bimbingan dan konseling untuk setiap kelas binaan.</p>
        </div>
        <div class="a-head-acts">
            <a href="{{ route('admin.gurubk.index') }}" class="a-hbtn">Data Guru BK</a>
        </div>
    </header>

    <!-- ==================== STATISTIK ==================== -->
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
        <div class="card stat fx" data-reveal style="--i: 1;">
            <div class="flex items-start justify-between gap-3">
                <span class="stat-label">Total kelas</span>
                <span class="stat-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 5.5v15A2.5 2.5 0 0 1 6.5 23H20V3H6.5A2.5 2.5 0 0 0 4 5.5Z"/></svg>
                </span>
            </div>
            <p class="stat-value" data-count="{{ $totalKelas }}">{{ $totalKelas }}</p>
            <p class="stat-note">Rombongan belajar aktif</p>
        </div>

        <div class="card stat fx" data-reveal style="--i: 2;">
            <div class="flex items-start justify-between gap-3">
                <span class="stat-label">Sudah ditugaskan</span>
                <span class="stat-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
                </span>
            </div>
            <p class="stat-value" data-count="{{ $kelasDitugaskan }}">{{ $kelasDitugaskan }}</p>
            <p class="stat-note">dari {{ $totalKelas }} kelas sudah punya guru BK</p>
        </div>

        <div class="card stat fx {{ $kelasBelumDitugaskan > 0 ? 'stat--warn' : '' }}" data-reveal style="--i: 3;">
            <div class="flex items-start justify-between gap-3">
                <span class="stat-label">Belum ditugaskan</span>
                <span class="stat-icon">
                    @if($kelasBelumDitugaskan > 0)
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                    @else
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
                    @endif
                </span>
            </div>
            <p class="stat-value" data-count="{{ $kelasBelumDitugaskan }}">{{ $kelasBelumDitugaskan }}</p>
            @if($kelasBelumDitugaskan > 0)
                <button type="button" class="stat-link" data-jump="belum">
                    Lihat kelas yang perlu diatur
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            @else
                <p class="stat-note">Semua kelas sudah punya guru BK</p>
            @endif
        </div>
    </div>

    <!-- ==================== FORM PENUGASAN ==================== -->
    <section class="card form-card" id="assign-card" data-reveal style="--i: 4;" aria-labelledby="assign-title">
        <div class="mb-5 flex items-start gap-4">
            <span class="tile">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            </span>
            <div>
                <h3 id="assign-title" class="card-title">Tugaskan guru BK</h3>
                <p class="card-sub">Pilih kelas dan guru BK untuk membuat penugasan baru.</p>
            </div>
        </div>

        <form action="{{ route('admin.guru-bk-kelas.store') }}" method="POST" id="assign-form">
            @csrf
            <div class="form-grid">
                <div>
                    <label for="kelas_id" class="label">Kelas</label>
                    <div class="select-wrap">
                        <select id="kelas_id" name="kelas_id" required class="control">
                            <option value="">Pilih kelas</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" data-nama="{{ $k->nama }}" data-guru-ids="{{ $k->guruBks->pluck('id')->implode(',') }}" data-count="{{ $k->guruBks->count() }}">{{ $k->nama }}@if($k->guruBks->isEmpty()) · belum ditugaskan @endif</option>
                            @endforeach
                        </select>
                        <svg class="select-caret" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </div>
                <div>
                    <label for="guru_bk_id" class="label">Guru BK</label>
                    <div class="select-wrap">
                        <select id="guru_bk_id" name="guru_bk_id" required class="control">
                            <option value="">Pilih guru BK</option>
                            @foreach($guruBks as $g)
                                <option value="{{ $g->id }}" data-nama="{{ $g->nama }}">{{ $g->nama }} ({{ $g->nip }})</option>
                            @endforeach
                        </select>
                        <svg class="select-caret" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </div>
                <button type="submit" class="btn-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    Tugaskan
                </button>
            </div>
            <div id="assign-preview" class="preview" role="status" aria-live="polite">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                <span id="assign-preview-text">Pilih kelas dan guru BK untuk melihat ringkasan penugasan.</span>
            </div>
        </form>
    </section>

    <!-- ==================== DAFTAR PENUGASAN ==================== -->
    <section data-reveal style="--i: 5;" aria-labelledby="list-title">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h3 id="list-title" class="card-title" style="font-size:1.25rem;">Guru BK berdasarkan kelas</h3>
                <p class="card-sub">Hapus atau tambah penugasan untuk tiap kelas.</p>
            </div>
            <div class="chips" role="group" aria-label="Filter status penugasan">
                <button type="button" class="chip-btn" data-filter="semua" aria-pressed="true">Semua <span class="chip-count">{{ $totalKelas }}</span></button>
                <button type="button" class="chip-btn" data-filter="ditugaskan" aria-pressed="false">Ditugaskan <span class="chip-count">{{ $kelasDitugaskan }}</span></button>
                <button type="button" class="chip-btn" data-filter="belum" aria-pressed="false">Belum diatur <span class="chip-count">{{ $kelasBelumDitugaskan }}</span></button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2" id="kelas-grid">
            @foreach($kelas as $k)
                @php $belum = $k->guruBks->isEmpty(); @endphp
                <article class="card kelas-card fx" data-status="{{ $belum ? 'belum' : 'ditugaskan' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3.5">
                            <span class="tile">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 5.5v15A2.5 2.5 0 0 1 6.5 23H20V3H6.5A2.5 2.5 0 0 0 4 5.5Z"/></svg>
                            </span>
                            <div>
                                <h4 class="card-title" style="font-size:1.0625rem;">{{ $k->nama }}</h4>
                                <p class="meta">Kelas aktif</p>
                            </div>
                        </div>
                        @if($belum)
                            <span class="badge badge--warn"><span class="dot"></span>Belum diatur</span>
                        @else
                            <span class="badge badge--ok">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>
                                Ditugaskan
                            </span>
                        @endif
                    </div>

                    <div class="mt-5 border-t pt-4" style="border-color:var(--line);">
                        @if($belum)
                            <p class="empty-text">Belum ada guru BK yang ditugaskan.</p>
                            <button type="button" class="pick-link" data-pick="{{ $k->id }}">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                Pilih guru BK
                            </button>
                        @else
                            <div>
                                @foreach($k->guruBks as $g)
                                    <div class="guru">
                                        <span class="avatar">{{ strtoupper(substr($g->nama, 0, 1)) }}</span>
                                        <div class="min-w-0 flex-1">
                                            <p class="name truncate">{{ $g->nama }}</p>
                                            <p class="meta">NIP {{ $g->nip }}</p>
                                        </div>
                                        <form action="{{ route('admin.guru-bk-kelas.destroy', $g->pivot->id) }}" method="POST" class="delete-form" data-nama="{{ $g->nama }}" data-kelas="{{ $k->nama }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="icon-del focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D99A2B]" aria-label="Hapus penugasan {{ $g->nama }}" title="Hapus penugasan">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
            <p class="no-match hidden" id="no-match">Tidak ada kelas pada kategori ini.</p>
        </div>
    </section>

    <!-- Dialog konfirmasi hapus -->
    <dialog id="delete-dialog" class="confirm" aria-labelledby="delete-title" aria-describedby="delete-desc">
        <div class="confirm-body">
            <span class="confirm-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
            </span>
            <h3 id="delete-title" class="confirm-title">Hapus penugasan?</h3>
            <p id="delete-desc" class="confirm-desc"><strong id="delete-guru">Guru BK</strong> tidak lagi bertanggung jawab atas <strong id="delete-kelas">kelas ini</strong>. Data guru dan kelas tetap tersimpan.</p>
        </div>
        <div class="confirm-actions">
            <button type="button" id="delete-cancel" class="btn-ghost" autofocus>Batal</button>
            <button type="button" id="delete-confirm" class="btn-danger">Hapus penugasan</button>
        </div>
    </dialog>
</div>

<script>
    (() => {
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const $ = (id) => document.getElementById(id);

        /* 1. Angka naik dari 0 */
        const fmt = new Intl.NumberFormat('id-ID');
        document.querySelectorAll('.gbk-page [data-count]').forEach((el, i) => {
            const target = parseInt(el.dataset.count, 10);
            if (isNaN(target) || reduce || target === 0) return;
            let start = null;
            el.textContent = '0';
            const tick = (ts) => {
                if (start === null) start = ts;
                const p = Math.min((ts - start) / 1200, 1);
                el.textContent = fmt.format(Math.round(target * (1 - Math.pow(1 - p, 4))));
                if (p < 1) requestAnimationFrame(tick);
            };
            setTimeout(() => requestAnimationFrame(tick), 250 + i * 90);
        });

        /* Sorotan lembut mengikuti kursor pada kartu */
        if (window.matchMedia('(hover: hover)').matches && !reduce) {
            document.querySelectorAll('.gbk-page .fx').forEach((c) => {
                c.addEventListener('pointermove', (e) => {
                    const r = c.getBoundingClientRect();
                    c.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                    c.style.setProperty('--my', (e.clientY - r.top) + 'px');
                });
            });
        }

        /* 2. Ringkasan penugasan langsung di form */
        const kelasSel = $('kelas_id');
        const guruSel = $('guru_bk_id');
        const preview = $('assign-preview');
        const previewText = $('assign-preview-text');
        const setPreview = (state, nodes) => {
            preview.classList.remove('preview--ready', 'preview--warn');
            if (state) preview.classList.add('preview--' + state);
            previewText.textContent = '';
            nodes.forEach((n) => previewText.append(n));
            preview.classList.remove('changed'); void preview.offsetWidth; preview.classList.add('changed');
        };
        const strong = (t) => { const s = document.createElement('strong'); s.textContent = t; return s; };
        const updatePreview = () => {
            const k = kelasSel.selectedOptions[0];
            const g = guruSel.selectedOptions[0];
            if (!kelasSel.value && !guruSel.value) {
                setPreview(null, ['Pilih kelas dan guru BK untuk melihat ringkasan penugasan.']);
            } else if (!kelasSel.value) {
                setPreview(null, ['Pilih kelas untuk ', strong(g.dataset.nama), '.']);
            } else if (!guruSel.value) {
                const n = parseInt(k.dataset.count, 10);
                setPreview(null, [n > 0 ? 'Kelas ' : 'Kelas ', strong(k.dataset.nama), n > 0 ? ' sudah punya ' + n + ' guru BK. Pilih guru BK untuk menambah.' : ' belum punya guru BK. Pilih guru BK.']);
            } else {
                const ids = (k.dataset.guruIds || '').split(',').filter(Boolean);
                if (ids.includes(guruSel.value)) {
                    setPreview('warn', [strong(g.dataset.nama), ' sudah ditugaskan di kelas ', strong(k.dataset.nama), '.']);
                } else {
                    setPreview('ready', [strong(g.dataset.nama), ' akan menjadi guru BK kelas ', strong(k.dataset.nama), '.']);
                }
            }
        };
        kelasSel.addEventListener('change', updatePreview);
        guruSel.addEventListener('change', updatePreview);

        /* 3. "Pilih guru BK" pada kartu kelas mengisi form otomatis */
        const card = $('assign-card');
        document.querySelectorAll('[data-pick]').forEach((btn) => {
            btn.addEventListener('click', () => {
                kelasSel.value = btn.dataset.pick;
                updatePreview();
                card.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
                setTimeout(() => guruSel.focus({ preventScroll: true }), reduce ? 0 : 450);
                card.classList.remove('flash'); void card.offsetWidth; card.classList.add('flash');
            });
        });

        /* 4. Filter status */
        const chips = [...document.querySelectorAll('[data-filter]')];
        const cards = [...document.querySelectorAll('.kelas-card')];
        const noMatch = $('no-match');
        const applyFilter = (mode) => {
            let shown = 0;
            chips.forEach((c) => c.setAttribute('aria-pressed', String(c.dataset.filter === mode)));
            cards.forEach((c) => {
                const ok = mode === 'semua' || c.dataset.status === mode;
                const was = c.classList.contains('hidden');
                c.classList.toggle('hidden', !ok);
                if (ok) { shown++; if (was) { c.classList.remove('pop'); void c.offsetWidth; c.classList.add('pop'); } }
            });
            noMatch.classList.toggle('hidden', shown !== 0);
        };
        chips.forEach((c) => c.addEventListener('click', () => applyFilter(c.dataset.filter)));
        document.querySelectorAll('[data-jump]').forEach((b) => b.addEventListener('click', () => {
            applyFilter(b.dataset.jump);
            $('list-title').scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
        }));

        /* 5. Konfirmasi hapus lewat dialog (cadangan: confirm() bawaan) */
        const dialog = $('delete-dialog');
        const okBtn = $('delete-confirm');
        let pending = null;
        document.querySelectorAll('.delete-form').forEach((form) => {
            form.addEventListener('submit', (e) => {
                if (form.dataset.ok === '1') return;
                e.preventDefault();
                if (typeof dialog.showModal !== 'function') {
                    if (confirm('Hapus penugasan?')) { form.dataset.ok = '1'; form.submit(); }
                    return;
                }
                pending = form;
                $('delete-guru').textContent = form.dataset.nama;
                $('delete-kelas').textContent = form.dataset.kelas;
                dialog.showModal();
            });
        });
        $('delete-cancel').addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
        dialog.addEventListener('close', () => { pending = null; });
        okBtn.addEventListener('click', () => {
            if (!pending) return;
            okBtn.disabled = true;
            okBtn.textContent = 'Menghapus...';
            pending.dataset.ok = '1';
            pending.submit();
        });
    })();
</script>
@endsection