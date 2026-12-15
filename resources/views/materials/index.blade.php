@extends('layouts.app')

@section('title', 'Materi · '.$class->course->code)

@section('content')
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <span class="ui-badge ui-badge-blue w-fit">{{ $class->course->code }} · Kelas {{ $class->name }}</span>
            <h1 class="font-headline text-headline-lg text-light-on-surface">Materi Perkuliahan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Unduh modul, slide presentasi, dan bahan bacaan yang dibagikan dosen. Maksimal 5 MB per file.</p>
        </div>
        @can('create', [App\Models\Material::class, $class])
            <a href="{{ route('materials.create', $class) }}" class="ui-btn-primary self-start"><span class="material-symbols-outlined text-title-md" aria-hidden="true">upload_file</span>Unggah Materi</a>
        @endcan
    </header>

    @if (session('status'))
        <p class="ui-status mt-6" role="status">{{ session('status') }}</p>
    @endif

    @if ($materials->isEmpty())
        <div class="ui-card mt-8 p-6">
            <p class="font-body text-body-md text-light-on-surface-variant">Belum ada materi pada kelas ini.</p>
            @can('create', [App\Models\Material::class, $class])
                <a href="{{ route('materials.create', $class) }}" class="ui-btn-primary mt-4">Unggah materi pertama</a>
            @endcan
        </div>
    @else
        <section class="mt-8 flex flex-col gap-4" aria-label="Daftar materi">
            @foreach ($materials as $material)
                @php
                    $ext = strtolower(pathinfo($material->original_name, PATHINFO_EXTENSION));
                    $icon = ['pdf' => 'picture_as_pdf', 'pptx' => 'slideshow', 'xlsx' => 'table_rows', 'zip' => 'folder_zip', 'jpg' => 'image', 'jpeg' => 'image', 'png' => 'image'][$ext] ?? 'description';
                    $tone = ['pdf' => 'ui-badge-red', 'pptx' => 'ui-badge-yellow', 'xlsx' => 'ui-badge-green', 'zip' => 'ui-badge-blue'][$ext] ?? 'ui-badge-blue';
                @endphp
                <article class="ui-card flex flex-col gap-4 p-6 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex min-w-0 gap-4">
                        <div class="ui-badge {{ $tone }} size-12 shrink-0 justify-center p-0">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $icon }}</span>
                        </div>
                        <div class="min-w-0">
                            <h2 class="font-title text-title-md text-light-on-surface">{{ $material->title }}</h2>
                            @if ($material->description)
                                <p class="mt-1 font-body text-body-md text-light-on-surface-variant">{{ $material->description }}</p>
                            @endif
                            <p class="mt-2 break-all font-body text-body-sm text-light-on-surface-variant tabular-nums">
                                {{ $material->original_name }} · {{ number_format($material->file_size / 1048576, 1, ',', '.') }} MB · {{ $material->created_at->translatedFormat('d M Y') }}
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2 sm:shrink-0">
                        @can('download', $material)
                            <a href="{{ route('materials.download', $material) }}" class="ui-btn-primary"><span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>Unduh</a>
                        @endcan
                        @can('update', $material)
                            <a href="{{ route('materials.edit', $material) }}" class="ui-btn-secondary">Ubah</a>
                        @endcan
                        @can('delete', $material)
                            <form method="POST" action="{{ route('materials.destroy', $material) }}" onsubmit="return confirm('Hapus materi ini beserta filenya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ui-btn-danger">Hapus</button>
                            </form>
                        @endcan
                    </div>
                </article>
            @endforeach
        </section>
    @endif
@endsection
