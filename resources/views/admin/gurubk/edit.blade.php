@extends('layouts.admin')

@section('page-title', 'Edit Data Guru BK')

@section('content')
@include('admin.partials.page-head-styles')

<div class="a-form-wrap">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Guru BK</span>
            <h2 class="a-head-title">Edit Data Guru BK</h2>
            <p class="a-head-desc">Perbarui NIP, nama lengkap, atau email akun guru BK.</p>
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
            <p>Pastikan data NIP dan email aktif sebelum menyimpan.</p>
        </div>
        <form action="{{ route('admin.gurubk.update', $guruBk) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="a-form-body">
                <div>
                    <label for="nip" class="a-label">NIP <span class="text-red-500">*</span></label>
                    <input id="nip" type="text" name="nip" value="{{ old('nip', $guruBk->nip) }}" required class="a-ctl">
                    @error('nip')
                        <p class="a-err">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama" class="a-label">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $guruBk->nama) }}" required class="a-ctl">
                    @error('nama')
                        <p class="a-err">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="a-label">Email <span class="text-red-500">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email', $guruBk->email) }}" required class="a-ctl">
                    @error('email')
                        <p class="a-err">{{ $message }}</p>
                    @enderror
                </div>

                <div class="a-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/></svg>
                    <p><strong>Catatan:</strong> Jika NIP diubah, password login akan otomatis diperbarui mengikuti NIP baru.</p>
                </div>
            </div>
            <div class="a-form-foot">
                <a href="{{ route('admin.gurubk.index') }}" class="a-hbtn">Batal</a>
                <button type="submit" class="a-hbtn a-hbtn--primary">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>
@endsection
