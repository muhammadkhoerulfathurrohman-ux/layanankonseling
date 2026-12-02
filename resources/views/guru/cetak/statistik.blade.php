@extends('layouts.guru')
@section('title', 'Statistik Kasus')
@section('page-title', 'Statistik Kasus')

@section('content')
<style>
    @media print { aside, header, .no-print { display: none !important; } main { margin-left: 0 !important; padding: 0 !important; } body { background: #fff !important; } }
    #area-cetak { font-family: 'Times New Roman', Times, serif; }
</style>

<div class="no-print bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
    <h3 class="font-extrabold text-gray-800 mb-4">⚙️ Rentang Periode</h3>
    <form method="GET" action="{{ route('guru.cetak.statistik') }}" class="flex flex-wrap gap-3">
        <input type="date" name="dari" value="{{ request('dari') }}" class="px-4 py-2.5 rounded-xl border border-gray-300 text-sm">
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="px-4 py-2.5 rounded-xl border border-gray-300 text-sm">
        <button type="submit" class="px-5 py-2.5 bg-green-700 hover:bg-green-800 text-white rounded-xl text-sm font-bold">👁 Tampilkan</button>
    </form>
</div>

<div class="no-print flex justify-end mb-3">
    <button onclick="window.print()" class="px-6 py-2.5 bg-[#3d6b21] hover:bg-[#2f5419] text-white rounded-xl font-bold">🖨 Cetak Statistik (opsional)</button>
</div>

<div id="area-cetak" class="bg-white p-10 rounded-2xl shadow-sm border border-gray-100 text-gray-900 leading-relaxed text-[15px]">
    <div class="text-center border-b-4 border-double border-gray-900 pb-4 mb-6">
        <p class="text-sm uppercase">Pemerintah Provinsi Jawa Barat — Dinas Pendidikan</p>
        <h2 class="text-xl font-extrabold uppercase">SMK Negeri 11 Bandung</h2>
        <p class="text-sm">Unit Layanan Bimbingan dan Konseling (Jurnal Layanan Responsif)</p>
    </div>

    <h3 class="text-center font-extrabold underline uppercase mb-2">Laporan Statistik Kasus Siswa</h3>
    <p class="text-center text-sm mb-6">
        Periode:
        @if(request('dari') || request('sampai'))
            {{ request('dari') ? \Illuminate\Support\Carbon::parse(request('dari'))->format('d M Y') : 'Awal' }}
            s.d.
            {{ request('sampai') ? \Illuminate\Support\Carbon::parse(request('sampai'))->format('d M Y') : 'Sekarang' }}
        @else Seluruh periode @endif
    </p>

    <p class="font-bold mb-2">1. Ringkasan Status Penanganan</p>
    <table class="w-full text-sm border border-gray-900 mb-6" cellpadding="8">
        <tr class="bg-gray-100"><th class="border border-gray-900 text-left">Status</th><th class="border border-gray-900 text-center w-32">Jumlah</th></tr>
        <tr><td class="border border-gray-900">Ditinjau</td><td class="border border-gray-900 text-center">{{ $stats['diproses'] }}</td></tr>
        <tr><td class="border border-gray-900">Selesai</td><td class="border border-gray-900 text-center">{{ $stats['selesai'] }}</td></tr>
        <tr class="bg-gray-100 font-bold"><td class="border border-gray-900">TOTAL</td><td class="border border-gray-900 text-center">{{ $stats['total'] }}</td></tr>
    </table>

    <p class="font-bold mb-2">2. Statistik per Jenis Kasus</p>
    <table class="w-full text-sm border border-gray-900 mb-6" cellpadding="8">
        <tr class="bg-gray-100"><th class="border border-gray-900 text-left">Jenis Kasus</th><th class="border border-gray-900 text-center w-32">Jumlah</th></tr>
        @forelse($perJenis as $jenis => $count)
            <tr><td class="border border-gray-900">{{ $jenis }}</td><td class="border border-gray-900 text-center">{{ $count }}</td></tr>
        @empty<tr><td colspan="2" class="border border-gray-900 text-center">Tidak ada data.</td></tr>@endforelse
    </table>

    <p class="font-bold mb-2">3. Statistik per Kelas</p>
    <table class="w-full text-sm border border-gray-900 mb-6" cellpadding="8">
        <tr class="bg-gray-100"><th class="border border-gray-900 text-left">Kelas</th><th class="border border-gray-900 text-center w-32">Jumlah</th></tr>
        @forelse($perKelas as $kelas => $count)
            <tr><td class="border border-gray-900">{{ $kelas }}</td><td class="border border-gray-900 text-center">{{ $count }}</td></tr>
        @empty<tr><td colspan="2" class="border border-gray-900 text-center">Tidak ada data.</td></tr>@endforelse
    </table>

    <p class="font-bold mb-2">4. Rincian Kasus</p>
    <table class="w-full text-sm border border-gray-900 mb-10" cellpadding="8">
        <tr class="bg-gray-100"><th class="border border-gray-900 text-left">Tanggal</th><th class="border border-gray-900 text-left">Siswa</th><th class="border border-gray-900 text-left">Kelas</th><th class="border border-gray-900 text-left">Jenis</th><th class="border border-gray-900 text-left">Status</th></tr>
        @forelse($kasus as $k)
            <tr>
                <td class="border border-gray-900">{{ $k->tanggal->format('d M Y') }}</td>
                <td class="border border-gray-900">{{ $k->siswa->nama ?? '-' }}</td>
                <td class="border border-gray-900">{{ $k->siswa->kelas->nama ?? '-' }}</td>
                <td class="border border-gray-900">{{ $k->jenis_kasus }}</td>
                <td class="border border-gray-900">{{ ucfirst($k->status) }}</td>
            </tr>
        @empty<tr><td colspan="5" class="border border-gray-900 text-center">Tidak ada data.</td></tr>@endforelse
    </table>

    <div class="text-right">
        <p>Bandung, {{ now()->locale('id')->translatedFormat('d F Y') }}</p>
        <p>Guru Bimbingan dan Konseling,</p>
        <div class="h-20"></div>
        <p class="font-bold underline">{{ $guru->nama ?? 'Guru BK' }}</p>
        <p>NIP. {{ $guru->nip ?? '-' }}</p>
    </div>
</div>
@endsection
