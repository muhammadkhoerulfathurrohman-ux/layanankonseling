@extends('layouts.admin')

@section('page-title', 'Tambah Tahun Ajaran')

@section('content')
@include('admin.partials.page-head-styles')

<div class="a-form-wrap">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Periode Akademik</span>
            <h2 class="a-head-title">Tambah Tahun Ajaran</h2>
            <p class="a-head-desc">Isi formulir di bawah untuk menambahkan periode tahun ajaran baru.</p>
        </div>
        <div class="a-head-acts">
            <a href="{{ route('admin.tahun-ajaran.index') }}" class="a-hbtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>
    </header>

    <div class="a-form-card">
        <div class="a-form-card-head">
            <h2>Detail Periode Akademik</h2>
            <p>Tentukan rentang tanggal mulai, selesai, dan status aktif periode.</p>
        </div>
        <form action="{{ route('admin.tahun-ajaran.store') }}" method="POST">
            @csrf
            <div class="a-form-body">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="tahun" class="a-label">Tahun Ajaran <span class="text-red-500">*</span></label>
                        <input id="tahun" type="text" name="tahun" value="{{ old('tahun') }}" required placeholder="Contoh: 2024/2025" class="a-ctl">
                        @error('tahun')<p class="a-err">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="semester" class="a-label">Semester <span class="text-red-500">*</span></label>
                        <select id="semester" name="semester" required class="a-ctl">
                            <option value="">-- Pilih Semester --</option>
                            <option value="1" {{ old('semester') == '1' ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                            <option value="2" {{ old('semester') == '2' ? 'selected' : '' }}>Semester 2 (Genap)</option>
                        </select>
                        @error('semester')<p class="a-err">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="tanggal_mulai" class="a-label">Tanggal Mulai <span class="text-red-500">*</span></label>
                        <input id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required class="a-ctl">
                        @error('tanggal_mulai')<p class="a-err">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="tanggal_selesai" class="a-label">Tanggal Selesai <span class="text-red-500">*</span></label>
                        <input id="tanggal_selesai" type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required class="a-ctl">
                        @error('tanggal_selesai')<p class="a-err">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="status" class="a-label">Status <span class="text-red-500">*</span></label>
                    <select id="status" name="status" required class="a-ctl">
                        <option value="">-- Pilih Status --</option>
                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')<p class="a-err">{{ $message }}</p>@enderror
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
