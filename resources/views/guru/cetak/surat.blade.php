@extends('layouts.guru')
@section('title', 'Cetak Surat')
@section('page-title', 'Cetak Surat')

@section('content')
<style>
    @media print { aside, header, .no-print { display: none !important; } main { margin-left: 0 !important; padding: 0 !important; } body { background: #fff !important; } }
    #area-cetak { font-family: 'Times New Roman', Times, serif; }
</style>

<div class="no-print bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
    <h3 class="font-extrabold text-gray-800 mb-4">⚙️ Pengaturan Surat</h3>
    <form method="GET" action="{{ request()->routeIs('admin.cetak.surat') ? route('admin.cetak.surat') : route('guru.cetak.surat') }}" class="grid md:grid-cols-3 gap-3">
        <select name="jenis" class="px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-sm">
            <option value="panggilan_siswa" {{ $jenis === 'panggilan_siswa' ? 'selected' : '' }}>Surat Panggilan Siswa</option>
            <option value="panggilan_orangtua" {{ $jenis === 'panggilan_orangtua' ? 'selected' : '' }}>Surat Panggilan Orang Tua/Wali</option>
            <option value="pemberitahuan" {{ $jenis === 'pemberitahuan' ? 'selected' : '' }}>Surat Pemberitahuan Orang Tua/Wali</option>
        </select>
        <select name="tahun_ajaran_id" class="px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-sm">
            <option value="">-- Pilih Tahun Ajaran --</option>
            @foreach($tahunAjaranList ?? [] as $tahun)
                <option value="{{ $tahun->id }}" {{ ($data['tahun_ajaran_id'] ?? null) == $tahun->id ? 'selected' : '' }}>
                    {{ $tahun->tahun }} - Semester {{ $tahun->semester == '1' ? 'Ganjil' : 'Genap' }}
                </option>
            @endforeach
        </select>
        <select name="siswa_id" class="px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-sm">
            <option value="">-- Pilih Siswa --</option>
            @foreach($siswas as $s)<option value="{{ $s->id }}" {{ request('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->nama }} ({{ $s->kelas->nama ?? '-' }})</option>@endforeach
        </select>
        <input type="text" name="nomor" value="{{ $data['nomor'] }}" class="px-4 py-2.5 rounded-xl border border-gray-300 text-sm">
        <input type="date" name="tanggal" value="{{ $data['tanggal'] }}" class="px-4 py-2.5 rounded-xl border border-gray-300 text-sm">
        <input type="time" name="waktu" value="{{ $data['waktu'] }}" class="px-4 py-2.5 rounded-xl border border-gray-300 text-sm">
        <input type="text" name="keperluan" value="{{ $data['keperluan'] }}" class="px-4 py-2.5 rounded-xl border border-gray-300 text-sm md:col-span-2">
        <button type="submit" class="px-5 py-2.5 bg-green-700 hover:bg-green-800 text-white rounded-xl text-sm font-bold">👁 Tampilkan Pratinjau</button>
    </form>
</div>

@if($siswa)
<div class="no-print flex justify-end mb-3">
    <button onclick="window.print()" class="px-6 py-2.5 bg-[#3d6b21] hover:bg-[#2f5419] text-white rounded-xl font-bold">🖨 Cetak Surat</button>
</div>

<div id="area-cetak" class="bg-white p-10 rounded-2xl shadow-sm border border-gray-100 text-gray-900 leading-relaxed text-[15px]">
    <div class="text-center border-b-4 border-double border-gray-900 pb-4 mb-6">
        <p class="text-sm uppercase">Pemerintah Provinsi Jawa Barat — Dinas Pendidikan</p>
        <h2 class="text-xl font-extrabold uppercase">SMK Negeri 11 Bandung</h2>
        <p class="text-sm">Unit Layanan Bimbingan dan Konseling (Jurnal Layanan Responsif)</p>
    </div>

    <table class="w-full text-sm mb-4">
        <tr><td class="w-24">Nomor</td><td class="w-3">:</td><td>{{ $data['nomor'] }}</td></tr>
        <tr><td>Hal</td><td>:</td><td>
            @if($jenis === 'panggilan_siswa') Panggilan Siswa
            @elseif($jenis === 'panggilan_orangtua') Panggilan Orang Tua/Wali
            @else Pemberitahuan Orang Tua/Wali @endif
        </td></tr>
        <tr><td>Tahun Ajaran</td><td>:</td><td>{{ $data['tahun_ajaran'] }}</td></tr>
    </table>

    <p class="mb-1">Kepada Yth.</p>
    @if($jenis === 'panggilan_siswa')<p class="font-bold">{{ $siswa->nama }}</p>
    @else<p class="font-bold">Orang Tua/Wali dari An. {{ $siswa->nama }}</p>@endif
    <p>Siswa Kelas {{ $siswa->kelas->nama ?? '-' }} — SMK Negeri 11 Bandung</p>
    <p class="mb-4">di Tempat</p>

    <p class="mb-4">Dengan hormat,</p>

    @if($jenis === 'pemberitahuan')
        <p class="mb-4 text-justify">Melalui surat ini kami sampaikan bahwa putra/putri Bapak/Ibu yang bernama <strong>{{ $siswa->nama }}</strong> (NIS {{ $siswa->nis }}) sedang dalam <strong>pendampingan layanan Bimbingan dan Konseling</strong> di sekolah. Kami mohon dukungan dan kerja sama Bapak/Ibu agar proses pendampingan dapat berjalan dengan baik.</p>
    @else
        <p class="mb-4 text-justify">Sehubungan dengan pelaksanaan layanan Bimbingan dan Konseling di SMK Negeri 11 Bandung, kami mengharapkan kehadiran @if($jenis === 'panggilan_siswa') Ananda @else Bapak/Ibu @endif pada:</p>
        <table class="w-full text-sm mb-4 ml-6">
            <tr><td class="w-32">Hari/Tanggal</td><td class="w-3">:</td><td>{{ \Illuminate\Support\Carbon::parse($data['tanggal'])->locale('id')->translatedFormat('l, d F Y') }}</td></tr>
            <tr><td>Waktu</td><td>:</td><td>{{ substr($data['waktu'], 0, 5) }} WIB s.d. selesai</td></tr>
            <tr><td>Tempat</td><td>:</td><td>{{ $data['tempat'] }}</td></tr>
            <tr><td>Keperluan</td><td>:</td><td>{{ $data['keperluan'] }}</td></tr>
        </table>
    @endif

    <p class="mb-8 text-justify">Demikian surat ini kami sampaikan. Atas perhatian dan kerja samanya, kami ucapkan terima kasih.</p>

    <div class="text-right">
        <p>Bandung, {{ \Illuminate\Support\Carbon::parse($data['tanggal'])->locale('id')->translatedFormat('d F Y') }}</p>
        <p>Guru Bimbingan dan Konseling,</p>
        <div class="h-20"></div>
        <p class="font-bold underline">{{ $guru->nama ?? 'Guru BK' }}</p>
        <p>NIP. {{ $guru->nip ?? '-' }}</p>
    </div>
</div>
@else
    <div class="bg-white rounded-2xl p-12 text-center text-gray-500">Pilih siswa terlebih dahulu untuk menampilkan pratinjau surat. ✉️</div>
@endif
@endsection
