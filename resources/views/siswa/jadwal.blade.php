@extends('layouts.siswa')
@section('title', 'Jadwal Layanan')
@section('page-title', 'Jadwal Layanan')

@section('content')
<div class="student-portal-list space-y-6">
    <x-siswa.page-hero title="Jadwal Layanan" subtitle="Pantau jadwal layanan bimbingan konselingmu.">
        <x-slot:summary>
            @foreach([['Akan datang', $jadwalCounts['akan_datang']], ['Selesai', $jadwalCounts['selesai']], ['Total', $jadwalCounts['total']]] as [$label, $count])
                <div class="flex min-h-[60px] min-w-[98px] flex-1 flex-col items-center justify-center rounded-2xl border border-[#DCE7E5] bg-white px-3.5 py-2 text-center shadow-[0_1px_2px_rgba(15,92,89,.04)] sm:flex-none">
                    <p class="text-lg font-extrabold tabular-nums leading-none text-[#0F5C59]">{{ $count }}</p>
                    <p class="mt-1.5 text-[11px] font-bold text-[#5C7776]">{{ $label }}</p>
                </div>
            @endforeach
        </x-slot:summary>
    </x-siswa.page-hero>

    <div class="grid min-w-0 gap-6 lg:grid-cols-[minmax(0,1fr)_340px] lg:items-start">
        <div class="contents">
            <section class="relative isolate min-w-0 overflow-hidden rounded-[22px] border border-[#C7D8D6] bg-[linear-gradient(90deg,transparent,rgba(232,191,82,.65),transparent)_top/100%_1px_no-repeat,radial-gradient(420px_circle_at_92%_14%,rgba(22,130,125,.10),transparent_66%),linear-gradient(135deg,#fff_0%,#F5FBFA_56%,#EAF5F3_100%)] p-5 text-[#0B2624] shadow-[0_1px_2px_rgba(15,92,89,.05),0_18px_40px_-26px_rgba(15,92,89,.28)] lg:col-start-1 lg:row-start-1" data-reveal style="--i:1" aria-labelledby="next-schedule-title">
                <div class="pointer-events-none absolute -right-24 -top-28 -z-10 h-72 w-72 rounded-full bg-[repeating-radial-gradient(circle,transparent_0_59px,rgba(22,130,125,.09)_59px_60px)]" aria-hidden="true"></div>
                @if($jadwalBerikutnya)
                    @php
                        $daysLeft = (int) today()->diffInDays($jadwalBerikutnya->tanggal, false);
                        $countdown = $daysLeft <= 0 ? 'Hari ini' : ($daysLeft === 1 ? 'Besok' : $daysLeft . ' hari lagi');
                    @endphp
                    <div class="flex min-h-[72px] min-w-0 items-center gap-4">
                        <x-siswa.date-tile :date="$jadwalBerikutnya->tanggal" size="small" />
                        <div class="min-w-0 flex-1">
                            <p class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-[.14em] text-[#0F5C59]"><span class="h-1.5 w-1.5 rounded-full bg-[#E8BF52]" aria-hidden="true"></span>Jadwal berikutnya</p>
                            <h2 id="next-schedule-title" class="mt-1 truncate text-base font-extrabold text-[#0B2624]">{{ $jadwalBerikutnya->jenis_layanan }}@if($jadwalBerikutnya->jenis_layanan === 'Lainnya' && $jadwalBerikutnya->jenis_layanan_ket)<span class="font-semibold text-[#5C7776]"> · {{ $jadwalBerikutnya->jenis_layanan_ket }}</span>@endif</h2>
                            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-[#5C7776]">{{ $jadwalBerikutnya->tanggal->locale('id')->translatedFormat('l, d F Y') }} · {{ substr((string) $jadwalBerikutnya->jam, 0, 5) }} WIB · {{ $jadwalBerikutnya->tempat ?: 'Tempat belum ditentukan' }}</p>
                            <p class="mt-1 truncate text-[11px] font-bold text-[#0F5C59]">Guru BK · {{ $jadwalBerikutnya->guruBk->nama ?? 'Belum ditentukan' }}</p>
                        </div>
                        <span class="shrink-0 rounded-full border border-[#EBD3A0] bg-[#FBEFD5] px-3 py-1.5 text-center text-xs font-extrabold text-[#7A4E08]">{{ $countdown }}</span>
                    </div>
                @else
                    <div class="flex min-h-[72px] items-center gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-[#B3D9D4] bg-white text-[#0F5C59] shadow-sm"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2Z"/></svg></span>
                        <div><p class="text-[10px] font-extrabold uppercase tracking-[.14em] text-[#0F5C59]">Jadwal berikutnya</p><h2 id="next-schedule-title" class="mt-1 font-extrabold text-[#0B2624]">Belum ada jadwal mendatang</h2><p class="mt-1 text-xs text-[#5C7776]">Jadwal terdekat akan muncul di sini.</p></div>
                    </div>
                @endif
            </section>

            <nav class="flex flex-wrap gap-2 lg:col-start-1 lg:row-start-2" aria-label="Filter jadwal layanan" data-reveal style="--i:2">
                @foreach([['akan_datang','Akan datang',$jadwalCounts['tab_akan_datang']],['selesai','Selesai',$jadwalCounts['selesai']],['semua','Semua',$jadwalCounts['total']]] as [$key,$label,$count])
                    <a href="{{ request()->fullUrlWithQuery(['filter' => $key, 'page' => null]) }}#daftar-jadwal" @if($filter === $key) aria-current="page" @endif class="inline-flex min-h-10 items-center gap-2 rounded-full border px-4 py-2 text-sm font-bold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#16827D] {{ $filter === $key ? 'border-[#0F5C59] bg-[#0F5C59] text-white shadow-sm' : 'border-[#D3E0DF] bg-white text-[#365B58] hover:border-[#16827D] hover:bg-[#EEF7F6]' }}">
                        {{ $label }}<span class="rounded-full px-2 py-0.5 text-xs {{ $filter === $key ? 'bg-white/15 text-white' : 'bg-[#EEF7F6] text-[#0F5C59]' }}">{{ $count }}</span>
                    </a>
                @endforeach
            </nav>

            <section id="daftar-jadwal" class="min-w-0 lg:col-start-1 lg:row-start-3" aria-label="Agenda jadwal layanan" data-reveal style="--i:3">
                @if($jadwals->count())
                    @php
                        $pageItems = $jadwals->getCollection();
                        $groups = [];
                        $todayDate = today();
                        if ($filter === 'akan_datang') {
                            $groupOrder = ['Terlewat', 'Hari ini', 'Besok', 'Minggu ini', 'Bulan ini', 'Selanjutnya'];
                            foreach ($pageItems as $item) {
                                $date = $item->tanggal->copy()->startOfDay();
                                if ($item->status === 'ditunda') $group = 'Selanjutnya';
                                elseif ($date->lt($todayDate)) $group = 'Terlewat';
                                elseif ($date->equalTo($todayDate)) $group = 'Hari ini';
                                elseif ($date->equalTo($todayDate->copy()->addDay())) $group = 'Besok';
                                elseif ($date->lte($todayDate->copy()->endOfWeek(\Carbon\Carbon::SUNDAY))) $group = 'Minggu ini';
                                elseif ($date->month === $todayDate->month && $date->year === $todayDate->year) $group = 'Bulan ini';
                                else $group = 'Selanjutnya';
                                $groups[$group][] = $item;
                            }
                        } else {
                            $groups = $pageItems->groupBy(fn ($item) => $item->tanggal->format('Y-m'))->all();
                            uksort($groups, fn ($a, $b) => strcmp($b, $a));
                        }
                    @endphp

                    @if($filter === 'akan_datang')
                        @foreach($groupOrder as $groupLabel)
                            @if(!empty($groups[$groupLabel]))
                                <div class="mb-7 last:mb-0">
                                    <h2 class="mb-3 flex items-center gap-2 text-xs font-extrabold uppercase tracking-[.12em] {{ $groupLabel === 'Terlewat' ? 'text-[#8A5A08]' : 'text-[#56706E]' }}">
                                        <span>{{ $groupLabel }}</span><span class="text-[10px] font-semibold normal-case tracking-normal text-[#718582]">· {{ count($groups[$groupLabel]) }}</span><span class="h-px flex-1 bg-[#DCE7E5]"></span>
                                    </h2>
                                    <div class="space-y-3">
                                        @foreach($groups[$groupLabel] as $j)
                                            @include('siswa.partials.jadwal-agenda-card', ['j' => $j, 'overdue' => $groupLabel === 'Terlewat', 'showCountdown' => $groupLabel !== 'Terlewat'])
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @else
                        @foreach($groups as $monthKey => $items)
                            @php $monthDate = \Illuminate\Support\Carbon::createFromFormat('!Y-m', $monthKey)->locale('id'); @endphp
                            <div class="mb-7 last:mb-0">
                                <h2 class="mb-3 flex items-center gap-2 text-sm font-extrabold text-[#365B58]"><span>{{ ucfirst($monthDate->translatedFormat('F Y')) }}</span><span class="text-[10px] font-semibold text-[#718582]">· {{ count($items) }}</span><span class="h-px flex-1 bg-[#DCE7E5]"></span></h2>
                                <div class="space-y-3">
                                    @foreach($items as $j)
                                        @include('siswa.partials.jadwal-agenda-card', ['j' => $j, 'overdue' => false, 'showCountdown' => false])
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif
                @else
                    <div class="rounded-2xl border border-dashed border-[#C8D9D7] bg-white px-5 py-12 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EEF7F6] text-[#0F5C59]"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2-2H5a2 2 0 01-2-2V6a2 2 0 012-2Z"/></svg></span>
                        <h2 class="mt-3 font-extrabold text-[#183B38]">{{ $filter === 'selesai' ? 'Belum ada layanan yang selesai' : ($filter === 'semua' ? 'Belum ada jadwal layanan' : 'Belum ada jadwal mendatang') }}</h2>
                        <p class="mt-1 text-sm text-[#56706E]">{{ $filter === 'semua' ? 'Jadwal akan muncul setelah dibuat oleh Guru BK.' : 'Jadwal layanan akan diperbarui oleh Guru BK.' }}</p>
                    </div>
                @endif
                @if($jadwals->hasPages())<div class="mt-5 rounded-xl border border-[#E3ECEB] bg-white px-4 py-4">{{ $jadwals->onEachSide(1)->links() }}</div>@endif
            </section>

            <details id="kalender-siswa" open class="group min-w-0 overflow-hidden rounded-[20px] border border-[#D3E0DF] bg-white shadow-sm md:col-start-1 md:row-start-4 md:max-w-[420px] md:justify-self-start lg:sticky lg:top-24 lg:col-start-2 lg:row-span-4 lg:row-start-1 lg:mb-0 lg:max-w-none" data-reveal style="--i:4" aria-label="Kalender jadwal layanan">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 font-bold text-[#183B38] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-3px] focus-visible:outline-[#16827D] [&::-webkit-details-marker]:hidden md:hidden">
                    <span class="flex items-center gap-2"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 text-[#0F5C59]"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2-2H5a2 2 0 01-2-2V6a2 2 0 012-2Z"/></svg>Lihat kalender</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 transition-transform group-open:rotate-180"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                </summary>
                <div class="max-w-[420px] p-5 md:max-w-none md:pt-5 lg:max-w-none">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-sm font-extrabold capitalize text-[#183B38]">{{ $calendarMonth->translatedFormat('F Y') }}</h2>
                        <div class="flex gap-1">
                            <a href="{{ request()->fullUrlWithQuery(['bulan' => $calendarMonth->copy()->subMonth()->format('Y-m'), 'page' => null]) }}#kalender-siswa" class="flex h-8 w-8 items-center justify-center rounded-lg text-[#365B58] hover:bg-[#EEF7F6] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#16827D]" aria-label="Bulan sebelumnya"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/></svg></a>
                            <a href="{{ request()->fullUrlWithQuery(['bulan' => $calendarMonth->copy()->addMonth()->format('Y-m'), 'page' => null]) }}#kalender-siswa" class="flex h-8 w-8 items-center justify-center rounded-lg text-[#365B58] hover:bg-[#EEF7F6] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#16827D]" aria-label="Bulan berikutnya"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg></a>
                        </div>
                    </div>
                    <div class="mt-4 grid grid-cols-7 gap-y-2 text-center">
                        @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $weekday)<span class="text-[10px] font-bold text-[#718582]">{{ $weekday }}</span>@endforeach
                        @foreach($calendarWeeks as $week)
                            @foreach($week as $day)
                                @php
                                    $dayKey = $day->format('Y-m-d');
                                    $dayMarks = $calendarMarks->get($dayKey, collect());
                                    $markNames = $dayMarks->map(fn ($mark) => $mark->jenis_layanan === 'Lainnya' && $mark->jenis_layanan_ket ? 'Lainnya: ' . $mark->jenis_layanan_ket : $mark->jenis_layanan)->unique()->implode(', ');
                                    $dayLabel = $day->locale('id')->translatedFormat('l, d F Y');
                                @endphp
                                <div class="relative mx-auto flex h-8 w-8 flex-col items-center justify-center rounded-full text-xs {{ $day->month === $calendarMonth->month ? 'text-[#365B58]' : 'text-[#A3B2B0]' }} {{ $day->isToday() ? 'bg-[#0F5C59] font-extrabold text-white' : '' }}" @if($dayMarks->isNotEmpty()) title="{{ $dayLabel }}: {{ $markNames }}" aria-label="{{ $dayLabel }}: {{ $markNames }}" @else aria-label="{{ $dayLabel }}" @endif>
                                    <span>{{ $day->format('j') }}</span>
                                    @if($dayMarks->isNotEmpty())<span class="absolute bottom-0.5 flex gap-0.5">@foreach($dayMarks->take(3) as $mark)<i class="h-1 w-1 rounded-full {{ $mark->status === 'selesai' ? 'bg-[#16827D]' : ($mark->status === 'dibatalkan' ? 'bg-[#D88787]' : ($mark->status === 'ditunda' ? 'bg-[#D49A31]' : 'bg-[#E8BF52]')) }}" aria-hidden="true"></i>@endforeach</span>@endif
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                    <div class="mt-4 flex flex-wrap gap-x-4 gap-y-2 border-t border-[#E8F0EF] pt-3 text-[10px] font-semibold text-[#56706E]"><span class="flex items-center gap-1.5"><i class="h-1.5 w-1.5 rounded-full bg-[#E8BF52]"></i>Terjadwal</span><span class="flex items-center gap-1.5"><i class="h-1.5 w-1.5 rounded-full bg-[#16827D]"></i>Selesai</span></div>
                </div>
            </details>

            <aside class="flex min-w-0 items-start gap-3 rounded-xl border border-[#B3D9D4] bg-[#EAF6F4] px-4 py-3 text-sm text-[#164D49] md:col-start-1 md:row-start-5 lg:col-start-1 lg:row-start-4" data-reveal style="--i:5" role="note">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="mt-0.5 h-4 w-4 shrink-0 text-[#0F5C59]"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 11v5m0-8h.01"/></svg>
                <p class="min-w-0 leading-relaxed">Jadwal dibuat oleh Guru BK. Setelah mengisi Jurnal Layanan Responsif, tunggu tindak lanjut dari Guru BK.</p>
            </aside>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendar = document.getElementById('kalender-siswa');
    if (!calendar) return;
    try {
        const savedState = sessionStorage.getItem('kalender-siswa-terbuka');
        if (window.innerWidth < 768 && savedState !== null) calendar.open = savedState === '1';
    } catch (error) { /* Kalender tetap bisa dibuka jika penyimpanan sesi tidak tersedia. */ }
    calendar.addEventListener('toggle', function () {
        if (window.innerWidth < 768) {
            try { sessionStorage.setItem('kalender-siswa-terbuka', calendar.open ? '1' : '0'); } catch (error) { /* Abaikan jika penyimpanan sesi tidak tersedia. */ }
        }
    });
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 768) calendar.open = true;
        else {
            try {
                const savedState = sessionStorage.getItem('kalender-siswa-terbuka');
                if (savedState !== null) calendar.open = savedState === '1';
            } catch (error) { /* Kalender tetap bisa dibuka jika penyimpanan sesi tidak tersedia. */ }
        }
    });
});
</script>
@endsection
