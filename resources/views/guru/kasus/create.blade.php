@extends('layouts.guru')
@section('title', 'Catat Kasus')
@section('page-title', 'Catat Kasus Baru')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
    <h2 class="text-xl font-bold text-gray-800 mb-6">📋 Catat Kasus Siswa</h2>

    <form action="{{ route('guru.kasus.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Siswa *</label>
                <select name="siswa_id" required class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white outline-none focus:ring-2 focus:ring-green-600">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswas as $s)<option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->kelas->nama ?? '-' }})</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Guru BK Penanggung Jawab</label>
                <select name="guru_bk_id" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white outline-none focus:ring-2 focus:ring-green-600">
                    <option value="">-- Saya sendiri (default) --</option>
                    @foreach($gurus as $g)<option value="{{ $g->id }}">{{ $g->nama }}</option>@endforeach
                </select>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Jenis Kasus *</label>
                <select name="jenis_kasus" required class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white outline-none focus:ring-2 focus:ring-green-600">
                    <option value="">-- Pilih Jenis --</option>
                    <option>Kedisiplinan</option>
                    <option>Akademik</option>
                    <option>Sosial / Pergaulan</option>
                    <option>Keluarga</option>
                    <option>Bullying</option>
                    <option>Lainnya</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal Kejadian *</label>
                <input type="date" name="tanggal" required value="{{ date('Y-m-d') }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-2 focus:ring-green-600">
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi / Kronologi *</label>
            <textarea name="deskripsi" rows="4" required class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-2 focus:ring-green-600 resize-none" placeholder="Jelaskan kronologi kasus..."></textarea>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Tindak Lanjut</label>
            <textarea name="tindak_lanjut" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-2 focus:ring-green-600 resize-none" placeholder="Tindakan yang diambil (opsional)..."></textarea>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Status *</label>
            <select name="status" required class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white outline-none focus:ring-2 focus:ring-green-600">
                <option value="menunggu">⏳ Menunggu</option>
                <option value="diproses">🔍 Ditinjau</option>
                <option value="selesai">✅ Selesai</option>
            </select>
        </div>

        <div class="flex gap-3 pt-2">
            <a href="{{ route('guru.kasus.index') }}" class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 font-semibold hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-6 py-3 bg-[#3d6b21] hover:bg-[#2f5419] text-white rounded-xl font-bold shadow">Simpan Kasus 📋</button>
        </div>
    </form>
</div>
@endsection
