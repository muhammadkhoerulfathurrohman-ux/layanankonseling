@extends('layouts.guru')
@section('title', 'Rekap Layanan BK')
@section('page-title', 'Rekap Layanan BK')

@php
    // Ringkasan untuk kartu statistik (dihitung dari data yang sudah dikirim controller)
    $nLayanan  = $rekap->count();
    $nSiswa    = $rekap->pluck('nis')->unique()->count();
    $nSelesai  = $rekap->where('status', 'selesai')->count();
    $nJurnal   = $barisView->filter(fn ($b) => !empty($b->jenis_layanan_jurnal))->count();

    $kelasStatus = ['terjadwal' => 'st-plan', 'selesai' => 'st-done', 'ditunda' => 'st-wait', 'dibatalkan' => 'st-stop'];
    $tgl = fn ($v) => $v ? \Carbon\Carbon::parse($v)->locale('id')->translatedFormat('d M Y') : '-';
    $ini = fn ($nama) => mb_strtoupper(collect(preg_split('/\s+/', trim((string) $nama)))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
    $adaFilter = !empty($filter['kelas_id']) || !empty($filter['dari']) || !empty($filter['sampai']);

    // Data grafik (dihitung dari $rekap, tanpa library tambahan)
    $warnaStatus = ['terjadwal' => '#6A8584', 'selesai' => '#16827D', 'ditunda' => '#D99A2B', 'dibatalkan' => '#D92D20'];
    $hitungStatus = collect($warnaStatus)->map(fn ($w, $st) => $rekap->where('status', $st)->count());
    $ringStops = []; $acc = 0;
    foreach ($warnaStatus as $st => $w) {
        $part = $nLayanan ? ($hitungStatus[$st] / $nLayanan * 100) : 0;
        if ($part > 0) { $ringStops[] = $w . ' ' . round($acc, 2) . '% ' . round($acc + $part, 2) . '%'; $acc += $part; }
    }
    $ring = $ringStops ? 'conic-gradient(' . implode(', ', $ringStops) . ')' : 'conic-gradient(#E3ECEA 0 100%)';
    $perKategori = $rekap->groupBy('jenis_layanan')->map->count()->sortDesc()->take(6);
    $maxKat = max(1, (int) ($perKategori->max() ?? 1));
    $perHari = $rekap->groupBy(fn ($r) => \Carbon\Carbon::parse($r->tanggal)->format('Y-m-d'))->map->count()->sortKeys()->take(-10);
    $maxHari = max(1, (int) ($perHari->max() ?? 1));
    $persenSelesai = $nLayanan ? round($nSelesai / $nLayanan * 100) : 0;
    $namaKelasFilter = optional($kelas->firstWhere('id', $filter['kelas_id'] ?? null))->nama ?? 'Semua kelas binaan';
    $fmtFilter = fn ($v) => $v ? \Carbon\Carbon::parse($v)->locale('id')->translatedFormat('d M Y') : null;
@endphp

@section('content')
<style>
    .lpr {
        --teal-950: #052F2D; --teal-900: #0A4744; --teal-800: #0F5C59; --teal-700: #16827D;
        --teal-200: #B3D9D4; --teal-100: #D8ECE9; --teal-50: #EEF7F6;
        --gold: #E8BF52; --gold-soft: #F3D775; --gold-ink: #7A4E08; --gold-bg: #FBEFD5;
        --ink: #0B2624; --ink-2: #364F4E; --muted: #5C7776; --faint: #8AA3A2;
        --line: #DCE7E5; --line-2: #C7D8D6; --danger: #B42318;
        --ease: cubic-bezier(.22, 1, .36, 1);
        --pad: 2rem;
        display: grid; gap: 1.5rem; color: var(--ink); font-feature-settings: 'tnum' 1;
    }
    @media (max-width: 640px) { .lpr { --pad: 1.25rem; } }
    .lpr *, .lpr *::before, .lpr *::after { box-sizing: border-box; }
    .lpr h1, .lpr h2, .lpr p { margin: 0; }

    .lpr .st-plan { --c: #6A8584; --cbg: #EEF3F3; --cink: #364F4E; --cring: rgba(106,133,132,.22); }
    .lpr .st-done { --c: #16827D; --cbg: #DFF2EF; --cink: #0F6B66; --cring: rgba(22,130,125,.22); }
    .lpr .st-wait { --c: #D99A2B; --cbg: #FBEFD5; --cink: #94600D; --cring: rgba(217,154,43,.26); }
    .lpr .st-stop { --c: #D92D20; --cbg: #FDECEC; --cink: #B42318; --cring: rgba(217,45,32,.20); }

    @keyframes lpr-rise { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    .lpr [data-reveal] { animation: lpr-rise .6s var(--ease) backwards; animation-delay: calc(var(--i, 0) * 90ms); }
    @media (prefers-reduced-motion: reduce) { .lpr *, .lpr *::before, .lpr *::after { animation: none !important; transition-duration: .01ms !important; } }

    /* Hero halaman */
    .lpr .page-hero { position: relative; isolation: isolate; color: #fff; border-radius: 24px; overflow: clip; padding: 2rem var(--pad) 5.5rem; box-shadow: 0 20px 48px -28px rgba(15,92,89,.45); }
    .lpr .page-hero::before { content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none;
        background: linear-gradient(90deg, transparent, rgba(232,191,82,.6), transparent) top / 100% 1px no-repeat, radial-gradient(60% 120% at 100% 0%, rgba(232,191,82,.20), transparent 60%), radial-gradient(50% 100% at 0% 100%, rgba(22,130,125,.45), transparent 65%), linear-gradient(135deg, #052F2D 0%, #0A4744 55%, #0F5C59 100%); }
    .lpr .page-hero::after { content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none; opacity: .07;
        background-image: linear-gradient(rgba(255,255,255,.8) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.8) 1px, transparent 1px); background-size: 48px 48px;
        -webkit-mask-image: linear-gradient(100deg, transparent 25%, #000 100%); mask-image: linear-gradient(100deg, transparent 25%, #000 100%); }
    .lpr .page-hero-in { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; }
    .lpr .page-hero h1 { margin-bottom: .5rem; font-size: clamp(1.6rem, 2.8vw, 2.25rem); font-weight: 800; line-height: 1.15; letter-spacing: -.02em; color: #fff; }
    .lpr .page-hero p { max-width: 62ch; font-size: .9375rem; line-height: 1.55; color: rgba(216,236,233,.92); }

    /* Statistik */
    .lpr .stats { position: relative; z-index: 1; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; margin-top: -4.25rem; padding: 0 var(--pad); }
    .lpr .stat { display: flex; align-items: center; gap: 1rem; padding: 1.15rem 1.25rem; background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 1px 2px rgba(15,92,89,.05), 0 18px 36px -24px rgba(15,92,89,.35); }
    .lpr .stat.s-all { --c: #0F5C59; --cbg: #D8ECE9; }
    .lpr .stat-ic { flex: none; display: grid; place-items: center; width: 3rem; height: 3rem; border-radius: 14px; color: var(--c); background: var(--cbg); }
    .lpr .stat-ic svg { width: 1.35rem; height: 1.35rem; }
    .lpr .stat strong { display: block; font-size: 1.75rem; font-weight: 800; line-height: 1; }
    .lpr .stat div > span { display: block; margin-top: .3rem; font-size: .8125rem; color: var(--muted); }
    @media (max-width: 900px) { .lpr .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

    /* Kartu */
    .lpr .card { background: #fff; border: 1px solid var(--line); border-radius: 24px; overflow: clip; box-shadow: 0 1px 2px rgba(15,92,89,.05), 0 20px 48px -28px rgba(15,92,89,.30); }
    .lpr .card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.5rem var(--pad) 1.25rem; border-bottom: 1px solid var(--line); }
    .lpr .card-head h2 { font-size: 1.1875rem; font-weight: 800; letter-spacing: -.01em; }
    .lpr .card-head p { margin-top: .25rem; font-size: .875rem; color: var(--muted); }
    .lpr .count { flex: none; padding: .35rem .9rem; border-radius: 999px; font-size: .8125rem; font-weight: 700; color: var(--teal-800); background: var(--teal-50); border: 1px solid var(--teal-200); }

    /* Filter */
    .lpr .fgrid { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 1.25rem; padding: 1.5rem var(--pad); }
    .lpr .fcol { grid-column: 1 / -1; min-width: 0; }
    @media (min-width: 768px)  { .lpr .span-m6 { grid-column: span 6; } }
    @media (min-width: 1024px) { .lpr .span-l3 { grid-column: span 3; } }
    .lpr .lbl { display: block; margin-bottom: .5rem; font-size: .8125rem; font-weight: 700; color: var(--ink-2); }
    .lpr .ctl { display: block; width: 100%; min-height: 3.25rem; padding: .8rem 1rem; font: inherit; font-size: .9375rem; color: var(--ink); background-color: #fff; border: 1.5px solid var(--line-2); border-radius: 14px; outline: none; transition: border-color .2s ease, box-shadow .2s ease; }
    .lpr .ctl:hover:not(:focus) { border-color: var(--teal-200); }
    .lpr .ctl:focus { border-color: var(--teal-700); box-shadow: 0 0 0 4px rgba(22,130,125,.14); }
    .lpr select.ctl { appearance: none; -webkit-appearance: none; padding-right: 2.75rem; cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2356706E' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right .9rem center; background-size: 1.15rem; }
    .lpr .fbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem 1.5rem; padding: 1rem var(--pad); background: #F7FAF9; border-top: 1px solid var(--line); }
    .lpr .fbar span { font-size: .875rem; color: var(--muted); }
    .lpr .fbar-btns { display: flex; flex-wrap: wrap; gap: .75rem; margin-left: auto; }

    .lpr .btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; min-height: 2.9rem; padding: .65rem 1.3rem; border-radius: 12px; cursor: pointer; text-decoration: none; font: inherit; font-size: .875rem; font-weight: 700; color: var(--ink-2); background: #fff; border: 1.5px solid var(--line-2); transition: background-color .2s ease, border-color .2s ease, color .2s ease, filter .2s ease; }
    .lpr .btn:hover { color: var(--teal-800); background: var(--teal-50); border-color: var(--teal-700); }
    .lpr .btn:focus-visible { outline: 2px solid var(--teal-700); outline-offset: 2px; }
    .lpr .btn svg { flex: none; width: 1rem; height: 1rem; }
    .lpr .btn-primary { min-width: 12rem; color: #fff; border-color: transparent; background: linear-gradient(135deg, #16827D, #0F5C59); box-shadow: 0 12px 24px -14px rgba(15,92,89,.85); }
    .lpr .btn-primary:hover { color: #fff; border-color: transparent; background: linear-gradient(135deg, #16827D, #0F5C59); filter: brightness(1.08); }
    .lpr .btn-primary svg { color: var(--gold-soft); }
    .lpr .btn-onhero { color: #fff; background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.3); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
    .lpr .btn-onhero:hover { color: #fff; background: rgba(255,255,255,.2); border-color: rgba(255,255,255,.5); }
    .lpr .btn-onhero:focus-visible { outline-color: #fff; }

    /* Pesan */
    .lpr .alert { display: flex; align-items: flex-start; gap: .75rem; padding: 1rem 1.25rem; border-radius: 16px; font-size: .9375rem; font-weight: 600; border: 1px solid; }
    .lpr .alert-warn { color: var(--gold-ink); background: var(--gold-bg); border-color: #EBD3A0; }
    .lpr .alert-err { color: var(--danger); background: #FDECEC; border-color: #F2C4C0; }

    /* Tabel */
    .lpr .tbl-wrap { overflow-x: auto; }
    .lpr table { width: 100%; min-width: 46rem; border-collapse: collapse; }
    .lpr thead th { padding: .8rem 1rem; text-align: left; font-size: .6875rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); background: #F7FAF9; border-bottom: 1px solid var(--line); white-space: nowrap; }
    .lpr thead th:first-child, .lpr tbody td:first-child { padding-left: var(--pad); }
    .lpr thead th:last-child, .lpr tbody td:last-child { padding-right: var(--pad); }
    .lpr tbody td { padding: 1rem; font-size: .875rem; color: var(--ink-2); border-top: 1px solid var(--line); vertical-align: middle; }
    .lpr tbody tr:first-child td { border-top: 0; }
    .lpr tbody tr:hover td { background: var(--teal-50); }
    .lpr .who { display: flex; align-items: center; gap: .85rem; min-width: 0; }
    .lpr .av { flex: none; display: grid; place-items: center; width: 2.5rem; height: 2.5rem; border-radius: 50%; font-size: .8125rem; font-weight: 800; color: var(--teal-800); background: var(--teal-100); }
    .lpr .who b { display: block; font-size: .9375rem; font-weight: 800; color: var(--ink); }
    .lpr .who small { display: block; margin-top: .1rem; font-size: .75rem; color: var(--muted); }
    .lpr .date { font-weight: 700; color: var(--ink); white-space: nowrap; }
    .lpr .muted { color: var(--faint); }
    .lpr .pill { display: inline-flex; align-items: center; gap: .45rem; padding: .32rem .85rem; font-size: .75rem; font-weight: 700; color: var(--cink); background: var(--cbg); border: 1px solid var(--cring); border-radius: 999px; white-space: nowrap; }
    .lpr .pill::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--c); }
    .lpr .tag { display: inline-flex; align-items: center; padding: .25rem .65rem; font-size: .75rem; font-weight: 700; border-radius: 8px; white-space: nowrap; }
    .lpr .tag-jur { color: var(--teal-800); background: var(--teal-100); }
    .lpr .tag-nojur { color: var(--gold-ink); background: var(--gold-bg); }
    .lpr .num { display: inline-grid; place-items: center; min-width: 2.1rem; height: 2.1rem; padding: 0 .55rem; border-radius: 10px; font-weight: 800; color: var(--teal-800); background: var(--teal-50); border: 1px solid var(--teal-200); }
    .lpr .empty { padding: 3.5rem var(--pad); text-align: center; }
    .lpr .empty-icon { display: grid; place-items: center; width: 3.5rem; height: 3.5rem; margin: 0 auto 1rem; border-radius: 50%; color: var(--teal-800); background: var(--teal-100); }
    .lpr .empty strong { display: block; font-size: 1rem; font-weight: 700; color: var(--ink-2); }
    .lpr .empty p { margin-top: .3rem; font-size: .875rem; color: var(--muted); }

    /* ===== Visualisasi data ===== */
    .lpr .charts { display: grid; gap: 1.5rem; grid-template-columns: 1fr; }
    @media (min-width: 1100px) { .lpr .charts { grid-template-columns: 1fr 1.15fr 1.15fr; } }
    .lpr .chart-body { padding: 1.5rem var(--pad) 1.75rem; }
    .lpr .donut-row { display: flex; flex-wrap: wrap; align-items: center; gap: 1.5rem; }
    .lpr .donut { position: relative; flex: none; width: 10.5rem; height: 10.5rem; border-radius: 50%; background: var(--ring); }
    .lpr .donut::after { content: ''; position: absolute; inset: 1.35rem; border-radius: 50%; background: #fff; box-shadow: inset 0 0 0 1px var(--line); }
    .lpr .donut-in { position: absolute; inset: 0; z-index: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; }
    .lpr .donut-in strong { font-size: 1.9rem; font-weight: 800; line-height: 1; }
    .lpr .donut-in span { margin-top: .3rem; font-size: .75rem; font-weight: 700; color: var(--muted); }
    .lpr .legend { list-style: none; margin: 0; padding: 0; display: grid; gap: .65rem; flex: 1 1 8rem; }
    .lpr .legend li { display: flex; align-items: center; gap: .6rem; font-size: .875rem; color: var(--ink-2); }
    .lpr .legend i { flex: none; width: .7rem; height: .7rem; border-radius: 50%; }
    .lpr .legend b { margin-left: auto; font-weight: 800; color: var(--ink); }
    .lpr .bars { list-style: none; margin: 0; padding: 0; display: grid; gap: 1rem; }
    .lpr .bars li { display: grid; gap: .4rem; }
    .lpr .bars .bl { display: flex; justify-content: space-between; gap: 1rem; font-size: .8125rem; font-weight: 700; color: var(--ink-2); }
    .lpr .bars .bl b { color: var(--ink); font-weight: 800; }
    .lpr .track { height: .6rem; border-radius: 99px; background: #E9F0EE; overflow: hidden; }
    .lpr .track i { display: block; height: 100%; width: var(--w); border-radius: 99px; background: linear-gradient(90deg, #16827D, #0F5C59); transform-origin: left; animation: lpr-grow .9s var(--ease) backwards; }
    @keyframes lpr-grow { from { transform: scaleX(0); } }
    .lpr .trend { display: flex; align-items: flex-end; gap: .6rem; height: 11rem; padding-top: 1rem; }
    .lpr .trend-col { flex: 1; min-width: 0; height: 100%; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; gap: .45rem; }
    .lpr .trend-col b { font-size: .75rem; font-weight: 800; color: var(--ink); }
    .lpr .trend-col .tb { width: 100%; max-width: 2.4rem; height: var(--h); min-height: 6px; border-radius: 8px 8px 3px 3px; background: linear-gradient(180deg, #E8BF52, #D99A2B); transform-origin: bottom; animation: lpr-up .9s var(--ease) backwards; }
    .lpr .trend-col small { font-size: .6875rem; color: var(--muted); white-space: nowrap; }
    @keyframes lpr-up { from { transform: scaleY(0); } }
    .lpr .nodata { padding: 2rem 0; text-align: center; font-size: .875rem; color: var(--muted); }

    /* ===== Toolbar tabel ===== */
    .lpr .toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: .85rem 1rem; padding: 1rem var(--pad); border-bottom: 1px solid var(--line); }
    .lpr .search { position: relative; flex: 1 1 16rem; max-width: 24rem; }
    .lpr .search svg { position: absolute; left: .95rem; top: 50%; width: 1.05rem; height: 1.05rem; transform: translateY(-50%); color: var(--faint); pointer-events: none; }
    .lpr .search input { width: 100%; min-height: 2.75rem; padding: .6rem 1rem .6rem 2.6rem; font: inherit; font-size: .875rem; color: var(--ink); background: #fff; border: 1.5px solid var(--line-2); border-radius: 12px; outline: none; transition: border-color .2s ease, box-shadow .2s ease; }
    .lpr .search input:focus { border-color: var(--teal-700); box-shadow: 0 0 0 4px rgba(22,130,125,.14); }
    .lpr .chips { display: flex; flex-wrap: wrap; gap: .5rem; }
    .lpr .chip { display: inline-flex; align-items: center; gap: .45rem; padding: .45rem .9rem; font: inherit; font-size: .8125rem; font-weight: 700; color: var(--ink-2); cursor: pointer; background: #fff; border: 1px solid var(--line-2); border-radius: 999px; transition: background-color .2s ease, color .2s ease, border-color .2s ease; }
    .lpr .chip:hover { background: var(--teal-50); border-color: var(--teal-200); }
    .lpr .chip:focus-visible { outline: 2px solid var(--teal-700); outline-offset: 2px; }
    .lpr .chip[aria-pressed="true"] { color: #fff; background: var(--teal-800); border-color: transparent; }
    .lpr .toolbar .btn { margin-left: auto; min-height: 2.75rem; }
    .lpr .rk[hidden] { display: none; }
    .lpr .kpi-note { display: flex; align-items: center; gap: .5rem; margin-top: .9rem; font-size: .8125rem; color: var(--muted); }
    .lpr .kpi-note b { color: var(--teal-800); font-weight: 800; }
    /* ===== Header terang + ringkasan bersekat ===== */
    .lpr .ph { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1.25rem 2rem; padding-top: .5rem; }
    .lpr .ph-date { font-size: .9375rem; color: var(--muted); }
    .lpr .ph h1 { margin: .4rem 0 .6rem; font-size: clamp(1.9rem, 3.4vw, 2.9rem); font-weight: 800; letter-spacing: -.025em; line-height: 1.08; }
    .lpr .ph p { max-width: 58ch; font-size: 1rem; line-height: 1.6; color: var(--muted); }
    .lpr .ph-chips { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 1.1rem; }
    .lpr .ph-chip { padding: .5rem 1rem; font-size: .875rem; color: var(--muted); background: #fff; border: 1px solid var(--line); border-radius: 999px; }
    .lpr .ph-chip b { color: var(--ink); font-weight: 800; }
    .lpr .ph-act { display: flex; flex-wrap: wrap; gap: .75rem; }
    .lpr .btn-lg { min-height: 3.1rem; padding: .7rem 1.4rem; font-size: .9375rem; }
    .lpr .btn-dark { color: #fff; background: var(--teal-800); border-color: transparent; box-shadow: 0 12px 24px -14px rgba(15,92,89,.85); }
    .lpr .btn-dark:hover { color: #fff; background: var(--teal-700); border-color: transparent; }
    .lpr .kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); background: #fff; border: 1px solid var(--line); border-radius: 20px; overflow: clip; box-shadow: 0 1px 2px rgba(15,92,89,.05), 0 20px 48px -28px rgba(15,92,89,.30); }
    .lpr .kpi { padding: 1.4rem 1.6rem; border-left: 1px solid var(--line); }
    .lpr .kpi:first-child { border-left: 0; }
    .lpr .kpi-l { display: flex; align-items: center; gap: .5rem; font-size: .9375rem; color: var(--muted); }
    .lpr .kpi-l i { width: .55rem; height: .55rem; border-radius: 50%; background: var(--c); }
    .lpr .kpi strong { display: block; margin: .55rem 0 .4rem; font-size: 2.4rem; font-weight: 800; line-height: 1; }
    .lpr .kpi strong span { font-size: 1.2rem; }
    .lpr .kpi small { font-size: .875rem; color: var(--muted); }
    .lpr .pbar { height: .5rem; margin-top: .85rem; border-radius: 99px; background: #E9F0EE; overflow: hidden; }
    .lpr .pbar i { display: block; height: 100%; width: var(--w); border-radius: 99px; background: linear-gradient(90deg, #16827D, #0F5C59); animation: lpr-grow .9s var(--ease) backwards; transform-origin: left; }
    .lpr .card-head h2 { font-size: 1.375rem; }
    @media (max-width: 900px) { .lpr .kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } .lpr .kpi:nth-child(odd) { border-left: 0; } .lpr .kpi:nth-child(n+3) { border-top: 1px solid var(--line); } }
</style>
@include('guru.partials.page-head-styles')

<div class="lpr" id="lpr">

    <!-- ==================== HEADER HALAMAN ==================== -->
    <header class="g-head" data-reveal style="--i: 0;">
        <div class="g-head-main">
            <span class="g-eyebrow"><i></i> Layanan BK &middot; Laporan <span class="g-eyebrow-sep">&bull;</span> <time>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</time></span>
            <h1 class="g-head-title">Rekap layanan BK</h1>
            <p class="g-head-desc">Pantau dan ekspor rekap layanan siswa binaan berdasarkan kelas binaan serta rentang tanggal.</p>
            <div class="g-chips" aria-label="Filter yang sedang aktif">
                <span class="g-chip">Kelas: <b>{{ $namaKelasFilter }}</b></span>
                <span class="g-chip">Dari: <b>{{ $fmtFilter($filter['dari'] ?? null) ?? 'Awal' }}</b></span>
                <span class="g-chip">Sampai: <b>{{ $fmtFilter($filter['sampai'] ?? null) ?? 'Hari ini' }}</b></span>
            </div>
        </div>
        <div class="g-head-acts">
            <a href="{{ route('guru.dashboard') }}" class="g-hbtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                Kembali ke Dashboard
            </a>
            <button type="button" class="g-hbtn g-hbtn--primary" id="unduhCsv">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                Unduh CSV
            </button>
        </div>
    </header>

    @if (session('error'))
        <div class="alert alert-warn" role="alert">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-err" role="alert">{{ $errors->first() }}</div>
    @endif

    <!-- ==================== FILTER ==================== -->
    <section class="card" data-reveal style="--i: 2;" aria-labelledby="hFilter">
        <div class="card-head">
            <div>
                <h2 id="hFilter">Filter laporan</h2>
                <p>Pilih kelas binaan dan rentang tanggal, lalu tampilkan laporan.</p>
            </div>
        </div>
        <form method="GET" action="{{ route('guru.laporan-layanan') }}">
            <div class="fgrid">
                <div class="fcol span-m6 span-l3">
                    <label for="kelas_id" class="lbl">Kelas binaan</label>
                    <select id="kelas_id" name="kelas_id" class="ctl">
                        <option value="">Semua kelas binaan</option>
                        @foreach ($kelas as $item)
                            <option value="{{ $item->id }}" @selected(($filter['kelas_id'] ?? '') == $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="fcol span-m6 span-l3">
                    <label for="dari" class="lbl">Dari tanggal</label>
                    <input id="dari" name="dari" type="date" class="ctl" value="{{ $filter['dari'] ?? '' }}">
                </div>
                <div class="fcol span-m6 span-l3">
                    <label for="sampai" class="lbl">Sampai tanggal</label>
                    <input id="sampai" name="sampai" type="date" class="ctl" value="{{ $filter['sampai'] ?? '' }}">
                </div>
                <div class="fcol span-m6 span-l3" style="display:flex; align-items:flex-end;">
                    <button class="btn btn-primary" type="submit" style="width:100%;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-4-4"/></svg>
                        Tampilkan laporan
                    </button>
                </div>
            </div>
            @if ($adaFilter)
                <div class="fbar">
                    <span>Filter aktif. Hasil di bawah sudah dipersempit.</span>
                    <div class="fbar-btns"><a class="btn" href="{{ route('guru.laporan-layanan') }}">Atur ulang filter</a></div>
                </div>
            @endif
        </form>
    </section>

    <!-- ==================== RINGKASAN ==================== -->
    <div class="kpis" data-reveal style="--i: 2;">
        <div class="kpi"><div class="kpi-l">Total layanan</div><strong>{{ $nLayanan }}</strong><small>Sesuai filter aktif</small></div>
        <div class="kpi st-plan"><div class="kpi-l"><i></i>Siswa terlayani</div><strong>{{ $nSiswa }}</strong><small>Siswa berbeda pada rekap</small></div>
        <div class="kpi st-done"><div class="kpi-l"><i></i>Selesai</div><strong>{{ $nSelesai }}</strong><small>{{ $nJurnal }} jurnal sudah terisi</small></div>
        <div class="kpi"><div class="kpi-l">Tingkat selesai</div><strong>{{ $persenSelesai }}<span>%</span></strong><div class="pbar"><i style="--w: {{ $persenSelesai }}%;"></i></div></div>
    </div>

    <!-- ==================== VISUALISASI ==================== -->
    <div class="charts" data-reveal style="--i: 3;">
        <section class="card" aria-labelledby="hDonut">
            <div class="card-head"><div><h2 id="hDonut">Komposisi status</h2><p>Persentase layanan menurut statusnya.</p></div></div>
            <div class="chart-body">
                @if($nLayanan)
                <div class="donut-row">
                    <div class="donut" style="--ring: {{ $ring }};" role="img" aria-label="Diagram status layanan: {{ $persenSelesai }} persen selesai">
                        <div class="donut-in"><strong>{{ $persenSelesai }}%</strong><span>selesai</span></div>
                    </div>
                    <ul class="legend">
                        @foreach($warnaStatus as $st => $w)
                            <li><i style="background: {{ $w }};"></i>{{ ucfirst($st) }}<b>{{ $hitungStatus[$st] }}</b></li>
                        @endforeach
                    </ul>
                </div>
                @else
                    <p class="nodata">Belum ada data untuk ditampilkan.</p>
                @endif
            </div>
        </section>

        <section class="card" aria-labelledby="hKat">
            <div class="card-head"><div><h2 id="hKat">Layanan terbanyak</h2><p>Jenis layanan yang paling sering diberikan.</p></div></div>
            <div class="chart-body">
                @if($perKategori->isNotEmpty())
                <ul class="bars">
                    @foreach($perKategori as $nama => $jml)
                        <li>
                            <div class="bl"><span>{{ $nama }}</span><b>{{ $jml }}</b></div>
                            <div class="track"><i style="--w: {{ round($jml / $maxKat * 100) }}%;"></i></div>
                        </li>
                    @endforeach
                </ul>
                @else
                    <p class="nodata">Belum ada data untuk ditampilkan.</p>
                @endif
            </div>
        </section>

        <section class="card" aria-labelledby="hTren">
            <div class="card-head"><div><h2 id="hTren">Tren per tanggal</h2><p>Jumlah layanan pada 10 tanggal terakhir.</p></div></div>
            <div class="chart-body">
                @if($perHari->isNotEmpty())
                <div class="trend" role="img" aria-label="Grafik batang jumlah layanan per tanggal">
                    @foreach($perHari as $tg => $jml)
                        <div class="trend-col"><b>{{ $jml }}</b><span class="tb" style="--h: {{ round($jml / $maxHari * 100) }}%;"></span><small>{{ \Carbon\Carbon::parse($tg)->format('d/m') }}</small></div>
                    @endforeach
                </div>
                @else
                    <p class="nodata">Belum ada data untuk ditampilkan.</p>
                @endif
            </div>
        </section>
    </div>

    <!-- ==================== REKAP STORED PROCEDURE ==================== -->
    <section class="card" data-reveal style="--i: 3;" aria-labelledby="hRekap">
        <div class="card-head">
            <div>
                <h2 id="hRekap">Rekap stored procedure</h2>
                <p>Daftar layanan per siswa, lengkap dengan guru BK dan status.</p>
            </div>
            <span class="count" id="rkCount" aria-live="polite" data-total="{{ $rekap->count() }}">{{ $rekap->count() }} data</span>
        </div>
        <div class="toolbar">
            <label class="search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-4-4"/></svg>
                <input id="cariRekap" type="search" placeholder="Cari siswa, NIS, kelas, atau layanan" aria-label="Cari rekap layanan" autocomplete="off">
            </label>
            <div class="chips" id="chipStatus" role="group" aria-label="Saring berdasarkan status">
                <button type="button" class="chip" data-f="all" aria-pressed="true">Semua</button>
                <button type="button" class="chip" data-f="terjadwal" aria-pressed="false">Terjadwal</button>
                <button type="button" class="chip" data-f="selesai" aria-pressed="false">Selesai</button>
                <button type="button" class="chip" data-f="ditunda" aria-pressed="false">Ditunda</button>
                <button type="button" class="chip" data-f="dibatalkan" aria-pressed="false">Dibatalkan</button>
            </div>
        </div>
        <div class="tbl-wrap">
            <table id="tabelRekap">
                <thead>
                    <tr><th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>Guru BK</th><th>Layanan</th><th>Status</th></tr>
                </thead>
                <tbody>
                @forelse ($rekap as $item)
                    <tr class="rk" data-status="{{ $item->status }}" data-search="{{ mb_strtolower($item->nama_siswa . ' ' . $item->nis . ' ' . ($item->nama_kelas ?? '') . ' ' . $item->jenis_layanan . ' ' . ($item->nama_guru_bk ?? '')) }}">
                        <td class="date">{{ $tgl($item->tanggal) }}</td>
                        <td>
                            <div class="who">
                                <span class="av" aria-hidden="true">{{ $ini($item->nama_siswa) }}</span>
                                <div><b>{{ $item->nama_siswa }}</b><small>NIS {{ $item->nis }}</small></div>
                            </div>
                        </td>
                        <td>@if($item->nama_kelas){{ $item->nama_kelas }}@else<span class="muted">Tanpa kelas</span>@endif</td>
                        <td>@if($item->nama_guru_bk){{ $item->nama_guru_bk }}@else<span class="muted">Belum ditentukan</span>@endif</td>
                        <td>{{ $item->jenis_layanan }}</td>
                        <td><span class="pill {{ $kelasStatus[$item->status] ?? 'st-plan' }}">{{ ucfirst($item->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="padding:0;">
                        <div class="empty">
                            <span class="empty-icon" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg></span>
                            <strong>Belum ada data layanan</strong>
                            <p>Belum ada data layanan untuk filter ini.</p>
                        </div>
                    </td></tr>
                @endforelse
                    <tr id="rkKosong" hidden><td colspan="6" style="padding:0;"><div class="empty"><strong>Data tidak ditemukan</strong><p>Coba kata kunci atau status lain.</p></div></td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- ==================== DATA SQL VIEW ==================== -->
    <section class="card" data-reveal style="--i: 4;" aria-labelledby="hView">
        <div class="card-head">
            <div>
                <h2 id="hView">Data SQL VIEW</h2>
                <p>Gabungan layanan, jurnal, dan jumlah layanan tiap siswa.</p>
            </div>
            <span class="count">{{ $barisView->count() }} data</span>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr><th>Siswa</th><th>Kelas</th><th>Tanggal</th><th>Jurnal</th><th>Jumlah layanan siswa</th></tr>
                </thead>
                <tbody>
                @forelse ($barisView as $item)
                    <tr>
                        <td>
                            <div class="who">
                                <span class="av" aria-hidden="true">{{ $ini($item->nama_siswa) }}</span>
                                <div><b>{{ $item->nama_siswa }}</b></div>
                            </div>
                        </td>
                        <td>@if($item->nama_kelas){{ $item->nama_kelas }}@else<span class="muted">Tanpa kelas</span>@endif</td>
                        <td class="date">{{ $tgl($item->tanggal) }}</td>
                        <td>
                            @if($item->jenis_layanan_jurnal)
                                <span class="tag tag-jur">{{ $item->jenis_layanan_jurnal }}</span>
                            @else
                                <span class="tag tag-nojur">Belum ada jurnal</span>
                            @endif
                        </td>
                        <td><span class="num">{{ $jumlahPerSiswa[$item->siswa_id] ?? 0 }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:0;">
                        <div class="empty">
                            <span class="empty-icon" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg></span>
                            <strong>Belum ada data layanan</strong>
                            <p>Belum ada data layanan untuk filter ini.</p>
                        </div>
                    </td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
(() => {
    document.addEventListener('DOMContentLoaded', () => {
        const rows = Array.from(document.querySelectorAll('#tabelRekap .rk'));
        const input = document.getElementById('cariRekap');
        const chips = Array.from(document.querySelectorAll('#chipStatus .chip'));
        const badge = document.getElementById('rkCount');
        const kosong = document.getElementById('rkKosong');
        if (!input || !badge) return;
        const total = Number(badge.dataset.total || rows.length);
        let status = 'all', t;

        function terapkan() {
            const terms = input.value.trim().toLocaleLowerCase('id').split(/\s+/).filter(Boolean);
            let tampil = 0;
            rows.forEach((r) => {
                const ok = terms.every((k) => (r.dataset.search || '').includes(k)) && (status === 'all' || r.dataset.status === status);
                r.hidden = !ok; if (ok) tampil++;
            });
            const aktif = terms.length > 0 || status !== 'all';
            badge.textContent = aktif ? tampil + ' dari ' + total + ' data' : total + ' data';
            kosong.hidden = !(aktif && tampil === 0 && rows.length > 0);
        }
        input.addEventListener('input', () => { clearTimeout(t); t = setTimeout(terapkan, 150); });
        chips.forEach((c) => c.addEventListener('click', () => {
            status = c.dataset.f;
            chips.forEach((x) => x.setAttribute('aria-pressed', x === c ? 'true' : 'false'));
            terapkan();
        }));

        /* Unduh CSV: hanya baris yang sedang tampil, aman dibuka di Excel */
        document.getElementById('unduhCsv')?.addEventListener('click', () => {
            const q = (v) => '"' + String(v).replace(/\s+/g, ' ').trim().replace(/"/g, '""') + '"';
            const head = ['Tanggal', 'Siswa', 'Kelas', 'Guru BK', 'Layanan', 'Status'];
            const baris = rows.filter((r) => !r.hidden).map((r) => Array.from(r.children).map((td) => q(td.innerText)).join(','));
            const csv = '\uFEFF' + head.map(q).join(',') + '\n' + baris.join('\n');
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
            a.download = 'rekap-layanan-bk.csv';
            document.body.appendChild(a); a.click(); a.remove();
            setTimeout(() => URL.revokeObjectURL(a.href), 1000);
        });
    });
})();
</script>
@endsection