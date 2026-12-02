@extends('layouts.guru')
@section('title', 'Kelola Data Kasus')
@section('page-title', 'Kelola Data Kasus')

@section('content')
<style>
    /* Gaya halaman kasus disamakan dengan perencanaan & jurnal */
    .ks { --ease-out: cubic-bezier(.22, 1, .36, 1); --teal-50: #EEF7F6; --line: #DCE7E5; --shadow-rest: 0 1px 2px rgba(15,92,89,.05), 0 10px 30px -14px rgba(15,92,89,.20); }
    @keyframes ks-rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    @keyframes ks-row  { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    @keyframes ks-orb  { 0%, 100% { transform: translate3d(0,0,0) scale(1); } 50% { transform: translate3d(-24px,14px,0) scale(1.08); } }
    @keyframes ks-ring { 0% { box-shadow: 0 0 0 0 rgba(22,130,125,.28); } 100% { box-shadow: 0 0 0 14px rgba(22,130,125,0); } }
    .ks [data-reveal] { animation: ks-rise .7s var(--ease-out) backwards; animation-delay: calc(var(--i, 0) * 85ms); }
    .ks .dash-card { position: relative; background: #fff; border: 1px solid var(--line); border-radius: 20px; box-shadow: var(--shadow-rest); }

    /* Kepala */
    .ks .ks-hero { position: relative; isolation: isolate; overflow: hidden; border-radius: 20px; color: #fff; box-shadow: 0 24px 50px -24px rgba(5,47,45,.65); }
    .ks .ks-hero > div, .ks .ks-hero > a { position: relative; z-index: 1; }
    .ks .ks-hero::before { content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none;
        background: linear-gradient(90deg, transparent, rgba(232,191,82,.6), transparent) top / 100% 1px no-repeat,
            radial-gradient(60% 120% at 100% 0%, rgba(232,191,82,.20), transparent 60%),
            radial-gradient(50% 100% at 0% 100%, rgba(22,130,125,.45), transparent 65%),
            linear-gradient(135deg, #052F2D 0%, #0A4744 55%, #0F5C59 100%); }
    .ks .ks-hero::after { content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none; opacity: .07;
        background-image: linear-gradient(rgba(255,255,255,.8) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.8) 1px, transparent 1px);
        background-size: 48px 48px; -webkit-mask-image: linear-gradient(100deg, transparent 25%, #000 100%); mask-image: linear-gradient(100deg, transparent 25%, #000 100%); }
    .ks .ks-orb { position: absolute; right: -70px; top: -90px; width: 280px; height: 280px; border-radius: 50%; pointer-events: none; z-index: 0;
        background: radial-gradient(circle at 35% 35%, rgba(243,215,117,.32), rgba(243,215,117,0) 70%); animation: ks-orb 14s ease-in-out infinite; }
    .ks .ks-eyebrow { display: inline-flex; align-items: center; gap: .5rem; border-radius: 999px; padding: .25rem .75rem; font-size: .8125rem; font-weight: 600; color: #F3D775; background: rgba(232,191,82,.16); border: 1px solid rgba(232,191,82,.28); }
    .ks .ks-eyebrow i { width: 6px; height: 6px; border-radius: 50%; background: #F3D775; }
    .ks .ks-cta { display: inline-flex; align-items: center; gap: .5rem; padding: .7rem 1.25rem; border-radius: 12px; font-size: .875rem; font-weight: 700; color: #3A2A10;
        background: linear-gradient(135deg, #F3D775, #D99A2B); box-shadow: 0 10px 22px -12px rgba(217,154,43,.8); transition: transform .3s var(--ease-out), filter .25s ease, box-shadow .3s ease; }
    .ks .ks-cta svg { transition: transform .4s var(--ease-out); }
    .ks .ks-cta:hover { transform: translateY(-2px); filter: brightness(1.06); }
    .ks .ks-cta:hover svg { transform: rotate(90deg) scale(1.15); }

    /* Filter status */
    .ks .ks-pill { display: inline-flex; align-items: center; gap: .5rem; padding: .5rem 1rem; border-radius: 999px; font-size: .8125rem; font-weight: 700; color: #4A6665; background: #fff; border: 1px solid #D3E0DF;
        transition: transform .3s var(--ease-out), background-color .25s ease, border-color .25s ease, color .25s ease, box-shadow .3s ease; }
    .ks .ks-pill::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; opacity: .55; }
    .ks .ks-pill:hover { transform: translateY(-2px); border-color: #16827D; color: #0F5C59; }
    .ks .ks-pill.is-active { color: #fff; border-color: transparent; background: linear-gradient(135deg, #16827D, #0F5C59); box-shadow: 0 10px 22px -12px rgba(15,92,89,.7); }
    .ks .ks-pill.is-active::before { background: #F3D775; opacity: 1; }

    /* Tabel */
    .ks .ks-thead { background: linear-gradient(135deg, #052F2D, #0A4744 55%, #0F5C59); box-shadow: inset 0 -2px 0 rgba(232,191,82,.55); }
    .ks .ks-thead th { font-size: .75rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #D8ECE9; }
    .ks .ks-row { animation: ks-row .5s var(--ease-out) backwards; animation-delay: calc(var(--r, 0) * 50ms + 200ms); transition: background-color .25s ease; border-bottom: 1px solid #E8F0EF; }
    .ks .ks-row td:first-child { transition: box-shadow .3s var(--ease-out); }
    .ks .ks-row:hover { background-color: var(--teal-50); }
    .ks .ks-row:hover td:first-child { box-shadow: inset 3px 0 0 #16827D; }

    /* Badge */
    .ks .ks-st { display: inline-flex; align-items: center; gap: .4rem; border-radius: 999px; border: 1px solid; padding: .3rem .75rem; font-size: .75rem; font-weight: 700; }
    .ks .ks-st::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .ks .ks-st--review { background: #E6F0F2; color: #24566A; border-color: #BFD8DE; }
    .ks .ks-st--done   { background: #DFF2EF; color: #0F6B66; border-color: #B3D9D4; }
    .ks .ks-type { display: inline-flex; align-items: center; border-radius: 999px; padding: .3rem .75rem; font-size: .75rem; font-weight: 700; background: #FBEFD5; color: #94600D; border: 1px solid #F1DCA6; }

    /* Tombol aksi */
    .ks .ks-act { display: inline-flex; align-items: center; gap: .35rem; padding: .4rem .75rem; border-radius: 10px; font-size: .75rem; font-weight: 700; border: 1px solid transparent; cursor: pointer;
        transition: transform .3s var(--ease-out), background-color .25s ease, border-color .25s ease, color .25s ease, box-shadow .3s ease; }
    .ks .ks-act svg { transition: transform .35s var(--ease-out); }
    .ks .ks-act:hover { transform: translateY(-2px); }
    .ks .ks-act:hover svg { transform: scale(1.18); }
    .ks .ks-act--view { color: #fff; background: linear-gradient(135deg, #16827D, #0F5C59); box-shadow: 0 8px 16px -10px rgba(15,92,89,.7); }
    .ks .ks-act--edit { color: #0F5C59; background: #fff; border-color: #B3D9D4; }
    .ks .ks-act--edit:hover { background: var(--teal-50); border-color: #16827D; }
    .ks .ks-act--del  { color: #B42318; background: #fff; border-color: #F8CACA; }
    .ks .ks-act--del:hover { background: #B42318; color: #fff; border-color: #B42318; }

    /* Kosong */
    .ks .ks-empty-icon { display: flex; height: 3.25rem; width: 3.25rem; margin: 0 auto .75rem; align-items: center; justify-content: center; border-radius: 50%; background: #D6ECE9; color: #0F5C59; animation: ks-ring 2.4s ease-out infinite; }

    @media (prefers-reduced-motion: reduce) { .ks *, .ks *::before, .ks *::after { animation: none !important; transition-duration: .01ms !important; } }
</style>

<div class="ks space-y-6">
<div data-reveal style="--i: 0;" class="ks-hero px-6 lg:px-8 py-7 flex flex-wrap justify-between items-center gap-4">
    <span class="ks-orb" aria-hidden="true"></span>
    <div>
        <span class="ks-eyebrow"><i></i>Data kasus</span>
        <h2 class="text-2xl lg:text-3xl font-extrabold leading-tight text-white mt-2">Kelola Data Kasus</h2>
        <p class="text-sm text-green-100/90 mt-2">Catat kasus siswa dan tindak lanjutnya. Hanya Guru BK yang dapat mengakses.</p>
    </div>
    <a href="{{ route('guru.kasus.create') }}" class="ks-cta"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>Catat Kasus</a>
</div>

<!-- Filter Status -->
<div data-reveal style="--i: 1;" class="flex flex-wrap gap-2">
    <a href="{{ route('guru.kasus.index') }}" class="ks-pill {{ !request('status') ? 'is-active' : '' }}">Semua</a>
    <a href="{{ route('guru.kasus.index', ['status' => 'diproses']) }}" class="ks-pill {{ request('status') === 'diproses' ? 'is-active' : '' }}">Ditinjau</a>
    <a href="{{ route('guru.kasus.index', ['status' => 'selesai']) }}" class="ks-pill {{ request('status') === 'selesai' ? 'is-active' : '' }}">Selesai</a>
</div>

<div data-reveal style="--i: 2;" class="dash-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="ks-thead text-left">
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Siswa</th>
                    <th class="p-4">Jenis Kasus</th>
                    <th class="p-4">Deskripsi</th>
                    <th class="p-4">Tindak Lanjut</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kasus as $k)
                    <tr style="--r: {{ min($loop->index, 10) }};" class="ks-row align-top">
                        <td class="p-4 font-semibold text-gray-800 whitespace-nowrap">{{ $k->tanggal->format('d M Y') }}</td>
                        <td class="p-4">
                            <p class="font-bold text-gray-800">{{ $k->siswa->nama ?? '-' }}</p>
                            <p class="text-xs text-gray-500">{{ $k->siswa->kelas->nama ?? '-' }} • NIS {{ $k->siswa->nis ?? '-' }}</p>
                        </td>
                        <td class="p-4"><span class="ks-type">{{ $k->jenis_kasus }}</span></td>
                        <td class="p-4 text-gray-600 max-w-xs">{{ \Illuminate\Support\Str::limit($k->deskripsi, 70) }}</td>
                        <td class="p-4 text-gray-600 max-w-xs">{{ $k->tindak_lanjut ? \Illuminate\Support\Str::limit($k->tindak_lanjut, 70) : '-' }}</td>
                        <td class="p-4">
                            @if($k->status === 'diproses')<span class="ks-st ks-st--review">Ditinjau</span>
                            @else<span class="ks-st ks-st--done">Selesai</span>@endif
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <a href="{{ route('guru.kasus.show', $k->id) }}" class="ks-act ks-act--view"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>Lihat</a>
                            <a href="{{ route('guru.kasus.edit', $k->id) }}" class="ks-act ks-act--edit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>Edit</a>
                            <form action="{{ route('guru.kasus.destroy', $k->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kasus ini?')">
                                @csrf @method('DELETE')
                                <button class="ks-act ks-act--del" aria-label="Hapus kasus" title="Hapus kasus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0l1 14h8l1-14M10 11v6m4-6v6"/></svg></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-12 text-center text-gray-500"><span class="ks-empty-icon" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5h6m-7 4h8m-8 4h8m-8 4h5M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg></span>Belum ada data kasus.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>
@endsection