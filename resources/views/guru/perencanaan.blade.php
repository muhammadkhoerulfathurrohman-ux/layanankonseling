@extends('layouts.guru')
@section('title', 'Perencanaan Layanan Responsif')
@section('page-title', 'Perencanaan Layanan Responsif')

@php
    // Status yang dipakai form (segmented) — kelas warna dipakai juga oleh daftar riwayat
    $statusVal  = old('status', $editingJadwal?->status ?? 'terjadwal');
    $statusOpsi = [
        'terjadwal'  => ['Terjadwal',  'st-plan'],
        'selesai'    => ['Selesai',    'st-done'],
        'ditunda'    => ['Ditunda',    'st-wait'],
        'dibatalkan' => ['Dibatalkan', 'st-stop'],
    ];

    // Data untuk JS (WAJIB via json_encode, bukan @json dengan ekspresi berkoma)
    $dataSiswa = $siswas->map(function ($s) {
        return [
            'id'       => $s->id,
            'nama'     => $s->nama,
            'kelas'    => $s->kelas->nama ?? '-',
            'nis'      => $s->nis,
            'label'    => $s->nama . ' — ' . ($s->kelas->nama ?? '-') . ' • NIS ' . $s->nis,
            'kelas_id' => $s->kelas_id,
            'tingkat'  => explode(' ', trim($s->kelas->nama ?? ''))[0] ?? '',
        ];
    })->values();

    $dataKelas = $kelasList->map(function ($k) {
        return [
            'id'      => $k->id,
            'nama'    => $k->nama,
            'tingkat' => $k->tingkat ?? (explode(' ', trim($k->nama))[0] ?? ''),
        ];
    })->values();

    $jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
