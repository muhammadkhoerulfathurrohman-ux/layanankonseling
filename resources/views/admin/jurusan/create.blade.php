@extends('layouts.admin')
@section('page-title', 'Tambah Jurusan')

@section('content')
@include('admin.partials.page-head-styles')

<div class="a-form-wrap">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Data Jurusan</span>
            <h2 class="a-head-title">Tambah Jurusan</h2>
            <p class="a-head-desc">Tambahkan kompetensi keahlian atau jurusan baru ke daftar sekolah.</p>
        </div>
        <div class="a-head-acts">
            <a href="{{ route('admin.jurusan.index') }}" class="a-hbtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>
    </header>

    <div class="a-form-card">
        <div class="a-form-card-head">
            <h2>Informasi Jurusan</h2>
            <p>Masukkan nama jurusan dengan jelas sesuai struktur sekolah.</p>
        </div>
        <form action="{{ route('admin.jurusan.store') }}" method="POST">
            @csrf
            <div class="a-form-body">
                @if($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ $errors->first() }}</div>
                @endif
                <div>
                    <label for="nama" class="a-label">Nama Jurusan <span class="text-red-500">*</span></label>
                    <input id="nama" name="nama" value="{{ old('nama') }}" required maxlength="255" placeholder="Contoh: Rekayasa Perangkat Lunak" class="a-ctl">
                </div>
            </div>
            <div class="a-form-foot">
                <a href="{{ route('admin.jurusan.index') }}" class="a-hbtn">Batal</a>
                <button type="submit" class="a-hbtn a-hbtn--primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
