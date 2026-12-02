@props(['status'])
@php
    $statusTampilan = [
        'terjadwal' => ['label' => 'Terjadwal', 'class' => 'border-[#B3D9D4] bg-[#EAF6F4] text-[#0B4744]', 'path' => 'M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2Z'],
        'selesai' => ['label' => 'Selesai', 'class' => 'border-[#0F5C59] bg-[#0F5C59] text-white', 'path' => 'm5 12 4 4L19 6'],
        'ditunda' => ['label' => 'Ditunda', 'class' => 'border-[#E8BF52] bg-[#FBF1CF] text-[#704B0A]', 'path' => 'M12 7v5l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0Z'],
        'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'border-[#F4B8B8] bg-[#FDECEC] text-[#8A1C1C]', 'path' => 'm7 7 10 10M17 7 7 17'],
    ];
    $badge = $statusTampilan[$status] ?? ['label' => ucfirst($status), 'class' => 'border-slate-300 bg-slate-100 text-slate-700', 'path' => 'M5 12h14'];
@endphp
<span {{ $attributes->class(['inline-flex min-h-7 items-center gap-1.5 whitespace-nowrap rounded-full border px-2.5 py-1 text-[11px] font-extrabold', $badge['class']]) }}>
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5"><path d="{{ $badge['path'] }}"/></svg>
    <span>{{ $badge['label'] }}</span>
</span>
