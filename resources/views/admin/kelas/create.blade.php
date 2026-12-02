@extends('layouts.admin')

@section('page-title', 'Tambah Data Kelas')

@section('content')
@include('admin.partials.page-head-styles')

<div class="a-form-wrap">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Data Kelas</span>
            <h2 class="a-head-title">Tambah Data Kelas</h2>
            <p class="a-head-desc">Isi formulir di bawah untuk menambahkan rombongan belajar baru.</p>
        </div>
        <div class="a-head-acts">
            <a href="{{ route('admin.kelas.index') }}" class="a-hbtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>
    </header>

    <div class="a-form-card">
        <div class="a-form-card-head">
            <h2>Informasi Kelas</h2>
            <p>Gunakan format tingkat, jurusan, dan rombel agar mudah difilter.</p>
        </div>
        <form action="{{ route('admin.kelas.store') }}" method="POST">
            @csrf
            <div class="a-form-body">
                <div>
                    <label for="nama" class="a-label">Nama Kelas <span class="text-red-500">*</span></label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: 12 RPL 1" class="a-ctl">
                    @error('nama')
                        <p class="a-err">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="a-form-foot">
                <button type="reset" class="a-hbtn">Reset</button>
                <button type="submit" class="a-hbtn a-hbtn--primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
@endsection
