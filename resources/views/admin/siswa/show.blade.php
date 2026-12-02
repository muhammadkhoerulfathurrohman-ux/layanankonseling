@extends('layouts.admin')
@section('title', 'Profil Siswa')
@section('page-title', 'Profil siswa')

@section('content')
@php
    $namaSiswa = $siswa->nama ?: 'Siswa';
    $inisial = mb_strtoupper(mb_substr($namaSiswa, 0, 1));
    $akunAktif = filled($siswa->password);
    $guruPembimbing = $siswa->kelas?->guruBks ?? collect();
    $kelasNama = $siswa->kelas?->nama;
    $dataPribadi = [
        ['label' => 'Nama lengkap', 'nilai' => $siswa->nama],
        ['label' => 'NIS', 'nilai' => $siswa->nis],
        ['label' => 'Kelas', 'nilai' => $kelasNama],
        ['label' => 'Terdaftar sejak', 'nilai' => $siswa->created_at?->locale('id')->translatedFormat('d F Y')],
        ['label' => 'Terakhir diperbarui', 'nilai' => $siswa->updated_at?->locale('id')->translatedFormat('d F Y')],
    ];
@endphp

@once
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&display=swap">
@endonce
<style>
    .student-profile { --sp-teal-950:#052F2D; --sp-teal-900:#0F5C59; --sp-teal-700:#16827D; --sp-teal-100:#D6ECE9; --sp-teal-50:#EEF7F6; --sp-amber:#E8BF52; --sp-line:#DCE7E5; --sp-ink:#0E3B38; --sp-muted:#56706E; --sp-shadow:0 1px 2px rgba(15,92,89,.05),0 10px 30px -14px rgba(15,92,89,.2); --sp-ease:cubic-bezier(.22,1,.36,1); }
    @keyframes sp-rise { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:none; } }
    .student-profile [data-reveal] { animation:sp-rise .65s var(--sp-ease) backwards; animation-delay:calc(var(--i,0) * 85ms); }
    .student-profile .profile-identity { position:relative; isolation:isolate; overflow:hidden; border:1px solid #C7D8D6; border-radius:22px; padding:1.75rem 2rem; color:#0B2624; background:linear-gradient(90deg,transparent,rgba(232,191,82,.65),transparent) top/100% 1px no-repeat,radial-gradient(480px circle at 92% 16%,rgba(22,130,125,.10),transparent 66%),linear-gradient(135deg,#fff 0%,#F5FBFA 56%,#EAF5F3 100%); box-shadow:0 1px 2px rgba(15,92,89,.05),0 20px 48px -28px rgba(15,92,89,.30); }
    .student-profile .profile-identity::after { content:''; position:absolute; right:-130px; top:-165px; width:460px; height:460px; z-index:-1; border-radius:50%; pointer-events:none; background:repeating-radial-gradient(circle,transparent 0 79px,rgba(22,130,125,.10) 79px 80px); }
    .student-profile .profile-identity-inner { position:relative; z-index:1; display:flex; align-items:flex-start; justify-content:space-between; gap:1.25rem; }
    .student-profile .profile-avatar { display:flex; width:5.5rem; height:5.5rem; flex:0 0 5.5rem; align-items:center; justify-content:center; overflow:hidden; border:3px solid #fff; border-radius:50%; color:#fff; background:linear-gradient(135deg,#16827D,#0B4B48); box-shadow:0 0 0 3px rgba(22,130,125,.20),0 12px 26px -10px rgba(15,92,89,.35); font-size:2rem; font-weight:800; }
    .student-profile .profile-eyebrow { display:inline-flex; align-items:center; gap:.45rem; color:#0F5C59; font-size:.75rem; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
    .student-profile .profile-eyebrow::before { content:''; width:16px; height:3px; border-radius:99px; background:linear-gradient(90deg,#0F5C59,#E8BF52); }
    .student-profile .profile-name { margin-top:.3rem; color:#0B2624; font-family:'Bricolage Grotesque','Manrope',ui-sans-serif,system-ui,sans-serif; font-size:clamp(1.5rem,3vw,2rem); font-weight:800; letter-spacing:-.025em; line-height:1.15; }
    .student-profile .profile-chips { display:flex; flex-wrap:wrap; gap:.5rem; margin-top:.9rem; }
    .student-profile .profile-chip { display:inline-flex; align-items:center; gap:.35rem; min-height:30px; border:1px solid #C7D8D6; border-radius:999px; padding:.25rem .75rem; color:#364F4E; background:rgba(255,255,255,.88); font-size:.75rem; font-weight:700; }
    .student-profile .profile-chip--gold { border-color:#EBD3A0; color:#7A4E08; background:#FBEFD5; }
    .student-profile .profile-actions { display:flex; flex-wrap:wrap; justify-content:flex-end; gap:.6rem; }
    .student-profile .profile-action { display:inline-flex; min-height:42px; align-items:center; justify-content:center; gap:.4rem; border:1px solid #C7D8D6; border-radius:11px; padding:.6rem 1rem; color:#364F4E; background:#fff; font-size:.825rem; font-weight:700; text-decoration:none; transition:transform .25s ease,background-color .2s ease,border-color .2s ease,color .2s ease; }
    .student-profile .profile-action:hover { transform:translateY(-1px); background:#EEF7F6; border-color:#16827D; color:#0F5C59; }
    .student-profile .profile-action--edit { border-color:transparent; color:#fff; background:linear-gradient(135deg,#16827D,#0F5C59); box-shadow:0 10px 20px -12px rgba(15,92,89,.75); }
    .student-profile .profile-action--edit:hover { color:#fff; border-color:transparent; background:linear-gradient(135deg,#16827D,#0A4744); }
    .student-profile .profile-action:focus-visible { outline:2px solid #16827D; outline-offset:2px; }
    .student-profile .profile-card { overflow:hidden; border:1px solid var(--sp-line); border-radius:20px; background:#fff; box-shadow:var(--sp-shadow); }
    .student-profile .profile-card-head { padding:1.2rem 1.4rem; border-bottom:1px solid var(--sp-line); background:linear-gradient(180deg,#fff,#F8FBFA); }
    .student-profile .profile-card-title { color:var(--sp-ink); font-size:1.05rem; font-weight:800; }
    .student-profile .profile-card-subtitle { margin-top:.25rem; color:var(--sp-muted); font-size:.8rem; }
    .student-profile .profile-card-body { padding:1.25rem 1.4rem; }
    .student-profile .profile-fields { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem 1.5rem; }
    .student-profile .profile-field dt { color:#62807F; font-size:.7rem; font-weight:800; letter-spacing:.06em; text-transform:uppercase; }
    .student-profile .profile-field dd { margin-top:.3rem; color:#0B2624; font-size:.9rem; font-weight:700; overflow-wrap:anywhere; }
    .student-profile .profile-field dd.is-empty { color:#8AA3A2; font-weight:600; }
    .student-profile .profile-note { margin-top:1rem; border:1px solid #D6ECE9; border-radius:12px; padding:.75rem .9rem; color:#365B58; background:#F3F9F8; font-size:.75rem; line-height:1.5; }
    .student-profile .account-status { display:inline-flex; align-items:center; gap:.4rem; border:1px solid #B3D9D4; border-radius:999px; padding:.3rem .7rem; color:#0F6B66; background:#DFF2EF; font-size:.75rem; font-weight:800; }
    .student-profile .profile-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.75rem; }
    .student-profile .profile-stat { border:1px solid #DCE7E5; border-radius:14px; padding:.9rem; background:linear-gradient(135deg,#fff,#F7FBFA); }
    .student-profile .profile-stat-label { color:#56706E; font-size:.7rem; font-weight:700; }
    .student-profile .profile-stat-value { margin-top:.4rem; color:#0B2624; font-size:1.65rem; font-weight:800; line-height:1; font-variant-numeric:tabular-nums; }
    .student-profile .last-service { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:.75rem; padding:.9rem 0; border-bottom:1px solid #E8F0EF; }
    .student-profile .last-service:last-child { border-bottom:0; }
    .student-profile .service-date { color:#56706E; font-size:.75rem; font-weight:700; white-space:nowrap; }
    .student-profile .service-type { color:#0B2624; font-size:.875rem; font-weight:800; }
    .student-profile .service-teacher { margin-top:.2rem; color:#62807F; font-size:.75rem; }
    .student-profile .service-status { display:inline-flex; border:1px solid; border-radius:999px; padding:.25rem .65rem; font-size:.7rem; font-weight:800; white-space:nowrap; }
    .student-profile .service-status--selesai { border-color:#B3D9D4; color:#0F6B66; background:#DFF2EF; }
    .student-profile .service-status--terjadwal { border-color:#BFD8DE; color:#24566A; background:#E6F0F2; }
    .student-profile .service-status--ditunda { border-color:#F1DCA6; color:#94600D; background:#FBEFD5; }
    .student-profile .service-status--dibatalkan { border-color:#F8CACA; color:#B42318; background:#FDECEC; }
    .student-profile .profile-empty { padding:2rem 1rem; text-align:center; color:#62807F; font-size:.875rem; }
    .student-profile .profile-empty-icon { display:inline-flex; width:3rem; height:3rem; align-items:center; justify-content:center; border-radius:50%; color:#0F5C59; background:#D6ECE9; }
    @media(max-width:1023px) { .student-profile .profile-identity-inner { flex-direction:column; } .student-profile .profile-actions { justify-content:flex-start; } .student-profile .profile-stats { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media(max-width:639px) { .student-profile .profile-identity,.student-profile .profile-card-head,.student-profile .profile-card-body { padding:1rem; } .student-profile .profile-fields { grid-template-columns:1fr; gap:.9rem; } .student-profile .profile-actions { width:100%; } .student-profile .profile-action { flex:1; } }
    @media(prefers-reduced-motion:reduce) { .student-profile *, .student-profile *::before, .student-profile *::after { animation:none !important; transition-duration:.01ms !important; } }
</style>

<div class="student-profile space-y-6" aria-labelledby="profile-page-title">
    <nav aria-label="Breadcrumb" class="text-sm text-slate-600" data-reveal style="--i:0;">
        <ol class="flex flex-wrap items-center gap-2">
            <li><a href="{{ route('admin.dashboard') }}" class="rounded text-teal-800 hover:text-teal-600 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500">Administrasi</a></li>
            <li aria-hidden="true" class="text-slate-400">/</li>
            <li><a href="{{ $urlDaftar }}" class="rounded text-teal-800 hover:text-teal-600 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500">Data Siswa</a></li>
            <li aria-hidden="true" class="text-slate-400">/</li>
            <li class="font-semibold text-slate-700" aria-current="page">{{ $namaSiswa }}</li>
        </ol>
    </nav>

    <h2 id="profile-page-title" class="sr-only">Profil siswa</h2>

    <section class="profile-identity" data-reveal style="--i:1;" aria-label="Identitas siswa">
        <div class="profile-identity-inner">
            <div class="flex min-w-0 items-center gap-5">
                <span class="profile-avatar">
                    @if($siswa->foto_profil)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siswa->foto_profil) }}" alt="Foto {{ $namaSiswa }}" class="h-full w-full object-cover">
                    @else
                        {{ $inisial }}
                    @endif
                </span>
                <div class="min-w-0">
                    <p class="profile-eyebrow">Profil siswa</p>
                    <h1 class="profile-name break-words">{{ $namaSiswa }}</h1>
                    <div class="profile-chips">
                        <span class="profile-chip profile-chip--gold">NIS {{ $siswa->nis ?: 'Belum diisi' }}</span>
                        <span class="profile-chip">{{ $kelasNama ?: 'Belum ada kelas' }}</span>
                        @if($akunAktif)<span class="profile-chip">Akun aktif</span>@else<span class="profile-chip">Akun belum aktif</span>@endif
                    </div>
                </div>
            </div>
            <div class="profile-actions">
                <a href="{{ route('admin.siswa.edit', $siswa) }}" class="profile-action profile-action--edit">Edit</a>
                <a href="{{ $urlDaftar }}" class="profile-action">Kembali ke daftar</a>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="profile-card" data-reveal style="--i:2;" aria-labelledby="data-pribadi-title">
            <header class="profile-card-head">
                <h2 id="data-pribadi-title" class="profile-card-title">Data pribadi</h2>
                <p class="profile-card-subtitle">Informasi yang tersedia pada data siswa.</p>
            </header>
            <dl class="profile-card-body profile-fields">
                @foreach($dataPribadi as $field)
                    @php $kosong = blank($field['nilai']); @endphp
                    <div class="profile-field">
                        <dt>{{ $field['label'] }}</dt>
                        <dd @class(['is-empty' => $kosong])>{{ $kosong ? 'Belum diisi' : $field['nilai'] }}</dd>
                    </div>
                @endforeach
                <div class="profile-field">
                    <dt>Foto profil</dt>
                    <dd class="flex items-center gap-3">
                        @if($siswa->foto_profil)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siswa->foto_profil) }}" alt="Foto {{ $namaSiswa }}" class="h-11 w-11 rounded-full border border-slate-200 object-cover">
                        @else
                            <span class="is-empty">Belum diunggah</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </section>

        <section class="profile-card" data-reveal style="--i:3;" aria-labelledby="akun-pendamping-title">
            <header class="profile-card-head">
                <h2 id="akun-pendamping-title" class="profile-card-title">Akun dan pendampingan</h2>
                <p class="profile-card-subtitle">Akun siswa dan guru BK yang ditugaskan ke kelasnya.</p>
            </header>
            <div class="profile-card-body space-y-5">
                <dl class="profile-fields">
                    <div class="profile-field"><dt>Login memakai</dt><dd>NIS</dd></div>
                    <div class="profile-field"><dt>NIS untuk masuk</dt><dd>{{ $siswa->nis ?: 'Belum diisi' }}</dd></div>
                    <div class="profile-field"><dt>Guru BK pembimbing</dt><dd @class(['is-empty' => $guruPembimbing->isEmpty()])>{{ $guruPembimbing->isNotEmpty() ? $guruPembimbing->pluck('nama')->join(', ') : 'Belum dibagikan' }}</dd></div>
                    <div class="profile-field"><dt>Tahun ajaran aktif</dt><dd @class(['is-empty' => !$tahunAjaranAktif])>@if($tahunAjaranAktif){{ $tahunAjaranAktif->tahun.' · Semester '.$tahunAjaranAktif->semester }}@else<span>Belum ada tahun ajaran aktif</span><br><a href="{{ route('admin.tahun-ajaran.index') }}" class="mt-1 inline-block text-xs font-bold text-teal-700 underline">Atur tahun ajaran</a>@endif</dd></div>
                </dl>
                <p class="profile-note">Siswa masuk menggunakan NIS. Pembimbing mengikuti pembagian guru BK untuk kelas siswa.</p>
            </div>
        </section>

        <section class="profile-card lg:col-span-2" data-reveal style="--i:4;" aria-labelledby="ringkasan-layanan-title">
            <header class="profile-card-head flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="ringkasan-layanan-title" class="profile-card-title">Ringkasan layanan</h2>
                    <p class="profile-card-subtitle">Ringkasan aktivitas layanan tanpa menampilkan catatan konseling.</p>
                </div>
                <p class="text-xs font-semibold text-slate-600">Layanan terakhir:
                    <strong class="text-slate-800">{{ $ringkasan['tanggal_terakhir'] ? \Illuminate\Support\Carbon::parse($ringkasan['tanggal_terakhir'])->locale('id')->translatedFormat('d F Y') : 'Belum ada layanan' }}</strong>
                </p>
            </header>
            <div class="profile-card-body">
                <div class="profile-stats mb-5">
                    <div class="profile-stat"><p class="profile-stat-label">Total rencana</p><p class="profile-stat-value">{{ $ringkasan['total_rencana'] }}</p></div>
                    <div class="profile-stat"><p class="profile-stat-label">Terjadwal</p><p class="profile-stat-value">{{ $ringkasan['terjadwal'] }}</p></div>
                    <div class="profile-stat"><p class="profile-stat-label">Selesai</p><p class="profile-stat-value">{{ $ringkasan['selesai'] }}</p></div>
                    <div class="profile-stat"><p class="profile-stat-label">Jurnal terisi</p><p class="profile-stat-value">{{ $ringkasan['total_jurnal'] }}</p></div>
                </div>

                @if($layananTerbaru->isEmpty())
                    <div class="profile-empty">
                        <span class="profile-empty-icon" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3v3m8-3v3M4 9h16M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/></svg></span>
                        <p class="mt-3 font-semibold">Belum ada riwayat layanan untuk siswa ini.</p>
                    </div>
                @else
                    <h3 class="mb-1 text-sm font-extrabold text-slate-800">Lima layanan terakhir</h3>
                    <div>
                        @foreach($layananTerbaru as $layanan)
                            @php
                                $statusLabel = match($layanan->status) { 'selesai' => 'Selesai', 'terjadwal' => 'Terjadwal', 'ditunda' => 'Ditunda', 'dibatalkan' => 'Dibatalkan', default => ucfirst($layanan->status) };
                                $jenisLayanan = $layanan->jenis_layanan === 'Lainnya' && $layanan->jenis_layanan_ket ? 'Lainnya: '.$layanan->jenis_layanan_ket : $layanan->jenis_layanan;
                            @endphp
                            <article class="last-service">
                                <div class="min-w-0 flex-1">
                                    <p class="service-type">{{ $jenisLayanan }}</p>
                                    <p class="service-teacher">Guru BK: {{ $layanan->guru_nama ?: 'Belum dibagikan' }}</p>
                                </div>
                                <time class="service-date" datetime="{{ $layanan->tanggal?->format('Y-m-d') }}">{{ $layanan->tanggal?->locale('id')->translatedFormat('d M Y') ?? 'Tanggal belum diisi' }}</time>
                                <span class="service-status service-status--{{ $layanan->status }}">{{ $statusLabel }}</span>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
