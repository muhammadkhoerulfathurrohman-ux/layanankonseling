@extends('layouts.siswa')
@section('title', 'Status Layanan')
@section('page-title', 'Status Layanan')

@section('content')
<div class="student-portal-list space-y-6">
    <x-siswa.page-hero eyebrow="PORTAL SISWA · STATUS" title="Status Layanan" subtitle="Pantau perkembangan pengajuan dan pelaksanaan layanan bimbingan konselingmu." />

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Ringkasan status layanan">
        <article class="rounded-2xl border border-[#EBD3A0] bg-white p-5 shadow-[0_1px_2px_rgba(15,92,89,.04),0_12px_28px_-20px_rgba(15,92,89,.25)]" data-reveal style="--i:1">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[#7A4E08]">Menunggu</span>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FBEFD5] text-[#94600D]">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" class="h-5 w-5"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold tabular-nums text-[#0B2624]">{{ $counts['menunggu'] }}</p>
            <p class="mt-1 text-xs text-[#5C7776]">Menunggu peninjauan Guru BK</p>
        </article>

        <article class="rounded-2xl border border-[#DCE7E5] bg-white p-5 shadow-[0_1px_2px_rgba(15,92,89,.04),0_12px_28px_-20px_rgba(15,92,89,.25)]" data-reveal style="--i:2">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[#365B58]">Diproses</span>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EEF7F6] text-[#0F5C59]">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3M4.93 4.93l2.12 2.12m9.9 9.9 2.12 2.12M3 12h3m12 0h3M4.93 19.07l2.12-2.12m9.9-9.9 2.12-2.12"/></svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold tabular-nums text-[#0B2624]">{{ $counts['diproses'] }}</p>
            <p class="mt-1 text-xs text-[#5C7776]">Sedang dalam tindak lanjut</p>
        </article>

        <article class="rounded-2xl border border-[#B3D9D4] bg-white p-5 shadow-[0_1px_2px_rgba(15,92,89,.04),0_12px_28px_-20px_rgba(15,92,89,.25)]" data-reveal style="--i:3">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[#0F5C59]">Selesai</span>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#DFF2EF] text-[#0F6B66]">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" class="h-5 w-5"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold tabular-nums text-[#0F5C59]">{{ $counts['selesai'] }}</p>
            <p class="mt-1 text-xs text-[#5C7776]">Layanan telah diselesaikan</p>
        </article>
    </section>

    <section class="overflow-hidden rounded-[20px] border border-[#DCE7E5] bg-white shadow-[0_1px_2px_rgba(15,92,89,.04),0_14px_32px_-20px_rgba(15,92,89,.24)]" data-reveal style="--i:4" aria-labelledby="daftar-status-title">
        <header class="border-b border-[#E8F0EF] bg-[#FBFDFC] px-5 py-4 sm:px-6">
            <h3 id="daftar-status-title" class="text-lg font-extrabold text-[#0B2624]" style="font-family:'Bricolage Grotesque','Manrope',sans-serif;">Daftar Layanan Saya</h3>
            <p class="mt-0.5 text-xs text-[#5C7776]">Catatan pengajuan dan status penanganan layanan BK Anda.</p>
        </header>
        <div class="divide-y divide-[#EEF4F3]">
            @forelse($layanans as $l)
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 transition hover:bg-[#F7FBFA] sm:px-6">
                    <div class="min-w-0">
                        <p class="font-extrabold text-[#0B2624]">{{ $l->kategori }}</p>
                        <p class="mt-1 text-xs text-[#5C7776]">Diajukan {{ $l->created_at->format('d M Y') }} &bull; Guru BK: <span class="font-semibold text-[#364F4E]">{{ $l->guruBk->nama ?? 'Belum ditugaskan' }}</span></p>
                    </div>
                    @if($l->status === 'menunggu')
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#EBD3A0] bg-[#FBEFD5] px-3 py-1 text-xs font-bold text-[#94600D]"><span class="h-1.5 w-1.5 rounded-full bg-[#D99A2B]" aria-hidden="true"></span>Menunggu</span>
                    @elseif($l->status === 'diproses')
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#BFD8DE] bg-[#E6F0F2] px-3 py-1 text-xs font-bold text-[#24566A]"><span class="h-1.5 w-1.5 rounded-full bg-[#24566A]" aria-hidden="true"></span>Diproses</span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#B3D9D4] bg-[#DFF2EF] px-3 py-1 text-xs font-bold text-[#0F6B66]"><span class="h-1.5 w-1.5 rounded-full bg-[#16827D]" aria-hidden="true"></span>Selesai</span>
                    @endif
                </div>
            @empty
                <div class="px-5 py-12 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EEF7F6] text-[#0F5C59]">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2Z"/></svg>
                    </span>
                    <p class="mt-3 font-extrabold text-[#183B38]">Belum ada layanan</p>
                    <p class="mt-1 text-sm text-[#5C7776]">Daftar pengajuan dan status layananmu akan tampil di sini.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
