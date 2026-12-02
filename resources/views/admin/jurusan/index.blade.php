@extends('layouts.admin')
@section('page-title', 'Data Jurusan')

@section('content')
<style>
    .jurusan-page {
        --teal-900: #0F5C59; --teal-700: #16827D; --teal-100: #D6ECE9; --teal-50: #EEF7F6;
        --ink: #0E3B38; --muted: #56706E; --line: #DCE7E5;
        --ease-out: cubic-bezier(.22, 1, .36, 1);
        --shadow-rest: 0 1px 2px rgba(15,92,89,.05), 0 10px 30px -14px rgba(15,92,89,.20);
        display: grid; gap: 1.5rem;
        font-feature-settings: 'tnum' 1;
    }
    .admin-content > .jurusan-page { animation: none; }
    @keyframes j-rise { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }

    .jurusan-page .card {
        background: #fff; border: 1px solid var(--line); border-radius: 20px;
        box-shadow: var(--shadow-rest); overflow: hidden;
        animation: j-rise .6s var(--ease-out) backwards;
    }
    .jurusan-page .card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem 1.5rem; padding: 1.35rem 1.75rem; }
    .jurusan-page .card-title { font-family: 'Bricolage Grotesque', 'Manrope', ui-sans-serif, system-ui, sans-serif; font-size: 1.15rem; font-weight: 800; color: var(--ink); letter-spacing: -.015em; }
    .jurusan-page .card-sub { margin-top: .2rem; font-size: .85rem; color: var(--muted); }
    .jurusan-page .card-sub strong { color: var(--ink); }

    .jurusan-page .toolbar {
        display: flex; flex-wrap: wrap; align-items: center; gap: .75rem;
        padding: .95rem 1.75rem; background: linear-gradient(180deg, #F7FBFA, #F1F8F7);
        border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);
    }
    .jurusan-page .field { position: relative; flex: 1 1 260px; max-width: 420px; }
    .jurusan-page .control {
        width: 100%; height: 44px; border-radius: 13px; border: 1px solid #C9DAD7; background: #fff;
        padding: 0 2.75rem 0 2.7rem; font-size: .875rem; color: var(--ink); outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .jurusan-page .control:focus { border-color: var(--teal-700); box-shadow: 0 0 0 4px rgba(22,130,125,.14); }
    .jurusan-page .field-icon { position: absolute; left: .95rem; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
    .jurusan-page .kbd {
        position: absolute; right: .75rem; top: 50%; transform: translateY(-50%); pointer-events: none;
        min-width: 1.45rem; text-align: center; padding: .1rem .38rem; border-radius: 6px; border: 1px solid #C9DAD7;
        background: #F1F8F7; color: var(--muted); font-size: .72rem; font-weight: 700;
    }
    .jurusan-page .control:not(:placeholder-shown) ~ .kbd,
    .jurusan-page .control:focus ~ .kbd { opacity: 0; }

    .jurusan-page table { width: 100%; border-collapse: collapse; font-size: .875rem; text-align: left; }
    .jurusan-page thead { background: #F7FBFA; border-bottom: 1px solid var(--line); }
    .jurusan-page thead th { padding: .85rem 1.75rem; font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); }
    .jurusan-page tbody td { padding: .95rem 1.75rem; border-bottom: 1px solid #EEF4F3; color: var(--ink); }
    .jurusan-page tbody tr:last-child td { border-bottom: 0; }
    .jurusan-page tbody tr:hover { background: #F6FAFA; }

    .jurusan-page .num-pill {
        display: inline-grid; place-items: center; min-width: 2rem; height: 1.75rem; padding: 0 .45rem;
        border-radius: 8px; background: var(--teal-50); border: 1px solid var(--teal-100);
        color: var(--teal-900); font-size: .78rem; font-weight: 700;
    }
    .jurusan-page .act-group { display: inline-flex; align-items: center; justify-content: flex-end; gap: .45rem; }
    .jurusan-page .act-btn {
        display: inline-flex; align-items: center; gap: .35rem; padding: .42rem .78rem; border-radius: 10px;
        font-size: .8rem; font-weight: 700; border: 1px solid #C7D8D6; background: #fff; color: #0F5C59;
        transition: background-color .2s ease, border-color .2s ease, transform .2s ease;
    }
    .jurusan-page .act-btn:hover { background: #EEF7F6; border-color: #16827D; transform: translateY(-1px); }
    .jurusan-page .act-btn--del { border-color: #F3D1CE; color: #B42318; }
    .jurusan-page .act-btn--del:hover { background: #FDECEC; border-color: #E6A8A3; }

    .jurusan-page .empty { padding: 3rem 1.5rem; text-align: center; color: var(--muted); }
    .jurusan-page .empty strong { display: block; margin-top: .6rem; color: var(--ink); font-size: .95rem; }
    .jurusan-page .empty-icon { display: inline-flex; width: 3rem; height: 3rem; align-items: center; justify-content: center; border-radius: 50%; background: var(--teal-100); color: var(--teal-900); }

    @media (max-width: 640px) {
        .jurusan-page .card-head, .jurusan-page .toolbar,
        .jurusan-page thead th, .jurusan-page tbody td { padding-left: 1.1rem; padding-right: 1.1rem; }
        .jurusan-page .field { max-width: none; }
    }
</style>
@include('admin.partials.page-head-styles')

<div class="jurusan-page">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Data Jurusan <span class="a-eyebrow-sep">&bull;</span> <time>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</time></span>
            <h2 class="a-head-title">Manajemen Data Jurusan</h2>
            <p class="a-head-desc">Kelola daftar jurusan atau kompetensi keahlian sekolah secara terpusat.</p>
        </div>
        <div class="a-head-acts">
            <a href="{{ route('admin.jurusan.create') }}" class="a-hbtn a-hbtn--primary" data-add>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Jurusan
            </a>
        </div>
    </header>

    @if(session('success'))
        <div role="status" class="flex items-center gap-3 rounded-2xl border border-[#B3D9D4] bg-[#EEF7F6] px-4 py-3 text-sm font-semibold text-[#0F5C59]">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <section class="card" aria-labelledby="daftar-jurusan-heading">
        <div class="card-head">
            <div>
                <h3 id="daftar-jurusan-heading" class="card-title">Daftar jurusan</h3>
                <p class="card-sub">Menampilkan <strong id="visible-jurusan-count">{{ $jurusans->count() }}</strong> dari <strong>{{ $jurusans->count() }}</strong> jurusan terdaftar</p>
            </div>
        </div>

        <div class="toolbar">
            <div class="field">
                <label for="jurusan-search" class="sr-only">Cari jurusan</label>
                <svg class="field-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <input id="jurusan-search" type="search" placeholder="Cari nama jurusan" autocomplete="off" class="control">
                <kbd class="kbd" aria-hidden="true">/</kbd>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th scope="col" style="width: 5.5rem;">No.</th>
                        <th scope="col">Nama Jurusan</th>
                        <th scope="col" style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="jurusan-tbody">
                    @forelse($jurusans as $jurusan)
                        <tr class="jurusan-row" data-name="{{ mb_strtolower($jurusan->nama) }}">
                            <td><span class="num-pill">{{ $loop->iteration }}</span></td>
                            <td class="font-bold text-[#0B2624]">{{ $jurusan->nama }}</td>
                            <td style="text-align:right;">
                                <div class="act-group">
                                    <a href="{{ route('admin.jurusan.edit', $jurusan) }}" class="act-btn">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                        Ubah
                                    </a>
                                    <form action="{{ route('admin.jurusan.destroy', $jurusan) }}" method="POST" onsubmit="return confirm('Hapus jurusan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="act-btn act-btn--del">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty">
                                    <span class="empty-icon" aria-hidden="true">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16v16H4zM8 8h8M8 12h8M8 16h5"/></svg>
                                    </span>
                                    <strong>Belum ada data jurusan</strong>
                                    <p class="mt-1 text-xs">Tambahkan jurusan baru melalui tombol di pojok kanan atas.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    <tr id="jurusan-no-match" class="hidden">
                        <td colspan="3">
                            <div class="empty">
                                <strong>Jurusan tidak ditemukan</strong>
                                <p class="mt-1 text-xs">Coba kata kunci pencarian lain.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const input = document.getElementById('jurusan-search');
    const rows = Array.from(document.querySelectorAll('#jurusan-tbody .jurusan-row'));
    const countEl = document.getElementById('visible-jurusan-count');
    const noMatch = document.getElementById('jurusan-no-match');
    if (!input) return;

    const filter = () => {
        const q = input.value.trim().toLowerCase();
        let shown = 0;
        rows.forEach((row) => {
            const match = (row.dataset.name || '').includes(q);
            row.classList.toggle('hidden', !match);
            if (match) shown++;
        });
        if (countEl) countEl.textContent = shown;
        if (noMatch) noMatch.classList.toggle('hidden', !(rows.length > 0 && shown === 0));
    };

    input.addEventListener('input', filter);
    document.addEventListener('keydown', (e) => {
        if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) {
            e.preventDefault();
            input.focus();
        }
    });
})();
</script>
@endsection
