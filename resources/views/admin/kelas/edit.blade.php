@extends('layouts.admin')

@section('page-title', 'Edit Data Kelas')

@section('content')
@include('admin.partials.page-head-styles')

<div class="a-form-wrap">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Data Kelas</span>
            <h2 class="a-head-title">Edit Data Kelas</h2>
            <p class="a-head-desc">Perbarui nama kelas yang terdaftar pada sistem.</p>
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
            <p>Perubahan nama kelas akan langsung berlaku pada data siswa dan pembagian Guru BK.</p>
        </div>
        <form action="{{ route('admin.kelas.update', $kelas) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="a-form-body">
                <div>
                    <label for="nama" class="a-label">Nama Kelas <span class="text-red-500">*</span></label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $kelas->nama) }}" required class="a-ctl">
                    @error('nama')
                        <p class="a-err">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="a-form-foot">
                <a href="{{ route('admin.kelas.index') }}" class="a-hbtn">Batal</a>
                <button type="submit" class="a-hbtn a-hbtn--primary">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>
@endsection
