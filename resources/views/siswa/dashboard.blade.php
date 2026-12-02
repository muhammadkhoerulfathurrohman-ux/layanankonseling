@extends('layouts.siswa')
@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard Siswa')

@section('content')
@once
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&display=swap">
@endonce
<div class="space-y-6">
    <section class="relative isolate overflow-hidden rounded-[22px] border border-[#C7D8D6] bg-white shadow-[0_1px_2px_rgba(15,92,89,.05),0_20px_48px_-28px_rgba(15,92,89,.28)]">
        <div class="relative overflow-hidden bg-[linear-gradient(90deg,transparent,rgba(232,191,82,.65),transparent)_top/100%_1px_no-repeat,radial-gradient(480px_circle_at_92%_16%,rgba(22,130,125,.10),transparent_66%),linear-gradient(135deg,#fff_0%,#F5FBFA_56%,#EAF5F3_100%)] px-6 py-7 sm:px-8">
            <div class="pointer-events-none absolute -right-28 -top-36 -z-10 h-96 w-96 rounded-full bg-[repeating-radial-gradient(circle,transparent_0_69px,rgba(22,130,125,.09)_69px_70px)]" aria-hidden="true"></div>
            <p class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[.14em] text-[#0F5C59]"><span class="inline-block h-[3px] w-4 rounded-full bg-gradient-to-r from-[#0F5C59] to-[#E8BF52]" aria-hidden="true"></span>Portal Siswa</p>
            <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-[#0B2624] sm:text-3xl" style="font-family:'Bricolage Grotesque','Manrope',sans-serif;">Selamat Datang, {{ $siswa->nama }}</h2>
            <p class="mt-2 max-w-2xl text-sm text-[#5C7776]">Pantau informasi layanan bimbingan dan konseling Anda melalui halaman ini.</p>
        </div>
        <div class="grid gap-4 border-t border-[#DCE7E5] bg-[#FBFDFC] px-6 py-4 sm:grid-cols-2 sm:px-8">
            <div><p class="text-[11px] font-bold uppercase tracking-wider text-[#62807F]">NIS</p><p class="mt-0.5 font-extrabold text-[#0B2624] tabular-nums">{{ $siswa->nis }}</p></div>
            <div><p class="text-[11px] font-bold uppercase tracking-wider text-[#62807F]">Kelas</p><p class="mt-0.5 font-extrabold text-[#0B2624]">{{ $siswa->kelas->nama ?? 'Belum tersedia' }}</p></div>
        </div>
    </section>

    <section aria-labelledby="akses-cepat-heading">
        <div class="mb-4"><h2 id="akses-cepat-heading" class="text-lg font-extrabold text-[#0B2624]">Akses Cepat</h2><p class="mt-1 text-sm text-[#62807F]">Buka fitur yang tersedia untuk akun siswa.</p></div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <a href="{{ route('siswa.profil') }}" class="rounded-2xl border border-[#D3E0DF] bg-white p-5 shadow-sm transition hover:border-[#16827D]">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EEF7F6] text-[#0F5C59]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0 1 16 0"/></svg></span><h3 class="mt-4 font-bold text-[#0B2624]">Profil</h3><p class="mt-1 text-xs text-[#62807F]">Lihat informasi akun</p>
            </a>
            <a href="{{ route('siswa.jadwal') }}" class="rounded-2xl border border-[#D3E0DF] bg-white p-5 shadow-sm transition hover:border-[#16827D]">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EEF7F6] text-[#0F5C59]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/></svg></span><h3 class="mt-4 font-bold text-[#0B2624]">Jadwal</h3><p class="mt-1 text-xs text-[#62807F]">Lihat jadwal layanan</p>
            </a>
            <a href="{{ route('siswa.status') }}" class="rounded-2xl border border-[#D3E0DF] bg-white p-5 shadow-sm transition hover:border-[#16827D]">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EEF7F6] text-[#0F5C59]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg></span><h3 class="mt-4 font-bold text-[#0B2624]">Status Layanan</h3><p class="mt-1 text-xs text-[#62807F]">Pantau permohonan layanan</p>
            </a>
            <a href="{{ route('siswa.riwayat') }}" class="rounded-2xl border border-[#D3E0DF] bg-white p-5 shadow-sm transition hover:border-[#16827D]">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EEF7F6] text-[#0F5C59]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 1 0 2.64-6.36L3 8m0-5v5h5m4-1v5l3 2"/></svg></span><h3 class="mt-4 font-bold text-[#0B2624]">Riwayat</h3><p class="mt-1 text-xs text-[#62807F]">Lihat layanan yang selesai</p>
            </a>
            <a href="{{ route('siswa.profil') }}#keamanan" class="rounded-2xl border border-[#D3E0DF] bg-white p-5 shadow-sm transition hover:border-[#16827D]">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EEF7F6] text-[#0F5C59]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><rect x="4" y="10" width="16" height="11" rx="2"/><path stroke-linecap="round" d="M8 10V7a4 4 0 1 1 8 0v3"/></svg></span><h3 class="mt-4 font-bold text-[#0B2624]">Ubah Password</h3><p class="mt-1 text-xs text-[#62807F]">Atur keamanan akun</p>
            </a>
        </div>
    </section>

    <section aria-labelledby="ringkasan-heading">
        <h2 id="ringkasan-heading" class="mb-4 text-lg font-extrabold text-[#0B2624]">Ringkasan</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <article class="rounded-2xl border border-[#D3E0DF] bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase tracking-wide text-[#62807F]">Layanan Terakhir</p>@if($ringkasan['layanan_terakhir'])<p class="mt-2 font-bold capitalize text-[#0B2624]">{{ $ringkasan['layanan_terakhir']->status }}</p><p class="mt-1 text-xs text-[#62807F]">{{ $ringkasan['layanan_terakhir']->kategori }} · {{ $ringkasan['layanan_terakhir']->created_at->format('d/m/Y') }}</p>@else<p class="mt-2 text-sm text-[#62807F]">Belum ada data layanan.</p>@endif</article>
            <article class="rounded-2xl border border-[#D3E0DF] bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase tracking-wide text-[#62807F]">Jumlah Riwayat Layanan</p><p class="mt-2 text-2xl font-extrabold text-[#0F5C59]">{{ $ringkasan['jumlah_layanan'] }}</p><p class="mt-1 text-xs text-[#62807F]">Data layanan pada akun Anda</p></article>
            <article class="rounded-2xl border border-[#D3E0DF] bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase tracking-wide text-[#62807F]">Jadwal Tersedia</p><p class="mt-2 text-2xl font-extrabold text-[#0F5C59]">{{ $ringkasan['jadwal_tersedia'] }}</p><p class="mt-1 text-xs text-[#62807F]">Jadwal mendatang untuk Anda</p></article>
        </div>
    </section>

    <section class="rounded-2xl border border-[#D3E0DF] bg-white p-6 shadow-sm" aria-labelledby="jadwal-terdekat-heading">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3"><div><h2 id="jadwal-terdekat-heading" class="font-extrabold text-[#0B2624]">Jadwal Layanan Mendatang</h2><p class="mt-1 text-sm text-[#62807F]">Jadwal yang tercatat untuk akun Anda.</p></div><a href="{{ route('siswa.jadwal') }}" class="text-sm font-bold text-[#0F5C59] hover:underline">Lihat semua</a></div>
        <div class="space-y-3">
            @forelse($jadwalsTerdekat as $jadwal)
                <div class="flex flex-wrap items-center gap-4 rounded-xl border border-[#E8F0EF] p-4">
                    <div class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl bg-[#0F5C59] text-white"><span class="font-extrabold leading-none">{{ $jadwal->tanggal->format('d') }}</span><span class="mt-1 text-[10px] uppercase">{{ $jadwal->tanggal->format('M') }}</span></div>
                    <div class="min-w-0 flex-1"><p class="font-bold text-[#0B2624]">{{ $jadwal->jenis_layanan }}</p><p class="mt-1 text-xs text-[#62807F]">{{ $jadwal->tanggal->locale('id')->translatedFormat('l, d F Y') }} · {{ substr($jadwal->jam, 0, 5) }} · {{ $jadwal->tempat }}</p></div>
                    <span class="rounded-full bg-[#EEF7F6] px-3 py-1 text-xs font-bold text-[#0F5C59]">Terjadwal</span>
                </div>
            @empty
                <p class="rounded-xl bg-[#F4F8F8] px-4 py-6 text-center text-sm text-[#62807F]">Belum ada jadwal layanan mendatang.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
