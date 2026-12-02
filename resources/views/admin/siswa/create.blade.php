@extends('layouts.admin')
@section('title', 'Tambah Data Siswa')
@section('page-title', 'Tambah Data Siswa')

@section('content')
@include('admin.partials.page-head-styles')

<div class="a-form-wrap">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Data Siswa</span>
            <h2 class="a-head-title">Tambah Data Siswa</h2>
            <p class="a-head-desc">Masukkan NIS, nama lengkap, dan kelas siswa yang akan didaftarkan.</p>
        </div>
        <div class="a-head-acts">
            <a href="{{ route('admin.siswa.index') }}" class="a-hbtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>
    </header>

    <div class="a-form-card">
        <div class="a-form-card-head">
            <h2>Identitas &amp; Penempatan Kelas</h2>
            <p>NIS akan digunakan sebagai username masuk siswa ke portal layanan BK.</p>
        </div>
        <form action="{{ route('admin.siswa.store') }}" method="POST">
            @csrf
            <div class="a-form-body">
                <div>
                    <label for="nis" class="a-label">NIS <span class="text-red-500">*</span></label>
                    <input id="nis" type="text" name="nis" value="{{ old('nis') }}" required inputmode="numeric" pattern="[0-9]{3,15}" maxlength="15" class="a-ctl">
                    @error('nis')<p class="a-err">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="nama" class="a-label">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required class="a-ctl">
                    @error('nama')<p class="a-err">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="kelas_id" class="a-label">Kelas <span class="text-red-500">*</span></label>
                    <select id="kelas_id" name="kelas_id" required class="a-ctl">
                        <option value="">-- Pilih kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" @selected(old('kelas_id') == $k->id)>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                    @error('kelas_id')<p class="a-err">{{ $message }}</p>@enderror
                </div>
                <div class="a-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4m0-4h.01"/></svg>
                    <p>Password awal siswa adalah <strong>siswa123</strong>. Siswa dapat masuk menggunakan NIS.</p>
                </div>
            </div>
            <div class="a-form-foot">
                <a href="{{ route('admin.siswa.index') }}" class="a-hbtn">Batal</a>
                <button type="submit" class="a-hbtn a-hbtn--primary">Simpan Siswa</button>
            </div>
        </form>
    </div>
</div>
@endsection
