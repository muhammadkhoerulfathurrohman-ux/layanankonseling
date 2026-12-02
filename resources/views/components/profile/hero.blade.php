@props(['name', 'photoUrl' => null, 'identifierLabel', 'identifier', 'roleLabel', 'contextChip', 'note', 'titleId', 'initial' => null])
@php($profileInitial = $initial ?: mb_strtoupper(mb_substr($name ?: 'G', 0, 1)))
<section class="sp-hero" data-reveal style="--i:0" aria-labelledby="{{ $titleId }}">
    <div class="relative z-10 flex flex-col gap-5 sm:flex-row sm:items-center">
        <div class="sp-avatar" id="profile-avatar-main">
            @if($photoUrl)<img src="{{ $photoUrl }}" alt="Foto {{ $name }}">@else<span>{{ $profileInitial }}</span>@endif
            <button type="button" data-trigger-photo class="sp-camera" aria-label="Pilih foto profil" title="Pilih foto profil">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8h3l1.5-2h7L17 8h3v11H4z"/><circle cx="12" cy="13" r="3.2"/></svg>
            </button>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-extrabold uppercase tracking-[.16em] text-[#F3D775]">{{ $roleLabel }}</p>
            <h2 id="{{ $titleId }}" class="mt-1 break-words text-2xl font-extrabold tracking-tight text-white sm:text-3xl">{{ $name }}</h2>
            <div class="mt-3 flex flex-wrap gap-2">
                <span class="sp-chip sp-chip-gold">{{ $identifierLabel }} {{ $identifier }}</span>
                <span class="sp-chip">{{ $contextChip }}</span>
                <span class="sp-chip">Akun aktif</span>
            </div>
            <p class="mt-3 text-xs leading-relaxed text-[#D8ECE9]">{{ $note }}</p>
        </div>
    </div>
</section>
