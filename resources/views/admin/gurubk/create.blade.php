@extends('layouts.admin')

@section('page-title', 'Tambah Data Guru BK')

@section('content')
@include('admin.partials.page-head-styles')

<div class="a-form-wrap">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Guru BK</span>
            <h2 class="a-head-title">Tambah Data Guru BK</h2>
            <p class="a-head-desc">Isi formulir di bawah untuk membuat akun guru BK baru.</p>
        </div>
        <div class="a-head-acts">
            <a href="{{ route('admin.gurubk.index') }}" class="a-hbtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>
    </header>

    <div class="a-form-card">
        <div class="a-form-card-head">
            <h2>Identitas &amp; Akun Guru BK</h2>
            <p>NIP digunakan sebagai identitas login utama Guru BK.</p>
        </div>
        <form action="{{ route('admin.gurubk.store') }}" method="POST">
            @csrf
            <div class="a-form-body">
                <div class="a-note a-note--info">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4m0-4h.01"/></svg>
                    <div>
                        <strong class="block font-bold">Info Generate Akun Otomatis</strong>
                        <p class="mt-0.5">Password login guru BK akan dibuat otomatis mengikuti <strong>NIP</strong>. Contoh: NIP <code>198501012010</code>, maka password awal: <code>198501012010</code>.</p>
                    </div>
                </div>

                <div>
                    <label for="nip" class="a-label">NIP <span class="text-red-500">*</span></label>
                    <input id="nip" type="text" name="nip" value="{{ old('nip') }}" required placeholder="Contoh: 198501012010" class="a-ctl">
                    @error('nip')
                        <p class="a-err">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama" class="a-label">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required placeholder="Masukkan nama lengkap guru BK" class="a-ctl">
                    @error('nama')
                        <p class="a-err">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="a-label">Email <span class="text-red-500">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="contoh: guru.bk@school.id" class="a-ctl">
                    @error('email')
                        <p class="a-err">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="a-form-foot">
                <button type="reset" class="a-hbtn">Reset</button>
                <button type="submit" class="a-hbtn a-hbtn--primary">Simpan Data &amp; Generate Akun</button>
            </div>
        </form>
    </div>
</div>
@endsection
