@extends('layouts.app')

@section('title', 'Tugas · '.$class->course->code)

@section('content')
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <span class="ui-badge ui-badge-blue w-fit">{{ $class->course->code }} · Kelas {{ $class->name }}</span>
            <h1 class="font-headline text-headline-lg text-light-on-surface">Tugas Kelas</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Buat tugas esai atau unggah file. Deadline tampil otomatis di kalender kelas.</p>
        </div>
        @can('create', [App\Models\Assignment::class, $class])
            <a href="{{ route('assignments.create', $class) }}" class="ui-btn-primary self-start"><span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>Buat Tugas Baru</a>
        @endcan
    </header>

    @if (session('status'))
        <p class="ui-status mt-6" role="status">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div class="ui-alert mt-6" role="alert">
            <p class="font-semibold">Periksa kembali isian berikut.</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php $studentCount = $class->students()->count(); @endphp

    @if ($assignments->isEmpty())
        <div class="ui-card mt-8 p-6">
            <p class="font-body text-body-md text-light-on-surface-variant">Belum ada tugas di kelas ini.</p>
            @can('create', [App\Models\Assignment::class, $class])
                <a href="{{ route('assignments.create', $class) }}" class="ui-btn-primary mt-4">Buat tugas pertama</a>
            @endcan
        </div>
    @else
        <section class="mt-8 flex flex-col gap-4" aria-label="Daftar tugas">
            @foreach ($assignments as $assignment)
                <article class="ui-card flex flex-col gap-4 p-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="ui-badge {{ $assignment->type === 'essay' ? 'ui-badge-blue' : 'ui-badge-yellow' }}">{{ $assignment->type === 'essay' ? 'Esai' : 'Upload File' }}</span>
                        <span class="ui-badge {{ $assignment->isPastDue() ? 'ui-badge-red' : 'ui-badge-green' }}">{{ $assignment->isPastDue() ? 'Deadline Lewat' : 'Aktif' }}</span>
                        @if ($assignment->isPublished())
                            <span class="ui-badge ui-badge-green">Sudah dipublikasikan</span>
                        @endif
                    </div>

                    <div class="flex flex-col gap-1">
                        <h2 class="font-title text-title-md text-light-on-surface">{{ $assignment->title }}</h2>
                        <p class="font-body text-body-sm tabular-nums text-light-on-surface-variant">Deadline: {{ $assignment->due_at->translatedFormat('d M Y, H:i') }} WIB</p>
                    </div>

                    @if ($assignment->instructions)
                        <p class="whitespace-pre-line font-body text-body-md text-light-on-surface-variant">{{ $assignment->instructions }}</p>
                    @endif

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-light-outline-variant pt-4">
                        <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $assignment->submissions_count }} / {{ $studentCount }} mahasiswa mengumpulkan</p>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('submissions.show', $assignment) }}" class="ui-btn-secondary">Jawaban saya</a>
                            @can('viewAll', [App\Models\Submission::class, $assignment])
                                <a href="{{ route('submissions.results', $assignment) }}" class="ui-btn-primary">{{ $assignment->isPastDue() ? 'Buka Penilaian' : 'Lihat Submission' }}</a>
                            @endcan
                            @can('update', $assignment)
                                <a href="{{ route('assignments.edit', $assignment) }}" class="ui-btn-secondary">Ubah</a>
                            @endcan
                            @can('delete', $assignment)
                                @if ($assignment->submissions_count === 0)
                                    <form class="inline" method="POST" action="{{ route('assignments.destroy', $assignment) }}" onsubmit="return confirm('Hapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ui-btn-danger">Hapus</button>
                                    </form>
                                @endif
                            @endcan
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    @endif
@endsection
