@props(['idPrefix' => 'password', 'minLength' => 6, 'requirementText' => null, 'differentFromCurrent' => false])
<div>
    <div class="sp-meter" aria-hidden="true"><span></span><span></span><span></span></div>
    <p id="{{ $idPrefix }}-strength-label" class="mt-1 text-xs font-semibold text-[#627A78]">Kekuatan password: belum diisi</p>
    <p id="{{ $idPrefix }}-requirement" class="sp-requirement mt-1 text-xs">{{ $requirementText ?: 'Minimal ' . $minLength . ' karakter (syarat password).' }}</p>
    @if($differentFromCurrent)<p id="{{ $idPrefix }}-different-rule" class="sp-requirement mt-1 text-xs">Password baru harus berbeda dari password saat ini.</p>@endif
</div>
