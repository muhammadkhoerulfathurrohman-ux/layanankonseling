@extends('layouts.guru')
@section('title', 'Edit Kasus')
@section('page-title', 'Edit Kasus')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
    <h2 class="text-xl font-bold text-gray-800 mb-6">✏️ Edit Kasus — {{ $kasus->siswa->nama ?? '-' }}</h2>

    <form action="{{ route('guru.kasus.update', $kasus->id) }}" method="POST" class="space-y-4">
        @csrf @method('PUT')
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Siswa *</label>
                <select name="siswa_id" required class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white outline-none focus:ring-2 focus:ring-green-600">
                    @foreach($siswas as $s)<option value="{{ $s->id }}" {{ $kasus->siswa_id == $s->id ? 'selected' : '' }}>{{ $s->nama }} ({{ $s->kelas->nama ?? '-' }})</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Guru BK Penanggung Jawab</label>
                <select name="guru_bk_id" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white outline-none focus:ring-2 focus:ring-green-600">
                    <option value="">-- Tidak ada --</option>
                    @foreach($gurus as $g)<option value="{{ $g->id }}" {{ $kasus->guru_bk_id == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>@endforeach
                </select>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Jenis Kasus *</label>
                <select name="jenis_kasus" required class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white outline-none focus:ring-2 focus:ring-green-600">
                    @foreach(['Kedisiplinan','Akademik','Sosial / Pergaulan','Keluarga','Bullying','Lainnya'] as $j)
                        <option {{ $kasus->jenis_kasus === $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal Kejadian *</label>
                <input type="date" name="tanggal" required value="{{ $kasus->tanggal->format('Y-m-d') }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-2 focus:ring-green-600">
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi / Kronologi *</label>
            <textarea name="deskripsi" rows="4" required class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-2 focus:ring-green-600 resize-none">{{ $kasus->deskripsi }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Tindak Lanjut</label>
            <textarea name="tindak_lanjut" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-2 focus:ring-green-600 resize-none">{{ $kasus->tindak_lanjut }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Status *</label>
            <select name="status" required class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white outline-none focus:ring-2 focus:ring-green-600">
                <option value="menunggu" {{ $kasus->status === 'menunggu' ? 'selected' : '' }}>⏳ Menunggu</option>
                <option value="diproses" {{ $kasus->status === 'diproses' ? 'selected' : '' }}>🔍 Ditinjau</option>
                <option value="selesai" {{ $kasus->status === 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
            </select>
        </div>

        <div class="flex gap-3 pt-2">
            <a href="{{ route('guru.kasus.index') }}" class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 font-semibold hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-6 py-3 bg-[#3d6b21] hover:bg-[#2f5419] text-white rounded-xl font-bold shadow">Update Kasus ✅</button>
        </div>
    </form>
</div>
@endsection
