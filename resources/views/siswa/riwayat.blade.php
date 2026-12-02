@extends('layouts.siswa')
@section('title', 'Riwayat Layanan')
@section('page-title', 'Riwayat Layanan')

@section('content')
@php
    $kelompokBulan = $riwayatPage->getCollection()->groupBy(fn ($item) => $item['tanggal']?->format('Y-m') ?? 'tanpa-tanggal');
@endphp
<div class="student-portal-list space-y-5">
    <x-siswa.page-hero title="Riwayat Layanan" subtitle="Catatan layanan bimbingan konseling yang sudah kamu terima." />

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 {{ $riwayatStats['jenis_terbanyak'] ? 'lg:grid-cols-3' : '' }}" aria-label="Ringkasan riwayat layanan">
        <article class="rounded-2xl border border-[#D3E0DF] bg-white p-5 shadow-sm" data-reveal style="--i:1"><p class="text-xs font-extrabold uppercase tracking-wide text-[#56706E]">Total layanan</p><p class="mt-2 text-3xl font-extrabold tabular-nums text-[#0F5C59]">{{ $riwayatStats['total'] }}</p><p class="mt-1 text-xs text-[#56706E]">Semua layanan yang sudah selesai</p></article>
        <article class="rounded-2xl border border-[#D3E0DF] bg-white p-5 shadow-sm" data-reveal style="--i:2"><p class="text-xs font-extrabold uppercase tracking-wide text-[#56706E]">Layanan terakhir</p><p class="mt-2 text-xl font-extrabold text-[#0B2624]">{{ $riwayatStats['terakhir']?->translatedFormat('d M Y') ?? 'Belum ada' }}</p><p class="mt-1 text-xs text-[#56706E]">Tanggal layanan terbaru</p></article>
        @if($riwayatStats['jenis_terbanyak'])<article class="rounded-2xl border border-[#D3E0DF] bg-white p-5 shadow-sm" data-reveal style="--i:3"><p class="text-xs font-extrabold uppercase tracking-wide text-[#56706E]">Jenis paling sering</p><p class="mt-2 break-words text-lg font-extrabold text-[#0F5C59]">{{ $riwayatStats['jenis_terbanyak'] }}</p><p class="mt-1 text-xs text-[#56706E]">Berdasarkan riwayat layananmu</p></article>@endif
    </section>

    <section id="daftar-riwayat" class="overflow-hidden rounded-[20px] border border-[#D3E0DF] bg-white shadow-sm" data-reveal style="--i:4" aria-labelledby="history-list-title">
        <header class="border-b border-[#DCE7E5] bg-[#FBFDFC] p-4 sm:px-5">
            <h2 id="history-list-title" class="text-lg font-extrabold text-[#0B2624]">Riwayat layananmu</h2>
            <p class="mt-1 text-xs text-[#56706E]">Lihat kembali layanan yang sudah dilaksanakan oleh Guru BK.</p>
            <form action="{{ route('siswa.riwayat') }}" method="GET" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto_auto] sm:items-end">
                <div><label for="filter-jenis" class="mb-1 block text-xs font-bold text-[#365B58]">Jenis layanan</label><select id="filter-jenis" name="jenis" class="min-h-10 w-full rounded-xl border border-[#D3E0DF] bg-white px-3 text-sm text-[#183B38] focus:border-[#16827D] focus:outline-none focus:ring-4 focus:ring-[#D8ECE9]"><option value="">Semua jenis</option>@foreach($jenisOptions as $jenis)<option value="{{ $jenis }}" @selected($filterJenis === $jenis)>{{ $jenis }}</option>@endforeach</select></div>
                <div><label for="filter-bulan" class="mb-1 block text-xs font-bold text-[#365B58]">Bulan</label><select id="filter-bulan" name="bulan" class="min-h-10 w-full rounded-xl border border-[#D3E0DF] bg-white px-3 text-sm text-[#183B38] focus:border-[#16827D] focus:outline-none focus:ring-4 focus:ring-[#D8ECE9]"><option value="">Semua bulan</option>@foreach($bulanOptions as $bulan)<option value="{{ $bulan }}" @selected($filterBulan === $bulan)>{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $bulan)->locale('id')->translatedFormat('F Y') }}</option>@endforeach</select></div>
                <button type="submit" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl bg-[#0F5C59] px-4 text-sm font-bold text-white transition hover:bg-[#16827D] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#16827D]"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16l-6 7v6l-4 2v-8z"/></svg>Terapkan</button>
                <a href="{{ route('siswa.riwayat') }}#daftar-riwayat" class="inline-flex min-h-10 items-center justify-center rounded-xl border border-[#C7D8D6] bg-white px-4 text-sm font-bold text-[#365B58] hover:bg-[#F3F8F8] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#16827D]">Reset</a>
            </form>
        </header>

        @if($riwayatPage->count())
            <div class="p-4 sm:p-6">
                @foreach($kelompokBulan as $bulan => $items)
                    <section class="{{ !$loop->first ? 'mt-7' : '' }}" aria-label="{{ $bulan === 'tanpa-tanggal' ? 'Tanggal belum tersedia' : \Illuminate\Support\Carbon::createFromFormat('Y-m', $bulan)->locale('id')->translatedFormat('F Y') }}">
                        <h3 class="mb-4 flex items-center gap-2 text-sm font-extrabold uppercase tracking-wide text-[#0F5C59]"><span class="h-2 w-2 rounded-full bg-[#E8BF52]" aria-hidden="true"></span>{{ $bulan === 'tanpa-tanggal' ? 'Tanggal belum tersedia' : \Illuminate\Support\Carbon::createFromFormat('Y-m', $bulan)->locale('id')->translatedFormat('F Y') }}</h3>
                        <div class="relative ml-4 space-y-4 border-l-2 border-[#C5E0DC] pl-6 sm:ml-5 sm:pl-8">
                            @foreach($items as $r)
                                <article class="relative rounded-2xl border border-[#DCE7E5] bg-white p-4 shadow-[0_4px_18px_rgba(15,92,89,.04)] transition hover:border-[#B3D9D4] hover:shadow-sm sm:p-5">
                                    <span class="absolute -left-[2.03rem] top-5 h-3 w-3 rounded-full border-[3px] border-white bg-[#16827D] ring-2 ring-[#B3D9D4] sm:-left-[2.53rem]" aria-hidden="true"></span>
                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                                        <x-siswa.date-tile :date="$r['tanggal']" size="small" />
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2"><h4 class="break-words text-base font-extrabold text-[#0B2624]">{{ $r['jenis'] }}</h4><x-siswa.status-badge :status="$r['status']" /></div>
                                            <p class="mt-1 text-sm font-semibold text-[#365B58]">{{ $r['tanggal']?->translatedFormat('l, d F Y') ?? 'Tanggal belum tersedia' }}</p>
                                            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-[#56706E]">
                                                <span class="inline-flex items-center gap-1.5"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 text-[#0F5C59]"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" d="M5 21a7 7 0 0114 0"/></svg>{{ $r['guru'] }}</span>
                                                <span class="inline-flex items-center rounded-full border border-[#D3E6E3] bg-[#F1F8F7] px-2.5 py-1 font-bold text-[#365B58]">Sumber: {{ $r['sumber'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
            @if($riwayatPage->hasPages())<div class="border-t border-[#E8F0EF] px-4 py-4 sm:px-6">{{ $riwayatPage->onEachSide(1)->links() }}</div>@endif
        @else
            <div class="px-5 py-12 text-center"><span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EEF7F6] text-[#0F5C59]"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2Z"/></svg></span><h3 class="mt-3 font-extrabold text-[#183B38]">Belum ada riwayat layanan.</h3><p class="mx-auto mt-1 max-w-lg text-sm text-[#56706E]">Riwayat akan muncul setelah layananmu dilaksanakan oleh Guru BK.</p></div>
        @endif
    </section>
</div>
@endsection
