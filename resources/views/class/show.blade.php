@extends('layouts.app')

@section('title', $class->course->code.' · Kelas '.$class->name)

@section('content')
    @php $students = $class->students()->orderBy('name')->get(); @endphp

    <header class="flex flex-col gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <span class="ui-badge ui-badge-blue">{{ $class->course->code }} · Kelas {{ $class->name }}</span>
            <span class="ui-badge ui-badge-green">Aktif</span>
        </div>
        <h1 class="font-headline text-headline-lg text-light-on-surface">Peserta Kelas — {{ $class->course->name }}</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">
            Dosen pengampu: {{ $class->lecturer->name }} · Periode {{ $class->period->academic_year }} {{ ucfirst($class->period->term) }}
        </p>
    </header>

    <nav class="mt-6 flex flex-wrap gap-2" aria-label="Navigasi kelas">
        <a href="{{ route('attendance.index', $class) }}" class="ui-btn-secondary">Presensi</a>
        <a href="{{ route('materials.index', $class) }}" class="ui-btn-secondary">Materi</a>
        <a href="{{ route('assignments.index', $class) }}" class="ui-btn-secondary">Tugas</a>
    </nav>

    <section class="ui-card mt-6 overflow-hidden" aria-labelledby="participants-heading">
        <div class="border-b border-light-outline-variant p-6">
            <h2 class="font-title text-title-lg text-light-on-surface" id="participants-heading">Daftar Peserta</h2>
            <p class="mt-1 font-body text-body-md text-light-on-surface-variant">{{ $students->count() }} mahasiswa terdaftar aktif.</p>
        </div>
        @if ($students->isEmpty())
            <p class="p-6 font-body text-body-md text-light-on-surface-variant">Belum ada mahasiswa yang terdaftar pada kelas ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th class="ui-th">NIM</th>
                            <th class="ui-th">Semester</th>
                            <th class="ui-th">Nama Mahasiswa</th>
                            <th class="ui-th">Email</th>
                            <th class="ui-th">Tanggal Masuk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($students as $student)
                            <tr class="transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
                                <td class="ui-td tabular-nums">{{ $student->identity_number ?? '—' }}</td>
                                <td class="ui-td tabular-nums">{{ $student->semester ?? '—' }}</td>
                                <td class="ui-td font-label text-label-md text-light-on-surface">{{ $student->name }}</td>
                                <td class="ui-td">{{ $student->email }}</td>
                                <td class="ui-td tabular-nums">{{ $student->pivot->enrolled_at ? \Illuminate\Support\Carbon::parse($student->pivot->enrolled_at)->translatedFormat('d M Y') : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
