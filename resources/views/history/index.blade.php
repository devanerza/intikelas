@extends('layouts.app')

@section('title', 'Riwayat Pengambilan Mata Kuliah')

@section('content')
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Riwayat Pengambilan Mata Kuliah</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Tahun akademik, peserta, semester saat mengambil, dan dosen pengampu.</p>
    </header>

    <form method="GET" action="{{ route('history.index') }}" class="ui-card mt-6 flex flex-wrap items-end gap-4 p-4" role="search">
        <label class="flex min-w-48 flex-1 flex-col gap-1.5">
            <span class="ui-label text-light-on-surface">Tahun akademik</span>
            <select class="ui-input" name="tahun">
                <option value="">Semua tahun</option>
                @foreach ($years as $year)
                    <option value="{{ $year }}" @selected($tahun === $year)>{{ $year }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex min-w-48 flex-1 flex-col gap-1.5">
            <span class="ui-label text-light-on-surface">Mata kuliah</span>
            <select class="ui-input" name="mata_kuliah">
                <option value="">Semua mata kuliah</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected($courseId === $course->id)>{{ $course->code }} · {{ $course->name }}</option>
                @endforeach
            </select>
        </label>
        @if ($role === 'admin')
            <label class="flex min-w-48 flex-1 flex-col gap-1.5">
                <span class="ui-label text-light-on-surface">Mahasiswa</span>
                <select class="ui-input" name="mahasiswa">
                    <option value="">Semua mahasiswa</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" @selected($mahasiswaId === $student->id)>{{ $student->identity_number ?? '—' }} · {{ $student->name }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <div class="flex gap-3">
            <button type="submit" class="ui-btn-primary">Cari</button>
            @if ($tahun !== '' || $mahasiswaId || $courseId)
                <a href="{{ route('history.index') }}" class="ui-btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    @if ($history->isEmpty())
        <div class="ui-card mt-6 p-6">
            <p class="font-body text-body-md text-light-on-surface-variant">Belum ada riwayat pengambilan mata kuliah yang cocok.</p>
        </div>
    @else
        <section class="ui-card mt-6 overflow-hidden" aria-label="Riwayat pengambilan mata kuliah">
            <div class="overflow-x-auto">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th class="ui-th">Tahun Akademik</th>
                            <th class="ui-th">Mata Kuliah</th>
                            <th class="ui-th">Semester</th>
                            <th class="ui-th">Mahasiswa</th>
                            <th class="ui-th">Dosen Pengampu</th>
                            <th class="ui-th">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($history as $row)
                            <tr class="transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
                                <td class="ui-td tabular-nums">
                                    <p class="font-label text-label-md text-light-on-surface">{{ $row->academic_year ?? '—' }}</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $row->term ? ucfirst($row->term) : '—' }}</p>
                                </td>
                                <td class="ui-td">
                                    <p class="font-title text-title-md text-light-on-surface">{{ $row->course_code ?? '—' }} · {{ $row->course_name ?? '—' }}</p>
                                </td>
                                <td class="ui-td tabular-nums">{{ $row->semester ?? '—' }}</td>
                                <td class="ui-td">
                                    <p class="font-label text-label-md text-light-on-surface">{{ $row->student_name }}</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $row->student_number ?? '—' }}</p>
                                </td>
                                <td class="ui-td">{{ $row->lecturer_name ?? '—' }}</td>
                                <td class="ui-td">
                                    <span class="ui-badge {{ $row->removed_at === null ? 'ui-badge-green' : 'ui-badge-neutral' }}">{{ $row->removed_at === null ? 'Aktif' : 'Keluar' }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
        <div class="mt-6">{{ $history->links() }}</div>
    @endif
@endsection
