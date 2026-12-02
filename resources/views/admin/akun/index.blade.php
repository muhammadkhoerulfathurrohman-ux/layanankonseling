@extends('layouts.admin')
@section('page-title', 'Akun Terdaftar')

@section('content')
<style>
    .akun-page {
        --teal-900: #0F5C59; --teal-700: #16827D; --teal-100: #D6ECE9; --teal-50: #EEF7F6;
        --amber-ink: #7A4E08; --amber-bg: #FBEFD5; --amber-line: #EBD3A0;
        --ink: #0E3B38; --muted: #56706E; --line: #DCE7E5;
        --ease-out: cubic-bezier(.22, 1, .36, 1);
        --shadow-rest: 0 1px 2px rgba(15,92,89,.05), 0 10px 30px -14px rgba(15,92,89,.20);
        display: grid; gap: 1.5rem;
        font-feature-settings: 'tnum' 1;
    }
    .admin-content > .akun-page { animation: none; }

    .akun-page .card {
        background: #fff; border: 1px solid var(--line); border-radius: 20px;
        box-shadow: var(--shadow-rest); overflow: hidden;
    }
    .akun-page .card-top {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;
        padding: 1.1rem 1.5rem; background: linear-gradient(180deg, #F8FBFA, #F2F8F7);
        border-bottom: 1px solid var(--line);
    }
    .akun-page .tabs { display: inline-flex; flex-wrap: wrap; gap: .4rem; padding: .28rem; border-radius: 14px; background: #E6F0EE; }
    .akun-page .tab-btn {
        display: inline-flex; align-items: center; gap: .45rem;
        padding: .5rem .95rem; border-radius: 10px; font-size: .85rem; font-weight: 700;
        color: var(--muted); background: transparent; cursor: pointer;
        transition: background-color .2s ease, color .2s ease, box-shadow .2s ease;
    }
    .akun-page .tab-btn:hover { color: var(--ink); }
    .akun-page .tab-btn.is-active {
        background: #fff; color: var(--teal-900);
        box-shadow: 0 2px 6px rgba(15,92,89,.12);
    }
    .akun-page .tab-count {
        display: inline-grid; place-items: center; min-width: 1.45rem; height: 1.35rem; padding: 0 .35rem;
        border-radius: 999px; font-size: .72rem; font-weight: 800;
        background: rgba(15,92,89,.09); color: var(--teal-900);
    }
    .akun-page .tab-btn.is-active .tab-count { background: var(--teal-50); border: 1px solid var(--teal-100); }

    .akun-page .search-wrap { position: relative; flex: 1 1 220px; max-width: 320px; }
    .akun-page .search-input {
        width: 100%; height: 40px; border-radius: 11px; border: 1px solid #C7D8D6; background: #fff;
        padding: 0 .9rem 0 2.4rem; font-size: .85rem; color: var(--ink); outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .akun-page .search-input:focus { border-color: var(--teal-700); box-shadow: 0 0 0 4px rgba(22,130,125,.14); }
    .akun-page .search-icon { position: absolute; left: .8rem; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }

    .akun-page table { width: 100%; border-collapse: collapse; font-size: .875rem; text-align: left; }
    .akun-page thead { background: #F7FBFA; border-bottom: 1px solid var(--line); }
    .akun-page thead th { padding: .85rem 1.5rem; font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); }
    .akun-page tbody td { padding: .9rem 1.5rem; border-bottom: 1px solid #EEF4F3; color: var(--ink); vertical-align: middle; }
    .akun-page tbody tr:last-child td { border-bottom: 0; }
    .akun-page tbody tr:hover { background: #F6FAFA; }

    .akun-page .who { display: flex; align-items: center; gap: .75rem; }
    .akun-page .av {
        display: inline-grid; place-items: center; width: 2.2rem; height: 2.2rem; border-radius: 50%; flex: none;
        background: var(--teal-50); border: 1px solid var(--teal-100); color: var(--teal-900); font-size: .8rem; font-weight: 800;
    }
    .akun-page .id-pill {
        display: inline-block; padding: .2rem .6rem; border-radius: 8px;
        background: #F3F8F8; border: 1px solid #DCE7E5; font-family: ui-monospace, SFMono-Regular, monospace; font-size: .8rem; color: var(--ink);
    }
    .akun-page .kelas-pill {
        display: inline-block; padding: .22rem .65rem; border-radius: 999px;
        background: var(--teal-50); border: 1px solid var(--teal-100); font-size: .78rem; font-weight: 700; color: var(--teal-900);
    }
    .akun-page .reset-btn {
        display: inline-flex; align-items: center; gap: .4rem; padding: .42rem .85rem; border-radius: 10px;
        border: 1px solid var(--amber-line); background: var(--amber-bg); color: var(--amber-ink);
        font-size: .78rem; font-weight: 700; cursor: pointer;
        transition: background-color .2s ease, transform .2s ease, box-shadow .2s ease;
    }
    .akun-page .reset-btn:hover { background: #F6E3A0; transform: translateY(-1px); box-shadow: 0 6px 14px -8px rgba(148,96,13,.45); }
    .akun-page .empty { padding: 2.5rem 1.5rem; text-align: center; color: var(--muted); font-size: .875rem; }

    @media (max-width: 640px) {
        .akun-page .card-top, .akun-page thead th, .akun-page tbody td { padding-left: 1rem; padding-right: 1rem; }
        .akun-page .search-wrap { max-width: none; }
    }
</style>
@include('admin.partials.page-head-styles')

<div class="akun-page">
    <header class="a-head">
        <div class="a-head-main">
            <span class="a-eyebrow"><i></i> Administrasi &middot; Akun Pengguna <span class="a-eyebrow-sep">&bull;</span> <time>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</time></span>
            <h2 class="a-head-title">Manajemen Akun Terdaftar</h2>
            <p class="a-head-desc">Kelola akun login Admin, Guru BK, dan Siswa serta lakukan reset password ke identitas default jika diperlukan.</p>
        </div>
    </header>

    <section class="card" aria-label="Daftar akun pengguna">
        <div class="card-top">
            <div class="tabs" role="tablist" aria-label="Filter peran akun">
                <button type="button" onclick="showTab('admin')" id="tab-admin" role="tab" aria-selected="true" class="tab-btn is-active">
                    Admin <span class="tab-count">{{ $admins->count() }}</span>
                </button>
                <button type="button" onclick="showTab('guru')" id="tab-guru" role="tab" aria-selected="false" class="tab-btn">
                    Guru BK <span class="tab-count">{{ $guruBks->count() }}</span>
                </button>
                <button type="button" onclick="showTab('siswa')" id="tab-siswa" role="tab" aria-selected="false" class="tab-btn">
                    Siswa <span class="tab-count">{{ $siswas->count() }}</span>
                </button>
            </div>

            <div class="search-wrap">
                <label for="akun-search" class="sr-only">Cari akun</label>
                <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <input id="akun-search" type="search" placeholder="Cari nama, email, NIP, atau NIS" autocomplete="off" class="search-input">
            </div>
        </div>

        <div id="content-admin" class="tab-content overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col" style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $a)
                        <tr class="akun-row" data-search="{{ mb_strtolower($a->name . ' ' . $a->email) }}">
                            <td>
                                <div class="who">
                                    <span class="av" aria-hidden="true">{{ mb_strtoupper(mb_substr($a->name ?: 'A', 0, 1)) }}</span>
                                    <span class="font-bold">{{ $a->name }}</span>
                                </div>
                            </td>
                            <td><span class="id-pill">{{ $a->email }}</span></td>
                            <td style="text-align:right;">
                                <form action="{{ route('admin.akun.reset', ['role' => 'admin', 'id' => $a->id]) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="reset-btn">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                                        Reset ke Email
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="empty">Belum ada akun admin terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="content-guru" class="tab-content hidden overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">NIP</th>
                        <th scope="col" style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($guruBks as $g)
                        <tr class="akun-row" data-search="{{ mb_strtolower($g->nama . ' ' . $g->nip) }}">
                            <td>
                                <div class="who">
                                    <span class="av" aria-hidden="true">{{ mb_strtoupper(mb_substr($g->nama ?: 'G', 0, 1)) }}</span>
                                    <span class="font-bold">{{ $g->nama }}</span>
                                </div>
                            </td>
                            <td><span class="id-pill">{{ $g->nip }}</span></td>
                            <td style="text-align:right;">
                                <form action="{{ route('admin.akun.reset', ['role' => 'guru', 'id' => $g->id]) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="reset-btn">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                                        Reset ke NIP
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="empty">Belum ada akun guru BK terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="content-siswa" class="tab-content hidden overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">NIS</th>
                        <th scope="col">Kelas</th>
                        <th scope="col" style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswas as $s)
                        <tr class="akun-row" data-search="{{ mb_strtolower($s->nama . ' ' . $s->nis . ' ' . ($s->kelas->nama ?? '')) }}">
                            <td>
                                <div class="who">
                                    <span class="av" aria-hidden="true">{{ mb_strtoupper(mb_substr($s->nama ?: 'S', 0, 1)) }}</span>
                                    <span class="font-bold">{{ $s->nama }}</span>
                                </div>
                            </td>
                            <td><span class="id-pill">{{ $s->nis }}</span></td>
                            <td><span class="kelas-pill">{{ $s->kelas->nama ?? '-' }}</span></td>
                            <td style="text-align:right;">
                                <form action="{{ route('admin.akun.reset', ['role' => 'siswa', 'id' => $s->id]) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="reset-btn">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                                        Reset ke NIS
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Belum ada akun siswa terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
function showTab(t) {
    document.querySelectorAll('.tab-content').forEach((el) => el.classList.add('hidden'));
    document.querySelectorAll('[id^="tab-"]').forEach((el) => {
        el.classList.remove('is-active');
        el.setAttribute('aria-selected', 'false');
    });
    const content = document.getElementById('content-' + t);
    const btn = document.getElementById('tab-' + t);
    if (content) content.classList.remove('hidden');
    if (btn) {
        btn.classList.add('is-active');
        btn.setAttribute('aria-selected', 'true');
    }
    filterAkun();
}

function filterAkun() {
    const q = (document.getElementById('akun-search')?.value || '').trim().toLowerCase();
    document.querySelectorAll('.tab-content:not(.hidden) .akun-row').forEach((row) => {
        row.classList.toggle('hidden', q !== '' && !(row.dataset.search || '').includes(q));
    });
}

document.getElementById('akun-search')?.addEventListener('input', filterAkun);
</script>
@endsection
