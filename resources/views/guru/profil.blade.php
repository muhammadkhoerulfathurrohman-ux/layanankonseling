@extends('layouts.guru')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
@php
    $inisial = mb_strtoupper(mb_substr($guru->nama ?: 'G', 0, 1));
    $profileErrors = $errors->getBag('default');
    $passwordErrors = $errors->getBag('updatePassword');
    $photoUrl = $guru->foto_profil ? \Illuminate\Support\Facades\Storage::disk('public')->url($guru->foto_profil) : null;
@endphp
<x-profile.styles />
@once
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&display=swap">
@endonce
<style>
    /* Khusus halaman Profil Guru BK agar selaras dengan Dashboard soft tint (tidak memengaruhi Profil Siswa) */
    .guru-profile-page { max-width: 100%; }
    .guru-profile-page .sp-hero {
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
    .guru-profile-page .sp-hero::before { display: none; }
    .guru-profile-page .sp-hero::after {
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
    .guru-profile-page .sp-hero p.uppercase {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        color: #0F5C59;
        letter-spacing: .1em;
    }
    .guru-profile-page .sp-hero p.uppercase::before {
        content: '';
        width: 16px;
        height: 3px;
        border-radius: 99px;
        background: linear-gradient(90deg, #0F5C59 0%, #E8BF52 100%);
    }
    .guru-profile-page .sp-hero h2 {
        color: #0B2624;
        font-family: 'Bricolage Grotesque', 'Manrope', ui-sans-serif, system-ui, sans-serif;
        letter-spacing: -.025em;
    }
    .guru-profile-page .sp-hero p.mt-3 { color: #5C7776; }
    .guru-profile-page .sp-avatar {
        border-color: #fff;
        box-shadow: 0 0 0 3px rgba(22, 130, 125, .20), 0 12px 26px -10px rgba(15, 92, 89, .35);
    }
    .guru-profile-page .sp-camera {
        border-color: #fff;
        color: #fff;
        background: #0F5C59;
        box-shadow: 0 4px 10px rgba(15, 92, 89, .32);
        transition: transform .2s ease, background-color .2s ease;
    }
    .guru-profile-page .sp-camera:hover { background: #16827D; transform: scale(1.06); }
    .guru-profile-page .sp-chip {
        border-color: #C7D8D6;
        color: #364F4E;
        background: rgba(255, 255, 255, .88);
    }
    .guru-profile-page .sp-chip-gold {
        border-color: #EBD3A0;
        color: #7A4E08;
        background: #FBEFD5;
    }
    .guru-profile-page .sp-card {
        border-color: #DCE7E5;
        box-shadow: 0 1px 2px rgba(15, 92, 89, .05), 0 14px 32px -20px rgba(15, 92, 89, .24);
    }
    .guru-profile-page .sp-card-head h2 {
        font-family: 'Bricolage Grotesque', 'Manrope', ui-sans-serif, system-ui, sans-serif;
        letter-spacing: -.015em;
    }
    .guru-profile-page .sp-button {
        transition: transform .25s cubic-bezier(.22, 1, .36, 1), box-shadow .2s ease, background-color .2s ease;
    }
    .guru-profile-page .sp-button:hover { transform: translateY(-1px); }
    @media (max-width: 639px) { .guru-profile-page .sp-hero { padding: 1.25rem; } }
    @media (prefers-reduced-motion: reduce) { .guru-profile-page .sp-camera, .guru-profile-page .sp-button { transition: none !important; } }
</style>

<main class="profile-page guru-profile-page space-y-5">
    <x-profile.hero
        :name="$guru->nama"
        :photo-url="$photoUrl"
        identifier-label="NIP"
        :identifier="$guru->nip"
        role-label="Profil Guru BK"
        context-chip="Guru BK"
        note="NIP adalah identitas login dan hanya dapat diubah oleh admin."
        title-id="guru-profile-title"
        :initial="$inisial"
    />

    <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-5">
        <section class="sp-card lg:col-span-3" data-reveal style="--i:1" aria-labelledby="profile-form-title">
            <header class="sp-card-head">
                <h2 id="profile-form-title" class="text-lg font-extrabold text-[#0B2624]">Informasi profil</h2>
                <p class="mt-1 text-sm text-[#56706E]">Perbarui data yang tampil di akun Anda.</p>
            </header>
            <form id="guru-profile-form" action="{{ route('guru.profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="sp-card-body space-y-5">
                    @if($profileErrors->any())
                        <div class="sp-error-summary" role="alert" tabindex="-1" id="guru-profile-error-summary"><p class="font-bold">Profil belum dapat disimpan.</p><p class="mt-1">{{ $profileErrors->first() }}</p></div>
                    @endif
                    <div>
                        <label for="nama" class="mb-1.5 block text-sm font-bold text-[#183B38]">Nama lengkap <span class="text-red-600">*</span></label>
                        <input id="nama" name="nama" value="{{ old('nama', $guru->nama) }}" required maxlength="255" autocomplete="name" aria-invalid="{{ $profileErrors->has('nama') ? 'true' : 'false' }}" @if($profileErrors->has('nama')) aria-describedby="nama-error" @endif class="sp-input {{ $profileErrors->has('nama') ? 'sp-invalid' : '' }}">
                        @if($profileErrors->has('nama'))<p id="nama-error" class="mt-1 text-sm text-red-700">{{ $profileErrors->first('nama') }}</p>@endif
                    </div>
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-bold text-[#183B38]">Email <span class="text-red-600">*</span></label>
                        <input id="email" name="email" type="email" value="{{ old('email', $guru->email) }}" required autocomplete="email" aria-invalid="{{ $profileErrors->has('email') ? 'true' : 'false' }}" @if($profileErrors->has('email')) aria-describedby="email-error" @endif class="sp-input {{ $profileErrors->has('email') ? 'sp-invalid' : '' }}">
                        @if($profileErrors->has('email'))<p id="email-error" class="mt-1 text-sm text-red-700">{{ $profileErrors->first('email') }}</p>@endif
                    </div>
                    <div>
                        <label for="nip-readonly" class="mb-1.5 block text-sm font-bold text-[#183B38]">NIP</label>
                        <div class="relative"><input id="nip-readonly" value="{{ $guru->nip }}" readonly aria-readonly="true" class="sp-input cursor-not-allowed pr-11"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#718684]"><rect x="5" y="10" width="14" height="11" rx="2"/><path stroke-linecap="round" d="M8 10V7a4 4 0 118 0v3"/></svg></div>
                        <p class="mt-1.5 text-xs text-[#627A78]">Hubungi admin untuk mengubah data ini.</p>
                    </div>
                    <div>
                        <p class="mb-3 text-sm font-bold text-[#183B38]">Foto profil</p>
                        <x-profile.photo-upload :photo-url="$photoUrl" :initial="$inisial" :error-message="$profileErrors->first('foto_profil')" />
                    </div>
                </div>
                <footer class="flex flex-wrap items-center {{ $guru->foto_profil ? 'justify-between' : 'justify-end' }} gap-3 border-t border-[#E8F0EF] bg-[#FBFDFC] p-4 sm:px-6">
                    @if($guru->foto_profil)
                        <button type="submit" form="delete-photo-form" class="rounded-xl px-3.5 py-2 text-sm font-bold text-[#9A3434] transition hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#16827D]">Hapus foto</button>
                    @endif
                    <button id="save-profile-button" type="submit" class="sp-button inline-flex min-h-11 items-center justify-center rounded-xl bg-gradient-to-r from-[#0F5C59] to-[#16827D] px-5 py-2.5 font-bold text-white shadow-sm hover:shadow-md">Simpan profil</button>
                </footer>
            </form>
            @if($guru->foto_profil)
                <form id="delete-photo-form" action="{{ route('guru.profil.foto.hapus') }}" method="POST" class="hidden" onsubmit="return confirm('Hapus foto profil Anda?')">
                    @csrf
                    @method('DELETE')
                </form>
            @endif
        </section>

        <section id="keamanan" class="sp-card scroll-mt-24 lg:col-span-2" data-reveal style="--i:2" aria-labelledby="security-title">
            <header class="sp-card-head">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EAF5F3] text-[#0F5C59]"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><rect x="5" y="10" width="14" height="11" rx="2"/><path stroke-linecap="round" d="M8 10V7a4 4 0 118 0v3"/></svg></span>
                    <div><p class="text-[10px] font-extrabold uppercase tracking-[.12em] text-[#718582]">Keamanan akun</p><h2 id="security-title" class="mt-1 text-lg font-extrabold text-[#0B2624]">Ubah password</h2><p class="mt-1 text-sm leading-relaxed text-[#56706E]">Gunakan password yang kuat dan jangan dibagikan kepada siapa pun.</p></div>
                </div>
            </header>
            <form id="guru-password-form" action="{{ route('guru.profil.sandi') }}" method="POST">
                @csrf
                <div class="sp-card-body space-y-4">
                    @if($passwordErrors->any())
                        <div class="sp-error-summary" id="password-error-summary" role="alert" tabindex="-1"><p class="font-bold">Password belum dapat diperbarui.</p><p class="mt-1">{{ $passwordErrors->first() }}</p></div>
                    @endif
                    <x-profile.password-field id="current_password" label="Password saat ini" autocomplete="current-password" :error-message="$passwordErrors->first('current_password')" error-id="current-password-error" />
                    <div>
                        <x-profile.password-field id="password" label="Password baru" autocomplete="new-password" minlength="8" described-by="guru-password-strength-label guru-password-requirement guru-password-different-rule" :error-message="$passwordErrors->first('password')" error-id="password-error" toggle-label="password baru" />
                        <x-profile.password-strength id-prefix="guru-password" min-length="8" requirement-text="Minimal 8 karakter." different-from-current />
                    </div>
                    <div>
                        <x-profile.password-field id="password_confirmation" label="Konfirmasi password baru" autocomplete="new-password" minlength="8" described-by="guru-password-match-message" :error-message="$passwordErrors->first('password_confirmation')" error-id="password-confirmation-error" toggle-label="konfirmasi password" />
                        <p id="guru-password-match-message" class="mt-1 text-xs text-[#627A78]" aria-live="polite">Masukkan kembali password baru.</p>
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
    const profileForm = document.getElementById('guru-profile-form');
    const profileButton = document.getElementById('save-profile-button');
    const passwordForm = document.getElementById('guru-password-form');
    const passwordButton = document.getElementById('save-password-button');
    const maxBytes = 2 * 1024 * 1024;
    const types = ['image/jpeg', 'image/png', 'image/webp'];
    const originalPhotoUrl = preview?.getAttribute('src') || '';
    const namaInput = document.getElementById('nama');

    const renderAvatar = (url) => {
        if (preview) {
            if (!initial) {
                initial = document.createElement('span');
                initial.id = 'profile-initial';
                initial.textContent = namaInput?.value.trim().charAt(0).toUpperCase() || 'G';
                preview.after(initial);
            }
            if (url) { preview.src = url; preview.classList.remove('hidden'); }
            else { preview.removeAttribute('src'); preview.classList.add('hidden'); }
            initial.textContent = namaInput?.value.trim().charAt(0).toUpperCase() || 'G';
            initial.classList.toggle('hidden', Boolean(url));
        }
        if (mainAvatar) {
            const oldImage = mainAvatar.querySelector('img');
            let oldInitial = mainAvatar.querySelector('span');
            if (!oldInitial) {
                oldInitial = document.createElement('span');
                oldInitial.textContent = namaInput?.value.trim().charAt(0).toUpperCase() || 'G';
                oldInitial.classList.add('hidden');
                mainAvatar.append(oldInitial);
            }
            if (url) {
                const image = oldImage || document.createElement('img');
                image.src = url;
                image.alt = 'Foto profil';
                if (!oldImage) mainAvatar.prepend(image);
                oldInitial.classList.add('hidden');
            } else {
                oldImage?.remove();
                oldInitial.classList.remove('hidden');
            }
        }
    };
    const showPhotoError = (message) => {
        if (!photoError) return;
        photoError.textContent = message;
        photoError.classList.toggle('hidden', !message);
        fileInput?.setAttribute('aria-invalid', String(Boolean(message)));
        if (message) fileInput?.setAttribute('aria-describedby', 'photo-client-error');
        else fileInput?.removeAttribute('aria-describedby');
    };

    document.querySelectorAll('[data-trigger-photo]').forEach((button) => button.addEventListener('click', () => fileInput?.click()));
    namaInput?.addEventListener('input', () => {
        if (initial && !preview?.getAttribute('src')) initial.textContent = namaInput.value.trim().charAt(0).toUpperCase() || 'G';
        const heroInitial = mainAvatar?.querySelector('span');
        if (heroInitial && !mainAvatar?.querySelector('img')) heroInitial.textContent = namaInput.value.trim().charAt(0).toUpperCase() || 'G';
    });
    fileInput?.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        showPhotoError('');
        if (!file) { if (filename) filename.textContent = 'Belum ada file dipilih'; renderAvatar(originalPhotoUrl); return; }
        const extension = file.name.split('.').pop()?.toLowerCase();
        if (!types.includes(file.type) || !['jpg', 'jpeg', 'png', 'webp'].includes(extension)) {
            fileInput.value = '';
            if (filename) filename.textContent = 'Belum ada file dipilih';
            showPhotoError('Pilih foto berformat JPG, PNG, atau WEBP.');
            return;
        }
        if (file.size > maxBytes) {
            fileInput.value = '';
            if (filename) filename.textContent = 'Belum ada file dipilih';
            showPhotoError('Ukuran foto maksimal 2 MB.');
            return;
        }
        if (filename) filename.textContent = file.name;
        const reader = new FileReader();
        reader.onload = () => renderAvatar(reader.result);
        reader.readAsDataURL(file);
    });
    profileForm?.addEventListener('submit', (event) => {
        const file = fileInput?.files?.[0];
        if (file && (!types.includes(file.type) || file.size > maxBytes)) {
            event.preventDefault();
            showPhotoError(file.size > maxBytes ? 'Ukuran foto maksimal 2 MB.' : 'Pilih foto berformat JPG, PNG, atau WEBP.');
            return;
        }
        if (profileButton) { profileButton.disabled = true; profileButton.textContent = 'Menyimpan...'; }
    });

    document.querySelectorAll('[data-toggle-password]').forEach((button) => button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.togglePassword);
        if (!input) return;
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(visible));
        const label = input.id === 'current_password' ? 'password saat ini' : input.id === 'password' ? 'password baru' : 'konfirmasi password';
        button.setAttribute('aria-label', `${visible ? 'Sembunyikan' : 'Tampilkan'} ${label}`);
    }));

    const currentPassword = document.getElementById('current_password');
    const newPassword = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');
    const segments = document.querySelectorAll('#guru-password-form .sp-meter span');
    const strengthLabel = document.getElementById('guru-password-strength-label');
    const minimumRule = document.getElementById('guru-password-requirement');
    const differentRule = document.getElementById('guru-password-different-rule');
    const matchMessage = document.getElementById('guru-password-match-message');
    const updatePasswordHints = () => {
        const value = newPassword?.value || '';
        const minimumMet = value.length >= 8;
        const different = value.length > 0 && value !== (currentPassword?.value || '');
        const variety = [/[a-z]/.test(value), /[A-Z]/.test(value), /[0-9]/.test(value), /[^A-Za-z0-9]/.test(value)].filter(Boolean).length;
        const strength = !value ? 0 : !minimumMet ? 1 : value.length >= 12 && variety >= 2 ? 3 : 2;
        segments.forEach((segment, index) => { segment.style.backgroundColor = index < strength ? (strength === 1 ? '#C2413B' : strength === 2 ? '#D99A2B' : '#16827D') : '#DCE7E5'; });
        if (strengthLabel) strengthLabel.textContent = `Kekuatan password: ${!value ? 'belum diisi' : strength === 1 ? 'lemah' : strength === 2 ? 'cukup' : 'kuat'}`;
        minimumRule?.classList.toggle('is-met', minimumMet);
        differentRule?.classList.toggle('is-met', different);
        if (confirmation && matchMessage) {
            const hasValue = confirmation.value.length > 0;
            const matches = hasValue && confirmation.value === value;
            confirmation.setAttribute('aria-invalid', String(hasValue && !matches));
            matchMessage.textContent = !hasValue ? 'Masukkan kembali password baru.' : matches ? 'Konfirmasi password cocok.' : 'Konfirmasi password belum cocok.';
            matchMessage.className = `mt-1 text-xs ${!hasValue ? 'text-[#627A78]' : matches ? 'font-semibold text-[#08766E]' : 'font-semibold text-red-700'}`;
        }
    };
    currentPassword?.addEventListener('input', updatePasswordHints);
    newPassword?.addEventListener('input', updatePasswordHints);
    confirmation?.addEventListener('input', updatePasswordHints);
    passwordForm?.addEventListener('submit', () => { if (passwordButton) { passwordButton.disabled = true; passwordButton.textContent = 'Memperbarui...'; } });

    const profileError = document.querySelector('#guru-profile-form [aria-invalid="true"]');
    const passwordError = document.querySelector('#guru-password-form [aria-invalid="true"]');
    if (profileError) profileError.focus({ preventScroll: false });
    else if (passwordError) passwordError.focus({ preventScroll: false });
    updatePasswordHints();
})();
</script>
@endsection
