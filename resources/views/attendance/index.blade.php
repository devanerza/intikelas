@extends('layouts.app')

@section('title', 'Presensi · '.$class->course->code)

@section('content')
    @php
        $openSession = $sessions->first(fn ($session) => $session->isOpen());
        $studentCount = $class->students()->count();
        $isLecturer = auth()->user()->can('attendance.manage') && $class->lecturer_id === auth()->id();
    @endphp

    <header class="flex flex-col gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <span class="ui-badge ui-badge-blue">{{ $class->course->code }} · Kelas {{ $class->name }}</span>
            @if ($openSession) <span class="ui-badge ui-badge-green">Open</span> @endif
        </div>
        <h1 class="font-headline text-headline-lg text-light-on-surface">Presensi Kelas</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">
            Buka sesi sesuai jadwal dan batas waktu. Maksimal satu sesi Open per kelas.
        </p>
    </header>

    @if (session('status'))
        <p class="ui-status mt-6" role="status">{{ session('status') }}</p>
    @endif

    @if ($openSession)
        <section class="ui-card mt-6 flex flex-col gap-4 border-pastel-green p-6" aria-labelledby="open-session-heading">
            <div class="flex flex-wrap items-center gap-2">
                <span class="ui-badge ui-badge-green">Open</span>
                <span class="ui-badge ui-badge-blue tabular-nums">{{ $openSession->opened_at->translatedFormat('d M Y, H:i') }}</span>
                @if ($isLecturer)
                    <span class="ui-badge ui-badge-neutral tabular-nums">{{ $openSession->records_count }} dari {{ $studentCount }} mahasiswa telah menekan Hadir</span>
                @endif
            </div>
            <h2 class="font-title text-title-lg text-light-on-surface" id="open-session-heading">{{ $openSession->title }}</h2>

            @can('checkin', $openSession)
                @php $checkedIn = $openSession->records()->where('student_id', auth()->id())->exists(); @endphp
                @if ($checkedIn)
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="ui-badge ui-badge-green"><span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>Kehadiran tercatat!</span>
                    </div>
                @else
                    <form method="POST" action="{{ route('attendance.checkin', $openSession) }}">
                        @csrf
                        <button type="submit" class="ui-btn-primary px-6 py-3"><span class="material-symbols-outlined text-title-md" aria-hidden="true">how_to_reg</span>Hadir</button>
                    </form>
                @endif
            @endcan

            @can('close', $openSession)
                <form method="POST" action="{{ route('attendance.close', $openSession) }}">
                    @csrf
                    <button type="submit" class="ui-btn-danger"><span class="material-symbols-outlined text-title-md" aria-hidden="true">lock</span>Tutup Sesi</button>
                </form>
            @endcan
        </section>
    @elseif ($isLecturer)
        <form method="POST" action="{{ route('attendance.store', $class) }}" class="ui-card mt-6 flex max-w-2xl flex-col gap-4 p-6">
            @csrf
            <label class="flex flex-col gap-1.5" for="title">
                <span class="ui-label text-light-on-surface">Judul pertemuan</span>
                <input class="ui-input" id="title" name="title" maxlength="150" required placeholder="Pertemuan 7 — REST API">
            </label>
            <button type="submit" class="ui-btn-primary self-start"><span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>Buka Sesi Presensi</button>
        </form>
    @endif

    <section class="mt-8" aria-labelledby="sessions-heading">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-title text-title-lg text-light-on-surface" id="sessions-heading">Daftar Pertemuan Semester Ini</h2>
            <a href="{{ route('attendance.recap') }}" class="font-label text-label-md text-light-primary hover:underline">Lihat rekap presensi</a>
        </div>

        @if ($sessions->isEmpty())
            <div class="ui-card mt-4 p-6">
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada sesi presensi pada kelas ini.</p>
            </div>
        @else
            <div class="ui-card mt-4 overflow-x-auto">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th class="ui-th">Pertemuan</th>
                            <th class="ui-th">Tanggal &amp; Batas Waktu</th>
                            <th class="ui-th">Status</th>
                            @if ($isLecturer) <th class="ui-th">Hadir</th> @endif
                            <th class="ui-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($sessions as $session)
                            @php $checkedIn = $session->records()->where('student_id', auth()->id())->exists(); @endphp
                            <tr class="transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low {{ $session->isOpen() ? 'bg-pastel-blue/30' : '' }}">
                                <td class="ui-td">{{ $session->title }}</td>
                                <td class="ui-td tabular-nums">{{ $session->opened_at->translatedFormat('d M Y, H:i') }}</td>
                                <td class="ui-td">
                                    <span class="ui-badge {{ $session->isOpen() ? 'ui-badge-green' : 'ui-badge-neutral' }}">{{ $session->isOpen() ? 'Open' : 'Closed' }}</span>
                                </td>
                                @if ($isLecturer)
                                    <td class="ui-td tabular-nums">{{ $session->records_count }} / {{ $studentCount }}</td>
                                @endif
                                <td class="ui-td text-right">
                                    @can('close', $session)
                                        <form method="POST" action="{{ route('attendance.close', $session) }}">
                                            @csrf
                                            <button type="submit" class="font-label text-label-md text-on-pastel-red hover:underline">Tutup Sesi</button>
                                        </form>
                                    @elseif (! $isLecturer)
                                        @if ($session->isOpen())
                                            @if ($checkedIn)
                                                <span class="ui-badge ui-badge-green">Hadir</span>
                                            @else
                                                <form method="POST" action="{{ route('attendance.checkin', $session) }}">
                                                    @csrf
                                                    <button type="submit" class="font-label text-label-md text-light-primary hover:underline">Hadir</button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="ui-badge {{ $checkedIn ? 'ui-badge-green' : 'ui-badge-red' }}">{{ $checkedIn ? 'Hadir' : 'Tidak Hadir' }}</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