@endphp

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&display=swap">
<style>
    /* =====================================================================
       TOKEN
       ===================================================================== */
    .pln {
        --teal-950: #052F2D; --teal-900: #0A4744; --teal-800: #0F5C59; --teal-700: #16827D;
        --teal-200: #B3D9D4; --teal-100: #D8ECE9; --teal-50: #EEF7F6;
        --gold: #E8BF52; --gold-soft: #F3D775; --gold-ink: #7A4E08; --gold-bg: #FBEFD5;
        --ink: #0B2624; --ink-2: #364F4E; --muted: #5C7776; --faint: #8AA3A2;
        --line: #DCE7E5; --line-2: #C7D8D6; --danger: #B42318;
        --ease: cubic-bezier(.22, 1, .36, 1);
        --pad: 2rem;

        display: grid; gap: 1.75rem; color: var(--ink); font-feature-settings: 'tnum' 1;
    }
    @media (max-width: 640px) { .pln { --pad: 1.25rem; } }
    .pln *, .pln *::before, .pln *::after { box-sizing: border-box; }
    .pln h2, .pln h3, .pln p { margin: 0; }
    .pln .hidden, .pln [hidden] { display: none !important; }

    /* Warna status — dipakai pill, segmented, dan aksen baris riwayat */
    .pln .st-plan { --c: #6A8584; --cbg: #EEF3F3; --cink: #364F4E; --cring: rgba(106,133,132,.22); }
    .pln .st-done { --c: #16827D; --cbg: #DFF2EF; --cink: #0F6B66; --cring: rgba(22,130,125,.22); }
    .pln .st-wait { --c: #D99A2B; --cbg: #FBEFD5; --cink: #94600D; --cring: rgba(217,154,43,.26); }
    .pln .st-stop { --c: #D92D20; --cbg: #FDECEC; --cink: #B42318; --cring: rgba(217,45,32,.20); }

    /* =====================================================================
       ANIMASI — satu urutan masuk saat halaman dibuka; sisanya hanya
       menjawab aksi pengguna (buka daftar, simpan, salah isi)
       ===================================================================== */
    @keyframes pln-rise  { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    @keyframes pln-pop   { from { opacity: 0; transform: translateY(4px) scale(.97); } to { opacity: 1; transform: none; } }
    @keyframes pln-drop  { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: none; } }
    @keyframes pln-flash { from { background-color: #DFF2EF; box-shadow: 0 0 0 4px rgba(22,130,125,.18); } }
    @keyframes pln-shake { 0%, 100% { transform: translateX(0); } 20% { transform: translateX(-7px); } 40% { transform: translateX(6px); } 60% { transform: translateX(-4px); } 80% { transform: translateX(3px); } }
    @keyframes pln-ping  { 0% { box-shadow: 0 0 0 0 rgba(22,130,125,.5); } 100% { box-shadow: 0 0 0 9px rgba(22,130,125,0); } }
    @keyframes pln-ring  { 0% { box-shadow: 0 0 0 0 rgba(22,130,125,.28); } 100% { box-shadow: 0 0 0 14px rgba(22,130,125,0); } }
    .pln [data-reveal] { animation: pln-rise .6s var(--ease) backwards; animation-delay: calc(var(--i, 0) * 90ms); }

    /* =====================================================================
       KARTU
       ===================================================================== */
    .pln .card {
        background: #fff; border: 1px solid var(--line); border-radius: 24px; overflow: clip;
        box-shadow: 0 1px 2px rgba(15,92,89,.05), 0 20px 48px -28px rgba(15,92,89,.30);
    }

    /* =====================================================================
       HERO (sama dengan hero dashboard: teal, grid tipis, garis emas)
       ===================================================================== */
    .pln .hero { position: relative; isolation: isolate; color: #fff; }
    .pln .hero::before {
        content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none;
        background:
            linear-gradient(90deg, transparent, rgba(232,191,82,.6), transparent) top / 100% 1px no-repeat,
            radial-gradient(60% 120% at 100% 0%, rgba(232,191,82,.20), transparent 60%),
            radial-gradient(50% 100% at 0% 100%, rgba(22,130,125,.45), transparent 65%),
            linear-gradient(135deg, #052F2D 0%, #0A4744 55%, #0F5C59 100%);
    }
    .pln .hero::after {
        content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none; opacity: .07;
        background-image: linear-gradient(rgba(255,255,255,.8) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.8) 1px, transparent 1px);
        background-size: 48px 48px;
        -webkit-mask-image: linear-gradient(100deg, transparent 25%, #000 100%); mask-image: linear-gradient(100deg, transparent 25%, #000 100%);
    }
    .pln .hero-in { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 1rem; padding: 2rem var(--pad) 1.75rem; }
    .pln .hero-text { min-width: 0; flex: 1 1 22rem; }
    .pln .mode { display: inline-flex; align-items: center; gap: .5rem; padding: .3rem .8rem; border-radius: 999px; font-size: .8125rem; font-weight: 700; color: var(--gold-soft); background: rgba(232,191,82,.16); border: 1px solid rgba(232,191,82,.3); }
    .pln .mode i { width: 6px; height: 6px; border-radius: 50%; background: var(--gold-soft); }
    .pln .hero h2 { margin-top: .9rem; font-size: clamp(1.5rem, 2.6vw, 2.125rem); font-weight: 800; line-height: 1.15; letter-spacing: -.02em; color: #fff; }
    .pln .hero h2.h-md { margin-top: 0; font-size: clamp(1.25rem, 2vw, 1.5rem); }
    .pln .hero-text p { margin-top: .6rem; max-width: 62ch; font-size: .9375rem; line-height: 1.55; color: rgba(216,236,233,.92); }

    /* Pelacak langkah — isinya ikut terisi saat form diisi */
    .pln .track { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .pln .track-item {
        position: relative; display: flex; align-items: center; gap: .9rem; width: 100%; padding: 1.1rem 1.5rem; text-align: left; cursor: pointer;
        color: #fff; background: transparent; border: 0; border-top: 1px solid rgba(255,255,255,.14); font: inherit; transition: background-color .25s ease;
    }
    .pln .track > li:first-child .track-item { padding-left: var(--pad); }
    .pln .track > li:last-child .track-item { padding-right: var(--pad); }
    .pln .track > li + li .track-item { border-left: 1px solid rgba(255,255,255,.1); }
    .pln .track-item:hover, .pln .track-item.is-active { background: rgba(255,255,255,.07); }
    .pln .track-item:focus-visible { outline: 2px solid #fff; outline-offset: -4px; }
    .pln .track-item::after { content: ''; position: absolute; left: 0; bottom: 0; height: 3px; width: 0; background: var(--gold); transition: width .6s var(--ease); }
    .pln .track-item.is-done::after { width: 100%; }
    .pln .track-no { flex: none; display: grid; place-items: center; width: 2.25rem; height: 2.25rem; border-radius: 50%; font-size: .875rem; font-weight: 800; border: 1.5px solid rgba(255,255,255,.4); transition: background-color .3s ease, color .3s ease; }
    .pln .track-item.is-active .track-no { background: #fff; color: var(--teal-900); border-color: #fff; }
    .pln .track-item.is-done .track-no { background: linear-gradient(135deg, #F6D774, #D99A2B); color: var(--teal-950); border-color: transparent; font-size: 0; }
    .pln .track-item.is-done .track-no::after { content: '\2713'; font-size: 1rem; }
    .pln .track-txt { min-width: 0; }
    .pln .track-txt strong { display: block; font-size: .9375rem; font-weight: 700; color: #fff; }
    .pln .track-txt small { display: block; margin-top: .1rem; font-size: .8125rem; color: var(--teal-200); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    @media (max-width: 640px) { .pln .track-txt small { display: none; } .pln .track-item { padding: .9rem .75rem; gap: .6rem; } .pln .track-txt strong { font-size: .8125rem; } }

    /* =====================================================================
       FORM — selalu selebar kartu. Nomor + garis penghubung di kiri, isian
       memakai seluruh sisa lebar.
       ===================================================================== */
    .pln .form { padding: 2.25rem var(--pad) 0; }
    .pln .sec { position: relative; display: grid; grid-template-columns: 2.5rem minmax(0, 1fr); column-gap: 1.25rem; padding-bottom: 2.5rem; scroll-margin-top: 5rem; }
    .pln .sec-rail { display: flex; flex-direction: column; align-items: center; }
    .pln .sec-no { flex: none; display: grid; place-items: center; width: 2.5rem; height: 2.5rem; border-radius: 50%; font-size: .9375rem; font-weight: 800; color: var(--muted); background: #fff; border: 2px solid var(--line-2); transition: border-color .3s ease, box-shadow .3s ease, color .3s ease, background .3s ease; }
    .pln .sec-line { flex: 1; width: 2px; margin-top: .6rem; border-radius: 2px; background: var(--line); }
    .pln .sec:last-of-type .sec-line { display: none; }
    .pln .sec.is-active .sec-no { color: var(--teal-800); border-color: var(--teal-700); box-shadow: 0 0 0 5px rgba(22,130,125,.13); }
    .pln .sec.is-done .sec-no { background: linear-gradient(135deg, #F6D774, #D99A2B); border-color: transparent; color: var(--teal-950); font-size: 0; }
    .pln .sec.is-done .sec-no::after { content: '\2713'; font-size: 1.05rem; }
    .pln .sec.is-done .sec-line { background: linear-gradient(var(--gold), var(--line)); }
    .pln .sec-body { min-width: 0; }
    .pln .sec-head { margin-bottom: 1.4rem; padding-top: .2rem; }
    .pln .sec-head h3 { font-size: 1.1875rem; font-weight: 800; letter-spacing: -.01em; color: var(--ink); }
    .pln .sec-head p { margin-top: .25rem; font-size: .875rem; color: var(--muted); }
    @media (max-width: 640px) { .pln .sec { grid-template-columns: 2rem minmax(0, 1fr); column-gap: .85rem; } .pln .sec-no { width: 2rem; height: 2rem; font-size: .8125rem; } }

    .pln .fgrid { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 1.4rem 1.25rem; }
    .pln .fcol { grid-column: 1 / -1; min-width: 0; }
    @media (min-width: 768px)  { .pln .span-m6 { grid-column: span 6; } }
    @media (min-width: 1024px) { .pln .span-l3 { grid-column: span 3; } .pln .span-l4 { grid-column: span 4; } .pln .span-l6 { grid-column: span 6; } .pln .span-l8 { grid-column: span 8; } }

    /* Label & kontrol */
    .pln .lbl { display: flex; align-items: baseline; justify-content: space-between; gap: .5rem; margin-bottom: .5rem; font-size: .8125rem; font-weight: 700; color: var(--ink-2); }
    .pln .lbl em { font-style: normal; font-weight: 500; font-size: .75rem; color: var(--faint); }
    .pln .req { color: var(--danger); font-weight: 800; }
    .pln .ctl {
        display: block; width: 100%; min-height: 3.25rem; padding: .8rem 1rem; font: inherit; font-size: .9375rem; color: var(--ink);
        background-color: #fff; border: 1.5px solid var(--line-2); border-radius: 14px; outline: none;
        transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
    }
    .pln .ctl::placeholder { color: var(--faint); }
    .pln .ctl:hover:not(:focus):not([readonly]):not(:disabled) { border-color: var(--teal-200); }
    .pln .ctl:focus { border-color: var(--teal-700); box-shadow: 0 0 0 4px rgba(22,130,125,.14); }
    .pln .ctl[readonly] { cursor: default; font-weight: 800; color: var(--teal-800); background-color: var(--teal-50); border-style: dashed; }
    .pln .ctl:disabled { opacity: .55; cursor: not-allowed; }
    .pln select.ctl {
        appearance: none; -webkit-appearance: none; padding-right: 2.75rem; cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2356706E' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right .9rem center; background-size: 1.15rem;
    }
    .pln textarea.ctl { resize: vertical; min-height: 6.5rem; line-height: 1.55; }
    .pln .ctl.shake { animation: pln-shake .45s ease; border-color: #D92D20; }
    .pln .hari-flash { animation: pln-flash 1s ease-out; }

    /* Kolom pencarian siswa */
    .pln .combo { position: relative; }
    .pln .ctl-ico { position: absolute; left: 1rem; top: 1.62rem; width: 1.1rem; height: 1.1rem; transform: translateY(-50%); color: var(--faint); pointer-events: none; transition: color .2s ease; }
    .pln .combo:focus-within .ctl-ico { color: var(--teal-700); }
    .pln .ctl.has-ico { padding-left: 2.85rem; }
    .pln .pop { position: absolute; z-index: 30; left: 0; right: 0; top: calc(100% + .4rem); max-height: 19rem; overflow-y: auto; padding: .4rem; background: #fff; border: 1px solid var(--line-2); border-radius: 16px; box-shadow: 0 28px 52px -22px rgba(5,47,45,.4); transform-origin: top; animation: pln-drop .2s var(--ease); }
    .pln .opt { display: flex; align-items: center; gap: .8rem; padding: .6rem .75rem; border-radius: 11px; cursor: pointer; transition: background-color .15s ease; }
    .pln .opt:hover, .pln .opt.is-on { background: var(--teal-50); }
    .pln .opt-av { flex: none; display: grid; place-items: center; width: 2.4rem; height: 2.4rem; border-radius: 50%; font-size: .8125rem; font-weight: 800; color: var(--teal-800); background: var(--teal-100); }
    .pln .opt-tx { min-width: 0; }
    .pln .opt-tx strong { display: block; font-size: .9375rem; font-weight: 700; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .pln .opt-tx small { display: block; font-size: .8125rem; color: var(--muted); }
    .pln .opt-empty, .pln .opt-more { padding: .85rem 1rem; font-size: .875rem; color: var(--muted); }
    .pln .opt-more { font-size: .8125rem; border-top: 1px solid var(--line); margin-top: .3rem; }

    .pln .note { display: flex; align-items: center; gap: .5rem; margin-top: .65rem; font-size: .8125rem; font-weight: 700; }
    .pln .note:not(.hidden) { animation: pln-pop .3s var(--ease); }
    .pln .note-ok { color: var(--teal-800); }
    .pln .note-ok::before { content: '\2713'; flex: none; display: grid; place-items: center; width: 1.15rem; height: 1.15rem; border-radius: 50%; font-size: .65rem; color: #fff; background: var(--teal-700); }
    .pln .note-err { color: var(--danger); }

    /* Status — segmented, bukan dropdown */
    .pln .seg { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .65rem; }
    @media (min-width: 768px) { .pln .seg { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    .pln .seg-opt { position: relative; display: block; cursor: pointer; }
    .pln .seg-opt input { position: absolute; inset: 0; opacity: 0; pointer-events: none; }
    .pln .seg-opt span { display: flex; align-items: center; gap: .65rem; min-height: 3.25rem; padding: .8rem 1rem; font-size: .9rem; font-weight: 700; color: var(--ink-2); background: #fff; border: 1.5px solid var(--line-2); border-radius: 14px; transition: border-color .2s ease, background-color .2s ease, box-shadow .2s ease, color .2s ease; }
    .pln .seg-opt span::before { content: ''; flex: none; width: .65rem; height: .65rem; border-radius: 50%; background: var(--c); }
    .pln .seg-opt:hover span { border-color: var(--c); }
    .pln .seg-opt input:checked + span { color: var(--cink); background: var(--cbg); border-color: var(--c); box-shadow: 0 0 0 4px var(--cring); }
    .pln .seg-opt input:focus-visible + span { outline: 2px solid var(--teal-700); outline-offset: 2px; }

    /* =====================================================================
       BAR AKSI (menempel di bawah saat menggulir)
       ===================================================================== */
    .pln .bar {
        position: sticky; bottom: 0; z-index: 20; margin: 0 calc(var(--pad) * -1); padding: 1rem var(--pad);
        display: flex; flex-wrap: wrap; align-items: center; gap: 1rem 1.5rem;
        background: rgba(255,255,255,.94); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border-top: 1px solid var(--line);
    }
    .pln .bar::before { content: ''; position: absolute; left: 0; top: -1px; height: 3px; width: var(--p, 0%); background: linear-gradient(90deg, var(--teal-700), var(--gold)); transition: width .6s var(--ease); }
    .pln .bar-info { flex: 1 1 16rem; min-width: 0; }
    .pln .bar-count { font-size: .875rem; color: var(--muted); }
    .pln .bar-count strong { color: var(--ink); font-weight: 800; }
    .pln .bar-hint { margin-top: .15rem; font-size: .8125rem; color: var(--faint); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .pln .bar-hint.is-ready { color: var(--teal-800); font-weight: 700; }
    .pln .bar-btns { display: flex; flex-wrap: wrap; gap: .75rem; margin-left: auto; }
    @media (max-width: 640px) {
        .pln .bar { gap: .6rem; padding: .75rem var(--pad); }
        .pln .bar-info { flex-basis: 100%; display: flex; align-items: baseline; justify-content: space-between; gap: .75rem; }
        .pln .bar-hint { display: none; }
        .pln .bar-btns { width: 100%; margin-left: 0; flex-wrap: nowrap; }
        .pln .bar-btns .btn { flex: 1; min-width: 0; }
        .pln .bar-btns .btn { padding-left: .75rem; padding-right: .75rem; white-space: nowrap; }
        .pln .bar-btns .btn-primary { flex: 2; }
    }

    /* =====================================================================
       TOMBOL
       ===================================================================== */
    .pln .btn {
        display: inline-flex; align-items: center; justify-content: center; gap: .5rem; min-height: 2.9rem; padding: .65rem 1.3rem; border-radius: 12px; cursor: pointer; text-decoration: none;
        font: inherit; font-size: .875rem; font-weight: 700; color: var(--ink-2); background: #fff; border: 1.5px solid var(--line-2);
        transition: background-color .2s ease, border-color .2s ease, color .2s ease, filter .2s ease;
    }
    .pln .btn:hover { color: var(--teal-800); background: var(--teal-50); border-color: var(--teal-700); }
    .pln .btn:focus-visible { outline: 2px solid var(--teal-700); outline-offset: 2px; }
    .pln .btn svg { flex: none; width: 1rem; height: 1rem; }
    .pln .btn-primary { min-width: 12rem; color: #fff; border-color: transparent; background: linear-gradient(135deg, #16827D, #0F5C59); box-shadow: 0 12px 24px -14px rgba(15,92,89,.85); }
    .pln .btn-primary:hover { color: #fff; border-color: transparent; background: linear-gradient(135deg, #16827D, #0F5C59); filter: brightness(1.08); }
    .pln .btn-primary svg { color: var(--gold-soft); }
    .pln .btn-sm { min-height: 2.3rem; padding: .4rem .9rem; border-radius: 10px; font-size: .8125rem; }
    .pln .btn-accent { color: var(--teal-800); background: var(--teal-50); border-color: var(--teal-200); }
    .pln .btn-danger { color: var(--danger); border-color: #F2C4C0; }
    .pln .btn-danger:hover { color: #fff; background: #D92D20; border-color: #D92D20; }
    .pln .btn-onhero { color: #fff; background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.3); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
    .pln .btn-onhero:hover { color: #fff; background: rgba(255,255,255,.2); border-color: rgba(255,255,255,.5); }
    .pln .btn-onhero:focus-visible { outline-color: #fff; }
    .pln .btn-save.is-dirty, .pln .btn.is-dirty { animation: pln-ping 1.6s ease-out infinite; }

    /* =====================================================================
       RIWAYAT
       ===================================================================== */
    .pln .count { flex: none; padding: .35rem .9rem; border-radius: 999px; font-size: .8125rem; font-weight: 700; color: var(--gold-soft); background: rgba(232,191,82,.16); border: 1px solid rgba(232,191,82,.3); }
    .pln .hero-tools { display: grid; gap: 1rem; padding: 0 var(--pad) 1.6rem; }
    .pln .plan-search-wrap { position: relative; }
    .pln .plan-search { width: 100%; min-height: 3.1rem; padding: .7rem 2.9rem .7rem 2.8rem; font: inherit; font-size: .9375rem; color: #fff; background: rgba(255,255,255,.1); border: 1.5px solid rgba(255,255,255,.28); border-radius: 14px; outline: none; -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); transition: border-color .2s ease, box-shadow .2s ease; }
    .pln .plan-search::placeholder { color: var(--teal-100); opacity: 1; }
    .pln .plan-search:focus { border-color: var(--gold-soft); box-shadow: 0 0 0 4px rgba(243,215,117,.22); }
    .pln .plan-search:disabled { opacity: .6; cursor: not-allowed; }
    .pln .plan-search::-webkit-search-cancel-button { display: none; }
    .pln .plan-search-icon { position: absolute; z-index: 1; left: 1rem; top: 50%; width: 1.1rem; height: 1.1rem; transform: translateY(-50%); color: var(--teal-200); pointer-events: none; }
    .pln .plan-search-clear { position: absolute; z-index: 1; right: .55rem; top: 50%; display: inline-flex; align-items: center; justify-content: center; width: 1.9rem; height: 1.9rem; transform: translateY(-50%); border: 0; border-radius: 999px; color: #fff; background: rgba(255,255,255,.1); cursor: pointer; }
    .pln .plan-search-clear:hover { color: var(--teal-950); background: var(--gold-soft); }
    .pln .plan-search-clear:focus-visible { outline: 2px solid #fff; outline-offset: 2px; }

    .pln .filters { display: flex; flex-wrap: wrap; gap: .5rem; }
    .pln .fchip { display: inline-flex; align-items: center; gap: .5rem; padding: .45rem .95rem; font: inherit; font-size: .8125rem; font-weight: 700; color: var(--teal-100); cursor: pointer; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.22); border-radius: 999px; transition: background-color .2s ease, color .2s ease, border-color .2s ease; }
    .pln .fchip b { font-weight: 800; opacity: .75; }
    .pln .fchip:hover { background: rgba(255,255,255,.16); }
    .pln .fchip:focus-visible { outline: 2px solid #fff; outline-offset: 2px; }
    .pln .fchip[aria-pressed="true"] { color: var(--teal-950); background: var(--gold-soft); border-color: transparent; }
    .pln .fchip[aria-pressed="true"] b { opacity: 1; }

    .pln .row {
        position: relative; display: grid; grid-template-columns: 4rem minmax(0, 1fr) auto; column-gap: 1.25rem; row-gap: .6rem;
        grid-template-areas: "tile info pill" "tile tags tags" "tile acts acts";
        padding: 1.4rem var(--pad); border-top: 1px solid var(--line); transition: background-color .2s ease;
    }
    .pln .row:first-child { border-top: 0; }
    .pln .row::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: var(--c); opacity: .85; }
    .pln .row:hover { background: var(--teal-50); }
    .pln .row[hidden] { display: none !important; }
    .pln .tile { grid-area: tile; align-self: start; display: flex; flex-direction: column; align-items: center; justify-content: center; width: 4rem; height: 4.5rem; border-radius: 16px; color: #fff; background: linear-gradient(160deg, #0F5C59, #16827D); box-shadow: 0 0 0 3px #fff, 0 0 0 4px var(--teal-100); }
    .pln .tile strong { font-size: 1.4rem; font-weight: 800; line-height: 1; }
    .pln .tile span { margin-top: .15rem; font-size: .75rem; font-weight: 600; opacity: .95; }
    .pln .tile em { font-style: normal; font-size: .6875rem; opacity: .7; }
    .pln .info { grid-area: info; min-width: 0; }
    .pln .name { font-size: 1.0625rem; font-weight: 800; letter-spacing: -.01em; color: var(--ink); }
    .pln .kls { margin-left: .35rem; font-size: .8125rem; font-weight: 600; color: var(--muted); }
    .pln .meta { display: flex; flex-wrap: wrap; align-items: center; gap: .3rem .6rem; margin-top: .35rem; font-size: .875rem; color: var(--muted); }
    .pln .meta span + span::before { content: ''; display: inline-block; width: 3px; height: 3px; margin-right: .6rem; vertical-align: middle; border-radius: 50%; background: var(--faint); }
    .pln .pill-wrap { grid-area: pill; justify-self: end; }
    .pln .pill { display: inline-flex; align-items: center; gap: .45rem; padding: .32rem .85rem; font-size: .75rem; font-weight: 700; color: var(--cink); background: var(--cbg); border: 1px solid var(--cring); border-radius: 999px; }
    .pln .pill::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--c); }
    .pln .tags { grid-area: tags; display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
    .pln .tag { display: inline-flex; align-items: center; padding: .25rem .65rem; font-size: .75rem; font-weight: 700; border-radius: 8px; }
    .pln .tag-asli  { color: var(--ink-2); background: #EAF1F0; }
    .pln .tag-rev   { color: #5B3DB5; background: #F0EBFC; }
    .pln .tag-jur   { color: var(--teal-800); background: var(--teal-100); }
    .pln .tag-nojur { color: var(--gold-ink); background: var(--gold-bg); }
    .pln .rev-note { flex: 1 1 100%; font-size: .8125rem; color: var(--muted); }
    .pln .acts { grid-area: acts; display: flex; flex-wrap: wrap; align-items: center; gap: .6rem; margin-top: .25rem; padding-top: .9rem; border-top: 1px solid var(--line); }
    .pln .acts form { margin: 0; }
    .pln .status-form { display: inline-flex; align-items: center; gap: .5rem; }
    .pln .ctl-sm { width: auto; min-height: 2.3rem; padding: .35rem 2.1rem .35rem .8rem; font-size: .8125rem; font-weight: 600; border-radius: 10px; background-position: right .6rem center; background-size: 1rem; }
    .pln .del-form { margin-left: auto !important; }
    @media (max-width: 640px) {
        .pln .row { grid-template-columns: 3.25rem minmax(0, 1fr); column-gap: .9rem; grid-template-areas: "tile info" "tile pill" "tags tags" "acts acts"; }
        .pln .tile { width: 3.25rem; height: 3.75rem; border-radius: 13px; } .pln .tile strong { font-size: 1.15rem; }
        .pln .pill-wrap { justify-self: start; }
        .pln .del-form { margin-left: 0 !important; }
    }

    .pln .empty { padding: 4rem var(--pad); text-align: center; }
    .pln .empty-icon { display: flex; align-items: center; justify-content: center; width: 3.5rem; height: 3.5rem; margin: 0 auto 1rem; border-radius: 50%; color: var(--teal-800); background: var(--teal-100); animation: pln-ring 2.4s ease-out infinite; }
    .pln .empty strong { display: block; font-size: 1rem; font-weight: 700; color: var(--ink-2); }
    .pln .empty p { margin-top: .3rem; font-size: .875rem; color: var(--muted); }
    .pln .empty .link { margin-top: .9rem; font: inherit; font-size: .875rem; font-weight: 700; color: var(--teal-800); background: none; border: 0; text-decoration: underline; text-underline-offset: 3px; cursor: pointer; }

    @media (prefers-reduced-motion: reduce) {
        .pln *, .pln *::before, .pln *::after { animation: none !important; transition-duration: .01ms !important; }
    }

    /* =====================================================================
       VERSI 2 — satu header di halaman, kartu putih, riwayat lebih tenang
       ===================================================================== */
    .pln .page-hero { position: relative; isolation: isolate; color: #fff; border-radius: 24px; overflow: clip; padding: 2rem var(--pad) 5.5rem; box-shadow: 0 20px 48px -28px rgba(15,92,89,.45); }
    .pln .page-hero::before { content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none;
        background: linear-gradient(90deg, transparent, rgba(232,191,82,.6), transparent) top / 100% 1px no-repeat, radial-gradient(60% 120% at 100% 0%, rgba(232,191,82,.20), transparent 60%), radial-gradient(50% 100% at 0% 100%, rgba(22,130,125,.45), transparent 65%), linear-gradient(135deg, #052F2D 0%, #0A4744 55%, #0F5C59 100%); }
    .pln .page-hero::after { content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none; opacity: .07;
        background-image: linear-gradient(rgba(255,255,255,.8) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.8) 1px, transparent 1px); background-size: 48px 48px;
        -webkit-mask-image: linear-gradient(100deg, transparent 25%, #000 100%); mask-image: linear-gradient(100deg, transparent 25%, #000 100%); }
    .pln .page-hero-in { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; }
    .pln .page-hero h1 { margin: 0 0 .5rem; font-size: clamp(1.6rem, 2.8vw, 2.25rem); font-weight: 800; line-height: 1.15; letter-spacing: -.02em; color: #fff; }
    .pln .page-hero p { max-width: 60ch; font-size: .9375rem; line-height: 1.55; color: rgba(216,236,233,.92); }

    .pln .stats { position: relative; z-index: 1; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; margin-top: -4.25rem; padding: 0 var(--pad); }
    .pln .stat { display: flex; align-items: center; gap: 1rem; padding: 1.15rem 1.25rem; background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 1px 2px rgba(15,92,89,.05), 0 18px 36px -24px rgba(15,92,89,.35); }
    .pln .stat.s-all { --c: #0F5C59; --cbg: #D8ECE9; }
    .pln .stat-ic { flex: none; display: grid; place-items: center; width: 3rem; height: 3rem; border-radius: 14px; color: var(--c); background: var(--cbg); }
    .pln .stat-ic svg { width: 1.35rem; height: 1.35rem; }
    .pln .stat strong { display: block; font-size: 1.75rem; font-weight: 800; line-height: 1; color: var(--ink); }
    .pln .stat div > span { display: block; margin-top: .3rem; font-size: .8125rem; color: var(--muted); }
    @media (max-width: 900px) { .pln .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

    /* Header kartu form & riwayat: terang */
    .pln .hero.hero-light { color: var(--ink); background: #fff; }
    .pln .hero-light::before, .pln .hero-light::after { display: none; }
    .pln .hero-light .hero-in { align-items: center; padding: 1.75rem var(--pad) 1.25rem; }
    .pln .hero-light h2 { color: var(--ink); }
    .pln .hero-light .hero-text p { color: var(--muted); }
    .pln .hero-light .mode { color: var(--teal-800); background: var(--teal-50); border-color: var(--teal-200); }
    .pln .hero-light .mode i { background: var(--teal-700); }
    .pln .hero-light .track { border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); background: var(--teal-50); }
    .pln .hero-light .track-item { color: var(--ink); border-top: 0; }
    .pln .hero-light .track > li + li .track-item { border-left: 1px solid var(--line); }
    .pln .hero-light .track-item:hover, .pln .hero-light .track-item.is-active { background: #fff; }
    .pln .hero-light .track-item:focus-visible { outline-color: var(--teal-700); }
    .pln .hero-light .track-no { color: var(--muted); background: #fff; border-color: var(--line-2); }
    .pln .hero-light .track-item.is-active .track-no { color: #fff; background: var(--teal-800); border-color: var(--teal-800); }
    .pln .hero-light .track-item.is-done .track-no { color: var(--teal-950); border-color: transparent; background: linear-gradient(135deg, #F6D774, #D99A2B); }
    .pln .hero-light .track-txt strong { color: var(--ink); }
    .pln .hero-light .track-txt small { color: var(--muted); }

    .pln .hero-light .count { color: var(--teal-800); background: var(--teal-50); border-color: var(--teal-200); }
    .pln .hero-light .hero-tools { padding-bottom: 1.25rem; border-bottom: 1px solid var(--line); }
    .pln .hero-light .plan-search { color: var(--ink); background: #fff; border-color: var(--line-2); -webkit-backdrop-filter: none; backdrop-filter: none; }
    .pln .hero-light .plan-search::placeholder { color: var(--faint); }
    .pln .hero-light .plan-search:focus { border-color: var(--teal-700); box-shadow: 0 0 0 4px rgba(22,130,125,.14); }
    .pln .hero-light .plan-search-icon { color: var(--faint); }
    .pln .hero-light .plan-search-clear { color: var(--muted); background: var(--teal-50); }
    .pln .hero-light .plan-search-clear:hover { color: #fff; background: var(--teal-700); }
    .pln .hero-light .fchip { color: var(--ink-2); background: #fff; border-color: var(--line-2); }
    .pln .hero-light .fchip:hover { background: var(--teal-50); border-color: var(--teal-200); }
    .pln .hero-light .fchip:focus-visible { outline-color: var(--teal-700); }
    .pln .hero-light .fchip[aria-pressed="true"] { color: #fff; background: var(--teal-800); border-color: transparent; }

    /* Baris riwayat: satu aksi utama, sisanya ringan */
    .pln .row { padding: 1.25rem var(--pad); }
    .pln .row::before { width: 3px; }
    .pln .tile { width: 3.5rem; height: 3.75rem; border-radius: 14px; box-shadow: none; }
    .pln .acts { padding-top: 0; border-top: 0; gap: .5rem; }
    .pln .acts .btn { color: var(--ink-2); background: transparent; border-color: transparent; }
    .pln .acts .btn:hover { color: var(--teal-800); background: var(--teal-50); border-color: var(--teal-200); }
    .pln .acts > .btn-accent, .pln .status-form a.btn-accent { color: #fff; background: var(--teal-800); border-color: transparent; }
    .pln .acts > .btn-accent:hover, .pln .status-form a.btn-accent:hover { color: #fff; background: var(--teal-700); }
    .pln .status-form button.btn-accent { color: var(--teal-800); background: #fff; border-color: var(--teal-200); }
    .pln .status-form button.btn-accent:hover { background: var(--teal-50); border-color: var(--teal-700); }
    .pln .del-form .btn-danger { width: 2.3rem; padding: 0; gap: 0; font-size: 0; color: var(--danger); border-color: transparent; }
    .pln .del-form .btn-danger svg { width: 1.05rem; height: 1.05rem; }
    .pln .del-form .btn-danger:hover { color: #fff; background: #D92D20; border-color: #D92D20; }

    /* =====================================================================
       VERSI 3 — header datar, ringkasan satu strip, dua kolom (daftar + form)
       Hanya styling: markup, nama field, dan hook JS tidak berubah.
       ===================================================================== */
    .pln { gap: 1.5rem; }
    .pln h1, .pln h2, .pln h3, .pln .name, .pln .stat strong, .pln .tile strong { font-family: 'Bricolage Grotesque', ui-sans-serif, system-ui, sans-serif; letter-spacing: -.015em; }
    .pln .page-hero { color: var(--ink); background: none; border-radius: 0; padding: .25rem 0 1.35rem; box-shadow: none; overflow: visible; }
    .pln .page-hero::before, .pln .page-hero::after { display: none; }
    .pln .page-hero-in { align-items: center; }
    .pln .page-hero h1 { margin: 0 0 .35rem; color: var(--ink); font-size: clamp(1.5rem, 2.6vw, 2rem); }
    .pln .page-hero p { color: var(--muted); }
    .pln .btn-onhero { color: var(--ink-2); background: #fff; border-color: var(--line-2); -webkit-backdrop-filter: none; backdrop-filter: none; }
    .pln .btn-onhero:hover { color: var(--teal-800); background: var(--teal-50); border-color: var(--teal-700); }
    .pln .btn-onhero:focus-visible { outline-color: var(--teal-700); }

    .pln .stats { gap: 0; margin: 0; padding: 0; background: #fff; border: 1px solid var(--line); border-radius: 14px; overflow: hidden; }
    .pln .stat { display: block; padding: 1rem 1.4rem; background: none; border: 0; border-left: 1px solid var(--line); border-radius: 0; box-shadow: none; }
    .pln .stat:first-child { border-left: 0; }
    .pln .stat-ic { display: none; }
    .pln .stat div { display: flex; flex-direction: column-reverse; gap: .1rem; }
    .pln .stat div > span { margin: 0; }
    .pln .stat strong { font-size: 2rem; font-weight: 700; font-variant-numeric: tabular-nums; }
    .pln .stat:not(.s-all) div > span::before { content: ''; display: inline-block; width: .5rem; height: .5rem; margin-right: .45rem; border-radius: 50%; background: var(--c); }
    @media (max-width: 900px) { .pln .stat:nth-child(3) { border-left: 0; } .pln .stat:nth-child(n+3) { border-top: 1px solid var(--line); } }

    .pln .card { border-radius: 14px; box-shadow: none; }
    .pln .ctl { min-height: 3rem; border-width: 1px; border-radius: 10px; }
    .pln .btn { border-width: 1px; border-radius: 10px; }
    .pln .btn-primary { background: var(--teal-800); box-shadow: none; }
    .pln .btn-primary:hover { background: var(--teal-900); filter: none; }
    .pln .btn-primary svg { color: #fff; }
    .pln .seg-opt span { min-height: 3rem; border-width: 1px; border-radius: 10px; }
    .pln .sec.is-done .sec-no { background: var(--teal-800); color: #fff; }
    .pln .sec.is-done .sec-line { background: var(--teal-700); }
    .pln .bar::before { background: var(--teal-700); }
    .pln .tile { width: 3.25rem; height: 3.6rem; border-radius: 10px; color: var(--teal-900); background: var(--teal-50); border: 1px solid var(--teal-100); }
    .pln .tile strong { font-size: 1.3rem; font-weight: 700; }
    .pln .tile span { font-weight: 700; }
    .pln .tile em { color: var(--muted); opacity: 1; }
    .pln .row { padding: 1.1rem var(--pad); }
    .pln .name { font-weight: 700; }
    .pln .empty-icon { animation: none; }

    @media (min-width: 1180px) {
        .pln { grid-template-columns: minmax(0, 1fr) 27rem; column-gap: 1.5rem; align-items: start; }
        .pln .page-hero, .pln .stats { grid-column: 1 / -1; }
        .pln .card-hist { grid-column: 1; grid-row: 3; }
        .pln .card-form { --pad: 1.5rem; grid-column: 2; grid-row: 3; position: sticky; top: 1rem; max-height: calc(100vh - 2rem); overflow: auto; overscroll-behavior: contain; }
        .pln .card-form .hero-light .hero-in { padding: 1.25rem var(--pad) 1rem; }
        .pln .card-form .form { padding-top: 1.5rem; }
        .pln .card-form .fcol { grid-column: 1 / -1; }
        .pln .card-form .span-l3 { grid-column: span 6; }
        .pln .card-form .seg { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    </style>
@include('guru.partials.page-head-styles')
<div class="pln" id="pln">

@php
    $nTotal      = $jadwals->count();
    $nTerjadwal  = $jadwals->where('status', 'terjadwal')->count();
    $nSelesai    = $jadwals->where('status', 'selesai')->count();
    $nBelumJurnal = $jadwals->filter(fn ($x) => !$x->jurnal && $x->status !== 'dibatalkan')->count();
@endphp
    <!-- ==================== HERO HALAMAN + RINGKASAN ==================== -->
    <header class="page-hero g-head" data-reveal style="--i: 0;">
        <div class="g-head-main">
            <span class="g-eyebrow"><i></i> Layanan BK &middot; Perencanaan <span class="g-eyebrow-sep">&bull;</span> <time>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</time></span>
            <h1 class="g-head-title">Perencanaan Layanan Responsif</h1>
            <p class="g-head-desc">Susun jadwal layanan dan pantau pelaksanaannya dalam satu tempat.</p>
        </div>
        <div class="g-head-acts">
            <a href="{{ route('guru.dashboard') }}" class="g-hbtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                Kembali ke Dashboard
            </a>
        </div>
    </header>
    <div class="stats" data-reveal style="--i: 1;">
        <div class="stat s-all">
            <span class="stat-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg></span>
            <div><strong>{{ $nTotal }}</strong><span>Total rencana</span></div>
        </div>
        <div class="stat st-plan">
            <span class="stat-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
            <div><strong>{{ $nTerjadwal }}</strong><span>Terjadwal</span></div>
        </div>
        <div class="stat st-done">
            <span class="stat-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg></span>
            <div><strong>{{ $nSelesai }}</strong><span>Selesai</span></div>
        </div>
        <div class="stat st-wait">
            <span class="stat-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h8l5 5v13H6z"/><path d="M9 13h6M9 17h4"/></svg></span>
            <div><strong>{{ $nBelumJurnal }}</strong><span>Belum ada jurnal</span></div>
        </div>
    </div>

    <!-- ==================== KARTU FORM ==================== -->
    <div class="card card-form">

        <header class="hero hero-light" data-reveal style="--i: 0; border-bottom: 1px solid var(--line);">
            <div class="hero-in">
                <div class="hero-text">
                    <span class="mode"><i></i>{{ $editingJadwal ? 'Mode revisi' : 'Rencana baru' }}</span>
                    <h2>{{ $editingJadwal ? 'Edit Perencanaan Layanan Responsif' : 'Buat Rencana Layanan Responsif' }}</h2>
                    <p>{{ $editingJadwal ? 'Perubahan akan disimpan sebagai versi revisi dan perencanaan sebelumnya tetap tersimpan.' : 'Lengkapi tiga bagian di bawah ini. Rencana tersimpan setelah Anda menekan tombol simpan.' }}</p>
                </div>
            </div>
        </header>

        <form id="formPerencanaan" class="form" action="{{ $editingJadwal ? route('guru.perencanaan.update', $editingJadwal->id) : route('guru.perencanaan.store') }}" method="POST">
            @csrf
            @if($editingJadwal) @method('PUT') @endif

            <!-- ========== 1. SISWA ========== -->
            <section class="sec" id="secSiswa" aria-labelledby="hSiswa" data-reveal style="--i: 1;">
                <div class="sec-rail"><span class="sec-no" aria-hidden="true">1</span><span class="sec-line"></span></div>
                <div class="sec-body">
                    <div class="sec-head">
                        <h3 id="hSiswa">Siswa penerima layanan</h3>
                        <p>Ketik nama atau NIS, atau persempit dulu berdasarkan kelas.</p>
                    </div>
                    <div class="fgrid">
                        <div class="fcol span-l8">
                            <label class="lbl" for="cariSiswa"><span>Nama atau NIS siswa <span class="req">*</span></span></label>
                            <div class="combo">
                                <svg class="ctl-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-4-4"/></svg>
                                <input type="text" id="cariSiswa" class="ctl has-ico" autocomplete="off" placeholder="Ketik nama atau NIS siswa"
                                       role="combobox" aria-expanded="false" aria-controls="hasilCari" aria-autocomplete="list"
                                       value="{{ old('siswa_id') ? ($dataSiswa->firstWhere('id', old('siswa_id'))['label'] ?? '') : ($editingJadwal ? (($editingJadwal->siswa->nama ?? '').' — '.($editingJadwal->siswa->kelas->nama ?? '-').' • NIS '.($editingJadwal->siswa->nis ?? '-')) : '') }}">
                                <input type="hidden" name="siswa_id" id="siswaId" value="{{ old('siswa_id', $editingJadwal?->siswa_id) }}">
                                <div id="hasilCari" class="pop hidden" role="listbox" aria-label="Hasil pencarian siswa"></div>
                            </div>
                            <p id="siswaTerpilih" class="note note-ok {{ $editingJadwal ? '' : 'hidden' }}">{{ $editingJadwal ? 'Terpilih: '.($editingJadwal->siswa->nama ?? '').' · NIS '.($editingJadwal->siswa->nis ?? '-') : '' }}</p>
                            <p id="siswaError" class="note note-err hidden" role="alert">Pilih siswa dari daftar hasil pencarian.</p>
                        </div>
                        <div class="fcol span-l4">
                            <label class="lbl" for="filterKelas"><span>Kelas</span><em>menyaring pencarian</em></label>
                            <select id="filterKelas" class="ctl">
                                <option value="">Semua kelas</option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ========== 2. LAYANAN ========== -->
            <section class="sec" id="secLayanan" aria-labelledby="hLayanan" data-reveal style="--i: 2;">
                <div class="sec-rail"><span class="sec-no" aria-hidden="true">2</span><span class="sec-line"></span></div>
                <div class="sec-body">
                    <div class="sec-head">
                        <h3 id="hLayanan">Detail layanan</h3>
                        <p>Pilih kategori layanan yang akan diberikan kepada siswa.</p>
                    </div>
                    <div class="fgrid">
                        <div class="fcol span-l6">
                            <label class="lbl" for="jenisLayananSelect"><span>Kategori layanan <span class="req">*</span></span></label>
                            <select name="jenis_layanan" id="jenisLayananSelect" required class="ctl">
                                <option value="">Pilih kategori layanan</option>
                                @foreach($jenisLayananList as $jenisLayanan)
                                    <option value="{{ $jenisLayanan }}" @selected(old('jenis_layanan', $editingJadwal?->jenis_layanan) === $jenisLayanan)>{{ $jenisLayanan === 'Lainnya' ? 'Lainnya...' : $jenisLayanan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Muncul hanya jika kategori = Lainnya -->
                        <div class="fcol span-l6 hidden" id="jenisLainBox">
                            <label class="lbl" for="jenisLainKet"><span>Jenis layanan (tulis manual) <span class="req">*</span></span></label>
                            <input type="text" name="jenis_layanan_ket" id="jenisLainKet" value="{{ old('jenis_layanan_ket', $editingJadwal?->jenis_layanan_ket) }}" placeholder="Tulis jenis layanan lainnya" class="ctl">
                        </div>

                        <div class="fcol hidden" id="catatanLayananBox">
                            <label class="lbl" for="catatanLayanan"><span>Catatan</span><em>opsional</em></label>
                            <textarea name="catatan" id="catatanLayanan" rows="3" placeholder="Catatan tambahan untuk layanan ini" class="ctl">{{ old('catatan', $editingJadwal?->keterangan) }}</textarea>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ========== 3. JADWAL ========== -->
            <section class="sec" id="secJadwal" aria-labelledby="hJadwal" data-reveal style="--i: 3;">
                <div class="sec-rail"><span class="sec-no" aria-hidden="true">3</span><span class="sec-line"></span></div>
                <div class="sec-body">
                    <div class="sec-head">
                        <h3 id="hJadwal">Jadwal pelaksanaan</h3>
                        <p>Tentukan waktu, tempat, dan status rencana layanan.</p>
                    </div>
                    <div class="fgrid">
                        <div class="fcol span-m6 span-l3">
                            <label class="lbl" for="tanggalPerencanaan"><span>Tanggal <span class="req">*</span></span></label>
                            <input type="date" name="tanggal" id="tanggalPerencanaan" value="{{ old('tanggal', $editingJadwal?->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="ctl">
                        </div>
                        <div class="fcol span-m6 span-l3">
                            <label class="lbl" for="namaHari"><span>Hari <span class="req">*</span></span><em>otomatis</em></label>
                            <input type="text" name="hari" id="namaHari" readonly class="ctl">
                        </div>
                        <div class="fcol span-m6 span-l3">
                            <label class="lbl" for="jamMulai"><span>Jam mulai <span class="req">*</span></span></label>
                            <input type="time" name="jam" id="jamMulai" value="{{ old('jam', $editingJadwal?->jam ? substr($editingJadwal->jam, 0, 5) : '') }}" required class="ctl">
                        </div>
                        <div class="fcol span-m6 span-l3">
                            <label class="lbl" for="jamSelesai"><span>Jam selesai</span><em>opsional</em></label>
                            <input type="time" name="jam_selesai" id="jamSelesai" value="{{ old('jam_selesai', $editingJadwal?->jam_selesai ? substr($editingJadwal->jam_selesai, 0, 5) : '') }}" class="ctl">
                        </div>
                        <div class="fcol">
                            <label class="lbl" for="tempatLayanan"><span>Tempat / Ruangan <span class="req">*</span></span></label>
                            <input type="text" name="tempat" id="tempatLayanan" value="{{ old('tempat', $editingJadwal?->tempat) }}" required placeholder="Contoh: Ruang BK 1" class="ctl">
                        </div>
                        <div class="fcol">
                            <span class="lbl" id="lblStatus"><span>Status <span class="req">*</span></span></span>
                            <div class="seg" role="radiogroup" aria-labelledby="lblStatus">
                                @foreach($statusOpsi as $val => [$teks, $kls])
                                    <label class="seg-opt {{ $kls }}">
                                        <input type="radio" name="status" value="{{ $val }}" required @checked($statusVal === $val)>
                                        <span>{{ $teks }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ========== BAR AKSI ========== -->
            <div class="bar" id="aksiBar">
                <div class="bar-info">
                    <p class="bar-count"><strong id="barCount">0 dari 3</strong> bagian lengkap</p>
                    <p class="bar-hint" id="barHint" aria-live="polite">Mulai dari memilih siswa penerima layanan.</p>
                </div>
                <div class="bar-btns">
                    <a href="{{ route('guru.perencanaan') }}" class="btn">Batal</a>
                    <button type="submit" class="btn btn-primary btn-save">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        {{ $editingJadwal ? 'Simpan Perubahan' : 'Simpan Perencanaan' }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- ==================== KARTU RIWAYAT ==================== -->
    <div class="card card-hist" data-reveal style="--i: 4;">
        <header class="hero hero-light">
            <div class="hero-in" style="padding-bottom: 1.25rem;">
                <div class="hero-text" style="flex-basis: 16rem;">
                    <h2 class="h-md">Riwayat perencanaan layanan responsif</h2>
                    <p>Kelola status pelaksanaan layanan yang telah dibuat.</p>
                </div>
                <span id="planCount" class="count" aria-live="polite" data-total="{{ $jadwals->count() }}">{{ $jadwals->count() }} rencana</span>
            </div>
            <div class="hero-tools">
                <div class="plan-search-wrap">
                    <svg class="plan-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-4-4"/></svg>
                    <input id="cariPlan" class="plan-search" type="search" aria-label="Cari rencana layanan" placeholder="Cari siswa, kelas, layanan, atau tempat" autocomplete="off" @if($jadwals->count() === 0) disabled @endif>
                    <button id="clearPlan" class="plan-search-clear" type="button" aria-label="Hapus pencarian" title="Hapus pencarian" hidden>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg>
                    </button>
                </div>
                <div class="filters" id="planFilters" role="group" aria-label="Saring berdasarkan status">
                    <button type="button" class="fchip" data-filter="all" data-label="Semua" aria-pressed="true">Semua <b>0</b></button>
                    <button type="button" class="fchip" data-filter="terjadwal" data-label="Terjadwal" aria-pressed="false">Terjadwal <b>0</b></button>
                    <button type="button" class="fchip" data-filter="selesai" data-label="Selesai" aria-pressed="false">Selesai <b>0</b></button>
                    <button type="button" class="fchip" data-filter="ditunda" data-label="Ditunda" aria-pressed="false">Ditunda <b>0</b></button>
                    <button type="button" class="fchip" data-filter="dibatalkan" data-label="Dibatalkan" aria-pressed="false">Dibatalkan <b>0</b></button>
                </div>
            </div>
        </header>

        <div class="rows">
            @forelse($jadwals as $j)
                @php
                    $stc = $statusOpsi[$j->status][1] ?? 'st-plan';
                    $planTanggalIso   = $j->tanggal?->format('Y-m-d') ?? '';
                    $planTanggalLokal = $j->tanggal?->format('d-m-Y') ?? '';
                    $planSearchText = mb_strtolower(implode(' ', [
                        $j->siswa->nama ?? '',
                        $j->siswa->kelas->nama ?? '',
                        $j->jenis_layanan ?? '',
                        $j->jenis_layanan_ket ?? '',
                        $j->tempat ?? '',
                        $j->hari ?? '',
                        $j->status ?? '',
                        $j->revisi_dari_id ? 'perencanaan revisi' : ($j->revisi->isNotEmpty() ? 'perencanaan asli telah direvisi' : 'perencanaan asli'),
                        $j->jurnal ? 'jurnal terisi' : ($j->status !== 'dibatalkan' ? 'belum ada jurnal' : ''),
                        $planTanggalLokal,
                        $planTanggalIso,
                    ]), 'UTF-8');
                @endphp
                <article class="row plan-row {{ $stc }}" data-status="{{ $j->status }}" data-search="{{ $planSearchText }}">
                    <div class="tile" aria-hidden="true">
                        <strong>{{ $j->tanggal->format('d') }}</strong>
                        <span>{{ $j->tanggal->locale('id')->translatedFormat('M') }}</span>
                        <em>{{ $j->tanggal->format('Y') }}</em>
                    </div>

                    <div class="info">
                        <p class="name">{{ $j->siswa->nama ?? '-' }}<span class="kls">{{ $j->siswa->kelas->nama ?? '-' }}</span></p>
                        <p class="meta">
                            <span>{{ $j->hari ?? '-' }}, {{ substr($j->jam, 0, 5) }}@if($j->jam_selesai)–{{ substr($j->jam_selesai, 0, 5) }}@endif</span>
                            <span>{{ $j->jenis_layanan === 'Lainnya' ? 'Lainnya: ' . $j->jenis_layanan_ket : $j->jenis_layanan }}</span>
                            <span>{{ $j->tempat ?? '-' }}</span>
                        </p>
                    </div>

                    <div class="pill-wrap"><span class="pill">{{ ucfirst($j->status) }}</span></div>

                    <div class="tags">
                        @if($j->revisi_dari_id)
                            <span class="tag tag-rev">Perencanaan Revisi</span>
                        @elseif($j->revisi->isNotEmpty())
                            <span class="tag tag-asli">Perencanaan Asli · telah direvisi</span>
                        @endif
                        @if($j->jurnal)
                            <span class="tag tag-jur">Jurnal terisi · {{ $j->jurnal->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '—' }}</span>
                        @elseif($j->status !== 'dibatalkan')
                            <span class="tag tag-nojur">Belum ada jurnal</span>
                        @endif
                        @if($j->revisi_dari_id)
                            <span class="rev-note">Tanggal awal {{ ($j->tanggal_awal ?? $j->revisiDari?->tanggal ?? $j->tanggal)->format('d/m/Y') }} → revisi {{ $j->tanggal->format('d/m/Y') }}</span>
                        @endif
                    </div>

                    <div class="acts">
                        @if(!$j->jurnal && in_array($j->status, ['terjadwal', 'ditunda'], true))
                            <a href="{{ route('guru.jurnal.create', $j->id) }}" class="btn btn-sm btn-accent">Isi jurnal</a>
                        @endif
                        <a href="{{ route('guru.perencanaan.show', $j->id) }}" class="btn btn-sm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6 9.75-6 9.75 6 9.75 6-3.75 6-9.75 6-9.75-6-9.75-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                            Lihat
                        </a>
                        @if(!$j->jurnal && $j->status !== 'dibatalkan' && $j->revisi->isEmpty())
                            <a href="{{ route('guru.perencanaan', ['edit' => $j->id]) }}" class="btn btn-sm">Edit perencanaan</a>
                        @endif

                        <form action="{{ route('guru.perencanaan.status', $j->id) }}" method="POST" class="status-form">
                            @csrf
                            <select name="status" aria-label="Ubah status" class="ctl ctl-sm" @if($j->jurnal) disabled title="Status terkunci karena jurnal sudah terisi" @endif>
                                @foreach($statusOpsi as $val => [$teks, $kls])
                                    <option value="{{ $val }}" @selected($j->status === $val)>{{ $teks }}</option>
                                @endforeach
                            </select>
                            @if($j->jurnal)
                                <a href="{{ route('guru.dashboard', ['tab' => 'jurnal']) }}#jurnal-{{ $j->jurnal->id }}" title="Status terkunci karena jurnal sudah terisi" class="btn btn-sm btn-accent">Lihat jurnal</a>
                            @else
                                <button type="submit" class="btn btn-sm btn-accent">Update</button>
                            @endif
                        </form>

                        <form action="{{ route('guru.perencanaan.destroy', $j->id) }}" method="POST" class="del-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" data-confirm-delete class="btn btn-sm btn-danger" aria-label="Hapus perencanaan" title="Hapus perencanaan">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m3 0-.9 14H5.9L5 6m4 4v6m6-6v6"/></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="empty">
                    <span class="empty-icon" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg></span>
                    <strong>Belum ada perencanaan layanan</strong>
                    <p>Isi form untuk membuat rencana pertama Anda.</p>
                </div>
            @endforelse

            <div id="planNoResult" class="empty plan-no-result" hidden>
                <span class="empty-icon" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg></span>
                <strong>Rencana tidak ditemukan</strong>
                <p>Tidak ada hasil untuk <span id="planSearchTerm"></span>. Coba kata kunci atau status lain.</p>
                <button id="clearPlanEmpty" type="button" class="link">Atur ulang pencarian</button>
            </div>
        </div>
    </div>
</div>

<div id="hapusPerencanaanModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="hapusPerencanaanTitle" aria-describedby="hapusPerencanaanDescription">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
        <div class="flex items-start gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m3 0-.9 14H5.9L5 6m4 4v6m6-6v6"/></svg>
            </span>
            <div>
                <h2 id="hapusPerencanaanTitle" class="text-lg font-extrabold text-slate-900">Hapus Perencanaan</h2>
                <p id="hapusPerencanaanDescription" class="mt-2 text-sm leading-6 text-slate-600">Apakah kamu yakin ingin menghapus perencanaan ini beserta jurnal yang terhubung? Versi perencanaan lain tetap tersimpan.</p>
            </div>
        </div>
        <div class="mt-6 flex justify-end gap-3">
            <button type="button" id="batalHapusPerencanaan" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">Batal</button>
            <button type="button" id="konfirmasiHapusPerencanaan" class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2">Ya, Hapus</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const hapusPerencanaanModal = document.getElementById('hapusPerencanaanModal');
const deskripsiHapusPerencanaan = document.getElementById('hapusPerencanaanDescription');
const batalHapusPerencanaan = document.getElementById('batalHapusPerencanaan');
const konfirmasiHapusPerencanaan = document.getElementById('konfirmasiHapusPerencanaan');
let formPerencanaanYangDihapus = null;
let tombolHapusSebelumnya = null;

function tutupModalHapusPerencanaan() {
    hapusPerencanaanModal.classList.add('hidden');
    hapusPerencanaanModal.classList.remove('flex');
    formPerencanaanYangDihapus = null;
    tombolHapusSebelumnya?.focus();
}

document.querySelectorAll('[data-confirm-delete]').forEach((button) => {
    button.addEventListener('click', () => {
        formPerencanaanYangDihapus = button.closest('form');
        tombolHapusSebelumnya = button;
        deskripsiHapusPerencanaan.textContent = 'Apakah kamu yakin ingin menghapus perencanaan ini beserta jurnal yang terhubung? Versi perencanaan lain tetap tersimpan.';
        hapusPerencanaanModal.classList.remove('hidden');
        hapusPerencanaanModal.classList.add('flex');
        batalHapusPerencanaan.focus();
    });
});

batalHapusPerencanaan.addEventListener('click', tutupModalHapusPerencanaan);
hapusPerencanaanModal.addEventListener('click', (event) => {
    if (event.target === hapusPerencanaanModal) tutupModalHapusPerencanaan();
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !hapusPerencanaanModal.classList.contains('hidden')) tutupModalHapusPerencanaan();
});
konfirmasiHapusPerencanaan.addEventListener('click', () => formPerencanaanYangDihapus?.submit());

(() => {
/* ===== Data ===== */
const dataSiswa = {!! json_encode($dataSiswa, $jsonFlags) !!};
const dataKelas = {!! json_encode($dataKelas, $jsonFlags) !!};

const el = (id) => document.getElementById(id);
const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const inisial = (nama) => String(nama || '?').trim().split(/\s+/).slice(0, 2).map((w) => w[0]).join('').toUpperCase();
const REDUCE = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const selKelas = el('filterKelas');
const cari     = el('cariSiswa');
const hasil    = el('hasilCari');
const MAKS_HASIL = 50;

function renderKelas() {
    selKelas.innerHTML = '<option value="">Semua kelas</option>' +
        dataKelas.map((k) => '<option value="' + esc(k.id) + '">' + esc(k.nama) + '</option>').join('');
}

/* ===== Pencarian siswa (combobox) ===== */
function bukaHasil(buka) {
    hasil.classList.toggle('hidden', !buka);
    cari.setAttribute('aria-expanded', buka ? 'true' : 'false');
}

function tandai(idx) {
    const items = hasil.querySelectorAll('.opt');
    items.forEach((it, i) => it.classList.toggle('is-on', i === idx));
    if (items[idx]) items[idx].scrollIntoView({ block: 'nearest' });
}

function filterSiswa() {
    const q   = cari.value.trim().toLowerCase();
    const kId = selKelas.value;

    if (!q && !kId) { bukaHasil(false); return; }

    const cocok = dataSiswa.filter((s) =>
        (!q   || s.label.toLowerCase().includes(q)) &&
        (!kId || String(s.kelas_id) === String(kId))
    );
    const tampil = cocok.slice(0, MAKS_HASIL);

    hasil.innerHTML = tampil.length
        ? tampil.map((s) =>
            '<div class="opt" role="option" data-id="' + esc(s.id) + '">' +
                '<span class="opt-av">' + esc(inisial(s.nama)) + '</span>' +
                '<span class="opt-tx"><strong>' + esc(s.nama) + '</strong><small>' + esc(s.kelas) + ' • NIS ' + esc(s.nis) + '</small></span>' +
            '</div>').join('') +
          (cocok.length > MAKS_HASIL ? '<div class="opt-more">Menampilkan ' + MAKS_HASIL + ' dari ' + cocok.length + ' siswa. Persempit dengan nama atau kelas.</div>' : '')
        : '<div class="opt-empty">Siswa tidak ditemukan. Coba nama lain atau ganti filter kelas.</div>';

    bukaHasil(true);
    tandai(0);
}

function pilihSiswa(opt) {
    const s = dataSiswa.find((x) => String(x.id) === String(opt.dataset.id));
    if (!s) return;
    el('siswaId').value = s.id;
    cari.value = s.label;
    bukaHasil(false);
    el('siswaError').classList.add('hidden');
    const p = el('siswaTerpilih');
    p.textContent = 'Terpilih: ' + s.nama + ' · NIS ' + s.nis;
    p.classList.remove('hidden');
    refreshProgress();
}

/* ===== Hari otomatis ===== */
const NAMA_HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
function updateNamaHari() {
    const input  = el('tanggalPerencanaan');
    const output = el('namaHari');
    if (!input || !output) return;
    if (!input.value) { output.value = ''; return; }
    const d = new Date(input.value + 'T00:00:00');
    const hariBaru = NAMA_HARI[d.getDay()];
    const sebelumnya = output.value;
    if (sebelumnya !== hariBaru) {
        output.value = hariBaru;
        if (sebelumnya) { output.classList.remove('hari-flash'); void output.offsetWidth; output.classList.add('hari-flash'); }
    }
}

/* ===== Keterangan hanya muncul jika kategori = Lainnya ===== */
function toggleJenisLain(sel) {
    const box   = el('jenisLainBox');
    const input = el('jenisLainKet');
    const catatanBox = el('catatanLayananBox');
    const catatan = el('catatanLayanan');
    if (!box || !input || !catatanBox || !catatan) return;
    const isLainnya = (sel.value === 'Lainnya');
    const tampilkanKet = isLainnya && box.classList.contains('hidden');
    const tampilkanCatatan = (isLainnya || catatan.value.trim()) && catatanBox.classList.contains('hidden');
    box.classList.toggle('hidden', !isLainnya);
    catatanBox.classList.toggle('hidden', !isLainnya && !catatan.value.trim());
    if (!REDUCE) {
        [[tampilkanKet, box], [tampilkanCatatan, catatanBox]].forEach(([jalan, node]) => {
            if (jalan) { node.style.animation = 'none'; void node.offsetWidth; node.style.animation = 'pln-drop .35s var(--ease)'; }
        });
    }
    input.required = isLainnya;
    if (!isLainnya) input.value = '';
}

/* ===== Kemajuan pengisian: pelacak di hero, nomor seksi, bar aksi ===== */
function fmtTanggal(iso) {
    const d = new Date(iso + 'T00:00:00');
    return d.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short' });
}

function refreshProgress() {
    const f      = el('formPerencanaan');
    const sid    = el('siswaId').value;
    const jenis  = el('jenisLayananSelect').value;
    const ket    = el('jenisLainKet').value.trim();
    const tgl    = el('tanggalPerencanaan').value;
    const jam    = el('jamMulai').value;
    const tempat = el('tempatLayanan').value.trim();

    const selesai = [
        !!sid,
        !!jenis && (jenis !== 'Lainnya' || !!ket),
        !!tgl && !!jam && !!tempat
    ];
    const ringkas = [
        sid ? (cari.value.split(' — ')[0] || 'Siswa terpilih') : 'Belum dipilih',
        jenis ? (jenis === 'Lainnya' ? (ket || 'Lainnya') : jenis) : 'Belum dipilih',
        (tgl && jam) ? fmtTanggal(tgl) + ' • ' + jam : 'Belum diisi'
    ];
    const nama = ['siswa penerima layanan', 'kategori layanan', 'jadwal dan tempat'];

    const fokus = document.activeElement && document.activeElement.closest ? document.activeElement.closest('.sec') : null;
    const secs  = Array.from(f.querySelectorAll('.sec'));
    const pertama = selesai.indexOf(false);
    let aktif = fokus ? secs.indexOf(fokus) : pertama;

    const items = document.querySelectorAll('#track .track-item');
    secs.forEach((sec, i) => {
        sec.classList.toggle('is-done', selesai[i]);
        sec.classList.toggle('is-active', i === aktif);
        if (items[i]) {
            items[i].classList.toggle('is-done', selesai[i]);
            items[i].classList.toggle('is-active', i === aktif);
            items[i].querySelector('small').textContent = ringkas[i];
        }
    });

    const jumlah = selesai.filter(Boolean).length;
    el('barCount').textContent = jumlah + ' dari 3';
    el('aksiBar').style.setProperty('--p', (jumlah / 3 * 100) + '%');
    const hint = el('barHint');
    hint.classList.toggle('is-ready', jumlah === 3);
    hint.textContent = jumlah === 3
        ? 'Semua bagian lengkap. Periksa kembali, lalu simpan.'
        : 'Berikutnya: ' + nama[pertama] + '.';
}

/* ===== Init ===== */
document.addEventListener('DOMContentLoaded', function () {
    renderKelas();
    updateNamaHari();

    const form = el('formPerencanaan');

    selKelas.addEventListener('change', filterSiswa);
    cari.addEventListener('input', function () {
        /* Mengetik ulang berarti pilihan sebelumnya tidak berlaku lagi */
        el('siswaId').value = '';
        el('siswaTerpilih').classList.add('hidden');
        cari.classList.remove('shake');
        filterSiswa();
        refreshProgress();
    });
    cari.addEventListener('focus', function () { if (cari.value || selKelas.value) filterSiswa(); });

    cari.addEventListener('keydown', function (e) {
        const items = Array.from(hasil.querySelectorAll('.opt'));
        const terbuka = !hasil.classList.contains('hidden');
        if (e.key === 'Escape') { bukaHasil(false); return; }
        if (e.key === 'ArrowDown' && !terbuka) { e.preventDefault(); filterSiswa(); return; }
        if (!terbuka || !items.length) return;
        let i = items.findIndex((x) => x.classList.contains('is-on'));
        if (e.key === 'ArrowDown') { e.preventDefault(); tandai((i + 1) % items.length); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); tandai((i - 1 + items.length) % items.length); }
        else if (e.key === 'Enter' && i >= 0) { e.preventDefault(); pilihSiswa(items[i]); }
    });
    hasil.addEventListener('click', function (e) {
        const opt = e.target.closest('.opt');
        if (opt) pilihSiswa(opt);
    });
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.combo') && e.target !== selKelas) bukaHasil(false);
    });

    const sel = el('jenisLayananSelect');
    sel.addEventListener('change', function () { toggleJenisLain(sel); });
    toggleJenisLain(sel);

    const tgl = el('tanggalPerencanaan');
    tgl.addEventListener('change', updateNamaHari);
    tgl.addEventListener('input', updateNamaHari);

    ['input', 'change', 'focusin', 'focusout'].forEach((ev) => form.addEventListener(ev, refreshProgress));
    refreshProgress();

    /* Klik pada pelacak: menggulir ke seksi dan memfokuskan isian pertamanya */
    document.querySelectorAll('#track .track-item').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const sec = el(btn.dataset.target);
            if (!sec) return;
            sec.scrollIntoView({ behavior: REDUCE ? 'auto' : 'smooth', block: 'start' });
            const first = sec.querySelector('input:not([type=hidden]):not([readonly]), select');
            if (first) first.focus({ preventScroll: true });
        });
    });

    form.addEventListener('submit', function (e) {
        if (!el('siswaId').value) {
            e.preventDefault();
            el('siswaError').classList.remove('hidden');
            cari.classList.remove('shake'); void cari.offsetWidth; cari.classList.add('shake');
            cari.focus();
            cari.scrollIntoView({ behavior: REDUCE ? 'auto' : 'smooth', block: 'center' });
        }
    });

    /* Tombol Update berdenyut saat status diubah tetapi belum disimpan */
    document.querySelectorAll('.status-form').forEach(function (sf) {
        const s = sf.querySelector('select');
        const b = sf.querySelector('button');
        if (!s || !b) return;
        const awal = s.value;
        s.addEventListener('change', function () { b.classList.toggle('is-dirty', s.value !== awal); });
    });
});
})();
</script>
<script>
/* Pencarian + saringan status pada riwayat */
(() => {
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('cariPlan');
        const clearButton = document.getElementById('clearPlan');
        const clearEmptyButton = document.getElementById('clearPlanEmpty');
        const countBadge = document.getElementById('planCount');
        const noResult = document.getElementById('planNoResult');
        const searchTerm = document.getElementById('planSearchTerm');
        const chips = Array.from(document.querySelectorAll('#planFilters .fchip'));
        if (!input || !countBadge) return;

        const rows = Array.from(document.querySelectorAll('.pln .plan-row'));
        const total = Number(countBadge.dataset.total || rows.length);
        let status = 'all';
        let debounceTimer;

        chips.forEach((chip) => {
            const f = chip.dataset.filter;
            chip.querySelector('b').textContent = f === 'all' ? rows.length : rows.filter((r) => r.dataset.status === f).length;
        });

        function terapkan() {
            const query = input.value.trim().toLocaleLowerCase('id');
            const terms = query ? query.split(/\s+/).filter(Boolean) : [];
            let visible = 0;

            rows.forEach((row) => {
                const text = (row.dataset.search || '').toLocaleLowerCase('id');
                const cocok = terms.every((t) => text.includes(t)) && (status === 'all' || row.dataset.status === status);
                row.hidden = !cocok;
                if (cocok) visible++;
            });

            const aktif = !!query || status !== 'all';
            clearButton.hidden = !query;
            countBadge.textContent = aktif ? visible + ' dari ' + total + ' rencana' : total + ' rencana';
            noResult.hidden = !aktif || visible > 0 || rows.length === 0;
            if (searchTerm) {
                const labelStatus = (chips.find((c) => c.dataset.filter === status) || {}).dataset;
                searchTerm.textContent = query ? '“' + input.value.trim() + '”' : '“' + (labelStatus ? labelStatus.label : status) + '”';
            }
        }

        function aturUlang() {
            window.clearTimeout(debounceTimer);
            input.value = '';
            status = 'all';
            chips.forEach((c) => c.setAttribute('aria-pressed', c.dataset.filter === 'all' ? 'true' : 'false'));
            terapkan();
            input.focus();
        }

        input.addEventListener('input', () => { window.clearTimeout(debounceTimer); debounceTimer = window.setTimeout(terapkan, 150); });
        input.addEventListener('keydown', (e) => { if (e.key === 'Escape' && input.value) { e.preventDefault(); input.value = ''; terapkan(); } });
        chips.forEach((chip) => chip.addEventListener('click', () => {
            status = chip.dataset.filter;
            chips.forEach((c) => c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'));
            terapkan();
        }));
        clearButton.addEventListener('click', () => { input.value = ''; terapkan(); input.focus(); });
        clearEmptyButton?.addEventListener('click', aturUlang);
    });
})();
</script>
@endsection