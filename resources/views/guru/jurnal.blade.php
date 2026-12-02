@php
    $riwayatPerencanaan = $riwayatPerencanaan ?? collect();
    $prefillJadwal = $prefillJadwal ?? null;
    $statusJurnal = $statusJurnal ?? request('status_jurnal', 'belum');
    $kataKunci = $kataKunci ?? request('q', '');
    $editJurnalId = old('form_context') === 'edit' ? old('edit_jurnal_id') : null;
    $bukaDrawer = $prefillJadwal || in_array(old('form_context'), ['create', 'edit'], true);
    $contextQuery = array_filter(request()->only(['status_jurnal', 'q', 'riwayat_page', 'jurnal_page']), fn ($value) => $value !== null && $value !== '');
    $termCari = mb_strtolower(trim($kataKunci));
    $jurnalPerRencana = $jurnals->keyBy('jadwal_id');
    $rencanaDirevisiIds = $jadwals->pluck('revisi_dari_id')->filter()->values();
    $jadwalCari = $jadwals->filter(function ($rencana) use ($termCari) {
        if ($termCari !== '') {
            $haystack = mb_strtolower(implode(' ', [$rencana->siswa->nama ?? '', $rencana->siswa->kelas->nama ?? '', $rencana->jenis_layanan ?? '', $rencana->jenis_layanan_ket ?? '', $rencana->tempat ?? '']));
            foreach (preg_split('/\\s+/u', $termCari, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $kata) if (!str_contains($haystack, $kata)) return false;
        }
        return true;
    });
    $jurnalMandiri = $jurnals->filter(function ($jurnal) use ($termCari, $statusJurnal) {
        if ($jurnal->jadwal_id || $statusJurnal === 'belum') return false;
        if ($termCari === '') return true;
        $haystack = mb_strtolower(implode(' ', [$jurnal->siswa->nama ?? '', $jurnal->siswa->kelas->nama ?? '', $jurnal->jenis_layanan ?? '', $jurnal->jenis_layanan_ket ?? '', $jurnal->tempat ?? '']));
        foreach (preg_split('/\\s+/u', $termCari, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $kata) if (!str_contains($haystack, $kata)) return false;
        return true;
    });
    $jadwalRingkasan = $jadwalCari->filter(fn ($rencana) => $statusJurnal === 'belum' ? (!$jurnalPerRencana->has($rencana->id) && !$rencanaDirevisiIds->contains($rencana->id)) : ($statusJurnal === 'sudah' ? $jurnalPerRencana->has($rencana->id) : true));
    $statSemua = $jadwalCari->count() + $jurnalMandiri->count();
    $statSelesai = $jadwalCari->filter(fn ($rencana) => $jurnalPerRencana->has($rencana->id))->count() + $jurnalMandiri->count();
    $statBelum = $jadwalCari->filter(fn ($rencana) => !$jurnalPerRencana->has($rencana->id) && !$rencanaDirevisiIds->contains($rencana->id))->count();
    $jumlahBelum = $statBelum;
    $jumlahSudah = $statSelesai;
    $jumlahDigantikan = $statusJurnal === 'semua' ? $jadwalCari->filter(fn ($rencana) => !$jurnalPerRencana->has($rencana->id) && !$rencana->revisi_dari_id && $rencanaDirevisiIds->contains($rencana->id))->count() : 0;
    $jumlahTerlambat = $jadwalCari->filter(fn ($rencana) => !$jurnalPerRencana->has($rencana->id) && $rencana->status !== 'dibatalkan' && $rencana->tanggal?->toDateString() < now('Asia/Jakarta')->toDateString() && !$rencanaDirevisiIds->contains($rencana->id))->count();
    $totalRencanaAktif = $statBelum + $statSelesai;
    $adaDataJurnal = $statSelesai > 0;
    $persenTerisi = $totalRencanaAktif > 0 ? (int) round($statSelesai / $totalRencanaAktif * 100) : 0;
    $sapaan = now('Asia/Jakarta')->hour < 11 ? 'Selamat pagi' : (now('Asia/Jakarta')->hour < 15 ? 'Selamat siang' : (now('Asia/Jakarta')->hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    $jumlahMenunggu = $statBelum;
    $idsTimeline = $jadwalCari->pluck('id');
    $jurnalTimeline = $jurnals->filter(fn ($j) => $idsTimeline->contains($j->jadwal_id))->merge($jurnalMandiri);
    $timelineEntries = $riwayatPerencanaan->getCollection()->map(fn ($rencana) => ['type' => 'plan', 'record' => $rencana])->merge($jurnalMandiri->map(fn ($jurnal) => ['type' => 'journal', 'record' => $jurnal]));
    $timelineEntries = $statusJurnal === 'belum' ? $timelineEntries->sortBy(fn ($entry) => $entry['record']->tanggal?->timestamp)->values() : $timelineEntries->sortByDesc(fn ($entry) => $entry['record']->tanggal?->timestamp)->values();
    $totalJurnalBulanIni = $jurnalTimeline->filter(fn ($j) => $j->tanggal?->format('Y-m') === now('Asia/Jakarta')->format('Y-m'))->count();
    $mingguIni = collect(range(6, 0))->map(fn ($hari) => ['label' => now('Asia/Jakarta')->subDays($hari)->locale('id')->translatedFormat('D'), 'value' => $jurnalTimeline->filter(fn ($j) => $j->tanggal?->toDateString() === now('Asia/Jakarta')->subDays($hari)->toDateString())->count()]);
    $nilaiBarMinggu = max(1, (int) $mingguIni->max('value'));
    $jenisRingkas = $jurnalTimeline->groupBy('jenis_layanan')->map->count()->sortDesc()->take(5);
    $agendaBerikutnya = $jadwalCari->filter(fn ($j) => $j->tanggal?->toDateString() >= now('Asia/Jakarta')->toDateString() && !$jurnalPerRencana->has($j->id) && !$rencanaDirevisiIds->contains($j->id) && $j->status === 'terjadwal')->sortBy(['tanggal', 'jam'])->first();
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&display=swap">
<style>
    .jurnal-history {
        --teal-950: #052F2D;
        --teal-900: #0F5C59;
        --teal-700: #16827D;
        --amber: #E8BF52;
        border: 1px solid var(--line, #DCE8E5);
    }
    .jurnal-history-head {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background: transparent;
    }
    .jurnal-history-head::before {
        content: '';
        position: absolute;
        inset: 0;
        z-index: -1;
        pointer-events: none;
        background:
            linear-gradient(90deg, transparent, rgba(232,191,82,.6), transparent) top / 100% 1px no-repeat,
            radial-gradient(60% 120% at 100% 0%, rgba(232,191,82,.20), transparent 60%),
            radial-gradient(50% 100% at 0% 100%, rgba(22,130,125,.45), transparent 65%),
            linear-gradient(135deg, #052F2D 0%, #0A4744 55%, #0F5C59 100%);
    }
    .jurnal-history-head::after {
        content: '';
        position: absolute;
        inset: 0;
        z-index: -1;
        pointer-events: none;
        opacity: .07;
        background-image: linear-gradient(rgba(255,255,255,.8) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.8) 1px, transparent 1px);
        background-size: 48px 48px;
        -webkit-mask-image: linear-gradient(100deg, transparent 25%, #000 100%);
        mask-image: linear-gradient(100deg, transparent 25%, #000 100%);
    }
    .history-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        border: 1px solid rgba(232,191,82,.28);
        border-radius: 999px;
        padding: .25rem .75rem;
        color: #F3D775;
        background: rgba(232,191,82,.16);
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .12em;
        line-height: 1.4;
        text-transform: uppercase;
    }
    .history-eyebrow i { width: 6px; height: 6px; flex: 0 0 6px; border-radius: 50%; background: #F3D775; }
    .jurnal-history .history-count { display: inline-flex; flex: 0 0 auto; align-items: center; border: 1px solid rgba(232,191,82,.28); border-radius: 999px; padding: .4rem .8rem; color: #F3D775; background: rgba(232,191,82,.16); font-size: .8125rem; font-weight: 800; }
    .jurnal-history .jurnal-heading-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
    }
    .jurnal-history .jurnal-history-tools {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .75rem 1rem;
        margin-top: 1.25rem;
    }
    .jurnal-history .history-search-form { flex: 0 1 24rem; width: 24rem; max-width: 100%; margin-left: auto; }
    .jurnal-records-card .history-count { align-self: flex-start; }
    .jurnal-history .history-filter.is-active {
        border-color: #fff;
        color: var(--teal-950);
        background: #fff;
    }
    @media(max-width:640px) {
        .jurnal-history .jurnal-heading-row { flex-direction: column; align-items: stretch; }
        .jurnal-history .jurnal-history-tools { align-items: stretch; flex-direction: column; }
        .jurnal-history .history-search-form { width: 100%; margin-left: 0; }
    }
    .jurnal-history .history-search {
        min-height: 44px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 12px;
        color: #fff;
        background: rgba(255,255,255,.10);
        -webkit-backdrop-filter: blur(8px);
        backdrop-filter: blur(8px);
    }
    .jurnal-history .history-search::placeholder { color: #D8ECE9; opacity: 1; }
    .jurnal-history .history-search-icon { color: #B3D9D4; }
    .jurnal-history .history-search:focus { border-color: #F3D775; box-shadow: 0 0 0 4px rgba(243,215,117,.22); outline: 2px solid #fff; outline-offset: 3px; }
    .jurnal-history .history-search-clear { color: #fff; background: rgba(255,255,255,.08); }
    .jurnal-history .history-search-clear:hover { color: var(--teal-950); background: #F3D775; }
    .jurnal-history .history-filter {
        color: #fff;
        border-color: rgba(255,255,255,.35);
        background: rgba(255,255,255,.08);
    }
    .jurnal-history .history-filter:hover { background: rgba(255,255,255,.16); }
    .jurnal-history .history-search-clear:focus-visible,
    .jurnal-history .history-filter:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 3px;
        box-shadow: 0 0 0 5px rgba(243,215,117,.28);
    }
    .jurnal-history .pln-st{display:inline-flex;align-items:center;border-radius:999px;padding:.3rem .65rem;font-size:.68rem;font-weight:800;line-height:1.1;white-space:nowrap}
    .jurnal-history .pln-st--terjadwal{background:#e6f4f1;color:#0F5C59}
    .jurnal-history .pln-st--selesai{background:#d9f0e9;color:#0F5C59}
    .jurnal-history .pln-st--ditunda{background:#fff5df;color:#8a5a00}
    .jurnal-history .pln-st--dibatalkan{background:#fff0e8;color:#8a5a00}
    .jurnal-history .pln-st--stop{background:#fff0ed;color:#a33b32}
    .jurnal-history .history-link{transition:color .18s ease,text-decoration-color .18s ease}
    .jurnal-history .history-link:hover{color:var(--teal-700);text-decoration:underline;text-decoration-color:rgba(22,130,125,.45);text-underline-offset:3px}
    .jurnal-history .history-link:focus-visible{outline:3px solid rgba(22,130,125,.28);outline-offset:3px;border-radius:4px}
    .jurnal-modal-overlay[hidden] { display: none !important; }
    .jurnal-modal-overlay {
        position: fixed; inset: 0; z-index: 1000; display: flex; align-items: center; justify-content: center; padding: 16px;
        background: rgba(3, 24, 23, .58); -webkit-backdrop-filter: blur(5px); backdrop-filter: blur(5px);
        opacity: 0; transition: opacity 220ms cubic-bezier(.2,.75,.25,1);
    }
    .jurnal-modal-overlay.is-open { opacity: 1; }
    .jurnal-modal-panel {
        --teal-950: #052F2D; --teal-900: #0F5C59; --teal-700: #16827D; --teal-50: #EEF7F6;
        position: fixed; inset: 0; z-index: 1001; margin: auto; display: flex; width: min(1040px, calc(100vw - 32px));
        height: min(92dvh, 860px); max-height: min(92dvh, 860px); flex-direction: column; overflow: hidden;
        border: 1px solid #DCE7E5; border-radius: 20px; background: #fff; box-shadow: 0 28px 90px rgba(3,24,23,.32);
        opacity: 0; visibility: hidden; pointer-events: none; transform: translateY(12px) scale(.98);
        transition: opacity 220ms cubic-bezier(.2,.75,.25,1), transform 220ms cubic-bezier(.2,.75,.25,1), visibility 220ms;
    }
    .jurnal-modal-overlay.is-open .jurnal-modal-panel { opacity: 1; visibility: visible; pointer-events: auto; transform: translateY(0) scale(1); }
    .jurnal-modal-header { position: sticky; top: 0; z-index: 3; display: flex; flex: 0 0 auto; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 1.5rem; color: #fff; }
    .jurnal-modal-header h2 { color: #fff; font-size: 1.125rem; font-weight: 800; }
    .jurnal-modal-close { display: inline-flex; width: 42px; height: 42px; flex: 0 0 42px; align-items: center; justify-content: center; border: 1px solid rgba(255,255,255,.35); border-radius: 12px; color: #fff; background: rgba(255,255,255,.08); font-size: 1.7rem; line-height: 1; }
    .jurnal-modal-close:hover { color: var(--teal-950); background: #F3D775; }
    .jurnal-modal-close:focus-visible, .jurnal-modal-footer button:focus-visible { outline: 2px solid #fff; outline-offset: 3px; box-shadow: 0 0 0 5px rgba(243,215,117,.3); }
    .jurnal-modal-body { display: grid; min-height: 0; flex: 1 1 auto; grid-template-columns: 320px minmax(0,1fr); grid-template-rows: minmax(0,1fr); overflow: hidden; }
    .jurnal-modal-summary { position: sticky; top: 0; align-self: stretch; min-height: 0; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch; scrollbar-width: thin; scrollbar-color: #8FBAB5 transparent; border-right: 1px solid #DCE7E5; background: #EEF7F6; padding: 1.5rem; }
    .jurnal-summary-card { border: 1px solid #D6ECE9; border-radius: 16px; background: #fff; padding: 1rem; }
    .jurnal-summary-avatar { display: flex; width: 48px; height: 48px; align-items: center; justify-content: center; border-radius: 50%; color: #fff; background: linear-gradient(135deg,#0F5C59,#16827D); font-weight: 800; }
    .jurnal-summary-tip { margin-top: 1rem; border: 1px solid #B3D9D4; border-radius: 14px; background: #fff; padding: .9rem; color: #0F5C59; font-size: .8125rem; font-weight: 700; line-height: 1.5; }
    .jurnal-modal-form-host { min-width: 0; min-height: 0; height: 100%; overflow: hidden; }
    .jurnal-modal-form { display: flex; height: 100%; min-height: 0; flex-direction: column; }
    .jurnal-modal-form[hidden] { display: none !important; }
    .jurnal-form-scroll { min-height: 0; flex: 1 1 auto; overflow-x: hidden; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch; scrollbar-width: thin; scrollbar-color: #8FBAB5 transparent; padding: 1.5rem 2rem; }
    .jurnal-form-scroll::-webkit-scrollbar, .jurnal-modal-body::-webkit-scrollbar, .jurnal-modal-summary::-webkit-scrollbar { width: 8px; }
    .jurnal-form-scroll::-webkit-scrollbar-thumb, .jurnal-modal-body::-webkit-scrollbar-thumb, .jurnal-modal-summary::-webkit-scrollbar-thumb { border: 2px solid transparent; border-radius: 999px; background: #8FBAB5; background-clip: padding-box; }
    .jurnal-form-section + .jurnal-form-section { margin-top: 1.5rem; border-top: 1px solid #DCE7E5; padding-top: 1.25rem; }
    .jurnal-form-section-title { display: flex; align-items: center; gap: .7rem; margin-bottom: 1rem; color: #0B2624; font-size: .95rem; font-weight: 800; }
    .jurnal-form-section-title span { display: inline-flex; width: 28px; height: 28px; flex: 0 0 28px; align-items: center; justify-content: center; border-radius: 9px; color: #0F5C59; background: #D6ECE9; font-size: .75rem; }
    .jurnal-form-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 1rem; }
    .jurnal-form-grid--time { grid-template-columns: repeat(3,minmax(0,1fr)); }
    .jurnal-form-field { display: block; min-width: 0; color: #183A38; font-size: .8125rem; font-weight: 750; }
    .jurnal-form-field input, .jurnal-form-field select, .jurnal-form-field textarea { display: block; width: 100%; margin-top: .45rem; border: 1px solid #C9D8D6; border-radius: 11px; background: #fff; padding: .7rem .8rem; color: #102F2D; font-size: .875rem; font-weight: 400; }
    .jurnal-form-field textarea { min-height: 7.5rem; resize: none; overflow-y: hidden; line-height: 1.5; }
    .jurnal-form-field :focus-visible { outline: 3px solid rgba(22,130,125,.3); outline-offset: 2px; border-color: #16827D; }
    .jurnal-form-field [aria-invalid="true"] { border-color: #B42318; }
    .jurnal-field-helper { margin-top: .35rem; color: #4A6665; font-size: .72rem; font-weight: 500; line-height: 1.45; }
    .jurnal-field-error { margin-top: .35rem; color: #A32118; font-size: .75rem; font-weight: 700; }
    .jurnal-modal-footer { position: sticky; bottom: 0; z-index: 3; display: flex; flex: 0 0 auto; align-items: center; justify-content: space-between; gap: 1rem; border-top: 1px solid #DCE7E5; background: #fff; padding: .9rem 1.5rem; box-shadow: 0 -8px 20px rgba(5,47,45,.06); }
    .jurnal-modal-footer-actions { display: flex; align-items: center; justify-content: flex-end; gap: .65rem; }
    .jurnal-footer-cancel, .jurnal-footer-save { display: inline-flex; min-height: 44px; align-items: center; justify-content: center; gap: .5rem; border-radius: 12px; padding: .7rem 1.1rem; font-size: .875rem; font-weight: 800; }
    .jurnal-footer-cancel { border: 1px solid #B8C9C7; color: #294946; background: #fff; }
    .jurnal-footer-cancel:hover { background: #F3F8F8; }
    .jurnal-footer-save { border: 1px solid rgba(255,255,255,.35); color: #fff; background: linear-gradient(135deg,#0F5C59,#16827D); box-shadow: 0 8px 18px rgba(15,92,89,.2); }
    .jurnal-footer-save:hover { filter: brightness(1.08); }
    .jurnal-footer-save:disabled { cursor: wait; opacity: .75; }
    .jurnal-submit-spinner { display: inline-block; width: 17px; height: 17px; flex: 0 0 17px; border: 2px solid rgba(255,255,255,.4); border-top-color: #fff; border-radius: 50%; animation: jurnal-spin .7s linear infinite; }
    @keyframes jurnal-spin { to { transform: rotate(360deg); } }
    @media(max-width:1023px) {
        .jurnal-modal-body { display: block; overflow-x: hidden; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch; scrollbar-width: thin; scrollbar-color: #8FBAB5 transparent; }
        .jurnal-modal-summary { position: static; border-right: 0; border-bottom: 1px solid #DCE7E5; padding: 1rem; }
        .jurnal-form-grid, .jurnal-form-grid--time { grid-template-columns: 1fr; }
        .jurnal-summary-tip { margin-top: .65rem; }
        .jurnal-modal-form-host { height: auto; overflow: visible; }
        .jurnal-modal-form { height: auto; min-height: 0; }
        .jurnal-form-scroll { overflow: visible; padding: 1.25rem; }
        .jurnal-form-grid--time { grid-template-columns: 1fr; }
    }
    @media(max-width:639px) {
        .jurnal-modal-overlay { padding: 0; }
        .jurnal-modal-panel { inset: 0; width: 100vw; height: 100dvh; max-height: 100dvh; border: 0; border-radius: 0; }
        .jurnal-modal-header { padding: .85rem 1rem; }
        .jurnal-modal-body { flex: 1 1 auto; }
        .jurnal-form-scroll { padding: 1rem; }
        .jurnal-form-grid { grid-template-columns: 1fr; }
        .jurnal-modal-footer { flex-direction: column; align-items: stretch; padding: .75rem 1rem calc(.75rem + env(safe-area-inset-bottom)); }
        .jurnal-modal-footer-actions { flex-direction: column-reverse; align-items: stretch; }
        .jurnal-footer-cancel, .jurnal-footer-save { width: 100%; }
    }
    @media(prefers-reduced-motion:reduce) {
        .jurnal-modal-overlay, .jurnal-modal-panel, .jurnal-modal-close, .jurnal-footer-save { transition: none !important; } .jurnal-submit-spinner { animation: none !important; }
    }
    .jurnal-bento{--deep:#0B3D38;--deeper:#072F2B;--gold:#D9B45A;--sage:#A9C9C3;color:#102f2c}
    .jurnal-bento-top{display:grid;grid-template-columns:1.7fr 1fr;gap:1rem}
    .jurnal-welcome,.jurnal-month{position:relative;min-height:220px;overflow:hidden;border-radius:24px;padding:1.6rem;transition:transform 200ms ease,box-shadow 200ms ease}
    .jurnal-welcome:hover,.jurnal-month:hover,.jurnal-bento~#riwayatRencana article:hover{transform:translateY(-2px)}
    .jurnal-welcome{display:flex;align-items:center;justify-content:space-between;color:#fff;background:linear-gradient(135deg,var(--deeper),var(--deep));box-shadow:0 18px 42px -25px rgba(7,47,43,.7)}
    .jurnal-kicker{font-size:.65rem;font-weight:800;letter-spacing:.16em;color:var(--gold)}
    .jurnal-welcome h2{margin:.7rem 0 .35rem;font-size:clamp(1.35rem,2.3vw,2rem);font-weight:800;letter-spacing:-.04em}
    .jurnal-welcome p{color:#d4e5e2;font-size:.9rem}
    .jurnal-cta{display:inline-flex;align-items:center;gap:.6rem;margin-top:1.2rem;border-radius:999px;background:var(--gold);padding:.7rem 1.1rem;color:var(--deeper);font-size:.78rem;font-weight:800;transition:transform 200ms ease,filter 200ms ease}
    .jurnal-cta:hover{transform:translateY(-2px);filter:brightness(1.06)}
    .jurnal-progress{position:relative;z-index:1;display:grid;width:108px;height:108px;flex:none;place-content:center;text-align:center;color:#fff}
    .jurnal-progress svg{position:absolute;inset:0;width:100%;height:100%;transform:rotate(-90deg)}
    .jurnal-progress circle{fill:none;stroke-width:6}.jurnal-progress .track{stroke:rgba(255,255,255,.17)}
    .jurnal-progress .fill{stroke:var(--gold);stroke-linecap:round;stroke-dasharray:270;stroke-dashoffset:270;animation:jurnal-ring 900ms ease-out forwards;--offset:calc(270 - (270 * var(--progress) / 100));stroke-dashoffset:var(--offset)}
    @keyframes jurnal-ring{from{stroke-dashoffset:270}to{stroke-dashoffset:var(--offset)}}
    .jurnal-progress strong{font-size:1.5rem}.jurnal-progress strong small{font-size:.7rem}.jurnal-progress>span{font-size:.65rem;color:#c4ddda}
    .jurnal-orbit{position:absolute;width:220px;height:220px;right:-62px;top:-116px;border:1px solid rgba(217,180,90,.32);border-radius:50%;pointer-events:none}
    .jurnal-orbit:before,.jurnal-orbit:after{content:"";position:absolute;inset:19px;border:1px solid rgba(217,180,90,.23);border-radius:50%}.jurnal-orbit:after{inset:39px}.jurnal-orbit i{position:absolute;inset:59px;border:1px solid rgba(217,180,90,.16);border-radius:50%}
    .jurnal-month{background:var(--gold);color:var(--deeper);box-shadow:0 18px 42px -28px rgba(124,91,20,.55)}
    .jurnal-month .jurnal-kicker{color:rgba(7,47,43,.65)}.jurnal-month h3{margin-top:.3rem;font-size:1rem;font-weight:800}
    .jurnal-month-total{display:inline-block;margin-top:.6rem;font-size:2.7rem;line-height:1;font-weight:800;letter-spacing:-.07em}.jurnal-month-caption{margin-left:.55rem;font-size:.72rem;font-weight:700;opacity:.7}
    .jurnal-spark{display:flex;height:54px;align-items:end;gap:.55rem;margin-top:.8rem}.jurnal-spark-day{display:flex;height:100%;flex:1;flex-direction:column;align-items:center;justify-content:end;gap:.25rem}.jurnal-spark-day span{width:100%;height:var(--bar);min-height:4px;border-radius:5px 5px 2px 2px;background:rgba(7,47,43,.66);transform:scaleY(0);transform-origin:bottom;animation:jurnal-bar 650ms cubic-bezier(.2,.75,.25,1) forwards}.jurnal-spark-day:nth-child(2) span{animation-delay:60ms}.jurnal-spark-day:nth-child(3) span{animation-delay:120ms}.jurnal-spark-day:nth-child(4) span{animation-delay:180ms}.jurnal-spark-day:nth-child(5) span{animation-delay:240ms}.jurnal-spark-day:nth-child(6) span{animation-delay:300ms}.jurnal-spark-day:nth-child(7) span{animation-delay:360ms}.jurnal-spark-day small{font-size:.55rem;font-weight:700;opacity:.7}
    @keyframes jurnal-bar{to{transform:scaleY(1)}}
    .jurnal-history{--teal-950:#072F2B;--teal-900:#0B3D38;--teal-700:#17665E;--amber:#D9B45A;border-radius:24px!important;box-shadow:0 14px 40px -28px rgba(7,47,43,.32)}
    .jurnal-history-head::before{background:radial-gradient(55% 110% at 100% 0%,rgba(217,180,90,.16),transparent 60%),linear-gradient(135deg,#072F2B,#0B3D38 70%,#12534b)}
    .jurnal-history .history-filter.is-active{background:#D9B45A;color:#072F2B;border-color:#D9B45A}
    .jurnal-history article{transition:transform 200ms ease,box-shadow 200ms ease}.jurnal-history article:hover{box-shadow:0 12px 24px -18px rgba(7,47,43,.4)}
    .jurnal-timeline-grid{display:grid;grid-template-columns:1.7fr 1fr;align-items:start;gap:1rem}
    .jurnal-side-stack{display:grid;gap:1rem}
    .jurnal-side-card,.jurnal-agenda{border:1px solid #dce7e5;border-radius:24px;background:white;padding:1.35rem;box-shadow:0 14px 40px -28px rgba(7,47,43,.32);transition:transform 200ms ease,box-shadow 200ms ease}
    .jurnal-side-card:hover,.jurnal-agenda:hover{transform:translateY(-2px);box-shadow:0 18px 35px -25px rgba(7,47,43,.4)}
    .jurnal-side-kicker{font-size:.62rem;font-weight:800;letter-spacing:.14em;color:#78918e}
    .jurnal-side-card h3,.jurnal-agenda h3{margin-top:.35rem;font-size:1.08rem;font-weight:800;color:#072F2B}
    .jurnal-type-row{margin-top:1.05rem}.jurnal-type-row>div:first-child{display:flex;justify-content:space-between;gap:.5rem;font-size:.73rem;color:#395550}.jurnal-type-row b{color:#072F2B}
    .jurnal-type-track{height:7px;margin-top:.4rem;overflow:hidden;border-radius:99px;background:#edf2f1}.jurnal-type-track i{display:block;width:var(--w);height:100%;border-radius:inherit;background:#0B3D38;transform:scaleX(0);transform-origin:left;animation:jurnal-bar 700ms ease-out forwards}
    .jurnal-type-row:nth-of-type(3n) .jurnal-type-track i{background:#D9B45A}
    .jurnal-agenda{border:0;color:white;background:linear-gradient(145deg,#072F2B,#0B3D38)}.jurnal-agenda .jurnal-side-kicker{color:#D9B45A}.jurnal-agenda h3{color:white}.jurnal-agenda>p{margin-top:.35rem;color:#c6dbd7;font-size:.78rem}
    .jurnal-agenda-date{display:flex;justify-content:space-between;margin-top:1.1rem;border-top:1px solid #ffffff26;padding-top:.85rem;font-size:.75rem;font-weight:700;color:#e9f1ef}.jurnal-agenda-date span{color:#D9B45A}
    .jurnal-agenda-link{display:flex;justify-content:space-between;align-items:center;margin-top:1rem;border-radius:999px;background:#D9B45A;padding:.65rem .9rem;color:#072F2B;font-size:.72rem;font-weight:800}
    .jurnal-history .jurnal-history-tools{justify-content:flex-start}.jurnal-history .jurnal-history-body>div.space-y-2\.5{position:relative;padding-left:1.15rem}.jurnal-history .jurnal-history-body>div.space-y-2\.5:before{content:"";position:absolute;left:.3rem;top:.5rem;bottom:.5rem;width:1px;background:#dce7e5}
    .jurnal-history .jurnal-history-body>div.space-y-2\.5 article{position:relative;border-radius:16px}.jurnal-history .jurnal-history-body>div.space-y-2\.5 article:before{content:"";position:absolute;left:-1.18rem;top:1.15rem;width:9px;height:9px;border:2px solid white;border-radius:50%;background:#D9B45A;box-shadow:0 0 0 1px #D9B45A}
    @media(max-width:800px){.jurnal-timeline-grid{grid-template-columns:1fr}.jurnal-side-stack{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:560px){.jurnal-side-stack{grid-template-columns:1fr}}
    .jurnal-timeline-grid{align-items:stretch}.jurnal-side-stack{height:100%;grid-template-rows:auto 1fr}.jurnal-agenda{display:flex;flex-direction:column;flex:1}.jurnal-agenda-link{margin-top:auto}
    .jurnal-no-data{font-size:.68rem;font-weight:750;line-height:1.35;color:#d4e5e2}
    .jurnal-segment{display:flex;align-items:center;gap:.2rem;border:1px solid #ffffff32;border-radius:999px;background:#ffffff10;padding:.25rem}
    .jurnal-segment a{display:inline-flex;align-items:center;gap:.4rem;border-radius:999px;padding:.55rem .75rem;color:#e0eeec;font-size:.68rem;font-weight:800;white-space:nowrap;transition:background 200ms,color 200ms}
    .jurnal-segment a span{opacity:.65}.jurnal-segment a.is-active{background:#D9B45A;color:#072F2B}.jurnal-segment a.is-active span{opacity:.75}
    .jurnal-timeline-list{position:relative;display:grid;gap:.7rem;padding-left:1.1rem}.jurnal-timeline-list:before{position:absolute;left:.34rem;top:.8rem;bottom:.8rem;width:1px;background:#d8e5e2;content:""}
    .jurnal-timeline-item{position:relative;display:flex;align-items:center;gap:.85rem;min-width:0;border:1px solid #e3ecea;border-radius:16px;background:#fff;padding:.8rem;transition:transform 200ms ease,box-shadow 200ms ease}
    .jurnal-timeline-item:hover{transform:translateY(-2px);box-shadow:0 12px 24px -18px #072f2b66}.jurnal-timeline-dot{position:absolute;left:-1.12rem;top:1.25rem;width:10px;height:10px;border:2px solid white;border-radius:50%;background:#D9B45A;box-shadow:0 0 0 1px #d9b45a}.jurnal-timeline-item.is-done .jurnal-timeline-dot{background:#39846b;box-shadow:0 0 0 1px #39846b}
    .jurnal-date-tile{display:grid;width:44px;height:48px;flex:none;align-content:center;justify-items:center;border-radius:12px;background:#edf4f2;color:#0B3D38}.jurnal-date-tile strong{font-size:1rem;line-height:1}.jurnal-date-tile small{margin-top:.2rem;font-size:.62rem;font-weight:700}
    .jurnal-item-copy{min-width:0;flex:1}.jurnal-done-badge{display:inline-flex;align-items:center;gap:.25rem;border-radius:999px;background:#e4f2eb;padding:.25rem .55rem;color:#24634f;font-size:.62rem;font-weight:800}.jurnal-done-badge svg{width:12px;height:12px}
    .jurnal-service-chip{border-radius:999px;padding:.25rem .55rem;font-size:.62rem;font-weight:800}.chip-0{background:#e7f2ef;color:#17665e}.chip-1{background:#f8efd5;color:#80651c}.chip-2{background:#e9edf8;color:#4b5f91}.chip-3{background:#f6e9e5;color:#985943}
    .jurnal-item-actions{flex:none}.jurnal-fill-link{display:inline-flex;align-items:center;gap:.35rem;border-radius:999px;background:#0B3D38;padding:.55rem .75rem;color:#fff;font-size:.68rem;font-weight:800}.jurnal-fill-link svg{width:14px;height:14px}.jurnal-disabled-label{color:#839592;font-size:.68rem;font-weight:700}
    .jurnal-action-menu{position:relative}.jurnal-action-menu summary{display:grid;width:34px;height:34px;place-items:center;cursor:pointer;border:1px solid #dce7e5;border-radius:10px;color:#355b55;list-style:none}.jurnal-action-menu summary::-webkit-details-marker{display:none}.jurnal-action-menu summary svg{width:18px;height:18px}.jurnal-action-menu>div{position:absolute;right:0;top:calc(100% + 6px);z-index:20;min-width:110px;border:1px solid #dce7e5;border-radius:12px;background:#fff;padding:.3rem;box-shadow:0 12px 28px #072f2b24}.jurnal-action-menu button{display:block;width:100%;border:0;border-radius:8px;background:white;padding:.55rem .65rem;text-align:left;color:#21433e;font-size:.75rem;font-weight:750}.jurnal-action-menu button:hover{background:#eff6f4}.jurnal-action-menu form button{color:#ad4038}
    .jurnal-empty-state{display:grid;justify-items:center;padding:2.5rem 1rem;text-align:center}.jurnal-empty-state svg{width:42px;height:42px;margin-bottom:.8rem;color:#789b94}.jurnal-empty-state h3{font-weight:800;color:#072F2B}.jurnal-empty-state p{margin-top:.35rem;color:#748682;font-size:.8rem}
    .jurnal-records-card{display:none!important}
    @media(max-width:760px){.jurnal-history-head .jurnal-heading-row{gap:.8rem}.jurnal-segment a{padding:.5rem .55rem;font-size:.62rem}}
    @media(max-width:520px){.jurnal-timeline-item{align-items:flex-start;gap:.6rem;padding:.7rem}.jurnal-date-tile{width:38px;height:44px}.jurnal-item-actions{align-self:center}.jurnal-segment{align-self:flex-start}.jurnal-history-head .jurnal-heading-row{flex-direction:column}.jurnal-progress{width:78px;height:78px}}
    @media(prefers-reduced-motion:reduce){.jurnal-timeline-item,.jurnal-segment a,.jurnal-fill-link{transition:none}}
    @media(max-width:700px){.jurnal-bento-top{grid-template-columns:1fr}.jurnal-welcome,.jurnal-month{min-height:200px}.jurnal-welcome{padding:1.25rem}.jurnal-progress{width:88px;height:88px}.jurnal-welcome h2{font-size:1.35rem}}
    @media(prefers-reduced-motion:reduce){.jurnal-welcome,.jurnal-month,.jurnal-history article,.jurnal-cta{transition:none}.jurnal-progress .fill,.jurnal-spark-day span{animation:none;stroke-dashoffset:var(--offset);transform:scaleY(1)}}

/* =====================================================================
   VERSI 3 — satu strip ringkasan, antrean jurnal yang tenang, agenda terang
   Hanya tampilan: route, form, modal, dan JS tidak berubah.
   ===================================================================== */
.jb-top{display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;flex-wrap:wrap;margin-bottom:1.25rem}
.jb-top h2,.jb-title,.jb-n,.jb-date{font-family:'Bricolage Grotesque',ui-sans-serif,system-ui,sans-serif;letter-spacing:-.015em;color:#10201E}
.jb-top h2{margin:0;font-size:clamp(1.4rem,2.4vw,1.9rem);font-weight:700;line-height:1.15}
.jb-top p{margin:.35rem 0 0;color:#566663;font-size:.9rem}
.jb-btn{display:inline-flex;align-items:center;min-height:2.5rem;padding:0 1.1rem;border-radius:10px;border:1px solid #0D5C54;background:#0D5C54;color:#fff;font-size:.875rem;font-weight:700}
.jb-btn:hover{background:#0A4A44}.jb-btn:focus-visible{outline:2px solid #2A9D8F;outline-offset:2px}
.jb-band{display:grid;grid-template-columns:1.1fr 1fr 1.3fr;margin-bottom:1.25rem;background:#fff;border:1px solid #D9E2E0;border-radius:14px}
.jb-cell{min-width:0;padding:1rem 1.25rem;border-left:1px solid #D9E2E0}.jb-cell:first-child{border-left:0}
.jb-l{display:block;color:#566663;font-size:.8125rem}
.jb-n{display:block;font-size:1.9rem;font-weight:700;line-height:1.2;font-variant-numeric:tabular-nums}
.jb-s{display:block;margin-top:.15rem;color:#566663;font-size:.78rem}
.jb-bar{height:8px;margin-top:.7rem;overflow:hidden;border-radius:4px;background:#E6EEEC}.jb-bar i{display:block;height:100%;border-radius:4px;background:#0D5C54}
.jb-stk{display:flex;gap:2px;height:8px;margin:.9rem 0 .6rem;overflow:hidden;border-radius:4px}.jb-stk i{display:block;height:100%}
.jb-lg{display:flex;flex-wrap:wrap;gap:.2rem .9rem;color:#566663;font-size:.78rem}.jb-lg b{color:#10201E}
.jb-lg span::before{content:"";display:inline-block;width:8px;height:8px;margin-right:.35rem;border-radius:2px;background:var(--k)}
.jb-title{margin:0;font-size:1.2rem;font-weight:700;line-height:1.2}.jb-sub{margin:.2rem 0 0;color:#566663;font-size:.85rem}
.jb-date{padding:.9rem 0 .35rem;font-size:.9rem;font-weight:700;border-bottom:1px solid #D9E2E0}
.jb-late{border-radius:999px;background:#FBEFD5;color:#8A5A00;padding:.15rem .6rem;font-size:.72rem;font-weight:700}

#riwayatRencana{border:1px solid #D9E2E0;border-radius:14px!important;box-shadow:none!important}
#riwayatRencana .jurnal-history-head{background:#fff;border-bottom:1px solid #D9E2E0}
#riwayatRencana .jurnal-history-head::before,#riwayatRencana .jurnal-history-head::after{display:none}
#riwayatRencana .jurnal-segment{padding:0;gap:.4rem;border:0;background:none}
#riwayatRencana .jurnal-segment a{padding:.3rem .8rem;border:1px solid #D9E2E0;color:#10201E;font-size:.8125rem;font-weight:600}
#riwayatRencana .jurnal-segment a:hover{border-color:#0D5C54}
#riwayatRencana .jurnal-segment a.is-active{border-color:#10201E;background:#10201E;color:#fff}
#riwayatRencana .jurnal-segment a:focus-visible{outline:2px solid #2A9D8F;outline-offset:2px}
#riwayatRencana .jurnal-history-body{padding:0 1.25rem 1rem!important}
.jurnal-timeline-list{gap:0;padding-left:0}.jurnal-timeline-list::before,.jurnal-timeline-dot{display:none}
.jurnal-history .jurnal-timeline-item{border:0;border-bottom:1px solid #E3ECEA;border-radius:0;padding:.85rem 0 .85rem 1rem;box-shadow:none;transform:none}
.jurnal-history .jurnal-timeline-item:hover{background:#F4F7F6;box-shadow:none;transform:none}
.jurnal-timeline-item::before{content:"";position:absolute;left:0;top:.75rem;bottom:.75rem;width:3px;border-radius:2px;background:#B7791F}
.jurnal-timeline-item.is-done::before{background:#17694A}
.jurnal-date-tile{width:3.4rem;height:auto;align-content:start;justify-items:start;background:none}
.jurnal-date-tile strong{font-size:1rem;font-variant-numeric:tabular-nums}.jurnal-date-tile small{color:#566663;font-variant-numeric:tabular-nums}
.jurnal-service-chip{font-size:.72rem}
.jurnal-fill-link{padding:.45rem .85rem;border-radius:8px;background:#0D5C54;font-size:.8125rem}.jurnal-fill-link:hover{background:#0A4A44}.jurnal-fill-link svg{display:none}
.jurnal-fill-link:focus-visible{outline:2px solid #2A9D8F;outline-offset:2px}

.jurnal-timeline-grid{grid-template-columns:minmax(0,1fr) 22rem;align-items:start}
.jurnal-side-stack{position:sticky;top:1rem;height:auto;grid-template-rows:auto}
.jurnal-agenda{display:block;border:1px solid #D9E2E0;border-radius:14px;background:#fff;color:#10201E;box-shadow:none;padding:1.1rem}
.jurnal-agenda:hover{transform:none;box-shadow:none}.jurnal-agenda h3{color:#10201E;margin-top:.25rem}.jurnal-agenda>p{color:#566663}
.jurnal-agenda-date{border-top:1px solid #D9E2E0;color:#10201E}.jurnal-agenda-date span{color:#8A5A00}
.jurnal-agenda-link{justify-content:center;margin-top:1rem;border-radius:8px;background:#0D5C54;color:#fff;font-size:.8125rem}.jurnal-agenda-link:hover{background:#0A4A44}
@media(max-width:1000px){.jurnal-timeline-grid{grid-template-columns:1fr}.jurnal-side-stack{position:static}}
@media(max-width:760px){.jb-band{grid-template-columns:1fr}.jb-cell{border-left:0;border-top:1px solid #D9E2E0}.jb-cell:first-child{border-top:0}}
</style>
@include('guru.partials.page-head-styles')

@php
    $terlama = $jadwalCari->filter(fn ($j) => !$jurnalPerRencana->has($j->id) && $j->status !== 'dibatalkan' && !$rencanaDirevisiIds->contains($j->id))->sortBy(['tanggal', 'jam'])->first();
    $totJenis = max(1, (int) $jenisRingkas->sum());
    $tintJenis = [100, 72, 48, 30, 18];
@endphp
<header class="g-head g-head--spaced">
    <div class="g-head-main">
        <span class="g-eyebrow"><i></i> Layanan BK &middot; Jurnal <span class="g-eyebrow-sep">&bull;</span> <time>{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</time></span>
        <h2 class="g-head-title">{{ $sapaan }}, {{ session('name', 'Guru') }}</h2>
        <p class="g-head-desc">@if($jumlahMenunggu > 0){{ $jumlahMenunggu }} jurnal menunggu untuk diisi. Kerjakan dari yang paling lama.@else Semua jurnal sudah terisi.@endif</p>
    </div>
    @if($terlama)
    <div class="g-head-acts">
        <a href="{{ route('guru.jurnal.create', array_merge(['id' => $terlama->id], $contextQuery)) }}" class="g-hbtn g-hbtn--primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>
            Isi jurnal berikutnya
        </a>
    </div>
    @endif
</header>
<section class="jb-band" aria-label="Ringkasan jurnal">
    <div class="jb-cell">
        <span class="jb-l">Jurnal terisi</span>
        <strong class="jb-n">{{ $statSelesai }} dari {{ $totalRencanaAktif }}</strong>
        <div class="jb-bar" role="img" aria-label="{{ $persenTerisi }}% jurnal terisi"><i style="width: {{ $persenTerisi }}%"></i></div>
        <span class="jb-s">{{ $totalJurnalBulanIni }} jurnal tersimpan bulan ini</span>
    </div>
    <div class="jb-cell">
        <span class="jb-l">Terlambat diisi</span>
        <strong class="jb-n">{{ $jumlahTerlambat }}</strong>
        <span class="jb-s">@if($terlama && $jumlahTerlambat > 0)Paling lama: {{ $terlama->siswa->nama ?? 'Siswa' }}, {{ $terlama->tanggal?->locale('id')->translatedFormat('d M') }}@else Tidak ada jurnal yang terlambat @endif</span>
    </div>
    <div class="jb-cell">
        <span class="jb-l">Jenis layanan</span>
        @if($jenisRingkas->isNotEmpty())
            <div class="jb-stk" aria-hidden="true">@foreach($jenisRingkas as $jenis => $jumlah)<i style="width: {{ round($jumlah / $totJenis * 100, 1) }}%; background: color-mix(in srgb, #0D5C54 {{ $tintJenis[$loop->index] ?? 18 }}%, #fff)"></i>@endforeach</div>
            <div class="jb-lg">@foreach($jenisRingkas as $jenis => $jumlah)<span style="--k: color-mix(in srgb, #0D5C54 {{ $tintJenis[$loop->index] ?? 18 }}%, #fff)">{{ $jenis }} <b>{{ $jumlah }}</b></span>@endforeach</div>
        @else
            <span class="jb-s" style="margin-top:.6rem">Belum ada layanan tercatat.</span>
        @endif
    </div>
</section>

<div class="jurnal-timeline-grid mb-6">
<section id="riwayatRencana" class="jurnal-history mb-0 scroll-mt-6 overflow-hidden rounded-[20px] bg-white shadow-sm" aria-labelledby="jurnalLayananTitle">
    <header class="jurnal-history-head px-5 py-5 sm:px-6">
        <div class="jurnal-heading-row">
            <div><h2 id="jurnalLayananTitle" class="jb-title">Antrean jurnal</h2><p class="jb-sub">Layanan yang menunggu jurnal dan jurnal yang sudah terisi.</p></div>
            <nav class="jurnal-segment" aria-label="Filter linimasa jurnal">
                @foreach(['semua' => ['Semua', $statSemua], 'belum' => ['Belum diisi', $statBelum], 'sudah' => ['Selesai', $statSelesai]] as $filterKey => [$filterLabel, $filterCount])
                    @php $tabParams = array_filter(['tab' => 'jurnal', 'status_jurnal' => $filterKey, 'q' => $kataKunci], fn ($value) => $value !== null && $value !== ''); @endphp
                    <a href="{{ route('guru.dashboard', $tabParams) }}#riwayatRencana" class="{{ $statusJurnal === $filterKey ? 'is-active' : '' }}" @if($statusJurnal === $filterKey) aria-current="page" @endif>{{ $filterLabel }} <span>{{ $filterCount }}</span></a>
                @endforeach
            </nav>
        </div>
    </header>
    <div class="jurnal-history-body bg-white p-4 sm:p-5">
        @if($timelineEntries->isNotEmpty())
            @php $tglSebelum = null; @endphp
            <div class="jurnal-timeline-list">
                @foreach($timelineEntries as $entry)
                    @php
                        $rencana = $entry['record'];
                        $jurnalMandiriEntry = $entry['type'] === 'journal';
                        $adaJurnal = $jurnalMandiriEntry || (bool) $rencana->jurnal;
                        $digantikan = !$jurnalMandiriEntry && !$rencana->revisi_dari_id && $rencana->revisi->isNotEmpty();
                        $jurnalId = $jurnalMandiriEntry ? $rencana->id : $rencana->jurnal?->id;
                        $warnaJenis = ['Konseling Individu' => 0, 'Konseling Kelompok' => 1, 'Konsultasi Individu' => 2, 'Mediasi' => 3];
                        $chipJenis = $warnaJenis[$rencana->jenis_layanan] ?? 3;
                        $jenisRencana = $rencana->jenis_layanan . ($rencana->jenis_layanan === 'Lainnya' && $rencana->jenis_layanan_ket ? ' · '.$rencana->jenis_layanan_ket : '');
                        $tautanIsi = $jurnalMandiriEntry ? null : route('guru.jurnal.create', array_merge(['id' => $rencana->id], $contextQuery));
                    @endphp
                    @php $tglEntry = $rencana->tanggal?->toDateString(); @endphp
                    @if($tglEntry !== $tglSebelum)
                        <div class="jb-date">{{ $rencana->tanggal?->locale('id')->translatedFormat('l, d F Y') }}</div>
                        @php $tglSebelum = $tglEntry; @endphp
                    @endif
                    <article class="jurnal-timeline-item {{ $adaJurnal ? 'is-done' : '' }}">
                        <span class="jurnal-timeline-dot" aria-hidden="true"></span>
                        <div class="jurnal-date-tile"><strong>{{ $rencana->jam ? substr($rencana->jam,0,5) : '--:--' }}</strong>@if(data_get($rencana, 'jam_selesai'))<small>{{ substr(data_get($rencana, 'jam_selesai'),0,5) }}</small>@endif</div>
                        <div class="jurnal-item-copy">
                            <div class="flex flex-wrap items-center gap-2"><strong class="text-[#072F2B]">{{ $rencana->siswa->nama ?? 'Siswa' }}</strong><span class="text-sm text-slate-500">{{ $rencana->siswa->kelas->nama ?? 'Tanpa kelas' }}</span>@if($adaJurnal)<span class="jurnal-done-badge"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="m4 10 4 4 8-9"/></svg>Selesai</span>@elseif(!$digantikan && $rencana->status !== 'dibatalkan' && $rencana->tanggal && $rencana->tanggal->toDateString() < now('Asia/Jakarta')->toDateString())<span class="jb-late">Terlambat {{ (int) $rencana->tanggal->copy()->startOfDay()->diffInDays(now('Asia/Jakarta')->startOfDay()) }} hari</span>@endif</div>
                            <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500"><span class="jurnal-service-chip chip-{{ $chipJenis }}">{{ $jenisRencana }}</span>@if(!empty($rencana->tempat))<span>{{ $rencana->tempat }}</span>@endif</p>
                        </div>
                        <div class="jurnal-item-actions">
                            @if($adaJurnal)
                                <details class="jurnal-action-menu"><summary aria-label="Aksi jurnal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/></svg></summary><div><button type="button" data-toggle-edit aria-controls="editJurnal{{ $jurnalId }}">Ubah</button><form action="{{ route('guru.jurnal.destroy', $jurnalId) }}" method="POST" onsubmit="return confirm('Hapus catatan jurnal ini?')">@csrf @method('DELETE')<button type="submit">Hapus</button></form></div></details>
                            @elseif(!$digantikan && $rencana->status !== 'dibatalkan')
                                <a href="{{ $tautanIsi }}" class="jurnal-fill-link">Isi jurnal <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 10h12m-5-5 5 5-5 5"/></svg></a>
                            @else <span class="jurnal-disabled-label">{{ $digantikan ? 'Direvisi' : 'Dibatalkan' }}</span> @endif
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="pt-4">{{ $riwayatPerencanaan->links() }}</div>
        @else
            <div class="jurnal-empty-state"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="9" y="8" width="30" height="34" rx="5"/><path d="M17 18h14M17 25h14M17 32h8"/><path d="M18 8V5m12 3V5"/></svg><h3>{{ $kataKunci !== '' ? 'Tidak ada jurnal yang cocok' : 'Belum ada jurnal di linimasa' }}</h3><p>{{ $kataKunci !== '' ? 'Coba kata kunci lain atau hapus pencarian.' : 'Rencana layanan dan jurnal yang dibuat akan tampil di sini.' }}</p></div>
        @endif
    </div>
</section>
<aside class="jurnal-side-stack" aria-label="Informasi layanan">
    <section class="jurnal-agenda">
        <span class="jb-l">Agenda berikutnya</span>
        @if($agendaBerikutnya)
            <h3>{{ $agendaBerikutnya->siswa->nama ?? 'Siswa' }}</h3><p>{{ $agendaBerikutnya->jenis_layanan }} · {{ $agendaBerikutnya->siswa->kelas->nama ?? 'Tanpa kelas' }}</p>
            <div class="jurnal-agenda-date">{{ $agendaBerikutnya->tanggal?->locale('id')->translatedFormat('l, d F') }} <span>{{ $agendaBerikutnya->jam ? substr($agendaBerikutnya->jam,0,5) : '' }}</span></div>
            <a href="{{ route('guru.perencanaan') }}" class="jurnal-agenda-link">Lihat perencanaan</a>
        @else <h3>Belum ada agenda</h3><p>Jadwal layanan mendatang akan tampil di sini.</p><a href="{{ route('guru.perencanaan') }}" class="jurnal-agenda-link">Buka perencanaan</a> @endif
    </section>
</aside>
</div>


@if(session('error'))<div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800" role="alert">{{ session('error') }}</div>@endif

<div id="jurnalDrawerOverlay" class="jurnal-modal-overlay" data-auto-open="{{ $bukaDrawer ? '1' : '0' }}" data-edit-id="{{ $editJurnalId }}" @if(!$bukaDrawer) hidden @endif>
    <section id="formJurnalBaru" class="jurnal-modal-panel" role="dialog" aria-modal="true" aria-labelledby="jurnalDrawerTitle" tabindex="-1">
        <header class="jurnal-history-head jurnal-modal-header">
            <div><span class="history-eyebrow"><i aria-hidden="true"></i>Buku catatan layanan</span><h2 id="jurnalDrawerTitle" class="mt-2">Tambah jurnal layanan</h2></div>
            <button type="button" id="closeJurnalDrawer" aria-label="Tutup form jurnal" class="jurnal-modal-close">&#215;</button>
        </header>
        <div id="jurnalModalBody" class="jurnal-modal-body">
            <aside id="jurnalModalSummary" class="jurnal-modal-summary" @if(!$prefillJadwal) hidden @endif>
                @if($prefillJadwal)
                    <div class="jurnal-summary-card">
                        <div class="jurnal-summary-avatar">{{ strtoupper(mb_substr($prefillJadwal->siswa->nama ?? 'S', 0, 1)) }}</div>
                        <p class="mt-3 text-xs font-bold uppercase tracking-wide text-slate-500">Siswa penerima layanan</p>
                        <p class="mt-1 text-lg font-extrabold text-slate-900">{{ $prefillJadwal->siswa->nama ?? '-' }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $prefillJadwal->siswa->kelas->nama ?? '-' }} &middot; NIS {{ $prefillJadwal->siswa->nis ?? '-' }}</p>
                        <div class="mt-4 rounded-full bg-teal-50 px-3 py-2 text-xs font-extrabold text-teal-800">{{ $prefillJadwal->jenis_layanan }}@if($prefillJadwal->jenis_layanan === 'Lainnya' && $prefillJadwal->jenis_layanan_ket): {{ $prefillJadwal->jenis_layanan_ket }}@endif</div>
                        <p class="mt-4 text-xs font-bold uppercase tracking-wide text-slate-500">Jadwal rencana</p>
                        <p class="mt-1 text-sm font-semibold leading-relaxed text-slate-800">{{ $prefillJadwal->hari ?: $prefillJadwal->tanggal?->locale('id')->translatedFormat('l') }}, {{ $prefillJadwal->tanggal?->locale('id')->translatedFormat('d F Y') }} &middot; {{ $prefillJadwal->jam ? substr($prefillJadwal->jam, 0, 5) : '-' }} &middot; {{ $prefillJadwal->tempat ?: '-' }}</p>
                        @if($prefillJadwal->keterangan)<div class="mt-4 border-t border-slate-100 pt-3"><p class="text-xs font-bold uppercase tracking-wide text-slate-500">Catatan rencana</p><p class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $prefillJadwal->keterangan }}</p></div>@endif
                    </div>
                    <div class="jurnal-summary-tip">Status rencana otomatis menjadi Selesai setelah jurnal disimpan.</div>
                @endif
            </aside>
            <div id="jurnalModalFormHost" class="jurnal-modal-form-host">
                <form id="createJurnalForm" action="{{ route('guru.jurnal.store') }}" method="POST" data-jurnal-form class="jurnal-modal-form">
                    @csrf
                    <input type="hidden" name="form_context" value="create">
                    @foreach($contextQuery as $key => $value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach
                    @if($prefillJadwal)
                        <input type="hidden" name="jadwal_id" value="{{ $prefillJadwal->id }}">
                        <input type="hidden" name="siswa_id" value="{{ $prefillJadwal->siswa_id }}">
                        <input type="hidden" name="jenis_layanan" value="{{ $prefillJadwal->jenis_layanan }}">
                        @if($prefillJadwal->jenis_layanan === 'Lainnya')<input type="hidden" name="jenis_layanan_ket" value="{{ $prefillJadwal->jenis_layanan_ket }}">@endif
                    @endif
                    <div class="jurnal-form-scroll">
                        @if($errors->any())<div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-900" role="alert">{{ $errors->first() }}</div>@endif
                        <section class="jurnal-form-section">
                            <h3 class="jurnal-form-section-title"><span>1</span>Waktu &amp; tempat pelaksanaan</h3>
                            @if(!$prefillJadwal)
                                <div class="jurnal-form-grid mb-4">
                                    <label class="jurnal-form-field">Siswa <span class="text-red-700">(wajib)</span><select name="siswa_id" required @error('siswa_id') aria-invalid="true" @enderror><option value="">Pilih siswa binaan</option>@foreach($siswas as $siswa)<option value="{{ $siswa->id }}" @selected(old('siswa_id')==$siswa->id)>{{ $siswa->nama }} ({{ $siswa->kelas->nama ?? '-' }})</option>@endforeach</select>@error('siswa_id')<span class="jurnal-field-error">{{ $message }}</span>@enderror</label>
                                    <label class="jurnal-form-field">Jenis layanan <span class="text-red-700">(wajib)</span><select name="jenis_layanan" required data-jenis-select @error('jenis_layanan') aria-invalid="true" @enderror><option value="">Pilih jenis layanan</option>@foreach($jenisLayananList as $jenis)<option value="{{ $jenis }}" @selected(old('jenis_layanan')===$jenis)>{{ $jenis }}</option>@endforeach</select>@error('jenis_layanan')<span class="jurnal-field-error">{{ $message }}</span>@enderror</label>
                                    <label data-jenis-lain class="jurnal-form-field {{ old('jenis_layanan') === 'Lainnya' ? '' : 'hidden' }}">Keterangan jenis layanan <span class="text-red-700">(wajib)</span><input name="jenis_layanan_ket" value="{{ old('jenis_layanan_ket') }}" data-jenis-ket {{ old('jenis_layanan') === 'Lainnya' ? 'required' : '' }} @error('jenis_layanan_ket') aria-invalid="true" @enderror>@error('jenis_layanan_ket')<span class="jurnal-field-error">{{ $message }}</span>@enderror</label>
                                </div>
                            @endif
                            <div class="jurnal-form-grid jurnal-form-grid--time">
                                <label class="jurnal-form-field">Tanggal layanan <span class="text-red-700">(wajib)</span><input type="date" name="tanggal" value="{{ old('tanggal', $prefillJadwal?->tanggal?->toDateString() ?? now()->toDateString()) }}" required @error('tanggal') aria-invalid="true" @enderror>@error('tanggal')<span class="jurnal-field-error">{{ $message }}</span>@enderror</label>
                                @if($prefillJadwal)
                                    <label class="jurnal-form-field">Jam pelaksanaan<input type="time" name="jam" value="{{ old('jam', substr($prefillJadwal->jam, 0, 5)) }}" @error('jam') aria-invalid="true" @enderror>@error('jam')<span class="jurnal-field-error">{{ $message }}</span>@enderror</label>
                                    <label class="jurnal-form-field">Tempat pelaksanaan<input name="tempat" value="{{ old('tempat', $prefillJadwal->tempat) }}" @error('tempat') aria-invalid="true" @enderror>@error('tempat')<span class="jurnal-field-error">{{ $message }}</span>@enderror</label>
                                @else
                                    <label class="jurnal-form-field">Jam pelaksanaan<input type="time" name="jam" value="{{ old('jam') }}" @error('jam') aria-invalid="true" @enderror>@error('jam')<span class="jurnal-field-error">{{ $message }}</span>@enderror</label>
                                    <label class="jurnal-form-field">Tempat pelaksanaan<input name="tempat" value="{{ old('tempat') }}" @error('tempat') aria-invalid="true" @enderror>@error('tempat')<span class="jurnal-field-error">{{ $message }}</span>@enderror</label>
                                @endif
                            </div>
                        </section>
                        <section class="jurnal-form-section">
                            <h3 class="jurnal-form-section-title"><span>2</span>Isi layanan</h3>
                            <div class="jurnal-form-grid">
                                <label class="jurnal-form-field">Permasalahan <span class="text-red-700">(wajib)</span><textarea name="permasalahan" rows="4" required minlength="5" data-autogrow data-char-field @error('permasalahan') aria-invalid="true" @enderror>{{ old('permasalahan', $prefillJadwal && $prefillJadwal->keterangan ? 'Catatan rencana: '.$prefillJadwal->keterangan : '') }}</textarea><span class="jurnal-field-helper">Uraikan permasalahan dengan jelas; minimal 5 karakter. <span data-char-count>0</span> karakter.</span>@error('permasalahan')<span class="jurnal-field-error">{{ $message }}</span>@enderror</label>
                                <label class="jurnal-form-field">Kegiatan layanan <span class="text-red-700">(wajib)</span><textarea name="kegiatan" rows="4" required minlength="5" data-autogrow data-char-field @error('kegiatan') aria-invalid="true" @enderror>{{ old('kegiatan') }}</textarea><span class="jurnal-field-helper">Catat kegiatan layanan yang diberikan; minimal 5 karakter. <span data-char-count>0</span> karakter.</span>@error('kegiatan')<span class="jurnal-field-error">{{ $message }}</span>@enderror</label>
                                <label class="jurnal-form-field">Hasil <span class="text-slate-500 font-normal">(opsional)</span><textarea name="hasil" rows="4" data-autogrow @error('hasil') aria-invalid="true" @enderror>{{ old('hasil') }}</textarea>@error('hasil')<span class="jurnal-field-error">{{ $message }}</span>@enderror</label>
                                <label class="jurnal-form-field">Tindak lanjut <span class="text-slate-500 font-normal">(opsional)</span><textarea name="tindak_lanjut" rows="4" data-autogrow @error('tindak_lanjut') aria-invalid="true" @enderror>{{ old('tindak_lanjut') }}</textarea>@error('tindak_lanjut')<span class="jurnal-field-error">{{ $message }}</span>@enderror</label>
                            </div>
                        </section>
                    </div>
                </form>
            </div>
        </div>
        <footer class="jurnal-modal-footer">
            <span class="text-xs font-semibold text-slate-500">* Wajib diisi</span>
            <div class="jurnal-modal-footer-actions">
                <button type="button" id="cancelJurnalDialog" class="jurnal-footer-cancel">Batal</button>
                <button type="submit" id="submitJurnalDialog" form="createJurnalForm" class="jurnal-footer-save"><svg class="jurnal-submit-check h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg><span id="submitJurnalLabel">Simpan jurnal</span><span id="submitJurnalSpinner" class="jurnal-submit-spinner" hidden></span></button>
            </div>
        </footer>
    </section>
</div>
<div id="jurnalFormPark" hidden></div>
<div id="jurnalEditRegistry" class="jurnal-records-card" aria-hidden="true" hidden>
        @foreach($jurnals as $jurnal)
            <article id="jurnal-{{ $jurnal->id }}" class="scroll-mt-24 overflow-hidden rounded-xl border border-slate-200 bg-white">
                <div class="flex flex-wrap items-center gap-4 p-4 sm:p-5">
                    <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-xl bg-teal-800 text-white"><span class="text-lg font-extrabold leading-none">{{ $jurnal->tanggal->format('d') }}</span><span class="mt-1 text-[10px]">{{ $jurnal->tanggal->locale('id')->translatedFormat('M Y') }}</span></div>
                    <div class="min-w-[200px] flex-1"><h3 class="font-extrabold text-slate-900">{{ $jurnal->siswa->nama ?? '-' }} <span class="text-sm font-normal text-slate-500">({{ $jurnal->siswa->kelas->nama ?? '-' }})</span></h3><p class="mt-1 text-sm text-slate-600">{{ $jurnal->jenis_layanan }}@if($jurnal->jenis_layanan === 'Lainnya' && $jurnal->jenis_layanan_ket): {{ $jurnal->jenis_layanan_ket }}@endif</p><p class="mt-1 text-xs text-slate-500">{{ $jurnal->tanggal->locale('id')->translatedFormat('l, d F Y') }}@if($jurnal->jam) · {{ substr($jurnal->jam, 0, 5) }}@endif @if($jurnal->tempat) · {{ $jurnal->tempat }}@endif</p></div>
                    @if($jurnal->jadwalLayanan?->revisi_dari_id)<span class="rounded-full bg-teal-50 px-3 py-2 text-xs font-extrabold text-teal-800">Perencanaan Revisi · Jurnal Sudah Terisi</span>@elseif($jurnal->jadwalLayanan)<span class="rounded-full bg-teal-50 px-3 py-2 text-xs font-extrabold text-teal-800">Perencanaan Asli · Jurnal Sudah Terisi</span>@endif
                    <button type="button" class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50" aria-controls="editJurnal{{ $jurnal->id }}" aria-expanded="false" data-toggle-edit>Ubah</button>
                    <form action="{{ route('guru.jurnal.destroy', $jurnal->id) }}" method="POST" onsubmit="return confirm('Hapus catatan jurnal ini?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3.5 py-2 text-sm font-bold text-red-700 hover:bg-red-50">Hapus</button></form>
                </div>
                <details class="border-t border-slate-100 px-5 py-4 sm:px-6"><summary class="cursor-pointer text-sm font-bold text-teal-800">Lihat ringkasan jurnal</summary><div class="mt-4 grid gap-4 md:grid-cols-2">@foreach(['Permasalahan'=>'permasalahan','Kegiatan'=>'kegiatan','Hasil'=>'hasil','Tindak lanjut'=>'tindak_lanjut'] as $label=>$field)<div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $label }}</p><p class="mt-1 whitespace-pre-line text-sm text-slate-800">{{ $jurnal->$field ?: 'Belum dicatat.' }}</p></div>@endforeach</div></details>
                @php $pakaiOldEdit = old('form_context') === 'edit' && (string) old('edit_jurnal_id') === (string) $jurnal->id; @endphp
                <template data-jurnal-summary>
                    <div class="jurnal-summary-card">
                        <div class="jurnal-summary-avatar">{{ strtoupper(mb_substr($jurnal->siswa->nama ?? 'S', 0, 1)) }}</div>
                        <p class="mt-3 text-xs font-bold uppercase tracking-wide text-slate-500">Siswa penerima layanan</p>
                        <p class="mt-1 text-lg font-extrabold text-slate-900">{{ $jurnal->siswa->nama ?? '-' }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $jurnal->siswa->kelas->nama ?? '-' }} &middot; NIS {{ $jurnal->siswa->nis ?? '-' }}</p>
                        <p class="mt-4 text-xs font-bold uppercase tracking-wide text-slate-500">Jenis layanan</p>
                        <div class="mt-1 rounded-full bg-teal-50 px-3 py-2 text-xs font-extrabold text-teal-800">{{ $jurnal->jenis_layanan }}@if($jurnal->jenis_layanan === 'Lainnya' && $jurnal->jenis_layanan_ket): {{ $jurnal->jenis_layanan_ket }}@endif</div>
                        @if($jurnal->jadwal_id)<p class="mt-4 text-xs font-bold uppercase tracking-wide text-slate-500">Jadwal rencana</p><p class="mt-1 text-sm font-semibold leading-relaxed text-slate-800">{{ $jurnal->tanggal->locale('id')->translatedFormat('l, d F Y') }}@if($jurnal->jam) &middot; {{ substr($jurnal->jam, 0, 5) }}@endif @if($jurnal->tempat) &middot; {{ $jurnal->tempat }}@endif</p>@endif
                    </div>
                </template>
                <form id="editJurnal{{ $jurnal->id }}" action="{{ route('guru.jurnal.update', $jurnal->id) }}" method="POST" data-jurnal-form hidden class="jurnal-modal-form hidden">
                    @csrf @method('PUT')
                    <input type="hidden" name="form_context" value="edit"><input type="hidden" name="edit_jurnal_id" value="{{ $jurnal->id }}">
                    <div class="jurnal-form-scroll">
                        @if($errors->any() && $pakaiOldEdit)<div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-900" role="alert">{{ $errors->first() }}</div>@endif
                        <section class="jurnal-form-section">
                            <h3 class="jurnal-form-section-title"><span>1</span>Waktu &amp; tempat pelaksanaan</h3>
                            <div class="jurnal-form-grid jurnal-form-grid--time">
                                <label class="jurnal-form-field">Tanggal layanan <span class="text-red-700">(wajib)</span><input type="date" name="tanggal" value="{{ $pakaiOldEdit ? old('tanggal', $jurnal->tanggal->format('Y-m-d')) : $jurnal->tanggal->format('Y-m-d') }}" required @if($pakaiOldEdit) @error('tanggal') aria-invalid="true" @enderror @endif>@if($pakaiOldEdit)@error('tanggal')<span class="jurnal-field-error">{{ $message }}</span>@enderror @endif</label>
                                <label class="jurnal-form-field">Jam layanan<input type="time" name="jam" value="{{ $pakaiOldEdit ? old('jam', $jurnal->jam ? substr($jurnal->jam, 0, 5) : '') : ($jurnal->jam ? substr($jurnal->jam, 0, 5) : '') }}">@if($pakaiOldEdit)@error('jam')<span class="jurnal-field-error">{{ $message }}</span>@enderror @endif</label>
                                <label class="jurnal-form-field">Tempat layanan<input name="tempat" value="{{ $pakaiOldEdit ? old('tempat', $jurnal->tempat) : $jurnal->tempat }}">@if($pakaiOldEdit)@error('tempat')<span class="jurnal-field-error">{{ $message }}</span>@enderror @endif</label>
                            </div>
                        </section>
                        <section class="jurnal-form-section">
                            <h3 class="jurnal-form-section-title"><span>2</span>Isi layanan</h3>
                            <div class="jurnal-form-grid mb-4">
                                <label class="jurnal-form-field">Siswa <span class="text-red-700">(wajib)</span><select name="siswa_id" required @if($pakaiOldEdit) @error('siswa_id') aria-invalid="true" @enderror @endif>@foreach($siswas as $siswa)<option value="{{ $siswa->id }}" @selected(($pakaiOldEdit ? old('siswa_id', $jurnal->siswa_id) : $jurnal->siswa_id)==$siswa->id)>{{ $siswa->nama }} ({{ $siswa->kelas->nama ?? '-' }})</option>@endforeach</select>@if($pakaiOldEdit)@error('siswa_id')<span class="jurnal-field-error">{{ $message }}</span>@enderror @endif</label>
                                <label class="jurnal-form-field">Jenis layanan <span class="text-red-700">(wajib)</span><select name="jenis_layanan" required data-jenis-select @if($pakaiOldEdit) @error('jenis_layanan') aria-invalid="true" @enderror @endif>@foreach($jenisLayananList as $jenis)<option value="{{ $jenis }}" @selected(($pakaiOldEdit ? old('jenis_layanan', $jurnal->jenis_layanan) : $jurnal->jenis_layanan)===$jenis)>{{ $jenis }}</option>@endforeach</select>@if($pakaiOldEdit)@error('jenis_layanan')<span class="jurnal-field-error">{{ $message }}</span>@enderror @endif</label>
                                <label data-jenis-lain class="jurnal-form-field {{ ($pakaiOldEdit ? old('jenis_layanan', $jurnal->jenis_layanan) : $jurnal->jenis_layanan) === 'Lainnya' ? '' : 'hidden' }}">Keterangan jenis layanan<input name="jenis_layanan_ket" value="{{ $pakaiOldEdit ? old('jenis_layanan_ket', $jurnal->jenis_layanan_ket) : $jurnal->jenis_layanan_ket }}" data-jenis-ket {{ ($pakaiOldEdit ? old('jenis_layanan', $jurnal->jenis_layanan) : $jurnal->jenis_layanan) === 'Lainnya' ? 'required' : '' }}>@if($pakaiOldEdit)@error('jenis_layanan_ket')<span class="jurnal-field-error">{{ $message }}</span>@enderror @endif</label>
                            </div>
                            <div class="jurnal-form-grid">
                                <label class="jurnal-form-field">Permasalahan <span class="text-red-700">(wajib)</span><textarea name="permasalahan" rows="4" required minlength="5" data-autogrow data-char-field @if($pakaiOldEdit) @error('permasalahan') aria-invalid="true" @enderror @endif>{{ $pakaiOldEdit ? old('permasalahan', $jurnal->permasalahan) : $jurnal->permasalahan }}</textarea><span class="jurnal-field-helper">Uraikan permasalahan dengan jelas; minimal 5 karakter. <span data-char-count>0</span> karakter.</span>@if($pakaiOldEdit)@error('permasalahan')<span class="jurnal-field-error">{{ $message }}</span>@enderror @endif</label>
                                <label class="jurnal-form-field">Kegiatan layanan <span class="text-red-700">(wajib)</span><textarea name="kegiatan" rows="4" required minlength="5" data-autogrow data-char-field @if($pakaiOldEdit) @error('kegiatan') aria-invalid="true" @enderror @endif>{{ $pakaiOldEdit ? old('kegiatan', $jurnal->kegiatan) : $jurnal->kegiatan }}</textarea><span class="jurnal-field-helper">Catat kegiatan layanan yang diberikan; minimal 5 karakter. <span data-char-count>0</span> karakter.</span>@if($pakaiOldEdit)@error('kegiatan')<span class="jurnal-field-error">{{ $message }}</span>@enderror @endif</label>
                                <label class="jurnal-form-field">Hasil <span class="text-slate-500 font-normal">(opsional)</span><textarea name="hasil" rows="4" data-autogrow>{{ $pakaiOldEdit ? old('hasil', $jurnal->hasil) : $jurnal->hasil }}</textarea>@if($pakaiOldEdit)@error('hasil')<span class="jurnal-field-error">{{ $message }}</span>@enderror @endif</label>
                                <label class="jurnal-form-field">Tindak lanjut <span class="text-slate-500 font-normal">(opsional)</span><textarea name="tindak_lanjut" rows="4" data-autogrow>{{ $pakaiOldEdit ? old('tindak_lanjut', $jurnal->tindak_lanjut) : $jurnal->tindak_lanjut }}</textarea>@if($pakaiOldEdit)@error('tindak_lanjut')<span class="jurnal-field-error">{{ $message }}</span>@enderror @endif</label>
                            </div>
                        </section>
                    </div>
                </form>
            </article>
        @endforeach
</div>

<script>
(function () {
    const url = new URL(window.location.href);
    if (url.hash === '#formJurnalBaru') {
        url.hash = '';
        window.history.replaceState(window.history.state, '', url);
    }
})();

document.addEventListener('DOMContentLoaded', function () {
    const overlay = document.getElementById('jurnalDrawerOverlay');
    const dialog = document.getElementById('formJurnalBaru');
    const closeButton = document.getElementById('closeJurnalDrawer');
    const cancelButton = document.getElementById('cancelJurnalDialog');
    const submitButton = document.getElementById('submitJurnalDialog');
    const submitLabel = document.getElementById('submitJurnalLabel');
    const submitCheck = document.querySelector('.jurnal-submit-check');
    const submitSpinner = document.getElementById('submitJurnalSpinner');
    const formHost = document.getElementById('jurnalModalFormHost');
    const formPark = document.getElementById('jurnalFormPark');
    const modalBody = document.getElementById('jurnalModalBody');
    const summary = document.getElementById('jurnalModalSummary');
    const ringkasanRencanaAwal = summary?.innerHTML ?? '';
    const ringkasanRencanaTersembunyi = summary?.hidden ?? true;
    const title = document.getElementById('jurnalDrawerTitle');
    const createForm = document.getElementById('createJurnalForm');
    const body = document.body;
    if (!overlay || !dialog || !formHost || !createForm) return;

    body.appendChild(overlay);
    let activeForm = createForm;
    let editForm = null;
    let editArticle = null;
    let editPlaceholder = null;
    let activeTrigger = null;
    let nilaiHtmlOverflow = '';
    let nilaiOverflow = '';
    let nilaiPadding = '';
    let snapshot = '';
    let menyimpan = false;
    let tutupTimer = null;

    const daftarFokus = () => [...dialog.querySelectorAll('button:not([disabled]),a[href],input:not([disabled]):not([type="hidden"]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex="-1"])')].filter(el => el.offsetParent !== null);
    const tandaForm = form => [...new FormData(form).entries()].map(([key, value]) => key + '=' + String(value)).join('&');
    const stripHash = () => {
        const current = new URL(window.location.href);
        if (!current.hash) return;
        current.hash = '';
        window.history.replaceState(window.history.state, '', current);
    };
    const bersihkanUrl = () => {
        const current = new URL(window.location.href);
        current.hash = '';
        current.searchParams.delete('jadwal_id');
        window.history.replaceState(window.history.state, '', current);
    };
    const kunciScroll = () => {
        nilaiHtmlOverflow = document.documentElement.style.overflow;
        nilaiOverflow = body.style.overflow;
        nilaiPadding = body.style.paddingRight;
        const lebarScrollbar = window.innerWidth - document.documentElement.clientWidth;
        const paddingLama = parseFloat(window.getComputedStyle(body).paddingRight) || 0;
        document.documentElement.style.overflow = 'hidden';
        body.style.overflow = 'hidden';
        if (lebarScrollbar > 0) body.style.paddingRight = (paddingLama + lebarScrollbar) + 'px';
    };
    const pulihkanScroll = () => {
        document.documentElement.style.overflow = nilaiHtmlOverflow;
        body.style.overflow = nilaiOverflow;
        body.style.paddingRight = nilaiPadding;
    };
    const fokusAwal = () => {
        const invalid = activeForm?.querySelector('[aria-invalid="true"]');
        const first = invalid || activeForm?.querySelector('input:not([type="hidden"]):not([disabled]),select:not([disabled]),textarea:not([disabled])');
        (first || closeButton || dialog).focus();
    };
    const buka = (form, trigger = null, modeEdit = false) => {
        if (!form || menyimpan) return;
        if (tutupTimer) window.clearTimeout(tutupTimer);
        activeTrigger = trigger || document.activeElement;
        activeForm = form;
        submitButton?.setAttribute('form', form.id);
        submitButton?.setAttribute('aria-label', modeEdit ? 'Simpan perubahan jurnal' : 'Simpan jurnal');
        if (submitLabel) submitLabel.textContent = modeEdit ? 'Simpan perubahan' : 'Simpan jurnal';
        if (title) title.textContent = modeEdit ? 'Ubah jurnal layanan' : 'Tambah jurnal layanan';
        if (submitCheck) submitCheck.hidden = false;
        if (submitSpinner) submitSpinner.hidden = true;
        if (submitButton) submitButton.disabled = false;
        snapshot = tandaForm(form);
        stripHash();
        kunciScroll();
        if (modalBody) modalBody.scrollTop = 0;
        if (summary) summary.scrollTop = 0;
        form.querySelector('.jurnal-form-scroll')?.scrollTo(0, 0);
        overlay.hidden = false;
        requestAnimationFrame(() => overlay.classList.add('is-open'));
        window.setTimeout(fokusAwal, 100);
    };
    const kembalikanFormEdit = () => {
        if (!editForm) return;
        editForm.hidden = true;
        editForm.classList.add('hidden');
        if (editPlaceholder?.parentNode) editPlaceholder.replaceWith(editForm);
        if (createForm.parentNode === formPark) formHost.appendChild(createForm);
        editForm = null;
        editArticle = null;
        editPlaceholder = null;
        if (summary) {
            summary.innerHTML = ringkasanRencanaAwal;
            summary.hidden = ringkasanRencanaTersembunyi;
        }
    };
    const tutup = () => {
        if (overlay.hidden || menyimpan) return;
        if (tandaForm(activeForm) !== snapshot && !window.confirm('Perubahan belum disimpan. Tutup dialog?')) return;
        overlay.classList.remove('is-open');
        pulihkanScroll();
        bersihkanUrl();
        tutupTimer = window.setTimeout(() => {
            overlay.hidden = true;
            if (editForm) kembalikanFormEdit();
            activeForm = createForm;
            submitButton?.setAttribute('form', createForm.id);
            if (title) title.textContent = 'Tambah jurnal layanan';
            activeTrigger?.setAttribute?.('aria-expanded', 'false');
            activeTrigger?.focus?.();
        }, 220);
    };
    const bukaEdit = (form, trigger = null) => {
        if (!form || !formHost || !formPark) return;
        editForm = form;
        editArticle = form.closest('article');
        editPlaceholder = document.createComment('Posisi formulir edit');
        form.replaceWith(editPlaceholder);
        form.hidden = false;
        form.classList.remove('hidden');
        if (createForm.parentNode === formHost) formPark.appendChild(createForm);
        formHost.appendChild(form);
        const template = editArticle?.querySelector('template[data-jurnal-summary]');
        if (summary && template) {
            summary.replaceChildren(template.content.cloneNode(true));
            summary.hidden = false;
        }
        buka(form, trigger, true);
    };

    closeButton?.addEventListener('click', tutup);
    cancelButton?.addEventListener('click', tutup);
    overlay.addEventListener('click', event => { if (event.target === overlay) tutup(); });
    document.addEventListener('keydown', event => {
        if (overlay.hidden) return;
        if (event.key === 'Escape') { event.preventDefault(); tutup(); return; }
        if (event.key !== 'Tab') return;
        const focusables = daftarFokus();
        if (!focusables.length) { event.preventDefault(); dialog.focus(); return; }
        const first = focusables[0];
        const last = focusables[focusables.length - 1];
        if (event.shiftKey && (document.activeElement === first || !dialog.contains(document.activeElement))) { event.preventDefault(); last.focus(); }
        else if (!event.shiftKey && (document.activeElement === last || !dialog.contains(document.activeElement))) { event.preventDefault(); first.focus(); }
    });
    document.addEventListener('click', event => {
        const button = event.target.closest('[data-toggle-edit]');
        if (!button) return;
        const form = document.getElementById(button.getAttribute('aria-controls'));
        if (!form) return;
        button.setAttribute('aria-expanded', 'true');
        bukaEdit(form, button);
    });
    document.addEventListener('input', event => {
        const field = event.target;
        if (field.matches('[data-autogrow]')) {
            field.style.height = 'auto';
            field.style.height = Math.max(field.scrollHeight, 120) + 'px';
        }
        if (field.matches('[data-char-field]')) {
            const count = field.closest('label')?.querySelector('[data-char-count]');
            if (count) count.textContent = String(field.value.length);
        }
    });
    document.querySelectorAll('[data-autogrow]').forEach(field => {
        field.style.height = 'auto';
        field.style.height = Math.max(field.scrollHeight, 120) + 'px';
    });
    document.querySelectorAll('[data-char-field]').forEach(field => {
        const count = field.closest('label')?.querySelector('[data-char-count]');
        if (count) count.textContent = String(field.value.length);
    });
    document.querySelectorAll('[data-jurnal-form] [data-jenis-select]').forEach(select => {
        const form = select.closest('[data-jurnal-form]');
        const other = form?.querySelector('[data-jenis-lain]');
        const detail = form?.querySelector('[data-jenis-ket]');
        if (!other || !detail) return;
        const update = () => {
            const isOther = select.value === 'Lainnya';
            other.classList.toggle('hidden', !isOther);
            detail.required = isOther;
            if (!isOther) detail.value = '';
        };
        select.addEventListener('change', update);
        update();
    });
    document.addEventListener('submit', event => {
        if (event.target !== activeForm || !overlay.classList.contains('is-open')) return;
        menyimpan = true;
        if (submitButton) submitButton.disabled = true;
        if (submitLabel) submitLabel.textContent = 'Menyimpan...';
        if (submitCheck) submitCheck.hidden = true;
        if (submitSpinner) submitSpinner.hidden = false;
    });

    const autoEdit = overlay.dataset.editId ? document.getElementById('editJurnal' + overlay.dataset.editId) : null;
    if (autoEdit && overlay.dataset.autoOpen === '1') {
        const editTrigger = document.querySelector('[aria-controls="' + autoEdit.id + '"]');
        bukaEdit(autoEdit, editTrigger);
    } else if (overlay.dataset.autoOpen === '1') {
        buka(createForm);
    }

});
</script>