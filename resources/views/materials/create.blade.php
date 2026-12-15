@extends('layouts.app')

@section('title', 'Unggah Materi')

@section('content')
    <header class="flex flex-col gap-1">
        <span class="ui-badge ui-badge-blue w-fit">{{ $class->course->code }} · Kelas {{ $class->name }}</span>
        <h1 class="font-headline text-headline-lg text-light-on-surface">Unggah Materi</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $class->course->name }} · PDF, DOCX, PPTX, XLSX, JPG, PNG, atau ZIP · Maksimal 5 MB.</p>
    </header>

    <div class="mt-6 max-w-2xl">
        @if ($errors->any())
            <div class="ui-alert mb-6" role="alert">
                <p class="font-semibold">Periksa kembali isian berikut.</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('materials.store', $class) }}" enctype="multipart/form-data" class="ui-card flex flex-col gap-5 p-6">
            @csrf

            <label class="flex flex-col gap-1.5" for="title">
                <span class="ui-label text-light-on-surface">Judul</span>
                <input class="ui-input" id="title" name="title" value="{{ old('title') }}" required maxlength="150">
            </label>

            <label class="flex flex-col gap-1.5" for="description">
                <span class="ui-label text-light-on-surface">Deskripsi</span>
                <textarea class="ui-input" id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </label>

            <label class="flex flex-col gap-1.5" for="file">
                <span class="ui-label text-light-on-surface">File</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">PDF, DOCX, PPTX, XLSX, JPG, PNG, atau ZIP. Maksimal 5 MB.</span>
                <input class="ui-input" id="file" name="file" type="file" required>
            </label>

            <div class="flex items-center gap-3 border-t border-light-outline-variant pt-5">
                <button type="submit" class="ui-btn-primary">Unggah</button>
                <a href="{{ route('materials.index', $class) }}" class="ui-btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
