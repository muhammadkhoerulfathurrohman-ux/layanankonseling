@php
    $today = today();
    $daysUntil = (int) $today->diffInDays($j->tanggal, false);
    $countdownText = $daysUntil <= 0 ? 'Hari ini' : ($daysUntil === 1 ? 'Besok' : $daysUntil . ' hari lagi');
    $accent = $overdue ? 'border-l-[#D49A31]' : match ($j->status) {
        'selesai' => 'border-l-[#16827D]',
        'ditunda' => 'border-l-[#D49A31]',
        'dibatalkan' => 'border-l-[#D88787]',
        default => 'border-l-[#0F5C59]',
    };
@endphp
<article class="group relative flex min-h-[112px] min-w-0 items-center gap-4 overflow-hidden rounded-2xl border border-[#DCE7E5] border-l-4 {{ $accent }} bg-white p-5 shadow-[0_4px_14px_-10px_rgba(5,47,45,.28)] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_12px_24px_-14px_rgba(5,47,45,.32)]" data-reveal>
    <div class="shrink-0"><x-siswa.date-tile :date="$j->tanggal" size="small" show-weekday /></div>
    <div class="min-w-0 flex-1 space-y-2">
        <h3 class="break-words text-sm font-extrabold leading-snug text-[#183B38] sm:text-base">{{ $j->jenis_layanan }}@if($j->jenis_layanan === 'Lainnya' && $j->jenis_layanan_ket)<span class="font-semibold text-[#56706E]"> · {{ $j->jenis_layanan_ket }}</span>@endif</h3>
        <div class="flex min-w-0 flex-wrap items-center gap-x-3 gap-y-1.5 text-xs font-medium text-[#526966]">
            <span class="inline-flex items-center gap-1.5"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5 text-[#0F5C59]"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>{{ substr((string) $j->jam, 0, 5) }} WIB</span>
            <span class="inline-flex min-w-0 items-center gap-1.5"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5 shrink-0 text-[#0F5C59]"><path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1116 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span class="break-words">{{ $j->tempat ?: 'Tempat belum ditentukan' }}</span></span>
        </div>
        <p class="flex min-w-0 items-center gap-1.5 text-xs text-[#526966]"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#D8ECE9] text-[9px] font-extrabold text-[#0F5C59]" aria-hidden="true">{{ mb_strtoupper(mb_substr($j->guruBk->nama ?? 'G', 0, 1)) }}</span><span class="truncate">Guru BK · {{ $j->guruBk->nama ?? 'Belum ditentukan' }}</span></p>
        <div class="flex flex-wrap items-center gap-2 md:hidden">
            <x-siswa.status-badge :status="$j->status" />
            @if($showCountdown && $j->status === 'terjadwal')<span class="rounded-full bg-[#EAF6F4] px-2.5 py-1 text-[11px] font-bold text-[#0B4744]">{{ $countdownText }}</span>@endif
            @if($overdue)<span class="rounded-full bg-[#FFF5DF] px-2.5 py-1 text-[11px] font-bold text-[#754B00]">Terlewat</span>@endif
        </div>
    </div>
    <div class="hidden shrink-0 flex-col items-end justify-center gap-2 md:flex">
        <x-siswa.status-badge :status="$j->status" />
        @if($showCountdown && $j->status === 'terjadwal')<span class="text-[11px] font-bold text-[#0F5C59]">{{ $countdownText }}</span>@endif
        @if($overdue)<span class="rounded-full bg-[#FFF5DF] px-2.5 py-1 text-[11px] font-bold text-[#754B00]">Terlewat</span>@endif
    </div>
</article>
