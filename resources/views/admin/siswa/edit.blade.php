@extends('layouts.admin')
@section('title', 'Edit Data Siswa')
@section('page-title', 'Edit Data Siswa')

@section('content')
@include('admin.partials.page-head-styles')

<div class="a-form-wrap">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Data Siswa</span>
            <h2 class="a-head-title">Ubah Data Siswa</h2>
            <p class="a-head-desc">Perbarui data siswa di bawah ini. NIS tetap hanya menerima angka.</p>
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
            <p>Pastikan data NIS, nama, dan kelas sesuai sebelum menyimpan perubahan.</p>
        </div>
        <form action="{{ route('admin.siswa.update', $siswa) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="a-form-body">
                <div>
                    <label for="nis" class="a-label">NIS <span class="text-red-500">*</span></label>
                    <input id="nis" type="text" name="nis" value="{{ old('nis', $siswa->nis) }}" required
                           inputmode="numeric" pattern="[0-9]{3,15}" maxlength="15" title="NIS hanya boleh berisi angka."
                           class="a-ctl">
                    <p class="a-hint">Hanya angka, 3–15 digit.</p>
                    <p data-client-error="nis" class="hidden a-err">NIS hanya boleh berisi angka.</p>
                    @error('nis')
                        <p class="a-err">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama" class="a-label">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $siswa->nama) }}" required data-name-field class="a-ctl">
                    <p data-client-error="nama" class="hidden a-err">Nama hanya boleh berisi huruf dan spasi.</p>
                    @error('nama')
                        <p class="a-err">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kelas_id" class="a-label">Kelas <span class="text-red-500">*</span></label>
                    <select id="kelas_id" name="kelas_id" required class="a-ctl">
                        <option value="">-- Pilih kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" @selected(old('kelas_id', $siswa->kelas_id) == $k->id)>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                    @error('kelas_id')
                        <p class="a-err">{{ $message }}</p>
                    @enderror
                </div>

                <div class="a-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/></svg>
                    <p>Mengubah NIS <strong>tidak mengubah</strong> password login siswa secara otomatis. Jika NIS diganti, reset password melalui menu <strong>Akun Terdaftar</strong>.</p>
                </div>
            </div>
            <div class="a-form-foot">
                <a href="{{ route('admin.siswa.index') }}" class="a-hbtn">Batal</a>
                <button type="submit" class="a-hbtn a-hbtn--primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<script>
    (() => {
        const form = document.querySelector('form[method="POST"]');
        if (!form) return;
        const nis = form.elements.nis;
        const nama = form.elements.nama;
        const updateNama = () => {
            const valid = nama.value === '' || /^[\p{L} ]+$/u.test(nama.value);
            nama.setCustomValidity(valid ? '' : 'Nama hanya boleh berisi huruf dan spasi.');
            form.querySelector('[data-client-error="nama"]').classList.toggle('hidden', valid || nama.value === '');
        };
        const updateNis = () => form.querySelector('[data-client-error="nis"]').classList.toggle('hidden', nis.value === '' || /^[0-9]{3,15}$/.test(nis.value));
        nama.addEventListener('input', updateNama);
        nis.addEventListener('input', updateNis);
        updateNama();
        updateNis();
    })();
</script>
@endsection
