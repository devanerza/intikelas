@extends('layouts.app')

@section('title', 'Penilaian · '.$assignment->title)

@section('content')
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-2">
            <a class="w-fit font-label text-label-md text-light-primary hover:underline" href="{{ route('assignments.index', $class) }}">Tugas {{ $class->course->code }}</a>
            <h1 class="font-headline text-headline-lg text-light-on-surface">Penilaian Tugas</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $assignment->title }} · Deadline {{ $assignment->due_at->translatedFormat('d M Y, H:i') }} WIB</p>
            <div class="flex flex-wrap gap-2">
                <span class="ui-badge {{ $assignment->isPublished() ? 'ui-badge-green' : 'ui-badge-yellow' }}">{{ $assignment->isPublished() ? 'Sudah dipublikasikan' : 'Belum dipublikasikan' }}</span>
                @if ($assignment->isPublished())
                    <span class="font-body text-body-sm tabular-nums text-light-on-surface-variant">Dipublikasikan {{ $assignment->grades_published_at->translatedFormat('d M Y, H:i') }} WIB</span>
                @endif
            </div>
        </div>
        @can('publish', $assignment)
            @unless ($assignment->isPublished())
                <form method="POST" action="{{ route('submissions.publish', $assignment) }}">
                    @csrf
                    <button type="submit" class="ui-btn-primary self-start"><span class="material-symbols-outlined text-title-md" aria-hidden="true">publish</span>Publikasikan Nilai</button>
                </form>
            @endunless
        @endcan
    </header>

    @if (session('status'))
        <p class="ui-status mt-6" role="status">{{ session('status') }}</p>
    @endif

    @if ($submissions->isEmpty())
        <div class="ui-card mt-8 p-6">
            <p class="font-body text-body-md text-light-on-surface-variant">Belum ada jawaban masuk.</p>
        </div>
    @else
        <section class="ui-card mt-8 overflow-x-auto" aria-label="Daftar submission">
            <table class="ui-table">
                <thead>
                    <tr>
                        <th class="ui-th">NIM &amp; Nama</th>
                        <th class="ui-th">Waktu Kirim</th>
                        <th class="ui-th">Berkas</th>
                        <th class="ui-th">Nilai (0–100)</th>
                        <th class="ui-th">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach ($submissions as $submission)
                        <tr class="transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
                            <td class="ui-td">
                                <p class="font-label text-label-md text-light-on-surface">{{ $submission->student->name }}</p>
                                <p class="font-body text-body-sm tabular-nums text-light-on-surface-variant">{{ $submission->student->identity_number ?? '—' }}</p>
                            </td>
                            <td class="ui-td tabular-nums">{{ $submission->submitted_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="ui-td break-all">
                                @if ($submission->file_path)
                                    <a class="text-light-primary hover:underline" href="{{ route('submissions.download', $submission) }}">{{ $submission->original_name }}</a>
                                @else
                                    {{ $submission->original_name ?? 'Jawaban esai' }}
                                @endif
                            </td>
                            <td class="ui-td">
                                @can('grade', $submission)
                                    <form class="flex flex-wrap items-end gap-2" method="POST" action="{{ route('submissions.grade', $submission) }}">
                                        @csrf
                                        @method('PUT')
                                        <label class="flex flex-col gap-1" for="score-{{ $submission->id }}">
                                            <span class="sr-only">Nilai {{ $submission->student->name }}</span>
                                            <input class="ui-input w-24 tabular-nums" id="score-{{ $submission->id }}" name="score" type="number" min="0" max="100" step="0.01" value="{{ old('score', $submission->score) }}" required>
                                        </label>
                                        <button type="submit" class="ui-btn-primary px-3 py-2">Simpan nilai</button>
                                    </form>
                                @else
                                    <span class="font-display text-title-md tabular-nums text-light-on-surface">{{ $submission->score !== null ? number_format($submission->score, 2, ',', '.') : '—' }}</span>
                                @endcan
                            </td>
                            <td class="ui-td">
                                <span class="ui-badge {{ $submission->score !== null ? 'ui-badge-green' : 'ui-badge-yellow' }}">{{ $submission->score !== null ? 'Sudah dinilai' : 'Belum dinilai' }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    @endif
@endsection
