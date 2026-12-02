@extends('layouts.guru')
@section('title', 'Detail Perencanaan Layanan Responsif')
@section('page-title', 'Detail Perencanaan Layanan Responsif')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-teal-700">Detail perencanaan</p>
            <h2 class="mt-1 text-2xl font-extrabold text-slate-900">Perencanaan Layanan Responsif</h2>
            <p class="mt-1 text-sm text-slate-500">Informasi lengkap rencana layanan yang dipilih.</p>
        </div>
        <a href="{{ route('guru.perencanaan') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-teal-50">&larr; Kembali</a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center gap-5 border-b border-slate-200 bg-slate-50 px-6 py-6">
            <div class="flex h-16 w-16 flex-col items-center justify-center rounded-xl bg-teal-700 text-white">
                <span class="text-xl font-extrabold">{{ $jadwal->tanggal->format('d') }}</span>
                <span class="text-[11px]">{{ $jadwal->tanggal->locale('id')->translatedFormat('M Y') }}</span>
            </div>
            <div class="min-w-[220px] flex-1">
                <p class="text-xl font-extrabold text-slate-900">{{ $jadwal->siswa->nama ?? '-' }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $jadwal->siswa->kelas->nama ?? 'Kelas belum tersedia' }} &middot; NIS {{ $jadwal->siswa->nis ?? '-' }}</p>
            </div>
            @php $statusColor = match($jadwal->status) { 'terjadwal' => 'bg-blue-50 text-blue-700 border-blue-200', 'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'ditunda' => 'bg-amber-50 text-amber-700 border-amber-200', 'dibatalkan' => 'bg-red-50 text-red-700 border-red-200', default => 'bg-slate-100 text-slate-600 border-slate-200' }; @endphp
            <span class="rounded-full border px-3 py-1.5 text-xs font-bold {{ $statusColor }}">{{ ucfirst($jadwal->status) }}</span>
            <span class="rounded-full border px-3 py-1.5 text-xs font-bold {{ $jadwal->revisi_dari_id ? 'border-violet-200 bg-violet-50 text-violet-800' : 'border-slate-200 bg-slate-100 text-slate-700' }}">{{ $jadwal->revisi_dari_id ? 'Perencanaan Revisi' : ($jadwal->revisi->isNotEmpty() ? 'Perencanaan Asli · telah direvisi' : 'Perencanaan Asli') }}</span>
        </div>
        <div class="grid grid-cols-1 gap-px bg-slate-200 sm:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white p-5"><p class="text-xs font-semibold text-slate-500">Hari dan tanggal pelaksanaan</p><p class="mt-1 text-sm font-bold text-slate-800">{{ $jadwal->hari ?? $jadwal->tanggal->locale('id')->translatedFormat('l') }}, {{ $jadwal->tanggal->locale('id')->translatedFormat('d F Y') }}</p>@if($jadwal->revisi_dari_id)<p class="mt-1 text-xs text-slate-500">Tanggal awal: {{ ($jadwal->tanggal_awal ?? $jadwal->revisiDari?->tanggal ?? $jadwal->tanggal)->format('d/m/Y') }} · hasil revisi: {{ $jadwal->tanggal->format('d/m/Y') }}</p>@endif</div>
            <div class="bg-white p-5"><p class="text-xs font-semibold text-slate-500">Jam</p><p class="mt-1 text-sm font-bold text-slate-800">{{ substr($jadwal->jam, 0, 5) }}</p></div>
            <div class="bg-white p-5"><p class="text-xs font-semibold text-slate-500">Jenis layanan</p><p class="mt-1 text-sm font-bold text-slate-800">{{ $jadwal->jenis_layanan }}</p>@if($jadwal->jenis_layanan === 'Lainnya')<p class="mt-1 text-sm text-slate-600">{{ $jadwal->jenis_layanan_ket }}</p>@endif</div>
            <div class="bg-white p-5"><p class="text-xs font-semibold text-slate-500">Tempat / ruangan</p><p class="mt-1 text-sm font-bold text-slate-800">{{ $jadwal->tempat ?: '-' }}</p></div>
        </div>
        <div class="border-t border-slate-200 px-6 py-6">
            <form action="{{ route('guru.perencanaan.status', $jadwal->id) }}" method="POST" class="flex flex-wrap items-end gap-3">
                @csrf
                <label class="min-w-[220px] flex-1 text-sm font-semibold text-slate-700">Perbarui status
                    <select name="status" required class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5">
                        @foreach(['terjadwal' => 'Terjadwal', 'selesai' => 'Selesai', 'ditunda' => 'Ditunda', 'dibatalkan' => 'Dibatalkan'] as $value => $label)
                            <option value="{{ $value }}" @selected($jadwal->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="rounded-lg bg-teal-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-teal-800">Simpan status</button>
            </form>
        </div>
        @if($jadwal->keterangan)
            <div class="border-t border-slate-200 px-6 py-6"><p class="text-xs font-semibold text-slate-500">Catatan</p><p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $jadwal->keterangan }}</p></div>
        @endif
    </div>
    @if(!$jadwal->jurnal && $jadwal->status !== 'dibatalkan' && $jadwal->tanggal->toDateString() !== now('Asia/Jakarta')->toDateString() && $jadwal->revisi->isEmpty())
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-red-800">
            <p class="font-extrabold">Tanggal Perencanaan Tidak Sesuai</p>
            <p class="mt-1 text-sm">Pengisian jurnal terkunci sampai tanggal pelaksanaan disesuaikan dengan hari ini. Catatan awal tetap disimpan sebagai arsip.</p>
            <a href="{{ route('guru.perencanaan', ['edit' => $jadwal->id]) }}" class="mt-3 inline-flex rounded-lg bg-amber-600 px-4 py-2 text-sm font-bold text-white">Edit Perencanaan</a>
        </div>
    @endif
</div>
@endsection
