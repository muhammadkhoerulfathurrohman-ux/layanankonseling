@extends('layouts.siswa')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
@php
    $inisial = mb_strtoupper(mb_substr($siswa->nama ?: 'S', 0, 1));
    $passwordErrors = $errors->getBag('updatePassword');
    $profileErrors = $errors->getBag('default');
@endphp
<x-profile.styles />
@once
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&display=swap">
@endonce
<style>
    /* Selaraskan Profil Siswa dengan gaya Soft Tint tanpa mengubah komponen bersama */
    .student-profile-page { max-width: 100%; }
    .student-profile-page .sp-hero {
        border: 1px solid #C7D8D6;
        border-radius: 22px;
        padding: 1.85rem 2rem;
        color: #0B2624;
        background:
            linear-gradient(90deg, transparent, rgba(232, 191, 82, .65), transparent) top / 100% 1px no-repeat,
            radial-gradient(480px circle at 92% 16%, rgba(22, 130, 125, .10), transparent 66%),
            linear-gradient(135deg, #fff 0%, #F5FBFA 56%, #EAF5F3 100%);
        box-shadow: 0 1px 2px rgba(15, 92, 89, .05), 0 20px 48px -28px rgba(15, 92, 89, .30);
    }
    .student-profile-page .sp-hero::before { display: none; }
    .student-profile-page .sp-hero::after {
        left: auto;
        right: -130px;
        top: -165px;
        width: 460px;
        height: 460px;
        border-radius: 50%;
        opacity: 1;
        background: repeating-radial-gradient(circle, transparent 0 79px, rgba(22, 130, 125, .10) 79px 80px);
        -webkit-mask-image: none;
        mask-image: none;
    }
    .student-profile-page .sp-hero p.uppercase {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        color: #0F5C59;
        letter-spacing: .1em;
    }
    .student-profile-page .sp-hero p.uppercase::before {
        content: '';
        width: 16px;
        height: 3px;
        border-radius: 99px;
        background: linear-gradient(90deg, #0F5C59 0%, #E8BF52 100%);
    }
    .student-profile-page .sp-hero h2 {
        color: #0B2624;
        font-family: 'Bricolage Grotesque', 'Manrope', ui-sans-serif, system-ui, sans-serif;
        letter-spacing: -.025em;
    }
    .student-profile-page .sp-hero p.mt-3 { color: #5C7776; }
    .student-profile-page .sp-avatar {
        border-color: #fff;
        box-shadow: 0 0 0 3px rgba(22, 130, 125, .20), 0 12px 26px -10px rgba(15, 92, 89, .35);
    }
    .student-profile-page .sp-camera {
        border-color: #fff;
        color: #fff;
        background: #0F5C59;
        box-shadow: 0 4px 10px rgba(15, 92, 89, .32);
        transition: transform .2s ease, background-color .2s ease;
    }
    .student-profile-page .sp-camera:hover { background: #16827D; transform: scale(1.06); }
    .student-profile-page .sp-chip {
        border-color: #C7D8D6;
        color: #364F4E;
        background: rgba(255, 255, 255, .88);
    }
    .student-profile-page .sp-chip-gold {
        border-color: #EBD3A0;
        color: #7A4E08;
        background: #FBEFD5;
    }
    .student-profile-page .sp-card {
        border-color: #DCE7E5;
        box-shadow: 0 1px 2px rgba(15, 92, 89, .05), 0 14px 32px -20px rgba(15, 92, 89, .24);
    }
    .student-profile-page .sp-card-head h3 {
        font-family: 'Bricolage Grotesque', 'Manrope', ui-sans-serif, system-ui, sans-serif;
        letter-spacing: -.015em;
    }
    .student-profile-page .sp-button {
        transition: transform .25s cubic-bezier(.22, 1, .36, 1), box-shadow .2s ease, background-color .2s ease;
    }
    .student-profile-page .sp-button:hover { transform: translateY(-1px); }
    @media (max-width: 639px) { .student-profile-page .sp-hero { padding: 1.25rem; } .student-profile-top { flex-direction: column; align-items: flex-start; } .student-profile-back { width: 100%; justify-content: center; } }
    @media (prefers-reduced-motion: reduce) { .student-profile-page .sp-camera, .student-profile-page .sp-button, .student-profile-back { transition: none !important; } }
</style>

<main class="profile-page student-profile-page space-y-5">
    <div class="student-profile-top flex flex-wrap items-center justify-between gap-3 border-b border-[#DCE7E5] pb-4" data-reveal style="--i:0">
        <span class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[.08em] text-[#0F5C59]">
            <span class="inline-block h-[3px] w-4 rounded-full bg-gradient-to-r from-[#0F5C59] to-[#E8BF52]" aria-hidden="true"></span>
            Portal Siswa &middot; Profil Saya
        </span>
        <a href="{{ route('siswa.dashboard') }}" class="student-profile-back inline-flex min-h-[2.65rem] items-center gap-2 rounded-[11px] border border-[#C7D8D6] bg-white px-4 text-sm font-bold text-[#364F4E] transition hover:border-[#16827D] hover:bg-[#EEF7F6] hover:text-[#0F5C59]">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
            Kembali ke Dashboard
        </a>
    </div>
    <x-profile.hero
        :name="$siswa->nama"
        :photo-url="$siswa->foto_profil ? \Illuminate\Support\Facades\Storage::disk('public')->url($siswa->foto_profil) : null"
        identifier-label="NIS"
        :identifier="$siswa->nis"
        role-label="Profil siswa"
        :context-chip="'Kelas ' . ($siswa->kelas->nama ?? 'Belum ditentukan')"
        note="NIS adalah identitas login dan hanya dapat diubah oleh admin."
        title-id="student-profile-title"
        :initial="$inisial"
    />

    <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-5">
        <section class="sp-card lg:col-span-3" data-reveal style="--i:1" aria-labelledby="profile-form-title">
            <header class="sp-card-head">
                <h3 id="profile-form-title" class="text-lg font-extrabold text-[#0B2624]">Informasi profil</h3>
                <p class="mt-1 text-sm text-[#56706E]">Perbarui nama dan foto yang tampil di akun Anda.</p>
            </header>
            <form id="student-profile-form" action="{{ route('siswa.profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="sp-card-body space-y-5">
                    @if($profileErrors->any())
                        <div class="sp-error-summary" role="alert"><p class="font-bold">Profil belum dapat disimpan.</p><p class="mt-1">Periksa kembali isian yang ditandai.</p></div>
                    @endif
                    <div>
                        <label for="nama" class="mb-1.5 block text-sm font-bold text-[#183B38]">Nama lengkap <span class="text-red-600">*</span></label>
                        <input id="nama" name="nama" value="{{ old('nama', $siswa->nama) }}" required minlength="3" maxlength="100" autocomplete="name" aria-invalid="{{ $profileErrors->has('nama') ? 'true' : 'false' }}" aria-describedby="nama-help{{ $profileErrors->has('nama') ? ' nama-error' : '' }}" class="sp-input {{ $profileErrors->has('nama') ? 'sp-invalid' : '' }}">
                        <p id="nama-help" class="mt-1.5 text-xs text-[#627A78]">Nama akan ditampilkan pada akun dan riwayat layanan.</p>
                        @if($profileErrors->has('nama'))<p id="nama-error" class="mt-1 text-sm text-red-700">{{ $profileErrors->first('nama') }}</p>@endif
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nis-readonly" class="mb-1.5 block text-sm font-bold text-[#183B38]">NIS</label>
                            <div class="relative"><input id="nis-readonly" value="{{ $siswa->nis }}" readonly aria-readonly="true" class="sp-input pr-11"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#718684]"><rect x="5" y="10" width="14" height="11" rx="2"/><path stroke-linecap="round" d="M8 10V7a4 4 0 118 0v3"/></svg></div>
                            <p class="mt-1.5 text-xs text-[#627A78]">Hubungi admin untuk mengubah data ini.</p>
                        </div>
                        <div>
                            <label for="kelas-readonly" class="mb-1.5 block text-sm font-bold text-[#183B38]">Kelas</label>
                            <div class="relative"><input id="kelas-readonly" value="{{ $siswa->kelas->nama ?? 'Belum ditentukan' }}" readonly aria-readonly="true" class="sp-input pr-11"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#718684]"><rect x="5" y="10" width="14" height="11" rx="2"/><path stroke-linecap="round" d="M8 10V7a4 4 0 118 0v3"/></svg></div>
                            <p class="mt-1.5 text-xs text-[#627A78]">Hubungi admin untuk mengubah data ini.</p>
                        </div>
                    </div>

                    <x-profile.photo-upload :photo-url="$siswa->foto_profil ? \Illuminate\Support\Facades\Storage::disk('public')->url($siswa->foto_profil) : null" :initial="$inisial" :error-message="$profileErrors->first('foto_profil')">
                        @if($siswa->foto_profil)
                            <label class="mt-3 inline-flex items-center gap-2 text-sm font-medium text-[#425C59]"><input id="hapus_foto" name="hapus_foto" type="checkbox" value="1" @checked(old('hapus_foto')) class="rounded border-[#B5C8C7] text-[#0F5C59] focus:ring-[#16827D]">Hapus foto saat menyimpan</label>
                        @endif
                    </x-profile.photo-upload>
                </div>
                <footer class="flex justify-end border-t border-[#E8F0EF] bg-[#FBFDFC] p-4 sm:px-6">
                    <button id="save-profile-button" type="submit" class="sp-button inline-flex min-h-11 items-center justify-center rounded-xl bg-gradient-to-r from-[#0F5C59] to-[#16827D] px-5 py-2.5 font-bold text-white shadow-sm hover:shadow-md">Simpan profil</button>
                </footer>
            </form>
        </section>

        <section id="keamanan" class="sp-card scroll-mt-24 lg:col-span-2" data-reveal style="--i:2" aria-labelledby="security-title">
            <header class="sp-card-head">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EAF5F3] text-[#0F5C59]"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><rect x="5" y="10" width="14" height="11" rx="2"/><path stroke-linecap="round" d="M8 10V7a4 4 0 118 0v3"/></svg></span>
                    <div><h3 id="security-title" class="text-lg font-extrabold text-[#0B2624]">Ubah password</h3><p class="mt-1 text-sm leading-relaxed text-[#56706E]">Gunakan password yang kuat dan jangan dibagikan kepada siapa pun.</p></div>
                </div>
            </header>
            <form id="student-password-form" action="{{ route('siswa.password.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="sp-card-body space-y-4">
                    @if($passwordErrors->any())
                        <div class="sp-error-summary" role="alert" tabindex="-1" id="password-error-summary"><p class="font-bold">Password belum dapat diperbarui.</p><p class="mt-1">{{ $passwordErrors->first() }}</p></div>
                    @endif
                    <x-profile.password-field id="current_password" label="Password saat ini" autocomplete="current-password" :error-message="$passwordErrors->first('current_password')" error-id="current-password-error" />
                    <div>
                        <x-profile.password-field id="password" label="Password baru" autocomplete="new-password" minlength="6" described-by="password-strength-label password-requirement" :error-message="$passwordErrors->first('password')" error-id="password-error" toggle-label="password baru" />
                        <x-profile.password-strength id-prefix="password" min-length="6" />
                    </div>
                    <div>
                        <x-profile.password-field id="password_confirmation" label="Konfirmasi password baru" autocomplete="new-password" minlength="6" described-by="password-match-message" :error-message="$passwordErrors->first('password_confirmation')" error-id="password-confirmation-error" toggle-label="konfirmasi password" />
                        <p id="password-match-message" class="mt-1 text-xs text-[#627A78]" aria-live="polite">Masukkan kembali password baru.</p>
                    </div>
                </div>
                <footer class="border-t border-[#E8F0EF] bg-[#FBFDFC] p-4 sm:px-6">
                    <button id="save-password-button" type="submit" class="sp-button inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-[#0F5C59] bg-white px-5 py-2.5 font-bold text-[#0F5C59] hover:bg-[#EEF7F6]">Perbarui password</button>
                </footer>
            </form>
        </section>
    </div>
</main>
@endsection

@section('scripts')
<script>
(() => {
    const fileInput = document.getElementById('foto_profil');
    const filename = document.getElementById('selected-file-name');
    const preview = document.getElementById('profile-preview');
    let initial = document.getElementById('profile-initial');
    const mainAvatar = document.getElementById('profile-avatar-main');
    const photoError = document.getElementById('photo-client-error');
    const deletePhoto = document.getElementById('hapus_foto');
    const profileForm = document.getElementById('student-profile-form');
    const profileButton = document.getElementById('save-profile-button');
    const passwordForm = document.getElementById('student-password-form');
    const passwordButton = document.getElementById('save-password-button');
    const maxBytes = 2 * 1024 * 1024;
    const types = ['image/jpeg', 'image/png', 'image/webp'];
    const originalPhotoUrl = preview?.getAttribute('src') || '';

    const renderAvatar = (url) => {
        if (preview) {
            if (!initial) {
                initial = document.createElement('span');
                initial.id = 'profile-initial';
                initial.textContent = document.getElementById('nama')?.value.trim().charAt(0).toUpperCase() || 'S';
                preview.after(initial);
            }
            if (url) { preview.src = url; preview.classList.remove('hidden'); }
            else { preview.removeAttribute('src'); preview.classList.add('hidden'); }
            initial.textContent = document.getElementById('nama')?.value.trim().charAt(0).toUpperCase() || 'S';
            initial.classList.toggle('hidden', Boolean(url));
        }
        if (mainAvatar) {
            const existingImage = mainAvatar.querySelector('img');
            let existingInitial = mainAvatar.querySelector('span');
            if (!existingInitial) {
                existingInitial = document.createElement('span');
                existingInitial.textContent = document.getElementById('nama')?.value.trim().charAt(0).toUpperCase() || 'S';
                existingInitial.classList.add('hidden');
                mainAvatar.append(existingInitial);
            }
            if (url) {
                const image = existingImage || document.createElement('img');
                image.src = url;
                image.alt = 'Foto profil';
                if (!existingImage) mainAvatar.prepend(image);
                existingInitial?.classList.add('hidden');
            } else {
                existingImage?.remove();
                existingInitial?.classList.remove('hidden');
            }
        }
    };
    const setPhotoError = (message) => {
        if (!photoError) return;
        photoError.textContent = message;
        photoError.classList.toggle('hidden', !message);
    };

    document.querySelectorAll('[data-trigger-photo]').forEach((button) => button.addEventListener('click', () => fileInput?.click()));

    fileInput?.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        setPhotoError('');
        if (!file) {
            if (filename) filename.textContent = deletePhoto?.checked ? 'Foto akan dihapus saat disimpan' : 'Belum ada file dipilih';
            renderAvatar(deletePhoto?.checked ? '' : originalPhotoUrl);
            return;
        }
        const extension = file.name.split('.').pop()?.toLowerCase();
        if (!types.includes(file.type) || !['jpg', 'jpeg', 'png', 'webp'].includes(extension)) {
            fileInput.value = '';
            if (filename) filename.textContent = 'Belum ada file dipilih';
            setPhotoError('Pilih foto berformat JPG, PNG, atau WEBP.');
            return;
        }
        if (file.size > maxBytes) {
            fileInput.value = '';
            if (filename) filename.textContent = 'Belum ada file dipilih';
            setPhotoError('Ukuran foto maksimal 2 MB.');
            return;
        }
        if (deletePhoto) deletePhoto.checked = false;
        if (filename) filename.textContent = file.name;
        const reader = new FileReader();
        reader.onload = () => renderAvatar(reader.result);
        reader.readAsDataURL(file);
    });

    deletePhoto?.addEventListener('change', () => {
        if (deletePhoto.checked) {
            if (fileInput) fileInput.value = '';
            if (filename) filename.textContent = 'Foto akan dihapus saat disimpan';
            renderAvatar('');
        } else {
            if (filename) filename.textContent = 'Belum ada file dipilih';
            renderAvatar(originalPhotoUrl);
        }
    });

    profileForm?.addEventListener('submit', (event) => {
        const file = fileInput?.files?.[0];
        if (file && (!types.includes(file.type) || file.size > maxBytes)) {
            event.preventDefault();
            setPhotoError(file.size > maxBytes ? 'Ukuran foto maksimal 2 MB.' : 'Pilih foto berformat JPG, PNG, atau WEBP.');
            return;
        }
        if (profileButton) { profileButton.disabled = true; profileButton.textContent = 'Menyimpan...'; }
    });

    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.togglePassword);
            if (!input) return;
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(visible));
            const fieldName = input.id === 'current_password' ? 'password saat ini' : input.id === 'password' ? 'password baru' : 'konfirmasi password';
            button.setAttribute('aria-label', `${visible ? 'Sembunyikan' : 'Tampilkan'} ${fieldName}`);
        });
    });

    const newPassword = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');
    const meter = document.querySelectorAll('.sp-meter span');
    const strengthLabel = document.getElementById('password-strength-label');
    const requirement = document.getElementById('password-requirement');
    const matchMessage = document.getElementById('password-match-message');
    const updatePasswordHints = () => {
        const value = newPassword?.value || '';
        const minimumMet = value.length >= 6;
        const variety = [/[a-z]/.test(value), /[A-Z]/.test(value), /[0-9]/.test(value), /[^A-Za-z0-9]/.test(value)].filter(Boolean).length;
        const level = !value ? 0 : !minimumMet ? 1 : value.length >= 10 && variety >= 2 ? 3 : 2;
        meter.forEach((segment, index) => {
            segment.style.backgroundColor = index < level ? (level === 1 ? '#C2413B' : level === 2 ? '#D99A2B' : '#16827D') : '#DCE7E5';
        });
        if (strengthLabel) strengthLabel.textContent = `Kekuatan password: ${!value ? 'belum diisi' : level === 1 ? 'lemah' : level === 2 ? 'cukup' : 'kuat'}`;
        requirement?.classList.toggle('is-met', minimumMet);
        if (confirmation && matchMessage) {
            const hasConfirmation = confirmation.value.length > 0;
            const matches = hasConfirmation && confirmation.value === value;
            confirmation.setAttribute('aria-invalid', String(hasConfirmation && !matches));
            matchMessage.textContent = !hasConfirmation ? 'Masukkan kembali password baru.' : matches ? 'Konfirmasi password cocok.' : 'Konfirmasi password belum cocok.';
            matchMessage.className = `mt-1 text-xs ${!hasConfirmation ? 'text-[#627A78]' : matches ? 'font-semibold text-[#08766E]' : 'font-semibold text-red-700'}`;
        }
    };
    newPassword?.addEventListener('input', updatePasswordHints);
    confirmation?.addEventListener('input', updatePasswordHints);

    passwordForm?.addEventListener('submit', () => {
        if (passwordButton) { passwordButton.disabled = true; passwordButton.textContent = 'Memperbarui...'; }
    });

    if (window.location.hash === '#keamanan') {
        document.getElementById('keamanan')?.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
    }
    @if($profileErrors->has('foto_profil'))
        document.querySelector('[data-trigger-photo]')?.focus({ preventScroll: false });
    @else
        const firstInvalid = document.querySelector('[aria-invalid="true"]');
        firstInvalid?.focus({ preventScroll: false });
    @endif
    updatePasswordHints();
})();
</script>
@endsection
