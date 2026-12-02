@props(['photoUrl' => null, 'initial', 'errorMessage' => null])
<div class="rounded-2xl border border-[#E2ECEB] bg-[#F8FBFA] p-4">
    <div class="flex flex-wrap items-center gap-4">
        <div id="profile-preview-wrap" class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-white bg-gradient-to-br from-[#16827D] to-[#0B4744] text-xl font-extrabold text-white shadow">
            @if($photoUrl)<img id="profile-preview" src="{{ $photoUrl }}" alt="Pratinjau foto profil" class="h-full w-full object-cover">@else<img id="profile-preview" src="" alt="Pratinjau foto profil" class="hidden h-full w-full object-cover"><span id="profile-initial">{{ $initial }}</span>@endif
        </div>
        <div class="min-w-0 flex-1">
            <button type="button" data-trigger-photo class="sp-picker inline-flex min-h-10 items-center rounded-xl bg-[#0F5C59] px-4 py-2 text-sm font-bold text-white hover:bg-[#16827D]">Pilih foto</button>
            <p id="selected-file-name" class="mt-2 break-all text-sm text-[#526967]">Belum ada file dipilih</p>
            <p class="mt-1 text-xs text-[#627A78]">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
        </div>
    </div>
    <input id="foto_profil" name="foto_profil" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" aria-invalid="{{ $errorMessage ? 'true' : 'false' }}" @if($errorMessage) aria-describedby="foto-error" @endif class="sr-only">
    @if($errorMessage)<p id="foto-error" class="mt-2 text-sm text-red-700">{{ $errorMessage }}</p>@endif
    <p id="photo-client-error" class="mt-2 hidden text-sm text-red-700" role="alert"></p>
    {{ $slot }}
</div>
