@extends('layouts.app')

@section('title', 'Mata Kuliah')

@section('content')
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Mata Kuliah</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Daftar mata kuliah yang dapat dipakai saat membuka kelas.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="ui-btn-primary self-start"><span class="material-symbols-outlined text-title-md" aria-hidden="true">add_box</span>Tambah Mata Kuliah</a>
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

    @if ($courses->isEmpty())
        <div class="ui-card mt-8 flex flex-col items-start gap-3 p-6">
            <p class="font-body text-body-md text-light-on-surface-variant">Belum ada mata kuliah. Tambahkan mata kuliah pertama untuk membuka kelas.</p>
            <a href="{{ route('courses.create') }}" class="ui-btn-primary">Tambah mata kuliah pertama</a>
        </div>
    @else
        <section class="ui-card mt-8 overflow-hidden" aria-label="Daftar mata kuliah">
            <div class="overflow-x-auto">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th class="ui-th">Kode</th>
                            <th class="ui-th">Nama Mata Kuliah</th>
                            <th class="ui-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($courses as $course)
                            <tr class="transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
                                <td class="ui-td font-label text-label-md text-light-on-surface tabular-nums">{{ $course->code }}</td>
                                <td class="ui-td">{{ $course->name }}</td>
                                <td class="ui-td text-right">
                                    <a class="font-label text-label-md text-light-primary hover:underline" href="{{ route('courses.edit', $course) }}">Ubah</a>
                                    @if ($course->classes_count === 0)
                                        <form class="ml-3 inline" method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Hapus mata kuliah ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-label text-label-md text-on-pastel-red hover:underline">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
