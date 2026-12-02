@props(['id', 'label', 'autocomplete', 'errorMessage' => null, 'errorId' => null, 'describedBy' => '', 'required' => true, 'minlength' => null, 'toggleLabel' => null])
@php
    $descriptions = trim($describedBy . ($errorMessage && $errorId ? ' ' . $errorId : ''));
@endphp
<div>
    <label for="{{ $id }}" class="mb-1.5 block text-sm font-bold text-[#183B38]">{{ $label }}</label>
    <div class="relative">
        <input id="{{ $id }}" name="{{ $id }}" type="password" @if($required) required @endif @if($minlength) minlength="{{ $minlength }}" @endif autocomplete="{{ $autocomplete }}" aria-invalid="{{ $errorMessage ? 'true' : 'false' }}" @if($descriptions !== '') aria-describedby="{{ $descriptions }}" @endif class="sp-input pr-12 {{ $errorMessage ? 'sp-invalid' : '' }}">
        <button type="button" class="sp-toggle absolute inset-y-0 right-1" data-toggle-password="{{ $id }}" aria-label="Tampilkan {{ $toggleLabel ?: mb_strtolower($label) }}" aria-pressed="false">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
        </button>
    </div>
    @if($errorMessage && $errorId)<p id="{{ $errorId }}" class="mt-1 text-sm text-red-700">{{ $errorMessage }}</p>@endif
</div>
