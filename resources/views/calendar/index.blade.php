@extends('layouts.app')

@section('title', 'Kalender Akademik')

@section('content')
    @php
        $gridStart = $month->copy()->startOfMonth()->startOfWeek(\Carbon\CarbonInterface::MONDAY);
        $gridEnd = $month->copy()->endOfMonth()->endOfWeek(\Carbon\CarbonInterface::MONDAY);
        $byDate = $events->groupBy(fn (array $item) => $item['starts_at']->toDateString());
        $todayKey = now()->toDateString();
        $tones = [
            'akademik' => 'ui-badge-blue', 'perkuliahan' => 'ui-badge-blue',
            'uts' => 'ui-badge-yellow', 'pengumuman' => 'ui-badge-yellow',
            'uas' => 'ui-badge-red', 'tugas' => 'ui-badge-red',
            'presensi' => 'ui-badge-green',
        ];
    @endphp

    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Kalender Akademik</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Jadwal akademik, perkuliahan, ujian, serta tenggat tugas dan sesi presensi kelas.</p>
        </div>
        @if ($canCreate)
            <a href="{{ route('calendar.create') }}" class="ui-btn-primary self-start"><span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>Tambah Event</a>
        @endif
    </header>

    @if (session('status'))
        <p class="ui-status mt-6" role="status">{{ session('status') }}</p>
    @endif

    <div class="mt-6 flex flex-wrap gap-2" aria-label="Legenda warna kegiatan">
        <span class="ui-badge ui-badge-blue">Akademik &amp; Perkuliahan</span>
        <span class="ui-badge ui-badge-yellow">UTS &amp; Pengumuman</span>
        <span class="ui-badge ui-badge-red">UAS &amp; Deadline Tugas</span>
        <span class="ui-badge ui-badge-green">Sesi Presensi</span>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <section class="ui-card overflow-hidden" aria-label="Kalender {{ $month->translatedFormat('F Y') }}">
            <div class="flex items-center justify-between gap-3 border-b border-light-outline-variant px-4 py-3">
                <a href="{{ route('calendar.index', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}" class="flex size-9 items-center justify-center rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low" aria-label="Bulan sebelumnya"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></a>
                <h2 class="font-title text-title-lg text-light-on-surface">{{ $month->translatedFormat('F Y') }}</h2>
                <div class="flex items-center gap-1">
                    <a href="{{ route('calendar.index') }}" class="rounded-md px-3 py-1.5 font-label text-label-md text-light-on-surface-variant hover:bg-light-surface-container-low">Hari Ini</a>
                    <a href="{{ route('calendar.index', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}" class="flex size-9 items-center justify-center rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low" aria-label="Bulan berikutnya"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></a>
                </div>
            </div>

            <div class="grid grid-cols-7 border-b border-light-outline-variant bg-light-surface-container-low">
                @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)
                    <div class="px-2 py-2 text-center font-label text-label-md text-light-on-surface-variant">{{ $weekday }}</div>
                @endforeach
            </div>

            <div class="grid grid-cols-7">
                @for ($day = $gridStart->copy(); $day->lte($gridEnd); $day->addDay())
                    @php $key = $day->toDateString(); $dayEvents = $byDate->get($key, collect()); @endphp
                    <div class="min-h-20 border-b border-r border-light-outline-variant p-1.5 {{ $key === $todayKey ? 'border-2 !border-light-primary' : '' }} {{ $day->month !== $month->month ? 'bg-light-surface-container-low' : '' }}">
                        <span class="block px-1 font-body text-body-sm tabular-nums {{ $key === $todayKey ? 'font-semibold text-light-primary' : 'text-light-on-surface-variant' }}">{{ $day->day }}</span>
                        <div class="mt-1 flex flex-col gap-1">
                            @foreach ($dayEvents->take(3) as $item)
                                <span class="ui-badge {{ $tones[$item['type']] ?? 'ui-badge-neutral' }} w-full max-w-full truncate" title="{{ $item['title'] }}">{{ $item['title'] }}</span>
                            @endforeach
                            @if ($dayEvents->count() > 3)
                                <span class="px-1 font-body text-body-sm text-light-on-surface-variant">+{{ $dayEvents->count() - 3 }} lainnya</span>
                            @endif
                        </div>
                    </div>
                @endfor
            </div>
        </section>

        <section class="ui-card h-fit p-6" aria-labelledby="today-heading">
            <h2 class="font-title text-title-lg text-light-on-surface" id="today-heading">Kegiatan Hari Ini</h2>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">{{ now()->translatedFormat('l, d F Y') }}</p>

            @if ($today->isEmpty())
                <p class="mt-6 font-body text-body-md text-light-on-surface-variant">Tidak ada kegiatan hari ini.</p>
            @else
                <ul class="mt-4 flex flex-col divide-y divide-light-outline-variant">
                    @foreach ($today as $item)
                        <li class="flex flex-col gap-1 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="ui-badge {{ $tones[$item['type']] ?? 'ui-badge-neutral' }}">{{ $item['type'] === 'presensi' ? 'Presensi' : ucfirst($item['type']) }}</span>
                                <span class="font-body text-body-sm tabular-nums text-light-on-surface-variant">{{ $item['starts_at']->format('H:i') }} WIB</span>
                            </div>
                            <p class="font-title text-title-md text-light-on-surface">{{ $item['title'] }}</p>
                            @if ($item['class'])
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $item['class']->course->code }} · {{ $item['class']->course->name }} (Kelas {{ $item['class']->name }})</p>
                            @else
                                <p class="font-body text-body-sm text-light-on-surface-variant">Semua pengguna</p>
                            @endif
                            @if ($item['editable'])
                                <a class="self-start font-label text-label-md text-light-primary hover:underline" href="{{ route('calendar.edit', $item['event']) }}">Ubah kegiatan</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
