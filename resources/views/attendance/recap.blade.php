@extends('layouts.app')

@section('title', 'Rekap Presensi')

@section('content')
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Rekap Presensi Semua Kelas</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Pantau tingkat kehadiran dan jumlah sesi presensi pada kelas yang dapat Anda lihat.</p>
    </header>

    @if ($classes->isEmpty())
        <div class="ui-card mt-8 p-6">
            <p class="font-body text-body-md text-light-on-surface-variant">Belum ada kelas untuk ditampilkan pada rekap ini.</p>
        </div>
    @else
        <section class="ui-card mt-8 overflow-x-auto" aria-label="Rekap presensi">
            <table class="ui-table">
                <thead>
                    <tr>
                        <th class="ui-th">Kelas</th>
                        <th class="ui-th">Dosen Pengampu</th>
                        <th class="ui-th">Total Sesi</th>
                        <th class="ui-th">Rata-rata Hadir</th>
                        <th class="ui-th">Status Sesi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach ($classes as $class)
                        @php
                            $sessions = $class->attendanceSessions;
                            $closed = $sessions->filter(fn ($session) => $session->closed_at !== null);
                            $open = $sessions->count() - $closed->count();
                            $possible = $closed->count() * $class->students_count;
                            $present = $closed->sum(fn ($session) => $session->records->count());
                            $rate = $possible > 0 ? (int) round($present / $possible * 100) : null;
                        @endphp
                        <tr class="transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
                            <td class="ui-td">
                                <p class="font-title text-title-md text-light-on-surface">{{ $class->course->code }} · {{ $class->course->name }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant">Kelas {{ $class->name }}</p>
                            </td>
                            <td class="ui-td">{{ $class->lecturer->name }}</td>
                            <td class="ui-td tabular-nums">{{ $sessions->count() }} sesi</td>
                            <td class="ui-td">
                                @if ($rate === null)
                                    <span class="ui-badge ui-badge-neutral">—</span>
                                @else
                                    <span class="ui-badge {{ $rate >= 80 ? 'ui-badge-green' : 'ui-badge-yellow' }} tabular-nums">{{ $rate }}% Hadir</span>
                                @endif
                            </td>
                            <td class="ui-td">
                                <span class="ui-badge {{ $open ? 'ui-badge-blue' : 'ui-badge-neutral' }}">{{ $open ? $open.' Open' : 'Closed' }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    @endif
@endsection
