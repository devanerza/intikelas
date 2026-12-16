@extends('layouts.app')

@section('title', 'Jawaban · '.$assignment->title)

@section('content')
    <header class="flex flex-col gap-3">
        <a class="w-fit font-label text-label-md text-light-primary hover:underline" href="{{ route('assignments.index', $class) }}">Tugas {{ $class->course->code }}</a>
        <div class="flex flex-wrap items-center gap-2">
            <span class="ui-badge {{ $assignment->type === 'essay' ? 'ui-badge-blue' : 'ui-badge-yellow' }}">{{ $assignment->type === 'essay' ? 'Esai' : 'Upload File' }}</span>
            <span class="ui-badge {{ $submission ? 'ui-badge-green' : 'ui-badge-yellow' }}">{{ $submission ? 'Sudah Dikumpulkan' : 'Belum Dikumpulkan' }}</span>
            <span class="ui-badge {{ $assignment->isPastDue() ? 'ui-badge-red' : 'ui-badge-neutral' }} tabular-nums">Deadline: {{ $assignment->due_at->translatedFormat('d M Y, H:i') }} WIB</span>
        </div>
        <h1 class="font-headline text-headline-lg text-light-on-surface">{{ $assignment->title }}</h1>
        @if ($assignment->instructions)
            <p class="whitespace-pre-line font-body text-body-md text-light-on-surface-variant">{{ $assignment->instructions }}</p>
        @endif
    </header>

    @if (session('status'))
        <p class="ui-status mt-6" role="status">{{ session('status') }}</p>
    @endif

    @if ($assignment->isPublished() && $submission?->score !== null)
        <div class="ui-card mt-6 flex items-center gap-3 border-pastel-green p-6" role="status">
            <span class="ui-badge ui-badge-green">Sudah dipublikasikan</span>
            <span class="font-display text-title-lg tabular-nums text-light-on-surface">{{ number_format($submission->score, 2, ',', '.') }}</span>
            <span class="sr-only">Nilai: {{ number_format($submission->score, 2, '.', '') }}</span>
        </div>
    @endif

    @if ($submission?->file_path)
        <div class="ui-card mt-6 flex flex-wrap items-center gap-3 p-6">
            <span class="font-body text-body-md text-light-on-surface">File jawaban: {{ $submission->original_name }}</span>
            @can('download', $submission)
                <a href="{{ route('submissions.download', $submission) }}" class="ui-btn-secondary">Unduh</a>
            @endcan
        </div>
    @endif

    @can('create', [App\Models\Submission::class, $assignment])
        @if ($assignment->isPastDue())
            <div class="ui-card mt-8 p-6">
                <p class="font-body text-body-md text-light-on-surface-variant">Deadline sudah lewat. Jawaban tidak bisa dikirim atau diubah.</p>
            </div>
        @else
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

            <form method="POST" action="{{ route('submissions.store', $assignment) }}" enctype="multipart/form-data" class="ui-card mt-8 flex max-w-2xl flex-col gap-5 p-6">
                @csrf

                @if ($assignment->type === 'essay')
                    @foreach ($assignment->questions as $question)
                        <label class="flex flex-col gap-1.5" for="answer-{{ $question->id }}">
                            <span class="font-body text-body-md text-light-on-surface">{{ $question->position }}. {{ $question->question }}</span>
                            <textarea class="ui-input" id="answer-{{ $question->id }}" name="answers[{{ $question->id }}]" rows="4" placeholder="Tulis jawaban Anda...">{{ old('answers.'.$question->id, $submission?->answers->firstWhere('assignment_question_id', $question->id)?->answer) }}</textarea>
                            @error('answers.'.$question->id) <span class="font-body text-body-sm text-on-pastel-red" role="alert">{{ $message }}</span> @enderror
                        </label>
                    @endforeach
                @else
                    <label class="flex flex-col gap-1.5" for="file">
                        <span class="ui-label text-light-on-surface">File jawaban</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">PDF, DOCX, PPTX, XLSX, JPG, PNG, atau ZIP. Maksimal 5 MB.</span>
                        <input class="ui-input" id="file" name="file" type="file" required>
                        @error('file') <span class="font-body text-body-sm text-on-pastel-red" role="alert">{{ $message }}</span> @enderror
                        @if ($submission?->original_name)
                            <span class="font-body text-body-sm text-light-on-surface-variant">File saat ini: {{ $submission->original_name }}</span>
                        @endif
                    </label>
                @endif

                <div class="flex items-center gap-3 border-t border-light-outline-variant pt-5">
                    <button type="submit" class="ui-btn-primary">{{ $submission ? 'Simpan perubahan' : 'Kirim Jawaban' }}</button>
                </div>
                <p class="font-body text-body-sm text-light-on-surface-variant">Pengumpulan setelah deadline ditolak otomatis.</p>
            </form>
        @endif
    @endcan
@endsection
