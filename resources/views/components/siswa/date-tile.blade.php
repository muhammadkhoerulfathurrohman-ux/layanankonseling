@props(['date', 'size' => 'normal', 'showWeekday' => false])
@php($tileDate = $date ? \Illuminate\Support\Carbon::parse($date)->locale('id') : null)
<div {{ $attributes->class(['flex shrink-0 flex-col items-center justify-center rounded-2xl border border-[#D3E6E3] bg-[#F1F8F7] text-center text-[#0F5C59]', $size === 'small' ? 'h-14 w-14' : 'h-[4.5rem] w-[4.5rem]']) }}>
    @if($tileDate)
        <span class="text-xl font-extrabold leading-none {{ $size === 'small' ? 'text-lg' : '' }}">{{ $tileDate->format('d') }}</span>
        <span class="mt-1 text-[10px] font-extrabold uppercase tracking-wide">{{ $tileDate->translatedFormat('M') }}</span>
        @if($showWeekday)<span class="mt-0.5 text-[9px] font-semibold text-[#56706E]">{{ $tileDate->translatedFormat('D') }}</span>@endif
    @else
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2Z"/></svg>
    @endif
</div>
