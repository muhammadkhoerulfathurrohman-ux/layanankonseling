@extends('layouts.guru')
@section('title', 'Detail Kasus')
@section('page-title', 'Detail Kasus')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">

        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <h2 class="text-xl font-bold text-gray-800">📋 Detail Kasus Siswa</h2>
            <div class="flex gap-2">
                <a href="{{ route('guru.kasus.edit', $kasus->id) }}" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-bold">✏️ Edit</a>
                <a href="{{ route('guru.kasus.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50">← Kembali</a>
            </div>
        </div>

        <!-- Info Siswa -->
        <div class="bg-green-50 border border-green-200 rounded-2xl p-5 mb-6 flex items-center gap-4">
            <div class="w-14 h-14 bg-green-700 text-white rounded-2xl flex items-center justify-center text-xl font-extrabold">
                {{ strtoupper(substr($kasus->siswa->nama ?? 'S', 0, 1)) }}
            </div>
            <div>
                <p class="font-extrabold text-gray-800">{{ $kasus->siswa->nama ?? '-' }}</p>
                <p class="text-sm text-gray-600">NIS {{ $kasus->siswa->nis ?? '-' }} • {{ $kasus->siswa->kelas->nama ?? '-' }}</p>
            </div>
            <div class="ml-auto">
                @if($kasus->status === 'diproses')<span class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">🔍 Ditinjau</span>
                @elseif($kasus->status === 'selesai')<span class="px-3 py-1.5 bg-green-100 text-green-700 rounded-full text-xs font-bold">✅ Selesai</span>
                @else<span class="px-3 py-1.5 bg-green-100 text-green-700 rounded-full text-xs font-bold">✅ Selesai</span>@endif
            </div>
        </div>

        <div class="space-y-4 text-sm">
            <div class="flex justify-between border-b border-gray-100 pb-3">
                <span class="text-gray-500 font-semibold">Jenis Kasus</span>
                <span class="font-bold text-red-600">{{ $kasus->jenis_kasus }}</span>
            </div>
            <div class="flex justify-between border-b border-gray-100 pb-3">
                <span class="text-gray-500 font-semibold">Tanggal Kejadian</span>
                <span class="font-bold text-gray-800">{{ $kasus->tanggal->format('d M Y') }}</span>
            </div>
            <div class="flex justify-between border-b border-gray-100 pb-3">
                <span class="text-gray-500 font-semibold">Guru BK Penanggung Jawab</span>
                <span class="font-bold text-gray-800">{{ $kasus->guruBk->nama ?? 'Belum ditugaskan' }}</span>
            </div>
            <div>
                <p class="text-gray-500 font-semibold mb-2">Deskripsi / Kronologi</p>
                <p class="bg-gray-50 rounded-xl p-4 text-gray-700 leading-relaxed">{{ $kasus->deskripsi }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-semibold mb-2">Tindak Lanjut</p>
                <p class="bg-green-50 border-l-4 border-green-600 rounded-r-xl p-4 text-gray-700 leading-relaxed">
                    {{ $kasus->tindak_lanjut ?? 'Belum ada tindak lanjut.' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
